<?php
// One blotter case before the Lupon: parties, where it stands in the KP process, and
// its hearings. Schedule, edit and record the outcome of hearings in popups; a settled
// hearing settles the case, a failed conciliation can certify it to file action.
//   case.php?id=33
require __DIR__ . '/kp_lib.php';

$id = (int) ($_GET['id'] ?? 0);
$case = one_row($db, 'SELECT * FROM ms_incident WHERE incident_id = ?', 'i', $id);
if ($case && !($case['date_incident'] > '1000-01-01')) {
    $case['date_incident'] = null; // 0000-00-00 from old saves: no date on record
}
if (!$case) {
    header('Location: hearings.php');
    exit;
}
$self = 'case.php?id=' . $id;
$status = $case['status'] === null ? CASE_OPEN : (int) $case['status'];
$open = !case_is_settled($status) && $status !== CASE_CERTIFIED;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!app_token_ok()) {
        app_redirect($self, false, 'The page expired. Please try again.');
    }
    $action = $_POST['action'] ?? '';
    $hid = (int) ($_POST['hearing_id'] ?? 0);

    if ($action === 'save') {
        $old = ['form' => 'hearing'] + array_map('strval', array_intersect_key($_POST, array_flip(['hearing_id', 'stage', 'date', 'time', 'venue', 'presiding', 'summons_served_on'])));
        $stage = (string) ($_POST['stage'] ?? '');
        $date = (string) ($_POST['date'] ?? '');
        $time = (string) ($_POST['time'] ?? '');
        $venue = clean_name($_POST['venue'] ?? '');
        $presiding = clean_name($_POST['presiding'] ?? '');
        $servedRaw = (string) ($_POST['summons_served_on'] ?? '');
        $d = DateTime::createFromFormat('!Y-m-d H:i', "$date $time");
        if (!isset(KP_STAGES[$stage])) {
            app_redirect($self, false, 'Choose mediation, conciliation or arbitration.', $old);
        }
        if (!$d || $d->format('Y-m-d H:i') !== "$date $time") {
            app_redirect($self, false, 'Enter the date and time of the hearing.', $old);
        }
        if ($case['date_incident'] && $date < $case['date_incident']) {
            app_redirect($self, false, 'A hearing cannot be before the incident (' . kp_date($case['date_incident']) . ').', $old);
        }
        if (strlen($venue) > 150 || strlen($presiding) > 150) {
            app_redirect($self, false, 'The venue or the name of who presides is too long.', $old);
        }
        $served = null;
        if ($servedRaw !== '') {
            $s = DateTime::createFromFormat('!Y-m-d', $servedRaw);
            if (!$s || $s->format('Y-m-d') !== $servedRaw || $servedRaw > date('Y-m-d') || $servedRaw > $date) {
                app_redirect($self, false, 'The summons is served on or before the hearing, and not after today.', $old);
            }
            $served = $servedRaw;
        }
        $at = $d->format('Y-m-d H:i:00');
        if (one_row($db, 'SELECT 1 FROM kp_hearing WHERE incident_id = ? AND hearing_at = ? AND hearing_id <> ?', 'isi', $id, $at, $hid)) {
            app_redirect($self, false, 'This case already has a hearing at that date and time.', $old);
        }
        if ($hid) {
            run($db, 'UPDATE kp_hearing SET stage = ?, hearing_at = ?, venue = ?, presiding = ?, summons_served_on = ? WHERE hearing_id = ? AND incident_id = ?',
                'sssssii', $stage, $at, $venue, $presiding, $served, $hid, $id);
            app_redirect($self, true, 'Hearing saved.');
        }
        if (!$open) {
            app_redirect($self, false, 'This case is already closed. Reopen it on the incident list before scheduling a hearing.', $old);
        }
        run($db, 'INSERT INTO kp_hearing (incident_id, stage, hearing_at, venue, presiding, summons_served_on, outcome, notes) VALUES (?, ?, ?, ?, ?, ?, \'Scheduled\', \'\')',
            'isssss', $id, $stage, $at, $venue, $presiding, $served);
        app_redirect($self, true, "$stage hearing scheduled for " . $d->format('F j, Y \a\t g:i A') . '. Print the summons for the respondents.');
    }

    if ($action === 'outcome') {
        $h = one_row($db, 'SELECT * FROM kp_hearing WHERE hearing_id = ? AND incident_id = ?', 'ii', $hid, $id);
        $outcome = (string) ($_POST['outcome'] ?? '');
        $notes = trim((string) ($_POST['notes'] ?? ''));
        $old = ['form' => 'outcome', 'hearing_id' => (string) $hid, 'outcome' => $outcome, 'notes' => $notes, 'certify' => !empty($_POST['certify']) ? '1' : ''];
        if (!$h) {
            app_redirect($self, false, 'That hearing no longer exists.');
        }
        if (!in_array($outcome, KP_OUTCOMES, true)) {
            app_redirect($self, false, 'Choose what happened at the hearing.', $old);
        }
        $heldOn = substr($h['hearing_at'], 0, 10);
        if (!in_array($outcome, ['Scheduled', 'Postponed'], true) && $heldOn > date('Y-m-d')) {
            app_redirect($self, false, 'This hearing is on ' . kp_date($heldOn) . '; record what happened after it is held.', $old);
        }
        if (strlen($notes) > 5000) {
            app_redirect($self, false, 'The notes are too long.', $old);
        }
        run($db, 'UPDATE kp_hearing SET outcome = ?, notes = ? WHERE hearing_id = ?', 'ssi', $outcome, $notes, $hid);
        if ($outcome === 'Settled' && $open) {
            // The settlement closes the case (KP Form 16, amicable settlement / award).
            $newStatus = KP_SETTLED_STATUS[$h['stage']];
            $remarks = ($notes !== '' ? $notes : 'Settled at the ' . strtolower($h['stage']) . ' hearing.');
            run($db, 'UPDATE ms_incident SET status = ?, settled_on = ?, settlement_remarks = ? WHERE incident_id = ?', 'issi', $newStatus, $heldOn, $remarks, $id);
            app_redirect($self, true, 'Recorded. The case is settled: ' . case_status_name($newStatus) . '. Its respondents can get clearances again (if they have no other open case).');
        }
        if ($outcome === 'Failed' && $open && !empty($_POST['certify'])) {
            $remarks = $notes !== '' ? $notes : 'No settlement at the ' . strtolower($h['stage']) . '; certified to file action.';
            $certified = CASE_CERTIFIED;
            run($db, 'UPDATE ms_incident SET status = ?, settled_on = ?, settlement_remarks = ? WHERE incident_id = ?', 'issi', $certified, $heldOn, $remarks, $id);
            app_redirect($self, true, 'Recorded. The case is certified to file action (KP Form 20); its respondents stay blocked from clearances.');
        }
        app_redirect($self, true, 'Recorded: ' . strtolower($outcome) . '.' . ($outcome === 'Failed' && $h['stage'] === 'Mediation' ? ' Constitute the Pangkat and schedule the conciliation.' : ''));
    }

    if ($action === 'delete') {
        run($db, 'DELETE FROM kp_hearing WHERE hearing_id = ? AND incident_id = ?', 'ii', $hid, $id);
        app_redirect($self, true, 'Hearing removed.');
    }
    app_redirect($self, false, '');
}

$flash = app_take_flash();
$reopen = ($flash && !$flash[0] && $flash[2]) ? $flash[2] : null;
$hearings = all_rows($db, 'SELECT * FROM kp_hearing WHERE incident_id = ? ORDER BY hearing_at, hearing_id', 'i', $id);
$parties = kp_parties($db, $id);
$progress = kp_progress($hearings, $open);
$captain = one_row($db, "SELECT Fullname FROM accounts WHERE Position = 'Barangay Captain' LIMIT 1")['Fullname'] ?? '';
// The next stage to schedule: conciliation after a failed mediation, else what is under way.
$failed = array_column(array_filter($hearings, function ($h) { return $h['outcome'] === 'Failed'; }), 'stage');
$nextStage = in_array('Mediation', $failed, true) ? 'Conciliation' : ($progress['stage'] ?? 'Mediation');
$stamp = $open ? ['badge-open', 'Open'] : ($status === CASE_CERTIFIED ? ['badge-cert', 'Certified to file action'] : ['badge-settled', 'Settled']);
$outcomeClass = ['Settled' => 'text-bg-success', 'Failed' => 'text-bg-danger', 'Scheduled' => 'text-bg-secondary', 'Postponed' => 'text-bg-warning',
                 'Held, continued' => 'text-bg-secondary', 'Complainant absent' => 'text-bg-warning', 'Respondent absent' => 'text-bg-warning'];
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo app_head('Case #' . $id); ?>
</head>
<body>
    <?php echo app_alert($flash); ?>
    <p class="mb-2"><a href="hearings.php">&lsaquo; Hearings</a> <span class="text-secondary mx-1">&middot;</span> <a href="incident.php">Incident list</a></p>

    <div class="card mb-3">
        <div class="card-body">
            <div class="d-flex flex-wrap align-items-baseline gap-2 mb-2">
                <h2 class="h5 mb-0">Barangay Case No. <?php echo $id; ?>: <?php echo e($case['incident_title'] ?: 'Untitled'); ?></h2>
                <span class="badge <?php echo $open ? 'text-bg-danger' : ($status === CASE_CERTIFIED ? 'text-bg-warning' : 'text-bg-success'); ?>"><?php echo e($stamp[1]); ?></span>
            </div>
            <dl class="mine mb-0">
                <dt>Complainant</dt><dd><?php echo $parties['complainants'] ? e(implode(', ', $parties['complainants'])) : '<span class="text-secondary">none recorded</span>'; ?></dd>
                <dt>Respondent</dt><dd><?php echo $parties['respondents'] ? e(implode(', ', $parties['respondents'])) : '<span class="text-secondary">none recorded</span>'; ?></dd>
                <dt>Incident</dt><dd><?php echo e(trim(($case['case_incident'] ?? '') . ($case['date_incident'] ? ', ' . kp_date($case['date_incident'], 'F j, Y') : ''), ', ')); ?></dd>
                <dt>Reported</dt><dd><?php echo e(kp_date($case['date_reported'], 'F j, Y')); ?></dd>
<?php if (!$open) { ?>
                <dt>Outcome</dt><dd><?php echo e(case_status_name($status)); ?><?php echo $case['settled_on'] ? ', ' . e(kp_date($case['settled_on'], 'F j, Y')) : ''; ?><?php echo $case['settlement_remarks'] ? '<div class="small text-secondary">' . e($case['settlement_remarks']) . '</div>' : ''; ?></dd>
<?php } ?>
            </dl>
        </div>
    </div>

<?php if ($progress) { ?>
    <div class="alert <?php echo $progress['overdue'] ? 'alert-warning' : 'alert-success'; ?>" role="status" id="kpProgress"><?php echo e($progress['text']); ?></div>
<?php } elseif ($open && !$hearings) { ?>
    <div class="alert alert-warning" role="status" id="kpProgress">No hearing yet. The Punong Barangay summons the respondents and mediates within 15 days of the first meeting.</div>
<?php } ?>

    <div class="card">
        <div class="card-header d-flex flex-wrap align-items-center gap-2">
            <h3 class="h6 mb-0">Hearings <span class="fw-normal text-secondary"><?php echo count($hearings); ?></span></h3>
<?php if ($open) { ?>
            <button class="btn btn-sm btn-primary ms-auto js-hearing" type="button" data-row="<?php echo e(json_encode(['stage' => $nextStage])); ?>">Schedule a hearing</button>
<?php } ?>
        </div>
<?php if (!$hearings) { ?>
        <div class="card-body text-secondary"><?php echo $open ? 'No hearings yet. Schedule the first one, then print the summons for the respondents.' : 'No hearings were recorded for this case.'; ?></div>
<?php } else { ?>
        <div class="table-responsive">
            <table class="table align-middle mb-0" id="hearings">
                <thead><tr><th>When</th><th>Stage</th><th>Venue and presiding</th><th>Summons</th><th>Outcome</th><th><span class="visually-hidden">Actions</span></th></tr></thead>
                <tbody>
<?php foreach ($hearings as $h) {
        $row = ['hearing_id' => (string) $h['hearing_id'], 'stage' => $h['stage'], 'date' => substr($h['hearing_at'], 0, 10), 'time' => substr($h['hearing_at'], 11, 5),
                'venue' => $h['venue'], 'presiding' => $h['presiding'], 'summons_served_on' => (string) $h['summons_served_on'], 'outcome' => $h['outcome'], 'notes' => $h['notes']]; ?>
                    <tr>
                        <td class="text-nowrap"><?php echo e(date('D, M j, Y', strtotime($h['hearing_at']))); ?><div class="small text-secondary"><?php echo e(date('g:i A', strtotime($h['hearing_at']))); ?></div></td>
                        <td><?php echo e($h['stage']); ?></td>
                        <td><?php echo $h['venue'] !== '' ? e($h['venue']) : '<span class="text-secondary">no venue</span>'; ?><?php echo $h['presiding'] !== '' ? '<div class="small text-secondary">' . e($h['presiding']) . '</div>' : ''; ?></td>
                        <td class="text-nowrap"><?php echo $h['summons_served_on'] ? 'Served ' . e(kp_date($h['summons_served_on'])) : '<span class="text-secondary">not yet served</span>'; ?></td>
                        <td><span class="badge <?php echo $outcomeClass[$h['outcome']] ?? 'text-bg-secondary'; ?>"><?php echo e($h['outcome']); ?></span><?php echo $h['notes'] !== '' ? '<div class="small text-secondary hearing-notes">' . e($h['notes']) . '</div>' : ''; ?></td>
                        <td class="text-end text-nowrap">
                            <button class="btn btn-sm btn-primary js-outcome" type="button" data-row="<?php echo e(json_encode($row)); ?>">Record outcome</button>
                            <a class="btn btn-sm btn-outline-primary" target="_blank" href="summons.php?hearing=<?php echo (int) $h['hearing_id']; ?>">Summons</a>
                            <div class="btn-group">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="More for this hearing"><i class="bi bi-three-dots" aria-hidden="true"></i></button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><button class="dropdown-item js-hearing" type="button" data-row="<?php echo e(json_encode($row)); ?>">Edit date, venue or summons</button></li>
                                    <li><button class="dropdown-item text-danger js-delete" type="button" data-id="<?php echo (int) $h['hearing_id']; ?>">Remove hearing</button></li>
                                </ul>
                            </div>
                        </td>
                    </tr>
<?php } ?>
                </tbody>
            </table>
        </div>
<?php } ?>
    </div>

    <div class="modal fade" id="hearingModal" tabindex="-1" aria-labelledby="hearingTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="hearingForm">
                <div class="modal-header"><h2 class="modal-title h5" id="hearingTitle">Schedule a hearing</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                <div class="modal-body">
<?php if ($reopen && $reopen['form'] === 'hearing') { ?>
                    <div class="alert alert-danger" role="alert"><?php echo e($flash[1]); ?></div>
<?php } ?>
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="hearing_id" value="0">
                    <div class="mb-3">
                        <label class="form-label required" for="h_stage">Stage</label>
                        <select class="form-select" id="h_stage" name="stage" required>
<?php foreach (KP_STAGES as $k => $label) { ?>
                            <option value="<?php echo $k; ?>"><?php echo e($label); ?></option>
<?php } ?>
                        </select>
                    </div>
                    <div class="row g-3">
                        <div class="col-7"><label class="form-label required" for="h_date">Date</label><input class="form-control" type="date" id="h_date" name="date" required<?php echo $case['date_incident'] ? ' min="' . e($case['date_incident']) . '"' : ''; ?>></div>
                        <div class="col-5"><label class="form-label required" for="h_time">Time</label><input class="form-control" type="time" id="h_time" name="time" required></div>
                        <div class="col-sm-6"><label class="form-label" for="h_venue">Venue</label><input class="form-control" id="h_venue" name="venue" maxlength="150"></div>
                        <div class="col-sm-6"><label class="form-label" for="h_presiding">Presiding</label><input class="form-control" id="h_presiding" name="presiding" maxlength="150"></div>
                        <div class="col-sm-6"><label class="form-label" for="h_served">Summons served on</label><input class="form-control" type="date" id="h_served" name="summons_served_on" max="<?php echo date('Y-m-d'); ?>"><div class="form-text">Fill in once the respondents have received it.</div></div>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary" id="hearingSave">Schedule</button></div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="outcomeModal" tabindex="-1" aria-labelledby="outcomeTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="outcomeForm">
                <div class="modal-header"><h2 class="modal-title h5" id="outcomeTitle">Outcome of the hearing</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                <div class="modal-body">
<?php if ($reopen && $reopen['form'] === 'outcome') { ?>
                    <div class="alert alert-danger" role="alert"><?php echo e($flash[1]); ?></div>
<?php } ?>
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="outcome">
                    <input type="hidden" name="hearing_id" value="0">
                    <input type="hidden" name="stage" value="">
                    <div class="mb-3">
                        <label class="form-label required" for="o_outcome">What happened</label>
                        <select class="form-select" id="o_outcome" name="outcome" required>
<?php foreach (KP_OUTCOMES as $o) { ?>
                            <option><?php echo e($o); ?></option>
<?php } ?>
                        </select>
                        <div class="form-text" id="outcomeHelp"></div>
                    </div>
                    <div class="form-check mb-3" id="certifyBox" hidden>
                        <input class="form-check-input" type="checkbox" id="o_certify" name="certify" value="1">
                        <label class="form-check-label" for="o_certify">Issue the certification to file action now (KP Form 20). The respondents stay blocked from clearances.</label>
                    </div>
                    <div><label class="form-label" for="o_notes">Notes</label><textarea class="form-control" id="o_notes" name="notes" rows="4" maxlength="5000" placeholder="Terms agreed, who attended, or why it was reset"></textarea></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Save</button></div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="confirmForm">
                <div class="modal-header"><h2 class="modal-title h5" id="confirmTitle">Remove hearing</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                <div class="modal-body">
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="hearing_id">
                    <p class="mb-0">Remove this hearing from the case? Use this for a mistaken entry; a hearing that did not push through should be marked Postponed.</p>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-danger">Remove</button></div>
            </form>
        </div>
    </div>

<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    var modal = function (id) { return bootstrap.Modal.getOrCreateInstance(document.getElementById(id)); };
    var hf = document.getElementById('hearingForm');
    var of = document.getElementById('outcomeForm');
    var caseOpen = <?php echo $open ? 'true' : 'false'; ?>;
    var captain = <?php echo json_encode($captain ? $captain . ' (Punong Barangay)' : 'Punong Barangay', $jsonFlags); ?>;
    var settledAs = <?php echo json_encode(array_map('case_status_name', KP_SETTLED_STATUS), $jsonFlags); ?>;
    function set(form, v) { Object.keys(v).forEach(function (k) { var el = form.querySelector('[name="' + k + '"]'); if (el && typeof v[k] === 'string' && el.type !== 'checkbox') el.value = v[k]; }); }
    function openHearing(v) {
        var editing = v.hearing_id && v.hearing_id !== '0';
        hf.reset();
        set(hf, Object.assign({ hearing_id: '0', venue: 'Barangay Hall', time: '09:00', presiding: (v.stage || 'Mediation') === 'Mediation' ? captain : '' }, v));
        document.getElementById('hearingTitle').textContent = editing ? 'Edit hearing' : 'Schedule a hearing';
        document.getElementById('hearingSave').textContent = editing ? 'Save' : 'Schedule';
        modal('hearingModal').show();
    }
    // A settlement closes the case; a failed stage may end in a certification to file action.
    function syncOutcome() {
        var o = of.elements.outcome.value, stage = of.elements.stage.value;
        var help = '';
        if (o === 'Settled' && caseOpen) help = 'This also marks the case settled: ' + settledAs[stage] + '.';
        if (o === 'Failed' && stage === 'Mediation') help = 'Next: constitute the Pangkat and schedule the conciliation.';
        document.getElementById('outcomeHelp').textContent = help;
        document.getElementById('certifyBox').hidden = !(o === 'Failed' && stage !== 'Mediation' && caseOpen);
    }
    function openOutcome(v) {
        of.reset();
        set(of, v);
        of.elements.certify.checked = v.certify === '1';
        document.getElementById('outcomeTitle').textContent = (v.stage || 'Hearing') + (v.date ? ' of ' + new Date(v.date + 'T00:00').toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric' }) : '');
        syncOutcome();
        modal('outcomeModal').show();
    }
    of.elements.outcome.addEventListener('change', syncOutcome);
    hf.elements.stage.addEventListener('change', function () { if (hf.elements.presiding.value === '' || hf.elements.presiding.value === captain) hf.elements.presiding.value = hf.elements.stage.value === 'Mediation' ? captain : ''; });
    document.querySelectorAll('.modal').forEach(function (el) {
        el.addEventListener('hidden.bs.modal', function () { var a = el.querySelector('.modal-body > .alert'); if (a) a.remove(); });
    });
    document.addEventListener('click', function (ev) {
        var b = ev.target.closest('button');
        if (!b) return;
        if (b.classList.contains('js-hearing')) openHearing(JSON.parse(b.dataset.row || '{}'));
        if (b.classList.contains('js-outcome')) openOutcome(JSON.parse(b.dataset.row));
        if (b.classList.contains('js-delete')) { document.getElementById('confirmForm').elements.hearing_id.value = b.dataset.id; modal('confirmModal').show(); }
    });
<?php if ($reopen && $reopen['form'] === 'hearing') { ?>
    openHearing(<?php echo json_encode($reopen, $jsonFlags); ?>);
<?php } elseif ($reopen && $reopen['form'] === 'outcome') {
    $h = one_row($db, 'SELECT stage, hearing_at FROM kp_hearing WHERE hearing_id = ?', 'i', (int) $reopen['hearing_id']); ?>
    openOutcome(<?php echo json_encode($reopen + ['stage' => $h['stage'] ?? '', 'date' => substr($h['hearing_at'] ?? '', 0, 10)], $jsonFlags); ?>);
<?php } ?>
})();
</script>
</body>
</html>
