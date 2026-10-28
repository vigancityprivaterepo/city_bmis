<?php
// HTTP tests for the app shell: pages are wrapped, special responses are not.
// Needs Apache + MySQL: php tests/ui.php

require __DIR__ . '/lib.php';
require_once BMIS_ROOT . '/layout/nav.php';

function shell_count($body) {
	return substr_count($body, 'id="bmis-sidebar"');
}

function external_assets($body) {
	preg_match_all('#<(?:script|link)\b[^>]*(?:src|href)=["\'](https?:)?//(?!localhost)[^"\']+#i', $body, $m);
	return $m[0];
}

$jar = login('admin', 'admin');

echo "Pages inside the shell\n";
foreach (['Finance/Collection.php', 'Health_and_Sanitation/view.php', 'Peace_and_Order/incident.php'] as $p) {
	$r = http('GET', "$base/$p", null, $jar);
	check("$p has one sidebar", $r['code'] === 200 && shell_count($r['body']) === 1, "HTTP {$r['code']}, sidebars " . shell_count($r['body']));
	$ext = external_assets($r['body']);
	check("$p loads no external CSS/JS", !$ext, implode(' ', array_slice($ext, 0, 3)));
}

echo "Responses left untouched\n";
$r = http('POST', "$base/Peace_and_Order/lib/class.controller.php", ['function' => 'getViolation'], $jar, ['X-Requested-With' => 'XMLHttpRequest']);
check('blotter AJAX response not wrapped', shell_count($r['body']) === 0);
$r = http('POST', "$base/Resident_Profiling/resident-export.php", ['resident' => 1], $jar);
check('resident Excel export not wrapped', stripos($r['content_type'], 'xls') !== false && shell_count($r['body']) === 0, $r['content_type']);
$r = http('GET', "$base/Report/printFundOperation.php?year=" . date('Y') . '&month=1', null, $jar);
check('PDF report still a PDF', strncmp($r['body'], '%PDF', 4) === 0, substr(strip_tags($r['body']), 0, 100));
$r = http('GET', "$base/Finance/Collection.php", null, $jar, ['Sec-Fetch-Dest' => 'iframe']);
check('page loaded in an iframe not wrapped', $r['code'] === 200 && shell_count($r['body']) === 0);
$anon = tempnam(sys_get_temp_dir(), 'bmis');
$r = http('GET', "$base/Clearance_and_Forms/index.php", null, $anon);
check('anonymous visitor gets no shell', shell_count($r['body']) === 0);
check('anonymous visitor still told to log in', strpos($r['body'], 'YOU MUST BE LOGGED IN') !== false);

$rid = count_rows("SELECT res_ID FROM resident_detail WHERE res_ID NOT IN (SELECT mso.res_ID FROM ms_incident_offender mso JOIN ms_incident msi ON msi.incident_id = mso.incident_id WHERE msi.status != 5 AND mso.res_ID IS NOT NULL) LIMIT 1");
$lastRelease = count_rows("SELECT COALESCE(MAX(release_ID), 0) FROM form_release");
$r = http('GET', "$base/Clearance_and_Forms/Clearances/BarangayClearance.php?res_ID=$rid&or=T&crc=T", null, $jar);
check('printed clearance not wrapped', $r['code'] === 200 && shell_count($r['body']) === 0);
mysqli_query($db, "DELETE FROM form_release WHERE release_ID > $lastRelease AND res_ID = $rid");

$r = http('POST', "$base/Clearance_and_Forms/index.php", ['forms' => 'Barangay Clearance', 'a1' => $rid, 'or' => 'T', 'crc' => 'T', 'labuleh' => 1], $jar);
check('clearance routing redirect still sent', strpos($r['redirect'], 'Clearances/BarangayClearance.php') !== false, "redirect: {$r['redirect']}");

echo "Landing page and login\n";
$r = http('GET', "$base/home.php", null, $jar);
check('Secretary lands on the Dashboard', str_ends_with($r['redirect'], '/Resident_Profiling/Dash/pages/index.php'), "redirect: {$r['redirect']}");
check('home.php has no frameset', stripos($r['body'], '<frameset') === false);
$sk = login('Chairman', 'Chairman');
$r = http('GET', "$base/home.php", null, $sk);
check('SK Chairman lands on Announcements', str_ends_with($r['redirect'], '/Communication/index.php'), "redirect: {$r['redirect']}");
$none = login('Sports', 'Sports');
$r = http('GET', "$base/home.php", null, $none);
check('account with no modules lands on Account', str_ends_with($r['redirect'], '/account.php'), "redirect: {$r['redirect']}");
$r = http('GET', "$base/modules.php", null, $jar);
check('old modules.php frame redirects to home.php', str_ends_with($r['redirect'], '/home.php'), "redirect: {$r['redirect']}");
$r = http('GET', "$base/home.php", null, tempnam(sys_get_temp_dir(), 'bmis'));
check('home.php sends anonymous visitors to login', str_ends_with($r['redirect'], '/index.php'), "redirect: {$r['redirect']}");
$r = http('GET', "$base/index.php", null, tempnam(sys_get_temp_dir(), 'bmis'));
foreach (['name="username"', 'name="password"', 'name="submit"', '>BMIS<', 'bmis-theme.css'] as $needle) {
	check("login page contains $needle", strpos($r['body'], $needle) !== false);
}
check('login page loads no external CSS/JS', !external_assets($r['body']));

exit(test_summary());
