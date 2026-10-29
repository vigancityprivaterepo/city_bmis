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

	function bmis_e($s) {
		return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
	}

	/**
	 * $page keys: title, body (HTML), head (extra <head> HTML), path (from project root),
	 * session (array), base (URL path to project root ending in /), logo_src (?string).
	 */
	function bmis_render_shell(array $page) {
		$base = $page['base'];
		$session = $page['session'];
		$current = bmis_nav_find($page['path']);
		$currentModule = $current['module']['key'] ?? null;
		$currentItem = $current['item']['href'] ?? null;
		$isCurrentPath = function ($href) use ($page) {
			return bmis_nav_normalize($href) === bmis_nav_normalize($page['path']);
		};

		$nav = '';
		foreach (bmis_nav_for_session($session) as $m) {
			$active = $m['key'] === $currentModule;
			$moduleCurrent = $active && $currentItem === null && $isCurrentPath($m['href']);
			$link = '<a class="bmis-nav-module' . ($active ? ' is-active' : '') . '" href="' . bmis_e($base . $m['href']) . '"'
				. ($moduleCurrent ? ' aria-current="page"' : '') . '>'
				. '<i class="bi bi-' . bmis_e($m['icon']) . '" aria-hidden="true"></i><span>' . bmis_e($m['label']) . '</span></a>';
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
				$nav .= '<a class="bmis-nav-item' . ($on ? ' is-active' : '') . '" href="' . bmis_e($base . $item['href']) . '"'
					. ($on ? ' aria-current="page"' : '') . '>' . bmis_e($item['label']) . '</a>';
			}
			$nav .= '</div></details>';
		}

		$crumbs = '';
		if ($current) {
			$crumbs .= '<a href="' . bmis_e($base . $current['module']['href']) . '">' . bmis_e($current['module']['label']) . '</a>';
			if ($current['item'] !== null) {
				$crumbs .= '<span class="bmis-crumb-sep" aria-hidden="true">›</span><span>' . bmis_e($current['item']['label']) . '</span>';
			}
		}

		$title = trim((string) $page['title']);
		if ($title === '' && $current) {
			$title = $current['item']['label'] ?? $current['module']['label'];
		}
		$logo = $page['logo_src']
			? '<img class="bmis-brand-logo" src="' . bmis_e($page['logo_src']) . '" alt="">'
			: '<span class="bmis-brand-dot" aria-hidden="true"></span>';

		return '<!DOCTYPE html>
<html lang="en" class="bmis-html">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>' . bmis_e($title !== '' ? $title . ' · BMIS' : 'BMIS') . '</title>
<link rel="stylesheet" href="' . bmis_e($base) . 'assets/vendor/bootstrap-icons/bootstrap-icons.min.css">
<link rel="stylesheet" href="' . bmis_e($base) . 'assets/css/bmis-shell.css?v=' . bmis_asset_version('assets/css/bmis-shell.css') . '">
' . $page['head'] . '
</head>
<body class="bmis-shell">
<aside id="bmis-sidebar" aria-label="Main menu">
<button type="button" class="bmis-menu-close" aria-label="Close menu"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
<a class="bmis-brand" href="' . bmis_e($base) . 'home.php">' . $logo . '<span>BMIS</span></a>
<nav class="bmis-nav">' . $nav . '</nav>
</aside>
<div class="bmis-backdrop" hidden></div>
<div class="bmis-frame">
<header id="bmis-topbar">
<button type="button" class="bmis-menu-toggle" aria-label="Open menu" aria-controls="bmis-sidebar" aria-expanded="false"><i class="bi bi-list" aria-hidden="true"></i></button>
<nav id="bmis-breadcrumb" aria-label="Breadcrumb">' . $crumbs . '</nav>
<div class="bmis-user"><span class="bmis-user-name">' . bmis_e($session['fullname'] ?? '') . '</span>'
			. '<span class="bmis-user-role">' . bmis_e($session['position'] ?? '') . '</span>'
			. '<a class="bmis-logout" href="' . bmis_e($base) . 'accountLogout.php"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Logout</a></div>
</header>
<main id="bmis-content">
<h1 class="bmis-page-title">' . bmis_e($title) . '</h1>
' . $page['body'] . '
</main>
<footer id="bmis-footer">Copyright © 2026 - All Rights Reserved | Management Information System Vigan</footer>
</div>
<script>
// Narrow screens: the sidebar slides in from the hamburger button.
(function () {
	var body = document.body;
	var toggle = document.querySelector(".bmis-menu-toggle");
	var backdrop = document.querySelector(".bmis-backdrop");
	function setOpen(open) {
		body.classList.toggle("bmis-menu-open", open);
		backdrop.hidden = !open;
		toggle.setAttribute("aria-expanded", open ? "true" : "false");
		if (open) document.querySelector("#bmis-sidebar .bmis-menu-close").focus(); else toggle.focus();
	}
	toggle.addEventListener("click", function () { setOpen(true); });
	document.querySelector(".bmis-menu-close").addEventListener("click", function () { setOpen(false); });
	backdrop.addEventListener("click", function () { setOpen(false); });
	document.addEventListener("keydown", function (ev) {
		if (ev.key === "Escape" && body.classList.contains("bmis-menu-open")) setOpen(false);
	});
})();
</script>
</body>
</html>';
	}
}
