<?php
// Serves the barangay logo stored in ref_logo for the sidebar header.
session_start(['read_and_close' => true]);
if (empty($_SESSION['id'])) {
	http_response_code(403);
	exit;
}
require __DIR__ . '/../db.php';
$result = mysqli_query($db, "SELECT logo_img FROM ref_logo WHERE logo_Name = 'Barangay Logo' LIMIT 1");
$row = $result ? mysqli_fetch_assoc($result) : null;
if (!$row || $row['logo_img'] === '' || $row['logo_img'] === null) {
	http_response_code(404);
	exit;
}
$info = @getimagesizefromstring($row['logo_img']);
header('Content-Type: ' . ($info['mime'] ?? 'image/png'));
header('Cache-Control: private, max-age=3600');
echo $row['logo_img'];
