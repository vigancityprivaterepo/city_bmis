<?php
// Sidebar definition and role visibility for the app shell.
// Every href is a path from the project root. To add or rename a page in the
// sidebar, edit bmis_nav_modules(); to change who sees a module, edit
// bmis_role_module_keys() (carried over from the old modules.php).

if (!function_exists('bmis_nav_modules')) {

	function bmis_nav_modules() {
		// $sections: the parts of one page, label => query string ('' = the page as it opens).
		// They show under the item while that page is open (see layout/shell.php).
		$item = function ($label, $href, $group = null, $sections = []) {
			$list = [];
			foreach ($sections as $sectionLabel => $query) {
				parse_str($query, $params);
				$list[] = ['label' => $sectionLabel, 'query' => $params];
			}
			return ['label' => $label, 'href' => $href, 'group' => $group, 'sections' => $list];
		};
		return [
			['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'speedometer2', 'href' => 'Resident_Profiling/Dash/pages/index.php', 'items' => []],
			['key' => 'account', 'label' => 'Account', 'icon' => 'person-gear', 'href' => 'account.php', 'items' => [
				$item('Accounts', 'account.php'),
			]],
			['key' => 'residents', 'label' => 'Residents', 'icon' => 'people', 'href' => 'Resident_Profiling/resident.php', 'items' => [
				$item('Residents list', 'Resident_Profiling/resident.php'),
				$item('Households', 'Resident_Profiling/households.php'),
			]],
			['key' => 'clearance', 'label' => 'Clearance & Forms', 'icon' => 'file-earmark-check', 'href' => 'Clearance_and_Forms/index.php', 'items' => [
				$item('Issue clearance', 'Clearance_and_Forms/index.php'),
				$item('Community tax (CTC)', 'Clearance_and_Forms/ctc.php'),
				$item('Release logs', 'Clearance_and_Forms/filter.php'),
				$item('Clearance report', 'Clearance_and_Forms/Report.php'),
				$item('Barangay address', 'Clearance_and_Forms/setter.php', 'Settings'),
				$item('OR & CTC numbering', 'Clearance_and_Forms/ORSettings.php', 'Settings'),
				$item('Logos', 'Clearance_and_Forms/inputLogo.php', 'Settings'),
			]],
			['key' => 'peace', 'label' => 'Peace & Order', 'icon' => 'shield-check', 'href' => 'Peace_and_Order/incident.php', 'items' => [
				$item('Incidents', 'Peace_and_Order/incident.php', null, [
					'All cases' => '', 'Open' => 'show=open', 'Settled' => 'show=settled', 'Certified to court' => 'show=certified',
				]),
				$item('New incident report', 'Peace_and_Order/add_blotter.php'),
				$item('Lupon hearings', 'Peace_and_Order/hearings.php', null, [
					'Upcoming' => '', 'Cases needing action' => 'show=action', 'Past hearings' => 'show=past',
				]) + ['also' => ['Peace_and_Order/case.php']],
			]],
			['key' => 'finance', 'label' => 'Finance', 'icon' => 'cash-coin', 'href' => 'Finance/Transactions.php', 'items' => [
				$item('Transactions', 'Finance/Transactions.php', null, [
					'All transactions' => '', 'Collections' => 'kind=collection', 'Disbursements' => 'kind=disbursement',
				]),
				$item('Budget', 'Finance/Budget.php', null, [
					'Summary' => '', 'Income' => 'cat=income', 'Personal Services' => 'cat=ps',
					'Maintenance and Other Operating Expenses (MOOE)' => 'cat=mooe', 'Non-Office Expenditures (NOE)' => 'cat=noe',
				]),
				$item('Print reports', 'Finance/Reports.php'),
				$item('Clearance types & amounts', 'Finance/ClearanceSettings.php', 'Settings'),
			]],
			['key' => 'health', 'label' => 'Health & Sanitation', 'icon' => 'heart-pulse', 'href' => 'Health_and_Sanitation/Records.php', 'items' => [
				$item('Records', 'Health_and_Sanitation/Records.php', null, [
					'Medicine given' => '', 'Vaccinations' => 'tab=vaccinations', 'Pregnancies' => 'tab=pregnancies',
					'Deaths' => 'tab=deaths', 'Newborns' => 'tab=newborns',
				]),
				$item('Medicines', 'Health_and_Sanitation/Medicines.php'),
			]],
			['key' => 'projects', 'label' => 'Special Projects', 'icon' => 'kanban', 'href' => 'Special_Projects/Projects.php', 'items' => [
				$item('Projects', 'Special_Projects/Projects.php', null, [
					'All funds' => '', 'Development Fund' => 'f=bdf', 'SK Fund' => 'f=sk', 'Senior Citizen & PWD' => 'f=scpd',
					'BCPC Fund' => 'f=bcpc', 'BDRRM Fund' => 'f=bdrrm',
				]),
				$item('Youth plan', 'Special_Projects/Youth.php'),
				$item('Procurement plan', 'Special_Projects/Procurement.php'),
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
			['key' => 'legislation', 'label' => 'Ordinances & Resolutions', 'icon' => 'journal-text', 'href' => 'Legislation/index.php', 'items' => [
				$item('Ordinances & resolutions', 'Legislation/index.php', null, [
					'All measures' => '', 'Ordinances' => 'kind=ordinance', 'Resolutions' => 'kind=resolution',
				]),
				$item('Sessions & minutes', 'Legislation/sessions.php'),
			]],
			['key' => 'disaster', 'label' => 'Disaster Response', 'icon' => 'life-preserver', 'href' => 'Disaster_Response/events.php', 'items' => [
				$item('Events', 'Disaster_Response/events.php') + ['also' => ['Disaster_Response/event.php']],
				$item('Vulnerable residents', 'Disaster_Response/vulnerable.php'),
				$item('Evacuation centers', 'Disaster_Response/centers.php', 'Settings'),
			]],
			['key' => 'business', 'label' => 'Business Registry', 'icon' => 'shop', 'href' => 'Business_Registry/index.php', 'items' => [
				$item('Businesses', 'Business_Registry/index.php', null, [
					'Active' => '', 'Due for renewal' => 'show=due', 'Closed' => 'show=closed', 'All' => 'show=all',
				]),
			]],
			['key' => 'reports', 'label' => 'Reports', 'icon' => 'file-earmark-bar-graph', 'href' => 'Report/viewreport.php', 'items' => []],
		];
	}

	// Standing committees of the Sangguniang Barangay, as offered when the Secretary
	// sets up a councilor's account.
	function bmis_committees() {
		return ['Peace and Order', 'Health and Sanitation', 'Education', 'Sports and Youth', 'Agriculture',
			'Infrastructure', 'Clean and Green', 'Ways and Means', 'Budget & Appropriation'];
	}

	// The standard name for a committee as stored on an account. Names used before the
	// list above (or typed differently) count as their standard committee, so those
	// accounts keep working without being edited. Unknown names stay as they are.
	function bmis_committee_canonical($committee) {
		$aliases = [
			'health,education & sport' => 'Health and Sanitation',
			'health' => 'Health and Sanitation',
			'sports' => 'Sports and Youth',
			'sport' => 'Sports and Youth',
			'youth' => 'Sports and Youth',
			'finance' => 'Budget & Appropriation',
			'appropriations' => 'Budget & Appropriation',
			'budget and appropriation' => 'Budget & Appropriation',
			'environment' => 'Clean and Green',
		];
		$key = strtolower(trim((string) $committee));
		foreach (bmis_committees() as $c) {
			if (strtolower($c) === $key) {
				return $c;
			}
		}
		return $aliases[$key] ?? trim((string) $committee);
	}

	function bmis_role_module_keys($position, $committee) {
		$councilBase = ['dashboard', 'account', 'residents', 'clearance', 'finance', 'projects', 'announcements', 'officials', 'legislation', 'disaster'];
		$committee = bmis_committee_canonical($committee);
		switch ($position) {
			case 'Barangay Secretary':
				return ['dashboard', 'account', 'residents', 'clearance', 'peace', 'finance', 'health', 'projects', 'announcements', 'officials', 'legislation', 'disaster', 'business', 'reports'];
			case 'Barangay Captain':
				return ['dashboard', 'account', 'residents', 'clearance', 'peace', 'finance', 'health', 'projects', 'announcements', 'officials', 'legislation', 'disaster', 'business'];
			case 'Barangay Councilor':
				switch ($committee) {
					case 'Peace and Order':
						return ['dashboard', 'account', 'residents', 'clearance', 'peace', 'finance', 'projects', 'announcements', 'officials', 'legislation', 'disaster'];
					case 'Health and Sanitation':
						return ['dashboard', 'account', 'residents', 'clearance', 'finance', 'health', 'projects', 'announcements', 'officials', 'legislation', 'disaster'];
					case 'Ways and Means':
						// Ways and Means looks after the barangay's revenue, business permits included.
						return array_merge($councilBase, ['business']);
					case 'Education':
					case 'Sports and Youth':
					case 'Agriculture':
					case 'Budget & Appropriation':
					case 'Infrastructure':
					case 'Clean and Green':
						return $councilBase;
				}
				// Other committee names had no menu in modules.php (only Logout).
				return [];
			case 'Barangay Health Worker':
				return ['dashboard', 'account', 'residents', 'health', 'announcements', 'officials', 'disaster'];
			case 'Barangay Treasurer':
				return ['dashboard', 'account', 'finance', 'projects', 'announcements', 'officials', 'business', 'reports'];
			case 'SK Chairman':
				return ['account', 'projects', 'announcements', 'officials', 'legislation'];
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

	// Index of the item's section that matches $query (the request's GET values):
	// the one whose values all match, else the plain one ('' query), else null.
	function bmis_nav_section_index(array $item, array $query) {
		$plain = null;
		foreach ($item['sections'] ?? [] as $i => $s) {
			if (!$s['query']) {
				$plain = $i;
				continue;
			}
			$match = true;
			foreach ($s['query'] as $k => $v) {
				if ((string) ($query[$k] ?? '') !== (string) $v) {
					$match = false;
				}
			}
			if ($match) {
				return $i;
			}
		}
		return $plain;
	}

	// Link to one section, keeping the page's other GET values (year, month, search).
	function bmis_nav_section_href(array $item, array $section, array $query) {
		foreach ($item['sections'] as $s) {
			foreach (array_keys($s['query']) as $k) {
				unset($query[$k]);
			}
		}
		$query = $section['query'] + $query;
		return $item['href'] . ($query ? '?' . http_build_query($query) : '');
	}

	function bmis_nav_normalize($path) {
		return strtolower(ltrim(str_replace('\\', '/', $path), '/'));
	}

	function bmis_nav_find($path) {
		$path = bmis_nav_normalize($path);
		foreach (bmis_nav_modules() as $m) {
			foreach ($m['items'] as $item) {
				// 'also': pages opened from this item (e.g. one event) that should mark it current.
				$also = array_map('bmis_nav_normalize', $item['also'] ?? []);
				if (bmis_nav_normalize($item['href']) === $path || in_array($path, $also, true)) {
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
