<?php
// Unit tests for the sidebar definition (layout/nav.php) and the shell renderer
// (layout/shell.php). No web server needed: php tests/nav.php

require __DIR__ . '/lib.php';
require_once BMIS_ROOT . '/layout/nav.php';

echo "Role visibility\n";
$all = ['dashboard', 'account', 'residents', 'clearance', 'peace', 'finance', 'health', 'projects', 'announcements', 'officials', 'legislation', 'disaster', 'business', 'reports'];
$councilBase = ['dashboard', 'account', 'residents', 'clearance', 'finance', 'projects', 'announcements', 'officials', 'legislation', 'disaster'];
$cases = [
	['Barangay Secretary', 'None', $all],
	['Barangay Captain', 'None', array_values(array_diff($all, ['reports']))],
	['Barangay Councilor', 'Peace and Order', ['dashboard', 'account', 'residents', 'clearance', 'peace', 'finance', 'projects', 'announcements', 'officials', 'legislation', 'disaster']],
	['Barangay Councilor', 'Health and Sanitation', ['dashboard', 'account', 'residents', 'clearance', 'finance', 'health', 'projects', 'announcements', 'officials', 'legislation', 'disaster']],
	['Barangay Councilor', 'Health,Education & Sport', ['dashboard', 'account', 'residents', 'clearance', 'finance', 'health', 'projects', 'announcements', 'officials', 'legislation', 'disaster']],
	['Barangay Councilor', 'Education', $councilBase],
	['Barangay Councilor', 'Sports and Youth', $councilBase],
	['Barangay Councilor', 'Agriculture', $councilBase],
	['Barangay Councilor', 'Ways and Means', array_merge($councilBase, ['business'])],
	['Barangay Councilor', 'Budget & Appropriation', $councilBase],
	['Barangay Councilor', 'Infrastructure', $councilBase],
	['Barangay Councilor', 'Clean and Green', $councilBase],
	['Barangay Councilor', 'Finance', $councilBase],
	['Barangay Councilor', 'Sports', $councilBase],
	['Barangay Councilor', 'Tourism', []],
	['Barangay Health Worker', 'None', ['dashboard', 'account', 'residents', 'health', 'announcements', 'officials', 'disaster']],
	['Barangay Treasurer', 'None', ['dashboard', 'account', 'finance', 'projects', 'announcements', 'officials', 'business', 'reports']],
	['SK Chairman', 'None', ['account', 'projects', 'announcements', 'officials', 'legislation']],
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

echo "Deployment\n";
// A wrong auto_prepend_file path is a fatal error on every page, so check it here.
$htaccess = (string) @file_get_contents(BMIS_ROOT . '/.htaccess');
preg_match_all('#php_value\s+auto_prepend_file\s+"?([^"\r\n]+)"?#', $htaccess, $m);
$expected = str_replace('\\', '/', realpath(BMIS_ROOT . '/layout/wrap.php'));
// The same file counts however it is reached (e.g. htdocs linked to this folder).
$sameFile = function ($p) use ($expected) { $r = realpath(trim($p)); return $r !== false && strcasecmp(str_replace('\\', '/', $r), $expected) === 0; };
$wrong = array_filter($m[1], function ($p) use ($sameFile) { return !$sameFile($p); });
check('.htaccess auto_prepend_file points at this copy of layout/wrap.php', $m[1] && !$wrong, 'expected ' . $expected . ', found ' . implode(', ', $m[1]));
$userIni = (string) @file_get_contents(BMIS_ROOT . '/.user.ini');
check('.user.ini sets the same prepend for PHP-FPM/CGI hosts', preg_match('#auto_prepend_file\s*=\s*"?([^"\r\n]+)"?#i', $userIni, $u) && $sameFile($u[1]));

echo "Shell\n";
require_once BMIS_ROOT . '/layout/shell.php';
$secretary = ['id' => 1, 'position' => 'Barangay Secretary', 'committee' => 'None', 'fullname' => 'Test Secretary'];
$page = [
	'title' => 'Logs', 'body' => '<p id="legacy-body">old page</p>', 'head' => '<script src="js/old.js"></script>',
	'path' => 'Clearance_and_Forms/filter.php', 'session' => $secretary, 'base' => '/BMIS-master/', 'logo_src' => null,
];
$html = bmis_render_shell($page);
check('shell has sidebar', strpos($html, 'id="bmis-sidebar"') !== false);
check('sidebar header says BMIS', strpos($html, '>BMIS<') !== false);
check('current item is marked', (bool) preg_match('#<a[^>]*aria-current="page"[^>]*>[^<]*(<[^>]+>[^<]*)*Release logs#', $html), 'no aria-current on Release logs');
check('breadcrumb shows module', (bool) preg_match('#id="bmis-breadcrumb".*Clearance &amp; Forms#s', $html));
check('footer text exact', strpos($html, 'Copyright © 2026 - All Rights Reserved | Management Information System Vigan') !== false);
check('legacy body kept unchanged', strpos($html, '<p id="legacy-body">old page</p>') !== false);
check('legacy head kept unchanged', strpos($html, '<script src="js/old.js"></script>') !== false);
check('links use base path', strpos($html, 'href="/BMIS-master/Clearance_and_Forms/filter.php"') !== false);
check('user name in top bar', (bool) preg_match('#id="bmis-topbar".*Test Secretary#s', $html));
check('logout link present', strpos($html, '/BMIS-master/accountlogout.php') !== false);
check('no external asset URLs', !preg_match('#(src|href)="https?://#', $html) && strpos($html, '//fonts.') === false);

echo "Sections of a page (third level)
";
$html = bmis_render_shell(['path' => 'Finance/Budget.php', 'query' => ['y' => '2027', 'cat' => 'mooe']] + $page);
check('open page lists its sections under the item', strpos($html, 'class="bmis-nav-sections"') !== false && substr_count($html, 'class="bmis-nav-subitem') === 5);
check('current section is marked', (bool) preg_match('#class="bmis-nav-subitem is-active"[^>]*aria-current="page">Maintenance and Other Operating Expenses \(MOOE\)<#', $html));
check('section links keep the year', strpos($html, 'href="/BMIS-master/Finance/Budget.php?cat=income&amp;y=2027"') !== false && strpos($html, 'href="/BMIS-master/Finance/Budget.php?y=2027">Summary<') !== false);
check('breadcrumb names the section', (bool) preg_match('#id="bmis-breadcrumb".*Budget</a>.*MOOE\)</span>#s', $html));
$html = bmis_render_shell(['path' => 'Finance/Budget.php', 'query' => []] + $page);
check('no section chosen: the first (Summary) is current', (bool) preg_match('#class="bmis-nav-subitem is-active"[^>]*>Summary<#', $html));
$html = bmis_render_shell(['path' => 'Clearance_and_Forms/filter.php', 'query' => []] + $page);
check('sections stay hidden while another page is open', strpos($html, 'bmis-nav-subitem') === false);

$treasurer = ['id' => 2, 'position' => 'Barangay Treasurer', 'committee' => 'None', 'fullname' => 'T'];
$html = bmis_render_shell(['session' => $treasurer, 'path' => 'Finance/Transactions.php'] + $page);
check('Treasurer shell has no residents link', strpos($html, 'Resident_Profiling/resident.php') === false);
$sk = ['id' => 3, 'position' => 'SK Chairman', 'committee' => 'None', 'fullname' => 'SK'];
$html = bmis_render_shell(['session' => $sk, 'path' => 'Special_Projects/index.php'] + $page);
check('SK Chairman shell has no dashboard link', strpos($html, 'Resident_Profiling/Dash/pages/index.php') === false);
$html = bmis_render_shell(['logo_src' => 'data:image/png;base64,AAAA'] + $page);
check('logo shown when given', strpos($html, 'src="data:image/png;base64,AAAA"') !== false);
$html = bmis_render_shell(['body' => '<b>x</b>', 'title' => 'A & B'] + $page);
check('title is escaped', strpos($html, 'A &amp; B') !== false);
check('shell stylesheet link carries a version so browsers refetch it after changes', (bool) preg_match('#href="/BMIS-master/assets/css/bmis-shell\.css\?v=\d+"#', $html));
check('clicking a module opens it and closes the others; nothing opens on hover (respects reduced motion)', strpos($html, 'addEventListener("mouseenter"') === false && strpos($html, 'if (other !== section && other.open') !== false && strpos($html, 'prefers-reduced-motion: reduce') !== false);
$html = bmis_render_shell(['alerts' => [
	['level' => 'warning', 'text' => 'Only 3 OR forms left.', 'href' => 'Clearance_and_Forms/ORSettings.php'],
	['level' => 'info', 'text' => 'A & B', 'href' => 'Peace_and_Order/incident.php'],
]] + $page);
check('bell shows the number of notifications', (bool) preg_match('#class="bmis-alerts-toggle"[^>]*aria-label="2 notifications"#', $html) && strpos($html, '<span class="bmis-alerts-count" aria-hidden="true">2</span>') !== false);
check('each notification links to the page that resolves it', strpos($html, 'href="/BMIS-master/Clearance_and_Forms/ORSettings.php"') !== false && strpos($html, 'A &amp; B') !== false);
$html = bmis_render_shell($page);
check('bell with nothing to report says so and shows no count', strpos($html, 'Nothing needs your attention right now.') !== false && strpos($html, 'bmis-alerts-count') === false);
check('<html> carries the shell class', strpos($html, '<html lang="en" class="bmis-html">') !== false);
$css = file_get_contents(BMIS_ROOT . '/assets/css/bmis-shell.css');
// Old pages (e.g. Peace & Order) use !important on body/html background, body font and "aside a" colors.
check('shell background beats legacy !important', (bool) preg_match('#html\.bmis-html[^{]*\{[^}]*background(-color)?:[^;]*!important#', $css));
check('shell font beats legacy !important', (bool) preg_match('#\#bmis-sidebar[^{]*\{[^}]*font-family:[^;]*!important#', $css));
check('sidebar link colors beat legacy "aside a" !important', (bool) preg_match('#\#bmis-sidebar \.bmis-nav-item[^{]*\{[^}]*color:[^;]*!important#', $css));

exit(test_summary());
