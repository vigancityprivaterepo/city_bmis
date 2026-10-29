<?php
session_start();
include("session.php");
include 'connection.php';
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
                  WHERE msi.status!=5 AND mso.res_ID='$var_id'";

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
if (isset($_POST['labuleh'])) {
$var_id = $_POST['a1'];
$var_or = $_POST['or'];
$var_crc = $_POST['crc'];
if(empty($var_or) || empty($var_crc)){
  $s2 = "Please input CTC or OR no.";
}
else{
  if(empty($var_id)){
    $var_id = $_POST['a1'];
    $var_forms = $_POST['forms'];
    $s2 = "Please Search & Select resident!";
    if(empty($var_or) && $var_forms=="Film Making Permit" || $var_forms=="Film Making" || $var_forms=="Barangay Film Making" || $var_forms=="Barangay Film Making Permit"){
      $var_or = $_POST['or'];
      $var_crc = $_POST['crc'];
      header("Location:Creator/CreateFilmMakingPermit.php?or=$var_or&crc=$var_crc");
    }
    $var_or = $_POST['or'];
    $var_crc = $_POST['crc'];
    if(empty($var_id) && $var_forms=="Barangay Transient Information" || $var_forms=="Transient Information" || $var_forms=="Barangay Transient"){
      header("Location:Creator/CreateTransientInformation.php?or=$var_or&ctc=$var_crc");
    }
    if(empty($var_id) && $var_forms=="Working Permit" || $var_forms=="Barangay Working Permit"){
      header("Location:Creator/CreateWorkingPermit.php?res_ID=$var_id&or=$var_or&crc=$var_crc");

  }
  }
  else{

    $var_forms = $_POST['forms'];
    $var_or = $_POST['or'];
    $var_crc = $_POST['crc'];

    $sql_blot =  "SELECT * FROM ms_incident msi
                  LEFT JOIN ms_incident_offender mso ON msi.incident_id = mso.incident_id
                  WHERE msi.status!=5 AND mso.res_ID='$var_id'";

    $result1 = mysqli_query($db, $sql_blot);
    $resultCheck1 = mysqli_num_rows($result1);

        if($resultCheck1 > 0){
              $s1 = "Can't Issue Clearance!! Please Check the Blotter Records";
        }
        else{

                  if($var_forms=="Barangay Clearance"){
                    header("Location:Clearances/BarangayClearance.php?res_ID=$var_id&or=$var_or&crc=$var_crc");
                  }
                  else if($var_forms=="Building Permit" || $var_forms=="Barangay Building Permit" ){
                    header("Location:Creator/CreateBuildingPermit.php?res_ID=$var_id&or=$var_or&ctc=$var_crc");
                  }
                  else if($var_forms=="Barangay Business Permit" || $var_forms=="Business Permit"){

                    header("Location:Creator/CreateBusinessPermit.php?res_ID=$var_id&or=$var_or&ctc=$var_crc");
                  }
                  else if($var_forms=="Certificate of Indigency" || $var_forms=="Indigency"){
                    header("Location:Clearances/CertificateOfIndigency.php?res_ID=$var_id&or=$var_or&crc=$var_crc");
                  }
                  else if($var_forms=="Barangay Logging" || $var_forms=="Logging Permit" ||$var_forms=="Logging" || $var_forms=="Tree Cutting" || $var_forms=="Cutting Trees"){
                    header("Location:Clearances/CuttingTrees.php?res_ID=$var_id&or=$var_or&crc=$var_crc");
                  }
                  else if($var_forms=="Electrical Permit" || $var_forms=="Barangay Electrical Permit"){
                    header("Location:Clearances/ElectricalPermit.php?res_ID=$var_id&or=$var_or&crc=$var_crc");
                  }
                  else if($var_forms=="Barangay Fencing" || $var_forms=="Fencing" || $var_forms=="Fencing Permit" || $var_forms=="Barangay Fencing Permit"){
                    header("Location:Creator/CreateFencingPermit.php?res_ID=$var_id&or=$var_or&ctc=$var_crc");
                  }
                  else if($var_forms=="Working Permit" || $var_forms=="Barangay Working Permit"){
                    header("Location:Creator/CreateWorkingPermit.php?res_ID=$var_id&or=$var_or&crc=$var_crc");
                  }
                  else if($var_forms=="Film Making" || $var_forms=="Film Making Permit" || $var_forms=="Shooting Permit"){
                    header("Location:Creator/CreateFilmMakingPermit.php?res_ID=$var_id&or=$var_or&crc=$var_crc");
                  }
                  else if($var_forms=="Barangay Transient Information" || $var_forms=="Transient Information" || $var_forms=="Barangay Transient"){
                    header("Location:Creator/CreateTransientInformation.php?or=$var_or&ctc=$var_crc");
                  }


                  else{$s3 = "template not available!! ";}
              }


  }
}

}?>
<?php
$e = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
// Resident currently selected: from the resident list link, or posted back by this form.
$selected = $preselected;
if ($selected['id'] === '' && !empty($_POST['a1'])) {
  $selected = ['id' => $_POST['a1'], 'first' => $_POST['a2'] ?? '', 'middle' => $_POST['a3'] ?? '', 'last' => $_POST['a4'] ?? ''];
}
$isClear = $s1 === 'Resident is clear!';
$isBlocked = $s1 !== '' && !$isClear;
$step = $selected['id'] === '' ? 1 : ($isClear ? 3 : 2);
$stepClass = function ($n) use ($step, $isBlocked) {
  if ($n < $step) return 'step done';
  if ($n === $step) return $isBlocked ? 'step current bg-danger border-danger' : 'step current';
  return 'step';
};
$chosenForm = $_POST['forms'] ?? '';
$fullName = trim($selected['first'] . ' ' . $selected['middle'] . ' ' . $selected['last']);

// Forms that can be issued without choosing a resident (see the empty-resident branch above).
$noResidentForms = ['Film Making', 'Film Making Permit', 'Shooting Permit', 'Barangay Film Making', 'Barangay Film Making Permit',
  'Transient Information', 'Barangay Transient Information', 'Barangay Transient', 'Working Permit', 'Barangay Working Permit'];

// Open cases that block the clearance, listed in the popup.
$openCases = [];
if ($isBlocked && $selected['id'] !== '') {
  $statusNames = ['1' => 'Mediated 4a', '2' => 'Conciliated 4b', '3' => 'Arbitrated 4a', '4' => 'Arbitrated 4b'];
  $st = $db->prepare("SELECT DISTINCT msi.incident_id, msi.incident_title, msi.date_incident, msi.status
                      FROM ms_incident msi JOIN ms_incident_offender mso ON msi.incident_id = mso.incident_id
                      WHERE msi.status != 5 AND mso.res_ID = ? ORDER BY msi.date_incident DESC");
  $rid = (int) $selected['id'];
  $st->bind_param('i', $rid);
  $st->execute();
  $res = $st->get_result();
  while ($res && $row = $res->fetch_assoc()) {
    $row['status_name'] = $statusNames[(string) $row['status']] ?? 'Open';
    $openCases[] = $row;
  }
}

// One card per form, with its purposes and amounts.
$formCards = [];
$result_ret = mysqli_query($db, "SELECT l.clearance_id, l.clearance_form, s.purpose, s.price
  FROM finance_clearance_list l LEFT JOIN finance_clearance_set s ON s.clearance_id = l.clearance_id
  ORDER BY l.clearance_form, s.purpose");
while ($result_ret && $row_ret = mysqli_fetch_assoc($result_ret)) {
  $cid = $row_ret['clearance_id'];
  $formCards[$cid] = $formCards[$cid] ?? ['clearance_form' => $row_ret['clearance_form'], 'purposes' => null];
  if ($row_ret['purpose'] !== null) {
    $item = $row_ret['purpose'] . ' · ₱' . $row_ret['price'];
    $formCards[$cid]['purposes'] = $formCards[$cid]['purposes'] === null ? $item : $formCards[$cid]['purposes'] . ', ' . $item;
  }
}
$formCards = array_values($formCards);

// Which popup opens when the page loads.
$noResident = isset($_POST['labuleh']) && $selected['id'] === '';
$popup = '';
if ($isBlocked) {
  $popup = 'blocked';
} elseif ($isClear || $s2 !== '' || $s3 !== '') {
  $popup = 'issue';
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Issue clearance</title>
    <link rel="stylesheet" href="../assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/vendor/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/bmis-theme.css?v=<?php echo filemtime(__DIR__ . "/../assets/css/bmis-theme.css"); ?>">
    <style>
      #residentResults tbody tr { cursor: pointer; }
      #residentResults tbody tr.table-active td { background: #e3f5ec; }
      .no-resident .js-needs-resident { display: none; }
    </style>
  </head>
  <body>
    <div class="steps mb-3" aria-label="Progress">
      <div class="<?php echo $stepClass(1); ?>">1 · Resident</div>
      <div class="<?php echo $stepClass(2); ?>">2 · Blotter check</div>
      <div class="<?php echo $stepClass(3); ?>">3 · Form &amp; payment</div>
      <div class="<?php echo $stepClass(4); ?>">4 · Print</div>
    </div>

    <div class="card shadow-sm">
      <div class="card-header d-flex align-items-center justify-content-between gap-2 flex-wrap">
        <span>Find the resident</span>
        <button class="btn btn-sm btn-outline-primary" type="button" id="noResidentBtn" title="Film making, transient information and working permits">Form without a resident</button>
      </div>
      <div class="card-body">
        <form action="index.php" method="post" class="d-flex gap-2 mb-3" role="search">
          <input class="form-control" type="search" name="search" placeholder="First or last name" aria-label="Search resident" value="<?php echo $e($_POST['search'] ?? ''); ?>">
          <button class="btn btn-primary" type="submit" name="searchbtn" id="searchbtn" value="Search"><i class="bi bi-search" aria-hidden="true"></i> Search</button>
        </form>
<?php
$searchRows = [];
// Also after a blotter check, so the results are still there when the popup closes.
$searched = isset($_POST['searchbtn']) || trim($_POST['search'] ?? '') !== '';
if ($searched) {
  $searchq = mysqli_real_escape_string($db, $_POST['search']);
  $squery = "SELECT resident_detail.res_ID, res_fName, res_mName, res_lName, marital_Name,
                    address_Lot_No, address_Block_No, address_Phase_No, address_House_No, address_Street_Name
             FROM resident_detail
             LEFT JOIN resident_address ON resident_detail.res_ID = resident_address.res_ID
             LEFT JOIN ref_marital_status ON resident_detail.marital_ID = ref_marital_status.marital_ID
             WHERE resident_detail.res_fName LIKE '%$searchq%' OR resident_detail.res_lName LIKE '%$searchq%'
             ORDER BY res_lName ASC";
  $res_conf = mysqli_query($db, $squery);
  while ($res_conf && $row6 = mysqli_fetch_assoc($res_conf)) {
    $searchRows[] = $row6;
  }
  if (!$searchRows) {
    echo '<div class="alert alert-warning">Person is not a resident in the Barangay</div>';
  }
}
?>
<?php if ($searchRows) { ?>
        <p class="text-secondary small mb-2">Click a resident to check their blotter records and issue a form.</p>
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0" id="residentResults">
            <thead><tr><th>Name</th><th>Civil status</th><th>Address</th></tr></thead>
            <tbody>
<?php foreach ($searchRows as $row6) {
        $address = trim(implode(' ', array_filter([
          $row6['address_House_No'], $row6['address_Street_Name'],
          $row6['address_Phase_No'] ? 'Phase ' . $row6['address_Phase_No'] : '',
          $row6['address_Block_No'] ? 'Blk ' . $row6['address_Block_No'] : '',
          $row6['address_Lot_No'] ? 'Lot ' . $row6['address_Lot_No'] : '',
        ]))); ?>
              <tr tabindex="0" data-id="<?php echo $e($row6['res_ID']); ?>" data-first="<?php echo $e($row6['res_fName']); ?>" data-middle="<?php echo $e($row6['res_mName']); ?>" data-last="<?php echo $e($row6['res_lName']); ?>">
                <td class="fw-semibold"><?php echo $e($row6['res_lName'] . ', ' . $row6['res_fName'] . ' ' . $row6['res_mName']); ?></td>
                <td><?php echo $e($row6['marital_Name']); ?></td>
                <td><?php echo $e($address); ?></td>
              </tr>
<?php } ?>
            </tbody>
          </table>
        </div>
<?php } elseif (!$searched) { ?>
        <p class="text-secondary mb-0">Search by first or last name, or start from <a href="../Resident_Profiling/resident.php">Residents</a> and choose "Issue clearance".</p>
<?php } ?>
      </div>
    </div>

    <!-- Clicking a resident posts this form: the blotter check. -->
    <form action="index.php" method="post" id="verifyForm" class="d-none">
      <input type="hidden" name="a1"><input type="hidden" name="a2"><input type="hidden" name="a3"><input type="hidden" name="a4">
      <input type="hidden" name="verify_Res" value="Verify Resident">
      <input type="hidden" name="search" value="<?php echo $e($_POST['search'] ?? ''); ?>">
    </form>

    <div class="modal fade" id="issueModal" tabindex="-1" aria-labelledby="issueTitle" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <form action="index.php" method="post" class="modal-content<?php echo $noResident ? ' no-resident' : ''; ?>" id="issueForm">
          <div class="modal-header">
            <h2 class="modal-title h5" id="issueTitle">Issue a form<?php echo $fullName !== '' ? ' for ' . $e($fullName) : ''; ?></h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
<?php if ($isClear) { ?>
            <div class="alert alert-success js-needs-resident" role="status"><i class="bi bi-check-circle" aria-hidden="true"></i> <?php echo $e($s1); ?></div>
<?php } ?>
<?php if ($s2 !== '') { ?>
            <div class="alert alert-warning" role="alert"><?php echo $e($s2); ?></div>
<?php } ?>
<?php if ($s3 !== '') { ?>
            <div class="alert alert-danger" role="alert"><?php echo $e($s3); ?></div>
<?php } ?>
            <p class="text-secondary small d-none" id="noResidentNote">These forms are filled in on the next page without a resident record.</p>
            <input type="hidden" id="a1" name="a1" value="<?php echo $e($selected['id']); ?>">
            <input type="hidden" id="a2" name="a2" value="<?php echo $e($selected['first']); ?>">
            <input type="hidden" id="a3" name="a3" value="<?php echo $e($selected['middle']); ?>">
            <input type="hidden" id="a4" name="a4" value="<?php echo $e($selected['last']); ?>">

            <fieldset class="mb-3">
              <legend class="section-title">Choose form</legend>
              <div class="row g-2">
<?php foreach ($formCards as $i => $row_ret) {
  $id = 'form-' . ($i + 1);
  $needsResident = !in_array($row_ret['clearance_form'], $noResidentForms, true);
?>
                <div class="col-sm-6<?php echo $needsResident ? ' js-needs-resident' : ''; ?>">
                  <input type="radio" class="btn-check" name="forms" id="<?php echo $id; ?>" value="<?php echo $e($row_ret['clearance_form']); ?>" required<?php echo $chosenForm === $row_ret['clearance_form'] ? ' checked' : ''; ?><?php echo $needsResident ? ' data-needs-resident="1"' : ''; ?>>
                  <label class="choice-card" for="<?php echo $id; ?>"><span class="fw-semibold"><?php echo $e($row_ret['clearance_form']); ?></span><?php if ($row_ret['purposes'] !== null) { ?><span class="choice-meta"><?php echo $e($row_ret['purposes']); ?></span><?php } ?></label>
                </div>
<?php } ?>
              </div>
            </fieldset>

            <div class="row g-2">
              <div class="col-6"><label class="form-label required" for="or">OR number</label><input class="form-control" type="number" id="or" name="or" required value="<?php echo $e($_POST['or'] ?? ''); ?>"></div>
              <div class="col-6"><label class="form-label required" for="crc">CTC number</label><input class="form-control" type="number" id="crc" name="crc" required value="<?php echo $e($_POST['crc'] ?? ''); ?>"></div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
            <button class="btn btn-primary" type="submit" id="labuleh" name="labuleh" value="Submit"><i class="bi bi-printer" aria-hidden="true"></i> Continue to print</button>
          </div>
        </form>
      </div>
    </div>

    <div class="modal fade" id="blockedModal" tabindex="-1" aria-labelledby="blockedTitle" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-danger">
          <div class="modal-header bg-danger text-white">
            <h2 class="modal-title h5" id="blockedTitle"><i class="bi bi-x-octagon" aria-hidden="true"></i> Unsettled case detected!</h2>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <p role="alert">A clearance cannot be issued to <strong><?php echo $e($fullName); ?></strong> while these cases are open.</p>
<?php if ($openCases) { ?>
            <ul class="list-group">
<?php foreach ($openCases as $c) { ?>
              <li class="list-group-item d-flex justify-content-between align-items-start gap-2">
                <div>
                  <div class="fw-semibold"><?php echo $e($c['incident_title'] ?: 'Incident #' . $c['incident_id']); ?></div>
                  <div class="small text-secondary">Case #<?php echo (int) $c['incident_id']; ?><?php echo $c['date_incident'] ? ' · ' . $e(date('F j, Y', strtotime($c['date_incident']))) : ''; ?> · <?php echo $e($c['status_name']); ?></div>
                </div>
                <a class="btn btn-sm btn-outline-primary text-nowrap" href="../Peace_and_Order/update_incident.php?edit=<?php echo (int) $c['incident_id']; ?>">View case</a>
              </li>
<?php } ?>
            </ul>
<?php } ?>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>

    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
      (function () {
        var issueForm = document.getElementById('issueForm');
        var issueModal = new bootstrap.Modal(document.getElementById('issueModal'));
        var blockedModal = new bootstrap.Modal(document.getElementById('blockedModal'));

        // Clicking a resident runs the blotter check; the result opens in a popup.
        var verify = document.getElementById('verifyForm');
        var rows = document.querySelectorAll('#residentResults tbody tr');
        function pick(row) {
          rows.forEach(function (r) { r.classList.toggle('table-active', r === row); });
          verify.elements.a1.value = row.dataset.id;
          verify.elements.a2.value = row.dataset.first;
          verify.elements.a3.value = row.dataset.middle;
          verify.elements.a4.value = row.dataset.last;
          verify.submit();
        }
        rows.forEach(function (row) {
          row.addEventListener('click', function () { pick(row); });
          row.addEventListener('keydown', function (ev) { if (ev.key === 'Enter' || ev.key === ' ') { ev.preventDefault(); pick(row); } });
        });

        // Without a resident only the forms that do not need one are offered.
        function setNoResident(on) {
          issueForm.classList.toggle('no-resident', on);
          document.getElementById('noResidentNote').classList.toggle('d-none', !on);
          issueForm.querySelectorAll('[data-needs-resident]').forEach(function (r) {
            r.disabled = on;
            if (on) r.checked = false;
          });
        }
        document.getElementById('noResidentBtn').addEventListener('click', function () {
          ['a1', 'a2', 'a3', 'a4'].forEach(function (k) { issueForm.elements[k].value = ''; });
          document.getElementById('issueTitle').textContent = 'Form without a resident';
          setNoResident(true);
          issueModal.show();
        });
<?php if ($noResident) { ?>
        setNoResident(true);
<?php } ?>
<?php if ($popup === 'issue') { ?>
        issueModal.show();
<?php } elseif ($popup === 'blocked') { ?>
        blockedModal.show();
<?php } ?>
      })();
    </script>
  </body>
</html>
