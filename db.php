<?php
require_once __DIR__ . '/config.php';

if (!isset($db) || !($db instanceof mysqli)) {
	$db = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
	if (!$db) {
		error_log('BMIS DB connection failed: ' . mysqli_connect_error());
		die('Error connecting to MySQL server.');
	}
	mysqli_set_charset($db, 'utf8mb4');
}
// Older pages use these names for the same connection.
$con = $conn = $connect = $dbc = $db;
?>
