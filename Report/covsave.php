<?php
// Saves the Certificate of Validation computed on the previous page (computecov.php keeps
// its total and period in the session). Without them there is nothing to save.
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}
if (empty($_SESSION['covperiod'])) {
	exit('Nothing to save: compute the certificate first.');
}
require_once __DIR__ . '/../layout/print_header.php';
$brgy = print_place()['brgy'];
$total=$_SESSION['covtotal'];
$period=$_SESSION['covperiod'];
$cap = print_officer('Barangay Captain');
$d = date('Y-m-d H:i:s');
 	include('dbcon.php');
$st = mysqli_prepare($db, 'INSERT INTO report_cov (num_of_complain, name_barangay, period, date_save, barangay_captain) VALUES (?, ?, ?, ?, ?)');
mysqli_stmt_bind_param($st, 'sssss', $total, $brgy, $period, $d, $cap);
				if (mysqli_stmt_execute($st)) 
				{
					echo '<script> alert("Saved");</script>';	
					echo '<script> window.location = "view.php?id=14"</script>';			
				}
				
				
				
?>