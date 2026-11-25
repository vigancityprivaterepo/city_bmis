<?php
// Removes a complainant or offender from a case. Only by a POST from Persons involved
// carrying the page token, so a plain link or another site cannot remove anyone.
require_once __DIR__ . '/../layout/app.php';
app_require_module('peace');

$case = (int) ($_POST['case'] ?? 0);
$back = $case > 0 ? 'involve_person.php?case=' . $case : 'incident.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !app_token_ok()) {
    header('Location: ' . $back);
    exit;
}
$id = (int) ($_POST['id'] ?? 0);
$type = $_POST['person_type'] ?? '';
if ($id > 0 && $type === 'complainant') {
    run($db, 'DELETE FROM ms_reporting_person WHERE person_id = ?', 'i', $id);
} elseif ($id > 0 && $type === 'offender') {
    run($db, 'DELETE FROM ms_incident_offender WHERE offender_id = ?', 'i', $id);
}
app_redirect($back, true, 'Removed from the case.');
