<?php
// A resident's photo (resident_detail.res_Img), for lists and previews:
//   photo.php?id=12            up to 640 px, for the preview popup
//   photo.php?id=12&size=thumb 96 px square, for list rows
// Resized with GD and cached by the browser; the original is sent if GD cannot read it.
// For staff who work with residents: the Residents or the Clearance module.
require_once __DIR__ . '/../layout/app.php';

$keys = bmis_role_module_keys($_SESSION['position'] ?? '', $_SESSION['committee'] ?? '');
if (empty($_SESSION['id']) || (!in_array('residents', $keys, true) && !in_array('clearance', $keys, true))) {
    http_response_code(403);
    exit;
}
$id = (int) ($_GET['id'] ?? 0);
$thumb = ($_GET['size'] ?? '') === 'thumb';
$row = one_row($db, 'SELECT res_Img, MD5(res_Img) AS h FROM resident_detail WHERE res_ID = ?', 'i', $id);
if (!$row || $row['res_Img'] === null || $row['res_Img'] === '') {
    http_response_code(404);
    exit;
}
$etag = '"' . $row['h'] . ($thumb ? '-t' : '-l') . '"';
header('Cache-Control: private, max-age=86400');
header('ETag: ' . $etag);
if (trim($_SERVER['HTTP_IF_NONE_MATCH'] ?? '') === $etag) {
    http_response_code(304);
    exit;
}

$img = function_exists('imagecreatefromstring') ? @imagecreatefromstring($row['res_Img']) : false;
if (!$img) {
    $info = @getimagesizefromstring($row['res_Img']);
    header('Content-Type: ' . ($info['mime'] ?? 'application/octet-stream'));
    echo $row['res_Img'];
    exit;
}
$w = imagesx($img);
$h = imagesy($img);
if ($thumb) {
    // Centre square, scaled to 96 px.
    $side = min($w, $h);
    $out = imagecreatetruecolor(96, 96);
    imagecopyresampled($out, $img, 0, 0, (int) (($w - $side) / 2), (int) (($h - $side) / 2), 96, 96, $side, $side);
} else {
    $scale = min(1, 640 / max($w, $h));
    $nw = max(1, (int) round($w * $scale));
    $nh = max(1, (int) round($h * $scale));
    $out = imagecreatetruecolor($nw, $nh);
    imagecopyresampled($out, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
}
header('Content-Type: image/jpeg');
imagejpeg($out, null, 85);
