<?php
// The barangay as it heads the public pages (sign-in, About): its name, its place and
// its seal, from Clearance & Forms > Barangay address and Logos. Works without a
// barangay database too (the address without a barangay): then everything is empty.
if (!function_exists('bmis_letterhead')) {
	function bmis_letterhead($db) {
		$out = ['name' => '', 'place' => '', 'seal' => ''];
		try {
			$office = @mysqli_fetch_assoc(mysqli_query($db, 'SELECT brgy_Name, citymun_Name, province_Name FROM brgy_address_info LIMIT 1'));
			$sealRow = @mysqli_fetch_assoc(mysqli_query($db, "SELECT logo_img FROM ref_logo WHERE logo_Name = 'Barangay Logo' LIMIT 1"));
		} catch (Throwable $e) {
			return $out;
		}
		$title = function ($s) { return str_replace([' Of ', ' De ', ' Del '], [' of ', ' de ', ' del '], ucwords(strtolower(trim(str_replace('(Capital)', '', (string) $s))))); };
		if ($office) {
			$out['name'] = trim((string) $office['brgy_Name']);
			$out['place'] = trim($title($office['citymun_Name']) . ', ' . $title($office['province_Name']), ', ');
		}
		if ($sealRow && $sealRow['logo_img'] && ($info = @getimagesizefromstring($sealRow['logo_img']))) {
			$out['seal'] = 'data:' . $info['mime'] . ';base64,' . base64_encode($sealRow['logo_img']);
		}
		return $out;
	}
}
