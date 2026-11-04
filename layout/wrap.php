<?php
// Loaded before every PHP page (php_value auto_prepend_file in .htaccess).
// Buffers the page and, at shutdown, moves its <body> into the app shell.
// AJAX, downloads, PDFs, printouts, redirects, iframes and anonymous visitors
// get the page exactly as it was produced.

require_once __DIR__ . '/curl_compat.php';

// Barangay from the address: .htaccess serves .../BMIS-master/mindoro/page.php as page.php
// with BMIS_TENANT=mindoro. config.php then uses that barangay's database (or answers 404),
// and each barangay gets its own session cookie, so a login never carries over to another.
if (PHP_SAPI !== 'cli' && !defined('BMIS_TENANT')) {
	foreach (['REDIRECT_REDIRECT_BMIS_TENANT', 'REDIRECT_BMIS_TENANT', 'BMIS_TENANT'] as $bmisKey) {
		if (!empty($_SERVER[$bmisKey])) {
			define('BMIS_TENANT', strtolower((string) $_SERVER[$bmisKey]));
			require_once dirname(__DIR__) . '/config.php';
			session_name('BMIS' . preg_replace('/[^a-z0-9]/', '', BMIS_TENANT));
			break;
		}
	}
	unset($bmisKey);
}

if (!function_exists('bmis_should_wrap')) {

	function bmis_should_wrap(array $req) {
		if (empty($req['session']['id'])) {
			return false;
		}
		if (!empty($req['location'])) {
			return false;
		}
		$type = strtolower(trim($req['content_type']));
		if ($type !== '' && strpos($type, 'text/html') !== 0) {
			return false;
		}
		$headers = $req['headers'];
		if (strcasecmp($headers['x-requested-with'] ?? '', 'XMLHttpRequest') === 0) {
			return false;
		}
		if (in_array(strtolower($headers['sec-fetch-dest'] ?? ''), ['iframe', 'frame'], true)) {
			return false;
		}
		if (stripos($req['html'], '<body') === false) {
			return false;
		}
		$path = strtolower(ltrim(str_replace('\\', '/', $req['path']), '/'));
		$excludedPages = ['index.php', 'home.php', 'modules.php', 'footer.php', 'header.php', 'accountlogout.php', 'clearance_and_forms/logs.php'];
		if (in_array($path, $excludedPages, true)) {
			return false;
		}
		// Printed clearances, AJAX libraries, tests and migrations.
		if (preg_match('#^(clearance_and_forms/clearances/|tests/|db/)|/lib/#', $path)) {
			return false;
		}
		return true;
	}

	// CDN files the old pages load, mapped to the bundled copies (paths from project root).
	function bmis_cdn_map() {
		return [
			'code.jquery.com/jquery-1.10.2.min.js' => 'assets/vendor/jquery/jquery-1.10.2.min.js',
			'code.jquery.com/jquery-1.12.4.js' => 'assets/vendor/jquery/jquery-1.12.4.min.js',
			'ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js' => 'assets/vendor/jquery/jquery-1.11.2.min.js',
			'unpkg.com/sweetalert/dist/sweetalert.min.js' => 'assets/vendor/sweetalert/sweetalert.min.js',
			'cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.13.4/jquery.mask.min.js' => 'assets/vendor/jquery-mask/jquery.mask.min.js',
			'code.jquery.com/jquery-1.11.1.min.js' => 'assets/vendor/jquery/jquery-1.11.1.min.js',
			'code.jquery.com/jquery-3.3.1.min.js' => 'assets/vendor/jquery/jquery-3.3.1.min.js',
			'ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js' => 'assets/vendor/jquery/jquery-1.9.1.js',
			'maxcdn.bootstrapcdn.com/bootstrap/3.3.0/css/bootstrap.min.css' => 'assets/vendor/bootstrap3/3.3.0/css/bootstrap.min.css',
			'maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css' => 'assets/vendor/bootstrap3/3.3.6/css/bootstrap.min.css',
			'maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js' => 'assets/vendor/bootstrap3/3.3.6/js/bootstrap.min.js',
			'cdn.datatables.net/1.10.3/js/jquery.dataTables.min.js' => 'assets/vendor/datatables/1.10.3/jquery.dataTables.min.js',
			'cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js' => 'assets/vendor/datatables/1.10.16/jquery.dataTables.min.js',
			'cdn.datatables.net/1.10.16/js/dataTables.bootstrap4.min.js' => 'assets/vendor/datatables/1.10.16/dataTables.bootstrap4.min.js',
			'cdn.datatables.net/1.10.16/css/dataTables.bootstrap4.min.css' => 'assets/vendor/datatables/1.10.16/dataTables.bootstrap4.min.css',
			'cdn.datatables.net/buttons/1.5.1/css/buttons.dataTables.min.css' => 'assets/vendor/datatables/buttons-1.5.1/buttons.dataTables.min.css',
			'cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js' => 'assets/vendor/bootstrap-datetimepicker/4.17.37/bootstrap-datetimepicker.min.js',
			'cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js' => 'assets/vendor/chartjs/2.5.0/Chart.min.js',
			'cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.5.0/css/bootstrap-datepicker.css' => 'assets/vendor/bootstrap-datepicker/1.5.0/css/bootstrap-datepicker.css',
			'cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.5.0/js/bootstrap-datepicker.js' => 'assets/vendor/bootstrap-datepicker/1.5.0/js/bootstrap-datepicker.js',
		];
	}

	// Rewrite CDN URLs to bundled copies; drop Google Fonts and IE8 shims.
	function bmis_localize_assets($html, $path) {
		$depth = substr_count(trim(str_replace('\\', '/', $path), '/'), '/');
		$prefix = str_repeat('../', $depth);
		foreach (bmis_cdn_map() as $cdn => $local) {
			$html = preg_replace('#(["\'])(?:https?:)?//' . preg_quote($cdn, '#') . '\1#i', '${1}' . $prefix . $local . '${1}', $html);
		}
		$html = preg_replace('#<link\b[^>]*fonts\.googleapis\.com[^>]*>\s*#i', '', $html);
		$html = preg_replace('#<script\b[^>]*oss\.maxcdn\.com[^>]*>\s*</script>\s*#i', '', $html);
		return $html;
	}

	// Drop closing layout tags that have no opener and close any left open, so a
	// legacy page's broken markup cannot close the shell's own containers.
	// Text inside script/style/textarea and comments is left untouched.
	function bmis_balance_tags($html) {
		$parts = preg_split('#(<script\b.*?</script>|<style\b.*?</style>|<textarea\b.*?</textarea>|<!--.*?-->)#is', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
		$open = [];
		foreach ($parts as $i => $part) {
			if ($i % 2 === 1) {
				continue;
			}
			$parts[$i] = preg_replace_callback('#<(/?)(div|nav|header|section|aside|main|footer)\b[^>]*>#i', function ($m) use (&$open) {
				$name = strtolower($m[2]);
				if ($m[1] === '') {
					$open[] = $name;
					return $m[0];
				}
				$at = array_search($name, array_reverse($open, true), true);
				if ($at === false) {
					return '';
				}
				array_splice($open, $at, 1);
				return $m[0];
			}, $part);
		}
		$closers = '';
		foreach (array_reverse($open) as $name) {
			$closers .= "</$name>";
		}
		return implode('', $parts) . $closers;
	}

	function bmis_transform_legacy($html, $path) {
		$html = bmis_localize_assets($html, $path);
		$html = preg_replace('#\s+target=(["\'])(FraDisplay|FraLink|_Parent)\1#', '', $html);

		$title = '';
		if (preg_match('#<title[^>]*>(.*?)</title>#is', $html, $m)) {
			$title = trim(html_entity_decode(strip_tags($m[1]), ENT_QUOTES, 'UTF-8'));
		}

		$head = '';
		if (preg_match('#<head\b[^>]*>(.*?)</head>#is', $html, $m)) {
			$head = trim(preg_replace('#<title[^>]*>.*?</title>\s*#is', '', $m[1]));
		}

		// Anything echoed before <html> (minus the doctype) or after </html>,
		// e.g. alert() scripts from form handlers, must still reach the browser.
		$before = '';
		$htmlPos = stripos($html, '<html');
		if ($htmlPos !== false) {
			$before = preg_replace('#<!DOCTYPE[^>]*>#i', '', substr($html, 0, $htmlPos));
		}
		$after = '';
		$endPos = strripos($html, '</html>');
		if ($endPos !== false) {
			$after = substr($html, $endPos + 7);
		}

		// Browsers treat everything after </head> as body content, even markup
		// placed before the <body> tag, so all of it is kept.
		$contentStart = 0;
		if (preg_match('#</head\s*>#i', $html, $m, PREG_OFFSET_CAPTURE)) {
			$contentStart = $m[0][1] + strlen($m[0][0]);
		} elseif ($htmlPos !== false && preg_match('#<html\b[^>]*>#i', $html, $m, PREG_OFFSET_CAPTURE)) {
			$contentStart = $m[0][1] + strlen($m[0][0]);
		}
		$contentEnd = $endPos !== false ? $endPos : strlen($html);
		$content = substr($html, $contentStart, max(0, $contentEnd - $contentStart));

		$onload = '';
		if (preg_match('#<body\b([^>]*)>#i', $content, $m)) {
			if (preg_match('#\bonload\s*=\s*(["\'])(.*?)\1#is', $m[1], $o)) {
				$onload = '<script>window.addEventListener("load", function () { ' . $o[2] . ' });</script>';
			}
		}
		$body = preg_replace('#</?body\b[^>]*>#i', '', $content);

		return ['title' => $title, 'head' => $head, 'body' => bmis_balance_tags(trim($before) . $body . $onload . $after)];
	}

	function bmis_request_headers() {
		$headers = [];
		foreach ($_SERVER as $key => $value) {
			if (strpos($key, 'HTTP_') === 0) {
				$headers[strtolower(str_replace('_', '-', substr($key, 5)))] = $value;
			}
		}
		return $headers;
	}

	function bmis_wrap_shutdown() {
		$html = '';
		while (ob_get_level() > 0) {
			$html = ob_get_clean() . $html;
		}

		$contentType = '';
		$location = false;
		foreach (headers_list() as $h) {
			if (stripos($h, 'Content-Type:') === 0) {
				$contentType = trim(substr($h, 13));
			} elseif (stripos($h, 'Location:') === 0) {
				$location = true;
			}
		}

		$session = [];
		if (session_status() === PHP_SESSION_ACTIVE) {
			$session = $_SESSION;
		} elseif (session_status() === PHP_SESSION_NONE && isset($_COOKIE[session_name()]) && !headers_sent()) {
			session_start(['read_and_close' => true]);
			$session = $_SESSION ?? [];
		}

		$root = str_replace('\\', '/', dirname(__DIR__));
		$script = str_replace('\\', '/', realpath($_SERVER['SCRIPT_FILENAME'] ?? '') ?: '');
		$path = stripos($script, $root . '/') === 0 ? substr($script, strlen($root) + 1) : '';

		$req = [
			'path' => $path,
			'method' => $_SERVER['REQUEST_METHOD'] ?? 'GET',
			'headers' => bmis_request_headers(),
			'content_type' => $contentType,
			'session' => $session,
			'html' => $html,
			'location' => $location,
		];

		if ($path === '' || !bmis_should_wrap($req)) {
			echo $html;
			return;
		}

		require_once __DIR__ . '/shell.php';
		$base = bmis_base_url($path);
		$page = bmis_transform_legacy($html, $path);
		echo bmis_render_shell([
			'title' => $page['title'],
			'body' => $page['body'],
			'head' => $page['head'],
			'path' => $path,
			'session' => $session,
			'base' => $base,
			'logo_src' => $base . 'layout/logo.php',
		] + bmis_shell_data($session));
	}

	// Barangay name and place for the page header, and the user's notifications
	// (layout/alerts.php). Own short connection: pages may have closed theirs before the
	// shell renders (account.php, admin.php). A failure only drops these extras.
	function bmis_shell_data(array $session) {
		$data = ['office' => null, 'alerts' => []];
		try {
			require_once dirname(__DIR__) . '/config.php';
			require_once __DIR__ . '/alerts.php';
			$conn = @mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
			if (!$conn) {
				return $data;
			}
			mysqli_set_charset($conn, 'utf8mb4');
			$res = mysqli_query($conn, 'SELECT brgy_Name, citymun_Name, province_Name FROM brgy_address_info LIMIT 1');
			$row = $res ? mysqli_fetch_assoc($res) : null;
			if ($row) {
				$tc = function ($s) {
					return str_replace([' Of ', ' De ', ' Del '], [' of ', ' de ', ' del '], ucwords(strtolower(trim((string) $s))));
				};
				$place = trim($tc(str_replace('(Capital)', '', (string) $row['citymun_Name'])) . ', ' . $tc($row['province_Name']), ', ');
				$data['office'] = ['brgy' => trim((string) $row['brgy_Name']), 'place' => $place];
			}
			$data['alerts'] = bmis_alerts($conn, $session);
			mysqli_close($conn);
		} catch (Throwable $e) {
			error_log('BMIS shell data: ' . $e->getMessage());
		}
		return $data;
	}

	// Address of the project root as the browser sees it, e.g. /BMIS-master/ or, for a
	// barangay, /BMIS-master/mindoro/.
	function bmis_base_url($path) {
		$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
		$base = substr($scriptName, 0, strlen($scriptName) - strlen($path));
		return $base . (defined('BMIS_TENANT') ? BMIS_TENANT . '/' : '');
	}

	// True once the central list of barangays exists (php db/barangay.php init). Before
	// that, BMIS runs as a single barangay at the address without a code, as it used to.
	function bmis_central_exists() {
		require_once dirname(__DIR__) . '/config.php';
		mysqli_report(MYSQLI_REPORT_OFF);
		$conn = @mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_CENTRAL, DB_PORT);
		if (!$conn) {
			return false;
		}
		$res = mysqli_query($conn, "SHOW TABLES LIKE 'barangay'");
		$ok = $res && mysqli_num_rows($res) === 1;
		mysqli_close($conn);
		return $ok;
	}

	// Pages a visitor may open without logging in.
	function bmis_public_page($path) {
		return in_array(strtolower($path), ['index.php', 'about.php', 'accountlogout.php'], true);
	}

	// Most old pages never checked for a login, so anyone could open the residents list,
	// clearances or reports by typing the address. Every BMIS page now needs a logged-in
	// session except the public ones; others are sent to the login page (AJAX gets 401).
	function bmis_login_gate() {
		$root = str_replace('\\', '/', dirname(__DIR__));
		$script = str_replace('\\', '/', realpath($_SERVER['SCRIPT_FILENAME'] ?? '') ?: '');
		if ($script === '' || stripos($script, $root . '/') !== 0) {
			return;
		}
		$path = substr($script, strlen($root) + 1);
		$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
		$rootUrl = substr($scriptName, 0, strlen($scriptName) - strlen($path));
		$admin = stripos($path, 'admin/') === 0;
		// The MIS admin side lives at the address without a barangay; barangay pages need one.
		if (defined('BMIS_TENANT')) {
			if ($admin) {
				header('Location: ' . $rootUrl . 'admin/');
				exit;
			}
		} elseif ($admin || strtolower($path) === 'about.php') {
			return;
		} elseif (bmis_central_exists()) {
			header('Location: ' . $rootUrl . 'admin/');
			exit;
		}
		if (bmis_public_page($path)) {
			return;
		}
		$id = null;
		if (session_status() === PHP_SESSION_NONE && isset($_COOKIE[session_name()])) {
			session_start(['read_and_close' => true]);
		}
		$id = $_SESSION['id'] ?? null;
		// A session belongs to the barangay it logged in to.
		if (($_SESSION['tenant'] ?? '') !== (defined('BMIS_TENANT') ? BMIS_TENANT : '')) {
			$id = null;
		}
		if (!empty($id)) {
			return;
		}
		$base = bmis_base_url($path);
		$ajax = strcasecmp($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '', 'XMLHttpRequest') === 0;
		if ($ajax) {
			http_response_code(401);
			header('Content-Type: application/json');
			echo json_encode('login required');
		} else {
			header('Location: ' . $base . 'index.php');
		}
		exit;
	}

	if (PHP_SAPI !== 'cli') {
		bmis_login_gate();
		ob_start();
		register_shutdown_function('bmis_wrap_shutdown');
	}
}
