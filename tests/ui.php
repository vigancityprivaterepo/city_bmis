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
foreach (['Finance/Transactions.php', 'Health_and_Sanitation/Medicines.php', 'Health_and_Sanitation/Records.php', 'Peace_and_Order/incident.php'] as $p) {
	$r = http('GET', "$base/$p", null, $jar);
	check("$p has one sidebar", $r['code'] === 200 && shell_count($r['body']) === 1, "HTTP {$r['code']}, sidebars " . shell_count($r['body']));
	$ext = external_assets($r['body']);
	check("$p loads no external CSS/JS", !$ext, implode(' ', array_slice($ext, 0, 3)));
}
check('shell has a hamburger button that controls the sidebar', (bool) preg_match('#<button[^>]*class="bmis-menu-toggle"[^>]*aria-controls="bmis-sidebar"[^>]*aria-expanded="false"#', $r['body']) && strpos($r['body'], 'class="bmis-menu-close"') !== false);

echo "Responses left untouched\n";
$r = http('POST', "$base/Peace_and_Order/lib/class.controller.php", ['function' => 'getViolation'], $jar, ['X-Requested-With' => 'XMLHttpRequest']);
check('blotter AJAX response not wrapped', shell_count($r['body']) === 0);
$r = http('POST', "$base/Resident_Profiling/resident-export.php", ['resident' => 1], $jar);
check('resident Excel export not wrapped', stripos($r['content_type'], 'xls') !== false && shell_count($r['body']) === 0, $r['content_type']);
$brgyName = strtoupper(mysqli_fetch_row(mysqli_query($db, "SELECT brgy_Name FROM brgy_address_info LIMIT 1"))[0]);
$pdfSrc = file_get_contents(BMIS_ROOT . '/Resident_Profiling/resident-export.php');
check('resident export has no hardcoded barangay name left (Excel and PDF variants)', stripos($pdfSrc, 'CALUMPANG') === false);
check('resident Excel export shows this barangay', strpos($r['body'], "BARANGAY $brgyName") !== false && stripos($r['body'], 'CALUMPANG') === false, substr(strip_tags($r['body']), 0, 120));
$r = http('GET', "$base/Report/printFundOperation.php?year=" . date('Y') . '&month=1', null, $jar);
check('PDF report still a PDF', strncmp($r['body'], '%PDF', 4) === 0, substr(strip_tags($r['body']), 0, 100));
$r = http('GET', "$base/Finance/Transactions.php", null, $jar, ['Sec-Fetch-Dest' => 'iframe']);
check('page loaded in an iframe not wrapped', $r['code'] === 200 && shell_count($r['body']) === 0);
$anon = tempnam(sys_get_temp_dir(), 'bmis');
$r = http('GET', "$base/Clearance_and_Forms/index.php", null, $anon);
check('anonymous visitor gets no shell', shell_count($r['body']) === 0);
check('anonymous visitor is sent to the login page', $r['code'] === 302 && preg_match('#/index\.php$#', $r['redirect']));
// Every page except login, About and logout needs a session (old pages never checked).
foreach (['Resident_Profiling/resident.php', 'Resident_Profiling/profile-final.php?id=1', 'Clearance_and_Forms/Clearances/BarangayClearance.php?res_ID=1',
	'Report/attachment.php?id=1', 'Report/reportv2.php', 'Communication/index.php', 'Report/accomtodb.php', 'Peace_and_Order/print_incident.php?print=1'] as $page) {
	$r = http('GET', "$base/$page", null, $anon);
	check("anonymous: $page sends to login", $r['code'] === 302 && strpos($r['body'], '<table') === false, "code {$r['code']}");
}
$r = http('POST', "$base/Peace_and_Order/lib/class.controller.php", ['function' => 'getIncidentReport'], $anon, ['X-Requested-With' => 'XMLHttpRequest']);
check('anonymous AJAX gets 401, not data', $r['code'] === 401);
foreach (['index.php', 'about.php'] as $page) {
	check("anonymous: $page stays public", http('GET', "$base/$page", null, $anon)['code'] === 200);
}

$rid = count_rows("SELECT res_ID FROM resident_detail WHERE res_ID NOT IN (SELECT mso.res_ID FROM ms_incident_offender mso JOIN ms_incident msi ON msi.incident_id = mso.incident_id WHERE (msi.status IS NULL OR msi.status IN (0, 6)) AND mso.res_ID IS NOT NULL) LIMIT 1");
$lastRelease = count_rows("SELECT COALESCE(MAX(release_ID), 0) FROM form_release");
$r = http('GET', "$base/Clearance_and_Forms/Clearances/BarangayClearance.php?res_ID=$rid&or=T&crc=T", null, $jar);
check('printed clearance not wrapped', $r['code'] === 200 && shell_count($r['body']) === 0);
mysqli_query($db, "DELETE FROM form_release WHERE release_ID > $lastRelease AND res_ID = $rid");

// Issuing takes a real OR number when a booklet is set up, so only test it when none is.
$realBooklet = count_rows("SELECT COUNT(*) FROM or_booklet") > 0;
if (!$realBooklet) {
	$r = http('POST', "$base/Clearance_and_Forms/index.php", ['forms' => 'Barangay Clearance', 'a1' => $rid, 'or' => 'T', 'crc' => 'T', 'labuleh' => 1], $jar);
	check('clearance routing redirect still sent', strpos($r['redirect'], 'Clearances/BarangayClearance.php') !== false, "redirect: {$r['redirect']}");

	echo "Automatic OR numbers\n";
	$orPage = http('GET', "$base/Clearance_and_Forms/ORSettings.php", null, $jar)['body'];
	preg_match('/name="token" value="([0-9a-f]+)"/', $orPage, $m);
	$otok = $m[1] ?? '';
	$orPost = function ($fields) use ($base, $jar, $otok) {
		return http('POST', "$base/Clearance_and_Forms/ORSettings.php", $fields + ['token' => $otok], $jar);
	};
	$orPost(['action' => 'add', 'first' => '990000003', 'last' => '990000001']);
	check('booklet with last before first is refused', count_rows("SELECT COUNT(*) FROM or_booklet WHERE first_no >= 990000000") === 0);
	$orPost(['action' => 'add', 'first' => '990000001', 'last' => '990000003']);
	$bid = count_rows("SELECT id FROM or_booklet WHERE first_no = 990000001 AND last_no = 990000003 AND next_no = 990000001");
	check('booklet added', $bid > 0);
	$orPost(['action' => 'add', 'first' => '990000002', 'last' => '990000009']);
	check('overlapping booklet is refused', count_rows("SELECT COUNT(*) FROM or_booklet WHERE first_no >= 990000000") === 1);
	$issue = function () use ($base, $jar, $rid) {
		return http('POST', "$base/Clearance_and_Forms/index.php", ['forms' => 'Barangay Clearance', 'a1' => $rid, 'crc' => 'ZZCTC', 'labuleh' => 1], $jar);
	};
	$page = http('GET', "$base/Clearance_and_Forms/index.php?res_ID=$rid", null, $jar)['body'];
	check('issue popup shows the next OR, filled in automatically', strpos($page, 'value="990000001" readonly') !== false && strpos($page, 'Automatic') !== false);
	$r = $issue();
	check('first issue gets the first OR of the booklet', strpos($r['redirect'], 'or=990000001') !== false, $r['redirect']);
	$r = $issue();
	check('next issue gets the next OR', strpos($r['redirect'], 'or=990000002') !== false, $r['redirect']);
	$orPost(['action' => 'delete', 'id' => (string) $bid]);
	check('booklet already used cannot be deleted', count_rows("SELECT COUNT(*) FROM or_booklet WHERE id = $bid") === 1);
	$orPost(['action' => 'next', 'id' => (string) $bid, 'next' => '990000004']);
	check('next number can be moved past a spoiled receipt (here: to used up)', count_rows("SELECT next_no FROM or_booklet WHERE id = $bid") === 990000004);
	$r = $issue();
	check('when every booklet is used up, issuing stops with a message', $r['redirect'] === '' && strpos($r['body'], 'OR booklet is used up') !== false);
	// A temporary open case makes a resident blocked (deleted below).
	mysqli_query($db, "INSERT INTO ms_incident (incident_title, status, date_incident) VALUES ('ZZTEST', 0, CURDATE())");
	$zzCase = (int) mysqli_insert_id($db);
	mysqli_query($db, "INSERT INTO ms_incident_offender (incident_id, res_ID, complainantType_ID) VALUES ($zzCase, $rid, 1)");
	$blockedRid = $rid;
	if ($blockedRid > 0) {
		$orPost(['action' => 'next', 'id' => (string) $bid, 'next' => '990000003']);
		http('POST', "$base/Clearance_and_Forms/index.php", ['forms' => 'Barangay Clearance', 'a1' => $blockedRid, 'crc' => 'ZZCTC', 'labuleh' => 1], $jar);
		check('a resident with an open case does not use up an OR', count_rows("SELECT next_no FROM or_booklet WHERE id = $bid") === 990000003);
	}
	mysqli_query($db, "DELETE FROM ms_incident_offender WHERE incident_id = $zzCase");
	mysqli_query($db, "DELETE FROM ms_incident WHERE incident_id = $zzCase");
	mysqli_query($db, "DELETE FROM or_booklet WHERE first_no >= 990000000 AND last_no <= 990000009");

	echo "Automatic CTC numbers\n";
	$orPost(['action' => 'add', 'kind' => 'OR', 'first' => '990000011', 'last' => '990000015']);
	$orPost(['action' => 'add', 'kind' => 'CTC', 'first' => '990000011', 'last' => '990000012']);
	check('a CTC booklet may reuse numbers an OR booklet has (separate series)', count_rows("SELECT COUNT(*) FROM or_booklet WHERE first_no = 990000011 AND kind IN ('OR', 'CTC')") === 2);
	$page = http('GET', "$base/Clearance_and_Forms/index.php?res_ID=$rid", null, $jar)['body'];
	check('issue popup does not issue CTCs from the booklet', strpos($page, 'value="new"') === false && strpos($page, '990000011') === false);
	$issueCtc = function ($fields) use ($base, $jar, $rid) {
		return http('POST', "$base/Clearance_and_Forms/index.php", $fields + ['forms' => 'Barangay Clearance', 'a1' => $rid, 'labuleh' => 1], $jar);
	};
	$r = $issueCtc(['ctc_mode' => 'new']);
	check('an old "new CTC" post takes nothing from the CTC booklet', $r['redirect'] === '' && count_rows("SELECT next_no FROM or_booklet WHERE kind = 'CTC' AND first_no = 990000011") === 990000011, $r['redirect']);
	$r = $issueCtc(['ctc_mode' => 'own', 'crc' => 'ZZOWN55']);
	check('resident\'s own CTC is typed', strpos($r['redirect'], 'crc=ZZOWN55') !== false, $r['redirect']);
	http('GET', $r['redirect'], null, $jar); // open the printout, which logs the release
	$page = http('GET', "$base/Clearance_and_Forms/index.php?res_ID=$rid", null, $jar)['body'];
	check('the resident\'s CTC for this year is offered and chosen next time', (bool) preg_match('#On record: <b[^>]*>ZZOWN55</b>#', $page) && (bool) preg_match('#id="ctcRecord" value="record" checked#', $page));
	$r = $issueCtc(['ctc_mode' => 'record']);
	check('using the CTC on record does not use up a CTC', strpos($r['redirect'], 'crc=ZZOWN55') !== false && count_rows("SELECT next_no FROM or_booklet WHERE kind = 'CTC' AND first_no = 990000011") === 990000011, $r['redirect']);
	$r = $issueCtc(['ctc_mode' => 'own', 'crc' => '']);
	check('a permit may be issued with no CTC', strpos($r['redirect'], 'crc=&') !== false || substr($r['redirect'], -4) === 'crc=', $r['redirect']);
	mysqli_query($db, "DELETE FROM form_release WHERE or_number BETWEEN '990000011' AND '990000015' OR ctc_number = 'ZZOWN55'");
	mysqli_query($db, "DELETE FROM or_booklet WHERE first_no >= 990000000 AND last_no <= 990000020");
} else {
	echo "  SKIP  issuing tests: an OR booklet is in use, and issuing would use up real OR numbers\n";
}

echo "Community tax (CTC)\n";
require_once __DIR__ . '/../Clearance_and_Forms/or_numbers.php';
$t = ctc_compute(0, 0, 0, 1);
check('CTC with no income in January is the basic ₱5', $t['total'] == 5 && $t['interest'] == 0);
$t = ctc_compute(150000, 99999, 0, 2);
check('additional tax is ₱1 per full ₱1,000 of income', $t['additional'] == 249 && $t['total'] == 254);
check('additional tax stops at ₱5,000', ctc_compute(9000000, 0, 0, 1)['additional'] == 5000);
$t = ctc_compute(10000, 0, 0, 3);
check('no interest is charged, even late in the year', $t['interest'] == 0 && $t['total'] == 15 && ctc_compute(0, 0, 0, 12)['total'] == 5);
$page = http('GET', "$base/Clearance_and_Forms/ctc.php", null, $jar);
check('Community tax page loads', $page['code'] === 200 && strpos($page['body'], 'id="issueForm"') !== false);
preg_match('/name="token" value="([^"]+)"/', $page['body'], $m);
$ctcPost = function ($fields) use ($base, $jar, $m) {
	return http('POST', "$base/Clearance_and_Forms/ctc.php", $fields + ['token' => $m[1] ?? ''], $jar);
};
$ctcBefore = count_rows('SELECT COUNT(*) FROM ctc_issue');
$ctcNext = count_rows("SELECT COALESCE(MIN(next_no), 0) FROM or_booklet WHERE kind = 'CTC' AND next_no <= last_no");
$ctcPost(['payer' => '', 'business' => '']);
$ctcPost(['payer' => 'ZZTEST Payer', 'business' => 'abc']);
check('a CTC without a taxpayer or with a bad income is refused and uses no number', count_rows('SELECT COUNT(*) FROM ctc_issue') === $ctcBefore
	&& count_rows("SELECT COALESCE(MIN(next_no), 0) FROM or_booklet WHERE kind = 'CTC' AND next_no <= last_no") === $ctcNext);
if (!or_automatic($db, 'CTC')) {
	$ctcPost(['payer' => 'ZZTEST Payer', 'ctc_number' => 'ZZCTC77', 'salary' => '120,000']);
	check('a typed CTC is recorded with its tax', count_rows("SELECT COUNT(*) FROM ctc_issue WHERE ctc_number = 'ZZCTC77' AND additional_tax = 120") === 1);
	$ctcPost(['payer' => 'ZZTEST Other', 'ctc_number' => 'ZZCTC77']);
	check('a CTC number already recorded is refused', count_rows("SELECT COUNT(*) FROM ctc_issue WHERE ctc_number = 'ZZCTC77'") === 1);
	$rep = http('GET', "$base/Clearance_and_Forms/Report.php?from=" . date('Y-m-d') . '&to=' . date('Y-m-d'), null, $jar)['body'];
	$csv = http('GET', "$base/Clearance_and_Forms/Report.php?export=csv&from=" . date('Y-m-d') . '&to=' . date('Y-m-d'), null, $jar)['body'];
	check('the clearance report lists the CTC in its own part', strpos($rep, 'id="ctcs"') !== false && strpos($rep, 'ZZCTC77') !== false && strpos($csv, 'ZZCTC77') !== false);
	mysqli_query($db, "DELETE FROM ctc_issue WHERE ctc_number = 'ZZCTC77'");
} else {
	echo "  SKIP  issuing a CTC: a CTC booklet is in use, and issuing would use up a real CTC number\n";
}
$rep = http('GET', "$base/Clearance_and_Forms/Report.php", null, $jar);
check('the clearance report shows its Community tax part', $rep['code'] === 200 && strpos($rep['body'], 'id="ctcs"') !== false && strpos($rep['body'], 'id="period"') !== false && strpos($rep['body'], 'class="stat-row"') === false);
$pdf = http('GET', "$base/Clearance_and_Forms/Report.php?export=pdf", null, $jar);
check('the clearance report prints', $pdf['code'] === 200 && strpos($pdf['content_type'], 'pdf') !== false);

// Void and Finance posting, on a test CTC added straight to the register (no booklet number used).
mysqli_query($db, "INSERT INTO ctc_issue (ctc_number, name, tax_year, issued_at, basic_tax, additional_tax, interest, total) VALUES ('ZZCTC-V', 'ZZTEST Payer', YEAR(NOW()), NOW(), 5, 100, 0, 105)");
$zzCtc = (int) mysqli_insert_id($db);
$ym = date('Y-m');
$finBefore = mysqli_fetch_assoc(mysqli_query($db, "SELECT collection_id, collection_amount, collection_date FROM finance_collection WHERE col = '$ym' AND collection_particular = 'Community tax (CTC)'"));
$ctcPage = http('GET', "$base/Clearance_and_Forms/ctc.php", null, $jar)['body'];
preg_match('/name="token" value="([^"]+)"/', $ctcPage, $tm);
$ctcPost(['action' => 'void', 'id' => $zzCtc, 'reason' => '', 'year' => date('Y')]);
check('voiding a CTC needs a reason', count_rows("SELECT COUNT(*) FROM ctc_issue WHERE ctc_id = $zzCtc AND voided_at IS NULL") === 1);
$fin = http('GET', "$base/Finance/Transactions.php?y=" . date('Y') . '&m=' . date('n'), null, $jar)['body'];
preg_match('/name="token" value="([^"]+)"/', $fin, $fm);
http('POST', "$base/Finance/Transactions.php?y=" . date('Y') . '&m=' . date('n'), ['token' => $fm[1] ?? '', 'action' => 'ctc_post', 'ym' => $ym], $jar);
$monthTotal = (float) mysqli_fetch_row(mysqli_query($db, "SELECT COALESCE(SUM(total), 0) FROM ctc_issue WHERE DATE_FORMAT(issued_at, '%Y-%m') = '$ym' AND voided_at IS NULL"))[0];
check('the month\'s community tax is recorded as one Finance collection', abs((float) count_rows("SELECT collection_amount FROM finance_collection WHERE col = '$ym' AND collection_particular = 'Community tax (CTC)'") - $monthTotal) < 0.01 && $monthTotal >= 105);
$ctcPost(['action' => 'void', 'id' => $zzCtc, 'reason' => 'ZZTEST misprint', 'year' => date('Y')]);
$fin = http('GET', "$base/Finance/Transactions.php?y=" . date('Y') . '&m=' . date('n'), null, $jar)['body'];
check('a voided CTC stays listed, and Finance offers to update the collection', count_rows("SELECT COUNT(*) FROM ctc_issue WHERE ctc_id = $zzCtc AND void_reason = 'ZZTEST misprint'") === 1
	&& strpos($fin, 'Update to') !== false);
// Put the month's CTC collection back as it was, and remove the test CTC.
if ($finBefore) {
	mysqli_query($db, "UPDATE finance_collection SET collection_amount = {$finBefore['collection_amount']}, collection_date = '{$finBefore['collection_date']}' WHERE collection_id = {$finBefore['collection_id']}");
} else {
	mysqli_query($db, "DELETE FROM finance_collection WHERE col = '$ym' AND collection_particular = 'Community tax (CTC)'");
}
mysqli_query($db, "DELETE FROM ctc_issue WHERE ctc_id = $zzCtc");

echo "Every sidebar link, for every role\n";
$accounts = ['admin', 'captain', 'infrastructure', 'Peace', 'Treasurer', 'Chairman', 'healthworker'];
foreach ($accounts as $account) {
	$row = mysqli_fetch_assoc(mysqli_query($db, "SELECT Position, Committee FROM accounts WHERE Username = '" . mysqli_real_escape_string($db, $account) . "'"));
	$aj = login($account, $account);
	$landing = http('GET', "$base/home.php", null, $aj)['redirect'];
	// Test accounts sign in with password = username; skip one whose password was changed.
	if ($landing === "$base/index.php" || $landing === '') {
		echo "  SKIP  $account: its password is no longer the test password
";
		continue;
	}
	$page = http('GET', $landing, null, $aj)['body'];
	preg_match_all('#<a class="bmis-nav-module[^"]*" href="([^"]+)"[^>]*>.*?<span>([^<]+)</span>#s', $page, $mods);
	$expected = array_column(array_filter(bmis_nav_modules(), function ($m) use ($row) {
		return in_array($m['key'], bmis_role_module_keys($row['Position'], $row['Committee']), true);
	}), 'label');
	$labels = array_map(function ($l) { return html_entity_decode($l, ENT_QUOTES); }, $mods[2]);
	check("$account sees exactly their modules", $labels === array_values($expected), implode(', ', $labels));
	preg_match_all('#<a class="bmis-nav-(?:module|item)[^"]*" href="([^"]+)"#', $page, $links);
	$bad = [];
	foreach (array_unique($links[1]) as $href) {
		$offset = log_size();
		$r = http('GET', 'http://localhost' . html_entity_decode($href), null, $aj);
		$fatal = fatal_logged_since($offset);
		if ($r['code'] !== 200 || shell_count($r['body']) !== 1 || $fatal !== '') {
			$bad[] = "$href (HTTP {$r['code']}, sidebars " . shell_count($r['body']) . ($fatal ? ", $fatal" : '') . ')';
		}
	}
	check("$account: all " . count(array_unique($links[1])) . ' sidebar links open inside the shell', !$bad, implode('; ', array_slice($bad, 0, 4)));
	if ($account === 'admin') {
		$externalOn = [];
		foreach (array_unique($links[1]) as $href) {
			$ext = external_assets(http('GET', 'http://localhost' . html_entity_decode($href), null, $aj)['body']);
			if ($ext) {
				$externalOn[] = html_entity_decode($href) . ': ' . $ext[0];
			}
		}
		check('no sidebar page loads CSS/JS from the internet', !$externalOn, implode('; ', array_slice($externalOn, 0, 3)));
		check('Secretary reaches Accounts; the old Account settings link is gone', strpos($page, 'href="' . $basePath . '/account.php"') !== false && strpos($page, 'admin.php"') === false);
	}
	if ($account === 'captain') {
		check('Captain reaches Accounts too (My account)', strpos($page, 'href="' . $basePath . '/account.php"') !== false);
	}
}
echo "Legacy pages cannot break the layout\n";
$po = http('GET', "$base/Peace_and_Order/incident.php", null, $jar)['body'];
$mainStart = strpos($po, '<main');
$main = substr($po, $mainStart, strpos($po, '</main>') - $mainStart);
check('Peace & Order: content area tags balanced', preg_match_all('#<div\b#i', $main) === preg_match_all('#</div>#i', $main) && preg_match_all('#</nav>#i', $main) === preg_match_all('#<nav\b#i', $main));
check('Incidents list uses the list pattern (views dropdown, toolbar, rows)', strpos($po, 'class="list-views"') !== false && strpos($po, 'class="stat-row"') === false && (strpos($po, 'data-list="incidents"') !== false || strpos($po, 'class="list-empty"') !== false) && strpos($po, 'assets/css/bmis-theme.css') !== false);
check('Peace & Order: page title is not "Document"', strpos($po, '<h1 class="bmis-page-title">Document</h1>') === false);

echo "Peace & Order matches the green theme\n";
$poPages = ['add_blotter.php'];
foreach ($poPages as $p) {
	$body = http('GET', "$base/Peace_and_Order/$p", null, $jar)['body'];
	check("Peace & Order $p loads the green theme", strpos($body, 'assets/css/bmis-bs4-theme.css') !== false);
}
// Old Peace & Order pages: fileblotter.php never saved (no script loaded), view.php and
// opening.php duplicated the incident list. They now redirect to the working pages.
foreach (['fileblotter.php' => 'add_blotter.php', 'view.php' => 'incident.php', 'opening.php' => 'incident.php'] as $old => $new) {
	$r = http('GET', "$base/Peace_and_Order/$old", null, $jar);
	check("Peace & Order $old redirects to $new", str_ends_with($r['redirect'], "/Peace_and_Order/$new"), "redirect: {$r['redirect']}");
}
$poItems = array_column(bmis_nav_modules()[4]['items'], 'href');
check('Peace & Order sidebar lists only working pages', $poItems === ['Peace_and_Order/incident.php', 'Peace_and_Order/add_blotter.php', 'Peace_and_Order/hearings.php'], implode(', ', $poItems));
$poCss = (string) @file_get_contents(BMIS_ROOT . '/assets/css/bmis-bs4-theme.css');
check('Bootstrap 4 theme makes primary buttons green (AA-safe #0f7a4c)', (bool) preg_match('#\.btn-primary\b[^{]*\{[^}]*background-color:\s*\#0f7a4c\s*!important#i', $poCss));
check('Bootstrap 4 theme overrides the module font', (bool) preg_match('#body[^{]*\{[^}]*font-family:[^;]*Segoe UI[^;]*!important#i', $poCss));
foreach (['add_blotter.php', 'update_incident.php', 'edit_person.php', 'new_person.php'] as $p) {
	$src = file_get_contents(BMIS_ROOT . "/Peace_and_Order/$p");
	check("$p: no <font> tags or inline-styled headings", stripos($src, '<font') === false && !preg_match('#<h6 style=#i', $src));
	check("$p: sections use section-title headings", strpos($src, 'class="section-title"') !== false);
}

echo "Old per-module menus removed\n";
$oldMenus = [
	'Clearance_and_Forms/index.php' => '<nav style="background: #14aa6c">',
	'Communication/index.php' => 'glyphicon',
	'Special_Projects/Projects.php' => 'class="navbar"',
	'Barangay_Officials/index.php' => 'id="lia"',
	'Health_and_Sanitation/Records.php' => '<div class="nav">',
];
foreach ($oldMenus as $p => $marker) {
	$r = http('GET', "$base/$p", null, $jar);
	check("$p has no old menu", $r['code'] === 200 && strpos($r['body'], $marker) === false, "found $marker");
}
$r = http('GET', "$base/Finance/index.php", null, $jar);
check('Finance home no longer navigates inside an iframe', stripos($r['body'], '<iframe class="frame"') === false, "HTTP {$r['code']} {$r['redirect']}");
foreach (['Finance/ClearanceSettings.php', 'Health_and_Sanitation/Records.php', 'Health_and_Sanitation/Medicines.php'] as $p) {
	$found = bmis_nav_find($p);
	check("$p is in the sidebar", $found !== null && $found['item'] !== null);
}

$dash = http('GET', "$base/Resident_Profiling/Dash/pages/index.php", null, $jar)['body'];
check('Dashboard needs no Google Charts', strpos($dash, 'gstatic.com') === false && strpos($dash, 'loader.js') === false);

echo "Resident list\n";
$r = http('GET', "$base/Resident_Profiling/resident.php", null, $jar);
$list = $r['body'];
check('resident list uses Bootstrap 5, not the old Bootstrap 3', strpos($list, 'assets/vendor/bootstrap/css/bootstrap.min.css') !== false && strpos($list, 'href="css/bootstrap.min.css"') === false);
check('resident list has a search box', (bool) preg_match('#<input[^>]*id="residentSearch"#', $list));
foreach (['All', 'Male', 'Female', 'Infant', 'Minor', 'Teen', 'Adult', 'Senior', 'Employed', 'Unemployed'] as $chip) {
	check("filter chip: $chip", (bool) preg_match('#<label class="chip[^"]*"[^>]*>' . $chip . '</label>#', $list));
}
check('rows offer Issue clearance for the resident', strpos($list, "../Clearance_and_Forms/index.php?res_ID=$rid\"") !== false);
check('Edit links use the real file name Edit.php', strpos($list, 'href="edit.php?') === false && strpos($list, 'href="Edit.php?id=') !== false);
check('Add resident form still posts the same fields', strpos($list, 'name="res_fname"') !== false && strpos($list, 'name="insert"') !== false);
$hw = login('healthworker', 'healthworker');
$hwList = http('GET', "$base/Resident_Profiling/resident.php", null, $hw)['body'];
check('roles without Clearance get no Issue clearance action', strpos($hwList, 'Clearance_and_Forms/index.php?res_ID=') === false);
$r = http('GET', "$base/Clearance_and_Forms/index.php?res_ID=$rid", null, $jar);
check('Issue clearance link runs the blotter check', strpos($r['body'], 'Resident is clear!') !== false);

echo "Resident add and edit forms keep every field\n";
function form_field_names($html) {
	preg_match_all('#<(?:input|select|textarea)\b[^>]*\bname="([^"]+)"#i', $html, $m);
	$names = array_values(array_unique($m[1]));
	sort($names);
	return $names;
}
// Captured from the pages before the Task 7 redesign.
$addFields = ['image', 'insert', 'pwd_disability', 'pwd_id', 'res_address', 'res_bdate', 'res_block', 'res_building', 'res_citizenship', 'res_civilstatus', 'res_contactnum', 'res_contacttype', 'res_fname', 'res_gender', 'res_height', 'res_houseno', 'res_lname', 'res_lot', 'res_mname', 'res_occupation', 'res_occupationstatus', 'res_phase', 'res_purokno', 'res_religion', 'res_street', 'res_subd', 'res_suffix', 'res_trabaho', 'res_unit', 'res_weight', 'sector_pwd', 'sector_solo', 'solo_id'];
$editFields = ['image', 'new_address', 'new_addressBlock', 'new_addressBuilding', 'new_addressHouse', 'new_addressPhase', 'new_addressStreet', 'new_addressSubdi', 'new_addressUnit', 'new_bday', 'new_fname', 'new_gender', 'new_height', 'new_lname', 'new_marital', 'new_mname', 'new_occuStat', 'new_purok', 'new_status', 'new_weight', 'pwd_disability', 'pwd_id', 'res_addressLot', 'res_citizenship', 'res_contactnum', 'res_contacttype', 'res_occupation', 'res_religion', 'res_suffix', 'res_trabaho', 'sector_pwd', 'sector_solo', 'solo_id', 'user_id'];
preg_match('#<div class="modal fade" id="myModal".*?</form>#s', $list, $addForm);
$gotAdd = form_field_names($addForm[0] ?? '');
check('add form has exactly the original fields', $gotAdd === $addFields, 'missing: ' . implode(',', array_diff($addFields, $gotAdd)) . ' extra: ' . implode(',', array_diff($gotAdd, $addFields)));
$editPage = http('GET', "$base/Resident_Profiling/Edit.php?id=$rid", null, $jar)['body'];
$gotEdit = form_field_names($editPage);
check('edit form has exactly the original fields', $gotEdit === $editFields, 'missing: ' . implode(',', array_diff($editFields, $gotEdit)) . ' extra: ' . implode(',', array_diff($gotEdit, $editFields)));
check('edit page uses Bootstrap 5', strpos($editPage, 'assets/vendor/bootstrap/css/bootstrap.min.css') !== false);
$profile = http('GET', "$base/Resident_Profiling/profile-final.php?id=$rid", null, $jar)['body'];
check('profile page uses Bootstrap 5', strpos($profile, 'assets/vendor/bootstrap/css/bootstrap.min.css') !== false);
check('add form groups fields into sections', strpos($addForm[0] ?? '', '>Personal<') !== false && strpos($addForm[0] ?? '', '>Address<') !== false);

echo "Clearance & Forms\n";
$issue = http('GET', "$base/Clearance_and_Forms/index.php?res_ID=$rid", null, $jar)['body'];
check('issue page uses Bootstrap 5', strpos($issue, 'assets/vendor/bootstrap/css/bootstrap.min.css') !== false && strpos($issue, 'href="bootstrap.css"') === false);
check('forms are radio cards with the same values', (bool) preg_match('#<input[^>]*type="radio"[^>]*name="forms"[^>]*value="Barangay Clearance"#', $issue));
// With an OR booklet registered the OR is shown read-only (no name); otherwise it is typed as "or".
check('OR and CTC inputs keep their names', ((bool) preg_match('#name="or"#', $issue) || (bool) preg_match('#id="or" value="[^"]+" readonly#', $issue)) && (bool) preg_match('#name="crc"#', $issue));
check('submit keeps name labuleh', (bool) preg_match('#<(button|input)[^>]*name="labuleh"#', $issue));
check('the popup shows its 4 steps', preg_match_all('#class="wizard-step"#', $issue) === 4 && strpos($issue, 'id="stepText"') !== false);
check('preselected resident clear: green result box', (bool) preg_match('#class="alert alert-success[^"]*"[^>]*>[^<]*(<[^>]+>[^<]*)*Resident is clear!#', $issue));
$lname = mysqli_fetch_row(mysqli_query($db, "SELECT res_lName FROM resident_detail WHERE res_ID = $rid"))[0];
$found = json_decode(http('GET', "$base/Clearance_and_Forms/index.php?ajax=search&q=" . rawurlencode($lname), null, $jar, ['X-Requested-With' => 'XMLHttpRequest'])['body'], true);
check('resident search answers in the popup (JSON, not the page)', is_array($found) && in_array((string) $rid, array_column($found, 'id'), true));
$frag = http('GET', "$base/Clearance_and_Forms/index.php?ajax=check&id=$rid", null, $jar, ['X-Requested-With' => 'XMLHttpRequest'])['body'];
check('blotter check answers with the step 2 panel only', strpos($frag, 'data-clear="1"') !== false && shell_count($frag) === 0 && strpos($frag, '<body') === false);
check('clear resident: the popup opens at the blotter check', strpos($issue, 'id="issueModal"') !== false && strpos($issue, 'show(2);') !== false && strpos($issue, 'data-clear="1"') !== false);
// A temporary open case for a clear resident, removed right after.
mysqli_query($db, "INSERT INTO ms_incident (incident_title, status, date_incident) VALUES ('ZZTEST', 0, CURDATE())");
$zzCase = (int) mysqli_insert_id($db);
mysqli_query($db, "INSERT INTO ms_incident_offender (incident_id, res_ID, complainantType_ID) VALUES ($zzCase, $rid, 1)");
$blocked = http('GET', "$base/Clearance_and_Forms/index.php?res_ID=$rid", null, $jar)['body'];
check('unsettled case: step 2 is blocked and lists the open case', strpos($blocked, 'data-clear="0"') !== false && strpos($blocked, "Peace_and_Order/update_incident.php?edit=$zzCase") !== false);
mysqli_query($db, "UPDATE ms_incident SET status = 1, settled_on = CURDATE() WHERE incident_id = $zzCase");
$cleared = http('GET', "$base/Clearance_and_Forms/index.php?res_ID=$rid", null, $jar)['body'];
check('once the case is settled the same resident is clear', strpos($cleared, 'data-clear="0"') === false && strpos($cleared, 'data-clear="1"') !== false);
// The chosen purpose sets the fee in the release log; a purpose of another form is refused.
$pid = count_rows("SELECT s.purpose_id FROM finance_clearance_set s JOIN finance_clearance_list l ON l.clearance_id = s.clearance_id WHERE l.clearance_form = 'Barangay Clearance' ORDER BY s.purpose_id DESC LIMIT 1");
if ($pid > 0) {
	$other = count_rows("SELECT s.purpose_id FROM finance_clearance_set s JOIN finance_clearance_list l ON l.clearance_id = s.clearance_id WHERE l.clearance_form <> 'Barangay Clearance' LIMIT 1");
	if ($other > 0) {
		$r = http('POST', "$base/Clearance_and_Forms/index.php", ['forms' => 'Barangay Clearance', 'a1' => $rid, 'purpose' => (string) $other, 'ctc_mode' => 'own', 'crc' => 'ZZCTC', 'or' => 'ZZOR', 'labuleh' => 1], $jar);
		check('a purpose that is not of the chosen form is refused before any number is taken', $r['redirect'] === '' && strpos($r['body'], 'Choose a purpose of Barangay Clearance') !== false && strpos($r['body'], 'show(3);') !== false);
	}
	$before = count_rows("SELECT COALESCE(MAX(release_ID), 0) FROM form_release");
	http('GET', "$base/Clearance_and_Forms/Clearances/BarangayClearance.php?res_ID=$rid&or=ZZTEST-OR9&crc=ZZCTC&purpose=$pid", null, $jar);
	check('the printout logs the chosen purpose and its fee', count_rows("SELECT COUNT(*) FROM form_release fr JOIN finance_clearance_set s ON s.purpose_id = fr.purpose_ID WHERE fr.release_ID > $before AND fr.purpose_ID = $pid AND fr.amount_paid = s.price") === 1);
	mysqli_query($db, "DELETE FROM form_release WHERE release_ID > $before AND or_number = 'ZZTEST-OR9'");
}
mysqli_query($db, "DELETE FROM ms_incident_offender WHERE incident_id = $zzCase");
mysqli_query($db, "DELETE FROM ms_incident WHERE incident_id = $zzCase");
$logs = http('POST', "$base/Clearance_and_Forms/filter.php", ['from' => date('Y-m-d'), 'to' => date('Y-m-d'), 'search' => 'SEARCH'], $jar)['body'];
check('logs page uses Bootstrap 5 and keeps FROM/TO/SEARCH/PRINT', strpos($logs, 'assets/vendor/bootstrap/css/bootstrap.min.css') !== false
	&& strpos($logs, 'name="from"') !== false && strpos($logs, 'name="to"') !== false && strpos($logs, 'name="search"') !== false && strpos($logs, 'name="print"') !== false);
$addr = mysqli_fetch_assoc(mysqli_query($db, "SELECT brgy_Name, citymun_Name, province_Name FROM brgy_address_info WHERE caller_Code = 'setter'"));
$setter = http('POST', "$base/Clearance_and_Forms/setter.php", ['search' => "x' OR '1'='1", 'searchbtn' => 'Search'], $jar)['body'];
check('address search is not open to SQL injection', strpos($setter, 'No barangay matches') !== false);
$setter = http('POST', "$base/Clearance_and_Forms/setter.php", ['a1' => $addr['brgy_Name'], 'a2' => $addr['citymun_Name'], 'a3' => $addr['province_Name'], 'labuleh' => ''], $jar)['body'];
check('address page shows the saved address and confirms in a popup', strpos($setter, 'Address saved.') !== false && strpos($setter, 'id="confirmModal"') !== false && strpos($setter, 'id="currentAddress"') !== false);
$setter = http('POST', "$base/Clearance_and_Forms/setter.php", ['search' => 'Bantay', 'searchbtn' => 'Search'], $jar)['body'];
check('searching a city without barangays offers to type the address', strpos($setter, 'data-place="BANTAY, ILOCOS SUR"') !== false);
if (count_rows("SELECT COUNT(*) FROM ref_brgy WHERE citymun_Code = '012934'") > 0) {
	$setter = http('POST', "$base/Clearance_and_Forms/setter.php", ['search' => 'Mindoro', 'searchbtn' => 'Search'], $jar)['body'];
	check('Vigan barangays are listed (Mindoro)', strpos($setter, 'data-brgy="Mindoro"') !== false);
}
http('POST', "$base/Clearance_and_Forms/setter.php", ['a1' => 'ZZTEST', 'place' => 'NOWHERE, NO PROVINCE', 'labuleh' => ''], $jar);
check('typed address with an unknown city is refused', count_rows("SELECT COUNT(*) FROM brgy_address_info WHERE brgy_Name = 'ZZTEST'") === 0);
http('POST', "$base/Clearance_and_Forms/setter.php", ['a1' => 'ZZTEST', 'place' => 'CITY OF VIGAN (Capital), ILOCOS SUR', 'labuleh' => ''], $jar);
check('typed address saves the city without "(Capital)"', count_rows("SELECT COUNT(*) FROM brgy_address_info WHERE brgy_Name = 'ZZTEST' AND citymun_Name = 'CITY OF VIGAN' AND province_Name = 'ILOCOS SUR'") === 1);
$st = $db->prepare("UPDATE brgy_address_info SET brgy_Name = ?, citymun_Name = ?, province_Name = ? WHERE caller_Code = 'setter'");
$st->bind_param('sss', $addr['brgy_Name'], $addr['citymun_Name'], $addr['province_Name']);
$st->execute();

echo "Clearance report\n";
$bc = count_rows("SELECT clearance_id FROM finance_clearance_list WHERE clearance_form = 'Barangay Clearance'");
$expect = count_rows("SELECT COUNT(*) FROM form_release WHERE form_ID = $bc AND release_Date >= '2000-01-01'");
$rep = http('GET', "$base/Clearance_and_Forms/Report.php?from=2000-01-01&to=" . date('Y-m-d') . "&type=$bc", null, $jar)['body'];
check('report counts the releases of one clearance type', (bool) preg_match('#id="totalCount">' . number_format($expect) . '<#', $rep), "expected $expect");
$all = count_rows("SELECT COUNT(*) FROM form_release WHERE release_Date >= '2000-01-01'");
$rep = http('GET', "$base/Clearance_and_Forms/Report.php?from=2000-01-01&to=" . date('Y-m-d') . "&group=month", null, $jar)['body'];
check('report by month totals every release', (bool) preg_match('#id="totalCount">' . number_format($all) . '<#', $rep) && strpos($rep, '>By month<') !== false);
$csv = http('GET', "$base/Clearance_and_Forms/Report.php?from=2000-01-01&to=" . date('Y-m-d') . "&export=csv", null, $jar);
check('report exports CSV with a total line', strpos($csv['content_type'], 'text/csv') === 0 && (bool) preg_match('#\nTotal,,' . $all . ',#', $csv['body']));
$pdf = http('GET', "$base/Clearance_and_Forms/Report.php?from=2000-01-01&to=" . date('Y-m-d') . "&export=pdf", null, $jar)['body'];
check('report prints as PDF', strncmp($pdf, '%PDF', 4) === 0);
check('report is in the sidebar', bmis_nav_find('Clearance_and_Forms/Report.php')['item'] !== null);
$or = 'ZZOR' . time();
http('GET', "$base/Clearance_and_Forms/Clearances/BarangayClearance.php?res_ID=$rid&or=$or&crc=ZZCTC1", null, $jar);
http('GET', "$base/Clearance_and_Forms/Clearances/BarangayClearance.php?res_ID=$rid&or=$or&crc=ZZCTC1", null, $jar);
$price = mysqli_fetch_row(mysqli_query($db, "SELECT s.price FROM finance_clearance_set s WHERE s.clearance_id = $bc ORDER BY s.purpose_id LIMIT 1"))[0] ?? null;
$saved = mysqli_fetch_assoc(mysqli_query($db, "SELECT COUNT(*) n, MAX(ctc_number) ctc, MAX(amount_paid) amt, MAX(res_ID) res FROM form_release WHERE or_number = '$or'"));
check('issuing a clearance saves its OR, CTC, resident and amount', (int) $saved['n'] >= 1 && $saved['ctc'] === 'ZZCTC1' && (int) $saved['res'] === $rid && ($price === null ? $saved['amt'] === null : (float) $saved['amt'] === (float) $price), json_encode($saved));
check('reprinting the same OR does not log it twice', (int) $saved['n'] === 1);
$resName = mysqli_fetch_row(mysqli_query($db, "SELECT res_lName FROM resident_detail WHERE res_ID = $rid"))[0];
foreach (['', '&group=month'] as $view) {
	$page = http('GET', "$base/Clearance_and_Forms/Report.php?from=" . date('Y-m-d') . '&to=' . date('Y-m-d') . $view, null, $jar)['body'];
	check('report' . ($view ? ' by month' : '') . ' lists each receipt with its OR and requestor', strpos($page, '>Details of receipts<') !== false && strpos($page, ">$or<") !== false && strpos($page, htmlspecialchars(trim($resName))) !== false && strpos($page, 'withor') === false);
	$csv = http('GET', "$base/Clearance_and_Forms/Report.php?from=" . date('Y-m-d') . '&to=' . date('Y-m-d') . $view . '&export=csv', null, $jar)['body'];
	check('CSV export' . ($view ? ' by month' : '') . ' has the summary and every receipt (OR, requestor, amount)', strpos($csv, "Summary") !== false && strpos($csv, "Details of receipts") !== false && (bool) preg_match('#,' . $or . ',"?[^,"]*' . preg_quote(trim($resName), '#') . '"?,"?Barangay Clearance"?,[^,]*,ZZCTC1,\d+\.\d\d#', $csv));
}
$pdf = http('GET', "$base/Clearance_and_Forms/Report.php?from=" . date('Y-m-d') . '&to=' . date('Y-m-d') . '&export=pdf', null, $jar)['body'];
check('printed report is a PDF', strncmp($pdf, '%PDF', 4) === 0);
mysqli_query($db, "DELETE FROM form_release WHERE or_number = '$or'");

echo "Logos (JPG, JPEG, PNG)\n";
if (function_exists('imagecreatetruecolor')) {
	// Keep the real logos and put them back afterwards.
	$saved = [];
	$res = mysqli_query($db, "SELECT logo_Name, logo_img FROM ref_logo WHERE logo_Name IN ('Barangay Logo', 'Municipal Logo')");
	while ($row = mysqli_fetch_assoc($res)) {
		$saved[$row['logo_Name']] = $row['logo_img'];
	}
	$makeImage = function ($type, $w, $h) {
		$im = imagecreatetruecolor($w, $h);
		imagefill($im, 0, 0, imagecolorallocate($im, 15, 122, 76));
		$path = tempnam(sys_get_temp_dir(), 'logo') . ($type === 'png' ? '.png' : '.jpg');
		$type === 'png' ? imagepng($im, $path) : imagejpeg($im, $path);
		return $path;
	};
	$logoPage = http('GET', "$base/Clearance_and_Forms/inputLogo.php", null, $jar)['body'];
	preg_match('/name="token" value="([0-9a-f]+)"/', $logoPage, $m);
	$ltok = $m[1] ?? '';
	check('logo page accepts JPG, JPEG and PNG files', strpos($logoPage, 'accept=".jpg,.jpeg,.png,image/jpeg,image/png"') !== false);
	$upload = function ($name, $path, $mime) use ($base, $jar, $ltok) {
		return http('POST', "$base/Clearance_and_Forms/inputLogo.php", ['token' => $ltok, 'logo_type' => $name, 'logo' => new CURLFile($path, $mime, basename($path))], $jar);
	};
	$stored = function ($name) use ($db) {
		$r = mysqli_fetch_row(mysqli_query($db, "SELECT logo_img FROM ref_logo WHERE logo_Name = '$name'"));
		return $r ? getimagesizefromstring((string) $r[0]) : false;
	};
	$png = $makeImage('png', 200, 200);
	$upload('Barangay Logo', $png, 'image/png');
	$info = $stored('Barangay Logo');
	check('PNG logo is saved as PNG', $info && $info['mime'] === 'image/png' && $info[0] === 200);
	$jpg = $makeImage('jpg', 160, 120);
	$upload('Municipal Logo', $jpg, 'image/jpeg');
	$info = $stored('Municipal Logo');
	check('JPEG logo is saved as JPEG', $info && $info['mime'] === 'image/jpeg' && $info[0] === 160);
	$big = $makeImage('png', 1500, 1200);
	$upload('Barangay Logo', $big, 'image/png');
	$info = $stored('Barangay Logo');
	check('a large logo is scaled down to fit 600 x 600 and stays PNG', $info && $info['mime'] === 'image/png' && $info[0] === 600 && $info[1] === 480);
	$fake = tempnam(sys_get_temp_dir(), 'logo') . '.png';
	file_put_contents($fake, 'not really an image');
	$upload('Barangay Logo', $fake, 'image/png');
	$info = $stored('Barangay Logo');
	check('a file that is not a real JPG/PNG is refused (logo unchanged)', $info && $info[0] === 600);
	$page = http('GET', "$base/Clearance_and_Forms/inputLogo.php", null, $jar)['body'];
	check('logos are shown with their real type', strpos($page, 'src="data:image/png;base64,') !== false && strpos($page, 'src="data:image/jpeg;base64,') !== false);
	$print = http('GET', "$base/Clearance_and_Forms/logs.php?startd=" . date('Y-m-d') . '&endd=' . date('Y-m-d'), null, $jar)['body'];
	check('printouts label each logo with its real type', strpos($print, 'data:image/png;base64,') !== false && strpos($print, 'data:image/jpeg;base64,') !== false);
	check('old logo pages lead to the Logos page', strpos(http('GET', "$base/Report/changelogo.php?id=1", null, $jar)['redirect'], 'Clearance_and_Forms/inputLogo.php') !== false);
	$put = $db->prepare('UPDATE ref_logo SET logo_img = ? WHERE logo_Name = ?');
	foreach ($saved as $name => $bytes) {
		$put->bind_param('ss', $bytes, $name);
		$put->execute();
	}
	foreach ([$png, $jpg, $big, $fake] as $f) {
		@unlink($f);
	}
	$restored = mysqli_fetch_row(mysqli_query($db, "SELECT MD5(logo_img) FROM ref_logo WHERE logo_Name = 'Barangay Logo'"))[0];
	check('the real logos are restored after the test', $restored === md5((string) ($saved['Barangay Logo'] ?? '')));
} else {
	echo "  SKIP  logo tests need the GD extension\n";
}

echo "Notifications (bell)\n";
$bellOf = function ($account) use ($base) {
	$j = login($account, $account);
	$landing = http('GET', "$base/home.php", null, $j)['redirect'];
	$body = http('GET', $landing, null, $j)['body'];
	preg_match('#<div class="bmis-alerts-panel".*?</div></div>#s', $body, $m);
	return $m[0] ?? '';
};
$expired = count_rows("SELECT COUNT(*) FROM inventory_drugs WHERE drug_Expiration_Date < CURDATE()");
$hw = $bellOf('healthworker');
check('health worker is told about expired medicines', $expired === 0 || strpos($hw, "$expired medicine") !== false && strpos($hw, 'Health_and_Sanitation/Medicines.php') !== false, strip_tags($hw));
check('health worker is not shown peace and order items', strpos($hw, 'incident') === false);
$newInc = count_rows("SELECT COUNT(*) FROM ms_incident WHERE date_reported >= NOW() - INTERVAL 3 DAY");
$cap = $bellOf('captain');
check('captain is told about new incidents', $newInc === 0 || strpos($cap, "$newInc new incident") !== false, strip_tags($cap));
$late = count_rows("SELECT COUNT(*) FROM annual_project WHERE status <> 'Completed' AND end > '1000-01-01' AND end < CURDATE()");
check('captain is told about projects past their completion date', $late === 0 || strpos($cap, "$late project") !== false, strip_tags($cap));
$peace = $bellOf('Peace');
check('peace and order councilor sees incidents too', $newInc === 0 || strpos($peace, 'new incident') !== false);
$orLeft = count_rows("SELECT COALESCE(SUM(last_no - next_no + 1), 0) FROM or_booklet WHERE kind = 'OR' AND next_no <= last_no");
$sec = $bellOf('admin');
check('secretary is only warned about OR booklets when 5 or fewer are left', ($orLeft > 5) === (strpos($sec, 'OR form') === false && strpos($sec, 'OR booklet is used up') === false) || count_rows("SELECT COUNT(*) FROM or_booklet WHERE kind = 'OR'") === 0);
check('bell panel is on every page', $sec !== '' && $hw !== '' && $cap !== '');

echo "Records-office design\n";
$acc = http('GET', "$base/account.php", null, $jar)['body'];
check('accounts list does not show password hashes', strpos($acc, '$2y$') === false && strpos($acc, '<th> Password </th>') === false);
$dash = http('GET', "$base/Resident_Profiling/Dash/pages/index.php", null, $jar)['body'];
// The owner kept the original coloured panels; the pie became one bar chart per breakdown.
check('dashboard shows the resident panels and a chart per breakdown', strpos($dash, 'panel-red') !== false
	&& count(array_filter(['agechart', 'sexchart', 'civilchart', 'workchart', 'purokchart', 'sectorchart'], function ($id) use ($dash) { return strpos($dash, 'id="' . $id . '"') !== false; })) === 6);
check('the barangay is named once, in the sidebar, not again above each title', strpos($dash, 'class="bmis-office"') === false && strpos($dash, 'class="bmis-brand-sub">Barangay ') !== false);
$theme = file_get_contents(__DIR__ . '/../assets/css/bmis-theme.css');
check('buttons use the AA-safe green #0f7a4c (white text 5.4:1)', (bool) preg_match('#\.btn-primary\s*\{[^}]*--bs-btn-bg:\s*\#0f7a4c#', $theme));

echo "Landing page and login\n";
$r = http('GET', "$base/home.php", null, $jar);
check('Secretary lands on the Dashboard', str_ends_with($r['redirect'], '/Resident_Profiling/Dash/pages/index.php'), "redirect: {$r['redirect']}");
check('home.php has no frameset', stripos($r['body'], '<frameset') === false);
$sk = login('Chairman', 'Chairman');
$r = http('GET', "$base/home.php", null, $sk);
check('SK Chairman lands on Announcements', str_ends_with($r['redirect'], '/Communication/index.php'), "redirect: {$r['redirect']}");
// A councilor whose committee is not on the list opens no modules (temporary account).
$hash = mysqli_real_escape_string($db, password_hash('zztest-pass-9', PASSWORD_DEFAULT));
mysqli_query($db, "INSERT INTO accounts (Fullname, Username, Emailaddress, device_Id, Password, Position, Committee, position_id) VALUES ('ZZTEST None', 'ZZTESTNONE', '', '', '$hash', 'Barangay Councilor', 'Tourism', 0)");
$none = login('ZZTESTNONE', 'zztest-pass-9');
$r = http('GET', "$base/home.php", null, $none);
check('account with no modules lands on Account', str_ends_with($r['redirect'], '/account.php'), "redirect: {$r['redirect']}");
mysqli_query($db, "DELETE FROM accounts WHERE Username = 'ZZTESTNONE'");
$sports = login('Sports', 'Sports');
$r = http('GET', "$base/home.php", null, $sports);
check('councilor recorded as "Sports" now opens the Dashboard (counts as Sports and Youth)', str_ends_with($r['redirect'], '/Resident_Profiling/Dash/pages/index.php'), "redirect: {$r['redirect']}");
$r = http('GET', "$base/modules.php", null, $jar);
check('old modules.php frame redirects to home.php', str_ends_with($r['redirect'], '/home.php'), "redirect: {$r['redirect']}");
$r = http('GET', "$base/home.php", null, tempnam(sys_get_temp_dir(), 'bmis'));
check('home.php sends anonymous visitors to login', str_ends_with($r['redirect'], '/index.php'), "redirect: {$r['redirect']}");
$r = http('GET', "$base/index.php", null, tempnam(sys_get_temp_dir(), 'bmis'));
foreach (['name="username"', 'name="password"', 'name="submit"', 'Barangay Management Information System', 'Republic of the Philippines', 'bmis-theme.css'] as $needle) {
	check("login page contains $needle", strpos($r['body'], $needle) !== false);
}
check('login page loads no external CSS/JS', !external_assets($r['body']));

exit(test_summary());
