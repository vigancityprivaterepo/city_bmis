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

include('inc/header.php');
?>

    <section class="content">
        <div class="row">
            <div class="col-12">
<?php if ($flash && $flash[1] !== '' && !$reopen) { ?>
                <div class="alert <?php echo $flash[0] ? 'alert-success' : 'alert-danger'; ?>" role="<?php echo $flash[0] ? 'status' : 'alert'; ?>"><?php echo e($flash[1]); ?></div>
<?php } ?>
                <div class="card">
                    <div class="card-header">
                        <h5>List of incidents <a class="btn btn-primary btn-sm float-right" href="add_blotter.php">New Incident Report</a></h5>
                    </div>
                    <div class="card-body">
                        <nav class="case-filter mb-3" aria-label="Show cases">
<?php foreach ($shows as $key => $label) { ?>
                            <a class="chip<?php echo $key === $show ? ' active' : ''; ?>" href="incident.php?show=<?php echo $key; ?>"<?php echo $key === $show ? ' aria-current="page"' : ''; ?>><?php echo e($label); ?> <span class="chip-count"><?php echo (int) $counts[$key]; ?></span></a>
<?php } ?>
                        </nav>
                        <p class="small text-muted">Offenders in an <strong>open</strong> or <strong>certified</strong> case cannot get a clearance. Mark a case settled once it is mediated, conciliated, arbitrated or dismissed.</p>
                        <table class="table table-hover" id="blotter_table" data-order='[[0, "desc"]]'>
                            <thead>
                                <tr>
                                    <th scope="col">Incident No.</th>
                                    <th scope="col">Blotter Type</th>
                                    <th scope="col">Complainant</th>
                                    <th scope="col">Offender/s</th>
                                    <th scope="col">Date Reported</th>
                                    <th scope="col">Date occurred</th>
                                    <th scope="col">Status</th>
                                    <th scope="col" class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
<?php foreach ($cases as $row) {
        $id = (int) $row['incident_id'];
        $status = $row['status'] === null ? CASE_OPEN : (int) $row['status'];
        $settled = case_is_settled($status);
        $complainant = (int) $row['complainantType_ID'] === 1 ? $row['rp_resident'] : $row['rp_name'];
        $stamp = $settled ? 'badge-success' : ($status === CASE_CERTIFIED ? 'badge-warning' : 'badge-danger'); ?>
                                <tr>
                                    <td data-order="<?php echo $id; ?>">#<?php echo $id; ?></td>
                                    <td><?php echo (int) $row['blotterType_id'] === 2 ? 'Incident' : 'Complaint'; ?></td>
                                    <td><?php echo e($complainant ?: 'N/A'); ?><div class="small text-muted"><?php echo (int) $row['complainantType_ID'] === 1 ? 'Resident' : 'Non resident'; ?></div></td>
                                    <td><?php echo e(isset($offenders[$id]) ? implode(', ', $offenders[$id]) : 'N/A'); ?></td>
                                    <td data-order="<?php echo e($row['date_reported']); ?>"><?php echo $row['date_reported'] ? e(date('F d, Y h:i a', strtotime($row['date_reported']))) : ''; ?></td>
                                    <td data-order="<?php echo e($row['date_incident'] . ' ' . $row['time_incident']); ?>"><?php echo $row['date_incident'] && $row['date_incident'] > '1000-01-01' ? e(date('F d, Y', strtotime($row['date_incident'])) . ' ' . date('h:i a', strtotime((string) $row['time_incident']))) : '<span class="text-muted">not recorded</span>'; ?></td>
                                    <td>
                                        <span class="badge <?php echo $stamp; ?>"><?php echo $settled ? 'Settled' : ($status === CASE_CERTIFIED ? 'Certified' : 'Open'); ?></span>
<?php if ($status !== CASE_OPEN) { ?>
                                        <div class="small"><?php echo e(case_status_name($status)); ?><?php echo $row['settled_on'] ? ', ' . e(date('M j, Y', strtotime($row['settled_on']))) : ''; ?></div>
<?php } ?>
<?php if ($row['settlement_remarks']) { ?>
                                        <div class="small text-muted case-remarks"><?php echo e($row['settlement_remarks']); ?></div>
<?php } ?>
                                    </td>
                                    <td class="text-center case-actions">
<?php if ($settled) { ?>
                                        <button type="button" class="btn btn-sm btn-outline-secondary js-reopen" data-id="<?php echo $id; ?>">Reopen</button>
<?php } else { ?>
                                        <button type="button" class="btn btn-sm btn-success js-settle" data-case="<?php echo e(json_encode(['id' => (string) $id, 'outcome' => $status === CASE_CERTIFIED ? '6' : '', 'settled_on' => $row['settled_on'] ?: date('Y-m-d'), 'remarks' => (string) $row['settlement_remarks'], 'min' => $row['date_incident'] > '1000-01-01' ? (string) $row['date_incident'] : ''])); ?>"><?php echo $status === CASE_CERTIFIED ? 'Record outcome' : 'Mark settled'; ?></button>
<?php } ?>
                                        <a class="btn btn-sm btn-outline-primary" href="case.php?id=<?php echo $id; ?>"><i class="ti-calendar"></i> Hearings</a>
                                        <a class="btn btn-sm btn-outline-primary" href="new_person.php?case=<?php echo $id; ?>"><i class="ti-plus"></i> New Person Involved</a>
                                        <a class="btn btn-sm btn-outline-primary" href="involve_person.php?case=<?php echo $id; ?>"><i class="ti-eye"></i> Persons Involved</a>
                                        <a class="btn btn-sm btn-outline-primary" href="update_incident.php?edit=<?php echo $id; ?>"><i class="ti-pencil-alt"></i> Edit</a>
                                        <a class="btn btn-sm btn-outline-primary" href="print_incident.php?print=<?php echo $id; ?>"><i class="ti-printer"></i> Print</a>
                                    </td>
                                </tr>
<?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="modal fade" id="settleModal" tabindex="-1" role="dialog" aria-labelledby="settleTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <form method="post" action="settle.php" class="modal-content" id="settleForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="settleTitle">Mark case settled</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
<?php if ($reopen) { ?>
                    <div class="alert alert-danger" role="alert"><?php echo e($flash[1]); ?></div>
<?php } ?>
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="settle">
                    <input type="hidden" name="show" value="<?php echo e($show); ?>">
                    <input type="hidden" name="id">
                    <div class="form-group">
                        <label for="s_outcome">How did the case end? <span class="text-danger">*</span></label>
                        <select class="form-control" id="s_outcome" name="outcome" required>
                            <option value="">Choose</option>
                            <optgroup label="Settled (offenders cleared)">
<?php foreach (CASE_SETTLED as $s) { ?>
                                <option value="<?php echo $s; ?>"><?php echo e(CASE_STATUSES[$s]); ?></option>
<?php } ?>
                            </optgroup>
                            <optgroup label="Not settled (offenders stay blocked)">
                                <option value="<?php echo CASE_CERTIFIED; ?>"><?php echo e(CASE_STATUSES[CASE_CERTIFIED]); ?></option>
                            </optgroup>
                        </select>
                    </div>
                    <div class="alert alert-warning" role="alert" id="futureCase" hidden>
                        This incident is dated <strong id="futureDate"></strong>, which is after today, so it cannot be settled yet.
                        Correct the date of the incident first. <a href="#" id="futureEdit">Edit case</a>
                    </div>
                    <div class="form-group">
                        <label for="s_date">Date <span class="text-danger">*</span></label>
                        <input class="form-control" type="date" id="s_date" name="settled_on" max="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-group mb-0">
                        <label for="s_remarks">Remarks</label>
                        <textarea class="form-control" id="s_remarks" name="remarks" rows="3" maxlength="2000" placeholder="Terms of the settlement, who attended, or why it was dismissed"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" id="settleSave">Save</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="reopenModal" tabindex="-1" role="dialog" aria-labelledby="reopenTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <form method="post" action="settle.php" class="modal-content" id="reopenForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="reopenTitle">Reopen case</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="reopen">
                    <input type="hidden" name="show" value="<?php echo e($show); ?>">
                    <input type="hidden" name="id">
                    <p class="mb-0" id="reopenText"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Reopen case</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Runs after the footer's jQuery and Bootstrap have loaded.
document.addEventListener('DOMContentLoaded', function () {
    var sf = document.getElementById('settleForm');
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
        $('#settleModal').modal('show');
    }
    // Delegated: DataTables re-renders rows when paging and searching.
    $(document).on('click', '.js-settle', function () { openSettle($(this).data('case')); });
    $(document).on('click', '.js-reopen', function () {
        var id = String($(this).data('id'));
        document.getElementById('reopenForm').elements.id.value = id;
        document.getElementById('reopenText').textContent = 'Reopen case #' + id + '? Its settlement is cleared and its offenders are blocked from clearances again until it is settled.';
        $('#reopenModal').modal('show');
    });
    $('#settleModal').on('shown.bs.modal', function () { sf.elements.outcome.focus(); })
        .on('hidden.bs.modal', function () { $(this).find('.modal-body > .alert').remove(); });
<?php if ($reopen) { ?>
    openSettle(<?php echo json_encode($reopen, $jsonFlags); ?>);
<?php } ?>
});
</script>
<?php include('inc/footer.php'); ?>
