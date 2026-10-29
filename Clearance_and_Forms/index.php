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
    </style>
  </head>
  <body>
    <div class="steps mb-3" aria-label="Progress">
      <div class="<?php echo $stepClass(1); ?>">1 · Resident</div>
      <div class="<?php echo $stepClass(2); ?>">2 · Blotter check</div>
      <div class="<?php echo $stepClass(3); ?>">3 · Form &amp; payment</div>
      <div class="<?php echo $stepClass(4); ?>">4 · Print</div>
    </div>

<?php if ($s1 !== '' || $s2 !== '' || $s3 !== '') { ?>
    <div class="mb-3">
<?php if ($isClear) { ?>
      <div class="alert alert-success mb-2" role="status"><i class="bi bi-check-circle" aria-hidden="true"></i> <?php echo $e($s1); ?></div>
<?php } elseif ($isBlocked) { ?>
      <div class="alert alert-danger mb-2" role="alert"><i class="bi bi-x-octagon" aria-hidden="true"></i> <?php echo $e($s1); ?></div>
<?php } ?>
<?php if ($s2 !== '') { ?>
      <div class="alert alert-warning mb-2" role="alert"><?php echo $e($s2); ?></div>
<?php } ?>
<?php if ($s3 !== '') { ?>
      <div class="alert alert-danger mb-2" role="alert"><?php echo $e($s3); ?></div>
<?php } ?>
    </div>
<?php } ?>

    <div class="row g-3">
      <div class="col-lg-7">
        <div class="card shadow-sm h-100">
          <div class="card-header">1 · Find the resident</div>
          <div class="card-body">
            <form action="index.php" method="post" class="d-flex gap-2 mb-3" role="search">
              <input class="form-control" type="search" name="search" placeholder="First or last name" aria-label="Search resident" value="<?php echo $e($_POST['search'] ?? ''); ?>">
              <button class="btn btn-primary" type="submit" name="searchbtn" id="searchbtn" value="Search"><i class="bi bi-search" aria-hidden="true"></i> Search</button>
            </form>
<?php
$searchRows = [];
if (isset($_POST['searchbtn'])) {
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
            <p class="text-secondary small mb-2">Click a resident to select them.</p>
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
<?php } elseif (!isset($_POST['searchbtn'])) { ?>
            <p class="text-secondary mb-0">Search by first or last name, or start from <a href="../Resident_Profiling/resident.php">Residents</a> and choose "Issue clearance".</p>
<?php } ?>
          </div>
        </div>
      </div>

      <div class="col-lg-5">
        <form action="index.php" method="post" class="card shadow-sm h-100">
          <div class="card-header">2–3 · Check, choose form, payment</div>
          <div class="card-body">
            <input type="hidden" id="a1" readonly="readonly" name="a1" value="<?php echo $e($selected['id']); ?>">
            <div class="row g-2 mb-3">
              <div class="col-4"><label class="form-label" for="a2">First name</label><input class="form-control" id="a2" readonly="readonly" name="a2" value="<?php echo $e($selected['first']); ?>"></div>
              <div class="col-4"><label class="form-label" for="a3">Middle name</label><input class="form-control" id="a3" readonly="readonly" name="a3" value="<?php echo $e($selected['middle']); ?>"></div>
              <div class="col-4"><label class="form-label" for="a4">Last name</label><input class="form-control" id="a4" readonly="readonly" name="a4" value="<?php echo $e($selected['last']); ?>"></div>
            </div>
            <button class="btn btn-outline-primary w-100 mb-3" type="submit" id="verify_Res" name="verify_Res" value="Verify Resident" formnovalidate><i class="bi bi-shield-check" aria-hidden="true"></i> Check blotter records</button>

            <fieldset class="mb-3">
              <legend class="section-title">Choose form</legend>
              <div class="row g-2">
<?php
$sql_ret = "SELECT clearance_form, purpose, price FROM finance_clearance_list
            LEFT JOIN finance_clearance_set ON finance_clearance_list.clearance_id = finance_clearance_set.clearance_id";
$result_ret = mysqli_query($db, $sql_ret);
$i = 0;
while ($result_ret && $row_ret = mysqli_fetch_assoc($result_ret)) {
  $i++;
  $id = 'form-' . $i;
  $meta = trim(($row_ret['purpose'] ?? '') . ($row_ret['price'] !== null ? ' · ₱' . $row_ret['price'] : ''));
?>
                <div class="col-6">
                  <input type="radio" class="btn-check" name="forms" id="<?php echo $id; ?>" value="<?php echo $e($row_ret['clearance_form']); ?>"<?php echo $chosenForm === $row_ret['clearance_form'] ? ' checked' : ''; ?>>
                  <label class="choice-card" for="<?php echo $id; ?>"><span class="fw-semibold"><?php echo $e($row_ret['clearance_form']); ?></span><?php if ($meta !== '') { ?><span class="choice-meta"><?php echo $e($meta); ?></span><?php } ?></label>
                </div>
<?php } ?>
              </div>
            </fieldset>

            <div class="row g-2 mb-3">
              <div class="col-6"><label class="form-label required" for="or">OR number</label><input class="form-control" type="number" id="or" name="or" required value="<?php echo $e($_POST['or'] ?? ''); ?>"></div>
              <div class="col-6"><label class="form-label required" for="crc">CTC number</label><input class="form-control" type="number" id="crc" name="crc" required value="<?php echo $e($_POST['crc'] ?? ''); ?>"></div>
            </div>
            <button class="btn btn-primary w-100" type="submit" id="labuleh" name="labuleh" value="Submit"><i class="bi bi-printer" aria-hidden="true"></i> Continue to print</button>
          </div>
        </form>
      </div>
    </div>

    <script>
      // Selecting a search result fills the resident fields (same as before).
      (function () {
        var rows = document.querySelectorAll('#residentResults tbody tr');
        function pick(row) {
          document.getElementById('a1').value = row.dataset.id;
          document.getElementById('a2').value = row.dataset.first;
          document.getElementById('a3').value = row.dataset.middle;
          document.getElementById('a4').value = row.dataset.last;
          rows.forEach(function (r) { r.classList.toggle('table-active', r === row); });
        }
        rows.forEach(function (row) {
          row.addEventListener('click', function () { pick(row); });
          row.addEventListener('keydown', function (ev) { if (ev.key === 'Enter' || ev.key === ' ') { ev.preventDefault(); pick(row); } });
        });
      })();
    </script>
  </body>
</html>
