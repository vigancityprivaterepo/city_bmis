<?php
// Downloads a file attached to a report (report_data). PDFs and images open in the
// browser; anything else is sent as a download, never as a page, so an uploaded HTML
// or script file cannot run in BMIS.
require __DIR__ . '/../db.php';

$id = (int) ($_GET['id'] ?? 0);
$st = mysqli_prepare($db, 'SELECT Title, reportdata_type, reportdata_use FROM report_data WHERE reportdata_id = ?');
mysqli_stmt_bind_param($st, 'i', $id);
mysqli_stmt_execute($st);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($st));
if (!$row) {
    http_response_code(404);
    exit('File not found.');
}

$inline = ['application/pdf', 'image/jpeg', 'image/png', 'image/gif', 'image/webp'];
$type = strtolower(trim((string) $row['reportdata_type']));
$safe = in_array($type, $inline, true);
$name = preg_replace('/[^A-Za-z0-9._ -]+/', '_', (string) $row['Title']) ?: 'attachment';
header('Content-Type: ' . ($safe ? $type : 'application/octet-stream'));
header('X-Content-Type-Options: nosniff');
header('Content-Disposition: ' . ($safe ? 'inline' : 'attachment') . '; filename="' . $name . '"');
echo $row['reportdata_use'];
