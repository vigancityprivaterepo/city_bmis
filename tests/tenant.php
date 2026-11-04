<?php
// One database per barangay (.htaccess, layout/wrap.php, config.php, db/barangay.php).
// Creates a throwaway barangay "zztest" (database bmis_zztest), checks that it and an
// existing barangay never share logins or data, then removes it again.
// Needs Apache, MySQL and a central list with at least one other barangay:
//   php db/barangay.php init && php db/barangay.php add mindoro "Mindoro" --db=bmis_db
// Run: php tests/tenant.php
require __DIR__ . '/lib.php';
$rootPath = rtrim((string) parse_url($baseRoot, PHP_URL_PATH), '/');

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
$r = http('GET', "$baseRoot/zztest", null);
check('.../zztest redirects to .../zztest/', $r['code'] === 302 && substr($r['redirect'], -8) === '/zztest/');
$r = http('GET', "$baseRoot/zztest/", null);
check('the login page names the barangay', $r['code'] === 200 && strpos($r['body'], 'Zztest') !== false);
check('an unknown barangay answers 404', http('GET', "$baseRoot/no-such-brgy/", null)['code'] === 404);

echo "Logins stay in their barangay\n";
$zjar = tempnam(sys_get_temp_dir(), 'bmis');
http('POST', "$baseRoot/zztest/index.php", ['username' => 'admin', 'password' => $zzPass, 'submit' => 1], $zjar);
$r = http('GET', "$baseRoot/zztest/Resident_Profiling/resident.php", null, $zjar);
check('the first login works at its own address', $r['code'] === 200 && strpos($r['body'], 'Barangay Zztest') !== false);
check('links in the page keep the barangay address', strpos($r['body'], 'href="' . $rootPath . '/zztest/Resident_Profiling/resident.php"') !== false);
$r = http('GET', "$baseRoot/{$other['code']}/Resident_Profiling/resident.php", null, $zjar);
check("that login does not open {$other['code']}", $r['code'] === 302 && strpos($r['redirect'], "/{$other['code']}/index.php") !== false);
$r = http('GET', "$baseRoot/Resident_Profiling/resident.php", null, $zjar);
check('nor the address without a barangay', $r['code'] === 302);
$ojar = tempnam(sys_get_temp_dir(), 'bmis');
http('POST', "$baseRoot/{$other['code']}/index.php", ['username' => 'admin', 'password' => $zzPass, 'submit' => 1], $ojar);
check("zztest's password does not log in to {$other['code']}", http('GET', "$baseRoot/{$other['code']}/Resident_Profiling/resident.php", null, $ojar)['code'] === 302);

echo "Data stays in its barangay\n";
mysqli_query($zz, "INSERT INTO resident_detail (res_fName, res_mName, res_lName, Status) VALUES ('ZZTENANT', 'Only', 'Here', 'Active')");
$r = http('GET', "$baseRoot/zztest/Resident_Profiling/resident.php", null, $zjar);
check('a resident added to zztest shows there', strpos($r['body'], 'ZZTENANT') !== false);
$otherDb = mysqli_connect(DB_HOST, DB_USER, DB_PASS, $other['db_name'], DB_PORT);
check("and is not in {$other['code']}'s database", (int) mysqli_fetch_row(mysqli_query($otherDb, "SELECT COUNT(*) FROM resident_detail WHERE res_fName = 'ZZTENANT'"))[0] === 0);

echo "MIS admin side\n";
$r = http('GET', "$baseRoot/", null);
check('the address without a barangay goes to the MIS admin side', $r['code'] === 302 && preg_match('#/admin/$#', $r['redirect']), $r['redirect']);
$r = http('GET', "$baseRoot/Resident_Profiling/resident.php", null);
check('and so does any barangay page without a barangay in the address', $r['code'] === 302 && preg_match('#/admin/$#', $r['redirect']));
$r = http('GET', "$baseRoot/zztest/admin/", null);
check('the admin side is not served under a barangay address', $r['code'] === 302 && $r['redirect'] === "$baseRoot/admin/", $r['redirect']);
$misUser = 'zztest_mis';
mysqli_query($central, "DELETE FROM mis_account WHERE username = '$misUser'");
preg_match('#Password: (\S+)#', (string) shell_exec("$php $tool mis-user $misUser \"ZZTEST MIS\" 2>&1"), $m);
$misPass = $m[1] ?? '';
$ajar = tempnam(sys_get_temp_dir(), 'bmis');
$page = http('GET', "$baseRoot/admin/", null, $ajar)['body'];
preg_match('#name="token" value="([0-9a-f]+)"#', $page, $m);
$atok = $m[1] ?? '';
http('POST', "$baseRoot/admin/", ['token' => $atok, 'action' => 'login', 'username' => $misUser, 'password' => 'wrong'], $ajar);
check('a wrong MIS password is refused', strpos(http('GET', "$baseRoot/admin/", null, $ajar)['body'], 'Add barangay') === false);
http('POST', "$baseRoot/admin/", ['token' => $atok, 'action' => 'login', 'username' => $misUser, 'password' => $misPass], $ajar);
$page = http('GET', "$baseRoot/admin/", null, $ajar)['body'];
check('an MIS account signs in and sees the barangay list', $misPass !== '' && strpos($page, 'Add barangay') !== false && strpos($page, '/zztest/') !== false && strpos($page, "/{$other['code']}/") !== false);
check('a barangay login does not open the admin side', strpos(http('GET', "$baseRoot/admin/", null, $zjar)['body'], 'Add barangay') === false);
preg_match('#name="token" value="([0-9a-f]+)"#', $page, $m);
$atok = $m[1] ?? '';
mysqli_query($central, "DELETE FROM barangay WHERE code = 'zzweb'");
mysqli_query($central, 'DROP DATABASE IF EXISTS bmis_zzweb');
check('the name is a dropdown of the Vigan barangays', strpos($page, '<select class="form-select" id="name"') !== false && strpos($page, '>Tamag') !== false && strpos($page, '>Ayusan Norte<') !== false);
http('POST', "$baseRoot/admin/", ['token' => $atok, 'action' => 'add', 'name' => 'Zzweb', 'code' => 'zzweb'], $ajar);
check('a name outside the Vigan list is refused', count_rows("SELECT COUNT(*) FROM information_schema.schemata WHERE schema_name = 'bmis_zzweb'") === 0
	&& strpos(http('GET', "$baseRoot/admin/", null, $ajar)['body'], 'list of Vigan barangays') !== false);
$used = array_map('strtolower', array_column(mysqli_fetch_all(mysqli_query($central, 'SELECT name FROM barangay'), MYSQLI_ASSOC), 'name'));
$free = '';
foreach (require __DIR__ . '/../db/vigan_barangays.php' as $vn) {
	if (!in_array(strtolower($vn), $used, true)) { $free = $vn; break; }
}
$page = http('GET', "$baseRoot/admin/", null, $ajar)['body'];
preg_match('#name="token" value="([0-9a-f]+)"#', $page, $m);
$atok = $m[1] ?? '';
http('POST', "$baseRoot/admin/", ['token' => $atok, 'action' => 'add', 'name' => $free, 'code' => 'zzweb'], $ajar);
$page = http('GET', "$baseRoot/admin/", null, $ajar)['body'];
preg_match('#admin / ([0-9a-f]+)#', $page, $m);
$wjar = tempnam(sys_get_temp_dir(), 'bmis');
http('POST', "$baseRoot/zzweb/index.php", ['username' => 'admin', 'password' => $m[1] ?? 'x', 'submit' => 1], $wjar);
check('Add barangay on the admin page creates a working barangay', !empty($m[1]) && http('GET', "$baseRoot/zzweb/Resident_Profiling/resident.php", null, $wjar)['code'] === 200);
$firstPass = $m[1] ?? '';
check('the list shows the admin login of each barangay', strpos($page, 'admin login <b>admin</b></div>') !== false && strpos($page, 'data-bs-target="#loginModal" data-code="zzweb"') !== false);
http('POST', "$baseRoot/admin/", ['token' => $atok, 'action' => 'set_login', 'code' => 'zzweb', 'username' => 'zzsec', 'password' => 'short'], $ajar);
check('a new admin password under 8 characters is refused', strpos(http('GET', "$baseRoot/admin/", null, $ajar)['body'], 'at least 8 characters') !== false);
http('POST', "$baseRoot/admin/", ['token' => $atok, 'action' => 'set_login', 'code' => 'zzweb', 'username' => 'zzsec', 'password' => 'zz-new-pass-1'], $ajar);
check('the admin page shows the changed login once', strpos(http('GET', "$baseRoot/admin/", null, $ajar)['body'], 'zzsec / zz-new-pass-1') !== false);
$njar = tempnam(sys_get_temp_dir(), 'bmis');
http('POST', "$baseRoot/zzweb/index.php", ['username' => 'zzsec', 'password' => 'zz-new-pass-1', 'submit' => 1], $njar);
check('the barangay admin signs in with the changed login', http('GET', "$baseRoot/zzweb/Resident_Profiling/resident.php", null, $njar)['code'] === 200);
$xjar = tempnam(sys_get_temp_dir(), 'bmis');
http('POST', "$baseRoot/zzweb/index.php", ['username' => 'admin', 'password' => $firstPass, 'submit' => 1], $xjar);
check('and the old login no longer works', http('GET', "$baseRoot/zzweb/Resident_Profiling/resident.php", null, $xjar)['code'] === 302);
http('POST', "$baseRoot/admin/", ['token' => $atok, 'action' => 'set_login', 'code' => 'zzweb', 'username' => 'zzsec2', 'password' => ''], $ajar);
$xjar2 = tempnam(sys_get_temp_dir(), 'bmis');
http('POST', "$baseRoot/zzweb/index.php", ['username' => 'zzsec2', 'password' => 'zz-new-pass-1', 'submit' => 1], $xjar2);
check('an empty password changes only the username', http('GET', "$baseRoot/zzweb/Resident_Profiling/resident.php", null, $xjar2)['code'] === 200);
foreach ([$njar, $xjar, $xjar2] as $j) { @unlink($j); }
mysqli_query($central, "DELETE FROM barangay WHERE code = 'zzweb'");
mysqli_query($central, 'DROP DATABASE IF EXISTS bmis_zzweb');
mysqli_query($central, "DELETE FROM mis_account WHERE username = '$misUser'");
@unlink($ajar);
@unlink($wjar);

echo "Disabling\n";
shell_exec("$php $tool disable zztest 2>&1");
check('a disabled barangay answers 404, even with a session', http('GET', "$baseRoot/zztest/Resident_Profiling/resident.php", null, $zjar)['code'] === 404);

mysqli_close($zz);
drop_zztest($central);
@unlink($zjar);
@unlink($ojar);
exit(test_summary());
