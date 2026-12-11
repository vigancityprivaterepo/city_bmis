<?php
// Renders the app shell (sidebar, top bar, breadcrumb, footer) around a page body.
// Pure function: everything it needs comes in through $page (see bmis_render_shell).

require_once __DIR__ . '/nav.php';

if (!function_exists('bmis_render_shell')) {

	// Last-modified time of a project file, used as ?v= so browsers fetch
	// stylesheets again after they change instead of using a stale cache.
	function bmis_asset_version($path) {
		$file = dirname(__DIR__) . '/' . $path;
		return is_file($file) ? filemtime($file) : 0;
	}

	// Sidebar and top-bar icons are Font Awesome Free (solid), as in VUCRMS. nav.php keeps
	// its Bootstrap Icons names; this maps each to the Font Awesome icon drawn for it.
	function bmis_fa($bi) {
		static $map = [
			'cash-coin' => 'coins', 'cloud-lightning-rain' => 'cloud-showers-heavy',
			'file-earmark-bar-graph' => 'chart-column', 'file-earmark-check' => 'file-circle-check',
			'hammer' => 'hammer', 'heart-pulse' => 'heart-pulse', 'house-door' => 'house',
			'journal-text' => 'book', 'megaphone' => 'bullhorn', 'people' => 'users',
			'person-badge' => 'id-badge', 'person-gear' => 'user-gear', 'shield-check' => 'shield-halved',
			'shop' => 'store', 'exclamation-octagon' => 'circle-exclamation',
			'exclamation-triangle' => 'triangle-exclamation', 'info-circle' => 'circle-info',
		];
		$name = $map[$bi] ?? $bi;
		return '<i class="bmis-ico fa-solid fa-' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '" aria-hidden="true"></i>';
	}

	function bmis_e($s) {
		return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
	}

	/**
	 * $page keys: title, body (HTML), head (extra <head> HTML), path (from project root),
	 * session (array), base (URL path to project root ending in /), logo_src (?string),
	 * office (optional ['brgy' => ..., 'place' => ...]: the barangay heading every page),
	 * alerts (optional list of ['level', 'text', 'href'] from layout/alerts.php, for the bell).
	 */
	function bmis_render_shell(array $page) {
		$base = $page['base'];
		$session = $page['session'];
		$current = bmis_nav_find($page['path']);
		$currentModule = $current['module']['key'] ?? null;
		$currentItem = $current['item']['href'] ?? null;
		$query = $page['query'] ?? $_GET;
		$isCurrentPath = function ($href) use ($page) {
			return bmis_nav_normalize($href) === bmis_nav_normalize($page['path']);
		};

		$nav = '';
		foreach (bmis_nav_for_session($session) as $m) {
			$active = $m['key'] === $currentModule;
			$moduleCurrent = $active && $currentItem === null && $isCurrentPath($m['href']);
			$link = '<a class="bmis-nav-module' . ($active ? ' is-active' : '') . '" href="' . bmis_e($base . $m['href']) . '"'
				. ($moduleCurrent ? ' aria-current="page"' : '') . '>'
				. bmis_fa($m['icon']) . '<span>' . bmis_e($m['label']) . '</span></a>';
			if (!$m['items']) {
				$nav .= $link;
				continue;
			}
			$nav .= '<details class="bmis-nav-section"' . ($active ? ' open' : '') . '><summary>' . $link . '</summary><div class="bmis-nav-items">';
			$group = null;
			foreach ($m['items'] as $item) {
				if ($item['group'] !== $group) {
					$group = $item['group'];
					if ($group !== null) {
						$nav .= '<div class="bmis-nav-group">' . bmis_e($group) . '</div>';
					}
				}
				$on = $active && $currentItem !== null && bmis_nav_normalize($item['href']) === bmis_nav_normalize($currentItem);
				// A page opened from the item (its 'also' pages) shows the sections but none is current.
				$sectionAt = $on && !empty($item['sections']) && $isCurrentPath($item['href']) ? bmis_nav_section_index($item, $query) : null;
				$nav .= '<a class="bmis-nav-item' . ($on ? ' is-active' : '') . '" href="' . bmis_e($base . $item['href']) . '"'
					. ($on && $sectionAt === null ? ' aria-current="page"' : '') . '>' . bmis_e($item['label']) . '</a>';
				// The parts of the open page, one level further in.
				if ($on && !empty($item['sections'])) {
					$nav .= '<div class="bmis-nav-sections">';
					foreach ($item['sections'] as $i => $s) {
						$here = $i === $sectionAt;
						$nav .= '<a class="bmis-nav-subitem' . ($here ? ' is-active' : '') . '" href="' . bmis_e($base . bmis_nav_section_href($item, $s, $query)) . '"'
							. ($here ? ' aria-current="page"' : '') . '>' . bmis_e($s['label']) . '</a>';
					}
					$nav .= '</div>';
				}
			}
			$nav .= '</div></details>';
		}

		$crumbs = '';
		if ($current) {
			$crumbs .= '<a href="' . bmis_e($base . $current['module']['href']) . '">' . bmis_e($current['module']['label']) . '</a>';
			if ($current['item'] !== null) {
				$sectionAt = !empty($current['item']['sections']) ? bmis_nav_section_index($current['item'], $query) : null;
				$section = $sectionAt !== null ? $current['item']['sections'][$sectionAt] : null;
				if ($section && $section['query']) {
					$crumbs .= '<span class="bmis-crumb-sep" aria-hidden="true">›</span><a href="' . bmis_e($base . $current['item']['href']) . '">' . bmis_e($current['item']['label']) . '</a>'
						. '<span class="bmis-crumb-sep" aria-hidden="true">›</span><span>' . bmis_e($section['label']) . '</span>';
				} else {
					$crumbs .= '<span class="bmis-crumb-sep" aria-hidden="true">›</span><span>' . bmis_e($current['item']['label']) . '</span>';
				}
			}
		}

		// A page's main buttons (e.g. "Add business") go beside its title: the page marks
		// them with <div class="bmis-page-actions"> (buttons and links only, no nested div).
		$body = $page['body'];
		$actions = '';
		if (preg_match('#<div class="bmis-page-actions">.*?</div>#s', $body, $m)) {
			$actions = $m[0];
			$body = str_replace($m[0], '', $body);
		}

		$title = trim((string) $page['title']);
		if ($title === '' && $current) {
			$title = $current['item']['label'] ?? $current['module']['label'];
		}
		$logo = $page['logo_src']
			? '<img class="bmis-brand-logo" src="' . bmis_e($page['logo_src']) . '" alt="">'
			: '<span class="bmis-brand-dot" aria-hidden="true"></span>';
		// The barangay is named once, under BMIS in the sidebar.
		$office = $page['office'] ?? null;
		$brgy = $office && $office['brgy'] !== '' ? 'Barangay ' . $office['brgy'] : '';
		$brandSub = $brgy !== '' ? '<span class="bmis-brand-sub">' . bmis_e($brgy) . '</span>' : '';
		// Notification bell: count plus a list of things needing attention, each linking to
		// the page that resolves it.
		$alerts = $page['alerts'] ?? [];
		$count = count($alerts);
		$items = '';
		foreach ($alerts as $a) {
			$icon = ['danger' => 'exclamation-octagon', 'warning' => 'exclamation-triangle', 'info' => 'info-circle'][$a['level']] ?? 'info-circle';
			$items .= '<li><a class="bmis-alert bmis-alert-' . bmis_e($a['level']) . '" href="' . bmis_e($base . $a['href']) . '">' . bmis_fa($icon) . '<span>' . bmis_e($a['text']) . '</span></a></li>';
		}
		$bell = '<div class="bmis-alerts">'
			. '<button type="button" class="bmis-alerts-toggle" aria-expanded="false" aria-controls="bmis-alerts-panel" aria-label="' . ($count ? $count . ' ' . ($count === 1 ? 'notification' : 'notifications') : 'No notifications') . '">'
			. bmis_fa('bell') . ($count ? '<span class="bmis-alerts-count" aria-hidden="true">' . $count . '</span>' : '') . '</button>'
			. '<div class="bmis-alerts-panel" id="bmis-alerts-panel" hidden><p class="bmis-alerts-head">Needs your attention</p>'
			. ($count ? '<ul>' . $items . '</ul>' : '<p class="bmis-alerts-empty">Nothing needs your attention right now.</p>') . '</div></div>';

		return '<!DOCTYPE html>
<html lang="en" class="bmis-html">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>' . bmis_e($title !== '' ? $title . ' · BMIS' : 'BMIS') . '</title>
<link rel="stylesheet" href="' . bmis_e($base) . 'assets/vendor/bootstrap-icons/bootstrap-icons.min.css">
<link rel="stylesheet" href="' . bmis_e($base) . 'assets/vendor/fontawesome/css/fontawesome.min.css">
<link rel="stylesheet" href="' . bmis_e($base) . 'assets/vendor/fontawesome/css/solid.min.css">
<link rel="stylesheet" href="' . bmis_e($base) . 'assets/css/bmis-shell.css?v=' . bmis_asset_version('assets/css/bmis-shell.css') . '">
' . $page['head'] . '
<link rel="stylesheet" href="' . bmis_e($base) . 'assets/css/bmis-vucrms.css?v=' . bmis_asset_version('assets/css/bmis-vucrms.css') . '">
</head>
<body class="bmis-shell">
<script>
// Before the first paint, so a collapsed sidebar does not flash open on every page.
try { if (localStorage.getItem("bmis-sidebar") === "mini") document.body.classList.add("bmis-mini"); } catch (e) {}
</script>
<aside id="bmis-sidebar" aria-label="Main menu">
<button type="button" class="bmis-menu-close" aria-label="Close menu">' . bmis_fa('xmark') . '</button>
<a class="bmis-brand" href="' . bmis_e($base) . 'home.php">' . $logo . '<span class="bmis-brand-text"><span class="bmis-brand-name">BMIS</span>' . $brandSub . '</span></a>
<nav class="bmis-nav">' . $nav . '</nav>
</aside>
<div class="bmis-backdrop" hidden></div>
<div class="bmis-frame">
<header id="bmis-topbar">
<button type="button" class="bmis-menu-toggle" aria-label="Menu" aria-controls="bmis-sidebar" aria-expanded="true">' . bmis_fa('bars') . '</button>
<nav id="bmis-breadcrumb" aria-label="Breadcrumb">' . $crumbs . '</nav>
<div class="bmis-user">' . $bell . '<span class="bmis-user-name">' . bmis_e($session['fullname'] ?? '') . '</span>'
			. '<span class="bmis-user-role">' . bmis_e($session['position'] ?? '') . '</span>'
			. '<a class="bmis-logout" href="' . bmis_e($base) . 'accountlogout.php">' . bmis_fa('right-from-bracket') . '<span>Logout</span></a></div>
</header>
<main id="bmis-content">
<header class="bmis-page-head"><div class="bmis-page-heading"><h1 class="bmis-page-title">' . bmis_e($title) . '</h1></div>' . $actions . '</header>
' . $body . '
</main>
<footer id="bmis-footer">Copyright © 2026 - All Rights Reserved | Management Information System Vigan</footer>
</div>
<script>
// Hamburger button, as in VUCRMS (AdminLTE pushmenu). Wide screens: it shrinks the
// sidebar to its icons and back, remembered in this browser; pointing at the icon bar
// slides the full menu out over the page. Narrow screens: the sidebar slides in.
(function () {
	var body = document.body;
	var toggle = document.querySelector(".bmis-menu-toggle");
	var backdrop = document.querySelector(".bmis-backdrop");
	var narrow = window.matchMedia("(max-width: 900px)");
	function label() {
		var open = narrow.matches ? body.classList.contains("bmis-menu-open") : !body.classList.contains("bmis-mini");
		toggle.setAttribute("aria-expanded", open ? "true" : "false");
		toggle.setAttribute("aria-label", narrow.matches ? (open ? "Close menu" : "Open menu") : (open ? "Collapse the sidebar" : "Expand the sidebar"));
	}
	function setOpen(open) {
		body.classList.toggle("bmis-menu-open", open);
		backdrop.hidden = !open;
		label();
		if (open) document.querySelector("#bmis-sidebar .bmis-menu-close").focus(); else toggle.focus();
	}
	function setMini(mini) {
		body.classList.toggle("bmis-mini", mini);
		try { localStorage.setItem("bmis-sidebar", mini ? "mini" : "full"); } catch (e) {}
		label();
	}
	label();
	if (narrow.addEventListener) narrow.addEventListener("change", label);
	toggle.addEventListener("click", function () {
		if (narrow.matches) setOpen(true); else setMini(!body.classList.contains("bmis-mini"));
	});
	document.querySelector(".bmis-menu-close").addEventListener("click", function () { setOpen(false); });
	backdrop.addEventListener("click", function () { setOpen(false); });
	document.addEventListener("keydown", function (ev) {
		if (ev.key === "Escape" && body.classList.contains("bmis-menu-open")) setOpen(false);
	});
})();

// Notification bell: opens a list; closes with Escape or a click elsewhere.
(function () {
	var toggle = document.querySelector(".bmis-alerts-toggle");
	if (!toggle) return;
	var panel = document.getElementById("bmis-alerts-panel");
	function setOpen(open) {
		panel.hidden = !open;
		toggle.setAttribute("aria-expanded", open ? "true" : "false");
		if (open) { var first = panel.querySelector("a"); if (first) first.focus(); }
	}
	toggle.addEventListener("click", function (ev) { ev.stopPropagation(); setOpen(panel.hidden); });
	document.addEventListener("click", function (ev) { if (!panel.hidden && !panel.contains(ev.target)) setOpen(false); });
	document.addEventListener("keydown", function (ev) {
		if (ev.key === "Escape" && !panel.hidden) { setOpen(false); toggle.focus(); }
	});
})();

// Clicking a module slides its submodules open and closes the module open before it,
// so one module is open at a time. The current module starts open. Nothing opens on hover.
(function () {
	var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
	var sections = document.querySelectorAll("#bmis-sidebar details.bmis-nav-section");

	function slide(section, open) {
		var items = section.querySelector(".bmis-nav-items");
		if (section.bmisAnim) section.bmisAnim.cancel();
		section.bmisClosing = !open;
		section.classList.toggle("is-closing", !open);
		if (reduceMotion.matches || !items.animate) {
			section.open = open;
			section.bmisClosing = false;
			section.classList.remove("is-closing");
			return;
		}
		section.open = true;
		var height = items.scrollHeight + "px";
		var frames = [{ height: "0px", opacity: 0 }, { height: height, opacity: 1 }];
		var anim = items.animate(open ? frames : frames.slice().reverse(), { duration: 220, easing: "cubic-bezier(.2, .7, .3, 1)" });
		section.bmisAnim = anim;
		anim.onfinish = function () {
			section.bmisAnim = null;
			if (!open) section.open = false;
			section.bmisClosing = false;
			section.classList.remove("is-closing");
		};
	}

	sections.forEach(function (section) {
		// The slide replaces the built-in toggle of the summary (keyboard Enter/Space included).
		// Ctrl/Shift/Cmd-click still opens the page of the module (e.g. in a new tab).
		section.querySelector("summary").addEventListener("click", function (ev) {
			if (ev.ctrlKey || ev.metaKey || ev.shiftKey) return;
			ev.preventDefault();
			var open = !section.open || section.bmisClosing;
			if (open) {
				sections.forEach(function (other) {
					if (other !== section && other.open && !other.bmisClosing) slide(other, false);
				});
			}
			slide(section, open);
		});
	});
})();
</script>
</body>
</html>';
	}
}
