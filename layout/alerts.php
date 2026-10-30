<?php
// Notifications for the bell in the top bar: things that need someone's attention,
// worked out from the current data on every page (no table, no background job), so
// an item disappears by itself once it is dealt with. Each role sees only its own.
//
//   Barangay Secretary   OR/CTC booklets low or used up
//   Barangay Treasurer   booklets; next year's budget still empty (from July); funds over allotment
//   Barangay Captain     new incidents; cases open over 15 days; projects past end date; funds over allotment
//   Peace & Order councilor  new incidents; cases open over 15 days
//   Barangay Health Worker   medicines expired, expiring within 30 days or low; deliveries due within 14 days
//   SK Chairman          youth plan over its allotment

if (!function_exists('bmis_alerts')) {

	// Each alert: ['level' => 'danger'|'warning'|'info', 'text' => ..., 'href' => path from the project root].
	function bmis_alerts($db, array $session) {
		$position = $session['position'] ?? '';
		$committee = $session['committee'] ?? '';
		$alerts = [];
		$one = function ($sql) use ($db) {
			$res = @mysqli_query($db, $sql);
			$row = $res ? mysqli_fetch_row($res) : null;
			return $row ? $row[0] : null;
		};
		$rows = function ($sql) use ($db) {
			$res = @mysqli_query($db, $sql);
			return $res ? mysqli_fetch_all($res, MYSQLI_ASSOC) : [];
		};
		$plural = function ($n, $word, $words = null) {
			return $n . ' ' . ($n === 1 ? $word : ($words ?? $word . 's'));
		};
		$isSecretary = $position === 'Barangay Secretary';
		$isTreasurer = $position === 'Barangay Treasurer';
		$isCaptain = $position === 'Barangay Captain';
		$isPeace = $position === 'Barangay Councilor' && $committee === 'Peace and Order';

		// OR / CTC booklets (accountable forms).
		if ($isSecretary || $isTreasurer) {
			foreach (['OR' => 'OR', 'CTC' => 'CTC'] as $kind => $label) {
				if (!$one("SELECT 1 FROM or_booklet WHERE kind = '$kind' LIMIT 1")) {
					continue;
				}
				$left = (int) $one("SELECT COALESCE(SUM(last_no - next_no + 1), 0) FROM or_booklet WHERE kind = '$kind' AND next_no <= last_no");
				if ($left === 0) {
					$alerts[] = ['level' => 'danger', 'text' => "Every $label booklet is used up. Issuing is paused until the next booklet is added.", 'href' => 'Clearance_and_Forms/ORSettings.php'];
				} elseif ($left <= 5) {
					$alerts[] = ['level' => 'warning', 'text' => "Only " . $plural($left, "$label form") . " left. Add the next $label booklet.", 'href' => 'Clearance_and_Forms/ORSettings.php'];
				}
			}
		}

		// Budget being prepared for next year (barangay budget preparation starts mid-year).
		if ($isTreasurer && (int) date('n') >= 7) {
			$next = (int) date('Y') + 1;
			$amounts = (int) $one("SELECT (SELECT COUNT(*) FROM finance_fundoperation_incomeset WHERE income_year = $next)
				+ (SELECT COUNT(*) FROM finance_fundoperation_psset WHERE service_year = $next)
				+ (SELECT COUNT(*) FROM finance_fundoperation_mooeset WHERE mooe_year = $next)
				+ (SELECT COUNT(*) FROM finance_fundoperation_noeset WHERE noe_year = $next)");
			if ($amounts === 0) {
				$alerts[] = ['level' => 'info', 'text' => "The $next budget has no amounts yet.", 'href' => "Finance/Budget.php?y=$next"];
			}
		}

		// Funds whose planned projects exceed their allotment this year.
		if ($isTreasurer || $isCaptain || $position === 'SK Chairman') {
			$year = (int) date('Y');
			$funds = $position === 'SK Chairman'
				? [['Youth Investment Plan', 7, "SELECT COALESCE(SUM(amount), 0) FROM youth_investment WHERE year = $year", 'Special_Projects/Youth.php?y=' . $year]]
				: [
					['Barangay Development Fund', 1, null, 'bdf'], ['Sangguniang Kabataan Fund', 2, null, 'sk'],
					['Senior Citizen Persons with Disability Fund', 3, null, 'scpd'], ['Barangay Council For the Protection of Children Fund', 4, null, 'bcpc'],
					['Barangay Disaster Risk Reduction Management Fund', 5, null, 'bdrrm'],
					['Youth Investment Plan', 7, "SELECT COALESCE(SUM(amount), 0) FROM youth_investment WHERE year = $year", 'Special_Projects/Youth.php?y=' . $year],
				];
			foreach ($funds as [$name, $noe, $sql, $link]) {
				$allotted = $one("SELECT SUM(noe_amount) FROM finance_fundoperation_noeset WHERE noe_id = $noe AND noe_year = $year");
				if ($allotted === null) {
					continue;
				}
				$planned = (float) $one($sql ?? ("SELECT COALESCE(SUM(amount), 0) FROM annual_project WHERE year = $year AND source = '" . mysqli_real_escape_string($db, $name) . "'"));
				if ($planned > (float) $allotted) {
					$over = number_format($planned - (float) $allotted, 2);
					$alerts[] = ['level' => 'danger', 'text' => "$name is ₱$over over its $year allotment.", 'href' => $sql ? $link : "Special_Projects/Projects.php?y=$year&f=$link"];
				}
			}
		}

		// Business permits not renewed after the January 20 deadline.
		$isWaysAndMeans = $position === 'Barangay Councilor' && function_exists('bmis_committee_canonical') && bmis_committee_canonical($committee) === 'Ways and Means';
		if (($isTreasurer || $isWaysAndMeans) && date('m-d') > '01-20') {
			$y = (int) date('Y');
			$due = (int) $one("SELECT COUNT(*) FROM biz_business b WHERE b.status = 'Active' AND NOT EXISTS (SELECT 1 FROM biz_permit p WHERE p.business_id = b.business_id AND p.year = $y)");
			if ($due > 0) {
				$alerts[] = ['level' => 'warning', 'text' => $plural($due, 'business has', 'businesses have') . " not renewed the $y business permit.", 'href' => 'Business_Registry/index.php?show=due'];
			}
		}

		// Incidents.
		if ($isCaptain || $isPeace) {
			$new = (int) $one("SELECT COUNT(*) FROM ms_incident WHERE date_reported >= NOW() - INTERVAL 3 DAY");
			if ($new > 0) {
				$alerts[] = ['level' => 'info', 'text' => $plural($new, 'new incident') . ' reported in the last 3 days.', 'href' => 'Peace_and_Order/incident.php'];
			}
			// Open cases only (certified cases have left the barangay's hands).
			$old = (int) $one("SELECT COUNT(*) FROM ms_incident WHERE (status IS NULL OR status = 0) AND date_reported < NOW() - INTERVAL 15 DAY");
			if ($old > 0) {
				$alerts[] = ['level' => 'warning', 'text' => $plural($old, 'case has', 'cases have') . ' been open for more than 15 days.', 'href' => 'Peace_and_Order/incident.php'];
			}
			// Lupon hearings today or tomorrow.
			$soon = (int) $one("SELECT COUNT(*) FROM kp_hearing h JOIN ms_incident i ON i.incident_id = h.incident_id
			                    WHERE h.outcome = 'Scheduled' AND DATE(h.hearing_at) BETWEEN CURDATE() AND CURDATE() + INTERVAL 1 DAY");
			if ($soon > 0) {
				$alerts[] = ['level' => 'info', 'text' => $plural($soon, 'Lupon hearing') . ' today or tomorrow.', 'href' => 'Peace_and_Order/hearings.php'];
			}
			// Open cases whose mediation or conciliation has run past 15 days (from the first hearing of that stage).
			$late = (int) $one("SELECT COUNT(*) FROM (SELECT i.incident_id FROM ms_incident i JOIN kp_hearing h ON h.incident_id = i.incident_id
			                    WHERE (i.status IS NULL OR i.status = 0) AND h.stage IN ('Mediation', 'Conciliation')
			                      AND NOT EXISTS (SELECT 1 FROM kp_hearing f WHERE f.incident_id = i.incident_id AND f.stage = h.stage AND f.outcome = 'Failed')
			                      AND NOT EXISTS (SELECT 1 FROM kp_hearing c WHERE c.incident_id = i.incident_id AND c.stage = 'Conciliation' AND h.stage = 'Mediation')
			                    GROUP BY i.incident_id, h.stage HAVING MIN(DATE(h.hearing_at)) < CURDATE() - INTERVAL 15 DAY) t");
			if ($late > 0) {
				$alerts[] = ['level' => 'warning', 'text' => $plural($late, 'Lupon case is', 'Lupon cases are') . ' past the 15 days for mediation or conciliation.', 'href' => 'Peace_and_Order/hearings.php?show=action'];
			}
		}

		// Projects still on-going after their completion date.
		if ($isCaptain) {
			$late = (int) $one("SELECT COUNT(*) FROM annual_project WHERE status <> 'Completed' AND end > '1000-01-01' AND end < CURDATE()");
			if ($late > 0) {
				$latest = (int) $one("SELECT MAX(year) FROM annual_project WHERE status <> 'Completed' AND end > '1000-01-01' AND end < CURDATE()");
				$alerts[] = ['level' => 'warning', 'text' => $plural($late, 'project is', 'projects are') . ' still on-going after the completion date.', 'href' => 'Special_Projects/Projects.php' . ($latest ? "?y=$latest" : '')];
			}
		}

		// Health: medicines and expected deliveries.
		if ($position === 'Barangay Health Worker') {
			$expired = (int) $one("SELECT COUNT(*) FROM inventory_drugs WHERE drug_Expiration_Date < CURDATE()");
			if ($expired > 0) {
				$alerts[] = ['level' => 'danger', 'text' => $plural($expired, 'medicine has', 'medicines have') . ' expired.', 'href' => 'Health_and_Sanitation/Medicines.php'];
			}
			$soon = (int) $one("SELECT COUNT(*) FROM inventory_drugs WHERE drug_Expiration_Date BETWEEN CURDATE() AND CURDATE() + INTERVAL 30 DAY");
			if ($soon > 0) {
				$alerts[] = ['level' => 'warning', 'text' => $plural($soon, 'medicine expires', 'medicines expire') . ' within 30 days.', 'href' => 'Health_and_Sanitation/Medicines.php'];
			}
			$low = (int) $one("SELECT COUNT(*) FROM inventory_drugs WHERE drug_Qnty <= 10");
			if ($low > 0) {
				$alerts[] = ['level' => 'warning', 'text' => $plural($low, 'medicine is', 'medicines are') . ' low on stock (10 or fewer).', 'href' => 'Health_and_Sanitation/Medicines.php'];
			}
			$due = (int) $one("SELECT COUNT(*) FROM resident_pregnant WHERE preg_Labor BETWEEN CURDATE() AND CURDATE() + INTERVAL 14 DAY");
			if ($due > 0) {
				$alerts[] = ['level' => 'info', 'text' => $plural($due, 'expected delivery', 'expected deliveries') . ' within the next 14 days.', 'href' => 'Health_and_Sanitation/Records.php?tab=pregnancies'];
			}
		}

		// Most urgent first.
		$rank = ['danger' => 0, 'warning' => 1, 'info' => 2];
		usort($alerts, function ($a, $b) use ($rank) {
			return $rank[$a['level']] <=> $rank[$b['level']];
		});
		return $alerts;
	}
}
