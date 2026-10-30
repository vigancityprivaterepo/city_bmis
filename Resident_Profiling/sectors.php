<?php
// Sectors a resident belongs to (table resident_sector): solo parents and persons with
// disability, with their ID numbers and, for PWD, the type of disability. Shared by the
// add and edit resident forms, the residents list, the profile and the sector export.

if (!function_exists('sectors_of')) {

	// Types of disability as listed on the PWD ID application (RA 7277 / DOH registry).
	function sector_disabilities() {
		return ['Visual', 'Hearing', 'Speech and language', 'Physical (orthopedic)', 'Psychosocial',
			'Intellectual', 'Learning', 'Mental', 'Chronic illness', 'Cancer', 'Rare disease', 'Multiple'];
	}

	// ['Solo parent' => ['id_no' => ..., 'disability' => ''], 'PWD' => [...]] for one resident.
	function sectors_of($db, $resId) {
		$out = [];
		$st = mysqli_prepare($db, 'SELECT sector, id_no, disability FROM resident_sector WHERE res_ID = ?');
		if (!$st) {
			return $out;
		}
		$id = (int) $resId;
		mysqli_stmt_bind_param($st, 'i', $id);
		mysqli_stmt_execute($st);
		$res = mysqli_stmt_get_result($st);
		while ($res && $row = mysqli_fetch_assoc($res)) {
			$out[$row['sector']] = ['id_no' => $row['id_no'], 'disability' => $row['disability']];
		}
		return $out;
	}

	// Save the "Sectors" part of the add/edit form for a resident: ticked sectors are kept
	// with their details, unticked ones are removed.
	function sectors_save($db, $resId) {
		$id = (int) $resId;
		if ($id <= 0) {
			return;
		}
		$clean = function ($s, $max) { return substr(trim(preg_replace('/\s+/', ' ', (string) $s)), 0, $max); };
		$wanted = [];
		if (!empty($_POST['sector_solo'])) {
			$wanted['Solo parent'] = [$clean($_POST['solo_id'] ?? '', 40), ''];
		}
		if (!empty($_POST['sector_pwd'])) {
			$type = (string) ($_POST['pwd_disability'] ?? '');
			$wanted['PWD'] = [$clean($_POST['pwd_id'] ?? '', 40), in_array($type, sector_disabilities(), true) ? $type : ''];
		}
		$del = mysqli_prepare($db, 'DELETE FROM resident_sector WHERE res_ID = ? AND sector = ?');
		$put = mysqli_prepare($db, 'INSERT INTO resident_sector (res_ID, sector, id_no, disability) VALUES (?, ?, ?, ?)
			ON DUPLICATE KEY UPDATE id_no = VALUES(id_no), disability = VALUES(disability)');
		if (!$del || !$put) {
			return;
		}
		foreach (['Solo parent', 'PWD'] as $sector) {
			if (isset($wanted[$sector])) {
				[$no, $dis] = $wanted[$sector];
				mysqli_stmt_bind_param($put, 'isss', $id, $sector, $no, $dis);
				mysqli_stmt_execute($put);
			} else {
				mysqli_stmt_bind_param($del, 'is', $id, $sector);
				mysqli_stmt_execute($del);
			}
		}
	}

	// The "Sectors" section of the add/edit resident form. $current from sectors_of().
	function sectors_form_html(array $current = []) {
		$h = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
		$solo = $current['Solo parent'] ?? null;
		$pwd = $current['PWD'] ?? null;
		$opts = '<option value="">Choose</option>';
		foreach (sector_disabilities() as $d) {
			$opts .= '<option' . ($pwd && $pwd['disability'] === $d ? ' selected' : '') . '>' . $h($d) . '</option>';
		}
		return '<h5 class="section-title">Sectors</h5>
		<div class="row g-3 mb-2 js-sectors">
		  <div class="col-md-6">
		    <div class="form-check mb-2">
		      <input class="form-check-input js-sector" type="checkbox" id="sector_solo" name="sector_solo" value="1"' . ($solo ? ' checked' : '') . ' data-target="soloFields">
		      <label class="form-check-label fw-semibold" for="sector_solo">Solo parent</label>
		    </div>
		    <div id="soloFields"' . ($solo ? '' : ' hidden') . '>
		      <label class="form-label" for="solo_id">Solo Parent ID no.</label>
		      <input class="form-control" id="solo_id" name="solo_id" maxlength="40" value="' . $h($solo['id_no'] ?? '') . '" placeholder="Leave blank if not yet issued">
		    </div>
		  </div>
		  <div class="col-md-6">
		    <div class="form-check mb-2">
		      <input class="form-check-input js-sector" type="checkbox" id="sector_pwd" name="sector_pwd" value="1"' . ($pwd ? ' checked' : '') . ' data-target="pwdFields">
		      <label class="form-check-label fw-semibold" for="sector_pwd">Person with disability (PWD)</label>
		    </div>
		    <div id="pwdFields" class="row g-2"' . ($pwd ? '' : ' hidden') . '>
		      <div class="col-sm-6">
		        <label class="form-label" for="pwd_disability">Type of disability</label>
		        <select class="form-select" id="pwd_disability" name="pwd_disability">' . $opts . '</select>
		      </div>
		      <div class="col-sm-6">
		        <label class="form-label" for="pwd_id">PWD ID no.</label>
		        <input class="form-control" id="pwd_id" name="pwd_id" maxlength="40" value="' . $h($pwd['id_no'] ?? '') . '" placeholder="Leave blank if not yet issued">
		      </div>
		    </div>
		  </div>
		</div>
		<script>
		document.querySelectorAll(".js-sector").forEach(function (box) {
		  box.addEventListener("change", function () { document.getElementById(box.dataset.target).hidden = !box.checked; });
		});
		</script>';
	}
}
