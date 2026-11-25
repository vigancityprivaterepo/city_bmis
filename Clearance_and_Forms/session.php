<?php
// Not logged in: straight to the sign-in page (no popup).
if (!isset($_SESSION['position_id'])) {
	header('Location: ../index.php');
	exit;
}
