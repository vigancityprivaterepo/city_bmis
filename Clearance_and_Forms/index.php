<?php
session_start();
include("session.php");
include 'connection.php';
require_once __DIR__ . '/or_numbers.php';
require_once __DIR__ . '/../Peace_and_Order/case_status.php';
require_once __DIR__ . '/../layout/ui.php';

// Step 2 of the wizard: who the resident is and whether an unsettled case blocks them.
// Rendered here for a resident chosen before the page loads, and by ?ajax=check for one
// chosen in the popup. data-clear="1" lets the wizard continue.
function issue_check_html($db, $resId) {
  $h = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
  $st = $db->prepare("SELECT rd.res_ID, rd.res_fName, rd.res_mName, rd.res_lName, rd.res_Bday, g.gender_Name, ms.marital_Name, rp.purok_Name,
                             (rd.res_Img IS NOT NULL AND LENGTH(rd.res_Img) > 0) AS has_photo,
                             ra.address_House_No, ra.address_Street_Name
                      FROM resident_detail rd
                      LEFT JOIN ref_gender g ON g.gender_ID = rd.gender_ID
                      LEFT JOIN ref_marital_status ms ON ms.marital_ID = rd.marital_ID
                      LEFT JOIN resident_address ra ON ra.res_ID = rd.res_ID
                      LEFT JOIN ref_purok rp ON rp.purok_ID = ra.purok_ID
                      WHERE rd.res_ID = ?");
  $rid = (int) $resId;
  $st->bind_param('i', $rid);
  $st->execute();
  $r = $st->get_result()->fetch_assoc();
  if (!$r) {
    return '<div class="alert alert-warning" data-clear="0">That resident is no longer in the records. Go back and choose another.</div>';
  }
  $name = trim(preg_replace('/\s+/', ' ', $r['res_fName'] . ' ' . $r['res_mName'] . ' ' . $r['res_lName']));
  $bday = $r['res_Bday'] ? DateTime::createFromFormat('!Y-m-d', $r['res_Bday']) : null;
  $age = $bday && $bday <= new DateTime('today') ? $bday->diff(new DateTime('today'))->y : null;
  $st = $db->prepare("SELECT DISTINCT msi.incident_id, msi.incident_title, msi.date_incident, msi.status
                      FROM ms_incident msi JOIN ms_incident_offender mso ON msi.incident_id = mso.incident_id
                      WHERE " . case_unsettled_sql('msi') . " AND mso.res_ID = ? ORDER BY msi.date_incident DESC");
  $st->bind_param('i', $rid);
  $st->execute();
  $cases = $st->get_result()->fetch_all(MYSQLI_ASSOC);
  $ctc = ctc_on_record($db, $rid);
  $out = '<div class="check-result" data-clear="' . ($cases ? '0' : '1') . '" data-name="' . $h($name) . '"'
    . ($ctc ? ' data-ctc-number="' . $h($ctc['number']) . '" data-ctc-date="' . $h(date('M j, Y', strtotime($ctc['date']))) . '"' : '') . '>';
  $out .= '<div class="resident-card">' . ($r['has_photo']
      ? '<img class="resident-photo" src="../Resident_Profiling/photo.php?id=' . (int) $r['res_ID'] . '" alt="Photo of ' . $h($name) . '" width="88" height="88">'
      : '<span class="row-icon" aria-hidden="true">' . $h(strtoupper(substr((string) $r['res_lName'], 0, 1))) . '</span>') . '<div>'
    . '<div class="row-title">' . $h($name) . '</div>'
    . '<div class="row-sub">' . $h(implode(' · ', array_filter([$age !== null ? $age . ' years old' : '', $r['gender_Name'], $r['marital_Name']]))) . '</div>'
    . '<div class="row-sub">' . $h(implode(', ', array_filter([trim($r['address_House_No'] . ' ' . $r['address_Street_Name']), $r['purok_Name']]))) . '</div></div></div>';
  if (!$cases) {
    $out .= '<div class="alert alert-success mb-0" role="status"><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Resident is clear! No unsettled case in the blotter.</div>';
  } else {
    $out .= '<div class="alert alert-danger mb-2" role="alert"><i class="bi bi-x-octagon-fill" aria-hidden="true"></i> <strong>Unsettled case detected.</strong> A clearance cannot be issued while these cases are open. Settle them in Peace &amp; Order, or go back and choose another resident.</div><ul class="list-group">';
    foreach ($cases as $c) {
      $out .= '<li class="list-group-item d-flex justify-content-between align-items-start gap-2"><div><div class="fw-semibold">' . $h($c['incident_title'] ?: 'Incident #' . $c['incident_id']) . '</div>'
        . '<div class="small text-secondary">Case #' . (int) $c['incident_id'] . ($c['date_incident'] && $c['date_incident'] > '1000-01-01' ? ' · ' . $h(date('F j, Y', strtotime($c['date_incident']))) : '') . ' · ' . $h(case_status_name($c['status'])) . '</div></div>'
        . '<a class="btn btn-sm btn-outline-primary text-nowrap" href="../Peace_and_Order/update_incident.php?edit=' . (int) $c['incident_id'] . '">View case</a></li>';
    }
    $out .= '</ul>';
  }
  return $out . '</div>';
}

// Popup helpers: resident search and the step 2 check, answered without reloading the page.
if (($_GET['ajax'] ?? '') === 'search') {
  header('Content-Type: application/json');
  $q = trim((string) ($_GET['q'] ?? ''));
  $found = [];
  if (strlen($q) >= 2) {
    $like = '%' . $q . '%';
    $st = $db->prepare("SELECT rd.res_ID, rd.res_fName, rd.res_mName, rd.res_lName, rd.res_Bday, ms.marital_Name, rp.purok_Name, ra.address_House_No, ra.address_Street_Name
                        FROM resident_detail rd
                        LEFT JOIN resident_address ra ON ra.res_ID = rd.res_ID
                        LEFT JOIN ref_marital_status ms ON ms.marital_ID = rd.marital_ID
                        LEFT JOIN ref_purok rp ON rp.purok_ID = ra.purok_ID
                        WHERE rd.Status = 'Active' AND rd.res_ID NOT IN (SELECT res_ID FROM resident_death)
                          AND (rd.res_fName LIKE ? OR rd.res_lName LIKE ? OR CONCAT_WS(' ', rd.res_fName, rd.res_lName) LIKE ? OR CONCAT_WS(', ', rd.res_lName, rd.res_fName) LIKE ?)
                        ORDER BY rd.res_lName, rd.res_fName LIMIT 30");
    $st->bind_param('ssss', $like, $like, $like, $like);
    $st->execute();
    foreach ($st->get_result()->fetch_all(MYSQLI_ASSOC) as $r) {
      $bday = $r['res_Bday'] ? DateTime::createFromFormat('!Y-m-d', $r['res_Bday']) : null;
      $found[] = ['id' => (string) $r['res_ID'], 'first' => $r['res_fName'], 'middle' => $r['res_mName'], 'last' => $r['res_lName'],
        'name' => trim($r['res_lName'] . ', ' . $r['res_fName'] . ' ' . $r['res_mName']),
        'meta' => implode(' · ', array_filter([$bday && $bday <= new DateTime('today') ? $bday->diff(new DateTime('today'))->y . ' yrs' : '', $r['marital_Name'],
          trim($r['address_House_No'] . ' ' . $r['address_Street_Name']), $r['purok_Name']]))];
    }
  }
  echo json_encode($found);
  exit;
}
if (($_GET['ajax'] ?? '') === 'check') {
  header('Content-Type: text/html; charset=utf-8');
  echo issue_check_html($db, (int) ($_GET['id'] ?? 0));
  exit;
}

$s1="";
$s2="";
$s3="";

// Opened from the resident list ("Issue clearance"): select that resident and
// run the same blotter check as the Verify Resident button.
$preselected = ['id' => '', 'first' => '', 'middle' => '', 'last' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['res_ID']) && ctype_digit((string) $_GET['res_ID'])) {
  $pre = mysqli_fetch_assoc(mysqli_query($db, "SELECT res_ID, res_fName, res_mName, res_lName FROM resident_detail WHERE res_ID = " . (int) $_GET['res_ID']));
  if ($pre) {
    $preselected = ['id' => $pre['res_ID'], 'first' => $pre['res_fName'], 'middle' => $pre['res_mName'], 'last' => $pre['res_lName']];
    $_POST['a1'] = $pre['res_ID'];
    $_POST['verify_Res'] = 1;
  }
}

if (isset($_POST['verify_Res'])){
  $var_id = $_POST['a1'];
  if(empty($var_id)){
    $s2 = "Please Select Resident First!";
  }
  else{
    $sql_blot =  "SELECT * FROM ms_incident msi
                  LEFT JOIN ms_incident_offender mso ON msi.incident_id = mso.incident_id
                  WHERE " . case_unsettled_sql('msi') . " AND mso.res_ID='" . (int) $var_id . "'";

    $result1 = mysqli_query($db, $sql_blot);
    $resultCheck1 = mysqli_num_rows($result1);

        if($resultCheck1 > 0){
              $s1 = "Denied!! Unsettled Case detected!";
        }
        else{
              $s1 = "Resident is clear!";
        }

  }
}
// Printout for each form name. ctc: name of the CTC parameter the page reads;
// resident: false for forms that may be issued without choosing a resident.
function clearance_route($form) {
  $routes = [
    ['Clearances/BarangayClearance.php', 'crc', true, ['Barangay Clearance']],
    ['Creator/CreateBuildingPermit.php', 'ctc', true, ['Building Permit', 'Barangay Building Permit']],
    ['Creator/CreateBusinessPermit.php', 'ctc', true, ['Business Permit', 'Barangay Business Permit']],
    ['Clearances/CertificateOfIndigency.php', 'crc', true, ['Certificate of Indigency', 'Indigency']],
    ['Clearances/CuttingTrees.php', 'crc', true, ['Barangay Logging', 'Logging Permit', 'Logging', 'Tree Cutting', 'Cutting Trees']],
    ['Clearances/ElectricalPermit.php', 'crc', true, ['Electrical Permit', 'Barangay Electrical Permit']],
    ['Creator/CreateFencingPermit.php', 'ctc', true, ['Barangay Fencing', 'Fencing', 'Fencing Permit', 'Barangay Fencing Permit']],
    ['Creator/CreateWorkingPermit.php', 'crc', false, ['Working Permit', 'Barangay Working Permit']],
    ['Creator/CreateFilmMakingPermit.php', 'crc', false, ['Film Making', 'Film Making Permit', 'Shooting Permit', 'Barangay Film Making', 'Barangay Film Making Permit']],
    ['Creator/CreateTransientInformation.php', 'ctc', false, ['Transient Information', 'Barangay Transient Information', 'Barangay Transient']],
  ];
  foreach ($routes as $r) {
    if (in_array($form, $r[3], true)) {
      return $r;
    }
  }
  return null;
}

if (isset($_POST['labuleh'])) {
  $var_id = trim($_POST['a1'] ?? '');
  $var_forms = $_POST['forms'] ?? '';
  $route = clearance_route($var_forms);
  $autoOr = (bool) or_automatic($db);
  // CTC: the one on record for this resident this year, a new one from the CTC booklet,
  // or the resident's own (typed).
  $ctcMode = in_array($_POST['ctc_mode'] ?? '', ['record', 'new', 'own'], true) ? $_POST['ctc_mode'] : 'own';
  $ctcRecord = $ctcMode === 'record' ? ctc_on_record($db, $var_id) : null;
  if ($ctcMode === 'own' && trim($_POST['crc'] ?? '') === '') {
    $s2 = "Please input the CTC no.";
  } elseif ($ctcMode === 'record' && !$ctcRecord) {
    $s2 = "This resident has no CTC on record for " . date('Y') . ". Issue a new CTC or type theirs.";
  } elseif ($ctcMode === 'new' && or_preview($db, 'CTC') === null) {
    $s2 = or_automatic($db, 'CTC') ? "The CTC booklet is used up. Add the next booklet in Clearance & Forms > OR & CTC numbering." : "No CTC booklet is set up. Type the resident's CTC no. instead.";
  } elseif ($autoOr && or_preview($db) === null) {
    $s2 = "The OR booklet is used up. Add the next booklet in Clearance & Forms > OR & CTC numbering.";
  } elseif (!$autoOr && trim($_POST['or'] ?? '') === '') {
    $s2 = "Please input the OR no.";
  } elseif (!$route) {
    $s3 = "template not available!! ";
  } elseif ($var_id === '' && $route[2]) {
    $s2 = "Please Search & Select resident!";
  } elseif ((int) ($_POST['purpose'] ?? 0) > 0 && !mysqli_fetch_row(mysqli_query($db, "SELECT 1 FROM finance_clearance_set s JOIN finance_clearance_list l ON l.clearance_id = s.clearance_id
        WHERE s.purpose_id = " . (int) $_POST['purpose'] . " AND l.clearance_form = '" . mysqli_real_escape_string($db, $var_forms) . "'"))) {
    $s2 = "Choose a purpose of " . $var_forms . ".";
  } else {
    $blocked = false;
    if ($var_id !== '') {
      $st = $db->prepare("SELECT 1 FROM ms_incident msi JOIN ms_incident_offender mso ON msi.incident_id = mso.incident_id WHERE " . case_unsettled_sql('msi') . " AND mso.res_ID = ? LIMIT 1");
      $rid = (int) $var_id;
      $st->bind_param('i', $rid);
      $st->execute();
      $blocked = (bool) $st->get_result()->fetch_row();
    }
    if ($blocked) {
      $s1 = "Can't Issue Clearance!! Please Check the Blotter Records";
    } else {
      // Numbers are taken only now, once the clearance is really being issued.
      $var_crc = $ctcMode === 'record' ? $ctcRecord['number'] : ($ctcMode === 'new' ? or_take($db, 'CTC') : trim($_POST['crc']));
      // The OR number comes from the booklet in use; typed only when no OR booklet is set up.
      $var_or = $autoOr ? or_take($db) : trim($_POST['or']);
      if ($var_or === null || $var_crc === null) {
        $s2 = "A booklet ran out just now. Add the next booklet in Clearance & Forms > OR & CTC numbering.";
      } else {
        $params = $route[0] === 'Creator/CreateTransientInformation.php'
          ? ['or' => $var_or, $route[1] => $var_crc]
          : ['res_ID' => $var_id, 'or' => $var_or, $route[1] => $var_crc];
        // The chosen purpose (and so its fee) goes to the release log through the printout.
        if ((int) ($_POST['purpose'] ?? 0) > 0) {
          $params['purpose'] = (int) $_POST['purpose'];
        }
        header('Location: ' . $route[0] . '?' . http_build_query($params));
        exit;
      }
    }
  }
}?>
<?php
$e = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
$money = function ($n) { return '₱' . number_format((float) $n, 2); };
// Resident currently selected: from the resident list link, or posted back by this form.
$selected = $preselected;
if ($selected['id'] === '' && !empty($_POST['a1'])) {
  $selected = ['id' => $_POST['a1'], 'first' => $_POST['a2'] ?? '', 'middle' => $_POST['a3'] ?? '', 'last' => $_POST['a4'] ?? ''];
}
$fullName = trim($selected['first'] . ' ' . $selected['middle'] . ' ' . $selected['last']);

// Forms that can be issued without choosing a resident (see the empty-resident branch above).
$noResidentForms = ['Film Making', 'Film Making Permit', 'Shooting Permit', 'Barangay Film Making', 'Barangay Film Making Permit',
  'Transient Information', 'Barangay Transient Information', 'Barangay Transient', 'Working Permit', 'Barangay Working Permit'];

// Forms with their purposes and fees, for step 3 and the review.
$forms = [];
$result_ret = mysqli_query($db, "SELECT l.clearance_id, l.clearance_form, s.purpose_id, s.purpose, s.price
  FROM finance_clearance_list l LEFT JOIN finance_clearance_set s ON s.clearance_id = l.clearance_id
  ORDER BY l.clearance_form, s.purpose");
while ($result_ret && $row = mysqli_fetch_assoc($result_ret)) {
  $name = $row['clearance_form'];
  if (!clearance_route($name)) {
    continue; // no printable template: cannot be issued here
  }
  $forms[$name] = $forms[$name] ?? ['name' => $name, 'needsResident' => !in_array($name, $noResidentForms, true), 'purposes' => []];
  if ($row['purpose_id'] !== null) {
    $forms[$name]['purposes'][] = ['id' => (string) $row['purpose_id'], 'purpose' => $row['purpose'], 'price' => (float) $row['price']];
  }
}

// Where the popup opens when the page loads (resident chosen elsewhere, or a refused issue).
$noResident = isset($_POST['labuleh']) && $selected['id'] === '';
$checkHtml = $selected['id'] !== '' ? issue_check_html($db, $selected['id']) : '';
$startStep = 0;
if ($s2 !== '' || $s3 !== '') {
  $startStep = 3;
} elseif ($selected['id'] !== '' && ($s1 !== '' || isset($_POST['verify_Res']))) {
  $startStep = 2;
}
$chosenForm = $_POST['forms'] ?? '';
$chosenPurpose = (string) ($_POST['purpose'] ?? '');

// Today's figures and releases.
$today = mysqli_fetch_assoc(mysqli_query($db, "SELECT COUNT(*) AS n, COALESCE(SUM(COALESCE(fr.amount_paid, 0)), 0) AS amount FROM form_release fr WHERE DATE(fr.release_Date) = CURDATE()"));
$month = mysqli_fetch_row(mysqli_query($db, "SELECT COUNT(*) FROM form_release WHERE release_Date >= DATE_FORMAT(CURDATE(), '%Y-%m-01')"))[0];
$recent = [];
$res = mysqli_query($db, "SELECT fr.release_Date, fr.or_number, fr.amount_paid, fcl.clearance_form, fcs.purpose, rd.res_fName, rd.res_mName, rd.res_lName
  FROM form_release fr LEFT JOIN finance_clearance_list fcl ON fcl.clearance_id = fr.form_ID LEFT JOIN finance_clearance_set fcs ON fcs.purpose_id = fr.purpose_ID
  LEFT JOIN resident_detail rd ON rd.res_ID = fr.res_ID WHERE DATE(fr.release_Date) = CURDATE() ORDER BY fr.release_ID DESC LIMIT 50");
while ($res && $row = mysqli_fetch_assoc($res)) {
  $recent[] = $row;
}
$orAuto = or_automatic($db); $orNext = or_preview($db); $orLeft = or_remaining($db);
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Issue clearance</title>
    <link rel="stylesheet" href="../assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/vendor/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/bmis-theme.css?v=<?php echo filemtime(__DIR__ . "/../assets/css/bmis-theme.css"); ?>">
    <script src="../assets/js/bmis-list.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/bmis-list.js"); ?>" defer></script>
  </head>
  <body>
<?php
    echo ui_actions('<button class="btn btn-outline-primary" type="button" id="noResidentBtn" title="Film making, transient information and working permits">Form without a resident</button>'
      . '<button class="btn btn-primary" type="button" id="startIssue"><i class="bi bi-plus-lg" aria-hidden="true"></i> Issue clearance</button>');
    echo ui_stats([
      ['label' => 'Released today', 'value' => (int) $today['n'], 'icon' => 'file-earmark-check-fill', 'tone' => 'ink'],
      ['label' => 'Collected today', 'value' => $money($today['amount']), 'icon' => 'cash-coin', 'tone' => 'green'],
      ['label' => 'Next OR number', 'value' => $orAuto ? ($orNext ?? 'Used up') : 'Typed', 'icon' => 'receipt', 'tone' => $orAuto && ($orNext === null || $orLeft <= OR_LOW_WARNING) ? 'red' : 'teal'],
      ['label' => 'Released this month', 'value' => (int) $month, 'icon' => 'calendar-check-fill', 'tone' => 'amber'],
    ]);
    echo ui_toolbar('today', '', 'released-' . date('Y-m-d'), 'Search today\'s releases');
?>
<?php if (!$recent) { ?>
    <div class="list-empty">Nothing released yet today. Click <strong>Issue clearance</strong> to start: find the resident, check the blotter, choose the form and purpose, then review and print.</div>
<?php } else { ?>
    <div class="table-responsive">
      <table class="table list-rows" data-list="today">
        <thead><tr><th>Released to</th><th>Form</th><th>Purpose</th><th>OR number</th><th class="text-end">Amount</th><th>Time</th></tr></thead>
        <tbody>
<?php foreach ($recent as $r) { $who = trim(preg_replace('/\s+/', ' ', $r['res_fName'] . ' ' . $r['res_mName'] . ' ' . $r['res_lName'])); ?>
          <tr>
            <td><div class="row-name"><span class="row-icon" aria-hidden="true"><i class="bi bi-file-earmark-check-fill"></i></span><div class="row-title"><?php echo $who !== '' ? $e($who) : '<span class="text-secondary">No resident</span>'; ?></div></div></td>
            <td><?php echo $e($r['clearance_form']); ?></td>
            <td><?php echo $r['purpose'] !== null ? $e($r['purpose']) : '<span class="text-secondary">&ndash;</span>'; ?></td>
            <td><?php echo $r['or_number'] ? $e($r['or_number']) : '<span class="text-secondary">&ndash;</span>'; ?></td>
            <td class="text-end"><?php echo $r['amount_paid'] !== null ? $money($r['amount_paid']) : '<span class="text-secondary">&ndash;</span>'; ?></td>
            <td class="text-nowrap"><?php echo $e(date('g:i A', strtotime($r['release_Date']))); ?></td>
          </tr>
<?php } ?>
        </tbody>
      </table>
    </div>
    <?php echo ui_pager('today'); ?>
<?php } ?>

    <!-- Issue clearance: one popup, four steps. Every field lives in this one form, so going
         back keeps what was entered; only the last step submits. -->
    <div class="modal fade" id="issueModal" tabindex="-1" aria-labelledby="issueTitle" aria-hidden="true" data-bs-backdrop="static">
      <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg modal-fullscreen-sm-down">
        <form action="index.php" method="post" class="modal-content" id="issueForm" novalidate>
          <div class="modal-header flex-wrap gap-2">
            <h2 class="modal-title h5 me-auto" id="issueTitle">Issue clearance</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cancel"></button>
            <div class="wizard-progress w-100">
              <p class="wizard-count mb-2" id="stepText" aria-live="polite">Step 1 of 4</p>
              <ol class="wizard-steps" aria-label="Steps">
                <li class="wizard-step" data-step="1"><span class="wizard-dot">1</span><span class="wizard-label">Resident</span></li>
                <li class="wizard-step" data-step="2"><span class="wizard-dot">2</span><span class="wizard-label">Blotter check</span></li>
                <li class="wizard-step" data-step="3"><span class="wizard-dot">3</span><span class="wizard-label">Form &amp; fees</span></li>
                <li class="wizard-step" data-step="4"><span class="wizard-dot">4</span><span class="wizard-label">Review &amp; print</span></li>
              </ol>
            </div>
          </div>
          <div class="modal-body">
            <input type="hidden" id="a1" name="a1" value="<?php echo $e($selected['id']); ?>">
            <input type="hidden" id="a2" name="a2" value="<?php echo $e($selected['first']); ?>">
            <input type="hidden" id="a3" name="a3" value="<?php echo $e($selected['middle']); ?>">
            <input type="hidden" id="a4" name="a4" value="<?php echo $e($selected['last']); ?>">

            <section class="wizard-panel" data-step="1" data-title="Find the resident" aria-label="Step 1: find the resident">
              <label class="form-label" for="residentQuery">Search by first or last name</label>
              <div class="input-group mb-2">
                <span class="input-group-text bg-white"><i class="bi bi-search" aria-hidden="true"></i></span>
                <input class="form-control" type="search" id="residentQuery" placeholder="At least 2 letters, e.g. Dela Cruz" autocomplete="off" aria-describedby="residentHelp">
              </div>
              <div class="form-text mb-2" id="residentHelp">Pick the resident from the results. Not in the list? Add them in Residents first.</div>
              <div class="list-group resident-results" id="residentResults" role="listbox" aria-label="Residents found"></div>
              <div class="wiz-error" id="step1Error" hidden>Choose a resident from the results.</div>
            </section>

            <section class="wizard-panel" data-step="2" data-title="Confirm the resident and check the blotter" aria-label="Step 2: blotter check" id="checkPanel"><?php echo $checkHtml; ?></section>

            <section class="wizard-panel" data-step="3" data-title="Choose the form, purpose and payment" aria-label="Step 3: form and fees">
<?php if ($s2 !== '') { ?>
              <div class="alert alert-warning" role="alert"><?php echo $e($s2); ?></div>
<?php } ?>
<?php if ($s3 !== '') { ?>
              <div class="alert alert-danger" role="alert"><?php echo $e($s3); ?></div>
<?php } ?>
              <p class="text-secondary small d-none" id="noResidentNote">These forms are filled in on the next page without a resident record.</p>
              <fieldset class="mb-3">
                <legend class="section-title">Form</legend>
                <div class="row g-2" id="formChoices">
<?php $i = 0; foreach ($forms as $f) { $i++; $id = 'form-' . $i; ?>
                  <div class="col-sm-6"<?php echo $f['needsResident'] ? ' data-needs-resident="1"' : ''; ?>>
                    <input type="radio" class="btn-check" name="forms" id="<?php echo $id; ?>" value="<?php echo $e($f['name']); ?>"<?php echo $chosenForm === $f['name'] ? ' checked' : ''; ?>>
                    <label class="choice-card" for="<?php echo $id; ?>"><span class="fw-semibold"><?php echo $e($f['name']); ?></span><span class="choice-meta"><?php
                      echo $f['purposes'] ? $e(count($f['purposes']) . ' ' . (count($f['purposes']) === 1 ? 'purpose' : 'purposes') . ', from ' . $money(min(array_column($f['purposes'], 'price')))) : 'No fee set'; ?></span></label>
                  </div>
<?php } ?>
                </div>
                <div class="wiz-error" id="formError" hidden>Choose the form to issue.</div>
              </fieldset>
              <fieldset class="mb-3" id="purposeBox" hidden>
                <legend class="section-title">Purpose and fee</legend>
                <div class="list-group" id="purposeList"></div>
                <div class="wiz-error" id="purposeError" hidden>Choose the purpose; it sets the fee.</div>
              </fieldset>
              <div class="row g-3">
<?php if ($orAuto && $orNext === null) { ?>
                <div class="col-sm-6"><label class="form-label" for="or">OR number</label><input class="form-control is-invalid" id="or" value="Used up" readonly aria-describedby="orHelp" data-used-up="1">
                  <div class="form-text text-danger" id="orHelp">Every OR booklet is used up. <a href="ORSettings.php">Add the next booklet</a>.</div></div>
<?php } elseif ($orAuto) { ?>
                <div class="col-sm-6"><label class="form-label" for="or">OR number</label><input class="form-control fw-semibold" id="or" value="<?php echo $e($orNext); ?>" readonly aria-describedby="orHelp">
                  <div class="form-text<?php echo $orLeft <= OR_LOW_WARNING ? ' text-danger' : ''; ?>" id="orHelp">Automatic · <?php echo $orLeft; ?> left<?php echo $orLeft <= OR_LOW_WARNING ? '. Add the next booklet soon.' : ''; ?></div></div>
<?php } else { ?>
                <div class="col-sm-6"><label class="form-label required" for="or">OR number</label><input class="form-control" type="text" inputmode="numeric" id="or" name="or" value="<?php echo $e($_POST['or'] ?? ''); ?>" aria-describedby="orHelp">
                  <div class="form-text" id="orHelp"><a href="ORSettings.php">Set up OR numbering</a> to fill this in automatically.</div>
                  <div class="invalid-feedback">Type the OR number.</div></div>
<?php } ?>
<?php
  $ctcRec = ctc_on_record($db, $selected['id']);
  $ctcAuto = or_automatic($db, 'CTC');
  $ctcNext = or_preview($db, 'CTC');
  $ctcLeft = or_remaining($db, 'CTC');
  $ctcPick = $_POST['ctc_mode'] ?? ($ctcRec ? 'record' : ($ctcNext !== null ? 'new' : 'own'));
?>
                <fieldset class="col-sm-6" id="ctcChoice">
                  <legend class="form-label required mb-1 float-none" style="font-size: .85rem">CTC (cedula)</legend>
                  <div class="form-check" id="ctcRecordBox"<?php echo $ctcRec ? '' : ' hidden'; ?>>
                    <input class="form-check-input" type="radio" name="ctc_mode" id="ctcRecord" value="record"<?php echo $ctcPick === 'record' && $ctcRec ? ' checked' : ''; ?>>
                    <label class="form-check-label" for="ctcRecord">On record: <b id="ctcRecordNo"><?php echo $ctcRec ? $e($ctcRec['number']) : ''; ?></b> <span class="text-secondary small" id="ctcRecordDate"><?php echo $ctcRec ? '(' . $e(date('M j, Y', strtotime($ctcRec['date']))) . ')' : ''; ?></span></label>
                  </div>
<?php if ($ctcAuto) { ?>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="ctc_mode" id="ctcNew" value="new"<?php echo $ctcPick === 'new' ? ' checked' : ''; ?><?php echo $ctcNext === null ? ' disabled' : ''; ?>>
                    <label class="form-check-label" for="ctcNew"><?php if ($ctcNext !== null) { ?>Issue new CTC: <b><?php echo $e($ctcNext); ?></b> <span class="small <?php echo $ctcLeft <= OR_LOW_WARNING ? 'text-danger' : 'text-secondary'; ?>">· <?php echo $ctcLeft; ?> left</span><?php } else { ?><span class="text-danger">CTC booklets used up</span> · <a href="ORSettings.php">add the next one</a><?php } ?></label>
                  </div>
<?php } ?>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="ctc_mode" id="ctcOwn" value="own"<?php echo $ctcPick === 'own' ? ' checked' : ''; ?>>
                    <label class="form-check-label" for="ctcOwn">Resident's own CTC</label>
                  </div>
                  <input class="form-control mt-1" type="text" inputmode="numeric" id="crc" name="crc" maxlength="30" placeholder="CTC no." aria-label="Resident's own CTC no." value="<?php echo $e($_POST['crc'] ?? ''); ?>">
                  <div class="invalid-feedback">Type the CTC number.</div>
<?php if (!$ctcAuto) { ?>
                  <div class="form-text"><a href="ORSettings.php">Add a CTC booklet</a> to number new CTCs automatically.</div>
<?php } ?>
                </fieldset>
              </div>
            </section>

            <section class="wizard-panel" data-step="4" data-title="Review, then issue and print" aria-label="Step 4: review">
              <p class="text-secondary small">Check the details. Issuing takes the OR<?php echo $ctcAuto ? ' and CTC' : ''; ?> number and opens the printout.</p>
              <dl class="review-list" id="reviewList"></dl>
            </section>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary me-auto" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-outline-primary" id="wizBack"><i class="bi bi-arrow-left" aria-hidden="true"></i> Back</button>
            <button type="button" class="btn btn-primary" id="wizNext">Next <i class="bi bi-arrow-right" aria-hidden="true"></i></button>
            <button class="btn btn-primary" type="submit" id="labuleh" name="labuleh" value="Submit" hidden><i class="bi bi-printer" aria-hidden="true"></i> Issue and print</button>
          </div>
        </form>
      </div>
    </div>

    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
      (function () {
        var FORMS = <?php echo json_encode($forms, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
        var form = document.getElementById('issueForm');
        var modalEl = document.getElementById('issueModal');
        var issueModal = new bootstrap.Modal(modalEl);
        var panels = form.querySelectorAll('.wizard-panel');
        var step = 1, noResident = false, checkedFor = <?php echo json_encode($selected['id'] !== '' ? (string) $selected['id'] : ''); ?>;
        var chosenPurpose = <?php echo json_encode($chosenPurpose); ?>;
        var $ = function (id) { return document.getElementById(id); };
        var peso = function (n) { return '₱' + Number(n).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); };

        // ---- moving between steps ----
        function show(n, back) {
          step = n;
          panels.forEach(function (p) {
            var on = Number(p.dataset.step) === n;
            p.classList.toggle('is-current', on);
            p.classList.toggle('from-back', on && !!back);
            p.hidden = !on;
          });
          form.querySelectorAll('.wizard-step').forEach(function (li) {
            var s = Number(li.dataset.step);
            li.classList.toggle('done', s < n && !(noResident && s < 3));
            li.classList.toggle('skipped', noResident && s < 3);
            li.classList.toggle('current', s === n);
            if (s === n) li.setAttribute('aria-current', 'step'); else li.removeAttribute('aria-current');
          });
          var title = form.querySelector('.wizard-panel[data-step="' + n + '"]').dataset.title;
          $('stepText').textContent = 'Step ' + n + ' of 4 · ' + title;
          $('wizBack').disabled = n === 1 || (noResident && n === 3);
          $('wizNext').hidden = n === 4;
          $('labuleh').hidden = n !== 4;
          syncNext();
          var first = form.querySelector('.wizard-panel[data-step="' + n + '"] input:not([type=hidden]):not([disabled]), .wizard-panel[data-step="' + n + '"] .btn');
          if (first && n === 1) setTimeout(function () { first.focus(); }, 50);
        }
        // Step 2 cannot continue while an unsettled case blocks the resident.
        function syncNext() {
          var blocked = step === 2 && !form.querySelector('#checkPanel [data-clear="1"]');
          $('wizNext').disabled = blocked;
          $('wizNext').title = blocked ? 'Settle the case first, or go back and choose another resident' : '';
        }

        // ---- step 1: find the resident ----
        var timer = null, results = $('residentResults');
        function search() {
          var q = $('residentQuery').value.trim();
          if (q.length < 2) { results.innerHTML = ''; return; }
          fetch('index.php?ajax=search&q=' + encodeURIComponent(q), { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (r) { return r.json(); })
            .then(function (list) {
              results.textContent = '';
              if (!list.length) {
                results.innerHTML = '<div class="list-group-item text-secondary">No resident by that name.</div>';
                return;
              }
              list.forEach(function (p) {
                var b = document.createElement('button');
                b.type = 'button';
                b.className = 'list-group-item list-group-item-action resident-option' + (p.id === $('a1').value ? ' active' : '');
                b.setAttribute('role', 'option');
                b.setAttribute('aria-selected', p.id === $('a1').value ? 'true' : 'false');
                b.innerHTML = '<span class="fw-semibold d-block"></span><span class="small d-block opacity-75"></span>';
                b.children[0].textContent = p.name;
                b.children[1].textContent = p.meta;
                b.addEventListener('click', function () { pick(p, b); });
                b.addEventListener('dblclick', function () { pick(p, b); next(); });
                results.appendChild(b);
              });
            });
        }
        function pick(p, b) {
          $('a1').value = p.id; $('a2').value = p.first; $('a3').value = p.middle; $('a4').value = p.last;
          results.querySelectorAll('.resident-option').forEach(function (o) { o.classList.toggle('active', o === b); o.setAttribute('aria-selected', o === b ? 'true' : 'false'); });
          $('step1Error').hidden = true;
        }
        $('residentQuery').addEventListener('input', function () { clearTimeout(timer); timer = setTimeout(search, 250); });
        $('residentQuery').addEventListener('keydown', function (ev) { if (ev.key === 'Enter') { ev.preventDefault(); clearTimeout(timer); search(); } });

        // ---- step 2: blotter check for the chosen resident ----
        function loadCheck() {
          var id = $('a1').value;
          if (id === checkedFor) { show(2); return; }
          $('checkPanel').innerHTML = '<p class="text-secondary"><span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Checking the blotter…</p>';
          show(2);
          fetch('index.php?ajax=check&id=' + encodeURIComponent(id), { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (r) { return r.text(); })
            .then(function (html) { $('checkPanel').innerHTML = html; checkedFor = id; applyCtcRecord(); syncNext(); });
        }
        // The CTC on record belongs to the resident just checked.
        function applyCtcRecord() {
          var c = form.querySelector('#checkPanel .check-result');
          var has = c && c.dataset.ctcNumber;
          $('ctcRecordBox').hidden = !has;
          $('ctcRecord').disabled = !has;
          if (has) {
            $('ctcRecordNo').textContent = c.dataset.ctcNumber;
            $('ctcRecordDate').textContent = '(' + c.dataset.ctcDate + ')';
          } else if ($('ctcRecord').checked) {
            ($('ctcNew') && !$('ctcNew').disabled ? $('ctcNew') : $('ctcOwn')).checked = true;
          }
          syncCtc();
        }

        // ---- step 3: form, purpose, CTC, OR ----
        function chosenForm() { var r = form.querySelector('input[name=forms]:checked'); return r ? FORMS[r.value] : null; }
        function drawPurposes() {
          var f = chosenForm(), list = $('purposeList');
          list.textContent = '';
          $('purposeBox').hidden = !f || !f.purposes.length;
          if (!f) return;
          f.purposes.forEach(function (p, i) {
            var id = 'purpose-' + p.id;
            var row = document.createElement('label');
            row.className = 'list-group-item d-flex align-items-center gap-2';
            row.setAttribute('for', id);
            row.innerHTML = '<input class="form-check-input m-0" type="radio" name="purpose"><span class="flex-grow-1"></span><strong></strong>';
            row.children[0].id = id; row.children[0].value = p.id;
            row.children[0].checked = p.id === chosenPurpose || f.purposes.length === 1;
            row.children[1].textContent = p.purpose;
            row.children[2].textContent = peso(p.price);
            row.children[0].addEventListener('change', function () { chosenPurpose = p.id; $('purposeError').hidden = true; });
            list.appendChild(row);
          });
        }
        form.querySelectorAll('input[name=forms]').forEach(function (r) { r.addEventListener('change', function () { $('formError').hidden = true; drawPurposes(); }); });
        function syncCtc() {
          var own = $('ctcOwn').checked, box = $('crc');
          box.classList.toggle('d-none', !own);
          box.classList.remove('is-invalid');
        }
        form.querySelectorAll('input[name=ctc_mode]').forEach(function (r) { r.addEventListener('change', syncCtc); });

        // ---- checks before moving on ----
        function valid(n) {
          if (n === 1) {
            var ok = $('a1').value !== '';
            $('step1Error').hidden = ok;
            return ok;
          }
          if (n === 2) return !!form.querySelector('#checkPanel [data-clear="1"]');
          if (n === 3) {
            var ok3 = true, f = chosenForm();
            $('formError').hidden = !!f; ok3 = ok3 && !!f;
            var needPurpose = f && f.purposes.length && !form.querySelector('input[name=purpose]:checked');
            $('purposeError').hidden = !needPurpose; ok3 = ok3 && !needPurpose;
            var ctc = form.querySelector('input[name=ctc_mode]:checked');
            if (!ctc) { ok3 = false; $('crc').classList.add('is-invalid'); }
            else if (ctc.value === 'own' && $('crc').value.trim() === '') { ok3 = false; $('crc').classList.add('is-invalid'); }
            if ($('or').name === 'or' && $('or').value.trim() === '') { ok3 = false; $('or').classList.add('is-invalid'); }
            if ($('or').dataset.usedUp) ok3 = false;
            var bad = form.querySelector('.wizard-panel[data-step="3"] .is-invalid:not([readonly]), .wizard-panel[data-step="3"] .wiz-error:not([hidden])');
            if (bad) bad.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
            return ok3;
          }
          return true;
        }
        $('or').addEventListener('input', function () { this.classList.remove('is-invalid'); });
        $('crc').addEventListener('input', function () { this.classList.remove('is-invalid'); });

        // ---- step 4: review ----
        function review() {
          var f = chosenForm(), p = form.querySelector('input[name=purpose]:checked');
          var purpose = p ? f.purposes.filter(function (x) { return x.id === p.value; })[0] : null;
          var ctc = form.querySelector('input[name=ctc_mode]:checked').value;
          var ctcText = ctc === 'record' ? 'On record: ' + $('ctcRecordNo').textContent : (ctc === 'new' ? 'New CTC from the booklet' + ($('ctcNew') ? ' (' + $('ctcNew').nextElementSibling.querySelector('b').textContent + ')' : '') : 'Resident\'s own: ' + $('crc').value.trim());
          var rows = [
            ['Resident', noResident ? 'None (filled in on the next page)' : ($('a2').value + ' ' + $('a3').value + ' ' + $('a4').value).replace(/\s+/g, ' ').trim()],
            ['Form', f.name],
            ['Purpose', purpose ? purpose.purpose : 'None set'],
            ['Fee', purpose ? peso(purpose.price) : 'No fee set'],
            ['OR number', $('or').name === 'or' ? $('or').value.trim() : $('or').value + ' (automatic)'],
            ['CTC', ctcText]
          ];
          var dl = $('reviewList');
          dl.textContent = '';
          rows.forEach(function (r) {
            var dt = document.createElement('dt'), dd = document.createElement('dd');
            dt.textContent = r[0]; dd.textContent = r[1];
            dl.appendChild(dt); dl.appendChild(dd);
          });
        }

        function next() {
          if (!valid(step)) return;
          if (step === 1) { loadCheck(); return; }
          if (step === 2) { show(3); drawPurposes(); return; }
          if (step === 3) { review(); show(4); }
        }
        $('wizNext').addEventListener('click', next);
        $('wizBack').addEventListener('click', function () { if (step > 1) show(step - 1, true); });
        form.addEventListener('submit', function (ev) {
          if (step !== 4 || !valid(3)) { ev.preventDefault(); return; }
          $('labuleh').disabled = true;
          $('labuleh').innerHTML = '<span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span> Issuing…';
          // A disabled submit button is not sent; keep its name in the post.
          var h = document.createElement('input'); h.type = 'hidden'; h.name = 'labuleh'; h.value = 'Submit'; form.appendChild(h);
        });

        // Without a resident: only the forms that do not need one, starting at step 3.
        function setMode(none) {
          noResident = none;
          $('noResidentNote').classList.toggle('d-none', !none);
          form.querySelectorAll('#formChoices > [data-needs-resident]').forEach(function (c) {
            c.hidden = none;
            var r = c.querySelector('input');
            r.disabled = none;
            if (none) r.checked = false;
          });
          if (none) {
            ['a1', 'a2', 'a3', 'a4'].forEach(function (k) { $(k).value = ''; });
            checkedFor = '';
            $('checkPanel').innerHTML = '';
            applyCtcRecord();
          }
          $('issueTitle').textContent = none ? 'Form without a resident' : 'Issue clearance';
        }
        $('startIssue').addEventListener('click', function () {
          setMode(false);
          show(1);
          issueModal.show();
        });
        $('noResidentBtn').addEventListener('click', function () {
          setMode(true);
          drawPurposes();
          show(3);
          issueModal.show();
        });
        syncCtc();
        drawPurposes();
<?php if ($startStep) { ?>
        // Opened with a resident already chosen (or a refused issue to correct).
        setMode(<?php echo $noResident ? 'true' : 'false'; ?>);
        show(<?php echo $startStep; ?>);
        issueModal.show();
<?php } ?>
      })();
    </script>
  </body>
</html>
