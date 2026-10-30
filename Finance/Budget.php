<?php
// Yearly budget (Statement of Fund Operation) on one page: Income, Personal Services,
// MOOE and NOE accounts with their amounts for a year. Replaces the 8 fund-operation
// menu pages and their insert/update/delete scripts. Tables are unchanged.
//
// Rule kept from the old pages: amounts are prepared for next year only; earlier
// years are read-only. Accounts (code and name) can be managed at any time.
require __DIR__ . '/lib.php';

const CATEGORIES = [
    'income' => ['label' => 'Income', 'acct' => 'finance_fundoperation_income', 'id' => 'income_id', 'code' => 'income_code', 'name' => 'income_type',
                 'set' => 'finance_fundoperation_incomeset', 'setid' => 'income_setid', 'amount' => 'income_amount', 'year' => 'income_year', 'position' => null],
    'ps' => ['label' => 'Personal Services', 'acct' => 'finance_fundoperation_ps', 'id' => 'service_id', 'code' => 'service_code', 'name' => 'service_type',
             'set' => 'finance_fundoperation_psset', 'setid' => 'service_setid', 'amount' => 'service_amount', 'year' => 'service_year', 'position' => 'service_position'],
    'mooe' => ['label' => 'Maintenance and Other Operating Expenses (MOOE)', 'acct' => 'finance_fundoperation_mooe', 'id' => 'mooe_id', 'code' => 'mooe_code', 'name' => 'mooe_type',
               'set' => 'finance_fundoperation_mooeset', 'setid' => 'mooe_setid', 'amount' => 'mooe_amount', 'year' => 'mooe_year', 'position' => null],
    'noe' => ['label' => 'Non-Office Expenditures (NOE)', 'acct' => 'finance_fundoperation_noe', 'id' => 'noe_id', 'code' => 'noe_code', 'name' => 'noe_type',
              'set' => 'finance_fundoperation_noeset', 'setid' => 'noe_setid', 'amount' => 'noe_amount', 'year' => 'noe_year', 'position' => null],
];
// NOE accounts that Special Projects reads by id; they cannot be deleted.
const PROTECTED_NOE = [1, 2, 3, 4, 5, 7];

$editableYear = (int) date('Y') + 1;
$year = (int) ($_GET['y'] ?? $editableYear);
if ($year < 1900 || $year > 2100) {
    $year = $editableYear;
}
// One part of the budget at a time (sidebar: Budget > Income, ...); none = the summary.
$cat = isset(CATEGORIES[$_GET['cat'] ?? '']) ? $_GET['cat'] : '';
$self = 'Budget.php?y=' . $year . ($cat !== '' ? '&cat=' . $cat : '');

// Most recent year before $y that has any amounts (the source for "Copy amounts").
function budget_latest_year_before($db, $y) {
    $parts = [];
    foreach (CATEGORIES as $c) {
        $parts[] = "SELECT MAX({$c['year']}) AS y FROM {$c['set']} WHERE {$c['year']} < $y";
    }
    $row = one_row($db, 'SELECT MAX(y) AS y FROM (' . implode(' UNION ALL ', $parts) . ') t');
    return $row && $row['y'] ? (int) $row['y'] : null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Copy last year's amounts into next year, only where an amount is still missing.
    if ($action === 'copy_year') {
        if (!app_token_ok() || $year !== $editableYear) {
            app_redirect($self, false, "Only the $editableYear budget can be filled in.");
        }
        $prev = budget_latest_year_before($db, $year);
        if ($prev === null) {
            app_redirect($self, false, 'There is no earlier budget to copy from.');
        }
        $copied = 0;
        foreach (CATEGORIES as $c) {
            $extra = $c['position'] ? ", {$c['position']}" : '';
            $match = $c['position'] ? " AND t.{$c['position']} = s.{$c['position']}" : '';
            run($db, "INSERT INTO {$c['set']} ({$c['id']}$extra, {$c['amount']}, {$c['year']})
                      SELECT s.{$c['id']}" . ($c['position'] ? ", s.{$c['position']}" : '') . ", s.{$c['amount']}, ?
                      FROM {$c['set']} s
                      WHERE s.{$c['year']} = ?
                        AND NOT EXISTS (SELECT 1 FROM {$c['set']} t WHERE t.{$c['id']} = s.{$c['id']} AND t.{$c['year']} = ?$match)", 'iii', $year, $prev, $year);
            $copied += $db->affected_rows;
        }
        app_redirect($self, true, "Copied $copied amounts from $prev. Adjust them as needed.");
    }

    $c = CATEGORIES[$_POST['cat'] ?? ''] ?? null;
    if (!app_token_ok() || !$c) {
        app_redirect($self, false, 'The page expired. Please try again.');
    }
    $old = array_map('strval', array_intersect_key($_POST, array_flip(['action', 'cat', 'account_id', 'set_id', 'code', 'name', 'position', 'amount'])));

    if ($action === 'save_account' || $action === 'delete_account') {
        $id = (int) ($_POST['account_id'] ?? 0);
        if ($action === 'delete_account') {
            $row = one_row($db, "SELECT {$c['name']} AS n FROM {$c['acct']} WHERE {$c['id']} = ?", 'i', $id);
            if (!$row) {
                app_redirect($self, false, 'That account no longer exists.');
            }
            if ($_POST['cat'] === 'noe' && in_array($id, PROTECTED_NOE, true)) {
                app_redirect($self, false, "\"{$row['n']}\" is used by Special Projects, so it cannot be deleted.");
            }
            $used = one_row($db, "SELECT COUNT(*) AS n FROM {$c['set']} WHERE {$c['id']} = ?", 'i', $id)['n'];
            if ($used > 0) {
                app_redirect($self, false, "\"{$row['n']}\" has amounts in $used budget entries, so it cannot be deleted.");
            }
            run($db, "DELETE FROM {$c['acct']} WHERE {$c['id']} = ?", 'i', $id);
            app_redirect($self, true, "Deleted the account \"{$row['n']}\".");
        }
        $code = trim($_POST['code'] ?? '');
        $name = clean_name($_POST['name'] ?? '');
        if (!preg_match('/^\d{1,9}$/', $code)) {
            app_redirect($self, false, 'Enter the account code as a number, for example 1000.', $old);
        }
        if ($name === '' || strlen($name) > 100) {
            app_redirect($self, false, 'Enter the account name (up to 100 characters).', $old);
        }
        $dupe = one_row($db, "SELECT {$c['name']} AS n, {$c['code']} AS c FROM {$c['acct']} WHERE ({$c['code']} = ? OR {$c['name']} = ?) AND {$c['id']} <> ?", 'isi', $code, $name, $id);
        if ($dupe) {
            app_redirect($self, false, "Code {$dupe['c']} / \"{$dupe['n']}\" already exists in {$c['label']}.", $old);
        }
        if ($id > 0) {
            run($db, "UPDATE {$c['acct']} SET {$c['code']} = ?, {$c['name']} = ? WHERE {$c['id']} = ?", 'isi', $code, $name, $id);
            app_redirect($self, true, "Updated the account \"$name\".");
        }
        run($db, "INSERT INTO {$c['acct']} ({$c['code']}, {$c['name']}) VALUES (?, ?)", 'is', $code, $name);
        app_redirect($self, true, "Added the account \"$name\" to {$c['label']}.");
    }

    // Amounts: next year only.
    if ($year !== $editableYear) {
        app_redirect($self, false, "The $year budget is locked. Amounts can only be prepared for $editableYear.");
    }

    if ($action === 'delete_amount') {
        $sid = (int) ($_POST['set_id'] ?? 0);
        run($db, "DELETE FROM {$c['set']} WHERE {$c['setid']} = ? AND {$c['year']} = ?", 'ii', $sid, $year);
        app_redirect($self, true, 'Amount removed.');
    }

    if ($action === 'save_amount') {
        $id = (int) ($_POST['account_id'] ?? 0);
        $sid = (int) ($_POST['set_id'] ?? 0);
        $amount = parse_amount($_POST['amount'] ?? '');
        $position = $c['position'] ? clean_name($_POST['position'] ?? '') : null;
        $acct = one_row($db, "SELECT {$c['name']} AS n FROM {$c['acct']} WHERE {$c['id']} = ?", 'i', $id);
        if (!$acct) {
            app_redirect($self, false, 'That account no longer exists.');
        }
        if ($c['position'] && ($position === '' || strlen($position) > 100)) {
            app_redirect($self, false, 'Enter the position, for example Punong Barangay.', $old);
        }
        if ($amount === null) {
            app_redirect($self, false, 'Enter an amount greater than zero, for example 25,000.', $old);
        }
        // One amount per account per year (per position for Personal Services).
        $dupe = $c['position']
            ? one_row($db, "SELECT 1 FROM {$c['set']} WHERE {$c['id']} = ? AND {$c['year']} = ? AND {$c['position']} = ? AND {$c['setid']} <> ?", 'iisi', $id, $year, $position, $sid)
            : one_row($db, "SELECT 1 FROM {$c['set']} WHERE {$c['id']} = ? AND {$c['year']} = ? AND {$c['setid']} <> ?", 'iii', $id, $year, $sid);
        if ($dupe) {
            app_redirect($self, false, "\"{$acct['n']}\"" . ($position ? " for $position" : '') . " already has an amount for $year.", $old);
        }
        if ($sid > 0) {
            if ($c['position']) {
                run($db, "UPDATE {$c['set']} SET {$c['position']} = ?, {$c['amount']} = ? WHERE {$c['setid']} = ? AND {$c['year']} = ?", 'sdii', $position, $amount, $sid, $year);
            } else {
                run($db, "UPDATE {$c['set']} SET {$c['amount']} = ? WHERE {$c['setid']} = ? AND {$c['year']} = ?", 'dii', $amount, $sid, $year);
            }
        } elseif ($c['position']) {
            run($db, "INSERT INTO {$c['set']} ({$c['id']}, {$c['position']}, {$c['amount']}, {$c['year']}) VALUES (?, ?, ?, ?)", 'isdi', $id, $position, $amount, $year);
        } else {
            run($db, "INSERT INTO {$c['set']} ({$c['id']}, {$c['amount']}, {$c['year']}) VALUES (?, ?, ?)", 'idi', $id, $amount, $year);
        }
        app_redirect($self, true, "Saved " . peso($amount) . " for \"{$acct['n']}\"" . ($position ? " ($position)" : '') . ".");
    }
}

$flash = app_take_flash();
$reopen = ($flash && !$flash[0] && $flash[2]) ? $flash[2] : null;

// Accounts and this year's amounts, per category.
$data = [];
$totals = [];
foreach (CATEGORIES as $key => $c) {
    $accounts = all_rows($db, "SELECT {$c['id']} AS id, {$c['code']} AS code, {$c['name']} AS name,
                                      (SELECT COUNT(*) FROM {$c['set']} s WHERE s.{$c['id']} = a.{$c['id']}) AS used
                               FROM {$c['acct']} a ORDER BY {$c['code']}");
    $pos = $c['position'] ? "{$c['position']}" : "''";
    $amounts = all_rows($db, "SELECT {$c['setid']} AS sid, {$c['id']} AS id, $pos AS position, {$c['amount']} AS amount
                              FROM {$c['set']} WHERE {$c['year']} = ? ORDER BY position", 'i', $year);
    foreach ($accounts as &$a) {
        $a['entries'] = array_values(array_filter($amounts, function ($m) use ($a) { return (int) $m['id'] === (int) $a['id']; }));
    }
    unset($a);
    $data[$key] = $accounts;
    $totals[$key] = array_sum(array_column($amounts, 'amount'));
}
$income = $totals['income'];
$expenses = $totals['ps'] + $totals['mooe'] + $totals['noe'];

$years = [$editableYear, $year];
foreach (CATEGORIES as $c) {
    foreach (all_rows($db, "SELECT DISTINCT {$c['year']} AS y FROM {$c['set']}") as $r) {
        $years[] = (int) $r['y'];
    }
}
$years = array_unique($years);
rsort($years);
$editable = $year === $editableYear;
$hasAny = $income + $expenses > 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo app_head('Budget'); ?>
</head>
<body>
    <?php echo app_alert($flash); ?>
<?php
    $withAmount = function ($key) use ($data) { return count(array_filter($data[$key], function ($a) { return (bool) $a['entries']; })); };
    echo ui_actions('<a class="btn btn-outline-primary" target="_blank" href="printFundOperation.php?year=' . $year . '"><i class="bi bi-printer" aria-hidden="true"></i> Print ' . $year . '</a>'
        . ($cat !== '' ? '<button class="btn btn-primary js-account" type="button" data-cat="' . e($cat) . '"><i class="bi bi-plus-lg" aria-hidden="true"></i> Account</button>' : ''));
    if ($cat === '') {
        $allAccounts = array_sum(array_map('count', $data));
        $allWith = array_sum(array_map($withAmount, array_keys(CATEGORIES)));
        echo ui_stats([
            ['label' => "Total income, $year", 'value' => peso($income), 'icon' => 'arrow-down-circle-fill', 'tone' => 'green', 'id' => 'totalIncome', 'href' => "Budget.php?y=$year&cat=income"],
            ['label' => "Total expenditures, $year", 'value' => peso($expenses), 'icon' => 'arrow-up-circle-fill', 'tone' => 'red', 'id' => 'totalExpenses'],
            ['label' => "Balance, $year", 'value' => ($income - $expenses < 0 ? '−' : '') . peso(abs($income - $expenses)), 'icon' => 'wallet2', 'tone' => $income - $expenses < 0 ? 'red' : 'ink'],
            ['label' => 'Accounts with an amount', 'value' => "$allWith of $allAccounts", 'icon' => 'list-check', 'tone' => 'teal'],
        ]);
    } else {
        $n = count($data[$cat]);
        $w = $withAmount($cat);
        echo ui_stats([
            ['label' => CATEGORIES[$cat]['label'] . ", $year", 'value' => peso($totals[$cat]), 'icon' => $cat === 'income' ? 'arrow-down-circle-fill' : 'arrow-up-circle-fill', 'tone' => $cat === 'income' ? 'green' : 'red'],
            ['label' => 'Accounts', 'value' => $n, 'icon' => 'list-ul', 'tone' => 'ink'],
            ['label' => 'With an amount', 'value' => $w, 'icon' => 'check-circle-fill', 'tone' => 'teal'],
            ['label' => 'Still without an amount', 'value' => $n - $w, 'icon' => 'hourglass-split', 'tone' => $n - $w && $editable ? 'amber' : 'teal'],
        ]);
    }
    $filter = '<form method="get" id="yearForm" class="d-flex flex-wrap align-items-end gap-2"><div><label class="form-label" for="y">Budget year</label><select class="form-select" id="y" name="y">';
    foreach ($years as $yy) {
        $filter .= '<option value="' . $yy . '"' . ($year === $yy ? ' selected' : '') . '>' . $yy . ($yy === $editableYear ? ' (being prepared)' : '') . '</option>';
    }
    $filter .= '</select></div>' . ($cat !== '' ? '<input type="hidden" name="cat" value="' . e($cat) . '">' : '') . '<noscript><button class="btn btn-primary" type="submit">Show</button></noscript>'
        . '<p class="small text-secondary mb-2 ms-2">' . ($editable ? "You are preparing the $year budget. Amounts can be added, changed and removed." : "The $year budget is locked. Only the $editableYear budget can be changed.") . '</p></form>';
    echo ui_toolbar('budget', $filter, 'budget-' . $year . ($cat !== '' ? '-' . $cat : ''), 'Search accounts', true);
?>
<?php if ($cat === '') { ?>
<?php if ($editable && !$hasAny && ($copyFrom = budget_latest_year_before($db, $year)) !== null) { ?>
    <form method="post" action="<?php echo e($self); ?>" class="alert alert-success d-flex flex-wrap align-items-center gap-2">
        <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
        <input type="hidden" name="action" value="copy_year">
        <span class="flex-grow-1">The <?php echo $year; ?> budget is empty. Start from the <?php echo $copyFrom; ?> amounts and adjust them?</span>
        <button class="btn btn-primary btn-sm" type="submit"><i class="bi bi-files" aria-hidden="true"></i> Copy amounts from <?php echo $copyFrom; ?></button>
    </form>
<?php } ?>
    <div class="table-responsive">
        <table class="table list-rows" data-list="budget" id="budgetParts">
            <thead><tr><th>Part of the <?php echo $year; ?> budget</th><th class="text-end">Accounts</th><th class="text-end">With an amount</th><th class="text-end">Total</th><th data-no-export><span class="visually-hidden">Action</span></th></tr></thead>
            <tbody>
<?php foreach (CATEGORIES as $key => $c) { ?>
                <tr>
                    <td><div class="row-name"><span class="row-icon" aria-hidden="true"><i class="bi bi-<?php echo $key === 'income' ? 'arrow-down' : 'arrow-up'; ?>"></i></span><a class="row-title" href="Budget.php?y=<?php echo $year; ?>&amp;cat=<?php echo $key; ?>"><?php echo e($c['label']); ?></a></div></td>
                    <td class="text-end"><?php echo count($data[$key]); ?></td>
                    <td class="text-end"><?php echo $withAmount($key); ?></td>
                    <td class="text-end text-nowrap fw-semibold"><?php echo peso($totals[$key]); ?></td>
                    <td class="row-actions"><a class="btn btn-sm btn-primary" href="Budget.php?y=<?php echo $year; ?>&amp;cat=<?php echo $key; ?>">View</a></td>
                </tr>
<?php } ?>
            </tbody>
        </table>
    </div>
<?php } ?>

<?php foreach (CATEGORIES as $key => $c) { if ($key !== $cat) { continue; } $isPs = $c['position'] !== null; ?>
<?php if (!$data[$key]) { ?>
    <div class="list-empty" id="cat-<?php echo $key; ?>">No accounts yet. Add one with "Account".</div>
<?php } else { ?>
    <div class="table-responsive">
        <table class="table list-rows" data-list="budget" id="cat-<?php echo $key; ?>">
            <thead><tr><th>Account</th><th>Code</th><th class="text-end">Amount</th><th data-no-export><span class="visually-hidden">Action</span></th></tr></thead>
            <tbody>
<?php foreach ($data[$key] as $a) {
        $single = !$isPs ? ($a['entries'][0] ?? null) : null;
        $protected = $key === 'noe' && in_array((int) $a['id'], PROTECTED_NOE, true);
        $canDelete = !$protected && (int) $a['used'] === 0;
        $amount = $isPs ? array_sum(array_column($a['entries'], 'amount')) : ($single ? (float) $single['amount'] : null); ?>
                <tr>
                    <td>
                        <div class="row-name"><span class="row-icon" aria-hidden="true"><i class="bi bi-journal-bookmark-fill"></i></span><div class="row-title"><?php echo e($a['name']); ?></div></div>
<?php if ($isPs && $a['entries']) { ?>
                        <ul class="list-unstyled small mt-2 mb-0 ms-5 ps-2">
<?php foreach ($a['entries'] as $m) { ?>
                            <li class="d-flex flex-wrap align-items-center gap-2 py-1">
                                <span class="me-auto"><?php echo e($m['position']); ?>: <strong><?php echo peso($m['amount']); ?></strong></span>
<?php if ($editable) { ?>
                                <button class="btn btn-sm btn-link p-0 js-amount" type="button" data-cat="<?php echo $key; ?>" data-account="<?php echo (int) $a['id']; ?>" data-name="<?php echo e($a['name']); ?>" data-sid="<?php echo (int) $m['sid']; ?>" data-position="<?php echo e($m['position']); ?>" data-amount="<?php echo e(number_format((float) $m['amount'], 2, '.', '')); ?>">Edit</button>
                                <button class="btn btn-sm btn-link text-danger p-0 js-del-amount" type="button" data-cat="<?php echo $key; ?>" data-sid="<?php echo (int) $m['sid']; ?>" data-name="<?php echo e($a['name'] . ' – ' . $m['position']); ?>">Remove</button>
<?php } ?>
                            </li>
<?php } ?>
                        </ul>
<?php } ?>
                    </td>
                    <td class="text-secondary"><?php echo e($a['code']); ?></td>
                    <td class="text-end text-nowrap fw-semibold" data-export="<?php echo $amount !== null ? number_format($amount, 2, '.', '') : ''; ?>"><?php echo $amount !== null && ($single || $a['entries']) ? peso($amount) : '<span class="text-secondary fw-normal">not set</span>'; ?></td>
                    <td class="row-actions">
<?php if ($editable) { if ($isPs) { ?>
                        <button class="btn btn-sm btn-outline-primary js-amount" type="button" data-cat="<?php echo $key; ?>" data-account="<?php echo (int) $a['id']; ?>" data-name="<?php echo e($a['name']); ?>"><i class="bi bi-plus-lg" aria-hidden="true"></i> Position</button>
<?php } elseif (!$single) { ?>
                        <button class="btn btn-sm btn-primary js-amount" type="button" data-cat="<?php echo $key; ?>" data-account="<?php echo (int) $a['id']; ?>" data-name="<?php echo e($a['name']); ?>">Set amount</button>
<?php } } ?>
                        <div class="btn-group">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="More for <?php echo e($a['name']); ?>"><i class="bi bi-three-dots" aria-hidden="true"></i></button>
                            <ul class="dropdown-menu dropdown-menu-end">
<?php if ($editable && $single) { ?>
                                <li><button class="dropdown-item js-amount" type="button" data-cat="<?php echo $key; ?>" data-account="<?php echo (int) $a['id']; ?>" data-name="<?php echo e($a['name']); ?>" data-sid="<?php echo (int) $single['sid']; ?>" data-amount="<?php echo e(number_format((float) $single['amount'], 2, '.', '')); ?>">Edit amount</button></li>
                                <li><button class="dropdown-item js-del-amount" type="button" data-cat="<?php echo $key; ?>" data-sid="<?php echo (int) $single['sid']; ?>" data-name="<?php echo e($a['name']); ?>">Remove amount</button></li>
<?php } ?>
                                <li><button class="dropdown-item js-account" type="button" data-cat="<?php echo $key; ?>" data-id="<?php echo (int) $a['id']; ?>" data-code="<?php echo e($a['code']); ?>" data-name="<?php echo e($a['name']); ?>">Edit account</button></li>
                                <li><button class="dropdown-item text-danger js-del-account" type="button" data-cat="<?php echo $key; ?>" data-id="<?php echo (int) $a['id']; ?>" data-name="<?php echo e($a['name']); ?>"<?php echo $canDelete ? '' : ' disabled'; ?> title="<?php echo $protected ? 'Used by Special Projects' : ($canDelete ? '' : 'Has budget amounts'); ?>">Delete account</button></li>
                            </ul>
                        </div>
                    </td>
                </tr>
<?php } ?>
            </tbody>
        </table>
    </div>
    <?php echo ui_pager('budget'); ?>
<?php } ?>
<?php } ?>

    <!-- Set or edit an amount -->
    <div class="modal fade" id="amountModal" tabindex="-1" aria-labelledby="amountTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="amountForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="amountTitle">Set amount</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
<?php if ($reopen && ($reopen['action'] ?? '') === 'save_amount') { ?>
                    <div class="alert alert-danger" role="alert"><?php echo e($flash[1]); ?></div>
<?php } ?>
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="save_amount">
                    <input type="hidden" name="cat">
                    <input type="hidden" name="account_id">
                    <input type="hidden" name="set_id" value="0">
                    <p class="mb-3"><span class="fw-semibold" id="amountAccount"></span> · <?php echo $year; ?></p>
                    <div class="mb-3 js-position">
                        <label class="form-label required" for="position">Position</label>
                        <input class="form-control" id="position" name="position" maxlength="100" placeholder="For example: Punong Barangay">
                    </div>
                    <label class="form-label required" for="amount">Amount (₱)</label>
                    <input class="form-control text-end" type="text" inputmode="decimal" id="amount" name="amount" required placeholder="0.00" pattern="[0-9,]+(\.[0-9]{1,2})?" title="Numbers only, up to 2 decimals, for example 25,000.00">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Add or edit an account -->
    <div class="modal fade" id="accountModal" tabindex="-1" aria-labelledby="accountTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="accountForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="accountTitle">Add account</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
<?php if ($reopen && ($reopen['action'] ?? '') === 'save_account') { ?>
                    <div class="alert alert-danger" role="alert"><?php echo e($flash[1]); ?></div>
<?php } ?>
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="save_account">
                    <input type="hidden" name="cat">
                    <input type="hidden" name="account_id" value="0">
                    <p class="text-secondary small mb-3" id="accountCat"></p>
                    <div class="row g-2">
                        <div class="col-4">
                            <label class="form-label required" for="code">Code</label>
                            <input class="form-control" id="code" name="code" inputmode="numeric" pattern="[0-9]{1,9}" title="Numbers only" required>
                        </div>
                        <div class="col-8">
                            <label class="form-label required" for="name">Account name</label>
                            <input class="form-control" id="name" name="name" maxlength="100" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="accountSave">Add</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Confirm a delete -->
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="confirmForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="confirmTitle">Delete</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action">
                    <input type="hidden" name="cat">
                    <input type="hidden" name="set_id">
                    <input type="hidden" name="account_id">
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
<script>
(function () {
    var labels = <?php echo json_encode(array_map(function ($c) { return $c['label']; }, CATEGORIES)); ?>;
    var amountForm = document.getElementById('amountForm');
    var amountModal = new bootstrap.Modal(document.getElementById('amountModal'));
    var accountForm = document.getElementById('accountForm');
    var accountModal = new bootstrap.Modal(document.getElementById('accountModal'));
    var confirmForm = document.getElementById('confirmForm');
    var confirmModal = new bootstrap.Modal(document.getElementById('confirmModal'));

    document.getElementById('y').addEventListener('change', function () { document.getElementById('yearForm').submit(); });

    function set(form, values) {
        Object.keys(values).forEach(function (k) { form.elements[k].value = values[k] === undefined ? '' : values[k]; });
    }

    function openAmount(v) {
        var ps = v.cat === 'ps';
        set(amountForm, { cat: v.cat, account_id: v.account, set_id: v.sid || '0', position: v.position, amount: v.amount });
        document.getElementById('amountAccount').textContent = v.name;
        amountForm.querySelector('.js-position').classList.toggle('d-none', !ps);
        amountForm.elements.position.required = ps;
        document.getElementById('amountTitle').textContent = ps ? (v.sid ? 'Edit position' : 'Add position') : (v.sid ? 'Edit amount' : 'Set amount');
        amountForm.dataset.focus = ps ? 'position' : 'amount';
        amountModal.show();
    }
    document.getElementById('amountModal').addEventListener('shown.bs.modal', function () { amountForm.elements[amountForm.dataset.focus].focus(); });

    function openAccount(v) {
        set(accountForm, { cat: v.cat, account_id: v.id || '0', code: v.code, name: v.name });
        document.getElementById('accountCat').textContent = labels[v.cat];
        document.getElementById('accountTitle').textContent = v.id ? 'Edit account' : 'Add account';
        document.getElementById('accountSave').textContent = v.id ? 'Save changes' : 'Add';
        accountModal.show();
    }
    document.getElementById('accountModal').addEventListener('shown.bs.modal', function () { accountForm.elements.code.focus(); });

    ['amountModal', 'accountModal'].forEach(function (id) {
        document.getElementById(id).addEventListener('hidden.bs.modal', function () {
            var err = this.querySelector('.alert');
            if (err) err.remove();
        });
    });

    document.addEventListener('click', function (ev) {
        var b = ev.target.closest('button');
        if (!b) return;
        var d = b.dataset;
        if (b.classList.contains('js-amount')) {
            openAmount({ cat: d.cat, account: d.account, name: d.name, sid: d.sid, position: d.position, amount: d.amount });
        } else if (b.classList.contains('js-account')) {
            openAccount({ cat: d.cat, id: d.id, code: d.code, name: d.name });
        } else if (b.classList.contains('js-del-amount')) {
            set(confirmForm, { action: 'delete_amount', cat: d.cat, set_id: d.sid, account_id: '' });
            document.getElementById('confirmTitle').textContent = 'Remove amount';
            document.getElementById('confirmText').textContent = 'Remove the <?php echo $year; ?> amount for "' + d.name + '"?';
            confirmModal.show();
        } else if (b.classList.contains('js-del-account')) {
            set(confirmForm, { action: 'delete_account', cat: d.cat, account_id: d.id, set_id: '' });
            document.getElementById('confirmTitle').textContent = 'Delete account';
            document.getElementById('confirmText').textContent = 'Delete the account "' + d.name + '" from ' + labels[d.cat] + '?';
            confirmModal.show();
        }
    });
<?php if ($reopen && ($reopen['action'] ?? '') === 'save_amount') {
        $acctName = '';
        foreach ($data[$reopen['cat']] ?? [] as $a) {
            if ((int) $a['id'] === (int) ($reopen['account_id'] ?? 0)) {
                $acctName = $a['name'];
            }
        } ?>
    openAmount(<?php echo json_encode(['cat' => $reopen['cat'], 'account' => $reopen['account_id'] ?? '', 'name' => $acctName, 'sid' => ($reopen['set_id'] ?? '0') === '0' ? '' : $reopen['set_id'], 'position' => $reopen['position'] ?? '', 'amount' => $reopen['amount'] ?? ''], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>);
<?php } elseif ($reopen && ($reopen['action'] ?? '') === 'save_account') { ?>
    openAccount(<?php echo json_encode(['cat' => $reopen['cat'], 'id' => ($reopen['account_id'] ?? '0') === '0' ? '' : $reopen['account_id'], 'code' => $reopen['code'] ?? '', 'name' => $reopen['name'] ?? ''], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>);
<?php } ?>
})();
</script>
</body>
</html>
