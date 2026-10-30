<?php
require_once __DIR__ . '/../layout/app.php';
require_once __DIR__ . '/case_status.php';
app_require_module('peace');

// Which cases to list: open (still blocking clearances), settled, certified, or all.
$shows = ['open' => 'Open', 'settled' => 'Settled', 'certified' => 'Certified to court', 'all' => 'All'];
$show = isset($shows[$_GET['show'] ?? '']) ? $_GET['show'] : 'all';
$where = [
    'open' => 'mi.status IS NULL OR mi.status = ' . CASE_OPEN,
    'settled' => 'mi.status IN (' . implode(', ', CASE_SETTLED) . ')',
    'certified' => 'mi.status = ' . CASE_CERTIFIED,
    'all' => '1',
][$show];

$counts = one_row($db, 'SELECT SUM(status IS NULL OR status = ' . CASE_OPEN . ') AS open, SUM(status IN (' . implode(', ', CASE_SETTLED) . ')) AS settled,
                               SUM(status = ' . CASE_CERTIFIED . ') AS certified, COUNT(*) AS `all` FROM ms_incident');

$cases = all_rows($db, "SELECT mi.*, rp.complainantType_ID, rp.name AS rp_name, rp.res_ID AS rp_res,
                               CONCAT_WS(' ', rd.res_fName, rd.res_lName) AS rp_resident
                        FROM ms_incident mi
                        LEFT JOIN ms_reporting_person rp ON rp.person_id = (SELECT MIN(person_id) FROM ms_reporting_person WHERE incident_id = mi.incident_id)
                        LEFT JOIN resident_detail rd ON rd.res_ID = rp.res_ID
                        WHERE $where ORDER BY mi.incident_id DESC");
$offenders = [];
foreach (all_rows($db, "SELECT o.incident_id, o.offender_name, CONCAT_WS(' ', rd.res_fName, rd.res_lName) AS resident
                        FROM ms_incident_offender o LEFT JOIN resident_detail rd ON rd.res_ID = o.res_ID ORDER BY o.offender_id") as $o) {
    $offenders[$o['incident_id']][] = $o['resident'] ?: $o['offender_name'];
}

$flash = app_take_flash();
$reopen = ($flash && !$flash[0] && $flash[2]) ? $flash[2] : null;
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;

$plural = function ($n, $one, $many) { return (int) $n . ' ' . ((int) $n === 1 ? $one : $many); };
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo app_head('Peace & Order'); ?>
</head>
<body>
<?php if ($flash && $flash[1] !== '' && !$reopen) { ?>
    <div class="alert <?php echo $flash[0] ? 'alert-success' : 'alert-danger'; ?>" role="<?php echo $flash[0] ? 'status' : 'alert'; ?>"><?php echo e($flash[1]); ?></div>
<?php } ?>
<?php
    echo ui_actions('<a class="btn btn-outline-primary" href="hearings.php"><i class="bi bi-calendar-event" aria-hidden="true"></i> Lupon hearings</a><a class="btn btn-primary" href="add_blotter.php"><i class="bi bi-plus-lg" aria-hidden="true"></i> New incident report</a>');
    echo ui_stats([
        ['label' => 'All cases', 'value' => (int) $counts['all'], 'icon' => 'folder-fill', 'tone' => 'ink', 'href' => 'incident.php', 'active' => $show === 'all'],
        ['label' => 'Open', 'value' => (int) $counts['open'], 'icon' => 'exclamation-circle-fill', 'tone' => 'red', 'href' => 'incident.php?show=open', 'active' => $show === 'open'],
        ['label' => 'Settled', 'value' => (int) $counts['settled'], 'icon' => 'hand-thumbs-up-fill', 'tone' => 'green', 'href' => 'incident.php?show=settled', 'active' => $show === 'settled'],
        ['label' => 'Certified to court', 'value' => (int) $counts['certified'], 'icon' => 'bank2', 'tone' => 'amber', 'href' => 'incident.php?show=certified', 'active' => $show === 'certified'],
    ]);
    echo ui_toolbar('incidents', '', 'incidents-' . $show, 'Search cases, names');
?>
    <p class="small text-secondary">Respondents in an open or certified case cannot get a clearance. Mark a case settled once it is mediated, conciliated, arbitrated or dismissed.</p>
<?php if (!$cases) { ?>
    <div class="list-empty">No cases here.</div>
<?php } else { ?>
    <div class="table-responsive">
        <table class="table list-rows" data-list="incidents" id="blotter_table">
            <thead><tr><th>Case</th><th>Complainant</th><th>Respondent</th><th>Reported</th><th>Occurred</th><th>Status</th><th data-no-export><span class="visually-hidden">Action</span></th></tr></thead>
            <tbody>
<?php foreach ($cases as $row) {
        $id = (int) $row['incident_id'];
        $status = $row['status'] === null ? CASE_OPEN : (int) $row['status'];
        $settled = case_is_settled($status);
        $complainant = (int) $row['complainantType_ID'] === 1 ? $row['rp_resident'] : $row['rp_name'];
        $pill = $settled ? 'text-bg-success' : ($status === CASE_CERTIFIED ? 'text-bg-warning' : 'text-bg-danger');
        $hasDate = $row['date_incident'] && $row['date_incident'] > '1000-01-01'; ?>
                <tr>
                    <td><div class="row-name"><span class="row-icon" aria-hidden="true"><i class="bi bi-<?php echo (int) $row['blotterType_id'] === 2 ? 'exclamation-triangle-fill' : 'chat-square-text-fill'; ?>"></i></span><div><div class="row-title">#<?php echo $id; ?> <?php echo e($row['incident_title'] ?: ''); ?></div><div class="row-sub"><?php echo (int) $row['blotterType_id'] === 2 ? 'Incident' : 'Complaint'; ?><?php echo $row['case_incident'] ? ', ' . e($row['case_incident']) : ''; ?></div></div></div></td>
                    <td><?php echo e($complainant ?: 'N/A'); ?><div class="row-sub"><?php echo (int) $row['complainantType_ID'] === 1 ? 'Resident' : 'Non resident'; ?></div></td>
                    <td><?php echo e(isset($offenders[$id]) ? implode(', ', $offenders[$id]) : 'N/A'); ?></td>
                    <td class="text-nowrap"><?php echo $row['date_reported'] ? e(date('M j, Y', strtotime($row['date_reported']))) . '<div class="row-sub">' . e(date('g:i A', strtotime($row['date_reported']))) . '</div>' : ''; ?></td>
                    <td class="text-nowrap"><?php echo $hasDate ? e(date('M j, Y', strtotime($row['date_incident']))) . '<div class="row-sub">' . e(date('g:i A', strtotime((string) $row['time_incident']))) . '</div>' : '<span class="text-secondary">not recorded</span>'; ?></td>
                    <td>
                        <span class="badge <?php echo $pill; ?>"><?php echo $settled ? 'Settled' : ($status === CASE_CERTIFIED ? 'Certified' : 'Open'); ?></span>
<?php if ($status !== CASE_OPEN) { ?>
                        <div class="row-sub"><?php echo e(case_status_name($status)); ?><?php echo $row['settled_on'] ? ', ' . e(date('M j, Y', strtotime($row['settled_on']))) : ''; ?></div>
<?php } ?>
                    </td>
                    <td class="row-actions">
                        <a class="btn btn-sm btn-primary" href="case.php?id=<?php echo $id; ?>">View</a>
                        <div class="btn-group">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="More for case <?php echo $id; ?>"><i class="bi bi-three-dots" aria-hidden="true"></i></button>
                            <ul class="dropdown-menu dropdown-menu-end">
<?php if ($settled) { ?>
                                <li><button type="button" class="dropdown-item js-reopen" data-id="<?php echo $id; ?>">Reopen</button></li>
<?php } else { ?>
                                <li><button type="button" class="dropdown-item js-settle" data-case="<?php echo e(json_encode(['id' => (string) $id, 'outcome' => $status === CASE_CERTIFIED ? '6' : '', 'settled_on' => $row['settled_on'] ?: date('Y-m-d'), 'remarks' => (string) $row['settlement_remarks'], 'min' => $hasDate ? (string) $row['date_incident'] : ''])); ?>"><?php echo $status === CASE_CERTIFIED ? 'Record outcome' : 'Mark settled'; ?></button></li>
<?php } ?>
                                <li><a class="dropdown-item" href="case.php?id=<?php echo $id; ?>">Hearings</a></li>
                                <li><a class="dropdown-item" href="update_incident.php?edit=<?php echo $id; ?>">Edit</a></li>
                                <li><a class="dropdown-item" href="involve_person.php?case=<?php echo $id; ?>">Persons involved</a></li>
                                <li><a class="dropdown-item" href="new_person.php?case=<?php echo $id; ?>">Add a person involved</a></li>
                                <li><a class="dropdown-item" target="_blank" href="print_incident.php?print=<?php echo $id; ?>">Print</a></li>
                            </ul>
                        </div>
                    </td>
                </tr>
<?php } ?>
            </tbody>
        </table>
    </div>
    <?php echo ui_pager('incidents'); ?>
<?php } ?>

    <div class="modal fade" id="settleModal" tabindex="-1" aria-labelledby="settleTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="settle.php" class="modal-content" id="settleForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="settleTitle">Mark case settled</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
<?php if ($reopen) { ?>
                    <div class="alert alert-danger" role="alert"><?php echo e($flash[1]); ?></div>
<?php } ?>
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="settle">
                    <input type="hidden" name="show" value="<?php echo e($show); ?>">
                    <input type="hidden" name="id">
                    <div class="mb-3">
                        <label class="form-label required" for="s_outcome">How did the case end?</label>
                        <select class="form-select" id="s_outcome" name="outcome" required>
                            <option value="">Choose</option>
                            <optgroup label="Settled (respondents cleared)">
<?php foreach (CASE_SETTLED as $st) { ?>
                                <option value="<?php echo $st; ?>"><?php echo e(CASE_STATUSES[$st]); ?></option>
<?php } ?>
                            </optgroup>
                            <optgroup label="Not settled (respondents stay blocked)">
                                <option value="<?php echo CASE_CERTIFIED; ?>"><?php echo e(CASE_STATUSES[CASE_CERTIFIED]); ?></option>
                            </optgroup>
                        </select>
                    </div>
                    <div class="alert alert-warning" role="alert" id="futureCase" hidden>
                        This incident is dated <strong id="futureDate"></strong>, which is after today, so it cannot be settled yet.
                        Correct the date of the incident first. <a href="#" id="futureEdit">Edit case</a>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required" for="s_date">Date</label>
                        <input class="form-control" type="date" id="s_date" name="settled_on" max="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div>
                        <label class="form-label" for="s_remarks">Remarks</label>
                        <textarea class="form-control" id="s_remarks" name="remarks" rows="3" maxlength="2000" placeholder="Terms of the settlement, who attended, or why it was dismissed"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="settleSave">Save</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="reopenModal" tabindex="-1" aria-labelledby="reopenTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="settle.php" class="modal-content" id="reopenForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="reopenTitle">Reopen case</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="reopen">
                    <input type="hidden" name="show" value="<?php echo e($show); ?>">
                    <input type="hidden" name="id">
                    <p class="mb-0" id="reopenText"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Reopen case</button>
                </div>
            </form>
        </div>
    </div>

<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    var sf = document.getElementById('settleForm');
    var modal = function (id) { return bootstrap.Modal.getOrCreateInstance(document.getElementById(id)); };
    function openSettle(c) {
        ['id', 'outcome', 'settled_on', 'remarks'].forEach(function (k) { sf.elements[k].value = c[k] || ''; });
        // An incident dated after today (a typing mistake) leaves no valid settlement date:
        // say so in words instead of letting the browser complain about min and max.
        var today = sf.elements.settled_on.max;
        var future = !!c.min && c.min > today;
        sf.elements.settled_on.min = future ? '' : (c.min || '');
        document.getElementById('futureCase').hidden = !future;
        if (future) {
            document.getElementById('futureDate').textContent = new Date(c.min + 'T00:00').toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
            document.getElementById('futureEdit').href = 'update_incident.php?edit=' + encodeURIComponent(c.id);
        }
        ['outcome', 'settled_on', 'remarks'].forEach(function (k) { sf.elements[k].disabled = future; });
        document.getElementById('settleSave').disabled = future;
        document.getElementById('settleTitle').textContent = 'Case #' + c.id + ': mark settled';
        modal('settleModal').show();
    }
    document.addEventListener('click', function (ev) {
        var b = ev.target.closest('button');
        if (!b) return;
        if (b.classList.contains('js-settle')) openSettle(JSON.parse(b.dataset.case));
        if (b.classList.contains('js-reopen')) {
            document.getElementById('reopenForm').elements.id.value = b.dataset.id;
            document.getElementById('reopenText').textContent = 'Reopen case #' + b.dataset.id + '? Its settlement is cleared and its respondents are blocked from clearances again until it is settled.';
            modal('reopenModal').show();
        }
    });
    document.getElementById('settleModal').addEventListener('shown.bs.modal', function () { sf.elements.outcome.focus(); });
    document.getElementById('settleModal').addEventListener('hidden.bs.modal', function () { var a = sf.querySelector('.modal-body > .alert'); if (a) a.remove(); });
<?php if ($reopen) { ?>
    openSettle(<?php echo json_encode($reopen, $jsonFlags); ?>);
<?php } ?>
})();
</script>
</body>
</html>
