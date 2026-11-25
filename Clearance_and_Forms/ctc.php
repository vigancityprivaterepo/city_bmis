<?php
// Community tax (CTC, cedula): issuing a community tax certificate as a transaction of its
// own, with its tax worked out from the taxpayer's income (see ctc_compute). The number
// comes from the CTC booklet in OR & CTC numbering, or is typed when no booklet is set up.
// Issue clearance then offers this CTC as the resident's CTC on record for the year.
require_once __DIR__ . '/../layout/app.php';
app_require_module('clearance');
require_once __DIR__ . '/or_numbers.php';

$self = 'ctc.php';
$ready = ctc_register_ready($db);

// Active residents for the taxpayer picker: "Juan Dela Cruz (#12)".
$residents = [];
foreach (all_rows($db, "SELECT res_ID, res_fName, res_mName, res_lName FROM resident_detail WHERE Status = 'Active' AND res_ID NOT IN (SELECT res_ID FROM resident_death) ORDER BY res_lName, res_fName") as $r) {
    $residents[(int) $r['res_ID']] = clean_name($r['res_fName'] . ' ' . $r['res_mName'] . ' ' . $r['res_lName']);
}

// "1,234.50" -> 1234.5; blank -> 0; null when not an amount.
function ctc_income($s) {
    $s = str_replace([',', '₱', ' '], '', trim((string) $s));
    if ($s === '') {
        return 0.0;
    }
    return preg_match('/^\d{1,12}(\.\d{1,2})?$/', $s) ? (float) $s : null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $ready) {
    if (!app_token_ok()) {
        app_redirect($self, false, 'The page expired. Please try again.');
    }
    $payer = clean_name($_POST['payer'] ?? '');
    $typedNo = trim($_POST['ctc_number'] ?? '');
    $old = ['payer' => $payer, 'ctc_number' => $typedNo, 'business' => $_POST['business'] ?? '', 'salary' => $_POST['salary'] ?? '', 'property' => $_POST['property'] ?? ''];

    // The taxpayer: a resident picked from the list, or a typed name.
    $resId = null;
    $name = $payer;
    if (preg_match('/^(.*)\(#(\d+)\)\s*$/', $payer, $m) && isset($residents[(int) $m[2]])) {
        $resId = (int) $m[2];
        $name = $residents[$resId];
    }
    if ($name === '' || mb_strlen($name) > 150) {
        app_redirect($self, false, 'Enter the taxpayer: pick a resident from the list, or type the name.', $old);
    }
    $business = ctc_income($old['business']);
    $salary = ctc_income($old['salary']);
    $property = ctc_income($old['property']);
    if ($business === null || $salary === null || $property === null) {
        app_redirect($self, false, 'Type each income as an amount in pesos, or leave it blank.', $old);
    }
    if ($resId && ($rec = ctc_on_record($db, $resId))) {
        app_redirect($self, false, $name . ' already has CTC ' . $rec['number'] . ' for ' . date('Y') . '. A CTC is good for the whole year.', $old);
    }
    $auto = or_automatic($db, 'CTC');
    if ($auto && or_preview($db, 'CTC') === null) {
        app_redirect($self, false, 'The CTC booklet is used up. Add the next booklet in OR & CTC numbering.', $old);
    }
    if (!$auto) {
        if (!preg_match('/^[A-Za-z0-9-]{1,30}$/', $typedNo)) {
            app_redirect($self, false, 'Type the CTC number printed on the form.', $old);
        }
        if (one_row($db, 'SELECT 1 AS x FROM ctc_issue WHERE ctc_number = ? UNION ALL SELECT 1 FROM form_release WHERE ctc_number = ? LIMIT 1', 'ss', $typedNo, $typedNo)) {
            app_redirect($self, false, "CTC $typedNo is already recorded.", $old);
        }
    }

    $now = date('Y-m-d H:i:s');
    $tax = ctc_compute($business, $salary, $property, (int) date('n'));
    // The number is taken only now, once everything else is in order.
    $number = $auto ? or_take($db, 'CTC') : $typedNo;
    if ($number === null) {
        app_redirect($self, false, 'The CTC booklet ran out just now. Add the next booklet in OR & CTC numbering.', $old);
    }
    $by = $_SESSION['fullname'] ?? ($_SESSION['position'] ?? null);
    $year = (int) date('Y');
    run($db, 'INSERT INTO ctc_issue (ctc_number, res_ID, name, tax_year, issued_at, business_income, salary_income, property_income, basic_tax, additional_tax, interest, total, issued_by)
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
        'sisisddddddds', $number, $resId, $name, $year, $now, $business, $salary, $property, $tax['basic'], $tax['additional'], $tax['interest'], $tax['total'], $by);
    app_redirect($self, true, "Issued CTC $number to $name: " . peso($tax['total']) . '.');
}

$flash = app_take_flash();
$reopen = ($flash && !$flash[0] && $flash[2]) ? $flash[2] : null;

$years = $ready ? array_map('intval', array_column(all_rows($db, 'SELECT DISTINCT tax_year FROM ctc_issue ORDER BY tax_year DESC'), 'tax_year')) : [];
if (!in_array((int) date('Y'), $years, true)) {
    array_unshift($years, (int) date('Y'));
}
$year = in_array((int) ($_GET['year'] ?? 0), $years, true) ? (int) $_GET['year'] : (int) date('Y');
$rows = $ready ? all_rows($db, 'SELECT * FROM ctc_issue WHERE tax_year = ? ORDER BY issued_at DESC, ctc_id DESC', 'i', $year) : [];
$collected = array_sum(array_column($rows, 'total'));

$auto = or_automatic($db, 'CTC');
$next = or_preview($db, 'CTC');
$left = or_remaining($db, 'CTC');
$month = (int) date('n');
$rate = ctc_compute(0, 0, 0, $month)['rate'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo app_head('Community tax (CTC)'); ?>
</head>
<body>
    <?php echo app_alert($flash); ?>
<?php if (!$ready) { ?>
    <div class="alert alert-warning" role="alert">The CTC register is not set up yet. Run <code>php db/migrate.php</code>, then reload this page.</div>
<?php } else { ?>
<?php
    echo ui_actions('<button class="btn btn-primary js-issue" type="button"' . ($auto && $next === null ? ' disabled' : '') . '><i class="bi bi-plus-lg" aria-hidden="true"></i> Issue CTC</button>');
    echo ui_stats([
        ['label' => "CTCs issued in $year", 'value' => number_format(count($rows)), 'icon' => 'card-text', 'tone' => 'green'],
        ['label' => "Collected in $year", 'value' => peso($collected), 'icon' => 'cash-coin', 'tone' => 'teal'],
        ['label' => 'Next CTC number', 'value' => $auto ? ($next ?? '–') : 'Typed', 'icon' => 'stack', 'tone' => $auto && $left <= OR_LOW_WARNING ? 'red' : 'ink'],
    ]);
?>
<?php if ($auto && $next === null) { ?>
    <div class="alert alert-danger" role="alert">Every CTC booklet is used up. <a href="ORSettings.php">Add the next booklet</a>.</div>
<?php } elseif ($auto && $left <= OR_LOW_WARNING) { ?>
    <div class="alert alert-warning" role="status">Only <?php echo (int) $left; ?> CTC <?php echo $left === 1 ? 'form' : 'forms'; ?> left. <a href="ORSettings.php">Add the next booklet</a> soon.</div>
<?php } ?>
<?php
    $filter = '<form method="get" class="d-flex gap-2 align-items-end"><div><label class="form-label small mb-1" for="year">Tax year</label><select class="form-select form-select-sm" id="year" name="year" onchange="this.form.submit()">';
    foreach ($years as $y) {
        $filter .= '<option value="' . $y . '"' . ($y === $year ? ' selected' : '') . '>' . $y . '</option>';
    }
    $filter .= '</select></div></form>';
    echo ui_toolbar('ctcs', $filter, 'ctc-' . $year, 'Search CTCs', $year !== (int) date('Y'));
?>
<?php if (!$rows) { ?>
    <div class="list-empty">No CTCs issued in <?php echo $year; ?>.</div>
<?php } else { ?>
    <div class="table-responsive">
        <table class="table list-rows" data-list="ctcs">
            <thead><tr><th>CTC no.</th><th>Date</th><th>Taxpayer</th><th class="text-end">Taxable income</th><th class="text-end">Basic</th><th class="text-end">Additional</th><th class="text-end">Interest</th><th class="text-end">Total</th></tr></thead>
            <tbody>
<?php foreach ($rows as $r) {
        $income = (float) $r['business_income'] + (float) $r['salary_income'] + (float) $r['property_income']; ?>
                <tr>
                    <td class="text-nowrap fw-semibold"><?php echo e($r['ctc_number']); ?></td>
                    <td class="text-nowrap"><?php echo e(date('M j, Y g:i A', strtotime($r['issued_at']))); ?></td>
                    <td><div class="row-title"><?php echo e($r['name']); ?></div><?php if (!$r['res_ID']) { ?><div class="row-sub">Not in the resident list</div><?php } ?></td>
                    <td class="text-end text-nowrap"><?php echo $income > 0 ? peso($income) : '<span class="text-secondary">&ndash;</span>'; ?></td>
                    <td class="text-end text-nowrap"><?php echo peso($r['basic_tax']); ?></td>
                    <td class="text-end text-nowrap"><?php echo peso($r['additional_tax']); ?></td>
                    <td class="text-end text-nowrap"><?php echo peso($r['interest']); ?></td>
                    <td class="text-end text-nowrap fw-semibold"><?php echo peso($r['total']); ?></td>
                </tr>
<?php } ?>
            </tbody>
        </table>
    </div>
    <?php echo ui_pager('ctcs'); ?>
<?php } ?>

    <div class="modal fade" id="issueModal" tabindex="-1" aria-labelledby="issueTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="issueForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="issueTitle">Issue CTC</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
<?php if ($reopen) { ?>
                    <div class="alert alert-danger" role="alert"><?php echo e($flash[1]); ?></div>
<?php } ?>
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <div class="mb-3">
                        <label class="form-label required" for="payer">Taxpayer</label>
                        <input class="form-control" id="payer" name="payer" maxlength="170" list="payerList" required autocomplete="off" placeholder="Start typing a resident's name">
                        <datalist id="payerList"><?php foreach ($residents as $rid => $rname) { ?><option value="<?php echo e($rname . ' (#' . $rid . ')'); ?>"></option><?php } ?></datalist>
                    </div>
                    <div class="mb-3">
                        <label class="form-label<?php echo $auto ? '' : ' required'; ?>" for="ctc_number">CTC no.</label>
<?php if ($auto) { ?>
                        <input class="form-control" id="ctc_number" value="<?php echo e($next ?? ''); ?>" readonly aria-describedby="ctcNoHelp">
                        <div class="form-text" id="ctcNoHelp">Next number from the CTC booklet · <?php echo (int) $left; ?> left</div>
<?php } else { ?>
                        <input class="form-control" id="ctc_number" name="ctc_number" maxlength="30" pattern="[A-Za-z0-9\-]{1,30}" required aria-describedby="ctcNoHelp">
                        <div class="form-text" id="ctcNoHelp">As printed on the form. <a href="ORSettings.php">Add a CTC booklet</a> to number CTCs automatically.</div>
<?php } ?>
                    </div>
                    <fieldset class="mb-3">
                        <legend class="form-label mb-1" style="font-size: inherit">Gross income last year <span class="text-secondary small">(leave blank if none)</span></legend>
                        <div class="row g-2">
                            <div class="col-sm-4"><label class="form-label small mb-1" for="business">Business or profession</label><input class="form-control js-income" id="business" name="business" inputmode="decimal"></div>
                            <div class="col-sm-4"><label class="form-label small mb-1" for="salary">Salaries or wages</label><input class="form-control js-income" id="salary" name="salary" inputmode="decimal"></div>
                            <div class="col-sm-4"><label class="form-label small mb-1" for="property">Real property</label><input class="form-control js-income" id="property" name="property" inputmode="decimal"></div>
                        </div>
                    </fieldset>
                    <dl class="row mb-0 small" aria-live="polite">
                        <dt class="col-7 fw-normal">Basic tax</dt><dd class="col-5 text-end mb-1" id="tBasic"></dd>
                        <dt class="col-7 fw-normal">Additional tax (₱1 per ₱1,000, up to ₱5,000)</dt><dd class="col-5 text-end mb-1" id="tAdditional"></dd>
                        <dt class="col-7 fw-normal">Interest (<?php echo $rate; ?>%<?php echo $rate ? ', paid after February' : ''; ?>)</dt><dd class="col-5 text-end mb-1" id="tInterest"></dd>
                        <dt class="col-7">Total to collect</dt><dd class="col-5 text-end mb-0 fw-bold" id="tTotal"></dd>
                    </dl>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Issue CTC</button>
                </div>
            </form>
        </div>
    </div>
<?php } ?>

<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<?php if ($ready) { ?>
<script>
(function () {
    var form = document.getElementById('issueForm'), f = form.elements;
    var RATE = <?php echo (int) $rate; ?>;
    var peso = function (n) { return '₱' + n.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); };
    var amount = function (el) { var v = parseFloat(el.value.replace(/[,₱\s]/g, '')); return v > 0 ? v : 0; };

    // Same rule as ctc_compute() in or_numbers.php.
    function compute() {
        var basic = 5, additional = Math.min(5000, Math.floor((amount(f.business) + amount(f.salary) + amount(f.property)) / 1000));
        var interest = Math.round((basic + additional) * RATE) / 100;
        document.getElementById('tBasic').textContent = peso(basic);
        document.getElementById('tAdditional').textContent = peso(additional);
        document.getElementById('tInterest').textContent = peso(interest);
        document.getElementById('tTotal').textContent = peso(basic + additional + interest);
    }
    form.querySelectorAll('.js-income').forEach(function (el) { el.addEventListener('input', compute); });

    var modalEl = document.getElementById('issueModal');
    var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    function open(v) {
        f.payer.value = v.payer || '';
        if (f.ctc_number && !f.ctc_number.readOnly) f.ctc_number.value = v.ctc_number || '';
        f.business.value = v.business || '';
        f.salary.value = v.salary || '';
        f.property.value = v.property || '';
        compute();
        modal.show();
    }
    modalEl.addEventListener('shown.bs.modal', function () { f.payer.focus(); });
    modalEl.addEventListener('hidden.bs.modal', function () { var a = modalEl.querySelector('.modal-body > .alert'); if (a) a.remove(); });
    document.querySelector('.js-issue').addEventListener('click', function () { open({}); });
    form.addEventListener('submit', function () { form.querySelector('[type=submit]').disabled = true; });
<?php if ($reopen) { ?>
    open(<?php echo json_encode($reopen, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>);
<?php } ?>
})();
</script>
<?php } ?>
</body>
</html>
