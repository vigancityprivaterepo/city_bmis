<?php
// MIS admin side (the address without a barangay, .../BMIS-master/admin/): MIS staff log
// in with an account from the central database and manage the list of barangays.
// Barangay staff never use it; each barangay has its own address and logins.
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db/barangay_lib.php';

session_name('BMISADMIN');
session_start();

function e($s) {
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

function admin_token() {
    if (empty($_SESSION['admin_token'])) {
        $_SESSION['admin_token'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['admin_token'];
}

function admin_token_ok() {
    return hash_equals(admin_token(), (string) ($_POST['token'] ?? ''));
}

// The signed-in MIS account, or null.
function admin_user() {
    return $_SESSION['mis'] ?? null;
}

function admin_redirect($flash = null) {
    if ($flash !== null) {
        $_SESSION['admin_flash'] = $flash;
    }
    header('Location: index.php');
    exit;
}

function admin_head($title) {
    $v = filemtime(__DIR__ . '/../assets/css/bmis-theme.css');
    return '<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>' . e($title) . '</title>
    <link rel="stylesheet" href="../assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/vendor/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/bmis-theme.css?v=' . $v . '">
    <link rel="stylesheet" href="../assets/vendor/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="../assets/vendor/fontawesome/css/solid.min.css">
    <link rel="stylesheet" href="../assets/css/bmis-vucrms.css?v=' . filemtime(__DIR__ . '/../assets/css/bmis-vucrms.css') . '">';
}
