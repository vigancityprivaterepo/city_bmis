<?php
// Smoke tests for BMIS: logs in over HTTP, submits the main forms of each
// module, checks the database rows they write, then removes those rows.
//
// Usage (from the project root, with Apache + MySQL running):
//   php tests/smoke.php
// Settings come from .env plus optional TEST_BASE_URL, TEST_USER, TEST_PASS.
// Every row created here carries the marker "ZZTEST" and is deleted at the end.

if (PHP_SAPI !== 'cli') {
	exit("Run from the command line.\n");
}
require __DIR__ . '/../db.php';

$base = rtrim(bmis_env('TEST_BASE_URL', 'http://localhost/BMIS-master'), '/');
$user = bmis_env('TEST_USER', 'admin');
$pass = bmis_env('TEST_PASS', 'admin');
$jar = tempnam(sys_get_temp_dir(), 'bmis');
$logFile = BMIS_ROOT . '/logs/php-error.log';
$failures = 0;
$passes = 0;

function http($method, $url, $data = null, $jar = null, $follow = false) {
	$ch = curl_init($url);
	curl_setopt_array($ch, [
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_COOKIEJAR => $jar,
		CURLOPT_COOKIEFILE => $jar,
		CURLOPT_FOLLOWLOCATION => $follow,
		CURLOPT_TIMEOUT => 30,
	]);
	if ($method === 'POST') {
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
	}
	$body = curl_exec($ch);
	$info = curl_getinfo($ch);
	return ['body' => (string) $body, 'code' => $info['http_code'], 'redirect' => $info['redirect_url']];
}

function check($name, $ok, $detail = '') {
	global $failures, $passes;
	if ($ok) {
		$passes++;
		echo "  PASS  $name\n";
	} else {
		$failures++;
		echo "  FAIL  $name" . ($detail !== '' ? " -- $detail" : '') . "\n";
	}
}

function count_rows($sql) {
	global $db;
	$r = mysqli_query($db, $sql);
	return $r ? (int) mysqli_fetch_row($r)[0] : -1;
}

function fatal_logged_since($offset) {
	global $logFile;
	clearstatcache();
	if (!is_file($logFile) || filesize($logFile) <= $offset) {
		return '';
	}
	$new = file_get_contents($logFile, false, null, $offset);
	return preg_match('/PHP Fatal error:[^\n]*/', $new, $m) ? $m[0] : '';
}

function log_size() {
	global $logFile;
	clearstatcache();
	return is_file($logFile) ? filesize($logFile) : 0;
}

// Submit a form and verify that a marker row appears in the table.
function form_case($name, $path, $fields, $countSql) {
	global $base, $jar;
	$before = count_rows($countSql);
	$offset = log_size();
	$res = http('POST', "$base/$path", $fields, $jar);
	$after = count_rows($countSql);
	$fatal = fatal_logged_since($offset);
	check($name, $after === $before + 1 && $fatal === '', $fatal ?: "rows before=$before after=$after, HTTP {$res['code']}");
}

function cleanup() {
	global $db;
	$ids = [];
	$r = mysqli_query($db, "SELECT res_ID FROM resident_detail WHERE res_fName = 'ZZTEST'");
	while ($r && $row = mysqli_fetch_row($r)) {
		$ids[] = (int) $row[0];
	}
	if ($ids) {
		$in = implode(',', $ids);
		mysqli_query($db, "DELETE FROM resident_contact WHERE res_ID IN ($in)");
		mysqli_query($db, "DELETE FROM resident_address WHERE res_ID IN ($in)");
		mysqli_query($db, "DELETE FROM resident_detail WHERE res_ID IN ($in)");
	}
	mysqli_query($db, "DELETE FROM annual_procurement WHERE item = 'ZZTEST'");
	mysqli_query($db, "DELETE FROM annual_project WHERE program = 'ZZTEST'");
	mysqli_query($db, "DELETE FROM youth_investment WHERE issues = 'ZZTEST'");
	mysqli_query($db, "DELETE FROM inventory_drugs WHERE drug_Name = 'ZZTEST'");
	mysqli_query($db, "DELETE FROM finance_collection WHERE collection_particular = 'Zztest'");
	mysqli_query($db, "DELETE FROM brgy_official_detail WHERE official_Start = '1901-01-01'");
	$r = mysqli_query($db, "SELECT incident_id FROM ms_incident WHERE incident_title = 'ZZTEST'");
	while ($r && $row = mysqli_fetch_row($r)) {
		$id = (int) $row[0];
		mysqli_query($db, "DELETE FROM ms_incident_offender WHERE incident_id = $id");
		mysqli_query($db, "DELETE FROM ms_reporting_person WHERE incident_id = $id");
		mysqli_query($db, "DELETE FROM ms_incident WHERE incident_id = $id");
	}
}

cleanup();

echo "Login\n";
$r = http('POST', "$base/index.php", ['username' => $user, 'password' => 'definitely-wrong', 'submit' => 1], $jar);
$r = http('GET', "$base/home.php", null, $jar);
check('wrong password does not create a session', $r['code'] === 302);
$r = http('POST', "$base/index.php", ['username' => "$user' OR '1'='1", 'password' => 'x', 'submit' => 1], $jar);
check('SQL injection in username is rejected', strpos($r['body'], 'Welcome') === false);
$r = http('POST', "$base/index.php", ['username' => $user, 'password' => $pass, 'submit' => 1], $jar);
check('valid login succeeds', strpos($r['body'], 'Welcome') !== false);
$r = http('GET', "$base/modules.php", null, $jar);
check('module menu loads after login', strpos($r['body'], 'Resident_Profiling') !== false);

echo "Forms\n";
form_case('Resident Profiling: add resident without photo', 'Resident_Profiling/resident.php', [
	'res_fname' => 'ZZTEST', 'res_mname' => 'Smoke', 'res_lname' => 'Test', 'res_bdate' => '1990-01-01',
	'res_contactnum' => '09171234567', 'res_height' => '160', 'res_weight' => '60', 'res_trabaho' => '',
	'res_unit' => '', 'res_building' => '', 'res_lot' => '', 'res_block' => '', 'res_phase' => '',
	'res_houseno' => '1', 'res_street' => 'Test St', 'res_subd' => '', 'insert' => 'Insert',
	'res_suffix' => 'N/A', 'res_gender' => 'Male', 'res_civilstatus' => 'Single', 'res_contacttype' => 'Home',
	'res_citizenship' => 'Filipino', 'res_religion' => 'Ang Dating Daan', 'res_occupationstatus' => 'Employed',
	'res_occupation' => 'Barangay Official', 'res_purokno' => 'Purok 1', 'res_address' => 'Permanent',
], "SELECT COUNT(*) FROM resident_detail WHERE res_fName = 'ZZTEST'");

form_case('Special Projects: annual investment program', 'Special_Projects/insert_annual.php', [
	'new' => 1, 'year' => date('Y'), 'aip' => 1, 'program' => 'ZZTEST', 'department' => 'Test',
	'start' => date('Y-m-d'), 'end' => date('Y-m-d'), 'amount' => 1000, 'submit' => 'SUBMIT',
	'source' => 'Barangay Development Fund', 'status' => 'On-Going', 'e_output' => 'Test output',
], "SELECT COUNT(*) FROM annual_project WHERE program = 'ZZTEST'");

form_case('Special Projects: youth investment', 'Special_Projects/insert_youth.php', [
	'new' => 1, 'year' => date('Y'), 'issues' => 'ZZTEST', 'programs' => 'Test', 'result' => 'Test',
	'amount' => 500, 'start' => date('Y-m-d'), 'end' => date('Y-m-d'), 'submit' => 'Submit', 'status' => 'On-Going',
], "SELECT COUNT(*) FROM youth_investment WHERE issues = 'ZZTEST'");

form_case('Special Projects: procurement plan', 'Special_Projects/insert_procurement.php', [
	'new' => 1, 'item' => 'ZZTEST', 'description' => 'Test', 'unit' => 'pc', 'ucost' => '5', 'quantity' => '2', 'total' => '10',
], "SELECT COUNT(*) FROM annual_procurement WHERE item = 'ZZTEST'");

form_case('Health: drug inventory', 'Health_and_Sanitation/view.php', [
	'new' => 1, 'name' => 'ZZTEST', 'description' => 'Test', 'quantity' => 5, 'exp' => date('Y-m-d', strtotime('+1 year')), 'submit' => 'Submit',
], "SELECT COUNT(*) FROM inventory_drugs WHERE drug_Name = 'ZZTEST'");

form_case('Finance: collection', 'Finance/CollectionInsertion.php', [
	'col1' => date('Y-m-d'), 'col2' => 'ZZTEST', 'col3' => '1,250',
], "SELECT COUNT(*) FROM finance_collection WHERE collection_particular = 'Zztest'");

$anyResident = count_rows("SELECT res_ID FROM resident_detail ORDER BY res_ID LIMIT 1");
form_case('Barangay Officials: add official', 'Barangay_Officials/add.php', [
	'resident' => $anyResident, 'commitee' => 1, 'Start' => '1901-01-01', 'End' => '1901-12-31', 'submit' => 'Submit',
], "SELECT COUNT(*) FROM brgy_official_detail WHERE official_Start = '1901-01-01'");

$before = count_rows("SELECT COUNT(*) FROM ms_incident WHERE incident_title = 'ZZTEST'");
$r = http('POST', "$base/Peace_and_Order/lib/class.controller.php", [
	'function' => 'insertIncident', 'blotter_type' => 1, 'resident_id' => '', 'resident_idOffender' => '',
	'complianantType' => 2, 'complianantOffender' => 2, 'name' => "Juan \"JD\" Dela Cruz", 'contact_number' => '09170000000',
	'gender' => 'male', 'birthday' => '1990-05-01', 'address' => "Purok 1", 'offender_name' => "Pedro O'Neil",
	'offender_gender' => 'male', 'offender_address' => 'Purok 2', 'offender_description' => 'Tall',
	'incident_title' => 'ZZTEST', 'incident_type' => 'Test', 'date' => date('Y-m-d'), 'time' => '14:30',
	'incident_location' => 'Plaza', 'narrative' => 'He said "stop" and left.',
], $jar);
$after = count_rows("SELECT COUNT(*) FROM ms_incident WHERE incident_title = 'ZZTEST'");
check('Peace and Order: file blotter with quotes in text', $after === $before + 1 && trim($r['body']) === '"success"', "rows $before->$after, response {$r['body']}");

echo "Clearances\n";
$rid = count_rows("SELECT res_ID FROM resident_detail WHERE res_ID NOT IN (SELECT mso.res_ID FROM ms_incident_offender mso JOIN ms_incident msi ON msi.incident_id = mso.incident_id WHERE msi.status != 5 AND mso.res_ID IS NOT NULL) LIMIT 1");
$r = http('POST', "$base/Clearance_and_Forms/index.php", ['forms' => 'Barangay Clearance', 'a1' => $rid, 'or' => 'OR1', 'crc' => 'CTC1', 'labuleh' => 1], $jar);
check('clearance request redirects to the form', strpos((string) $r['redirect'], 'Clearances/BarangayClearance.php') !== false, "redirect: {$r['redirect']}");
$offset = log_size();
$lastRelease = count_rows("SELECT COALESCE(MAX(release_ID), 0) FROM form_release");
$r = http('GET', "$base/Clearance_and_Forms/Clearances/BarangayClearance.php?res_ID=$rid&or=OR1&crc=CTC1", null, $jar);
check('Barangay Clearance renders', $r['code'] === 200 && fatal_logged_since($offset) === '');
$logged = count_rows("SELECT COUNT(*) FROM form_release fr JOIN finance_clearance_list fcl ON fcl.clearance_id = fr.form_ID WHERE fr.release_ID > $lastRelease AND fr.res_ID = $rid AND fcl.clearance_form = 'Barangay Clearance'");
check('release is logged with the issued form', $logged === 1, "matching rows: $logged");
$r = http('POST', "$base/Clearance_and_Forms/filter.php", ['from' => date('Y-m-d'), 'to' => date('Y-m-d'), 'search' => 'SEARCH'], $jar);
check("today's release appears in Logs", strpos($r['body'], 'Barangay Clearance') !== false);
mysqli_query($db, "DELETE FROM form_release WHERE release_ID > $lastRelease AND res_ID = $rid");

echo "Reports\n";
$accom = count_rows("SELECT accom_ID FROM report_accomplishsment LIMIT 1");
if ($accom > 0) {
	$r = http('GET', "$base/Report/accomplishment.php?id=$accom", null, $jar);
	check('accomplishment report is a PDF', strncmp($r['body'], '%PDF', 4) === 0);
}
$pdfPages = array(
	'Finance collection/disbursement (FPDF)' => 'Finance/printCollectionDisbursement.php?year=' . date('Y') . '&month=1',
	'Report collection/disbursement (FPDF)' => 'Report/printCollectionDisbursement.php?year=' . date('Y') . '&month=1',
	'Health drug distribution (TCPDF)' => 'Health_and_Sanitation/Print3.php',
	'Health vaccination list (TCPDF)' => 'Health_and_Sanitation/print.php',
);
foreach ($pdfPages as $label => $path) {
	$r = http('GET', "$base/$path", null, $jar);
	check("$label is a PDF", strncmp($r['body'], '%PDF', 4) === 0, substr(strip_tags($r['body']), 0, 120));
}
if (extension_loaded('gd')) {
	$r = http('POST', "$base/Special_Projects/view_tblprint.php", array('print' => 'All'), $jar);
	check('Special Projects print (TCPDF + GD) is a PDF', strncmp($r['body'], '%PDF', 4) === 0, substr(strip_tags($r['body']), 0, 120));
} else {
	echo "  SKIP  Special Projects / blotter PDFs need the PHP GD extension\n";
}

cleanup();
@unlink($jar);
echo "\n$passes passed, $failures failed\n";
exit($failures > 0 ? 1 : 0);
