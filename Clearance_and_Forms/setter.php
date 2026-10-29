<?php
include 'connection.php';
$s1 = "";
$ok = false;

if (isset($_POST['labuleh'])) {
  $brgy_Name = trim($_POST['a1'] ?? '');
  $citymun_Name = trim($_POST['a2'] ?? '');
  $province_Name = trim($_POST['a3'] ?? '');
  if ($brgy_Name === '') {
    $s1 = "Search and choose a barangay from the list first.";
  } else {
    $st = $db->prepare("UPDATE brgy_address_info SET brgy_Name = ?, citymun_Name = ?, province_Name = ? WHERE caller_Code = 'setter'");
    $st->bind_param('sss', $brgy_Name, $citymun_Name, $province_Name);
    if ($st->execute()) {
      $ok = true;
      $s1 = "Address saved. Clearances and reports now show Barangay $brgy_Name, $citymun_Name, $province_Name.";
    } else {
      $s1 = "Saving the address failed. Please try again.";
    }
  }
}

$current = mysqli_fetch_assoc(mysqli_query($db, "SELECT brgy_Name, citymun_Name, province_Name FROM brgy_address_info WHERE caller_Code = 'setter'"))
  ?: ['brgy_Name' => '', 'citymun_Name' => '', 'province_Name' => ''];

$results = null;
$searchq = trim($_POST['search'] ?? '');
if (isset($_POST['searchbtn'])) {
  $results = [];
  $like = '%' . $searchq . '%';
  $st = $db->prepare("SELECT brgy_Name, citymun_Name, province_Name
                      FROM ref_brgy rb
                      LEFT JOIN ref_citymun rf ON rb.citymun_Code = rf.citymun_Code
                      LEFT JOIN ref_province rp ON rp.province_Code = rb.province_Code
                      WHERE brgy_Name LIKE ? OR citymun_Name LIKE ? OR province_Name LIKE ?
                      ORDER BY brgy_Name ASC");
  $st->bind_param('sss', $like, $like, $like);
  $st->execute();
  $res = $st->get_result();
  while ($res && $row = $res->fetch_assoc()) {
    $results[] = $row;
  }
}
$e = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Set up barangay address</title>
    <link rel="stylesheet" href="../assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/vendor/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/bmis-theme.css?v=<?php echo filemtime(__DIR__ . "/../assets/css/bmis-theme.css"); ?>">
    <style>
      #table tbody tr { cursor: pointer; }
    </style>
  </head>
  <body>
<?php if ($s1 !== '') { ?>
    <div class="alert <?php echo $ok ? 'alert-success' : 'alert-danger'; ?>" role="<?php echo $ok ? 'status' : 'alert'; ?>"><?php echo $e($s1); ?></div>
<?php } ?>

    <div class="card shadow-sm">
      <div class="card-header bg-white py-3">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
          <div>
            <div class="text-secondary small fw-normal">Current address, used on clearances and reports</div>
            <div class="fs-5" id="currentAddress">
<?php if ($current['brgy_Name'] !== '') { ?>
              <i class="bi bi-geo-alt text-success" aria-hidden="true"></i> Barangay <?php echo $e($current['brgy_Name']); ?>,
              <span class="fw-normal"><?php echo $e(ucwords(strtolower($current['citymun_Name']))); ?>, <?php echo $e(ucwords(strtolower($current['province_Name']))); ?></span>
<?php } else { ?>
              <span class="text-secondary fw-normal">Not set yet</span>
<?php } ?>
            </div>
          </div>
          <form action="setter.php" method="post" class="d-flex gap-2 flex-grow-1" style="max-width: 520px" role="search">
            <input class="form-control" type="search" name="search" placeholder="Search barangay, municipality or province" aria-label="Search barangay" value="<?php echo $e($searchq); ?>">
            <button class="btn btn-primary text-nowrap" type="submit" name="searchbtn" id="searchbtn" value="Search"><i class="bi bi-search" aria-hidden="true"></i> Search</button>
          </form>
        </div>
      </div>
<?php if ($results === null) { ?>
      <div class="card-body text-secondary">Search for the barangay, then click it in the list to change the address.</div>
<?php } elseif (!$results) { ?>
      <div class="card-body text-secondary">No barangay matches "<?php echo $e($searchq); ?>".</div>
<?php } else { ?>
      <div class="table-responsive">
        <table id="table" class="table table-hover align-middle mb-0">
          <thead><tr><th>Barangay</th><th>Municipality</th><th>Province</th><th class="text-end"><?php echo count($results); ?> found</th></tr></thead>
          <tbody>
<?php foreach ($results as $row) {
        $isCurrent = strcasecmp($row['brgy_Name'], $current['brgy_Name']) === 0 && strcasecmp($row['citymun_Name'], $current['citymun_Name']) === 0; ?>
            <tr tabindex="0" data-brgy="<?php echo $e($row['brgy_Name']); ?>" data-citymun="<?php echo $e($row['citymun_Name']); ?>" data-province="<?php echo $e($row['province_Name']); ?>">
              <td class="fw-semibold"><?php echo $e($row['brgy_Name']); ?></td>
              <td><?php echo $e($row['citymun_Name']); ?></td>
              <td><?php echo $e($row['province_Name']); ?></td>
              <td class="text-end">
<?php if ($isCurrent) { ?>
                <span class="badge text-bg-success">Current</span>
<?php } else { ?>
                <span class="btn btn-sm btn-outline-primary">Use this</span>
<?php } ?>
              </td>
            </tr>
<?php } ?>
          </tbody>
        </table>
      </div>
<?php } ?>
    </div>

    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmTitle" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <form action="setter.php" method="post" class="modal-content">
          <div class="modal-header">
            <h2 class="modal-title h5" id="confirmTitle">Change barangay address</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <p>Clearances, forms and reports will show this address:</p>
            <div class="row g-2">
              <div class="col-12"><label class="form-label" for="a1">Barangay</label><input class="form-control" type="text" id="a1" readonly name="a1"></div>
              <div class="col-6"><label class="form-label" for="a2">Municipality</label><input class="form-control" type="text" id="a2" readonly name="a2"></div>
              <div class="col-6"><label class="form-label" for="a3">Province</label><input class="form-control" type="text" id="a3" readonly name="a3"></div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
            <button class="btn btn-primary" type="submit" id="labuleh" name="labuleh"><i class="bi bi-check-lg" aria-hidden="true"></i> Save address</button>
          </div>
        </form>
      </div>
    </div>

    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
      (function () {
        var modal = new bootstrap.Modal(document.getElementById('confirmModal'));
        function pick(row) {
          document.getElementById('a1').value = row.dataset.brgy;
          document.getElementById('a2').value = row.dataset.citymun;
          document.getElementById('a3').value = row.dataset.province;
          modal.show();
        }
        document.querySelectorAll('#table tbody tr').forEach(function (row) {
          row.addEventListener('click', function () { pick(row); });
          row.addEventListener('keydown', function (ev) { if (ev.key === 'Enter' || ev.key === ' ') { ev.preventDefault(); pick(row); } });
        });
      })();
    </script>
  </body>
</html>
