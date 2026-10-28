<?php
// Unit tests for the sidebar definition (layout/nav.php) and the shell renderer
// (layout/shell.php). No web server needed: php tests/nav.php

require __DIR__ . '/lib.php';
require_once BMIS_ROOT . '/layout/nav.php';

echo "Role visibility\n";
$all = ['dashboard', 'account', 'residents', 'clearance', 'peace', 'finance', 'health', 'projects', 'announcements', 'officials', 'reports'];
$councilBase = ['dashboard', 'account', 'residents', 'clearance', 'finance', 'projects', 'announcements', 'officials'];
$cases = [
	['Barangay Secretary', 'None', $all],
	['Barangay Captain', 'None', array_values(array_diff($all, ['reports']))],
	['Barangay Councilor', 'Peace and Order', ['dashboard', 'account', 'residents', 'clearance', 'peace', 'finance', 'projects', 'announcements', 'officials']],
	['Barangay Councilor', 'Health,Education & Sport', ['dashboard', 'account', 'residents', 'clearance', 'finance', 'health', 'projects', 'announcements', 'officials']],
	['Barangay Councilor', 'Agriculture', $councilBase],
	['Barangay Councilor', 'Ways and Means', $councilBase],
	['Barangay Councilor', 'Budget & Appropriation', $councilBase],
	['Barangay Councilor', 'Infrastructure', $councilBase],
	['Barangay Councilor', 'Clean and Green', $councilBase],
	['Barangay Councilor', 'Finance', []],
	['Barangay Councilor', 'Sports', []],
	['Barangay Health Worker', 'None', ['dashboard', 'account', 'residents', 'health', 'announcements', 'officials']],
	['Barangay Treasurer', 'None', ['dashboard', 'account', 'finance', 'projects', 'announcements', 'officials', 'reports']],
	['SK Chairman', 'None', ['account', 'projects', 'announcements', 'officials']],
	['Visitor', 'None', []],
];
foreach ($cases as [$position, $committee, $expected]) {
	$got = bmis_role_module_keys($position, $committee);
	check("$position / $committee", $got === $expected, 'got ' . implode(',', $got));
}
check('SK Chairman has no dashboard', !in_array('dashboard', bmis_role_module_keys('SK Chairman', 'None'), true));

echo "Sidebar definition\n";
$modules = bmis_nav_modules();
check('module keys in sidebar order', array_column($modules, 'key') === $all, implode(',', array_column($modules, 'key')));
foreach ($modules as $m) {
	check("{$m['key']}: module page exists", is_file(BMIS_ROOT . '/' . $m['href']), $m['href']);
	$labels = array_column($m['items'], 'label');
	check("{$m['key']}: item labels unique", count($labels) === count(array_unique($labels)), implode(' | ', $labels));
	foreach ($m['items'] as $item) {
		if (!is_file(BMIS_ROOT . '/' . $item['href'])) {
			check("{$m['key']}: '{$item['label']}' page exists", false, $item['href']);
		}
	}
}

$session = ['position' => 'Barangay Treasurer', 'committee' => 'None'];
check('nav for Treasurer has no residents module', !in_array('residents', array_column(bmis_nav_for_session($session), 'key'), true));

echo "Finding the current page\n";
$found = bmis_nav_find('Clearance_and_Forms/filter.php');
check('filter.php is the Release logs item', ($found['item']['label'] ?? null) === 'Release logs', json_encode($found['item'] ?? null));
$found = bmis_nav_find('Clearance_and_Forms\\Creator\\CreateWorkingPermit.php');
check('Creator page belongs to clearance module', ($found['module']['key'] ?? null) === 'clearance' && $found['item'] === null);
$found = bmis_nav_find('resident_profiling/RESIDENT.php');
check('lookup is case-insensitive', ($found['module']['key'] ?? null) === 'residents');
check('unknown path returns null', bmis_nav_find('nowhere/page.php') === null);

exit(test_summary());
