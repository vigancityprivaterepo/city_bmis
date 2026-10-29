<?php
// Shared by the redesigned Finance pages (Transactions, Budget, Reports, Clearance settings):
// login and role check, a per-session form token, flash messages and small query helpers.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../layout/nav.php';

if (empty($_SESSION['id']) || !in_array('finance', bmis_role_module_keys($_SESSION['position'] ?? '', $_SESSION['committee'] ?? ''), true)) {
    header('Location: ../index.php');
    exit;
}

if (empty($_SESSION['finance_token'])) {
    $_SESSION['finance_token'] = bin2hex(random_bytes(16));
}

function finance_token() {
    return $_SESSION['finance_token'];
}

function finance_token_ok() {
    return hash_equals(finance_token(), (string) ($_POST['token'] ?? ''));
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
function finance_redirect($location, $ok, $msg, $old = null) {
    $_SESSION['finance_flash'] = [$ok, $msg, $old];
    header('Location: ' . $location);
    exit;
}

function finance_take_flash() {
    $flash = $_SESSION['finance_flash'] ?? null;
    unset($_SESSION['finance_flash']);
    return $flash;
}

function finance_head($title) {
    $v = filemtime(__DIR__ . '/../assets/css/bmis-theme.css');
    return '<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>' . e($title) . '</title>
    <link rel="stylesheet" href="../assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/vendor/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/bmis-theme.css?v=' . $v . '">';
}

function finance_alert($flash) {
    if (!$flash || $flash[1] === '' || ($flash[2] !== null && !$flash[0])) {
        return '';
    }
    return '<div class="alert ' . ($flash[0] ? 'alert-success' : 'alert-danger') . '" role="' . ($flash[0] ? 'status' : 'alert') . '">' . e($flash[1]) . '</div>';
}
