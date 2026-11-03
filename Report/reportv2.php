<?php
// Residents list (Report folder): name, gender, citizenship, occupation and status,
// searchable and sortable, with links to the resident's profile and edit page.
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include('dbcon.php');

$e = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
$result = mysqli_query($db, "SELECT rd.res_ID, rd.res_fName, rd.res_mName, rd.res_lName, sfx.suffix, rg.gender_Name,
        rc.country_citizenship, ro.occupation_Name, ros.occuStat_Name
    FROM resident_detail rd
    LEFT JOIN ref_suffixname sfx ON rd.suffix_ID = sfx.suffix_ID
    LEFT JOIN ref_gender rg ON rd.gender_ID = rg.gender_ID
    LEFT JOIN ref_occupation ro ON rd.occupation_ID = ro.occupation_ID
    LEFT JOIN ref_occupation_status ros ON rd.occuStat_ID = ros.occuStat_ID
    LEFT JOIN ref_country rc ON rd.country_ID = rc.country_ID
    ORDER BY rd.res_lName, rd.res_fName");
$canEdit = ($_SESSION['position'] ?? '') !== 'Barangay Captain';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Residents</title>
    <link href="nf/css/bootstrap.min.css" rel="stylesheet">
    <link href="nf/vendor/css/dataTables.bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid">
        <div class="table-responsive">
            <table class="table table-bordered" id="mytable">
                <thead>
                    <tr><th>Name</th><th>Gender</th><th>Citizenship</th><th>Occupation</th><th>Status</th><th>Action</th></tr>
                </thead>
                <tbody>
<?php while ($result && $row = mysqli_fetch_assoc($result)) {
    $suffix = ($row['suffix'] && $row['suffix'] !== 'N/A') ? ' ' . $row['suffix'] : ''; ?>
                    <tr>
                        <td><?php echo $e(trim(preg_replace('/\s+/', ' ', $row['res_fName'] . ' ' . $row['res_mName'] . ' ' . $row['res_lName'] . $suffix))); ?></td>
                        <td><?php echo $e($row['gender_Name']); ?></td>
                        <td><?php echo $e($row['country_citizenship']); ?></td>
                        <td><?php echo $e($row['occupation_Name']); ?></td>
                        <td><?php echo $e($row['occuStat_Name']); ?></td>
                        <td>
                            <div class="btn-group">
                                <a href="../Resident_Profiling/profile-final.php?id=<?php echo (int) $row['res_ID']; ?>" class="btn btn-primary btn-xs">View</a>
<?php if ($canEdit) { ?>
                                <a href="../Resident_Profiling/Edit.php?id=<?php echo (int) $row['res_ID']; ?>" class="btn btn-info btn-xs">Edit</a>
<?php } ?>
                            </div>
                        </td>
                    </tr>
<?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="nf/jquery/jquery-3.3.1.min.js"></script>
    <script src="nf/js/bootstrap.min.js"></script>
    <script src="nf/vendor/js/jquery.dataTables.min.js"></script>
    <script src="nf/vendor/js/dataTables.bootstrap.min.js"></script>
    <script>
    $(function () {
        $('#mytable').DataTable({ order: [[0, 'asc']], columnDefs: [{ orderable: false, targets: 5 }] });
    });
    </script>
</body>
</html>
