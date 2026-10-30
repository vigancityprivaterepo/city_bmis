<?php
// Mark a blotter case settled (with how, when and remarks) or open it again.
// Posted from the popups on incident.php; goes back there with a message.
require_once __DIR__ . '/../layout/app.php';
require_once __DIR__ . '/case_status.php';
app_require_module('peace');

$back = 'incident.php' . (isset($_POST['show']) && preg_match('/^[a-z]+$/', $_POST['show']) ? '?show=' . $_POST['show'] : '');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: incident.php');
    exit;
}
if (!app_token_ok()) {
    app_redirect($back, false, 'The page expired. Please try again.');
}
$id = (int) ($_POST['id'] ?? 0);
$case = one_row($db, 'SELECT incident_id, date_incident, status FROM ms_incident WHERE incident_id = ?', 'i', $id);
if (!$case) {
    app_redirect($back, false, 'That case no longer exists.');
}
$old = ['form' => 'settle', 'id' => (string) $id, 'outcome' => (string) ($_POST['outcome'] ?? ''), 'settled_on' => (string) ($_POST['settled_on'] ?? ''), 'remarks' => (string) ($_POST['remarks'] ?? '')];

if (($_POST['action'] ?? '') === 'reopen') {
    $open = CASE_OPEN;
    run($db, 'UPDATE ms_incident SET status = ?, settled_on = NULL, settlement_remarks = NULL WHERE incident_id = ?', 'ii', $open, $id);
    app_redirect($back, true, "Case #$id is open again. Its offenders are blocked from clearances until it is settled.");
}

if (($_POST['action'] ?? '') === 'settle') {
    $outcome = (int) ($_POST['outcome'] ?? -1);
    $date = (string) ($_POST['settled_on'] ?? '');
    $remarks = trim((string) ($_POST['remarks'] ?? ''));
    $d = DateTime::createFromFormat('!Y-m-d', $date);
    if (!in_array($outcome, CASE_SETTLED, true) && $outcome !== CASE_CERTIFIED) {
        app_redirect($back, false, 'Choose how the case ended.', $old);
    }
    if (!$d || $d->format('Y-m-d') !== $date || $date > date('Y-m-d')) {
        app_redirect($back, false, 'Enter the date it was settled (today or earlier).', $old);
    }
    if ($case['date_incident'] > '1000-01-01' && $date < $case['date_incident']) {
        app_redirect($back, false, 'The settlement date cannot be before the incident (' . date('F j, Y', strtotime($case['date_incident'])) . ').', $old);
    }
    if (strlen($remarks) > 2000) {
        app_redirect($back, false, 'Keep the remarks under 2,000 characters.', $old);
    }
    run($db, 'UPDATE ms_incident SET status = ?, settled_on = ?, settlement_remarks = ? WHERE incident_id = ?', 'issi', $outcome, $date, $remarks, $id);
    app_redirect($back, true, $outcome === CASE_CERTIFIED
        ? "Case #$id was certified to file action. Its offenders stay blocked from clearances."
        : "Case #$id is settled: " . case_status_name($outcome) . '. Its offenders can get clearances again (if they have no other open case).');
}
app_redirect($back, false, '');
