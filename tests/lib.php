<?php
// Shared helpers for the BMIS test scripts (tests/*.php).
// HTTP tests need Apache + MySQL running; settings come from .env plus
// optional TEST_BASE_URL.

if (PHP_SAPI !== 'cli') {
	exit("Run from the command line.\n");
}
require_once __DIR__ . '/../db.php';
ini_set('display_errors', 'stderr');

$base = rtrim(bmis_env('TEST_BASE_URL', 'http://localhost/BMIS-master'), '/');
$basePath = rtrim((string) parse_url($base, PHP_URL_PATH), '/'); // '/BMIS-master' on XAMPP, '' on Docker
$logFile = BMIS_ROOT . '/logs/php-error.log';
$failures = 0;
$passes = 0;

function http($method, $url, $data = null, $jar = null, $headers = []) {
	$ch = curl_init($url);
	$lines = [];
	foreach ($headers as $name => $value) {
		$lines[] = "$name: $value";
	}
	curl_setopt_array($ch, [
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_COOKIEJAR => $jar,
		CURLOPT_COOKIEFILE => $jar,
		CURLOPT_FOLLOWLOCATION => false,
		CURLOPT_TIMEOUT => 60,
		CURLOPT_HTTPHEADER => $lines,
	]);
	if ($method === 'POST') {
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
	}
	$body = curl_exec($ch);
	$info = curl_getinfo($ch);
	return [
		'body' => (string) $body,
		'code' => $info['http_code'],
		'redirect' => (string) $info['redirect_url'],
		'content_type' => (string) $info['content_type'],
	];
}

function check($name, $ok, $detail = '') {
	global $failures, $passes;
	if ($ok) {
		$passes++;
		echo "  PASS  $name\n";
	} else {
		$failures++;
		echo "  FAIL  $name" . ($detail !== '' ? " -- $detail" : '') . "\n";
	}
}

function count_rows($sql) {
	global $db;
	$r = mysqli_query($db, $sql);
	$row = $r ? mysqli_fetch_row($r) : null;
	return $row ? (int) $row[0] : -1;
}

function log_size() {
	global $logFile;
	clearstatcache();
	return is_file($logFile) ? filesize($logFile) : 0;
}

function fatal_logged_since($offset) {
	global $logFile;
	clearstatcache();
	if (!is_file($logFile) || filesize($logFile) <= $offset) {
		return '';
	}
	$new = file_get_contents($logFile, false, null, $offset);
	return preg_match('/PHP Fatal error:[^\n]*/', $new, $m) ? $m[0] : '';
}

// Log in through the real login form; returns the cookie jar path.
function login($user, $pass) {
	global $base;
	$jar = tempnam(sys_get_temp_dir(), 'bmis');
	http('POST', "$base/index.php", ['username' => $user, 'password' => $pass, 'submit' => 1], $jar);
	return $jar;
}

function test_summary() {
	global $passes, $failures;
	echo "\n$passes passed, $failures failed\n";
	return $failures > 0 ? 1 : 0;
}
