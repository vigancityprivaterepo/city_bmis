<?php
// Saves an announcement from add.php, queues its SMS, then returns to the list.
// The optional picture must be a real JPEG, PNG, GIF or WebP image. It is stored under a
// random name with the extension of its detected type, so an uploaded script can never
// be saved or run from Communication/image/ (that folder also refuses to run scripts).
require_once __DIR__ . '/../layout/app.php';
app_require_module('announcements');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: add.php');
    exit;
}

$cate = trim((string) ($_POST['category'] ?? ''));
$state = trim((string) ($_POST['statement'] ?? ''));
$rece = trim((string) ($_POST['receiver'] ?? ''));
$_SESSION['receiver'] = $rece;

function announce_fail($msg) {
    echo "<script>alert(" . json_encode($msg) . "); history.back();</script>";
    exit;
}

$target_file = 'image/';
$file = $_FILES['image'] ?? null;
if ($file && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
    $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif', IMAGETYPE_WEBP => 'webp'];
    $info = ($file['error'] === UPLOAD_ERR_OK && is_uploaded_file($file['tmp_name'])) ? @getimagesize($file['tmp_name']) : false;
    if (!$info || !isset($types[$info[2]]) || $file['size'] > 5 * 1024 * 1024) {
        announce_fail('The picture must be a JPEG, PNG, GIF or WebP image of at most 5 MB.');
    }
    $target_file = 'image/' . bin2hex(random_bytes(12)) . '.' . $types[$info[2]];
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/' . $target_file)) {
        announce_fail('The picture could not be saved. Please try again.');
    }
}

run($db, 'INSERT INTO announce (category, announcement, image, receiver) VALUES (?, ?, ?, ?)', 'ssss', $cate, $state, $target_file, $rece);

// One SMS row per recipient: every resident with a number, or the officials on the chosen committee.
if ($rece === 'Residents') {
    $people = all_rows($db, 'SELECT rd.res_fName, rd.res_mName, rd.res_lName, resc.contact_telnum FROM resident_detail rd INNER JOIN resident_contact resc ON rd.res_ID = resc.res_ID');
} else {
    $people = all_rows($db, "SELECT rd.res_fName, rd.res_mName, rd.res_lName, rc.contact_telnum FROM brgy_official_detail bod
        INNER JOIN resident_detail rd ON bod.res_ID = rd.res_ID
        INNER JOIN ref_position rp ON rd.position_ID = rp.position_ID
        LEFT JOIN resident_contact rc ON rd.res_ID = rc.res_ID
        LEFT JOIN ref_position rpp ON bod.commitee_assignID = rpp.position_ID
        WHERE bod.visibility = 1 AND rpp.position_Name = ? GROUP BY rc.contact_telnum", 's', $rece);
}
foreach ($people as $row) {
    run($db, 'INSERT INTO sms (mobileNo, message, receiver, position) VALUES (?, ?, ?, ?)', 'ssss',
        (string) $row['contact_telnum'], $state, $row['res_fName'] . ' ' . $row['res_mName'] . ' ' . $row['res_lName'], $rece);
}

include __DIR__ . '/sms.php';
echo "<script>alert('You successfully added an announcement');</script>";
echo "<script>window.location=\"index.php\";</script>";
