<?php
// Ends the MIS admin session and returns to its sign-in page.
require __DIR__ . '/lib.php';
$_SESSION = [];
session_destroy();
header('Location: index.php');
