<?php
// Helpers for the redesigned module pages (Finance, Health & Sanitation):
// login and role check, a per-session form token, flash messages, small query helpers
// and the <head> every page shares. Pages live one folder below the project root.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/nav.php';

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

// ---- List page pieces (see bmis-theme.css "List pages" and assets/js/bmis-list.js) ----

// The page's main buttons; the shell shows them beside the page title. Buttons and links only.
function ui_actions($html) {
    return '<div class="bmis-page-actions">' . $html . '</div>';
}

// Count cards. Each: [label, value, icon (bootstrap-icons name), tone (green|teal|amber|red|violet|ink),
// href (optional: the card filters the list), active (optional), id (optional, on the number)].
function ui_stats(array $cards) {
    $out = '<div class="stat-row">';
    foreach ($cards as $c) {
        $tag = !empty($c['href']) ? 'a' : 'div';
        $out .= '<' . $tag . ' class="stat-card tone-' . e($c['tone'] ?? 'green') . (!empty($c['active']) ? ' active' : '') . '"'
            . ($tag === 'a' ? ' href="' . e($c['href']) . '"' . (!empty($c['active']) ? ' aria-current="page"' : '') : '') . '>'
            . '<span class="stat-icon" aria-hidden="true"><i class="bi bi-' . e($c['icon']) . '"></i></span>'
            . '<span><span class="stat-label d-block">' . e($c['label']) . '</span><span class="stat-value d-block"' . (!empty($c['id']) ? ' id="' . e($c['id']) . '"' : '') . '>' . e($c['value']) . '</span></span>'
            . '</' . $tag . '>';
    }
    return $out . '</div>';
}

// Toolbar above a list: Filter (opens $filterHtml), Export (CSV of the rows shown), Search
// (narrows the rows as you type). $id names the list (its table has data-list="$id").
function ui_toolbar($id, $filterHtml = '', $exportName = '', $placeholder = 'Search', $filterOpen = false) {
    $out = '<div class="list-toolbar">';
    if ($filterHtml !== '') {
        $out .= '<button class="btn btn-sm btn-tool" type="button" data-list-filter="' . e($id) . '" aria-expanded="' . ($filterOpen ? 'true' : 'false') . '" aria-controls="filter-' . e($id) . '"><i class="bi bi-funnel-fill" aria-hidden="true"></i> Filter</button>';
    }
    if ($exportName !== '') {
        $out .= '<button class="btn btn-sm btn-tool" type="button" data-list-export="' . e($id) . '" data-file="' . e($exportName) . '"><i class="bi bi-file-earmark-arrow-down-fill" aria-hidden="true"></i> Export</button>';
    }
    $out .= '<input class="form-control form-control-sm list-search" type="search" data-list-search="' . e($id) . '" placeholder="' . e($placeholder) . '" aria-label="' . e($placeholder) . '">';
    $out .= '</div>';
    if ($filterHtml !== '') {
        $out .= '<div class="list-filter" id="filter-' . e($id) . '"' . ($filterOpen ? '' : ' hidden') . '>' . $filterHtml . '</div>';
    }
    return $out;
}

// Where the pager goes, under the list's table.
function ui_pager($id) {
    return '<div class="list-pager" data-list-pager="' . e($id) . '"></div>';
}
