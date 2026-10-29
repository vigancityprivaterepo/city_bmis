<?php
$s3="";
include 'connection.php';
if(isset($_POST['print'])){
  $startd = $_POST['from'];
  $endd = $_POST['to'];
  if($startd=="" || $endd==""){
    $s3="PLease Choose a date to be printed!";
  }

  else{
    header("Location:logs.php?startd=$startd&endd=$endd");
  }

}

$s1="";?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Release logs</title>
    <link rel="stylesheet" href="../assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/vendor/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/bmis-theme.css?v=<?php echo filemtime(__DIR__ . "/../assets/css/bmis-theme.css"); ?>">
  </head>
  <body>
<?php $e = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }; ?>
    <div class="card shadow-sm mb-3">
      <div class="card-body">
        <p class="text-secondary">Forms and clearances released between two dates (both days included).</p>
        <form name="search" method="post" class="row g-2 align-items-end">
          <div class="col-sm-4 col-lg-3">
            <label class="form-label" for="from">From</label>
            <input class="form-control" type="date" id="from" name="from" value="<?php echo $e($_POST['from'] ?? ''); ?>">
          </div>
          <div class="col-sm-4 col-lg-3">
            <label class="form-label" for="to">To</label>
            <input class="form-control" type="date" id="to" name="to" value="<?php echo $e($_POST['to'] ?? ''); ?>">
          </div>
          <div class="col-sm-4 col-lg-6 d-flex gap-2">
            <button class="btn btn-primary" type="submit" name="search" value="SEARCH"><i class="bi bi-search" aria-hidden="true"></i> Search</button>
            <button class="btn btn-outline-primary" type="submit" name="print" value="PRINT"><i class="bi bi-printer" aria-hidden="true"></i> Print</button>
          </div>
        </form>
<?php if ($s3 !== '') { ?>
        <div class="alert alert-warning mt-3 mb-0"><?php echo $e($s3); ?></div>
<?php } ?>
      </div>
    </div>
<?php
if (isset($_POST['search'])) {
  $startd = mysqli_real_escape_string($db, $_POST['from'] ?? '');
  $endd = mysqli_real_escape_string($db, $_POST['to'] ?? '');
  // End date is inclusive: BETWEEN '...' AND 'YYYY-MM-DD' stopped at midnight
  // and hid everything released on the last day.
  $sss = "SELECT res_fName, res_mName, res_lName, fcl.clearance_form, fcs.purpose, fcs.price, release_Date
          FROM form_release
          LEFT JOIN resident_detail rd ON form_release.res_ID = rd.res_ID
          LEFT JOIN finance_clearance_list fcl ON fcl.clearance_id = form_release.form_ID
          LEFT JOIN finance_clearance_set fcs ON fcs.purpose_id = form_release.purpose_ID
          WHERE release_Date >= '$startd' AND release_Date < DATE_ADD('$endd', INTERVAL 1 DAY)
          ORDER BY release_Date DESC";
  $query = mysqli_query($db, $sss);
  $count = $query ? mysqli_num_rows($query) : 0;
?>
    <div class="card shadow-sm">
      <div class="card-header d-flex justify-content-between"><span>Released forms</span><span class="text-secondary fw-normal"><?php echo $count; ?> found</span></div>
<?php if ($count > 0) { ?>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead><tr><th>Name</th><th>Clearance</th><th>Purpose</th><th class="text-end">Price</th><th>Date</th></tr></thead>
          <tbody>
<?php while ($row = mysqli_fetch_array($query)) { ?>
            <tr>
              <td class="fw-semibold"><?php echo $e($row['res_fName'] . ' ' . $row['res_mName'] . ' ' . $row['res_lName']); ?></td>
              <td><?php echo $e($row['clearance_form']); ?></td>
              <td><?php echo $e($row['purpose']); ?></td>
              <td class="text-end"><?php echo $row['price'] !== null ? '₱' . $e($row['price']) : ''; ?></td>
              <td><?php echo $e($row['release_Date']); ?></td>
            </tr>
<?php } ?>
          </tbody>
        </table>
      </div>
<?php } else { ?>
      <div class="card-body text-secondary">No Record Found!!</div>
<?php } ?>
    </div>
<?php } ?>
  </body>
</html>
