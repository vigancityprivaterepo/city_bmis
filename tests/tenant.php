<?php
// One database per barangay (.htaccess, layout/wrap.php, config.php, db/barangay.php).
// Creates a throwaway barangay "zztest" (database bmis_zztest), checks that it and an
// existing barangay never share logins or data, then removes it again.
// Needs Apache, MySQL and a central list with at least one other barangay:
//   php db/barangay.php init && php db/barangay.php add mindoro "Mindoro" --db=bmis_db
// Run: php tests/tenant.php
require __DIR__ . '/lib.php';

$php = escapeshellarg(PHP_BINARY);
$tool = escapeshellarg(__DIR__ . '/../db/barangay.php');
$central = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_CENTRAL, DB_PORT);
if (!$central) {
	echo "  SKIP  no central list (" . DB_CENTRAL . "); run php db/barangay.php init\n";
	exit(0);
}
$other = mysqli_fetch_assoc(mysqli_query($central, "SELECT code, db_name FROM barangay WHERE active = 1 AND code <> 'zztest' ORDER BY code LIMIT 1"));
if (!$other) {
	echo "  SKIP  no barangay in the central list to compare with\n";
	exit(0);
}

function drop_zztest($central) {
	mysqli_query($central, "DELETE FROM barangay WHERE code = 'zztest'");
	mysqli_query($central, 'DROP DATABASE IF EXISTS bmis_zztest');
}
drop_zztest($central);

echo "Adding a barangay\n";
$out = shell_exec("$php $tool add zztest \"Zztest\" 2>&1");
preg_match('#First login: admin / (\S+)#', (string) $out, $m);
$zzPass = $m[1] ?? '';
check('add creates the database and prints a first login', $zzPass !== '' && count_rows("SELECT COUNT(*) FROM information_schema.schemata WHERE schema_name = 'bmis_zztest'") === 1, trim((string) $out));
$zz = mysqli_connect(DB_HOST, DB_USER, DB_PASS, 'bmis_zztest', DB_PORT);
check('the new database starts with no residents and its own name', $zz
	&& (int) mysqli_fetch_row(mysqli_query($zz, 'SELECT COUNT(*) FROM resident_detail'))[0] === 0
	&& mysqli_fetch_row(mysqli_query($zz, "SELECT brgy_Name FROM brgy_address_info"))[0] === 'Zztest');
check('a code that is a BMIS folder is refused', strpos((string) shell_exec("$php $tool add assets \"Assets\" 2>&1"), 'folder or file') !== false);
check('a code already in the list is refused', strpos((string) shell_exec("$php $tool add zztest \"Again\" 2>&1"), 'already in the list') !== false);

echo "Addresses\n";
$r = http('GET', "$base/zztest", null);
check('.../zztest redirects to .../zztest/', $r['code'] === 302 && substr($r['redirect'], -8) === '/zztest/');
$r = http('GET', "$base/zztest/", null);
check('the login page names the barangay', $r['code'] === 200 && strpos($r['body'], 'Zztest') !== false);
check('an unknown barangay answers 404', http('GET', "$base/no-such-brgy/", null)['code'] === 404);

echo "Logins stay in their barangay\n";
$zjar = tempnam(sys_get_temp_dir(), 'bmis');
http('POST', "$base/zztest/index.php", ['username' => 'admin', 'password' => $zzPass, 'submit' => 1], $zjar);
$r = http('GET', "$base/zztest/Resident_Profiling/resident.php", null, $zjar);
check('the first login works at its own address', $r['code'] === 200 && strpos($r['body'], 'Barangay Zztest') !== false);
check('links in the page keep the barangay address', strpos($r['body'], 'href="' . $basePath . '/zztest/Resident_Profiling/resident.php"') !== false);
$r = http('GET', "$base/{$other['code']}/Resident_Profiling/resident.php", null, $zjar);
check("that login does not open {$other['code']}", $r['code'] === 302 && strpos($r['redirect'], "/{$other['code']}/index.php") !== false);
$r = http('GET', "$base/Resident_Profiling/resident.php", null, $zjar);
check('nor the address without a barangay', $r['code'] === 302);
$ojar = tempnam(sys_get_temp_dir(), 'bmis');
http('POST', "$base/{$other['code']}/index.php", ['username' => 'admin', 'password' => $zzPass, 'submit' => 1], $ojar);
check("zztest's password does not log in to {$other['code']}", http('GET', "$base/{$other['code']}/Resident_Profiling/resident.php", null, $ojar)['code'] === 302);

echo "Data stays in its barangay\n";
mysqli_query($zz, "INSERT INTO resident_detail (res_fName, res_mName, res_lName, Status) VALUES ('ZZTENANT', 'Only', 'Here', 'Active')");
$r = http('GET', "$base/zztest/Resident_Profiling/resident.php", null, $zjar);
check('a resident added to zztest shows there', strpos($r['body'], 'ZZTENANT') !== false);
$otherDb = mysqli_connect(DB_HOST, DB_USER, DB_PASS, $other['db_name'], DB_PORT);
check("and is not in {$other['code']}'s database", (int) mysqli_fetch_row(mysqli_query($otherDb, "SELECT COUNT(*) FROM resident_detail WHERE res_fName = 'ZZTENANT'"))[0] === 0);

echo "Disabling\n";
shell_exec("$php $tool disable zztest 2>&1");
check('a disabled barangay answers 404, even with a session', http('GET', "$base/zztest/Resident_Profiling/resident.php", null, $zjar)['code'] === 404);

mysqli_close($zz);
drop_zztest($central);
@unlink($zjar);
@unlink($ojar);
exit(test_summary());
