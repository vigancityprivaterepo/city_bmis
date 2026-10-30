<?php
// Sessions of the Sangguniang Barangay: date, regular or special, who attended, the
// minutes, and the measures taken up. Secretary adds/edits/deletes in popups.
require __DIR__ . '/lib.php';

$year = (int) ($_GET['y'] ?? 0);
$self = 'sessions.php' . ($year ? '?y=' . $year : '');
$canEdit = sb_can_edit();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$canEdit) {
        app_redirect($self, false, 'Only the Barangay Secretary can change the record.');
    }
    if (!app_token_ok()) {
        app_redirect($self, false, 'The page expired. Please try again.');
    }
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    if ($action === 'delete') {
        $row = one_row($db, 'SELECT session_date, kind FROM sb_session WHERE session_id = ?', 'i', $id);
        if ($row) {
            // Attendance goes with it; measures keep their record but lose the link.
            run($db, 'DELETE FROM sb_session WHERE session_id = ?', 'i', $id);
        }
        app_redirect($self, true, $row ? 'Deleted the ' . strtolower($row['kind']) . ' session of ' . sb_date($row['session_date']) . '.' : '');
    }

    if ($action === 'save') {
        $present = array_map('strval', (array) ($_POST['present'] ?? []));
        $members = (array) ($_POST['member'] ?? []);
        $roles = (array) ($_POST['role'] ?? []);
        $submitted = [];
        foreach ($members as $i => $name) {
            $submitted[] = ['name' => (string) $name, 'role' => (string) ($roles[$i] ?? ''), 'present' => in_array((string) $i, $present, true) ? 1 : 0];
        }
        $old = ['form' => 'session', 'id' => (string) $id, 'session_date' => (string) ($_POST['session_date'] ?? ''), 'kind' => (string) ($_POST['kind'] ?? ''),
                'minutes' => (string) ($_POST['minutes'] ?? ''), 'attendance' => $submitted];
        $date = sb_past_date((string) ($_POST['session_date'] ?? ''));
        $kind = (string) ($_POST['kind'] ?? '');
        $minutes = trim((string) ($_POST['minutes'] ?? ''));
        if (!$date) {
            app_redirect($self, false, 'Enter the date of the session (today or earlier).', $old);
        }
        if (!in_array($kind, SESSION_KINDS, true)) {
            app_redirect($self, false, 'Choose regular or special session.', $old);
        }
        if (strlen($minutes) > 60000) {
            app_redirect($self, false, 'The minutes are too long to save here.', $old);
        }
        if (one_row($db, 'SELECT 1 FROM sb_session WHERE session_date = ? AND kind = ? AND session_id <> ?', 'ssi', $date, $kind, $id)) {
            app_redirect($self, false, "There is already a $kind session recorded on " . sb_date($date) . '.', $old);
        }
        $db->begin_transaction();
        if ($id) {
            run($db, 'UPDATE sb_session SET session_date = ?, kind = ?, minutes = ? WHERE session_id = ?', 'sssi', $date, $kind, $minutes, $id);
            run($db, 'DELETE FROM sb_session_attendance WHERE session_id = ?', 'i', $id);
        } else {
            run($db, 'INSERT INTO sb_session (session_date, kind, minutes) VALUES (?, ?, ?)', 'sss', $date, $kind, $minutes);
            $id = (int) $db->insert_id;
        }
        foreach ($members as $i => $name) {
            $name = clean_name($name);
            if ($name === '' || strlen($name) > 150) {
                continue;
            }
            $role = substr(clean_name($roles[$i] ?? ''), 0, 100);
            $here = in_array((string) $i, $present, true) ? 1 : 0;
            run($db, 'INSERT IGNORE INTO sb_session_attendance (session_id, name, role, present) VALUES (?, ?, ?, ?)', 'issi', $id, $name, $role, $here);
        }
        $db->commit();
        app_redirect($self, true, "Saved the $kind session of " . sb_date($date) . '.');
    }
    app_redirect($self, false, '');
}

$flash = app_take_flash();
$reopen = ($flash && !$flash[0] && $flash[2]) ? $flash[2] : null;

$sessions = all_rows($db, 'SELECT * FROM sb_session' . ($year ? ' WHERE YEAR(session_date) = ?' : '') . ' ORDER BY session_date DESC, session_id DESC', $year ? 'i' : '', ...($year ? [$year] : []));
$attendance = [];
foreach (all_rows($db, 'SELECT * FROM sb_session_attendance ORDER BY present DESC, name') as $a) {
    $attendance[$a['session_id']][] = $a;
}
$measures = [];
foreach (all_rows($db, 'SELECT session_id, kind, number, title FROM sb_measure WHERE session_id IS NOT NULL ORDER BY kind, number') as $m) {
    $measures[$m['session_id']][] = $m;
}
$years = array_column(all_rows($db, 'SELECT DISTINCT YEAR(session_date) AS y FROM sb_session ORDER BY y DESC'), 'y');
// Attendance list for a new session: today's council members.
$members = sb_members($db);
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo app_head('Sessions & minutes'); ?>
</head>
<body>
    <?php echo app_alert($flash); ?>
<?php
    $kindCount = ['Regular' => 0, 'Special' => 0];
    $taken = 0;
    foreach ($sessions as $s) {
        $kindCount[$s['kind']] = ($kindCount[$s['kind']] ?? 0) + 1;
        $taken += count($measures[(int) $s['session_id']] ?? []);
    }
    echo ui_actions($canEdit ? '<button class="btn btn-primary js-session" type="button"><i class="bi bi-plus-lg" aria-hidden="true"></i> Record a session</button>' : '');
    echo ui_stats([
        ['label' => $year ? "Sessions in $year" : 'Sessions', 'value' => count($sessions), 'icon' => 'calendar3', 'tone' => 'ink'],
        ['label' => 'Regular', 'value' => $kindCount['Regular'], 'icon' => 'calendar-check-fill', 'tone' => 'green'],
        ['label' => 'Special', 'value' => $kindCount['Special'], 'icon' => 'calendar-event-fill', 'tone' => 'amber'],
        ['label' => 'Measures taken up', 'value' => $taken, 'icon' => 'file-earmark-text-fill', 'tone' => 'teal'],
    ]);
    $filter = '<form method="get" class="d-flex flex-wrap align-items-end gap-2"><div><label class="form-label" for="y">Year</label><select class="form-select" id="y" name="y"><option value="">All years</option>';
    foreach ($years as $yy) {
        $filter .= '<option value="' . (int) $yy . '"' . ((int) $yy === $year ? ' selected' : '') . '>' . (int) $yy . '</option>';
    }
    $filter .= '</select></div><button class="btn btn-primary" type="submit">Apply</button>' . ($year ? '<a class="btn btn-link" href="sessions.php">Clear</a>' : '') . '</form>';
    echo ui_toolbar('sessions', $filter, 'sessions', 'Search sessions and minutes', (bool) $year);
?>
<?php if (!$sessions) { ?>
    <div class="list-empty"><?php echo $canEdit ? 'No sessions recorded yet. After each session, record who attended and the minutes; measures can then be linked to it.' : 'No sessions recorded yet.'; ?></div>
<?php } else { ?>
    <div class="table-responsive">
        <table class="table list-rows" data-list="sessions" id="sessions">
            <thead><tr><th>Session</th><th>Attendance</th><th>Measures taken up</th><th>Minutes</th><th data-no-export><span class="visually-hidden">Action</span></th></tr></thead>
            <tbody>
<?php foreach ($sessions as $s) {
        $sid = (int) $s['session_id'];
        $att = $attendance[$sid] ?? [];
        $here = array_values(array_filter($att, function ($a) { return (int) $a['present'] === 1; }));
        $away = array_values(array_filter($att, function ($a) { return (int) $a['present'] === 0; }));
        $data = ['id' => (string) $sid, 'session_date' => $s['session_date'], 'kind' => $s['kind'], 'minutes' => $s['minutes'],
                 'attendance' => array_map(function ($a) { return ['name' => $a['name'], 'role' => $a['role'], 'present' => (int) $a['present']]; }, $att)]; ?>
                <tr>
                    <td><div class="row-name"><span class="row-icon" aria-hidden="true"><i class="bi bi-calendar3"></i></span><div><div class="row-title"><?php echo e(sb_date($s['session_date'], 'l, F j, Y')); ?></div><div class="row-sub"><?php echo e($s['kind']); ?> session</div></div></div></td>
                    <td><?php echo count($here); ?> of <?php echo count($att); ?> present</td>
                    <td><?php echo count($measures[$sid] ?? []); ?></td>
                    <td data-export="<?php echo e($s['minutes']); ?>"><?php echo $s['minutes'] !== '' ? '<span class="badge text-bg-success">Written</span>' : '<span class="badge text-bg-secondary">Not yet</span>'; ?></td>
                    <td class="row-actions">
                        <button class="btn btn-sm btn-primary js-view" type="button" data-id="<?php echo $sid; ?>" data-title="<?php echo e($s['kind'] . ' session, ' . sb_date($s['session_date'])); ?>">View</button>
<?php if ($canEdit) { ?>
                        <div class="btn-group">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="More for this session"><i class="bi bi-three-dots" aria-hidden="true"></i></button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><button class="dropdown-item js-session" type="button" data-row="<?php echo e(json_encode($data)); ?>">Edit</button></li>
                                <li><button class="dropdown-item text-danger js-delete" type="button" data-id="<?php echo $sid; ?>" data-name="<?php echo e(strtolower($s['kind']) . ' session of ' . sb_date($s['session_date'])); ?>">Delete</button></li>
                            </ul>
                        </div>
<?php } ?>
                        <template id="session-<?php echo $sid; ?>">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <h3 class="h6">Present</h3>
                                    <ul class="list-unstyled small mb-2"><?php foreach ($here as $a) { ?><li><?php echo e($a['name']); ?><?php echo $a['role'] !== '' ? ' <span class="text-secondary">(' . e($a['role']) . ')</span>' : ''; ?></li><?php } ?><?php echo $here ? '' : '<li class="text-secondary">none recorded</li>'; ?></ul>
<?php if ($away) { ?>
                                    <h3 class="h6">Absent</h3>
                                    <ul class="list-unstyled small mb-0"><?php foreach ($away as $a) { ?><li><?php echo e($a['name']); ?></li><?php } ?></ul>
<?php } ?>
                                </div>
                                <div class="col-md-8">
                                    <h3 class="h6">Minutes</h3>
                                    <div class="session-minutes small"><?php echo $s['minutes'] !== '' ? e($s['minutes']) : '<span class="text-secondary">No minutes written yet.</span>'; ?></div>
<?php if (isset($measures[$sid])) { ?>
                                    <h3 class="h6 mt-3">Measures taken up</h3>
                                    <ul class="small mb-0"><?php foreach ($measures[$sid] as $m) { ?><li><?php echo e($m['kind'] . ' No. ' . $m['number'] . ': ' . $m['title']); ?></li><?php } ?></ul>
<?php } ?>
                                </div>
                            </div>
                        </template>
                    </td>
                </tr>
<?php } ?>
            </tbody>
        </table>
    </div>
    <?php echo ui_pager('sessions'); ?>
<?php } ?>

    <div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header"><h2 class="modal-title h5" id="viewTitle">Session</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                <div class="modal-body" id="viewBody"></div>
            </div>
        </div>
    </div>

<?php if ($canEdit) { ?>
    <div class="modal fade" id="sessionModal" tabindex="-1" aria-labelledby="sessionTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="sessionForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="sessionTitle">Record a session</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
<?php if ($reopen) { ?>
                    <div class="alert alert-danger" role="alert"><?php echo e($flash[1]); ?></div>
<?php } ?>
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="id" value="0">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label required" for="s_date">Date</label>
                            <input class="form-control" type="date" id="s_date" name="session_date" max="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label required" for="s_kind">Type</label>
                            <select class="form-select" id="s_kind" name="kind" required>
<?php foreach (SESSION_KINDS as $k) { ?>
                                <option><?php echo $k; ?></option>
<?php } ?>
                            </select>
                        </div>
                        <fieldset class="col-12">
                            <legend class="form-label fs-6">Attendance <span class="text-secondary fw-normal small">(tick who was present)</span></legend>
                            <div id="attendance" class="attendance"></div>
                        </fieldset>
                        <div class="col-12">
                            <label class="form-label" for="s_minutes">Minutes</label>
                            <textarea class="form-control" id="s_minutes" name="minutes" rows="8" placeholder="Call to order, approval of the previous minutes, matters taken up, adjournment"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="sessionSave">Save</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="confirmForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="confirmTitle">Delete session</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id">
                    <p class="mb-0" id="confirmText"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>
<?php } ?>

<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('click', function (ev) {
    var b = ev.target.closest('.js-view');
    if (!b) return;
    var body = document.getElementById('viewBody');
    body.textContent = '';
    body.appendChild(document.getElementById('session-' + b.dataset.id).content.cloneNode(true));
    document.getElementById('viewTitle').textContent = b.dataset.title;
    bootstrap.Modal.getOrCreateInstance(document.getElementById('viewModal')).show();
});
</script>
<?php if ($canEdit) { ?>
<script>
(function () {
    var sf = document.getElementById('sessionForm');
    var members = <?php echo json_encode(array_map(function ($name, $role) { return ['name' => $name, 'role' => $role, 'present' => 1]; }, array_keys($members), array_values($members)), $jsonFlags); ?>;
    var modal = function (id) { return bootstrap.Modal.getOrCreateInstance(document.getElementById(id)); };
    // One row per council member: tick box, name, role (hidden inputs carry name and role).
    function drawAttendance(list) {
        var box = document.getElementById('attendance');
        box.textContent = '';
        if (!list.length) {
            box.innerHTML = '<p class="small text-secondary mb-0">No council members have accounts yet, so there is no one to mark.</p>';
            return;
        }
        list.forEach(function (m, i) {
            var row = document.createElement('div');
            row.className = 'form-check';
            row.innerHTML = '<input class="form-check-input" type="checkbox" name="present[]" id="att' + i + '" value="' + i + '">'
                + '<label class="form-check-label" for="att' + i + '"></label>'
                + '<input type="hidden" name="member[' + i + ']"><input type="hidden" name="role[' + i + ']">';
            row.querySelector('label').textContent = m.name + (m.role ? ' (' + m.role + ')' : '');
            row.querySelector('input[type=checkbox]').checked = !!m.present;
            row.querySelector('input[name="member[' + i + ']"]').value = m.name;
            row.querySelector('input[name="role[' + i + ']"]').value = m.role || '';
            box.appendChild(row);
        });
    }
    function openSession(v) {
        var editing = v.id && v.id !== '0';
        sf.elements.id.value = v.id || '0';
        sf.elements.session_date.value = v.session_date || '';
        sf.elements.kind.value = v.kind || 'Regular';
        sf.elements.minutes.value = v.minutes || '';
        // An existing session keeps the attendance as recorded; a new one lists today's council.
        var list = v.attendance && v.attendance.length ? v.attendance : members.map(function (m) { return Object.assign({}, m); });
        drawAttendance(list);
        document.getElementById('sessionTitle').textContent = editing ? 'Edit session' : 'Record a session';
        document.getElementById('sessionSave').textContent = editing ? 'Save changes' : 'Save';
        modal('sessionModal').show();
    }
    document.getElementById('sessionModal').addEventListener('hidden.bs.modal', function () { var a = sf.querySelector('.modal-body > .alert'); if (a) a.remove(); });
    document.addEventListener('click', function (ev) {
        var b = ev.target.closest('button');
        if (!b) return;
        if (b.classList.contains('js-session')) {
            openSession(JSON.parse(b.dataset.row || '{}'));
        } else if (b.classList.contains('js-delete')) {
            document.getElementById('confirmForm').elements.id.value = b.dataset.id;
            document.getElementById('confirmText').textContent = 'Delete the ' + b.dataset.name + ', with its attendance and minutes? Measures linked to it stay in the record.';
            modal('confirmModal').show();
        }
    });
<?php if ($reopen) { ?>
    openSession(<?php echo json_encode($reopen, $jsonFlags); ?>);
<?php } ?>
})();
</script>
<?php } ?>
</body>
</html>
