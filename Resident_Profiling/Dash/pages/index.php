<?php
// Dashboard: the barangay's population register, by age group, as one ledger sheet.
// Replaces the coloured SB Admin panels and the pie chart. Age bands: infants under 1,
// children 1-12, teens 13-19, adults 20-59, senior citizens 60 and over (the old page
// counted 12-year-olds as senior citizens).
include('connections.php');

$groups = [
    'infant' => ['Infants', 'under 1 year'],
    'child' => ['Children', '1 to 12 years'],
    'teen' => ['Teens', '13 to 19 years'],
    'adult' => ['Adults', '20 to 59 years'],
    'senior' => ['Senior citizens', '60 years and over'],
];
$counts = array_fill_keys(array_keys($groups), 0);
$unknown = 0;
$total = 0;
$today = new DateTime('today');
$result = mysqli_query($db, 'SELECT res_Bday FROM resident_detail');
while ($result && $row = mysqli_fetch_assoc($result)) {
    $total++;
    $bday = DateTime::createFromFormat('!Y-m-d', (string) $row['res_Bday']);
    if (!$bday || $bday > $today) {
        $unknown++;
        continue;
    }
    $age = $bday->diff($today)->y;
    $key = $age < 1 ? 'infant' : ($age <= 12 ? 'child' : ($age <= 19 ? 'teen' : ($age <= 59 ? 'adult' : 'senior')));
    $counts[$key]++;
}
$largest = $counts ? max($counts) : 0;
$e = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
    <link rel="stylesheet" href="../../../assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../../assets/vendor/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../../../assets/css/bmis-theme.css?v=<?php echo filemtime(__DIR__ . '/../../../assets/css/bmis-theme.css'); ?>">
</head>
<body>
    <div class="row g-3">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-baseline gap-2">
                    <span>Population register</span>
                    <span class="fw-normal text-secondary small">As of <?php echo $e(date('F j, Y')); ?></span>
                </div>
<?php if ($total === 0) { ?>
                <div class="card-body text-secondary">No residents recorded yet. They appear here once added under Residents.</div>
<?php } else { ?>
                <div class="table-responsive">
                    <table class="table align-middle mb-0" id="register">
                        <thead><tr><th>Age group</th><th style="width: 40%">Share of residents</th><th class="text-end">Residents</th></tr></thead>
                        <tbody>
<?php foreach ($groups as $key => [$label, $band]) {
        $n = $counts[$key];
        $pct = $total ? round($n / $total * 100) : 0; ?>
                            <tr>
                                <td><span class="fw-semibold"><?php echo $e($label); ?></span> <span class="text-secondary small"><?php echo $e($band); ?></span></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1" style="height: 8px" role="progressbar" aria-label="<?php echo $e($label); ?> share of residents" aria-valuenow="<?php echo $pct; ?>" aria-valuemin="0" aria-valuemax="100">
                                            <div class="progress-bar bg-success" style="width: <?php echo $largest ? round($n / $largest * 100) : 0; ?>%"></div>
                                        </div>
                                        <span class="small text-secondary text-end" style="width: 3rem"><?php echo $pct; ?>%</span>
                                    </div>
                                </td>
                                <td class="text-end fs-5 fw-semibold" data-group="<?php echo $key; ?>"><?php echo number_format($n); ?></td>
                            </tr>
<?php } ?>
<?php if ($unknown) { ?>
                            <tr>
                                <td><span class="fw-semibold">Birthday not recorded</span></td>
                                <td></td>
                                <td class="text-end fs-5 fw-semibold"><?php echo number_format($unknown); ?></td>
                            </tr>
<?php } ?>
                        </tbody>
                        <tfoot><tr><td colspan="2" class="fw-bold">Total residents</td><td class="text-end fs-5 fw-bold" id="totalResidents"><?php echo number_format($total); ?></td></tr></tfoot>
                    </table>
                </div>
<?php } ?>
            </div>
        </div>
    </div>
</body>
</html>
