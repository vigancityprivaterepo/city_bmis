<?php
// Helpers for the redesigned module pages (Finance, Health & Sanitation):
// login and role check, a per-session form token, flash messages, small query helpers
// and the <head> every page shares. Pages live one folder below the project root.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/nav.php';
require_once __DIR__ . '/ui.php';

// Send visitors who are not logged in, or whose role lacks the module, to the login page.
function app_require_module($key) {
    if (empty($_SESSION['id']) || !in_array($key, bmis_role_module_keys($_SESSION['position'] ?? '', $_SESSION['committee'] ?? ''), true)) {
        header('Location: ../index.php');
        exit;
    }
}

function app_token() {
    if (empty($_SESSION['app_token'])) {
        $_SESSION['app_token'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['app_token'];
}

function app_token_ok() {
    return hash_equals(app_token(), (string) ($_POST['token'] ?? ''));
}

function e($s) {
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

function clean_name($s) {
    return trim(preg_replace('/\s+/', ' ', (string) $s));
}

function peso($n) {
    return '₱' . number_format((float) $n, 2);
}

// "1,234.50" -> 1234.5; null when not a positive amount with at most 2 decimals.
function parse_amount($s) {
    $s = str_replace([',', '₱', ' '], '', trim((string) $s));
    if (!preg_match('/^\d{1,12}(\.\d{1,2})?$/', $s) || (float) $s <= 0) {
        return null;
    }
    return (float) $s;
}

function one_row($db, $sql, $types = '', ...$params) {
    $st = $db->prepare($sql);
    if ($types !== '') {
        $st->bind_param($types, ...$params);
    }
    $st->execute();
    $res = $st->get_result();
    return $res ? $res->fetch_assoc() : null;
}

function all_rows($db, $sql, $types = '', ...$params) {
    $st = $db->prepare($sql);
    if ($types !== '') {
        $st->bind_param($types, ...$params);
    }
    $st->execute();
    $res = $st->get_result();
    return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
}

function run($db, $sql, $types, ...$params) {
    $st = $db->prepare($sql);
    $st->bind_param($types, ...$params);
    return $st->execute();
}

// Store a message for the next page load and go back (Post/Redirect/Get).
// $old: what was typed, so a failed save can reopen its popup.
function app_redirect($location, $ok, $msg, $old = null) {
    $_SESSION['app_flash'] = [$ok, $msg, $old];
    header('Location: ' . $location);
    exit;
}

function app_take_flash() {
    $flash = $_SESSION['app_flash'] ?? null;
    unset($_SESSION['app_flash']);
    return $flash;
}

function app_head($title) {
    $v = filemtime(__DIR__ . '/../assets/css/bmis-theme.css');
    return '<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>' . e($title) . '</title>
    <link rel="stylesheet" href="../assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/vendor/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/bmis-theme.css?v=' . $v . '">
    <script src="../assets/js/bmis-list.js?v=' . filemtime(__DIR__ . '/../assets/js/bmis-list.js') . '" defer></script>';
}

function app_alert($flash) {
    if (!$flash || $flash[1] === '' || ($flash[2] !== null && !$flash[0])) {
        return '';
    }
    return '<div class="alert ' . ($flash[0] ? 'alert-success' : 'alert-danger') . '" role="' . ($flash[0] ? 'status' : 'alert') . '">' . e($flash[1]) . '</div>';
}
