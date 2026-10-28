<?php
// Sidebar definition and role visibility for the app shell.
// Every href is a path from the project root. To add or rename a page in the
// sidebar, edit bmis_nav_modules(); to change who sees a module, edit
// bmis_role_module_keys() (carried over from the old modules.php).

if (!function_exists('bmis_nav_modules')) {

	function bmis_nav_modules() {
		$item = function ($label, $href, $group = null) {
			return ['label' => $label, 'href' => $href, 'group' => $group];
		};
		return [
			['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'speedometer2', 'href' => 'Resident_Profiling/Dash/pages/index.php', 'items' => []],
			['key' => 'account', 'label' => 'Account', 'icon' => 'person-gear', 'href' => 'account.php', 'items' => [
				$item('Accounts', 'account.php'),
				// Only the Secretary had this link in the old modules.php.
				$item('Account settings', 'admin.php') + ['positions' => ['Barangay Secretary']],
			]],
			['key' => 'residents', 'label' => 'Residents', 'icon' => 'people', 'href' => 'Resident_Profiling/resident.php', 'items' => [
				$item('Residents list', 'Resident_Profiling/resident.php'),
			]],
			['key' => 'clearance', 'label' => 'Clearance & Forms', 'icon' => 'file-earmark-check', 'href' => 'Clearance_and_Forms/index.php', 'items' => [
				$item('Issue clearance', 'Clearance_and_Forms/index.php'),
				$item('Release logs', 'Clearance_and_Forms/filter.php'),
				$item('Barangay address', 'Clearance_and_Forms/setter.php', 'Settings'),
				$item('Logos', 'Clearance_and_Forms/inputLogo.php', 'Settings'),
			]],
			['key' => 'peace', 'label' => 'Peace & Order', 'icon' => 'shield-check', 'href' => 'Peace_and_Order/incident.php', 'items' => [
				$item('Incidents', 'Peace_and_Order/incident.php'),
				$item('File blotter', 'Peace_and_Order/fileblotter.php'),
				$item('New incident report', 'Peace_and_Order/add_blotter.php'),
				$item('Blotter cases', 'Peace_and_Order/view.php'),
			]],
			['key' => 'finance', 'label' => 'Finance', 'icon' => 'cash-coin', 'href' => 'Finance/printButton.php', 'items' => [
				$item('Collections', 'Finance/Collection.php'),
				$item('Disbursements', 'Finance/DIsbursement.php'),
				$item('Income', 'Finance/IncomeFundOperation.php', 'Fund operations'),
				$item('Personal services', 'Finance/ServiceFundOperation.php', 'Fund operations'),
				$item('MOOE', 'Finance/MOOEFundOperation.php', 'Fund operations'),
				$item('NOE', 'Finance/NOEFundOperation.php', 'Fund operations'),
				$item('Income budget', 'Finance/IncomeFundOperationSet.php', 'Budget set-up'),
				$item('Personal services budget', 'Finance/ServiceFundOperationSet.php', 'Budget set-up'),
				$item('MOOE budget', 'Finance/MOOEFundOperationSet.php', 'Budget set-up'),
				$item('NOE budget', 'Finance/NOEFundOperationSet.php', 'Budget set-up'),
				$item('Print reports', 'Finance/printButton.php'),
				$item('Clearance types', 'Finance/ClearanceType.php', 'Settings'),
				$item('Clearance prices', 'Finance/ClearanceSetPrice.php', 'Settings'),
				$item('Clearance purposes & amounts', 'Finance/ViewClearancePurposeAmount.php', 'Settings'),
			]],
			['key' => 'health', 'label' => 'Health & Sanitation', 'icon' => 'heart-pulse', 'href' => 'Health_and_Sanitation/index.php', 'items' => [
				$item('Drug distribution', 'Health_and_Sanitation/distribute.php', 'Records'),
				$item('Vaccination', 'Health_and_Sanitation/vaccine.php', 'Records'),
				$item('Newborn', 'Health_and_Sanitation/birth.php', 'Records'),
				$item('Pregnant', 'Health_and_Sanitation/pregnant.php', 'Records'),
				$item('Death', 'Health_and_Sanitation/death.php', 'Records'),
				$item('Drug inventory', 'Health_and_Sanitation/view.php', 'Add records'),
				$item('Add drug distribution', 'Health_and_Sanitation/viewdrugrelease.php', 'Add records'),
				$item('Add vaccination', 'Health_and_Sanitation/viewvac.php', 'Add records'),
				$item('Add newborn', 'Health_and_Sanitation/viewbirth.php', 'Add records'),
				$item('Add pregnant record', 'Health_and_Sanitation/viewpregnant.php', 'Add records'),
				$item('Add death record', 'Health_and_Sanitation/viewdeath.php', 'Add records'),
			]],
			['key' => 'projects', 'label' => 'Special Projects', 'icon' => 'kanban', 'href' => 'Special_Projects/index.php', 'items' => [
				$item('All projects', 'Special_Projects/viewbrgy.php'),
				$item('Annual barangay funds', 'Special_Projects/view.php', 'Funds'),
				$item('Barangay funds', 'Special_Projects/viewbdf.php', 'Funds'),
				$item('BDRRMC funds', 'Special_Projects/viewbdrrmc.php', 'Funds'),
				$item('BCPC funds', 'Special_Projects/viewBCPC.php', 'Funds'),
				$item('SCPD funds', 'Special_Projects/viewsenior.php', 'Funds'),
				$item('SK funds', 'Special_Projects/view_sk.php', 'Funds'),
				$item('Youth plan', 'Special_Projects/viewsk.php', 'Youth'),
				$item('Youth funds', 'Special_Projects/viewsk2.php', 'Youth'),
				$item('Procurement plan', 'Special_Projects/AnnualProcurementPlan.php'),
				$item('Add annual fund', 'Special_Projects/insert_annual.php', 'Add'),
				$item('Add youth program', 'Special_Projects/insert_youth.php', 'Add'),
				$item('Add procurement item', 'Special_Projects/insert_procurement.php', 'Add'),
			]],
			['key' => 'announcements', 'label' => 'Announcements', 'icon' => 'megaphone', 'href' => 'Communication/index.php', 'items' => [
				$item('Announcements', 'Communication/index.php'),
				$item('Add announcement', 'Communication/add.php'),
				$item('SMS log', 'Communication/sms_log.php'),
				$item('Categories', 'Communication/category_option.php'),
			]],
			['key' => 'officials', 'label' => 'Barangay Officials', 'icon' => 'person-badge', 'href' => 'Barangay_Officials/index.php', 'items' => [
				$item('Officials', 'Barangay_Officials/chart.php'),
				$item('Add official', 'Barangay_Officials/add.php'),
			]],
			['key' => 'reports', 'label' => 'Reports', 'icon' => 'file-earmark-bar-graph', 'href' => 'Report/viewreport.php', 'items' => []],
		];
	}

	function bmis_role_module_keys($position, $committee) {
		$councilBase = ['dashboard', 'account', 'residents', 'clearance', 'finance', 'projects', 'announcements', 'officials'];
		switch ($position) {
			case 'Barangay Secretary':
				return ['dashboard', 'account', 'residents', 'clearance', 'peace', 'finance', 'health', 'projects', 'announcements', 'officials', 'reports'];
			case 'Barangay Captain':
				return ['dashboard', 'account', 'residents', 'clearance', 'peace', 'finance', 'health', 'projects', 'announcements', 'officials'];
			case 'Barangay Councilor':
				switch ($committee) {
					case 'Peace and Order':
						return ['dashboard', 'account', 'residents', 'clearance', 'peace', 'finance', 'projects', 'announcements', 'officials'];
					case 'Health,Education & Sport':
						return ['dashboard', 'account', 'residents', 'clearance', 'finance', 'health', 'projects', 'announcements', 'officials'];
					case 'Agriculture':
					case 'Ways and Means':
					case 'Budget & Appropriation':
					case 'Infrastructure':
					case 'Clean and Green':
						return $councilBase;
				}
				// Other committee names had no menu in modules.php (only Logout).
				return [];
			case 'Barangay Health Worker':
				return ['dashboard', 'account', 'residents', 'health', 'announcements', 'officials'];
			case 'Barangay Treasurer':
				return ['dashboard', 'account', 'finance', 'projects', 'announcements', 'officials', 'reports'];
			case 'SK Chairman':
				return ['account', 'projects', 'announcements', 'officials'];
		}
		return [];
	}

	function bmis_nav_for_session(array $session) {
		$position = $session['position'] ?? '';
		$keys = bmis_role_module_keys($position, $session['committee'] ?? '');
		$modules = [];
		foreach (bmis_nav_modules() as $m) {
			if (!in_array($m['key'], $keys, true)) {
				continue;
			}
			// Items with 'positions' are shown only to those positions.
			$m['items'] = array_values(array_filter($m['items'], function ($item) use ($position) {
				return !isset($item['positions']) || in_array($position, $item['positions'], true);
			}));
			$modules[] = $m;
		}
		return $modules;
	}

	// First page after login: Dashboard, else Announcements, else the first visible module.
	function bmis_landing_href(array $session) {
		$modules = [];
		foreach (bmis_nav_for_session($session) as $m) {
			$modules[$m['key']] = $m['href'];
		}
		return $modules['dashboard'] ?? $modules['announcements'] ?? reset($modules) ?: 'account.php';
	}

	function bmis_nav_normalize($path) {
		return strtolower(ltrim(str_replace('\\', '/', $path), '/'));
	}

	function bmis_nav_find($path) {
		$path = bmis_nav_normalize($path);
		foreach (bmis_nav_modules() as $m) {
			foreach ($m['items'] as $item) {
				if (bmis_nav_normalize($item['href']) === $path) {
					return ['module' => $m, 'item' => $item];
				}
			}
			if (bmis_nav_normalize($m['href']) === $path) {
				return ['module' => $m, 'item' => null];
			}
		}
		foreach (bmis_nav_modules() as $m) {
			$folder = dirname(bmis_nav_normalize($m['href']));
			if ($folder !== '.' && strpos($path, $folder . '/') === 0) {
				return ['module' => $m, 'item' => null];
			}
		}
		return null;
	}
}
