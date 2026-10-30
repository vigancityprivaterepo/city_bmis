<?php
// Removing residents (Barangay Secretary only), posted from the residents list:
//   archive  "Remove from the list": Status becomes Not Active. Every record stays and
//            the resident can be restored. For someone who moved out, or a duplicate.
//   restore  back to Active.
//   delete   permanent, only for a resident entered by mistake: refused while any record
//            anywhere points to them (resident_links). Their own details (address,
//            contacts, sectors, education, family) go with them.
require_once __DIR__ . '/../layout/app.php';
require_once __DIR__ . '/resident_links.php';

if (($_SESSION['position'] ?? '') !== 'Barangay Secretary') {
    header('Location: resident.php');
    exit;
}
$id = (int) ($_POST['id'] ?? 0);
$back = 'resident.php' . (($_POST['show'] ?? '') === 'removed' ? '?show=removed' : '');
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !app_token_ok()) {
    app_redirect($back, false, 'The page expired. Please try again.');
}
$r = one_row($db, 'SELECT res_ID, res_fName, res_mName, res_lName, Status FROM resident_detail WHERE res_ID = ?', 'i', $id);
if (!$r) {
    app_redirect($back, false, 'That resident is no longer in the records.');
}
$name = trim(preg_replace('/\s+/', ' ', $r['res_fName'] . ' ' . $r['res_mName'] . ' ' . $r['res_lName']));
$action = $_POST['action'] ?? '';

if ($action === 'archive') {
    run($db, "UPDATE resident_detail SET Status = 'Not Active' WHERE res_ID = ?", 'i', $id);
    app_redirect($back, true, "$name was removed from the list. Their records stay; restore them from Removed residents.");
}
if ($action === 'restore') {
    run($db, "UPDATE resident_detail SET Status = 'Active' WHERE res_ID = ?", 'i', $id);
    app_redirect($back, true, "$name is back on the residents list.");
}
if ($action === 'delete') {
    $links = resident_links($db, $id)[$id] ?? [];
    if ($links) {
        app_redirect($back, false, "$name cannot be deleted: " . resident_links_text($links) . ' on record. Remove them from the list instead.');
    }
    $db->begin_transaction();
    foreach (RESIDENT_OWN_TABLES as $table) {
        run($db, "DELETE FROM $table WHERE res_ID = ?", 'i', $id);
    }
    run($db, 'DELETE FROM resident_detail WHERE res_ID = ?', 'i', $id);
    $db->commit();
    app_redirect($back, true, "$name was deleted permanently.");
}
app_redirect($back, false, '');
