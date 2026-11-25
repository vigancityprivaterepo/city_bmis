<?php
// Names and periods the older report printouts read (were hard-coded to another
// barangay): the barangay from Clearance & Forms > Barangay address, the captain from
// Accounts, and the current month and quarter.
require_once __DIR__ . '/../layout/print_header.php';

$position = "Barangay Captain";
$name = strtoupper(print_officer('Barangay Captain'));
$brgy = strtoupper(print_place()['brgy']);

// For AVAWCform.php
$periodcovered = strtoupper(date('F'));
$quarter = (string) (int) ceil(date('n') / 3);
$asof = strtoupper(date('F Y'));
