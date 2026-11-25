<?php
// Barangay Officials: who holds which position, and for which term. One row per term in
// brgy_official_detail (resident, position, start and end of term); the resident's
// position_ID is kept in step, since the clearance printouts read it. The Secretary adds,
// edits and removes; everyone else with the module reads the list.
require_once __DIR__ . '/../layout/app.php';
app_require_module('officials');

$self = 'index.php';
$canEdit = ($_SESSION['position'] ?? '') === 'Barangay Secretary';
const OFFICIAL_RESIDENT_POSITION = 1; // ref_position "Barangay Resident": no office

$positions = [];
foreach (all_rows($db, 'SELECT position_ID, position_Name FROM ref_position WHERE position_ID <> ? ORDER BY position_ID', 'i', OFFICIAL_RESIDENT_POSITION) as $p) {
    // "Barangay Official in Finance" reads better as "Councilor, Finance".
    $name = preg_replace('/^Barangay Official in (.+)$/', 'Councilor, $1', $p['position_Name']);
    $positions[(int) $p['position_ID']] = $name === 'Barangay Official' ? 'Councilor' : $name;
}
$residents = [];
foreach (all_rows($db, "SELECT res_ID, res_fName, res_mName, res_lName FROM resident_detail WHERE Status = 'Active' AND res_ID NOT IN (SELECT res_ID FROM resident_death) ORDER BY res_lName, res_fName") as $r) {
    $residents[(int) $r['res_ID']] = clean_name($r['res_fName'] . ' ' . $r['res_mName'] . ' ' . $r['res_lName']);
}

// The resident's position follows their latest remaining term, or goes back to none.
function official_sync_position($db, $resId) {
    $last = one_row($db, 'SELECT commitee_assignID FROM brgy_official_detail WHERE res_ID = ? ORDER BY official_End IS NULL DESC, official_End DESC, official_ID DESC LIMIT 1', 'i', $resId);
    $pos = $last ? (int) $last['commitee_assignID'] : OFFICIAL_RESIDENT_POSITION;
    run($db, 'UPDATE resident_detail SET position_ID = ? WHERE res_ID = ?', 'ii', $pos, $resId);
}

function official_date($s) {
    $d = DateTime::createFromFormat('!Y-m-d', (string) $s);
    return $d && $d->format('Y-m-d') === $s ? $s : null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$canEdit) {
        app_redirect($self, false, 'Only the Barangay Secretary can change the officials.');
    }
    if (!app_token_ok()) {
        app_redirect($self, false, 'The page expired. Please try again.');
    }
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    if ($action === 'remove') {
        $row = one_row($db, 'SELECT res_ID FROM brgy_official_detail WHERE official_ID = ?', 'i', $id);
        if ($row) {
            run($db, 'DELETE FROM brgy_official_detail WHERE official_ID = ?', 'i', $id);
            official_sync_position($db, (int) $row['res_ID']);
        }
        app_redirect($self, true, 'Removed the term.');
    }

    if ($action === 'add' || $action === 'edit') {
        $old = ['form' => $action, 'id' => (string) $id, 'resident' => $_POST['resident'] ?? '', 'position' => $_POST['position'] ?? '',
                'start' => $_POST['start'] ?? '', 'end' => $_POST['end'] ?? ''];
        $position = (int) ($_POST['position'] ?? 0);
        $start = official_date($_POST['start'] ?? '');
        $end = ($_POST['end'] ?? '') === '' ? null : official_date($_POST['end']);
        if (!isset($positions[$position])) {
            app_redirect($self, false, 'Choose the position.', $old);
        }
        if (!$start || (($_POST['end'] ?? '') !== '' && !$end)) {
            app_redirect($self, false, 'Enter the start of the term (and its end, if known) as dates.', $old);
        }
        if ($end && $end < $start) {
            app_redirect($self, false, 'The term cannot end before it starts.', $old);
        }

        if ($action === 'add') {
            $resId = preg_match('/\(#(\d+)\)\s*$/', (string) ($_POST['resident'] ?? ''), $m) && isset($residents[(int) $m[1]]) ? (int) $m[1] : 0;
            if (!$resId) {
                app_redirect($self, false, 'Pick the official from the resident list.', $old);
            }
            $current = one_row($db, 'SELECT official_ID FROM brgy_official_detail WHERE res_ID = ? AND (official_End IS NULL OR official_End >= CURDATE())', 'i', $resId);
            if ($current) {
                app_redirect($self, false, $residents[$resId] . ' already holds a current term. Edit that term instead.', $old);
            }
            run($db, 'INSERT INTO brgy_official_detail (res_ID, commitee_assignID, official_Start, official_End, visibility) VALUES (?, ?, ?, ?, 1)', 'iiss', $resId, $position, $start, $end);
            official_sync_position($db, $resId);
            app_redirect($self, true, 'Added ' . $residents[$resId] . ' as ' . $positions[$position] . '.');
        }

        $row = one_row($db, 'SELECT res_ID FROM brgy_official_detail WHERE official_ID = ?', 'i', $id);
        if (!$row) {
            app_redirect($self, false, 'That term no longer exists.');
        }
        run($db, 'UPDATE brgy_official_detail SET commitee_assignID = ?, official_Start = ?, official_End = ? WHERE official_ID = ?', 'issi', $position, $start, $end, $id);
        official_sync_position($db, (int) $row['res_ID']);
        app_redirect($self, true, 'Saved the term.');
    }
    app_redirect($self, false, 'Unknown action.');
}

$flash = app_take_flash();
$reopen = ($flash && !$flash[0] && $flash[2]) ? $flash[2] : null;
$show = ($_GET['show'] ?? '') === 'all' ? 'all' : 'current';
$rows = all_rows($db, "SELECT bod.official_ID, bod.res_ID, bod.commitee_assignID, bod.official_Start, bod.official_End,
                              rd.res_fName, rd.res_mName, rd.res_lName,
                              (bod.official_End IS NULL OR bod.official_End >= CURDATE()) AS is_current
                       FROM brgy_official_detail bod
                       LEFT JOIN resident_detail rd ON rd.res_ID = bod.res_ID
                       ORDER BY is_current DESC, bod.commitee_assignID, rd.res_lName, bod.official_Start DESC");
$currentCount = count(array_filter($rows, function ($r) { return (int) $r['is_current'] === 1; }));
if ($show === 'current') {
    $rows = array_values(array_filter($rows, function ($r) { return (int) $r['is_current'] === 1; }));
}
$fmt = function ($d) { return $d ? date('M j, Y', strtotime($d)) : ''; };
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo app_head('Barangay Officials'); ?>
</head>
<body>
    <?php echo app_alert($flash); ?>
<?php
    if ($canEdit) {
        echo ui_actions('<button class="btn btn-primary js-add" type="button">Add official</button>');
    }
    echo ui_stats([
        ['label' => 'Current officials', 'value' => $currentCount, 'href' => 'index.php', 'active' => $show === 'current'],
        ['label' => 'All terms', 'value' => count(all_rows($db, 'SELECT official_ID FROM brgy_official_detail')), 'href' => 'index.php?show=all', 'active' => $show === 'all'],
    ]);
    echo ui_toolbar('officials', '', 'barangay-officials', 'Search officials');
?>
<?php if (!$rows) { ?>
    <div class="list-empty"><?php echo $show === 'current' ? 'No current officials.' : 'No officials recorded.'; ?><?php echo $canEdit ? ' Use Add official.' : ''; ?></div>
<?php } else { ?>
    <div class="table-responsive">
        <table class="table list-rows" data-list="officials">
            <thead><tr><th>Official</th><th>Position</th><th>Term</th><th>Status</th><?php if ($canEdit) { ?><th data-no-export><span class="visually-hidden">Action</span></th><?php } ?></tr></thead>
            <tbody>
<?php foreach ($rows as $r) {
        $name = clean_name($r['res_fName'] . ' ' . $r['res_mName'] . ' ' . $r['res_lName']);
        $name = $name !== '' ? $name : 'Resident #' . (int) $r['res_ID'];
        $pos = $positions[(int) $r['commitee_assignID']] ?? 'No position';
        $data = ['id' => (string) $r['official_ID'], 'name' => $name, 'position' => (string) (int) $r['commitee_assignID'], 'start' => (string) $r['official_Start'], 'end' => (string) $r['official_End']]; ?>
                <tr>
                    <td><div class="row-title"><?php echo e($name); ?></div></td>
                    <td><?php echo e($pos); ?></td>
                    <td class="text-nowrap"><?php echo e($fmt($r['official_Start'])); ?> – <?php echo $r['official_End'] ? e($fmt($r['official_End'])) : '<span class="text-secondary">no end set</span>'; ?></td>
                    <td><span class="badge <?php echo (int) $r['is_current'] ? 'text-bg-success' : 'text-bg-secondary'; ?>"><?php echo (int) $r['is_current'] ? 'Current' : 'Ended'; ?></span></td>
<?php if ($canEdit) { ?>
                    <td class="row-actions">
                        <div class="btn-group">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Actions for <?php echo e($name); ?>"><i class="bi bi-three-dots" aria-hidden="true"></i></button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><button class="dropdown-item js-edit" type="button" data-official="<?php echo e(json_encode($data)); ?>">Edit term</button></li>
                                <li><button class="dropdown-item text-danger js-remove" type="button" data-id="<?php echo (int) $r['official_ID']; ?>" data-name="<?php echo e($name . ', ' . $pos); ?>">Remove</button></li>
                            </ul>
                        </div>
                    </td>
<?php } ?>
                </tr>
<?php } ?>
            </tbody>
        </table>
    </div>
    <?php echo ui_pager('officials'); ?>
<?php } ?>

<?php if ($canEdit) { ?>
    <div class="modal fade" id="termModal" tabindex="-1" aria-labelledby="termTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="termForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="termTitle">Add official</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
<?php if ($reopen && in_array($reopen['form'], ['add', 'edit'], true)) { ?>
                    <div class="alert alert-danger" role="alert"><?php echo e($flash[1]); ?></div>
<?php } ?>
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="id" value="">
                    <div class="mb-3" id="residentBox">
                        <label class="form-label required" for="resident">Resident</label>
                        <input class="form-control" id="resident" name="resident" list="residentList" autocomplete="off" placeholder="Start typing a resident's name">
                        <datalist id="residentList"><?php foreach ($residents as $rid => $rname) { ?><option value="<?php echo e($rname . ' (#' . $rid . ')'); ?>"></option><?php } ?></datalist>
                    </div>
                    <p class="mb-3 fw-semibold" id="officialName" hidden></p>
                    <div class="mb-3">
                        <label class="form-label required" for="position">Position</label>
                        <select class="form-select" id="position" name="position" required>
                            <option value="">Choose…</option>
<?php foreach ($positions as $pid => $pname) { ?>
                            <option value="<?php echo $pid; ?>"><?php echo e($pname); ?></option>
<?php } ?>
                        </select>
                    </div>
                    <div class="row g-2">
                        <div class="col-6"><label class="form-label required" for="start">Term starts</label><input class="form-control" type="date" id="start" name="start" required></div>
                        <div class="col-6"><label class="form-label" for="end">Term ends</label><input class="form-control" type="date" id="end" name="end"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="termSave">Add official</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="removeModal" tabindex="-1" aria-labelledby="removeTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="removeForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="removeTitle">Remove term</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="remove">
                    <input type="hidden" name="id">
                    <p class="mb-0" id="removeText"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Remove</button>
                </div>
            </form>
        </div>
    </div>
<?php } ?>

<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<?php if ($canEdit) { ?>
<script>
(function () {
    var modal = function (id) { return bootstrap.Modal.getOrCreateInstance(document.getElementById(id)); };
    var f = document.getElementById('termForm').elements;
    var adding;
    function openTerm(v, add) {
        adding = add;
        f.action.value = add ? 'add' : 'edit';
        f.id.value = v.id || '';
        f.resident.value = v.resident || '';
        f.resident.required = add;
        document.getElementById('residentBox').hidden = !add;
        var shown = document.getElementById('officialName');
        shown.hidden = add;
        shown.textContent = v.name || '';
        f.position.value = v.position || '';
        f.start.value = v.start || '';
        f.end.value = v.end || '';
        document.getElementById('termTitle').textContent = add ? 'Add official' : 'Edit term';
        document.getElementById('termSave').textContent = add ? 'Add official' : 'Save';
        modal('termModal').show();
    }
    var termEl = document.getElementById('termModal');
    termEl.addEventListener('shown.bs.modal', function () { (adding ? f.resident : f.position).focus(); });
    termEl.addEventListener('hidden.bs.modal', function () { var a = termEl.querySelector('.modal-body > .alert'); if (a) a.remove(); });

    document.addEventListener('click', function (ev) {
        var b = ev.target.closest('button');
        if (!b) return;
        if (b.classList.contains('js-add')) openTerm({}, true);
        else if (b.classList.contains('js-edit')) openTerm(JSON.parse(b.dataset.official), false);
        else if (b.classList.contains('js-remove')) {
            document.getElementById('removeForm').elements.id.value = b.dataset.id;
            document.getElementById('removeText').textContent = 'Remove the term of ' + b.dataset.name + '? Their position goes back to their previous term, or to none.';
            modal('removeModal').show();
        }
    });
<?php if ($reopen && in_array($reopen['form'], ['add', 'edit'], true)) {
        $nameOf = '';
        if ($reopen['form'] === 'edit') {
            $o = one_row($db, 'SELECT rd.res_fName, rd.res_mName, rd.res_lName FROM brgy_official_detail bod LEFT JOIN resident_detail rd ON rd.res_ID = bod.res_ID WHERE bod.official_ID = ?', 'i', (int) $reopen['id']);
            $nameOf = $o ? clean_name($o['res_fName'] . ' ' . $o['res_mName'] . ' ' . $o['res_lName']) : '';
        } ?>
    openTerm(<?php echo json_encode($reopen + ['name' => $nameOf], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>, <?php echo $reopen['form'] === 'add' ? 'true' : 'false'; ?>);
<?php } ?>
})();
</script>
<?php } ?>
</body>
</html>
