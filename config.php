<?php
// Shared bootstrap: loads .env, sets error handling, defines DB settings.
// Included by db.php and Peace_and_Order/lib/class.database.php.

if (!defined('BMIS_ROOT')) {
	define('BMIS_ROOT', __DIR__);

	$envFile = BMIS_ROOT . '/.env';
	if (is_readable($envFile)) {
		foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
			$line = trim($line);
			if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) {
				continue;
			}
			[$key, $value] = array_map('trim', explode('=', $line, 2));
			$value = trim($value, "\"'");
			if (getenv($key) === false) {
				putenv("$key=$value");
				$_ENV[$key] = $value;
			}
		}
	}

	function bmis_env($key, $default = null) {
		$value = getenv($key);
		return $value === false ? $default : $value;
	}

	// FPDF image type ('jpg', 'png' or 'gif') for raw image bytes, e.g. a logo from ref_logo.
	// Logos can be uploaded as JPEG or PNG; FPDF cannot guess the type of a data:// URL.
	function bmis_image_type($bytes) {
		$info = $bytes ? @getimagesizefromstring($bytes) : false;
		$types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif'];
		return $types[$info[2] ?? 0] ?? 'png';
	}

	// 'image/jpeg' or 'image/png' when the bytes really are a JPEG or PNG image, else null.
	// Checks the file's contents, not its name or the browser-reported type.
	function bmis_logo_mime($bytes) {
		$info = $bytes ? @getimagesizefromstring($bytes) : false;
		$types = [IMAGETYPE_JPEG => 'image/jpeg', IMAGETYPE_PNG => 'image/png'];
		return $types[$info[2] ?? 0] ?? null;
	}

	// data: URL for showing stored image bytes (a logo) in an <img>, with its real type.
	function bmis_image_data_uri($bytes) {
		$info = $bytes ? @getimagesizefromstring($bytes) : false;
		$mime = $info['mime'] ?? 'image/png';
		return 'data:' . $mime . ';base64,' . base64_encode((string) $bytes);
	}

	// Contents of an uploaded file, or '' when nothing valid was uploaded.
	// PHP 8 throws on file_get_contents('') when an optional upload is left empty.
	function bmis_upload_contents($field) {
		$file = $_FILES[$field] ?? null;
		if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
			return '';
		}
		return file_get_contents($file['tmp_name']);
	}

	date_default_timezone_set(bmis_env('APP_TIMEZONE', 'Asia/Manila'));

	define('DB_HOST', bmis_env('DB_HOST', 'localhost'));
	define('DB_PORT', (int) bmis_env('DB_PORT', 3306));
	define('DB_USER', bmis_env('DB_USER', 'root'));
	define('DB_PASS', bmis_env('DB_PASS', ''));
	// The list of barangays and their databases (db/barangay.php manages it).
	define('DB_CENTRAL', bmis_env('DB_CENTRAL', 'bmis_central'));

	// One database per barangay. A page opened at .../BMIS-master/mindoro/... runs for the
	// barangay "mindoro" (layout/wrap.php reads it from the address and defines
	// BMIS_TENANT; scripts can set BMIS_TENANT in the environment) and uses the database
	// the central list gives for it. Without a barangay in the address, DB_NAME is used.
	function bmis_barangay($code) {
		$conn = @mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_CENTRAL, DB_PORT);
		if (!$conn) {
			return null;
		}
		$st = mysqli_prepare($conn, 'SELECT code, name, db_name FROM barangay WHERE code = ? AND active = 1');
		if (!$st) {
			return null;
		}
		mysqli_stmt_bind_param($st, 's', $code);
		mysqli_stmt_execute($st);
		$row = mysqli_fetch_assoc(mysqli_stmt_get_result($st)) ?: null;
		mysqli_close($conn);
		return $row;
	}

	$tenant = defined('BMIS_TENANT') ? BMIS_TENANT : (string) bmis_env('BMIS_TENANT', '');
	$dbName = bmis_env('DB_NAME', 'bmis_db');
	if ($tenant !== '') {
		mysqli_report(MYSQLI_REPORT_OFF);
		$barangay = preg_match('/^[a-z0-9][a-z0-9-]{0,39}$/', $tenant) ? bmis_barangay($tenant) : null;
		if (!$barangay) {
			if (PHP_SAPI === 'cli') {
				fwrite(STDERR, "No active barangay \"$tenant\" in " . DB_CENTRAL . ".\n");
				exit(1);
			}
			http_response_code(404);
			header('Content-Type: text/html; charset=utf-8');
			exit('<!DOCTYPE html><title>Barangay not found</title><p style="font-family:sans-serif;margin:3em">There is no barangay at this address. Check the link you were given.</p>');
		}
		if (!defined('BMIS_TENANT')) {
			define('BMIS_TENANT', $tenant);
		}
		define('BMIS_TENANT_NAME', $barangay['name']);
		$dbName = $barangay['db_name'];
	}
	define('DB_NAME', $dbName);

	// Errors go to logs/php-error.log; only shown on screen when APP_DEBUG=true.
	// Printed warnings were breaking header() redirects on every form.
	$logDir = BMIS_ROOT . '/logs';
	if (!is_dir($logDir)) {
		@mkdir($logDir, 0775, true);
	}
	$logFile = $logDir . '/php-error.log';
	// Start a new log past 20 MB; the previous one is kept as php-error.log.1.
	if (@filesize($logFile) > 20 * 1024 * 1024) {
		@rename($logFile, $logFile . '.1');
	}
	ini_set('log_errors', '1');
	ini_set('error_log', $logFile);
	ini_set('display_errors', bmis_env('APP_DEBUG', 'false') === 'true' ? '1' : '0');
	error_reporting(E_ALL);

	// TCPDF and FPDF raise PHP 8.5 deprecation notices on every PDF (tens of thousands a
	// day); they say nothing about BMIS and buried the real warnings. Drop those only.
	set_error_handler(function ($errno, $errstr, $errfile) {
		return ($errno & (E_DEPRECATED | E_USER_DEPRECATED))
			&& preg_match('#[\\\\/](tcpdf|fpdf)[\\\\/]#i', $errfile) === 1;
	});

	// The code base checks query results for false (PHP 7 behaviour).
	// PHP 8.1+ throws instead, turning every failed query into a fatal page.
	mysqli_report(MYSQLI_REPORT_OFF);
}
