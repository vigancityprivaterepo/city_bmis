<?php
// Deletes one row of the report open in view.php (which one is kept in the session as
// reportID). Only by a POST from that page carrying the page token, so a plain link or
// another site cannot delete records. The table comes from a fixed list, never the request.
require_once __DIR__ . '/../layout/app.php';
app_require_module('reports');

$report = (int) ($_SESSION['reportID'] ?? 0);
$back = 'view.php?id=' . $report;
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !app_token_ok()) {
    header('Location: ' . $back);
    exit;
}

$tables = [
    2 => ['report_accomplishsment', 'accom_ID'],
    14 => ['report_cov', 'cov_ID'],
    12 => ['report_attendancemonitoring', 'attendancemonitoring_id'],
    7 => ['ref_manilabay', 'mb_ID'],
];
$id = (int) ($_POST['id'] ?? 0);
if (isset($tables[$report]) && $id > 0) {
    [$table, $key] = $tables[$report];
    run($db, "DELETE FROM `$table` WHERE `$key` = ?", 'i', $id);
}
header('Location: ' . $back);
exit;
