<?php
// Release logs: forms and clearances released between two dates (both days included).
// Opens on this month; Search narrows the dates, Print sends them to logs.php.
include 'connection.php';
require_once __DIR__ . '/../layout/app.php';

$s3 = '';
if (isset($_POST['print'])) {
    $startd = $_POST['from'] ?? '';
    $endd = $_POST['to'] ?? '';
    if ($startd === '' || $endd === '') {
        $s3 = 'Choose both dates to print.';
    } else {
        header('Location: logs.php?startd=' . rawurlencode($startd) . '&endd=' . rawurlencode($endd));
        exit;
    }
}

$validDate = function ($s) {
    $d = DateTime::createFromFormat('!Y-m-d', (string) $s);
    return $d && $d->format('Y-m-d') === $s ? $s : null;
};
$from = $validDate($_POST['from'] ?? '') ?? date('Y-m-01');
$to = $validDate($_POST['to'] ?? '') ?? date('Y-m-d');
// End date is inclusive: BETWEEN '...' AND 'YYYY-MM-DD' stopped at midnight and hid the last day.
$rows = all_rows($db, "SELECT rd.res_fName, rd.res_mName, rd.res_lName, fcl.clearance_form, fcs.purpose, fcs.price, fr.release_Date, fr.or_number, fr.amount_paid
                       FROM form_release fr
                       LEFT JOIN resident_detail rd ON fr.res_ID = rd.res_ID
                       LEFT JOIN finance_clearance_list fcl ON fcl.clearance_id = fr.form_ID
                       LEFT JOIN finance_clearance_set fcs ON fcs.purpose_id = fr.purpose_ID
                       WHERE fr.release_Date >= ? AND fr.release_Date < DATE_ADD(?, INTERVAL 1 DAY)
                       ORDER BY fr.release_Date DESC", 'ss', $from, $to);
$collected = 0;
$withOr = 0;
foreach ($rows as $r) {
    $collected += (float) ($r['amount_paid'] ?? $r['price'] ?? 0);
    $withOr += ($r['or_number'] ?? '') !== '' ? 1 : 0;
}
$range = date('M j, Y', strtotime($from)) . ($from !== $to ? ' to ' . date('M j, Y', strtotime($to)) : '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo app_head('Release logs'); ?>
</head>
<body>
<?php if ($s3 !== '') { ?>
    <div class="alert alert-warning" role="alert"><?php echo e($s3); ?></div>
<?php } ?>
<?php
    echo ui_actions('<a class="btn btn-outline-primary" href="Report.php"><i class="bi bi-bar-chart" aria-hidden="true"></i> Clearance report</a><a class="btn btn-primary" href="index.php"><i class="bi bi-plus-lg" aria-hidden="true"></i> Issue clearance</a>');
    echo ui_stats([
        ['label' => 'Released, ' . $range, 'value' => count($rows), 'icon' => 'file-earmark-check-fill', 'tone' => 'ink', 'id' => 'foundCount'],
        ['label' => 'Collected', 'value' => peso($collected), 'icon' => 'cash-coin', 'tone' => 'green'],
        ['label' => 'With an OR number', 'value' => $withOr, 'icon' => 'receipt', 'tone' => 'teal'],
    ]);
    $filter = '<form name="search" method="post" class="d-flex flex-wrap align-items-end gap-2">'
        . '<div><label class="form-label" for="from">From</label><input class="form-control" type="date" id="from" name="from" value="' . e($from) . '"></div>'
        . '<div><label class="form-label" for="to">To</label><input class="form-control" type="date" id="to" name="to" value="' . e($to) . '"></div>'
        . '<button class="btn btn-primary" type="submit" name="search" value="SEARCH">Show</button>'
        . '<button class="btn btn-outline-primary" type="submit" name="print" value="PRINT"><i class="bi bi-printer" aria-hidden="true"></i> Print</button></form>';
    echo ui_toolbar('releases', $filter, 'release-log-' . $from . '-to-' . $to, 'Search names, clearances, OR', true);
?>
<?php if (!$rows) { ?>
    <div class="list-empty">Nothing was released from <?php echo e($range); ?>.</div>
<?php } else { ?>
    <div class="table-responsive">
        <table class="table list-rows" data-list="releases">
            <thead><tr><th>Released to</th><th>Clearance</th><th>Purpose</th><th>OR number</th><th class="text-end">Amount</th><th class="text-nowrap">Date released</th></tr></thead>
            <tbody>
<?php foreach ($rows as $row) {
        $name = trim(preg_replace('/\s+/', ' ', $row['res_fName'] . ' ' . $row['res_mName'] . ' ' . $row['res_lName']));
        $amount = $row['amount_paid'] ?? $row['price']; ?>
                <tr>
                    <td><div class="row-name"><span class="row-icon" aria-hidden="true"><i class="bi bi-file-earmark-check-fill"></i></span><div class="row-title"><?php echo $name !== '' ? e($name) : '<span class="text-secondary">No resident</span>'; ?></div></div></td>
                    <td><?php echo e($row['clearance_form']); ?></td>
                    <td><?php echo $row['purpose'] !== null ? e($row['purpose']) : '<span class="text-secondary">&ndash;</span>'; ?></td>
                    <td><?php echo ($row['or_number'] ?? '') !== '' ? e($row['or_number']) : '<span class="text-secondary">&ndash;</span>'; ?></td>
                    <td class="text-end text-nowrap"><?php echo $amount !== null ? peso($amount) : '<span class="text-secondary">&ndash;</span>'; ?></td>
                    <td class="text-nowrap"><?php echo e(date('M j, Y', strtotime($row['release_Date']))); ?><div class="row-sub"><?php echo e(date('g:i A', strtotime($row['release_Date']))); ?></div></td>
                </tr>
<?php } ?>
            </tbody>
        </table>
    </div>
    <?php echo ui_pager('releases'); ?>
<?php } ?>
</body>
</html>
