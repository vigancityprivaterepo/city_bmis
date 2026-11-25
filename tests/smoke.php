<?php
// Smoke tests for BMIS: logs in over HTTP, submits the main forms of each
// module, checks the database rows they write, then removes those rows.
//
// Usage (from the project root, with Apache + MySQL running):
//   php tests/smoke.php
// Settings come from .env plus optional TEST_BASE_URL, TEST_USER, TEST_PASS.
// Every row created here carries the marker "ZZTEST" and is deleted at the end.

require __DIR__ . '/lib.php';

$user = bmis_env('TEST_USER', 'admin');
$pass = bmis_env('TEST_PASS', 'admin');
$jar = tempnam(sys_get_temp_dir(), 'bmis');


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

// Text of an FPDF document (its page streams are zlib-compressed).
function gzuncompress_pdf_text($pdf) {
	$text = '';
	if (preg_match_all('/stream
?
(.*?)
?
endstream/s', $pdf, $m)) {
		foreach ($m[1] as $stream) {
			$plain = @gzuncompress($stream);
			$text .= $plain === false ? $stream : $plain;
		}
	}
	return $text;
}

function cleanup() {
	global $db;
	mysqli_query($db, "DELETE FROM accounts WHERE Username LIKE 'ZZTEST%'");
	mysqli_query($db, "DELETE FROM announce WHERE announcement LIKE 'ZZTEST%'");
	mysqli_query($db, "DELETE FROM sms_category WHERE category LIKE 'ZZTEST%'");
	mysqli_query($db, "DELETE FROM sb_measure WHERE title LIKE 'ZZTEST%'");
	mysqli_query($db, "DELETE FROM drr_event WHERE name LIKE 'ZZTEST%'");
	mysqli_query($db, "DELETE FROM biz_business WHERE name LIKE 'ZZTEST%'");
	mysqli_query($db, "DELETE FROM form_release WHERE or_number LIKE 'ZZTEST-OR%'");
	mysqli_query($db, "DELETE FROM drr_center WHERE name LIKE 'ZZTEST%'");
	mysqli_query($db, "DELETE FROM sb_session WHERE minutes LIKE 'ZZTEST%'");
	mysqli_query($db, "DELETE s FROM resident_sector s JOIN resident_detail rd ON rd.res_ID = s.res_ID WHERE rd.res_fName = 'ZZTEST'");
	mysqli_query($db, "DELETE m FROM household_member m JOIN household h ON h.household_id = m.household_id WHERE h.address LIKE 'ZZTEST%'");
	mysqli_query($db, "DELETE FROM household WHERE address LIKE 'ZZTEST%'");
	mysqli_query($db, "DELETE FROM annual_project WHERE program LIKE 'ZZTEST%'");
	mysqli_query($db, "DELETE FROM youth_investment WHERE programs LIKE 'ZZTEST%' OR issues = 'ZZTEST'");
	mysqli_query($db, "DELETE r FROM inventory_drugs_release r JOIN inventory_drugs d ON d.drug_ID = r.drug_ID WHERE d.drug_Name = 'ZZTEST'");
	mysqli_query($db, "DELETE FROM inventory_drugs WHERE drug_Name = 'ZZTEST'");
	mysqli_query($db, "DELETE FROM resident_vaccinated WHERE vac_Name LIKE 'ZZTEST%'");
	mysqli_query($db, "DELETE FROM resident_death WHERE death_Cost = 'ZZTEST'");
	mysqli_query($db, "DELETE FROM finance_collection WHERE collection_particular IN ('ZZTEST', 'Zztest')");
	mysqli_query($db, "DELETE FROM finance_disbursement WHERE disbursement_particular IN ('ZZTEST', 'Zztest')");
	mysqli_query($db, "DELETE s FROM finance_fundoperation_mooeset s JOIN finance_fundoperation_mooe a ON a.mooe_id = s.mooe_id WHERE a.mooe_type LIKE 'ZZTEST%'");
	mysqli_query($db, "DELETE FROM finance_fundoperation_mooe WHERE mooe_type LIKE 'ZZTEST%'");
	mysqli_query($db, "DELETE s FROM finance_clearance_set s JOIN finance_clearance_list l ON l.clearance_id = s.clearance_id WHERE l.clearance_form LIKE 'ZZTEST%'");
	mysqli_query($db, "DELETE FROM finance_clearance_list WHERE clearance_form LIKE 'ZZTEST%'");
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
		mysqli_query($db, "DELETE FROM kp_hearing WHERE incident_id = $id");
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
check('SQL injection in username is rejected', $r['code'] === 200 && strpos($r['body'], 'Wrong username or password.') !== false);
$r = http('POST', "$base/index.php", ['username' => $user, 'password' => $pass, 'submit' => 1], $jar);
check('valid login redirects to home', $r['code'] === 302 && substr($r['redirect'], -9) === '/home.php');
$r = http('GET', "$base/Resident_Profiling/Dash/pages/index.php", null, $jar);
check('sidebar menu loads after login', strpos($r['body'], 'id="bmis-sidebar"') !== false && strpos($r['body'], 'Resident_Profiling/resident.php') !== false);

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

echo "Special Projects\n";
$page = http('GET', "$base/Special_Projects/Projects.php", null, $jar);
preg_match('/name="token" value="([0-9a-f]+)"/', $page['body'], $m);
$ptok = $m[1] ?? '';
check('projects page loads', $page['code'] === 200 && $ptok !== '', "HTTP {$page['code']}");
$sp = function ($path, $fields) use ($base, $jar, $ptok) {
	return http('POST', "$base/Special_Projects/$path", $fields + ['token' => $ptok, 'id' => '0', 'action' => 'save'], $jar);
};
$proj = ['year' => date('Y'), 'aip' => '1', 'program' => 'ZZTEST', 'department' => 'Test', 'e_output' => 'Test output', 'fund' => 'bdf',
	'start' => date('Y-m-d'), 'end' => date('Y-m-d', strtotime('+1 month')), 'amount' => '1,000', 'status' => 'On-Going'];
$sp('Projects.php', $proj);
$pid = count_rows("SELECT project_id FROM annual_project WHERE program = 'ZZTEST' AND source = 'Barangay Development Fund' AND amount = 1000");
check('project added under its fund', $pid > 0);
$sp('Projects.php', ['program' => 'ZZTEST bad dates', 'end' => date('Y-m-d', strtotime('-1 day'))] + $proj);
check('completion before start is refused', count_rows("SELECT COUNT(*) FROM annual_project WHERE program = 'ZZTEST bad dates'") === 0);
$sp('Projects.php', ['id' => (string) $pid, 'fund' => 'sk', 'status' => 'Completed', 'amount' => '2500'] + $proj);
check('project edited (fund, status, cost)', count_rows("SELECT COUNT(*) FROM annual_project WHERE project_id = $pid AND source = 'Sangguniang Kabataan Fund' AND status = 'Completed' AND amount = 2500") === 1);
$list = http('GET', "$base/Special_Projects/Projects.php?y=" . date('Y') . '&f=sk', null, $jar)['body'];
check('fund filter shows the project', strpos($list, 'ZZTEST') !== false);
$list = http('GET', "$base/Special_Projects/Projects.php?y=" . date('Y') . '&f=bdf', null, $jar)['body'];
check('other funds do not', strpos($list, '>ZZTEST<') === false);
http('POST', "$base/Special_Projects/Projects.php", ['token' => $ptok, 'action' => 'delete', 'id' => (string) $pid], $jar);
check('project deleted', count_rows("SELECT COUNT(*) FROM annual_project WHERE project_id = $pid") === 0);
$sp('Youth.php', ['year' => date('Y'), 'issues' => 'ZZTEST', 'programs' => 'ZZTEST program', 'result' => 'Test', 'start' => date('Y-m-d'), 'end' => date('Y-m-d'), 'amount' => '500', 'status' => 'On-Going']);
$yid = count_rows("SELECT youth_id FROM youth_investment WHERE programs = 'ZZTEST program' AND source = 'Youth Investment Plan'");
check('youth program added against the Youth Investment Plan fund', $yid > 0);
http('POST', "$base/Special_Projects/Youth.php", ['token' => $ptok, 'action' => 'delete', 'id' => (string) $yid], $jar);
check('youth program deleted', count_rows("SELECT COUNT(*) FROM youth_investment WHERE youth_id = $yid") === 0);
$sp('Procurement.php', ['item' => 'ZZTEST', 'description' => 'Test', 'unit' => 'pc', 'ucost' => '12.50', 'quantity' => '4']);
check('procurement item added with total = unit cost x quantity', count_rows("SELECT COUNT(*) FROM annual_procurement WHERE item = 'ZZTEST' AND total = 50.00") === 1);
check('old fund page redirects to Projects', strpos(http('GET', "$base/Special_Projects/viewbdf.php", null, $jar)['redirect'], 'Projects.php') !== false);

echo "Health & Sanitation\n";
$page = http('GET', "$base/Health_and_Sanitation/Medicines.php", null, $jar);
preg_match('/name="token" value="([0-9a-f]+)"/', $page['body'], $m);
$htok = $m[1] ?? '';
check('medicines page loads', $page['code'] === 200 && $htok !== '', "HTTP {$page['code']}");
$med = function ($fields, $path = 'Medicines.php') use ($base, $jar, $htok) {
	return http('POST', "$base/Health_and_Sanitation/$path", $fields + ['token' => $htok, 'id' => '0'], $jar);
};
$stock = function ($id) { return count_rows("SELECT drug_Qnty FROM inventory_drugs WHERE drug_ID = $id"); };
$med(['action' => 'save', 'name' => 'ZZTEST', 'description' => 'Test', 'qty' => '5', 'expiry' => date('Y-m-d', strtotime('+1 year'))]);
$drug = count_rows("SELECT drug_ID FROM inventory_drugs WHERE drug_Name = 'ZZTEST'");
check('medicine added', $drug > 0 && $stock($drug) === 5);
$hres = mysqli_fetch_assoc(mysqli_query($db, "SELECT res_ID, res_fName, res_mName, res_lName FROM resident_detail ORDER BY res_ID LIMIT 1"));
$picker = trim($hres['res_lName']) . ', ' . trim(preg_replace('/\s+/', ' ', $hres['res_fName'] . ' ' . $hres['res_mName'])) . ' (#' . $hres['res_ID'] . ')';
$med(['action' => 'save_given', 'drug' => (string) $drug, 'resident' => $picker, 'qty' => '3', 'date' => date('Y-m-d')]);
$rel = count_rows("SELECT drgrelease_ID FROM inventory_drugs_release WHERE drug_ID = $drug AND res_ID = {$hres['res_ID']} AND drgrelease_Qnty = 3");
check('giving medicine records it and takes it from stock', $rel > 0 && $stock($drug) === 2);
$med(['action' => 'save_given', 'drug' => (string) $drug, 'resident' => $picker, 'qty' => '5', 'date' => date('Y-m-d')]);
check('giving more than is in stock is refused', count_rows("SELECT COUNT(*) FROM inventory_drugs_release WHERE drug_ID = $drug") === 1 && $stock($drug) === 2);
$med(['action' => 'save_given', 'drug' => (string) $drug, 'resident' => 'Nobody (#999999)', 'qty' => '1', 'date' => date('Y-m-d')]);
check('unknown resident is refused', count_rows("SELECT COUNT(*) FROM inventory_drugs_release WHERE drug_ID = $drug") === 1);
$med(['action' => 'save_given', 'id' => (string) $rel, 'drug' => (string) $drug, 'resident' => $picker, 'qty' => '1', 'date' => date('Y-m-d')], 'Records.php?tab=given');
check('editing the quantity given corrects the stock', count_rows("SELECT drgrelease_Qnty FROM inventory_drugs_release WHERE drgrelease_ID = $rel") === 1 && $stock($drug) === 4);
$med(['action' => 'delete', 'id' => (string) $drug]);
check('medicine that was given out cannot be deleted', $stock($drug) === 4);
$med(['action' => 'restock', 'id' => (string) $drug, 'qty' => '10']);
check('restock adds to stock', $stock($drug) === 14);
$med(['action' => 'delete_given', 'id' => (string) $rel], 'Records.php?tab=given');
check('deleting a record puts its quantity back', count_rows("SELECT COUNT(*) FROM inventory_drugs_release WHERE drgrelease_ID = $rel") === 0 && $stock($drug) === 15);
$med(['action' => 'delete', 'id' => (string) $drug]);
check('unused medicine deleted', count_rows("SELECT COUNT(*) FROM inventory_drugs WHERE drug_ID = $drug") === 0);
$med(['action' => 'save', 'name' => 'ZZTEST', 'description' => 'Expired', 'qty' => '5', 'expiry' => date('Y-m-d', strtotime('-1 day'))]);
$drug = count_rows("SELECT drug_ID FROM inventory_drugs WHERE drug_Name = 'ZZTEST'");
$med(['action' => 'save_given', 'drug' => (string) $drug, 'resident' => $picker, 'qty' => '1', 'date' => date('Y-m-d')]);
check('expired medicine cannot be given after its expiry date', count_rows("SELECT COUNT(*) FROM inventory_drugs_release WHERE drug_ID = $drug") === 0 && $stock($drug) === 5);
$med(['action' => 'delete', 'id' => (string) $drug]);
$med(['action' => 'save_record', 'resident' => $picker, 'vac_Name' => 'ZZTEST', 'vac_Date' => date('Y-m-d')], 'Records.php?tab=vaccinations');
$vac = count_rows("SELECT vac_ID FROM resident_vaccinated WHERE vac_Name = 'ZZTEST'");
check('vaccination added', $vac > 0);
$med(['action' => 'save_record', 'resident' => $picker, 'vac_Name' => 'ZZTEST2', 'vac_Date' => date('Y-m-d', strtotime('+5 days'))], 'Records.php?tab=vaccinations');
check('vaccination date in the future is refused', count_rows("SELECT COUNT(*) FROM resident_vaccinated WHERE vac_Name = 'ZZTEST2'") === 0);
$med(['action' => 'save_record', 'id' => (string) $vac, 'resident' => $picker, 'vac_Name' => 'ZZTEST Edited', 'vac_Date' => date('Y-m-d')], 'Records.php?tab=vaccinations');
check('vaccination edited', count_rows("SELECT COUNT(*) FROM resident_vaccinated WHERE vac_ID = $vac AND vac_Name = 'ZZTEST Edited'") === 1);
$med(['action' => 'delete_record', 'id' => (string) $vac], 'Records.php?tab=vaccinations');
check('vaccination deleted', count_rows("SELECT COUNT(*) FROM resident_vaccinated WHERE vac_ID = $vac") === 0);
$pregBefore = count_rows("SELECT COUNT(*) FROM resident_pregnant");
$med(['action' => 'save_record', 'resident' => $picker, 'preg_Date' => date('Y-m-d'), 'preg_Labor' => date('Y-m-d', strtotime('-1 day'))], 'Records.php?tab=pregnancies');
check('expected delivery before conception is refused', count_rows("SELECT COUNT(*) FROM resident_pregnant") === $pregBefore);
$med(['action' => 'save_record', 'resident' => $picker, 'death_Date' => date('Y-m-d'), 'death_Cost' => 'ZZTEST'], 'Records.php?tab=deaths');
check('death record added', count_rows("SELECT COUNT(*) FROM resident_death WHERE death_Cost = 'ZZTEST'") === 1);
$list = http('GET', "$base/Health_and_Sanitation/Records.php?tab=deaths", null, $jar)['body'];
check('deaths tab lists it', strpos($list, 'ZZTEST') !== false);
check('newborns tab loads', http('GET', "$base/Health_and_Sanitation/Records.php?tab=newborns", null, $jar)['code'] === 200);
check('old drug page redirects to Medicines', strpos(http('GET', "$base/Health_and_Sanitation/view.php", null, $jar)['redirect'], 'Medicines.php') !== false);

echo "Households\n";
$hhPage = http('GET', "$base/Resident_Profiling/households.php", null, $jar)['body'];
preg_match('/name="token" value="([0-9a-f]+)"/', $hhPage, $m);
$htok2 = $m[1] ?? '';
preg_match('#<datalist id="freeResidents">(.*?)</datalist>#s', $hhPage, $m);
preg_match_all('#<option value="([^"]+)">#', $m[1] ?? '', $opts);
$free = array_map(function ($v) { return html_entity_decode($v, ENT_QUOTES); }, $opts[1]);
check('households page loads with the residents not yet in a household', $htok2 !== '' && strpos($hhPage, '>Households</a>') !== false);
if (count($free) >= 2) {
	$hh = function ($path, $fields) use ($base, $jar, $htok2) {
		return http('POST', "$base/Resident_Profiling/$path", $fields + ['token' => $htok2], $jar);
	};
	$idOf = function ($label) { return preg_match('/\(#(\d+)\)$/', $label, $m) ? (int) $m[1] : 0; };
	[$a, $b] = [$free[0], $free[1]];
	$hh('households.php', ['action' => 'create', 'head' => $a, 'address' => 'ZZTEST St', 'purok' => '1', 'housing' => 'Nowhere']);
	check('household with an unknown housing value is refused', count_rows("SELECT COUNT(*) FROM household WHERE address = 'ZZTEST St'") === 0);
	$r = $hh('households.php', ['action' => 'create', 'head' => $a, 'address' => 'ZZTEST St', 'purok' => '1', 'housing' => 'Owned']);
	$hid = count_rows("SELECT household_id FROM household WHERE address = 'ZZTEST St'");
	check('household created with its head and a household number', $hid > 0 && strpos($r['redirect'], "households.php?id=$hid") !== false
		&& count_rows("SELECT COUNT(*) FROM household_member WHERE household_id = $hid AND res_ID = " . $idOf($a) . " AND relationship = 'Head'") === 1
		&& count_rows("SELECT COUNT(*) FROM household WHERE household_id = $hid AND household_no LIKE 'HH-____'") === 1);
	$hh("households.php?id=$hid", ['action' => 'add_member', 'member' => $b, 'relationship' => 'Spouse']);
	check('member added with their relationship', count_rows("SELECT COUNT(*) FROM household_member WHERE household_id = $hid AND res_ID = " . $idOf($b) . " AND relationship = 'Spouse'") === 1);
	$hh('households.php', ['action' => 'create', 'head' => $b, 'address' => 'ZZTEST Other', 'purok' => '1', 'housing' => 'Owned']);
	check('a resident cannot be in two households', count_rows("SELECT COUNT(*) FROM household WHERE address = 'ZZTEST Other'") === 0);
	$hh("households.php?id=$hid", ['action' => 'relationship', 'res' => (string) $idOf($b), 'relationship' => 'Son/Daughter']);
	check('relationship can be changed', count_rows("SELECT COUNT(*) FROM household_member WHERE res_ID = " . $idOf($b) . " AND relationship = 'Son/Daughter'") === 1);
	$hh("households.php?id=$hid", ['action' => 'remove', 'res' => (string) $idOf($a)]);
	check('the head cannot be removed while others are in the household', count_rows("SELECT COUNT(*) FROM household_member WHERE household_id = $hid") === 2);
	$hh("households.php?id=$hid", ['action' => 'make_head', 'res' => (string) $idOf($b)]);
	check('another member can be made head (one head only)', count_rows("SELECT COUNT(*) FROM household_member WHERE household_id = $hid AND relationship = 'Head'") === 1
		&& count_rows("SELECT COUNT(*) FROM household_member WHERE res_ID = " . $idOf($b) . " AND relationship = 'Head'") === 1);
	$pdf = http('GET', "$base/Resident_Profiling/household_print.php?id=$hid", null, $jar)['body'];
	check('household record prints as a PDF', strncmp($pdf, '%PDF', 4) === 0);
	$prof = http('GET', "$base/Resident_Profiling/profile-final.php?id=" . $idOf($a), null, $jar)['body'];
	check('resident profile links to their household', strpos($prof, "households.php?id=$hid") !== false);
	$hh("households.php?id=$hid", ['action' => 'delete']);
	check('deleting the household frees its members', count_rows("SELECT COUNT(*) FROM household WHERE household_id = $hid") === 0 && count_rows("SELECT COUNT(*) FROM household_member WHERE household_id = $hid") === 0);
} else {
	echo "  SKIP  household tests: fewer than 2 residents are free of a household\n";
}

echo "Finance transactions
";
$page = http('GET', "$base/Finance/Transactions.php", null, $jar);
preg_match('/name="token" value="([0-9a-f]+)"/', $page['body'], $m);
$ftok = $m[1] ?? '';
check('transactions page loads', $page['code'] === 200 && $ftok !== '', "HTTP {$page['code']}");
$tx = function ($fields) use ($base, $jar, $ftok) {
	return http('POST', "$base/Finance/Transactions.php", $fields + ['token' => $ftok, 'action' => 'save', 'id' => '0'], $jar);
};
$tx(['kind' => 'collection', 'date' => date('Y-m-d'), 'particular' => 'ZZTEST', 'amount' => '1,250.50']);
$colId = count_rows("SELECT collection_id FROM finance_collection WHERE collection_particular = 'ZZTEST' AND collection_amount = 1250.5 AND col = '" . date('Y-m') . "'");
check('collection added with amount and month key', $colId > 0);
$tx(['kind' => 'collection', 'date' => date('Y-m-d'), 'particular' => 'ZZTEST', 'amount' => '5']);
check('same particular twice in a month is refused', count_rows("SELECT COUNT(*) FROM finance_collection WHERE collection_particular = 'ZZTEST'") === 1);
$tx(['kind' => 'disbursement', 'date' => date('Y-m-d'), 'particular' => 'ZZTEST', 'amount' => '0']);
check('zero amount is refused', count_rows("SELECT COUNT(*) FROM finance_disbursement WHERE disbursement_particular = 'ZZTEST'") === 0);
$tx(['kind' => 'disbursement', 'date' => date('Y-m-d'), 'particular' => 'ZZTEST', 'amount' => '300']);
check('disbursement added', count_rows("SELECT COUNT(*) FROM finance_disbursement WHERE disbursement_particular = 'ZZTEST' AND disbursement_amount = 300") === 1);
$lastMonth = date('Y-m-d', strtotime('first day of last month'));
$tx(['kind' => 'collection', 'id' => (string) $colId, 'date' => $lastMonth, 'particular' => 'ZZTEST', 'amount' => '99']);
check('editing a collection also moves its month key', count_rows("SELECT COUNT(*) FROM finance_collection WHERE collection_id = $colId AND collection_amount = 99 AND col = '" . substr($lastMonth, 0, 7) . "'") === 1);
$list = http('GET', "$base/Finance/Transactions.php?y=" . date('Y') . '&m=' . date('n'), null, $jar)['body'];
check('month list shows the disbursement and the totals', strpos($list, 'ZZTEST') !== false && strpos($list, 'id="totalBalance"') !== false && strpos($list, '>Disbursed, ') !== false);
$only = http('GET', "$base/Finance/Transactions.php?y=" . date('Y') . '&m=' . date('n') . '&kind=disbursement', null, $jar)['body'];
check('Disbursements section lists no collections and offers only a disbursement', strpos($only, '>Collection</span>') === false && strpos($only, 'data-kind="collection"') === false && strpos($only, 'data-kind="disbursement"') !== false);
http('POST', "$base/Finance/Transactions.php", ['token' => $ftok, 'action' => 'delete', 'kind' => 'collection', 'id' => (string) $colId], $jar);
check('collection deleted', count_rows("SELECT COUNT(*) FROM finance_collection WHERE collection_id = $colId") === 0);
http('POST', "$base/Finance/Transactions.php", ['token' => 'wrong', 'action' => 'delete', 'kind' => 'disbursement', 'id' => (string) count_rows("SELECT disbursement_id FROM finance_disbursement WHERE disbursement_particular = 'ZZTEST'")], $jar);
check('delete without the page token is refused', count_rows("SELECT COUNT(*) FROM finance_disbursement WHERE disbursement_particular = 'ZZTEST'") === 1);
check('old collection page redirects to Transactions', strpos(http('GET', "$base/Finance/Collection.php", null, $jar)['redirect'], 'Transactions.php') !== false);

echo "Finance budget
";
$next = (int) date('Y') + 1;
$bud = function ($fields, $y = null) use ($base, $jar, $ftok, $next) {
	return http('POST', "$base/Finance/Budget.php?y=" . ($y ?? $next), $fields + ['token' => $ftok], $jar);
};
$r = http('GET', "$base/Finance/Budget.php", null, $jar);
check('budget opens on the summary of its parts', $r['code'] === 200 && strpos($r['body'], 'id="budgetParts"') !== false && strpos($r['body'], 'id="cat-income"') === false);
$r = http('GET', "$base/Finance/Budget.php?cat=mooe", null, $jar)['body'];
check('a budget part shows only its own accounts', strpos($r, 'id="cat-mooe"') !== false && strpos($r, 'id="cat-income"') === false && strpos($r, 'id="budgetParts"') === false);
$bud(['action' => 'save_account', 'cat' => 'mooe', 'account_id' => '0', 'code' => '987654321', 'name' => 'ZZTEST Account']);
$acct = count_rows("SELECT mooe_id FROM finance_fundoperation_mooe WHERE mooe_type = 'ZZTEST Account' AND mooe_code = 987654321");
check('account added', $acct > 0);
$bud(['action' => 'save_account', 'cat' => 'mooe', 'account_id' => '0', 'code' => '987654321', 'name' => 'ZZTEST Other']);
check('duplicate account code refused', count_rows("SELECT COUNT(*) FROM finance_fundoperation_mooe WHERE mooe_code = 987654321") === 1);
$bud(['action' => 'save_amount', 'cat' => 'mooe', 'account_id' => (string) $acct, 'set_id' => '0', 'amount' => '25,000.50']);
$sid = count_rows("SELECT mooe_setid FROM finance_fundoperation_mooeset WHERE mooe_id = $acct AND mooe_year = $next AND mooe_amount = 25000.5");
check("amount set for $next", $sid > 0);
$bud(['action' => 'save_amount', 'cat' => 'mooe', 'account_id' => (string) $acct, 'set_id' => '0', 'amount' => '1']);
check('second amount for the same account and year refused', count_rows("SELECT COUNT(*) FROM finance_fundoperation_mooeset WHERE mooe_id = $acct") === 1);
$bud(['action' => 'save_amount', 'cat' => 'mooe', 'account_id' => (string) $acct, 'set_id' => '0', 'amount' => '5'], $next - 1);
check('earlier years are locked', count_rows("SELECT COUNT(*) FROM finance_fundoperation_mooeset WHERE mooe_id = $acct") === 1);
$bud(['action' => 'save_amount', 'cat' => 'mooe', 'account_id' => (string) $acct, 'set_id' => (string) $sid, 'amount' => '30000']);
check('amount edited', count_rows("SELECT COUNT(*) FROM finance_fundoperation_mooeset WHERE mooe_setid = $sid AND mooe_amount = 30000") === 1);
$bud(['action' => 'delete_account', 'cat' => 'mooe', 'account_id' => (string) $acct]);
check('account with amounts cannot be deleted', count_rows("SELECT COUNT(*) FROM finance_fundoperation_mooe WHERE mooe_id = $acct") === 1);
$bud(['action' => 'delete_amount', 'cat' => 'mooe', 'set_id' => (string) $sid]);
check('amount removed', count_rows("SELECT COUNT(*) FROM finance_fundoperation_mooeset WHERE mooe_setid = $sid") === 0);
$bud(['action' => 'delete_account', 'cat' => 'mooe', 'account_id' => (string) $acct]);
check('unused account deleted', count_rows("SELECT COUNT(*) FROM finance_fundoperation_mooe WHERE mooe_id = $acct") === 0);
$bud(['action' => 'delete_account', 'cat' => 'noe', 'account_id' => '7']);
check('NOE account used by Special Projects cannot be deleted', count_rows("SELECT COUNT(*) FROM finance_fundoperation_noe WHERE noe_id = 7") === 1);
$psAcct = count_rows("SELECT service_id FROM finance_fundoperation_ps ORDER BY service_id LIMIT 1");
if ($psAcct > 0) {
	$bud(['action' => 'save_amount', 'cat' => 'ps', 'account_id' => (string) $psAcct, 'set_id' => '0', 'position' => 'ZZTEST Position', 'amount' => '1200']);
	check('personal services amount saved per position', count_rows("SELECT COUNT(*) FROM finance_fundoperation_psset WHERE service_position = 'ZZTEST Position' AND service_year = $next") === 1);
	mysqli_query($db, "DELETE FROM finance_fundoperation_psset WHERE service_position = 'ZZTEST Position'");
}
$nextRows = function () use ($next) {
	return count_rows("SELECT (SELECT COUNT(*) FROM finance_fundoperation_incomeset WHERE income_year = $next) + (SELECT COUNT(*) FROM finance_fundoperation_psset WHERE service_year = $next)
		+ (SELECT COUNT(*) FROM finance_fundoperation_mooeset WHERE mooe_year = $next) + (SELECT COUNT(*) FROM finance_fundoperation_noeset WHERE noe_year = $next)");
};
if ($nextRows() === 0) {
	$src = count_rows("SELECT MAX(y) FROM (SELECT MAX(income_year) y FROM finance_fundoperation_incomeset WHERE income_year < $next UNION ALL SELECT MAX(service_year) FROM finance_fundoperation_psset WHERE service_year < $next
		UNION ALL SELECT MAX(mooe_year) FROM finance_fundoperation_mooeset WHERE mooe_year < $next UNION ALL SELECT MAX(noe_year) FROM finance_fundoperation_noeset WHERE noe_year < $next) t");
	$srcRows = count_rows("SELECT (SELECT COUNT(*) FROM finance_fundoperation_incomeset WHERE income_year = $src) + (SELECT COUNT(*) FROM finance_fundoperation_psset WHERE service_year = $src)
		+ (SELECT COUNT(*) FROM finance_fundoperation_mooeset WHERE mooe_year = $src) + (SELECT COUNT(*) FROM finance_fundoperation_noeset WHERE noe_year = $src)");
	$bud(['action' => 'copy_year']);
	$bud(['action' => 'copy_year']);
	check("copy fills $next from $src once, without duplicates", $nextRows() === $srcRows, "copied " . $nextRows() . " of $srcRows");
	foreach (['income' => 'incomeset', 'service' => 'psset', 'mooe' => 'mooeset', 'noe' => 'noeset'] as $col => $t) {
		mysqli_query($db, "DELETE FROM finance_fundoperation_$t WHERE {$col}_year = $next");
	}
} else {
	echo "  SKIP  copy test: $next already has budget amounts
";
}
check('old budget page redirects to Budget', strpos(http('GET', "$base/Finance/MOOEFundOperationSet.php", null, $jar)['redirect'], 'Budget.php') !== false);

echo "Finance reports
";
$rep = http('GET', "$base/Finance/Reports.php", null, $jar)['body'];
check('reports page offers both printouts with a two-digit month', strpos($rep, 'action="printCollectionDisbursement.php"') !== false && strpos($rep, 'action="printFundOperation.php"') !== false && strpos($rep, '<option value="03"') !== false);
$pdf = http('GET', "$base/Finance/printCollectionDisbursement.php?year=2018&month=3", null, $jar)['body'];
check('month without a leading zero still finds its entries', strncmp($pdf, '%PDF', 4) === 0 && strpos(gzuncompress_pdf_text($pdf), 'Meralco') !== false);
check('old print page redirects to Reports', strpos(http('GET', "$base/Finance/printButton.php", null, $jar)['redirect'], 'Reports.php') !== false);

echo "Sectors (solo parent, PWD)\n";
form_case('Resident Profiling: add resident who is a solo parent and PWD', 'Resident_Profiling/resident.php', [
	'res_fname' => 'ZZTEST', 'res_mname' => 'Sector', 'res_lname' => 'Test', 'res_bdate' => '1985-05-05',
	'res_contactnum' => '09171234567', 'res_height' => '160', 'res_weight' => '60', 'res_trabaho' => '',
	'res_unit' => '', 'res_building' => '', 'res_lot' => '', 'res_block' => '', 'res_phase' => '',
	'res_houseno' => '2', 'res_street' => 'Test St', 'res_subd' => '', 'insert' => 'Insert',
	'res_suffix' => 'N/A', 'res_gender' => 'Female', 'res_civilstatus' => 'Single', 'res_contacttype' => 'Home',
	'res_citizenship' => 'Filipino', 'res_religion' => 'Ang Dating Daan', 'res_occupationstatus' => 'Employed',
	'res_occupation' => 'Barangay Official', 'res_purokno' => 'Purok 1', 'res_address' => 'Permanent',
	'sector_solo' => '1', 'solo_id' => 'SP-ZZ-001', 'sector_pwd' => '1', 'pwd_id' => 'PWD-ZZ-002', 'pwd_disability' => 'Hearing',
], "SELECT COUNT(*) FROM resident_detail WHERE res_fName = 'ZZTEST' AND res_mName = 'Sector'");
$secRes = count_rows("SELECT res_ID FROM resident_detail WHERE res_fName = 'ZZTEST' AND res_mName = 'Sector' LIMIT 1");
check('sectors saved with ID numbers and disability type', count_rows("SELECT COUNT(*) FROM resident_sector WHERE res_ID = $secRes AND sector = 'Solo parent' AND id_no = 'SP-ZZ-001'") === 1
	&& count_rows("SELECT COUNT(*) FROM resident_sector WHERE res_ID = $secRes AND sector = 'PWD' AND id_no = 'PWD-ZZ-002' AND disability = 'Hearing'") === 1);
$list = http('GET', "$base/Resident_Profiling/resident.php", null, $jar)['body'];
check('residents list has Solo parent and PWD filters and marks the resident', strpos($list, 'id="filter-solo"') !== false && strpos($list, 'id="filter-pwd"') !== false
	&& (bool) preg_match('#data-sectors="pwd solo-parent"#', $list));
$prof = http('GET', "$base/Resident_Profiling/profile-final.php?id=$secRes", null, $jar)['body'];
check('profile shows the sectors', strpos($prof, 'PWD (Hearing) · ID PWD-ZZ-002') !== false && strpos($prof, 'Solo parent · ID SP-ZZ-001') !== false);
$dash = http('GET', "$base/Resident_Profiling/Dash/pages/index.php", null, $jar)['body'];
$soloN = count_rows("SELECT COUNT(*) FROM resident_sector s JOIN resident_detail rd ON rd.res_ID = s.res_ID WHERE s.sector = 'Solo parent' AND rd.Status = 'Active' AND rd.res_ID NOT IN (SELECT res_ID FROM resident_death)");
check('dashboard counts solo parents and PWD and charts the sectors', strpos($dash, 'id="soloParents">' . $soloN . '<') !== false && strpos($dash, 'id="pwds">') !== false && strpos($dash, 'id="sectorchart"') !== false);
$xls = http('POST', "$base/Resident_Profiling/sector-export.php", ['sector' => 'PWD'], $jar);
check('PWD list exports to Excel with the disability and ID', strpos($xls['body'], 'LIST OF PERSONS WITH DISABILITY') !== false && strpos($xls['body'], 'PWD-ZZ-002') !== false && strpos($xls['body'], 'Hearing') !== false);
$_POST = ['sector_solo' => '1', 'solo_id' => 'SP-ZZ-003'];
require_once __DIR__ . '/../Resident_Profiling/sectors.php';
sectors_save($db, $secRes);
$_POST = [];
check('unticking a sector removes it (PWD dropped, solo parent kept)', count_rows("SELECT COUNT(*) FROM resident_sector WHERE res_ID = $secRes AND sector = 'PWD'") === 0
	&& count_rows("SELECT COUNT(*) FROM resident_sector WHERE res_ID = $secRes AND sector = 'Solo parent' AND id_no = 'SP-ZZ-003'") === 1);

echo "Removing residents\n";
$smokeRes = count_rows("SELECT res_ID FROM resident_detail WHERE res_fName = 'ZZTEST' AND res_mName = 'Smoke' LIMIT 1");
preg_match('#name="token" value="([0-9a-f]+)"#', $list, $m);
$rmToken = $m[1] ?? '';
check('residents list offers remove and delete to the Secretary', $rmToken !== '' && strpos($list, 'data-action="archive"') !== false && strpos($list, 'id="removeModal"') !== false);
$rm = function ($action, $id) use ($base, $jar, $rmToken) {
	return http('POST', "$base/Resident_Profiling/remove.php", ['token' => $rmToken, 'id' => $id, 'action' => $action], $jar);
};
$rm('archive', $smokeRes);
check('remove from the list sets Not Active', count_rows("SELECT COUNT(*) FROM resident_detail WHERE res_ID = $smokeRes AND Status = 'Not Active'") === 1);
$list = http('GET', "$base/Resident_Profiling/resident.php", null, $jar)['body'];
check('removed resident leaves the list and the flash says so', strpos($list, "data-id=\"$smokeRes\"") === false && strpos($list, 'was removed from the list') !== false);
$removed = http('GET', "$base/Resident_Profiling/resident.php?show=removed", null, $jar)['body'];
check('Removed residents view lists them with Restore', strpos($removed, 'data-action="restore" data-id="' . $smokeRes . '"') !== false);
$rm('restore', $smokeRes);
check('restore sets Active again', count_rows("SELECT COUNT(*) FROM resident_detail WHERE res_ID = $smokeRes AND Status = 'Active'") === 1);
mysqli_query($db, "INSERT INTO resident_vaccinated (res_ID, vac_Date, vac_Name) VALUES ($smokeRes, CURDATE(), 'ZZTEST link')");
$rm('delete', $smokeRes);
check('resident with records cannot be deleted', count_rows("SELECT COUNT(*) FROM resident_detail WHERE res_ID = $smokeRes") === 1);
$list = http('GET', "$base/Resident_Profiling/resident.php", null, $jar)['body'];
check('the refusal names the records', (bool) preg_match('#cannot be deleted: [^<]*\d+ vaccination#', $list));
form_case('Resident Profiling: add resident entered by mistake', 'Resident_Profiling/resident.php', [
	'res_fname' => 'ZZTEST', 'res_mname' => 'Mistake', 'res_lname' => 'Test', 'res_bdate' => '1995-05-05',
	'res_contactnum' => '09171234567', 'res_height' => '160', 'res_weight' => '60', 'res_trabaho' => '',
	'res_unit' => '', 'res_building' => '', 'res_lot' => '', 'res_block' => '', 'res_phase' => '',
	'res_houseno' => '3', 'res_street' => 'Test St', 'res_subd' => '', 'insert' => 'Insert',
	'res_suffix' => 'N/A', 'res_gender' => 'Female', 'res_civilstatus' => 'Single', 'res_contacttype' => 'Home',
	'res_citizenship' => 'Filipino', 'res_religion' => 'Ang Dating Daan', 'res_occupationstatus' => 'Employed',
	'res_occupation' => 'Barangay Official', 'res_purokno' => 'Purok 1', 'res_address' => 'Permanent',
	'sector_pwd' => '1', 'pwd_id' => 'PWD-ZZ-009', 'pwd_disability' => 'Hearing',
], "SELECT COUNT(*) FROM resident_detail WHERE res_fName = 'ZZTEST' AND res_mName = 'Mistake'");
$mistake = count_rows("SELECT res_ID FROM resident_detail WHERE res_fName = 'ZZTEST' AND res_mName = 'Mistake' LIMIT 1");
check('the new resident has an address and a sector to delete with them', count_rows("SELECT COUNT(*) FROM resident_address WHERE res_ID = $mistake") > 0 && count_rows("SELECT COUNT(*) FROM resident_sector WHERE res_ID = $mistake") === 1);
$rm('delete', $mistake);
$after = http('GET', "$base/Resident_Profiling/resident.php", null, $jar)['body'];
preg_match('#<div class="alert[^>]*>(.*?)</div>#s', $after, $fm);
check('resident without records is deleted with their details', count_rows("SELECT COUNT(*) FROM resident_detail WHERE res_ID = $mistake") === 0
	&& count_rows("SELECT COUNT(*) FROM resident_sector WHERE res_ID = $mistake") === 0 && count_rows("SELECT COUNT(*) FROM resident_address WHERE res_ID = $mistake") === 0, strip_tags($fm[1] ?? ''));
$r = http('POST', "$base/Resident_Profiling/remove.php", ['token' => 'bad', 'id' => $smokeRes, 'action' => 'archive'], $jar);
check('remove without a valid token is refused', count_rows("SELECT COUNT(*) FROM resident_detail WHERE res_ID = $smokeRes AND Status = 'Active'") === 1);
http('GET', "$base/Resident_Profiling/resident.php", null, $jar);

$anyResident = count_rows("SELECT res_ID FROM resident_detail WHERE Status = 'Active' AND res_ID NOT IN (SELECT res_ID FROM resident_death) AND res_ID NOT IN (SELECT res_ID FROM brgy_official_detail WHERE res_ID IS NOT NULL) ORDER BY res_ID LIMIT 1");
$offPage = http('GET', "$base/Barangay_Officials/index.php", null, $jar);
check('officials page loads with Add official for the Secretary', $offPage['code'] === 200 && strpos($offPage['body'], 'js-add') !== false && strpos($offPage['body'], 'bootstrap-theme.min.css') === false);
preg_match('/name="token" value="([^"]+)"/', $offPage['body'], $om);
$offTok = $om[1] ?? '';
$anyRow = mysqli_fetch_row(mysqli_query($db, "SELECT CONCAT_WS(' ', res_fName, res_mName, res_lName) FROM resident_detail WHERE res_ID = " . (int) $anyResident));
$anyName = trim(preg_replace('/\s+/', ' ', (string) ($anyRow[0] ?? '')));
form_case('Barangay Officials: add official', 'Barangay_Officials/index.php', [
	'token' => $offTok, 'action' => 'add', 'resident' => "$anyName (#$anyResident)", 'position' => 10, 'start' => '1901-01-01', 'end' => '1901-12-31',
], "SELECT COUNT(*) FROM brgy_official_detail WHERE official_Start = '1901-01-01'");
$offId = count_rows("SELECT official_ID FROM brgy_official_detail WHERE official_Start = '1901-01-01' LIMIT 1");
http('POST', "$base/Barangay_Officials/index.php", ['token' => $offTok, 'action' => 'edit', 'id' => $offId, 'position' => 15, 'start' => '1901-01-01', 'end' => '1900-01-01'], $jar);
check('a term ending before it starts is refused', count_rows("SELECT commitee_assignID FROM brgy_official_detail WHERE official_ID = $offId") === 10);
http('POST', "$base/Barangay_Officials/index.php", ['token' => $offTok, 'action' => 'edit', 'id' => $offId, 'position' => 15, 'start' => '1901-01-01', 'end' => '1901-06-30'], $jar);
check('a term is edited', count_rows("SELECT commitee_assignID FROM brgy_official_detail WHERE official_ID = $offId AND official_End = '1901-06-30'") === 15);
http('POST', "$base/Barangay_Officials/index.php", ['token' => 'wrong', 'action' => 'remove', 'id' => $offId], $jar);
check('removing without the page token is refused', count_rows("SELECT COUNT(*) FROM brgy_official_detail WHERE official_ID = $offId") === 1);
check('the old pages lead to the officials list', http('GET', "$base/Barangay_Officials/chart.php", null, $jar)['redirect'] !== '' && http('GET', "$base/Barangay_Officials/delete.php?id=$anyResident", null, $jar)['code'] === 302
	&& count_rows("SELECT COUNT(*) FROM brgy_official_detail WHERE official_ID = $offId") === 1);
http('POST', "$base/Barangay_Officials/index.php", ['token' => $offTok, 'action' => 'remove', 'id' => $offId], $jar);
check('a term is removed', count_rows("SELECT COUNT(*) FROM brgy_official_detail WHERE official_ID = $offId") === 0);

$before = count_rows("SELECT COUNT(*) FROM ms_incident WHERE incident_title = 'ZZTEST'");
$r = http('POST', "$base/Peace_and_Order/lib/class.controller.php", [
	'function' => 'insertIncident', 'blotter_type' => 1, 'resident_id' => '', 'resident_idOffender' => '',
	'complianantType' => 2, 'complianantOffender' => 2, 'name' => "Juan \"JD\" Dela Cruz", 'contact_number' => '09170000000',
	'gender' => 'male', 'birthday' => '1990-05-01', 'address' => "Purok 1", 'offender_name' => "Pedro O'Neil",
	'offender_gender' => 'male', 'offender_address' => 'Purok 2', 'offender_description' => 'Tall',
	'incident_title' => 'ZZTEST', 'incident_type' => 'Test', 'date' => date('d/m/Y'), 'time' => '14:30',
	'incident_location' => 'Plaza', 'narrative' => 'He said "stop" and left.',
], $jar);
$after = count_rows("SELECT COUNT(*) FROM ms_incident WHERE incident_title = 'ZZTEST'");
check('Peace and Order: file blotter with quotes in text', $after === $before + 1 && trim($r['body']) === '"success"', "rows $before->$after, response {$r['body']}");
$incidentId = count_rows("SELECT MAX(incident_id) FROM ms_incident WHERE incident_title = 'ZZTEST'");
check('the date picker DD/MM/YYYY is stored as the right date (was 0000-00-00)', count_rows("SELECT COUNT(*) FROM ms_incident WHERE incident_id = $incidentId AND date_incident = CURDATE()") === 1);

$incidentPost = [
	'blotter_type' => 1, 'resident_id' => '', 'resident_idOffender' => '', 'complianantType' => 2, 'complianantOffender' => 2,
	'name' => "Juan \"JD\" Dela Cruz", 'contact_number' => '09170000000', 'gender' => 'male', 'birthday' => '1990-05-01', 'address' => 'Purok 1',
	'offender_name' => "Pedro O'Neil", 'offender_gender' => 'male', 'offender_address' => 'Purok 2', 'offender_description' => 'Tall',
	'incident_title' => 'ZZTEST', 'incident_type' => 'Test', 'time' => '14:30', 'incident_location' => 'Plaza', 'narrative' => 'Test',
];
$r = http('POST', "$base/Peace_and_Order/lib/class.controller.php", ['function' => 'insertIncident', 'date' => date('d/m/Y', strtotime('+2 days'))] + $incidentPost, $jar);
check('an incident dated after today is refused', trim($r['body']) === '"future_date"' && count_rows("SELECT COUNT(*) FROM ms_incident WHERE incident_title = 'ZZTEST'") === $after, $r['body']);
// A second offender on the same case must survive an edit of the case (the form shows the first one only).
mysqli_query($db, "INSERT INTO ms_incident_offender (incident_id, offender_name, offender_gender, offender_address, description, complainantType_ID) VALUES ($incidentId, 'ZZTEST Second offender', 'female', 'Purok 3', 'Short', 2)");
$r = http('POST', "$base/Peace_and_Order/lib/class.controller.php", ['function' => 'updateIncident', 'data_id' => $incidentId, 'status' => 0, 'date' => date('d/m/Y')] + $incidentPost, $jar);
check('editing a case updates only the offender shown on the form', trim($r['body']) === '"success"'
	&& count_rows("SELECT COUNT(*) FROM ms_incident_offender WHERE incident_id = $incidentId AND offender_name = 'ZZTEST Second offender'") === 1
	&& count_rows("SELECT COUNT(*) FROM ms_incident_offender WHERE incident_id = $incidentId AND offender_name = 'Pedro O\'Neil'") === 1, $r['body']);
mysqli_query($db, "DELETE FROM ms_incident_offender WHERE incident_id = $incidentId AND offender_name = 'ZZTEST Second offender'");
$r = http('POST', "$base/Peace_and_Order/lib/class.controller.php", ['function' => 'updateIncident', 'data_id' => $incidentId, 'status' => 0, 'date' => date('d/m/Y', strtotime('+2 days'))] + $incidentPost, $jar);
check('an edit cannot move the incident date after today', trim($r['body']) === '"future_date"' && count_rows("SELECT COUNT(*) FROM ms_incident WHERE incident_id = $incidentId AND date_incident = CURDATE()") === 1);
$offset = log_size();
$r = http('GET', "$base/Peace_and_Order/print_incident.php?print=$incidentId", null, $jar);
check('Peace and Order: incident prints as a PDF', strncmp($r['body'], '%PDF', 4) === 0 && fatal_logged_since($offset) === '', fatal_logged_since($offset) ?: substr(strip_tags($r['body']), 0, 120));

echo "Settling blotter cases\n";
check('a new case starts Open', count_rows("SELECT COUNT(*) FROM ms_incident WHERE incident_id = $incidentId AND status = 0 AND settled_on IS NULL") === 1);
// A resident with no blocking case becomes this case's offender.
$offRes = count_rows("SELECT res_ID FROM resident_detail WHERE res_ID NOT IN (SELECT mso.res_ID FROM ms_incident_offender mso JOIN ms_incident msi ON msi.incident_id = mso.incident_id WHERE (msi.status IS NULL OR msi.status IN (0, 6)) AND mso.res_ID IS NOT NULL) LIMIT 1");
mysqli_query($db, "INSERT INTO ms_incident_offender (incident_id, res_ID, description, complainantType_ID) VALUES ($incidentId, $offRes, 'ZZTEST', 1)");
$blocked = function () use ($base, $jar, $offRes) {
	return strpos(http('POST', "$base/Clearance_and_Forms/index.php", ['verify_Res' => 1, 'a1' => $offRes], $jar)['body'], 'data-clear="0"') !== false;
};
check('the offender of an open case is blocked from clearances', $blocked());
$list = http('GET', "$base/Peace_and_Order/incident.php?show=open", null, $jar)['body'];
preg_match('/name="token" value="([0-9a-f]+)"/', $list, $m);
$ptok = $m[1] ?? '';
check('Open filter lists the case with a Mark settled button', strpos($list, ">#$incidentId ") !== false && strpos($list, 'Mark settled') !== false && $ptok !== '');
$settle = function ($fields) use ($base, $jar, $ptok, $incidentId) {
	return http('POST', "$base/Peace_and_Order/settle.php", $fields + ['token' => $ptok, 'id' => (string) $incidentId], $jar);
};
$settle(['action' => 'settle', 'outcome' => '1', 'settled_on' => date('Y-m-d', strtotime('+1 day')), 'remarks' => '']);
check('a settlement date in the future is refused', count_rows("SELECT status FROM ms_incident WHERE incident_id = $incidentId") === 0);
$settle(['action' => 'settle', 'outcome' => '9', 'settled_on' => date('Y-m-d'), 'remarks' => '']);
check('an unknown outcome is refused', count_rows("SELECT status FROM ms_incident WHERE incident_id = $incidentId") === 0);
$settle(['action' => 'settle', 'outcome' => '6', 'settled_on' => date('Y-m-d'), 'remarks' => 'ZZTEST to court']);
check('certified to file action: recorded, offender still blocked', count_rows("SELECT status FROM ms_incident WHERE incident_id = $incidentId") === 6 && $blocked());
$settle(['action' => 'settle', 'outcome' => '1', 'settled_on' => date('Y-m-d'), 'remarks' => 'ZZTEST both parties agreed']);
check('marked settled (mediated) with date and remarks', count_rows("SELECT COUNT(*) FROM ms_incident WHERE incident_id = $incidentId AND status = 1 AND settled_on = CURDATE() AND settlement_remarks = 'ZZTEST both parties agreed'") === 1);
check('the offender of a settled case can get a clearance', !$blocked());
$list = http('GET', "$base/Peace_and_Order/incident.php?show=settled", null, $jar)['body'];
check('Settled filter lists it with the outcome and a Reopen button', strpos($list, ">#$incidentId ") !== false && strpos($list, 'Mediated (4a)') !== false && strpos($list, 'js-reopen') !== false);
$settle(['action' => 'reopen']);
check('reopen clears the settlement and blocks the offender again', count_rows("SELECT COUNT(*) FROM ms_incident WHERE incident_id = $incidentId AND status = 0 AND settled_on IS NULL AND settlement_remarks IS NULL") === 1 && $blocked());

echo "Lupon hearings (Katarungang Pambarangay)\n";
// Date the test incident 40 days back so past hearings are allowed.
mysqli_query($db, "UPDATE ms_incident SET date_incident = CURDATE() - INTERVAL 40 DAY WHERE incident_id = $incidentId");
$casePage = http('GET', "$base/Peace_and_Order/case.php?id=$incidentId", null, $jar)['body'];
preg_match('/name="token" value="([0-9a-f]+)"/', $casePage, $m);
$ktok = $m[1] ?? '';
check('case page shows the parties and that no hearing is set yet', strpos($casePage, 'No hearing yet') !== false && strpos($casePage, 'Pedro O&#039;Neil') !== false && $ktok !== '');
$kp = function ($fields) use ($base, $jar, &$ktok, $incidentId) {
	return http('POST', "$base/Peace_and_Order/case.php?id=$incidentId", $fields + ['token' => $ktok, 'hearing_id' => '0'], $jar);
};
$day = function ($n) { return date('Y-m-d', strtotime("$n days")); };
$kp(['action' => 'save', 'stage' => 'Mediation', 'date' => $day(-50), 'time' => '09:00', 'venue' => 'ZZTEST Hall', 'presiding' => 'ZZTEST Captain', 'summons_served_on' => '']);
check('a hearing before the incident is refused', count_rows("SELECT COUNT(*) FROM kp_hearing WHERE incident_id = $incidentId") === 0);
$kp(['action' => 'save', 'stage' => 'Mediation', 'date' => $day(-20), 'time' => '09:00', 'venue' => 'ZZTEST Hall', 'presiding' => 'ZZTEST Captain', 'summons_served_on' => $day(-22)]);
$med = count_rows("SELECT hearing_id FROM kp_hearing WHERE incident_id = $incidentId AND stage = 'Mediation' AND outcome = 'Scheduled'");
check('mediation hearing scheduled with its summons date', $med > 0 && count_rows("SELECT COUNT(*) FROM kp_hearing WHERE hearing_id = $med AND summons_served_on = '" . $day(-22) . "'") === 1);
$casePage = http('GET', "$base/Peace_and_Order/case.php?id=$incidentId", null, $jar)['body'];
check('a mediation past its 15 days is flagged', strpos($casePage, 'Mediation: day 21 of 15') !== false && strpos($casePage, 'refer the case to the Pangkat') !== false);
$act = http('GET', "$base/Peace_and_Order/hearings.php?show=action", null, $jar)['body'];
check('Cases needing action lists it', strpos($act, "Case No. $incidentId:") !== false);
$kp(['action' => 'save', 'stage' => 'Mediation', 'date' => $day(1), 'time' => '10:00', 'venue' => '', 'presiding' => '', 'summons_served_on' => '']);
$next = count_rows("SELECT hearing_id FROM kp_hearing WHERE incident_id = $incidentId AND DATE(hearing_at) = '" . $day(1) . "'");
$kp(['action' => 'outcome', 'hearing_id' => (string) $next, 'outcome' => 'Settled', 'notes' => '']);
check('an outcome cannot be recorded before the hearing is held', count_rows("SELECT COUNT(*) FROM kp_hearing WHERE hearing_id = $next AND outcome = 'Scheduled'") === 1
	&& count_rows("SELECT status FROM ms_incident WHERE incident_id = $incidentId") === 0);
$up = http('GET', "$base/Peace_and_Order/hearings.php", null, $jar)['body'];
check('Upcoming lists tomorrow\'s hearing and flags the unserved summons', strpos($up, "Case No. $incidentId</a>") !== false && strpos($up, 'not yet served') !== false);
$kp(['action' => 'delete', 'hearing_id' => (string) $next]);
$kp(['action' => 'outcome', 'hearing_id' => (string) $med, 'outcome' => 'Failed', 'notes' => 'ZZTEST no agreement']);
$casePage = http('GET', "$base/Peace_and_Order/case.php?id=$incidentId", null, $jar)['body'];
check('a failed mediation leaves the case open and points to the Pangkat', count_rows("SELECT status FROM ms_incident WHERE incident_id = $incidentId") === 0 && strpos($casePage, 'Constitute the Pangkat') !== false);
$kp(['action' => 'save', 'stage' => 'Conciliation', 'date' => $day(-5), 'time' => '14:00', 'venue' => 'ZZTEST Hall', 'presiding' => 'ZZTEST Pangkat Chair', 'summons_served_on' => '']);
$con = count_rows("SELECT hearing_id FROM kp_hearing WHERE incident_id = $incidentId AND stage = 'Conciliation'");
$pdf = http('GET', "$base/Peace_and_Order/summons.php?hearing=$con", null, $jar);
check('summons (KP Form 9) prints as a PDF', strncmp($pdf['body'], '%PDF', 4) === 0, substr(strip_tags($pdf['body']), 0, 120));
$kp(['action' => 'outcome', 'hearing_id' => (string) $con, 'outcome' => 'Settled', 'notes' => 'ZZTEST both parties signed']);
check('settling at conciliation settles the case as Conciliated (4b) on the hearing date', count_rows("SELECT COUNT(*) FROM ms_incident WHERE incident_id = $incidentId AND status = 2 AND settled_on = '" . $day(-5) . "' AND settlement_remarks = 'ZZTEST both parties signed'") === 1);
check('the respondent can get a clearance again', !$blocked());
$kp(['action' => 'save', 'stage' => 'Conciliation', 'date' => $day(-1), 'time' => '09:00', 'venue' => '', 'presiding' => '', 'summons_served_on' => '']);
check('no new hearing on a closed case', count_rows("SELECT COUNT(*) FROM kp_hearing WHERE incident_id = $incidentId") === 2);

echo "Clearances\n";
$rid = count_rows("SELECT res_ID FROM resident_detail WHERE res_ID NOT IN (SELECT mso.res_ID FROM ms_incident_offender mso JOIN ms_incident msi ON msi.incident_id = mso.incident_id WHERE (msi.status IS NULL OR msi.status IN (0, 6)) AND mso.res_ID IS NOT NULL) LIMIT 1");
if (count_rows("SELECT COUNT(*) FROM or_booklet") === 0) {
	$r = http('POST', "$base/Clearance_and_Forms/index.php", ['forms' => 'Barangay Clearance', 'a1' => $rid, 'or' => 'OR1', 'crc' => 'CTC1', 'labuleh' => 1], $jar);
	check('clearance request redirects to the form', strpos((string) $r['redirect'], 'Clearances/BarangayClearance.php') !== false, "redirect: {$r['redirect']}");
} else {
	echo "  SKIP  clearance request: an OR booklet is in use, and issuing would use up a real OR number\n";
}
$offset = log_size();
$lastRelease = count_rows("SELECT COALESCE(MAX(release_ID), 0) FROM form_release");
$r = http('GET', "$base/Clearance_and_Forms/Clearances/BarangayClearance.php?res_ID=$rid&or=OR1&crc=CTC1", null, $jar);
check('Barangay Clearance renders', $r['code'] === 200 && fatal_logged_since($offset) === '');
clearstatcache();
$newLog = is_file($logFile) && filesize($logFile) > $offset ? file_get_contents($logFile, false, null, $offset) : '';
check('Barangay Clearance logs no warnings (officials and OR/CTC always set)', !preg_match('#PHP Warning:[^\n]*BarangayClearance#', $newLog), preg_match('#PHP Warning:[^\n]*#', $newLog, $wm) ? $wm[0] : '');
$captain = mysqli_fetch_row(mysqli_query($db, "SELECT Fullname FROM accounts WHERE Position = 'Barangay Captain' ORDER BY ID LIMIT 1"));
$councilor = mysqli_fetch_row(mysqli_query($db, "SELECT Fullname FROM accounts WHERE Position = 'Barangay Councilor' ORDER BY ID LIMIT 1"));
check('the clearance lists the officials from Accounts', (!$captain || strpos($r['body'], htmlspecialchars($captain[0])) !== false)
	&& (!$councilor || strpos($r['body'], htmlspecialchars($councilor[0])) !== false));
$logged = count_rows("SELECT COUNT(*) FROM form_release fr JOIN finance_clearance_list fcl ON fcl.clearance_id = fr.form_ID WHERE fr.release_ID > $lastRelease AND fr.res_ID = $rid AND fcl.clearance_form = 'Barangay Clearance'");
check('release is logged with the issued form', $logged === 1, "matching rows: $logged");
$r = http('POST', "$base/Clearance_and_Forms/filter.php", ['from' => date('Y-m-d'), 'to' => date('Y-m-d'), 'search' => 'SEARCH'], $jar);
check("today's release appears in Logs", strpos($r['body'], 'Barangay Clearance') !== false);
mysqli_query($db, "DELETE FROM form_release WHERE release_ID > $lastRelease AND res_ID = $rid");

echo "Accounts\n";
$page = http('GET', "$base/account.php", null, $jar);
preg_match('/name="token" value="([0-9a-f]+)"/', $page['body'], $m);
$atok = $m[1] ?? '';
check('Secretary sees My account and the accounts table', $page['code'] === 200 && strpos($page['body'], 'My account') !== false && strpos($page['body'], 'id="accounts"') !== false && strpos($page['body'], '$2y$') === false);
$acct = function ($fields, $cookies = null, $token = null) use ($base, $jar, &$atok) {
	return http('POST', "$base/account.php", $fields + ['token' => $token ?? $atok, 'id' => '0'], $cookies ?? $jar);
};
$zz = ['action' => 'save', 'fullname' => 'ZZTEST Account', 'username' => 'ZZTEST', 'email' => '', 'device' => '', 'position' => 'Barangay Councilor', 'committee' => 'Agriculture', 'password' => 'zztest-pass-1'];
$acct($zz);
$zid = count_rows("SELECT ID FROM accounts WHERE Username = 'ZZTEST' AND Position = 'Barangay Councilor' AND Committee = 'Agriculture'");
check('account added with position and committee', $zid > 0);
$acct(['fullname' => 'ZZTEST Dup'] + $zz);
check('duplicate username is refused', count_rows("SELECT COUNT(*) FROM accounts WHERE Username = 'ZZTEST'") === 1);
$acct(['username' => 'ZZTEST2', 'position' => 'Barangay Captain'] + $zz);
check('a second Barangay Captain is refused', count_rows("SELECT COUNT(*) FROM accounts WHERE Username = 'ZZTEST2'") === 0);
$taken = count_rows("SELECT Committee FROM accounts WHERE Position = 'Barangay Councilor' AND Committee = 'Infrastructure' LIMIT 1") ? 'Infrastructure' : 'Peace and Order';
$acct(['username' => 'ZZTEST3', 'committee' => $taken] + $zz);
check('a committee already held by another councilor is refused', count_rows("SELECT COUNT(*) FROM accounts WHERE Username = 'ZZTEST3'") === 0);
if (count_rows("SELECT COUNT(*) FROM accounts WHERE Position = 'Barangay Councilor' AND Committee = 'Sports'") > 0) {
	$acct(['username' => 'ZZTEST5', 'committee' => 'Sports and Youth'] + $zz);
	check('an old name counts as its committee (Sports held, so Sports and Youth is refused)', count_rows("SELECT COUNT(*) FROM accounts WHERE Username = 'ZZTEST5'") === 0);
}
$acct(['username' => 'ZZTEST4', 'password' => 'short'] + $zz);
check('a first password under 8 characters is refused', count_rows("SELECT COUNT(*) FROM accounts WHERE Username = 'ZZTEST4'") === 0);
$acct(['id' => (string) $zid, 'committee' => 'Clean and Green', 'password' => 'zztest-reset-2'] + $zz);
check('edit changes the committee', count_rows("SELECT COUNT(*) FROM accounts WHERE ID = $zid AND Committee = 'Clean and Green'") === 1);
$acct(['id' => (string) $zid, 'position' => 'Barangay Health Worker', 'committee' => 'Agriculture', 'password' => ''] + $zz);
check('non-councilors get committee None; empty password keeps the old one', count_rows("SELECT COUNT(*) FROM accounts WHERE ID = $zid AND Position = 'Barangay Health Worker' AND Committee = 'None'") === 1);
$zj = login('ZZTEST', 'zztest-reset-2');
$zpage = http('GET', "$base/account.php", null, $zj)['body'];
check('the reset password signs in; others see only My account', strpos($zpage, 'ZZTEST Account') !== false && strpos($zpage, 'id="accounts"') === false && strpos($zpage, 'Princess') === false);
preg_match('/name="token" value="([0-9a-f]+)"/', $zpage, $m);
$ztok = $m[1] ?? '';
$acct(['action' => 'my_details', 'fullname' => 'ZZTEST Renamed', 'email' => 'zz@example.com', 'device' => '', 'position' => 'Barangay Captain', 'committee' => 'Agriculture'], $zj, $ztok);
check('My details saves the name but never the position', count_rows("SELECT COUNT(*) FROM accounts WHERE ID = $zid AND Fullname = 'ZZTEST Renamed' AND Position = 'Barangay Health Worker'") === 1);
$acct(['action' => 'save', 'id' => (string) $zid, 'position' => 'Barangay Captain'] + $zz, $zj, $ztok);
$acct(['action' => 'delete', 'id' => '66'], $zj, $ztok);
check('a non-Secretary cannot edit or delete accounts', count_rows("SELECT COUNT(*) FROM accounts WHERE ID = $zid AND Position = 'Barangay Health Worker'") === 1 && count_rows("SELECT COUNT(*) FROM accounts WHERE ID = 66") === 1);
$acct(['action' => 'my_password', 'current' => 'wrong-password', 'new' => 'zztest-new-3', 'confirm' => 'zztest-new-3'], $zj, $ztok);
$after = mysqli_fetch_row(mysqli_query($db, "SELECT Password FROM accounts WHERE ID = $zid"))[0];
check('password change needs the current password', password_verify('zztest-reset-2', $after));
$acct(['action' => 'my_password', 'current' => 'zztest-reset-2', 'new' => 'zztest-new-3', 'confirm' => 'zztest-new-3'], $zj, $ztok);
$after = mysqli_fetch_row(mysqli_query($db, "SELECT Password FROM accounts WHERE ID = $zid"))[0];
check('password changed with the current one', password_verify('zztest-new-3', $after));
@unlink($zj);
$me = count_rows("SELECT ID FROM accounts WHERE Username = '" . mysqli_real_escape_string($db, $user) . "'");
$acct(['action' => 'delete', 'id' => (string) $me]);
check('the Secretary cannot delete their own account here', count_rows("SELECT COUNT(*) FROM accounts WHERE ID = $me") === 1);
$acct(['action' => 'delete', 'id' => (string) $zid]);
check('account deleted', count_rows("SELECT COUNT(*) FROM accounts WHERE ID = $zid") === 0);
foreach (['admin.php', 'accountedit.php', 'accountinsert.php'] as $old) {
	check("old $old redirects to Accounts", str_ends_with(http('GET', "$base/$old", null, $jar)['redirect'], '/account.php'));
}

echo "Ordinances & Resolutions\n";
$page = http('GET', "$base/Legislation/sessions.php", null, $jar);
preg_match('/name="token" value="([0-9a-f]+)"/', $page['body'], $m);
$ltok = $m[1] ?? '';
check('sessions page loads for the Secretary with a Record button', $page['code'] === 200 && strpos($page['body'], 'Record a session') !== false && $ltok !== '');
$leg = function ($path, $fields) use ($base, $jar, &$ltok) {
	return http('POST', "$base/Legislation/$path", $fields + ['token' => $ltok, 'id' => '0'], $jar);
};
$leg('sessions.php', ['action' => 'save', 'session_date' => date('Y-m-d', strtotime('+2 days')), 'kind' => 'Regular', 'minutes' => 'ZZTEST minutes']);
check('a session dated in the future is refused', count_rows("SELECT COUNT(*) FROM sb_session WHERE minutes = 'ZZTEST minutes'") === 0);
$leg('sessions.php', ['action' => 'save', 'session_date' => '2001-01-15', 'kind' => 'Special', 'minutes' => 'ZZTEST minutes',
	'member[0]' => 'ZZTEST Kagawad A', 'member[1]' => 'ZZTEST Kagawad B', 'role[0]' => 'Kagawad', 'role[1]' => 'Kagawad', 'present[0]' => '0']);
$sess = count_rows("SELECT session_id FROM sb_session WHERE minutes = 'ZZTEST minutes'");
check('session saved with attendance (one present, one absent)', $sess > 0
	&& count_rows("SELECT COUNT(*) FROM sb_session_attendance WHERE session_id = $sess AND name = 'ZZTEST Kagawad A' AND present = 1") === 1
	&& count_rows("SELECT COUNT(*) FROM sb_session_attendance WHERE session_id = $sess AND name = 'ZZTEST Kagawad B' AND present = 0") === 1);
$leg('sessions.php', ['action' => 'save', 'session_date' => '2001-01-15', 'kind' => 'Special', 'minutes' => 'ZZTEST other']);
check('a second special session on the same day is refused', count_rows("SELECT COUNT(*) FROM sb_session WHERE minutes = 'ZZTEST other'") === 0);

$page = http('GET', "$base/Legislation/index.php", null, $jar);
check('measures page loads with Add and Print', $page['code'] === 200 && strpos($page['body'], 'Add measure') !== false && strpos($page['body'], 'print.php') !== false);
$measure = ['action' => 'save', 'kind' => 'ordinance', 'number' => 'ZZ-2001-01', 'title' => 'ZZTEST An ordinance on test', 'summary' => 'ZZTEST summary',
	'author' => 'ZZTEST Kagawad A', 'committee' => 'Clean and Green', 'session_id' => (string) $sess, 'status' => 'Approved', 'date_approved' => '2001-01-15'];
$leg('index.php', ['date_approved' => ''] + $measure);
check('an approved measure needs its approval date', count_rows("SELECT COUNT(*) FROM sb_measure WHERE number = 'ZZ-2001-01'") === 0);
$leg('index.php', ['committee' => 'Tourism'] + $measure);
check('a committee outside the list is refused', count_rows("SELECT COUNT(*) FROM sb_measure WHERE number = 'ZZ-2001-01'") === 0);
$leg('index.php', $measure);
$mid = count_rows("SELECT measure_id FROM sb_measure WHERE kind = 'Ordinance' AND number = 'ZZ-2001-01' AND session_id = $sess AND status = 'Approved'");
check('ordinance added and linked to its session', $mid > 0);
$leg('index.php', ['title' => 'ZZTEST duplicate'] + $measure);
check('the same ordinance number twice is refused', count_rows("SELECT COUNT(*) FROM sb_measure WHERE number = 'ZZ-2001-01'") === 1);
$leg('index.php', ['kind' => 'resolution', 'title' => 'ZZTEST A resolution', 'status' => 'Draft', 'date_approved' => ''] + $measure);
check('a resolution may reuse an ordinance number (separate series); a draft needs no date', count_rows("SELECT COUNT(*) FROM sb_measure WHERE number = 'ZZ-2001-01' AND kind = 'Resolution' AND date_approved IS NULL") === 1);
$leg('index.php', ['id' => (string) $mid, 'status' => 'Repealed'] + $measure);
check('ordinance edited to Repealed', count_rows("SELECT COUNT(*) FROM sb_measure WHERE measure_id = $mid AND status = 'Repealed'") === 1);
$list = http('GET', "$base/Legislation/index.php?kind=resolution&q=ZZTEST", null, $jar)['body'];
check('Resolutions section with a search lists only the resolution', strpos($list, 'ZZTEST A resolution') !== false && strpos($list, 'ZZTEST An ordinance on test') === false);
$list = http('GET', "$base/Legislation/sessions.php?y=2001", null, $jar)['body'];
check('session shows attendance, minutes and the measures taken up', strpos($list, '1 of 2 present') !== false && strpos($list, 'ZZTEST minutes') !== false && strpos($list, 'Ordinance No. ZZ-2001-01') !== false);
$pdf = http('GET', "$base/Legislation/print.php?q=ZZTEST", null, $jar);
check('the list prints as a PDF', strncmp($pdf['body'], '%PDF', 4) === 0, substr(strip_tags($pdf['body']), 0, 120));
$cj = login('captain', 'captain');
$cap = http('GET', "$base/Legislation/index.php?q=ZZTEST", null, $cj)['body'];
http('POST', "$base/Legislation/index.php", ['action' => 'delete', 'id' => (string) $mid, 'token' => $ltok], $cj);
check('the Captain can read the record but not change it', strpos($cap, 'ZZTEST An ordinance on test') !== false && strpos($cap, 'Add measure') === false
	&& count_rows("SELECT COUNT(*) FROM sb_measure WHERE measure_id = $mid") === 1);
@unlink($cj);
$tj = login('Treasurer', 'Treasurer');
check('the Treasurer (not in the council) does not get the module', strpos((string) http('GET', "$base/Legislation/index.php", null, $tj)['redirect'], 'index.php') !== false);
@unlink($tj);
$leg('sessions.php', ['action' => 'delete', 'id' => (string) $sess]);
check('deleting a session keeps its measures and unlinks them', count_rows("SELECT COUNT(*) FROM sb_session WHERE session_id = $sess") === 0
	&& count_rows("SELECT COUNT(*) FROM sb_session_attendance WHERE session_id = $sess") === 0
	&& count_rows("SELECT COUNT(*) FROM sb_measure WHERE measure_id = $mid AND session_id IS NULL") === 1);
$leg('index.php', ['action' => 'delete', 'id' => (string) $mid]);
check('measure deleted', count_rows("SELECT COUNT(*) FROM sb_measure WHERE measure_id = $mid") === 0);

echo "Disaster Response\n";
$page = http('GET', "$base/Disaster_Response/centers.php", null, $jar);
preg_match('/name="token" value="([0-9a-f]+)"/', $page['body'], $m);
$dtok = $m[1] ?? '';
check('evacuation centers page loads', $page['code'] === 200 && $dtok !== '');
$drr = function ($path, $fields) use ($base, $jar, &$dtok) {
	return http('POST', "$base/Disaster_Response/$path", $fields + ['token' => $dtok, 'id' => '0'], $jar);
};
$drr('centers.php', ['action' => 'save', 'name' => 'ZZTEST Hall', 'location' => 'Plaza', 'capacity' => '0', 'contact' => '']);
check('a center needs a capacity of at least 1', count_rows("SELECT COUNT(*) FROM drr_center WHERE name = 'ZZTEST Hall'") === 0);
$drr('centers.php', ['action' => 'save', 'name' => 'ZZTEST Hall', 'location' => 'Plaza', 'capacity' => '2', 'contact' => 'ZZTEST']);
$cid = count_rows("SELECT center_id FROM drr_center WHERE name = 'ZZTEST Hall' AND capacity = 2");
check('center added', $cid > 0);
$drr('events.php', ['action' => 'save', 'name' => 'ZZTEST Typhoon', 'kind' => 'Typhoon', 'started_on' => date('Y-m-d', strtotime('+1 day')), 'ended_on' => '', 'notes' => '']);
check('an event starting in the future is refused', count_rows("SELECT COUNT(*) FROM drr_event WHERE name = 'ZZTEST Typhoon'") === 0);
$start = date('Y-m-d', strtotime('-3 days'));
$drr('events.php', ['action' => 'save', 'name' => 'ZZTEST Typhoon', 'kind' => 'Typhoon', 'started_on' => $start, 'ended_on' => '', 'notes' => 'ZZTEST signal 3']);
$eid = count_rows("SELECT event_id FROM drr_event WHERE name = 'ZZTEST Typhoon' AND ended_on IS NULL");
check('ongoing event added', $eid > 0);

// A resident family: the ZZTEST household from the Households tests is gone by now, so use any
// active resident not in a household (a family of one) and any household if there is one.
$solo = count_rows("SELECT rd.res_ID FROM resident_detail rd WHERE rd.Status = 'Active' AND rd.res_ID NOT IN (SELECT res_ID FROM resident_death) AND rd.res_ID NOT IN (SELECT res_ID FROM household_member) ORDER BY rd.res_ID LIMIT 1");
$ev = function ($fields, $tab = 'evacuees') use ($base, $jar, &$dtok, $eid) {
	return http('POST', "$base/Disaster_Response/event.php?id=$eid&tab=$tab", $fields + ['token' => $dtok], $jar);
};
$ev(['action' => 'checkin', 'family' => "r$solo", 'center' => (string) $cid, 'arrived_on' => date('Y-m-d', strtotime('-5 days'))]);
check('arrival before the event started is refused', count_rows("SELECT COUNT(*) FROM drr_evacuee WHERE event_id = $eid") === 0);
$ev(['action' => 'checkin', 'family' => "r$solo", 'center' => (string) $cid, 'arrived_on' => $start]);
check('resident checked in at the center', count_rows("SELECT COUNT(*) FROM drr_evacuee WHERE event_id = $eid AND res_ID = $solo AND center_id = $cid AND left_on IS NULL") === 1);
$ev(['action' => 'checkin', 'family' => "r$solo", 'center' => (string) $cid, 'arrived_on' => $start]);
check('checking in the same family twice adds no one', count_rows("SELECT COUNT(*) FROM drr_evacuee WHERE event_id = $eid") === 1);
$hh = count_rows("SELECT household_id FROM household ORDER BY household_id LIMIT 1");
if ($hh > 0) {
	$ev(['action' => 'checkin', 'family' => "h$hh", 'center' => (string) $cid, 'arrived_on' => $start]);
	$members = count_rows("SELECT COUNT(*) FROM household_member hm JOIN resident_detail rd ON rd.res_ID = hm.res_ID WHERE hm.household_id = $hh AND rd.Status = 'Active' AND rd.res_ID NOT IN (SELECT res_ID FROM resident_death)");
	check('a household checks in with all its members', count_rows("SELECT COUNT(*) FROM drr_evacuee WHERE event_id = $eid AND household_id = $hh") === $members);
}
$page = http('GET', "$base/Disaster_Response/event.php?id=$eid", null, $jar)['body'];
check('event page lists the center with its count', strpos($page, 'ZZTEST Hall') !== false && (bool) preg_match('#\d+ of 2 there now#', $page));

$ev(['action' => 'relief', 'family' => "r$solo", 'item' => 'ZZTEST Rice', 'quantity' => '5', 'unit' => 'kg', 'given_on' => $start, 'received_by' => 'ZZTEST'], 'relief');
check('relief recorded', count_rows("SELECT COUNT(*) FROM drr_relief WHERE event_id = $eid AND res_ID = $solo AND item = 'ZZTEST Rice' AND quantity = 5") === 1);
$ev(['action' => 'relief', 'family' => "r$solo", 'item' => 'ZZTEST Rice', 'quantity' => '5', 'unit' => 'kg', 'given_on' => $start, 'received_by' => 'ZZTEST'], 'relief');
check('the same item to the same family again needs confirming', count_rows("SELECT COUNT(*) FROM drr_relief WHERE event_id = $eid AND item = 'ZZTEST Rice'") === 1);
$ev(['action' => 'relief', 'family' => "r$solo", 'item' => 'ZZTEST Rice', 'quantity' => '3', 'unit' => 'kg', 'given_on' => date('Y-m-d'), 'received_by' => 'ZZTEST', 'again' => '1'], 'relief');
check('a confirmed second distribution is recorded', count_rows("SELECT COUNT(*) FROM drr_relief WHERE event_id = $eid AND item = 'ZZTEST Rice'") === 2);
$report = http('GET', "$base/Disaster_Response/event.php?id=$eid&tab=report", null, $jar)['body'];
check('report totals the relief per item (8 kg rice)', (bool) preg_match('#ZZTEST Rice</th><td class="text-end">8 kg<#', $report));
$pdf = http('GET', "$base/Disaster_Response/print.php?event=$eid", null, $jar);
check('situation report prints as a PDF', strncmp($pdf['body'], '%PDF', 4) === 0, substr(strip_tags($pdf['body']), 0, 120));

$outsiders = ['action' => 'checkin_outsiders', 'family' => 'ZZTEST Dela Cruz', 'origin' => 'Brgy. ZZTEST', 'center' => (string) $cid, 'arrived_on' => $start,
	'o_name[0]' => 'ZZTEST Juan', 'o_sex[0]' => 'Male', 'o_age[0]' => '65',
	'o_name[1]' => 'ZZTEST Maria', 'o_sex[1]' => 'Female', 'o_age[1]' => '30', 'o_pregnant[1]' => '1',
	'o_name[2]' => 'ZZTEST Baby', 'o_sex[2]' => 'Female', 'o_age[2]' => '0'];
$ev(['o_sex[0]' => ''] + $outsiders);
check('a non-resident without a sex is refused', count_rows("SELECT COUNT(*) FROM drr_outsider WHERE event_id = $eid") === 0);
$ev($outsiders);
check('non-resident family checked in with its three persons', count_rows("SELECT COUNT(*) FROM drr_outsider WHERE event_id = $eid AND family = 'ZZTEST Dela Cruz' AND center_id = $cid") === 3
	&& count_rows("SELECT COUNT(*) FROM drr_outsider WHERE event_id = $eid AND name = 'ZZTEST Maria' AND pregnant = 1") === 1);
$ev(['action' => 'relief', 'family' => 'o:ZZTEST Dela Cruz', 'item' => 'ZZTEST Rice', 'quantity' => '2', 'unit' => 'kg', 'given_on' => $start, 'received_by' => 'ZZTEST'], 'relief');
check('relief to a non-resident family is recorded under its name', count_rows("SELECT COUNT(*) FROM drr_relief WHERE event_id = $eid AND outsider_family = 'ZZTEST Dela Cruz'") === 1);
$ev(['action' => 'damage', 'kind' => 'Totally damaged house', 'who' => "p$solo", 'recorded_on' => $start, 'notes' => 'ZZTEST roof gone']);
$ev(['action' => 'damage', 'kind' => 'Partially damaged house', 'who' => "p$solo", 'recorded_on' => $start, 'notes' => '']);
check('a house is recorded once per event', count_rows("SELECT COUNT(*) FROM drr_damage WHERE event_id = $eid AND res_ID = $solo") === 1);
$ev(['action' => 'damage', 'kind' => 'Injured', 'who' => 'x', 'name' => '', 'recorded_on' => $start, 'notes' => '']);
check('a typed casualty needs a name', count_rows("SELECT COUNT(*) FROM drr_damage WHERE event_id = $eid AND kind = 'Injured'") === 0);
$ev(['action' => 'damage', 'kind' => 'Injured', 'who' => 'x', 'name' => 'ZZTEST Pedro', 'recorded_on' => $start, 'notes' => 'ZZTEST hospital']);
check('casualty recorded', count_rows("SELECT COUNT(*) FROM drr_damage WHERE event_id = $eid AND kind = 'Injured' AND name = 'ZZTEST Pedro'") === 1);
$report = http('GET', "$base/Disaster_Response/event.php?id=$eid&tab=report", null, $jar)['body'];
check('report counts non-residents, their vulnerable persons, houses and casualties', (bool) preg_match('#Non-residents</th><td class="text-end">3<#', $report)
	&& (bool) preg_match('#Pregnant</th><td class="text-end">[1-9]#', $report) && (bool) preg_match('#Infant</th><td class="text-end">[1-9]#', $report)
	&& (bool) preg_match('#Totally damaged houses</th><td class="text-end">1<#', $report) && (bool) preg_match('#Injured</th><td class="text-end">1<#', $report));
$pdf = http('GET', "$base/Disaster_Response/print.php?event=$eid", null, $jar);
check('situation report with damage still prints', strncmp($pdf['body'], '%PDF', 4) === 0);

$drr('centers.php', ['action' => 'delete', 'id' => (string) $cid]);
check('a center with evacuees on record cannot be deleted', count_rows("SELECT COUNT(*) FROM drr_center WHERE center_id = $cid") === 1);
$drr('events.php', ['action' => 'save', 'id' => (string) $eid, 'name' => 'ZZTEST Typhoon', 'kind' => 'Typhoon', 'started_on' => $start, 'ended_on' => date('Y-m-d'), 'notes' => '']);
check('ending the event sends everyone home', count_rows("SELECT COUNT(*) FROM drr_evacuee WHERE event_id = $eid AND left_on IS NULL") === 0
	&& count_rows("SELECT COUNT(*) FROM drr_outsider WHERE event_id = $eid AND left_on IS NULL") === 0
	&& count_rows("SELECT COUNT(*) FROM drr_event WHERE event_id = $eid AND ended_on = CURDATE()") === 1);

$vul = http('GET', "$base/Disaster_Response/vulnerable.php", null, $jar);
$expected = count_rows("SELECT COUNT(*) FROM resident_sector s JOIN resident_detail rd ON rd.res_ID = s.res_ID WHERE s.sector = 'PWD' AND rd.Status = 'Active' AND rd.res_ID NOT IN (SELECT res_ID FROM resident_death)");
check('vulnerable residents page counts the PWDs from the resident records', $vul['code'] === 200 && (bool) preg_match('#>PWD \(' . $expected . '\)</option>#', $vul['body']));
$pdf = http('GET', "$base/Disaster_Response/print.php?list=vulnerable", null, $jar);
check('vulnerable list prints as a PDF', strncmp($pdf['body'], '%PDF', 4) === 0);
$hw = login('healthworker', 'healthworker');
$hwPage = http('GET', "$base/Disaster_Response/event.php?id=$eid", null, $hw)['body'];
http('POST', "$base/Disaster_Response/event.php?id=$eid", ['action' => 'remove_evacuee', 'type' => 'res', 'ref' => (string) $solo, 'token' => $dtok], $hw);
check('the Health Worker can read an event but not change it', strpos($hwPage, 'ZZTEST Hall') !== false && strpos($hwPage, 'Check in a family') === false
	&& count_rows("SELECT COUNT(*) FROM drr_evacuee WHERE event_id = $eid AND res_ID = $solo") === 1);
@unlink($hw);
$tj = login('Treasurer', 'Treasurer');
check('the Treasurer does not get Disaster Response', strpos((string) http('GET', "$base/Disaster_Response/events.php", null, $tj)['redirect'], 'index.php') !== false);
@unlink($tj);

echo "Business Registry\n";
$page = http('GET', "$base/Business_Registry/index.php", null, $jar);
preg_match('/name="token" value="([0-9a-f]+)"/', $page['body'], $m);
$btok = $m[1] ?? '';
check('business registry loads for the Secretary', $page['code'] === 200 && strpos($page['body'], 'Add business') !== false && $btok !== '');
$biz = function ($fields, $cookies = null, $token = null) use ($base, $jar, &$btok) {
	return http('POST', "$base/Business_Registry/index.php", $fields + ['token' => $token ?? $btok, 'id' => '0'], $cookies ?? $jar);
};
$owner = count_rows("SELECT res_ID FROM resident_detail WHERE Status = 'Active' AND res_ID NOT IN (SELECT res_ID FROM resident_death) ORDER BY res_ID LIMIT 1");
$ownerName = mysqli_fetch_row(mysqli_query($db, "SELECT CONCAT_WS(' ', res_fName, res_mName, res_lName) FROM resident_detail WHERE res_ID = $owner"))[0];
$ownerPick = trim(preg_replace('/\s+/', ' ', $ownerName)) . " (#$owner)";
$shop = ['action' => 'save', 'name' => 'ZZTEST Sari-sari', 'line' => 'Sari-sari store', 'owner' => $ownerPick, 'address' => 'ZZTEST 1 Rizal St', 'purok' => '', 'contact' => '', 'started_year' => '2019', 'notes' => ''];
$biz(['started_year' => '2999'] + $shop);
check('a start year in the future is refused', count_rows("SELECT COUNT(*) FROM biz_business WHERE name = 'ZZTEST Sari-sari'") === 0);
$biz(['owner' => ''] + $shop);
check('a business needs an owner', count_rows("SELECT COUNT(*) FROM biz_business WHERE name = 'ZZTEST Sari-sari'") === 0);
$biz($shop);
$bid = count_rows("SELECT business_id FROM biz_business WHERE name = 'ZZTEST Sari-sari' AND owner_res_ID = $owner AND status = 'Active'");
check('business added with a resident as owner', $bid > 0);
$biz($shop);
check('the same business at the same address twice is refused', count_rows("SELECT COUNT(*) FROM biz_business WHERE name = 'ZZTEST Sari-sari'") === 1);
$biz(['name' => 'ZZTEST Hardware', 'owner' => 'ZZTEST Outside Owner', 'address' => 'ZZTEST 2 Rizal St'] + $shop);
check('an owner who is not a resident is kept by name', count_rows("SELECT COUNT(*) FROM biz_business WHERE name = 'ZZTEST Hardware' AND owner_res_ID IS NULL AND owner_name = 'ZZTEST Outside Owner'") === 1);
$due = http('GET', "$base/Business_Registry/index.php?show=due&q=ZZTEST", null, $jar)['body'];
check('new businesses without this year\'s permit are due', strpos($due, 'ZZTEST Sari-sari') !== false && strpos($due, 'ZZTEST Hardware') !== false);
$y = (int) date('Y');
$biz(['action' => 'permit', 'id' => (string) $bid, 'year' => (string) $y, 'or_number' => 'ZZTEST-OR0', 'amount' => '300', 'issued_on' => date('Y-m-d')]);
check('permit recorded by hand', count_rows("SELECT COUNT(*) FROM biz_permit WHERE business_id = $bid AND year = $y AND amount = 300") === 1);
$biz(['action' => 'permit', 'id' => (string) $bid, 'year' => (string) $y, 'or_number' => '', 'amount' => '', 'issued_on' => date('Y-m-d')]);
check('a second permit for the same year is refused', count_rows("SELECT COUNT(*) FROM biz_permit WHERE business_id = $bid") === 1);
http('GET', "$base/Business_Registry/index.php", null, $jar); // shows (and clears) the message, which names the business
$due = http('GET', "$base/Business_Registry/index.php?show=due&q=ZZTEST", null, $jar)['body'];
check('a renewed business is no longer due', strpos($due, 'ZZTEST Sari-sari') === false && strpos($due, 'ZZTEST Hardware') !== false);
$hw = count_rows("SELECT business_id FROM biz_business WHERE name = 'ZZTEST Hardware'");
$biz(['action' => 'close', 'id' => (string) $hw, 'closed_on' => date('Y-m-d')]);
http('GET', "$base/Business_Registry/index.php", null, $jar);
check('a closed business stops being due', count_rows("SELECT COUNT(*) FROM biz_business WHERE business_id = $hw AND status = 'Closed'") === 1
	&& strpos(http('GET', "$base/Business_Registry/index.php?show=due&q=ZZTEST", null, $jar)['body'], 'ZZTEST Hardware') === false);
$biz(['action' => 'delete', 'id' => (string) $bid]);
check('a business with permits cannot be deleted', count_rows("SELECT COUNT(*) FROM biz_business WHERE business_id = $bid") === 1);
$biz(['action' => 'delete', 'id' => (string) $hw]);
check('a business without permits can be deleted', count_rows("SELECT COUNT(*) FROM biz_business WHERE business_id = $hw") === 0);
$pdf = http('GET', "$base/Business_Registry/print.php?show=all&q=ZZTEST", null, $jar);
check('business list prints as a PDF', strncmp($pdf['body'], '%PDF', 4) === 0, substr(strip_tags($pdf['body']), 0, 120));

// Printing a Business Permit through Clearance & Forms records the business and its permit.
$permitPost = ['busid' => (string) $owner, 'businessName' => 'ZZTEST Bakery', 'houseNo' => '7', 'street' => 'ZZTEST Quezon Ave', 'ctcNo' => '', 'orNo' => 'ZZTEST-OR1'];
http('POST', "$base/Clearance_and_Forms/Clearances/BusinessPermit.php", $permitPost, $jar);
http('POST', "$base/Clearance_and_Forms/Clearances/BusinessPermit.php", $permitPost, $jar);
$bak = count_rows("SELECT business_id FROM biz_business WHERE name = 'ZZTEST Bakery' AND owner_res_ID = $owner AND address = '7 ZZTEST Quezon Ave'");
check('issuing a Business Permit adds the business to the registry', $bak > 0);
check('... with this year\'s permit linked to its release and OR, once', count_rows("SELECT COUNT(*) FROM biz_permit WHERE business_id = $bak AND year = $y AND or_number = 'ZZTEST-OR1' AND release_ID IS NOT NULL") === 1
	&& count_rows("SELECT COUNT(*) FROM biz_permit WHERE business_id = $bak") === 1);
$creator = http('GET', "$base/Clearance_and_Forms/Creator/CreateBusinessPermit.php?res_ID=$owner&or=X&ctc=Y", null, $jar)['body'];
check('the permit form suggests the owner\'s registered businesses', strpos($creator, 'value="ZZTEST Bakery"') !== false);

$tj = login('Treasurer', 'Treasurer');
$tp = http('GET', "$base/Business_Registry/index.php", null, $tj)['body'];
preg_match('/name="token" value="([0-9a-f]+)"/', $tp, $m);
$biz(['name' => 'ZZTEST Treasurer Added', 'address' => 'ZZTEST 3 Rizal St'] + $shop, $tj, $m[1] ?? '');
check('the Treasurer can add businesses', count_rows("SELECT COUNT(*) FROM biz_business WHERE name = 'ZZTEST Treasurer Added'") === 1);
@unlink($tj);
$cj = login('captain', 'captain');
$cp = http('GET', "$base/Business_Registry/index.php", null, $cj)['body'];
check('the Captain reads the registry but cannot add', strpos($cp, 'ZZTEST Sari-sari') !== false && strpos($cp, 'btn-primary js-business') === false);
@unlink($cj);
$pj = login('Peace', 'Peace');
check('a councilor outside Ways and Means does not get the registry', strpos((string) http('GET', "$base/Business_Registry/index.php", null, $pj)['redirect'], 'index.php') !== false);
@unlink($pj);

echo "Resident photos\n";
$withPhoto = count_rows("SELECT res_ID FROM resident_detail WHERE res_Img IS NOT NULL AND LENGTH(res_Img) > 0 AND Status = 'Active' AND res_ID NOT IN (SELECT res_ID FROM resident_death) ORDER BY res_ID LIMIT 1");
if ($withPhoto > 0) {
	$t = http('GET', "$base/Resident_Profiling/photo.php?id=$withPhoto&size=thumb", null, $jar);
	check('a photo thumbnail is a small JPEG', $t['code'] === 200 && strncmp($t['body'], "\xFF\xD8", 2) === 0 && strlen($t['body']) < 20000);
	$list = http('GET', "$base/Resident_Profiling/resident.php", null, $jar)['body'];
	check('the residents list shows the photo and opens the preview', strpos($list, "photo.php?id=$withPhoto&amp;size=thumb") !== false && strpos($list, 'id="photoModal"') !== false);
	$anonPhoto = http('GET', "$base/Resident_Profiling/photo.php?id=$withPhoto", null, tempnam(sys_get_temp_dir(), 'bmis'));
	check('the photo is not shown to visitors who are not signed in', in_array($anonPhoto['code'], [302, 403], true) && strncmp($anonPhoto['body'], "ÿØ", 2) !== 0);
	$tj = login('Treasurer', 'Treasurer');
	check('nor to roles without Residents or Clearance', http('GET', "$base/Resident_Profiling/photo.php?id=$withPhoto", null, $tj)['code'] === 403);
	@unlink($tj);
}

echo "Clearance settings\n";
$page = http('GET', "$base/Finance/ClearanceSettings.php", null, $jar);
preg_match('/name="token" value="([0-9a-f]+)"/', $page['body'], $m);
$tok = $m[1] ?? '';
check('clearance settings page loads', $page['code'] === 200 && $tok !== '', "HTTP {$page['code']}");
$settings = function ($fields) use ($base, $jar, $tok) {
	return http('POST', "$base/Finance/ClearanceSettings.php", $fields + ['token' => $tok], $jar);
};
$settings(['action' => 'save', 'type' => 'ZZTEST Permit', 'purpose' => 'ZZTEST Purpose', 'amount' => '75', 'purpose_id' => '0']);
$typeId = count_rows("SELECT clearance_id FROM finance_clearance_list WHERE clearance_form = 'ZZTEST Permit'");
$purposeId = count_rows("SELECT purpose_id FROM finance_clearance_set WHERE clearance_id = $typeId AND purpose = 'ZZTEST Purpose' AND price = 75");
check('one form adds a new type with its purpose and amount', $typeId > 0 && $purposeId > 0);
$settings(['action' => 'save', 'type' => 'ZZTEST Permit', 'purpose' => 'ZZTEST Purpose', 'amount' => '75', 'purpose_id' => '0']);
check('duplicate purpose is refused', count_rows("SELECT COUNT(*) FROM finance_clearance_set WHERE clearance_id = $typeId") === 1);
$settings(['action' => 'save', 'type' => 'ZZTEST Permit', 'purpose' => 'ZZTEST Edited', 'amount' => '90', 'purpose_id' => (string) $purposeId]);
check('purpose and amount can be edited', count_rows("SELECT COUNT(*) FROM finance_clearance_set WHERE purpose_id = $purposeId AND purpose = 'ZZTEST Edited' AND price = 90") === 1);
$settings(['action' => 'rename_type', 'type_id' => (string) $typeId, 'type' => 'ZZTEST Renamed']);
check('custom type can be renamed', count_rows("SELECT COUNT(*) FROM finance_clearance_list WHERE clearance_id = $typeId AND clearance_form = 'ZZTEST Renamed'") === 1);
$builtIn = count_rows("SELECT clearance_id FROM finance_clearance_list WHERE clearance_form = 'Barangay Clearance'");
$settings(['action' => 'delete_type', 'type_id' => (string) $builtIn]);
check('type with a printable template cannot be deleted', count_rows("SELECT COUNT(*) FROM finance_clearance_list WHERE clearance_id = $builtIn") === 1);
$settings(['action' => 'delete_type', 'type_id' => (string) $typeId, 'token' => 'wrong']);
check('request without the page token is refused', count_rows("SELECT COUNT(*) FROM finance_clearance_list WHERE clearance_id = $typeId") === 1);
$settings(['action' => 'delete_purpose', 'purpose_id' => (string) $purposeId]);
check('purpose can be deleted', count_rows("SELECT COUNT(*) FROM finance_clearance_set WHERE purpose_id = $purposeId") === 0);
$settings(['action' => 'delete_type', 'type_id' => (string) $typeId]);
check('custom type can be deleted', count_rows("SELECT COUNT(*) FROM finance_clearance_list WHERE clearance_id = $typeId") === 0);
$r = http('GET', "$base/Finance/ClearanceType.php", null, $jar);
check('old clearance type page redirects to the new page', strpos($r['redirect'], 'ClearanceSettings.php') !== false);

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
// Every report prints the barangay letterhead: both logos from Logos, place names from Barangay address.
$letterhead = [
	'Health drug list' => ['GET', 'Health_and_Sanitation/print.php', null],
	'Health drug distribution' => ['GET', 'Health_and_Sanitation/print2.php', null],
	'Health vaccinations' => ['GET', 'Health_and_Sanitation/Print3.php', null],
	'Clearances released' => ['GET', 'Clearance_and_Forms/Report.php?export=pdf', null],
	'Finance fund operation' => ['GET', 'Finance/printFundOperation.php?year=' . date('Y'), null],
	'Report fund operation' => ['GET', 'Report/printFundOperation.php?year=' . date('Y'), null],
	'River clean-up certificate' => ['GET', 'Report/rivercleanupform.php', null],
	'AVAWC form' => ['POST', 'Report/AVAWCform.php', ['period' => '1', 'year' => date('Y'), 'asof' => 'Today']],
	'Lupon KP form' => ['POST', 'Report/lupontagapamayapa.php', ['day' => '3rd', 'quart' => date('Y')]],
];
$logoCount = count_rows("SELECT COUNT(*) FROM ref_logo WHERE logo_Name IN ('Barangay Logo', 'Municipal Logo') AND LENGTH(logo_img) > 0");
// Words the printouts once had typed in; they may only appear if they are the stored address.
$place = strtolower(implode(' ', mysqli_fetch_row(mysqli_query($db, 'SELECT brgy_Name, citymun_Name, province_Name FROM brgy_address_info LIMIT 1')) ?: []));
$oldWords = implode('|', array_filter(['Indang', 'Cavite', 'Banaba'], function ($w) use ($place) { return strpos($place, strtolower($w)) === false; }));
foreach ($letterhead as $label => [$method, $path, $data]) {
	$r = http($method, "$base/$path", $data, $jar);
	$text = gzuncompress_pdf_text($r['body']);
	check("$label has the letterhead logos and no typed-in old address", strncmp($r['body'], '%PDF', 4) === 0
		&& preg_match_all('#/Subtype\s*/Image#', $r['body']) >= $logoCount && ($oldWords === '' || !preg_match("/$oldWords/i", $text)));
}

echo "Save handlers need a submitted form\n";
$blankCounts = function () {
	return count_rows("SELECT (SELECT COUNT(*) FROM sms_category) + (SELECT COUNT(*) FROM report_accomplishsment) + (SELECT COUNT(*) FROM ref_manilabay) + (SELECT COUNT(*) FROM manila_step) + (SELECT COUNT(*) FROM report_cov)");
};
$beforeBlank = $blankCounts();
foreach (['Communication/add_category.php', 'Report/accomtodb.php', 'Report/manilatodb.php', 'Report/covsave.php'] as $handler) {
	http('GET', "$base/$handler", null, $jar);
}
check('opening a save handler without a form adds no blank row', $blankCounts() === $beforeBlank, $blankCounts() . " vs $beforeBlank");

echo "Upload and web shell protection\n";
$shellFile = sys_get_temp_dir() . '/zztest-shell.php';
file_put_contents($shellFile, '<?php echo "ZZTEST-SHELL-RAN";');
$annPage = http('GET', "$base/Communication/index.php", null, $jar);
preg_match('/name="token" value="([^"]+)"/', $annPage['body'], $am);
$annTok = $am[1] ?? '';
$annPost = function ($fields) use ($base, $jar, $annTok) { return http('POST', "$base/Communication/index.php", $fields + ['token' => $annTok], $jar); };
$annPost(['action' => 'category_add', 'name' => 'ZZTEST Cat']);
$annPost(['action' => 'save', 'category' => 'ZZTEST Cat', 'statement' => 'ZZTEST', 'receiver' => 'Residents', 'image' => new CURLFile($shellFile, 'image/jpeg', 'shell.php')]);
check('announcement upload refuses a PHP file posing as an image', count_rows("SELECT COUNT(*) FROM announce WHERE announcement = 'ZZTEST'") === 0 && !glob(__DIR__ . '/../Communication/image/*.php'));

echo "Announcements\n";
check('announcements page loads on the new design with Post and Categories', $annPage['code'] === 200 && strpos($annPage['body'], 'js-add') !== false && strpos($annPage['body'], 'js-categories') !== false && strpos($annPage['body'], 'SMS LOG') === false);
$annPost(['action' => 'save', 'category' => 'ZZTEST Cat', 'statement' => "ZZTEST post with D'Angelo", 'receiver' => 'Residents']);
$annId = count_rows("SELECT announceId FROM announce WHERE announcement = 'ZZTEST post with D''Angelo' LIMIT 1");
check('announcement posted with an apostrophe and today\'s date', $annId > 0 && count_rows("SELECT COUNT(*) FROM announce WHERE announceId = $annId AND DATE(date) = CURDATE()") === 1);
$annPost(['action' => 'save', 'category' => 'Not a category', 'statement' => 'ZZTEST bad', 'receiver' => 'Residents']);
check('an unknown category is refused', count_rows("SELECT COUNT(*) FROM announce WHERE announcement = 'ZZTEST bad'") === 0);
$annPost(['action' => 'category_rename', 'id' => count_rows("SELECT id FROM sms_category WHERE category = 'ZZTEST Cat'"), 'name' => 'ZZTEST Cat2']);
check('renaming a category renames it on its announcements', count_rows("SELECT COUNT(*) FROM announce WHERE announceId = $annId AND category = 'ZZTEST Cat2'") === 1);
$annPost(['action' => 'category_delete', 'id' => count_rows("SELECT id FROM sms_category WHERE category = 'ZZTEST Cat2'")]);
check('a category in use cannot be deleted', count_rows("SELECT COUNT(*) FROM sms_category WHERE category = 'ZZTEST Cat2'") === 1);
http('GET', "$base/Communication/delete.php?id=$annId", null, $jar);
check('the old delete link no longer deletes', count_rows("SELECT COUNT(*) FROM announce WHERE announceId = $annId") === 1);
$annPost(['action' => 'delete', 'id' => $annId]);
$annPost(['action' => 'category_delete', 'id' => count_rows("SELECT id FROM sms_category WHERE category = 'ZZTEST Cat2'")]);
echo "Backup\n";
$bak = http('GET', "$base/Backup/index.php", null, $jar);
preg_match('/name="token" value="([^"]+)"/', $bak['body'], $bm);
$logBefore = count_rows('SELECT COUNT(*) FROM backup_log');
$file = http('POST', "$base/Backup/index.php", ['token' => $bm[1] ?? ''], $jar);
$sql = $file['code'] === 200 ? (string) @gzdecode($file['body']) : '';
check('the Secretary downloads a backup of the whole database', strpos($file['content_type'], 'gzip') !== false && strpos($sql, '-- BMIS backup') === 0
	&& strpos($sql, 'CREATE TABLE `resident_detail`') !== false && strpos($sql, '-- End of backup') !== false);
check('the backup is logged', count_rows('SELECT COUNT(*) FROM backup_log') === $logBefore + 1);
$bad = http('POST', "$base/Backup/index.php", ['token' => 'wrong'], $jar);
check('a backup without the page token is refused', strpos($bad['content_type'], 'gzip') === false);

$rep = http('GET', "$base/Report/viewreport.php", null, $jar);
check('Reports page lists the Secretary\'s reports on the new design', $rep['code'] === 200 && strpos($rep['body'], 'Accomplishment Report') !== false
	&& strpos($rep['body'], 'createnew.php?id=2') !== false && strpos($rep['body'], 'nf/css/bootstrap.min.css') === false);
check('announcement and unused category deleted', count_rows("SELECT COUNT(*) FROM announce WHERE announceId = $annId") === 0 && count_rows("SELECT COUNT(*) FROM sms_category WHERE category LIKE 'ZZTEST%'") === 0);
foreach (['Communication/image', 'Picture', 'Resident_Profiling/images'] as $dir) {
	$probe = __DIR__ . "/../$dir/zztest-probe.php.jpg";
	copy($shellFile, $probe);
	$r = http('GET', "$base/$dir/zztest-probe.php.jpg", null, $jar);
	@unlink($probe);
	check("a script dropped in $dir does not run", $r['code'] === 403 && strpos($r['body'], 'ZZTEST-SHELL-RAN') === false);
}
@unlink($shellFile);
foreach (['Health_and_Sanitation/tcpdf/tcpdf.php', 'Report/fpdf/fpdf.php', 'Health_and_Sanitation/font/makefont/makefont.php'] as $lib) {
	check("library file $lib cannot be opened from the web", http('GET', "$base/$lib", null, $jar)['code'] === 403);
}

if (extension_loaded('gd')) {
	// The print page uses the total that the list page stores in the session.
	foreach (array('projects&y=2018', 'projects&y=2018&f=bdf', 'youth&y=2018', 'procurement') as $q) {
		$r = http('GET', "$base/Special_Projects/print.php?list=$q", null, $jar);
		check("Special Projects printout ($q) is a PDF", strncmp($r['body'], '%PDF', 4) === 0, substr(strip_tags($r['body']), 0, 120));
	}
} else {
	echo "  SKIP  Special Projects / blotter PDFs need the PHP GD extension\n";
}

cleanup();
@unlink($jar);
exit(test_summary());
