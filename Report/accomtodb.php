<?php
// Saves an accomplishment report posted by accomplishmentUI.php. Only a submitted report
// with a narrative is saved (opening this address used to add a blank report).
session_start();
include('dbcon.php');
require_once __DIR__ . '/../layout/print_header.php';

$m = trim((string) ($_POST['m'] ?? ''));
$y = (int) ($_POST['y'] ?? 0);
$n = trim((string) ($_POST['n'] ?? ''));
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $n === '') {
    http_response_code(400);
    exit('Nothing to save: write the narrative first.');
}

$brgy = print_place()['brgy'];
$com = (string) ($_SESSION['committee'] ?? '');
$pos = (string) ($_SESSION['position'] ?? '');
$d = date('Y-m-d H:i:s');
$st = mysqli_prepare($db, 'INSERT INTO report_accomplishsment (name_barangay, date_save, month, year, narrative, committee, position) VALUES (?, ?, ?, ?, ?, ?, ?)');
mysqli_stmt_bind_param($st, 'sssisss', $brgy, $d, $m, $y, $n, $com, $pos);
echo mysqli_stmt_execute($st) ? 'Successfully Saved!' : 'ERROR IN SAVING FILE!';
