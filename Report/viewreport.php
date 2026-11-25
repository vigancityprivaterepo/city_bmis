<?php
// Reports: the government reports this account files, each with its list of saved
// reports and a way to start a new one. Which reports an account sees comes from
// report_list (by position; councilors by committee), as before. The report pages
// themselves are unchanged and open from here.
require_once __DIR__ . '/../layout/app.php';
app_require_module('reports');
include __DIR__ . '/official.php'; // the signatories' names the printouts read from the session

// The position ID the older report pages read from the session (was checkposition.php,
// whose councilor branches compared the position instead of the committee).
$position = $_SESSION['position'] ?? '';
$byPosition = ['Barangay Secretary' => 3, 'Barangay Captain' => 2, 'Barangay Treasurer' => 4];
$byCommittee = ['Peace and Order' => 9, 'Health and Sanitation' => 12, 'Agriculture' => 11, 'Infrastructure' => 15, 'Budget & Appropriation' => 14, 'Education' => 10];
$pID = $byPosition[$position] ?? ($position === 'Barangay Councilor' ? ($byCommittee[bmis_committee_canonical($_SESSION['committee'] ?? '')] ?? 0) : 0);
$_SESSION['position_ID'] = $pID;

// What each report offers: its list, and how a new one is made.
$reports = [];
foreach (all_rows($db, 'SELECT DISTINCT r.report_ID, r.report_Name FROM ref_report r INNER JOIN report_list l ON l.report_ID = r.report_ID WHERE l.position_ID = ? ORDER BY r.report_Name', 'i', $pID) as $r) {
    $id = (int) $r['report_ID'];
    $reports[] = ['name' => $r['report_Name'], 'list' => "view.php?id=$id", 'new' => ['Create new', "createnew.php?id=$id"]];
}
// "Others" (report 15): councilors upload a file instead of filling a form.
if (one_row($db, 'SELECT 1 AS x FROM report_list WHERE report_ID = 15 AND position_ID = ?', 'i', $pID)) {
    $reports[] = ['name' => 'Other reports (uploaded files)', 'list' => 'view.php?id=15', 'new' => ['Upload file', 'uploadfile.php?id=15']];
}
if (in_array($pID, [3, 4], true)) {
    $reports[] = ['name' => 'Statement of Fund Operation', 'list' => 'viewfinance.php?id=16', 'new' => null];
    $reports[] = ['name' => 'Itemized Monthly Collection and Disbursement', 'list' => 'viewfinance.php?id=17', 'new' => null];
}
if ($pID === 3 || $position === 'Barangay Health Worker') {
    $reports[] = ['name' => 'Resident Information Report', 'list' => 'res.php', 'new' => null];
}
usort($reports, function ($a, $b) { return strcasecmp($a['name'], $b['name']); });
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo app_head('Reports'); ?>
</head>
<body>
    <?php echo app_alert(app_take_flash()); ?>
<?php
    if ($pID === 3) {
        echo ui_actions('<a class="btn btn-outline-primary" href="../Clearance_and_Forms/inputLogo.php">Logos</a>');
    }
    echo ui_toolbar('reports', '', '', 'Search reports');
?>
<?php if (!$reports) { ?>
    <div class="list-empty">No reports are set up for your position.</div>
<?php } else { ?>
    <div class="table-responsive">
        <table class="table list-rows" data-list="reports">
            <thead><tr><th>Report</th><th data-no-export><span class="visually-hidden">Actions</span></th></tr></thead>
            <tbody>
<?php foreach ($reports as $r) { ?>
                <tr>
                    <td><div class="row-name"><div class="row-title"><?php echo e($r['name']); ?></div></div></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-outline-primary" href="<?php echo e($r['list']); ?>">Saved reports</a>
<?php if ($r['new']) { ?>
                        <a class="btn btn-sm btn-primary" href="<?php echo e($r['new'][1]); ?>"><?php echo e($r['new'][0]); ?></a>
<?php } ?>
                    </td>
                </tr>
<?php } ?>
            </tbody>
        </table>
    </div>
    <?php echo ui_pager('reports'); ?>
<?php } ?>
</body>
</html>
