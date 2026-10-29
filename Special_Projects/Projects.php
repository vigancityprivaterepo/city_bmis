<?php
// Annual Investment Plan projects for a year, by fund: allotted / planned / remaining
// per fund, and add/edit/delete in popups. Replaces viewbrgy.php, view.php and the
// per-fund pages (viewbdf, view_sk, viewsenior, viewBCPC, viewbdrrmc), insert_annual.php,
// edit_annual.php and delete_annual.php. The annual_project table is unchanged.
require __DIR__ . '/lib.php';

$latest = one_row($db, 'SELECT MAX(year) AS y FROM annual_project WHERE year > 0');
$year = (int) ($_GET['y'] ?? ($latest['y'] ?? date('Y')));
if ($year < 1900 || $year > 2100) {
    $year = (int) date('Y');
}
$fund = isset(PROJECT_FUNDS[$_GET['f'] ?? '']) ? $_GET['f'] : '';
$self = 'Projects.php?y=' . $year . ($fund ? '&f=' . $fund : '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!app_token_ok()) {
        app_redirect($self, false, 'The page expired. Please try again.');
    }
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);
    if ($action === 'delete') {
        $row = one_row($db, 'SELECT program FROM annual_project WHERE project_id = ?', 'i', $id);
        run($db, 'DELETE FROM annual_project WHERE project_id = ?', 'i', $id);
        app_redirect($self, true, $row ? "Deleted the project \"{$row['program']}\"." : '');
    }
    if ($action === 'save') {
        $v = [];
        foreach (['year', 'aip', 'program', 'department', 'start', 'end', 'e_output', 'fund', 'amount', 'status'] as $k) {
            $v[$k] = clean_name($_POST[$k] ?? '');
        }
        $old = ['id' => (string) $id] + $v;
        $amount = parse_amount($v['amount']);
        if (!preg_match('/^\d{4}$/', $v['year'])) {
            app_redirect($self, false, 'Enter the plan year, for example ' . date('Y') . '.', $old);
        }
        if (!preg_match('/^\d{1,9}$/', $v['aip'])) {
            app_redirect($self, false, 'Enter the AIP reference code as a number (0 if there is none).', $old);
        }
        foreach (['program' => 'program, project or activity', 'department' => 'implementing office', 'e_output' => 'expected output'] as $k => $label) {
            if ($v[$k] === '' || strlen($v[$k]) > 200) {
                app_redirect($self, false, "Enter the $label (up to 200 characters).", $old);
            }
        }
        if ($err = check_dates($v['start'], $v['end'])) {
            app_redirect($self, false, $err, $old);
        }
        if (!isset(PROJECT_FUNDS[$v['fund']])) {
            app_redirect($self, false, 'Choose the source of funds.', $old);
        }
        if ($amount === null || $amount != floor($amount)) {
            app_redirect($self, false, 'Enter the cost in whole pesos, for example 25,000.', $old);
        }
        if (!in_array($v['status'], PROJECT_STATUSES, true)) {
            app_redirect($self, false, 'Choose the status.', $old);
        }
        $source = PROJECT_FUNDS[$v['fund']][0];
        $amt = (int) $amount;
        $start = $v['start'];
        $end = $v['end'];
        if ($id > 0) {
            run($db, 'UPDATE annual_project SET year = ?, aip = ?, program = ?, department = ?, start = ?, end = ?, e_output = ?, source = ?, amount = ?, status = ? WHERE project_id = ?',
                'iissssssisi', $v['year'], $v['aip'], $v['program'], $v['department'], $start, $end, $v['e_output'], $source, $amt, $v['status'], $id);
            $msg = "Updated \"{$v['program']}\".";
        } else {
            run($db, 'INSERT INTO annual_project (year, aip, program, department, start, end, e_output, source, amount, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                'iissssssis', $v['year'], $v['aip'], $v['program'], $v['department'], $start, $end, $v['e_output'], $source, $amt, $v['status']);
            $msg = "Added \"{$v['program']}\" to {$v['year']}.";
        }
        // Show the year (and fund, if one is filtered) the project was saved under.
        app_redirect('Projects.php?y=' . $v['year'] . ($fund ? '&f=' . $v['fund'] : ''), true, $msg);
    }
}

$flash = app_take_flash();
$reopen = ($flash && !$flash[0] && $flash[2]) ? $flash[2] : null;

$all = all_rows($db, 'SELECT * FROM annual_project WHERE year = ? ORDER BY start, project_id', 'i', $year);
$planned = array_fill_keys(array_keys(PROJECT_FUNDS), 0);
$rows = [];
foreach ($all as $r) {
    $key = project_fund_key($r['source']);
    if ($key) {
        $planned[$key] += (float) $r['amount'];
    }
    if ($fund === '' || $key === $fund) {
        $rows[] = $r + ['fund_key' => $key];
    }
}
$years = array_map('intval', array_column(all_rows($db, 'SELECT DISTINCT year FROM annual_project WHERE year > 0'), 'year'));
$years = array_unique(array_merge($years, [(int) date('Y'), (int) date('Y') + 1, $year]));
rsort($years);
$total = array_sum(array_column($rows, 'amount'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo app_head('Projects'); ?>
</head>
<body>
    <?php echo app_alert($flash); ?>

    <div class="card shadow-sm mb-3">
        <div class="card-body d-flex flex-wrap align-items-end gap-2">
            <form method="get" id="filterForm" class="d-flex flex-wrap align-items-end gap-2">
                <div>
                    <label class="form-label" for="y">Plan year</label>
                    <select class="form-select" id="y" name="y">
<?php foreach ($years as $yy) { ?>
                        <option value="<?php echo $yy; ?>"<?php echo $yy === $year ? ' selected' : ''; ?>><?php echo $yy; ?></option>
<?php } ?>
                    </select>
                </div>
                <div>
                    <label class="form-label" for="f">Source of funds</label>
                    <select class="form-select" id="f" name="f">
                        <option value="">All funds</option>
<?php foreach (PROJECT_FUNDS as $key => $fd) { ?>
                        <option value="<?php echo $key; ?>"<?php echo $key === $fund ? ' selected' : ''; ?>><?php echo e($fd[0]); ?></option>
<?php } ?>
                    </select>
                </div>
                <noscript><button class="btn btn-outline-primary" type="submit">Show</button></noscript>
            </form>
            <div class="ms-auto d-flex gap-2">
                <a class="btn btn-outline-primary" target="_blank" href="print.php?list=projects&amp;y=<?php echo $year; ?><?php echo $fund ? '&amp;f=' . $fund : ''; ?>"><i class="bi bi-printer" aria-hidden="true"></i> Print</a>
                <button class="btn btn-primary js-edit" type="button"><i class="bi bi-plus-lg" aria-hidden="true"></i> Project</button>
            </div>
        </div>
    </div>

    <div class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-3 mb-3" aria-label="Funds for <?php echo $year; ?>">
<?php foreach (PROJECT_FUNDS as $key => $fd) { ?>
        <div class="col"><?php echo fund_tile($fd[2], fund_allotted($db, $fd[1], $year), $planned[$key], 'Projects.php?y=' . $year . ($fund === $key ? '' : '&f=' . $key), $fund === $key); ?></div>
<?php } ?>
    </div>

    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between">
            <span><?php echo $fund ? e(PROJECT_FUNDS[$fund][0]) : 'All projects'; ?> · <?php echo $year; ?></span>
            <span class="fw-normal text-secondary"><?php echo count($rows); ?> <?php echo count($rows) === 1 ? 'project' : 'projects'; ?> · <?php echo peso($total); ?></span>
        </div>
<?php if (!$rows) { ?>
        <div class="card-body text-secondary">No projects for <?php echo $year; ?><?php echo $fund ? ' under ' . e(PROJECT_FUNDS[$fund][0]) : ''; ?> yet. Add one with "+ Project".</div>
<?php } else { ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>AIP code</th><th>Program / project / activity</th><th>Dates</th><th>Fund</th><th class="text-end">Cost</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
<?php foreach ($rows as $r) {
        $data = ['id' => (int) $r['project_id'], 'year' => (string) $r['year'], 'aip' => (string) $r['aip'], 'program' => $r['program'], 'department' => $r['department'],
                 'start' => $r['start'] && $r['start'] !== '0000-00-00' ? $r['start'] : '', 'end' => $r['end'] && $r['end'] !== '0000-00-00' ? $r['end'] : '',
                 'e_output' => $r['e_output'], 'fund' => (string) $r['fund_key'], 'amount' => (string) $r['amount'], 'status' => strcasecmp($r['status'], 'Completed') === 0 ? 'Completed' : 'On-Going']; ?>
                    <tr>
                        <td class="text-secondary"><?php echo (int) $r['aip'] ?: '&mdash;'; ?></td>
                        <td>
                            <div class="fw-semibold"><?php echo e($r['program']); ?></div>
                            <div class="small text-secondary"><?php echo e($r['department']); ?> · <?php echo e($r['e_output']); ?></div>
                        </td>
                        <td class="text-nowrap small"><?php echo show_date($r['start']); ?> –<br><?php echo show_date($r['end']); ?></td>
                        <td class="small"><?php echo $r['fund_key'] ? e(PROJECT_FUNDS[$r['fund_key']][2]) : e($r['source']); ?></td>
                        <td class="text-end text-nowrap"><?php echo peso($r['amount']); ?></td>
                        <td><?php echo status_badge($r['status'], $r['end']); ?></td>
                        <td class="text-end text-nowrap">
                            <button class="btn btn-sm btn-outline-primary js-edit" type="button" data-row="<?php echo e(json_encode($data)); ?>">Edit</button>
                            <button class="btn btn-sm btn-outline-danger js-delete" type="button" data-id="<?php echo (int) $r['project_id']; ?>" data-name="<?php echo e($r['program']); ?>" aria-label="Delete <?php echo e($r['program']); ?>"><i class="bi bi-trash" aria-hidden="true"></i></button>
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
                    <h2 class="modal-title h5" id="editTitle">Add project</h2>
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
                        <div class="col-sm-8">
                            <label class="form-label required" for="program">Program / project / activity</label>
                            <input class="form-control" id="program" name="program" maxlength="200" required>
                        </div>
                        <div class="col-sm-4">
                            <label class="form-label required" for="aip">AIP reference code</label>
                            <input class="form-control" id="aip" name="aip" inputmode="numeric" pattern="[0-9]{1,9}" title="Numbers only; 0 if there is none" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label required" for="department">Implementing office</label>
                            <input class="form-control" id="department" name="department" maxlength="200" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label required" for="fund">Source of funds</label>
                            <select class="form-select" id="fund" name="fund" required>
                                <option value="">Choose a fund</option>
<?php foreach (PROJECT_FUNDS as $key => $fd) { ?>
                                <option value="<?php echo $key; ?>"><?php echo e($fd[0]); ?></option>
<?php } ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label required" for="e_output">Expected output</label>
                            <input class="form-control" id="e_output" name="e_output" maxlength="200" required>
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
                            <input class="form-control text-end" id="amount" name="amount" inputmode="numeric" pattern="[0-9,]+" title="Whole pesos, for example 25,000" required>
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
                    <h2 class="modal-title h5" id="confirmTitle">Delete project</h2>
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
    defaults: { id: '0', year: <?php echo json_encode((string) $year); ?>, aip: '0', fund: <?php echo json_encode($fund); ?>, status: 'On-Going' },
    noun: 'project',
    reopen: <?php echo $reopen ? json_encode($reopen, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) : 'null'; ?>
});
</script>
</body>
</html>
