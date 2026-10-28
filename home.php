<?php
// After login: send the user to their first page inside the app shell.
// (This used to be a frameset with modules.php as the menu frame.)
session_start();
require __DIR__ . '/layout/nav.php';

if (!isset($_SESSION['id'])) {
	header('Location: index.php');
	exit;
}
header('Location: ' . bmis_landing_href($_SESSION));
exit;
