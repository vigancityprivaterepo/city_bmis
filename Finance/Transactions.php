<?php
// Collections and disbursements on one page: filter by month, add/edit/delete in popups.
// Replaces Collection.php, CollectionView.php, DIsbursement.php, DisbursementView.php
// and their insert/update/delete scripts. Tables are unchanged.
require __DIR__ . '/lib.php';
require_once __DIR__ . '/../Clearance_and_Forms/or_numbers.php'; // ctc_month_total(): CTCs issued in Community tax

// Community tax (CTC) money is one collection per month under this particular, recorded
// from the CTCs issued that month (voided ones left out).
const CTC_PARTICULAR = 'Community tax (CTC)';

// One description per kind of transaction.
const KINDS = [
    'collection' => ['table' => 'finance_collection', 'id' => 'collection_id', 'date' => 'collection_date', 'particular' => 'collection_particular', 'amount' => 'collection_amount', 'month' => 'col', 'label' => 'Collection'],
    'disbursement' => ['table' => 'finance_disbursement', 'id' => 'disbursement_id', 'date' => 'disbursement_date', 'particular' => 'disbursement_particular', 'amount' => 'disbursement_amount', 'month' => 'dis', 'label' => 'Disbursement'],
];

$year = (int) ($_GET['y'] ?? date('Y'));
$month = (int) ($_GET['m'] ?? date('n'));
if ($year < 1900 || $year > 2100) {
    $year = (int) date('Y');
}
if ($month < 0 || $month > 12) {
    $month = 0;
}
// Which transactions to list (sidebar: Transactions > Collections / Disbursements); none = both.
$show = isset(KINDS[$_GET['kind'] ?? '']) ? $_GET['kind'] : '';
$self = 'Transactions.php?y=' . $year . '&m=' . $month . ($show !== '' ? '&kind=' . $show : '');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'ctc_post') {
    if (!app_token_ok()) {
        app_redirect($self, false, 'The page expired. Please try again.');
    }
    $ym = (string) ($_POST['ym'] ?? '');
    $d = DateTime::createFromFormat('!Y-m', $ym);
    if (!$d || $d->format('Y-m') !== $ym) {
        app_redirect($self, false, 'Choose a month first.');
    }
    $ctc = ctc_month_total($db, $ym);
    $existing = one_row($db, 'SELECT collection_id FROM finance_collection WHERE col = ? AND collection_particular = ?', 'ss', $ym, CTC_PARTICULAR);
    if ($ctc['total'] <= 0) {
        app_redirect($self, false, 'No community tax was collected in ' . $d->format('F Y') . '.');
    }
    // Dated the last day of the month, or today while the month is still running.
    $date = $ym === date('Y-m') ? date('Y-m-d') : $d->format('Y-m-t');
    $particular = CTC_PARTICULAR;
    if ($existing) {
        run($db, 'UPDATE finance_collection SET collection_amount = ?, collection_date = ? WHERE collection_id = ?', 'dsi', $ctc['total'], $date, (int) $existing['collection_id']);
    } else {
        run($db, 'INSERT INTO finance_collection (collection_date, collection_particular, collection_amount, col) VALUES (?, ?, ?, ?)', 'ssds', $date, $particular, $ctc['total'], $ym);
    }
    app_redirect($self, true, ($existing ? 'Updated' : 'Recorded') . ' the community tax for ' . $d->format('F Y') . ': ' . peso($ctc['total']) . ' from ' . $ctc['count'] . ' CTC' . ($ctc['count'] === 1 ? '' : 's') . '.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $kind = KINDS[$_POST['kind'] ?? ''] ?? null;
    $id = (int) ($_POST['id'] ?? 0);
    if (!app_token_ok() || !$kind) {
        app_redirect($self, false, 'The page expired. Please try again.');
    }
    $k = $kind;

    if ($action === 'delete') {
        $row = one_row($db, "SELECT {$k['particular']} AS p FROM {$k['table']} WHERE {$k['id']} = ?", 'i', $id);
        if ($row) {
            run($db, "DELETE FROM {$k['table']} WHERE {$k['id']} = ?", 'i', $id);
        }
        app_redirect($self, true, $row ? "Deleted the {$k['label']} \"{$row['p']}\"." : '');
    }

    $date = (string) ($_POST['date'] ?? '');
    $particular = clean_name($_POST['particular'] ?? '');
    $amount = parse_amount($_POST['amount'] ?? '');
    $old = ['kind' => $_POST['kind'], 'id' => (string) $id, 'date' => $date, 'particular' => $particular, 'amount' => (string) ($_POST['amount'] ?? '')];
    $d = DateTime::createFromFormat('!Y-m-d', $date);

    if (!$d || $d->format('Y-m-d') !== $date) {
        app_redirect($self, false, 'Enter a valid date.', $old);
    }
    if ($particular === '' || strlen($particular) > 50) {
        app_redirect($self, false, 'Enter the particular (up to 50 characters).', $old);
    }
    if ($amount === null) {
        app_redirect($self, false, 'Enter an amount greater than zero, for example 1,250.50.', $old);
    }
    $ym = $d->format('Y-m');
    // Same rule as before: one entry per particular per month.
    if (one_row($db, "SELECT 1 FROM {$k['table']} WHERE {$k['month']} = ? AND {$k['particular']} = ? AND {$k['id']} <> ?", 'ssi', $ym, $particular, $id)) {
        app_redirect($self, false, "\"$particular\" already has a {$k['label']} for " . $d->format('F Y') . '. Edit that entry instead.', $old);
    }
    if ($id > 0) {
        run($db, "UPDATE {$k['table']} SET {$k['date']} = ?, {$k['particular']} = ?, {$k['amount']} = ?, {$k['month']} = ? WHERE {$k['id']} = ?", 'ssdsi', $date, $particular, $amount, $ym, $id);
        $msg = "Updated the {$k['label']} \"$particular\".";
    } else {
        run($db, "INSERT INTO {$k['table']} ({$k['date']}, {$k['particular']}, {$k['amount']}, {$k['month']}) VALUES (?, ?, ?, ?)", 'ssds', $date, $particular, $amount, $ym);
        $msg = "Added the {$k['label']} \"$particular\" (" . peso($amount) . ').';
    }
    // Show the month of the entry just saved.
    app_redirect('Transactions.php?y=' . $d->format('Y') . '&m=' . ($month === 0 && $d->format('Y') == $year ? 0 : $d->format('n')), true, $msg);
}

$flash = app_take_flash();
$reopen = ($flash && !$flash[0] && $flash[2]) ? $flash[2] : null;

// Period filter: one month, or the whole year.
$prefix = $month > 0 ? sprintf('%04d-%02d', $year, $month) : sprintf('%04d', $year);
$like = $prefix . '%';
$rows = [];
foreach (KINDS as $key => $k) {
    foreach (all_rows($db, "SELECT {$k['id']} AS id, {$k['date']} AS date, {$k['particular']} AS particular, {$k['amount']} AS amount FROM {$k['table']} WHERE {$k['date']} LIKE ?", 's', $like) as $r) {
        $rows[] = $r + ['kind' => $key];
    }
}
usort($rows, function ($a, $b) {
    return [$b['date'], $b['id']] <=> [$a['date'], $a['id']];
});
$collected = array_sum(array_map(function ($r) { return $r['kind'] === 'collection' ? $r['amount'] : 0; }, $rows));
$spent = array_sum(array_map(function ($r) { return $r['kind'] === 'disbursement' ? $r['amount'] : 0; }, $rows));
$listed = $show === '' ? $rows : array_values(array_filter($rows, function ($r) use ($show) { return $r['kind'] === $show; }));

$years = [(int) date('Y'), $year];
foreach (KINDS as $k) {
    foreach (all_rows($db, "SELECT DISTINCT YEAR({$k['date']}) AS y FROM {$k['table']}") as $r) {
        $years[] = (int) $r['y'];
    }
}
$years = array_unique($years);
rsort($years);

$particulars = [];
foreach (KINDS as $key => $k) {
    $particulars[$key] = array_column(all_rows($db, "SELECT DISTINCT {$k['particular']} AS p FROM {$k['table']} ORDER BY p"), 'p');
}
$monthNames = [1 => 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
$periodLabel = $month > 0 ? $monthNames[$month] . ' ' . $year : 'All of ' . $year;
$defaultDate = ($month > 0 && sprintf('%04d-%02d', $year, $month) !== date('Y-m')) ? sprintf('%04d-%02d-01', $year, $month) : date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo app_head('Transactions'); ?>
</head>
<body>
    <?php echo app_alert($flash); ?>

<?php
    $base = 'Transactions.php?y=' . $year . '&m=' . $month;
    echo ui_actions(($month > 0 ? '<a class="btn btn-outline-primary" target="_blank" href="printCollectionDisbursement.php?year=' . $year . '&amp;month=' . $month . '">Print month</a>' : '')
        . ($show !== 'disbursement' ? '<button class="btn btn-primary js-add" type="button" data-kind="collection">Collection</button>' : '')
        . ($show !== 'collection' ? '<button class="btn btn-outline-danger js-add" type="button" data-kind="disbursement">Disbursement</button>' : ''));
    echo ui_stats([
        ['label' => 'Collected, ' . $periodLabel, 'value' => peso($collected), 'icon' => 'arrow-down-circle-fill', 'tone' => 'green', 'href' => $base . '&kind=collection', 'active' => $show === 'collection', 'id' => 'totalCollected'],
        ['label' => 'Disbursed, ' . $periodLabel, 'value' => peso($spent), 'icon' => 'arrow-up-circle-fill', 'tone' => 'red', 'href' => $base . '&kind=disbursement', 'active' => $show === 'disbursement', 'id' => 'totalSpent'],
        ['label' => 'Balance, ' . $periodLabel, 'value' => ($collected - $spent < 0 ? '−' : '') . peso(abs($collected - $spent)), 'icon' => 'wallet2', 'tone' => $collected - $spent < 0 ? 'red' : 'ink', 'id' => 'totalBalance'],
        ['label' => 'Transactions', 'value' => count($rows), 'icon' => 'receipt', 'tone' => 'teal', 'href' => $base, 'active' => $show === ''],
    ]);
    $filter = '<form method="get" class="d-flex flex-wrap align-items-end gap-2" id="periodForm"><div><label class="form-label" for="m">Month</label><select class="form-select" id="m" name="m">'
        . '<option value="0"' . ($month === 0 ? ' selected' : '') . '>All months</option>';
    foreach ($monthNames as $n => $name) {
        $filter .= '<option value="' . $n . '"' . ($month === $n ? ' selected' : '') . '>' . $name . '</option>';
    }
    $filter .= '</select></div><div><label class="form-label" for="y">Year</label><select class="form-select" id="y" name="y">';
    foreach ($years as $yy) {
        $filter .= '<option value="' . $yy . '"' . ($year === $yy ? ' selected' : '') . '>' . $yy . '</option>';
    }
    $filter .= '</select></div>' . ($show !== '' ? '<input type="hidden" name="kind" value="' . e($show) . '">' : '') . '<noscript><button class="btn btn-primary" type="submit">Show</button></noscript></form>';
    echo ui_toolbar('transactions', $filter, 'transactions-' . $year . ($month ? '-' . sprintf('%02d', $month) : ''), 'Search particulars', true);
?>
<?php
    // This month's community tax, from Clearance & Forms > Community tax.
    if ($month > 0 && $show !== 'disbursement' && ctc_register_ready($db)) {
        $ctcYm = sprintf('%04d-%02d', $year, $month);
        $ctcMonth = ctc_month_total($db, $ctcYm);
        $ctcRow = one_row($db, 'SELECT collection_amount FROM finance_collection WHERE col = ? AND collection_particular = ?', 'ss', $ctcYm, CTC_PARTICULAR);
        $ctcRecorded = $ctcRow ? round((float) $ctcRow['collection_amount'], 2) : null;
        if ($ctcMonth['total'] > 0 || $ctcRecorded !== null) {
            $same = $ctcRecorded !== null && abs($ctcRecorded - $ctcMonth['total']) < 0.005; ?>
    <div class="d-flex flex-wrap align-items-center gap-2 mb-3 small" id="ctcPosting">
        <span>Community tax issued in <?php echo e($periodLabel); ?>: <strong><?php echo peso($ctcMonth['total']); ?></strong> from <?php echo $ctcMonth['count']; ?> CTC<?php echo $ctcMonth['count'] === 1 ? '' : 's'; ?>.</span>
<?php if ($same) { ?>
        <span class="text-success">Recorded as a collection.</span>
<?php } else { ?>
        <?php if ($ctcRecorded !== null) { ?><span class="text-danger">Recorded: <?php echo peso($ctcRecorded); ?>.</span><?php } ?>
        <form method="post" action="<?php echo e($self); ?>" class="d-inline">
            <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
            <input type="hidden" name="action" value="ctc_post">
            <input type="hidden" name="ym" value="<?php echo e($ctcYm); ?>">
            <button class="btn btn-sm btn-outline-primary" type="submit"><?php echo $ctcRecorded === null ? 'Record as collection' : 'Update to ' . peso($ctcMonth['total']); ?></button>
        </form>
<?php } ?>
    </div>
<?php }
    } ?>
<?php if (!$listed) { ?>
    <div class="list-empty">No <?php echo $show === '' ? 'collections or disbursements' : $show . 's'; ?> in <?php echo e($periodLabel); ?>.</div>
<?php } else { ?>
    <div class="table-responsive">
        <table class="table list-rows" data-list="transactions">
            <thead><tr><th>Particular</th><th>Date</th><th>Type</th><th class="text-end">Amount</th><th data-no-export><span class="visually-hidden">Action</span></th></tr></thead>
            <tbody>
<?php foreach ($listed as $r) { $in = $r['kind'] === 'collection'; ?>
                <tr>
                    <td><div class="row-name"><div class="row-title"><?php echo e($r['particular']); ?></div></div></td>
                    <td class="text-nowrap"><?php echo e(date('M j, Y', strtotime($r['date']))); ?></td>
                    <td><span class="badge <?php echo $in ? 'text-bg-success' : 'text-bg-danger'; ?>"><?php echo $in ? 'Collection' : 'Disbursement'; ?></span></td>
                    <td class="text-end text-nowrap fw-semibold <?php echo $in ? 'text-success' : 'text-danger'; ?>" data-export="<?php echo ($in ? '' : '-') . number_format((float) $r['amount'], 2, '.', ''); ?>"><?php echo ($in ? '+' : '−') . peso($r['amount']); ?></td>
                    <td class="row-actions">
                        <div class="btn-group">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Actions for <?php echo e($r['particular']); ?>"><i class="bi bi-three-dots" aria-hidden="true"></i></button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><button class="dropdown-item js-edit" type="button" data-kind="<?php echo $r['kind']; ?>" data-id="<?php echo (int) $r['id']; ?>" data-date="<?php echo e($r['date']); ?>" data-particular="<?php echo e($r['particular']); ?>" data-amount="<?php echo e(number_format((float) $r['amount'], 2, '.', '')); ?>">Edit</button></li>
                                <li><button class="dropdown-item text-danger js-delete" type="button" data-kind="<?php echo $r['kind']; ?>" data-id="<?php echo (int) $r['id']; ?>" data-name="<?php echo e($r['particular']); ?>" data-amount="<?php echo e(peso($r['amount'])); ?>">Delete</button></li>
                            </ul>
                        </div>
                    </td>
                </tr>
<?php } ?>
            </tbody>
        </table>
    </div>
    <?php echo ui_pager('transactions'); ?>
<?php } ?>

    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="editForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="editTitle">Add collection</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
<?php if ($reopen) { ?>
                    <div class="alert alert-danger" role="alert"><?php echo e($flash[1]); ?></div>
<?php } ?>
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="kind" value="collection">
                    <input type="hidden" name="id" value="0">
                    <div class="row g-2">
                        <div class="col-sm-5">
                            <label class="form-label required" for="date">Date</label>
                            <input class="form-control" type="date" id="date" name="date" required>
                        </div>
                        <div class="col-sm-7">
                            <label class="form-label required" for="amount">Amount (₱)</label>
                            <input class="form-control text-end" type="text" inputmode="decimal" id="amount" name="amount" required placeholder="0.00" pattern="[0-9,]+(\.[0-9]{1,2})?" title="Numbers only, up to 2 decimals, for example 1,250.50">
                        </div>
                        <div class="col-12">
                            <label class="form-label required" for="particular">Particular</label>
                            <input class="form-control" type="text" id="particular" name="particular" maxlength="50" required autocomplete="off">
                            <datalist id="list-collection"><?php foreach ($particulars['collection'] as $p) { ?><option value="<?php echo e($p); ?>"><?php } ?></datalist>
                            <datalist id="list-disbursement"><?php foreach ($particulars['disbursement'] as $p) { ?><option value="<?php echo e($p); ?>"><?php } ?></datalist>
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
                    <h2 class="modal-title h5" id="confirmTitle">Delete</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="kind">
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

<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    var form = document.getElementById('editForm');
    var editEl = document.getElementById('editModal');
    var editModal = new bootstrap.Modal(editEl);
    var cform = document.getElementById('confirmForm');
    var confirmModal = new bootstrap.Modal(document.getElementById('confirmModal'));
    var labels = { collection: 'collection', disbursement: 'disbursement' };
    var defaultDate = <?php echo json_encode($defaultDate); ?>;

    // Changing month or year reloads the list.
    document.querySelectorAll('#periodForm select').forEach(function (s) {
        s.addEventListener('change', function () { document.getElementById('periodForm').submit(); });
    });

    function openEdit(v) {
        var f = form.elements;
        var editing = v.id && v.id !== '0';
        f.kind.value = v.kind;
        f.id.value = v.id || '0';
        f.date.value = v.date || defaultDate;
        f.particular.value = v.particular || '';
        f.amount.value = v.amount || '';
        f.particular.setAttribute('list', 'list-' + v.kind);
        document.getElementById('editTitle').textContent = (editing ? 'Edit ' : 'Add ') + labels[v.kind];
        var save = document.getElementById('saveBtn');
        save.textContent = editing ? 'Save changes' : 'Add';
        save.className = 'btn ' + (v.kind === 'disbursement' ? 'btn-danger' : 'btn-primary');
        editModal.show();
    }
    editEl.addEventListener('shown.bs.modal', function () { form.elements.particular.focus(); });
    editEl.addEventListener('hidden.bs.modal', function () {
        var err = form.querySelector('.alert');
        if (err) err.remove();
    });

    document.addEventListener('click', function (ev) {
        var b = ev.target.closest('button');
        if (!b) return;
        var d = b.dataset;
        if (b.classList.contains('js-add')) {
            openEdit({ kind: d.kind });
        } else if (b.classList.contains('js-edit')) {
            openEdit({ kind: d.kind, id: d.id, date: d.date, particular: d.particular, amount: d.amount });
        } else if (b.classList.contains('js-delete')) {
            cform.elements.kind.value = d.kind;
            cform.elements.id.value = d.id;
            document.getElementById('confirmTitle').textContent = 'Delete ' + labels[d.kind];
            document.getElementById('confirmText').textContent = 'Delete the ' + labels[d.kind] + ' "' + d.name + '" (' + d.amount + ')?';
            confirmModal.show();
        }
    });
<?php if ($reopen) { ?>
    openEdit(<?php echo json_encode($reopen, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>);
<?php } ?>
})();
</script>
</body>
</html>
