<?php
// Youth investment plan for a year, against the Youth Investment Plan allotment in
// Finance > Budget (NOE). Replaces viewsk.php, viewsk2.php, AnnualBarangayYouth.php,
// insert_youth.php, edit.php and delete_youth.php. The youth_investment table is unchanged.
require __DIR__ . '/lib.php';

$latest = one_row($db, 'SELECT MAX(year) AS y FROM youth_investment WHERE year > 0');
$year = (int) ($_GET['y'] ?? ($latest['y'] ?? date('Y')));
if ($year < 1900 || $year > 2100) {
    $year = (int) date('Y');
}
$self = 'Youth.php?y=' . $year;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!app_token_ok()) {
        app_redirect($self, false, 'The page expired. Please try again.');
    }
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);
    if ($action === 'delete') {
        $row = one_row($db, 'SELECT programs FROM youth_investment WHERE youth_id = ?', 'i', $id);
        run($db, 'DELETE FROM youth_investment WHERE youth_id = ?', 'i', $id);
        app_redirect($self, true, $row ? "Deleted \"{$row['programs']}\"." : '');
    }
    if ($action === 'save') {
        $v = [];
        foreach (['year', 'issues', 'programs', 'result', 'start', 'end', 'amount', 'status'] as $k) {
            $v[$k] = clean_name($_POST[$k] ?? '');
        }
        $old = ['id' => (string) $id] + $v;
        $amount = parse_amount($v['amount']);
        if (!preg_match('/^\d{4}$/', $v['year'])) {
            app_redirect($self, false, 'Enter the plan year, for example ' . date('Y') . '.', $old);
        }
        foreach (['issues' => 'gap or issue', 'programs' => 'program, project or activity', 'result' => 'result, target or beneficiaries'] as $k => $label) {
            if ($v[$k] === '' || strlen($v[$k]) > 200) {
                app_redirect($self, false, "Enter the $label (up to 200 characters).", $old);
            }
        }
        if ($err = check_dates($v['start'], $v['end'])) {
            app_redirect($self, false, $err, $old);
        }
        if ($amount === null || $amount != floor($amount)) {
            app_redirect($self, false, 'Enter the cost in whole pesos, for example 15,000.', $old);
        }
        if (!in_array($v['status'], PROJECT_STATUSES, true)) {
            app_redirect($self, false, 'Choose the status.', $old);
        }
        $amt = (int) $amount;
        $source = YOUTH_FUND[0];
        if ($id > 0) {
            run($db, 'UPDATE youth_investment SET year = ?, issues = ?, programs = ?, result = ?, amount = ?, source = ?, start = ?, end = ?, status = ? WHERE youth_id = ?',
                'isssissssi', $v['year'], $v['issues'], $v['programs'], $v['result'], $amt, $source, $v['start'], $v['end'], $v['status'], $id);
            $msg = "Updated \"{$v['programs']}\".";
        } else {
            run($db, 'INSERT INTO youth_investment (year, issues, programs, result, amount, source, start, end, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
                'isssissss', $v['year'], $v['issues'], $v['programs'], $v['result'], $amt, $source, $v['start'], $v['end'], $v['status']);
            $msg = "Added \"{$v['programs']}\" to {$v['year']}.";
        }
        app_redirect('Youth.php?y=' . $v['year'], true, $msg);
    }
}

$flash = app_take_flash();
$reopen = ($flash && !$flash[0] && $flash[2]) ? $flash[2] : null;

$rows = all_rows($db, 'SELECT * FROM youth_investment WHERE year = ? ORDER BY start, youth_id', 'i', $year);
$total = array_sum(array_column($rows, 'amount'));
$years = array_map('intval', array_column(all_rows($db, 'SELECT DISTINCT year FROM youth_investment WHERE year > 0'), 'year'));
$years = array_unique(array_merge($years, [(int) date('Y'), (int) date('Y') + 1, $year]));
rsort($years);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo app_head('Youth plan'); ?>
</head>
<body>
    <?php echo app_alert($flash); ?>

    <div class="row g-3 mb-3">
        <div class="col-md-8">
            <div class="card shadow-sm h-100">
                <div class="card-body d-flex flex-wrap align-items-end gap-2">
                    <form method="get" id="filterForm">
                        <label class="form-label" for="y">Plan year</label>
                        <select class="form-select" id="y" name="y">
<?php foreach ($years as $yy) { ?>
                            <option value="<?php echo $yy; ?>"<?php echo $yy === $year ? ' selected' : ''; ?>><?php echo $yy; ?></option>
<?php } ?>
                        </select>
                        <noscript><button class="btn btn-outline-primary mt-2" type="submit">Show</button></noscript>
                    </form>
                    <p class="text-secondary small mb-0 flex-grow-1">Programs for the youth, planned against the <?php echo e(YOUTH_FUND[0]); ?> set in Finance → Budget.</p>
                    <div class="d-flex gap-2">
                        <a class="btn btn-outline-primary" target="_blank" href="print.php?list=youth&amp;y=<?php echo $year; ?>"><i class="bi bi-printer" aria-hidden="true"></i> Print</a>
                        <button class="btn btn-primary js-edit" type="button"><i class="bi bi-plus-lg" aria-hidden="true"></i> Program</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4"><?php echo fund_tile(YOUTH_FUND[0] . ' · ' . $year, fund_allotted($db, YOUTH_FUND[1], $year), $total); ?></div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between">
            <span>Youth investment plan · <?php echo $year; ?></span>
            <span class="fw-normal text-secondary"><?php echo count($rows); ?> <?php echo count($rows) === 1 ? 'program' : 'programs'; ?> · <?php echo peso($total); ?></span>
        </div>
<?php if (!$rows) { ?>
        <div class="card-body text-secondary">No youth programs for <?php echo $year; ?> yet. Add one with "+ Program".</div>
<?php } else { ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Gap / issue</th><th>Program / project / activity</th><th>Result / beneficiaries</th><th>Dates</th><th class="text-end">Cost</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
<?php foreach ($rows as $r) {
        $data = ['id' => (int) $r['youth_id'], 'year' => (string) $r['year'], 'issues' => $r['issues'], 'programs' => $r['programs'], 'result' => $r['result'],
                 'start' => $r['start'] !== '0000-00-00' ? $r['start'] : '', 'end' => $r['end'] !== '0000-00-00' ? $r['end'] : '',
                 'amount' => (string) $r['amount'], 'status' => strcasecmp($r['status'], 'Completed') === 0 ? 'Completed' : 'On-Going']; ?>
                    <tr>
                        <td><?php echo e($r['issues']); ?></td>
                        <td class="fw-semibold"><?php echo e($r['programs']); ?></td>
                        <td><?php echo e($r['result']); ?></td>
                        <td class="text-nowrap small"><?php echo show_date($r['start']); ?> –<br><?php echo show_date($r['end']); ?></td>
                        <td class="text-end text-nowrap"><?php echo peso($r['amount']); ?></td>
                        <td><?php echo status_badge($r['status'], $r['end']); ?></td>
                        <td class="text-end text-nowrap">
                            <button class="btn btn-sm btn-outline-primary js-edit" type="button" data-row="<?php echo e(json_encode($data)); ?>">Edit</button>
                            <button class="btn btn-sm btn-outline-danger js-delete" type="button" data-id="<?php echo (int) $r['youth_id']; ?>" data-name="<?php echo e($r['programs']); ?>" aria-label="Delete <?php echo e($r['programs']); ?>"><i class="bi bi-trash" aria-hidden="true"></i></button>
                        </td>
                    </tr>
<?php } ?>
                </tbody>
            </table>
        </div>
<?php } ?>
    </div>

    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="editForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="editTitle">Add program</h2>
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
                        <div class="col-12">
                            <label class="form-label required" for="issues">Gap / issue</label>
                            <input class="form-control" id="issues" name="issues" maxlength="200" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label required" for="programs">Program / project / activity</label>
                            <input class="form-control" id="programs" name="programs" maxlength="200" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label required" for="result">Result / target / beneficiaries</label>
                            <input class="form-control" id="result" name="result" maxlength="200" required>
                        </div>
                        <div class="col-6 col-sm-3">
                            <label class="form-label required" for="start">Start</label>
                            <input class="form-control" type="date" id="start" name="start" required>
                        </div>
                        <div class="col-6 col-sm-3">
                            <label class="form-label required" for="end">Completion</label>
                            <input class="form-control" type="date" id="end" name="end" required>
                        </div>
                        <div class="col-6 col-sm-2">
                            <label class="form-label required" for="year">Plan year</label>
                            <input class="form-control" id="year" name="year" inputmode="numeric" pattern="[0-9]{4}" maxlength="4" required>
                        </div>
                        <div class="col-6 col-sm-4">
                            <label class="form-label required" for="amount">Cost (₱)</label>
                            <input class="form-control text-end" id="amount" name="amount" inputmode="numeric" pattern="[0-9,]+" title="Whole pesos, for example 15,000" required>
                        </div>
                        <div class="col-12">
                            <span class="form-label d-block">Status</span>
<?php foreach (PROJECT_STATUSES as $i => $s) { ?>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="status" id="status<?php echo $i; ?>" value="<?php echo $s; ?>"<?php echo $i === 0 ? ' checked' : ''; ?>>
                                <label class="form-check-label" for="status<?php echo $i; ?>"><?php echo $s === 'On-Going' ? 'On-going' : $s; ?></label>
                            </div>
<?php } ?>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="saveBtn">Add</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="confirmForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="confirmTitle">Delete program</h2>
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
                    <button type="submit" class="btn btn-danger"><i class="bi bi-trash" aria-hidden="true"></i> Delete</button>
                </div>
            </form>
        </div>
    </div>

<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="js/projects.js?v=<?php echo filemtime(__DIR__ . '/js/projects.js'); ?>"></script>
<script>
ProjectsPage.init({
    defaults: { id: '0', year: <?php echo json_encode((string) $year); ?>, status: 'On-Going' },
    noun: 'program',
    reopen: <?php echo $reopen ? json_encode($reopen, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) : 'null'; ?>
});
</script>
</body>
</html>
