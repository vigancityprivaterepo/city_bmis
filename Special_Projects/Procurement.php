<?php
// Annual procurement plan: items with unit cost x quantity = total, and a grand total.
// Replaces AnnualProcurementPlan.php and insert_procurement.php. Table unchanged.
require __DIR__ . '/lib.php';

$self = 'Procurement.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!app_token_ok()) {
        app_redirect($self, false, 'The page expired. Please try again.');
    }
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);
    if ($action === 'delete') {
        $row = one_row($db, 'SELECT item FROM annual_procurement WHERE id = ?', 'i', $id);
        run($db, 'DELETE FROM annual_procurement WHERE id = ?', 'i', $id);
        app_redirect($self, true, $row ? "Deleted \"{$row['item']}\"." : '');
    }
    if ($action === 'save') {
        $v = [];
        foreach (['item', 'description', 'unit', 'ucost', 'quantity'] as $k) {
            $v[$k] = clean_name($_POST[$k] ?? '');
        }
        $old = ['id' => (string) $id] + $v;
        $ucost = parse_amount($v['ucost']);
        if ($v['item'] === '' || strlen($v['item']) > 200) {
            app_redirect($self, false, 'Enter the item (up to 200 characters).', $old);
        }
        if (strlen($v['description']) > 255) {
            app_redirect($self, false, 'Keep the description under 255 characters.', $old);
        }
        if ($v['unit'] === '' || strlen($v['unit']) > 50) {
            app_redirect($self, false, 'Enter the unit, for example pc, box or ream.', $old);
        }
        if ($ucost === null) {
            app_redirect($self, false, 'Enter the unit cost, for example 250.00.', $old);
        }
        if (!preg_match('/^\d{1,7}$/', $v['quantity']) || (int) $v['quantity'] < 1) {
            app_redirect($self, false, 'Enter a quantity of 1 or more.', $old);
        }
        $qty = (int) $v['quantity'];
        $total = round($ucost * $qty, 2);
        if ($id > 0) {
            run($db, 'UPDATE annual_procurement SET item = ?, description = ?, unit = ?, ucost = ?, quantity = ?, total = ? WHERE id = ?',
                'sssdidi', $v['item'], $v['description'], $v['unit'], $ucost, $qty, $total, $id);
            app_redirect($self, true, "Updated \"{$v['item']}\".");
        }
        run($db, 'INSERT INTO annual_procurement (item, description, unit, ucost, quantity, total) VALUES (?, ?, ?, ?, ?, ?)',
            'sssdid', $v['item'], $v['description'], $v['unit'], $ucost, $qty, $total);
        app_redirect($self, true, "Added \"{$v['item']}\" (" . peso($total) . ').');
    }
}

$flash = app_take_flash();
$reopen = ($flash && !$flash[0] && $flash[2]) ? $flash[2] : null;
$rows = all_rows($db, 'SELECT * FROM annual_procurement ORDER BY item, id');
$grand = array_sum(array_column($rows, 'total'));
$units = array_column(all_rows($db, 'SELECT DISTINCT unit FROM annual_procurement ORDER BY unit'), 'unit');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo app_head('Procurement plan'); ?>
</head>
<body>
    <?php echo app_alert($flash); ?>

<?php
    echo ui_actions('<a class="btn btn-outline-primary" target="_blank" href="print.php?list=procurement"><i class="bi bi-printer" aria-hidden="true"></i> Print</a>'
        . '<button class="btn btn-primary js-edit" type="button"><i class="bi bi-plus-lg" aria-hidden="true"></i> Item</button>');
    echo ui_stats([
        ['label' => 'Total of the plan', 'value' => peso($grand), 'icon' => 'cart-fill', 'tone' => 'green', 'id' => 'grandTotal'],
        ['label' => 'Items', 'value' => count($rows), 'icon' => 'list-ul', 'tone' => 'ink'],
    ]);
    echo ui_toolbar('procurement', '', 'procurement-plan', 'Search items');
?>
<?php if (!$rows) { ?>
        <div class="list-empty">No items in the procurement plan yet. Add one with "+ Item".</div>
<?php } else { ?>
        <div class="table-responsive">
            <table class="table list-rows" data-list="procurement">
                <thead><tr><th>Item</th><th class="text-end">Quantity</th><th class="text-end">Unit cost</th><th class="text-end">Total</th><th data-no-export><span class="visually-hidden">Action</span></th></tr></thead>
                <tbody>
<?php foreach ($rows as $r) {
        $data = ['id' => (int) $r['id'], 'item' => $r['item'], 'description' => $r['description'], 'unit' => $r['unit'],
                 'ucost' => number_format((float) $r['ucost'], 2, '.', ''), 'quantity' => (string) $r['quantity']]; ?>
                    <tr>
                        <td><div class="row-name"><span class="row-icon" aria-hidden="true"><i class="bi bi-box-seam-fill"></i></span><div><div class="row-title"><?php echo e($r['item']); ?></div><?php echo $r['description'] !== '' ? '<div class="row-sub">' . e($r['description']) . '</div>' : ''; ?></div></div></td>
                        <td class="text-end text-nowrap"><?php echo number_format((int) $r['quantity']) . ' ' . e($r['unit']); ?></td>
                        <td class="text-end text-nowrap"><?php echo peso($r['ucost']); ?></td>
                        <td class="text-end text-nowrap fw-semibold"><?php echo peso($r['total']); ?></td>
                        <td class="row-actions">
                            <div class="btn-group">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Actions for <?php echo e($r['item']); ?>"><i class="bi bi-three-dots" aria-hidden="true"></i></button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><button class="dropdown-item js-edit" type="button" data-row="<?php echo e(json_encode($data)); ?>">Edit</button></li>
                                    <li><button class="dropdown-item text-danger js-delete" type="button" data-id="<?php echo (int) $r['id']; ?>" data-name="<?php echo e($r['item']); ?>">Delete</button></li>
                                </ul>
                            </div>
                        </td>
                    </tr>
<?php } ?>
                </tbody>
            </table>
        </div>
        <?php echo ui_pager('procurement'); ?>
<?php } ?>

    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="editForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="editTitle">Add item</h2>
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
                            <label class="form-label required" for="item">Item</label>
                            <input class="form-control" id="item" name="item" maxlength="200" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="description">Description</label>
                            <input class="form-control" id="description" name="description" maxlength="255">
                        </div>
                        <div class="col-4">
                            <label class="form-label required" for="quantity">Quantity</label>
                            <input class="form-control" type="number" min="1" step="1" id="quantity" name="quantity" required>
                        </div>
                        <div class="col-3">
                            <label class="form-label required" for="unit">Unit</label>
                            <input class="form-control" id="unit" name="unit" maxlength="50" list="unitList" required placeholder="pc">
                            <datalist id="unitList"><?php foreach (array_unique(array_merge($units, ['pc', 'box', 'ream', 'pack', 'set', 'unit', 'lot'])) as $u) { ?><option value="<?php echo e($u); ?>"><?php } ?></datalist>
                        </div>
                        <div class="col-5">
                            <label class="form-label required" for="ucost">Unit cost (₱)</label>
                            <input class="form-control text-end" id="ucost" name="ucost" inputmode="decimal" pattern="[0-9,]+(\.[0-9]{1,2})?" title="Numbers only, up to 2 decimals" required>
                        </div>
                        <div class="col-12 text-end text-secondary">Total: <span class="fw-semibold text-body" id="lineTotal">₱0.00</span></div>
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
                    <h2 class="modal-title h5" id="confirmTitle">Delete item</h2>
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
(function () {
    var f = document.getElementById('editForm').elements;
    // Live total in the popup: quantity x unit cost.
    function update() {
        var cost = parseFloat(String(f.ucost.value).replace(/,/g, '')) || 0;
        var qty = parseInt(f.quantity.value, 10) || 0;
        document.getElementById('lineTotal').textContent = '₱' + (cost * qty).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }
    f.ucost.addEventListener('input', update);
    f.quantity.addEventListener('input', update);
    ProjectsPage.init({
        defaults: { id: '0' },
        noun: 'item',
        onOpen: update,
        reopen: <?php echo $reopen ? json_encode($reopen, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) : 'null'; ?>
    });
})();
</script>
</body>
</html>
