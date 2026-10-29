<?php
// Medicine inventory: stock with expiry and low-stock warnings; add, edit, restock,
// delete (only if never given out) and record medicine given, all in popups.
// Replaces view.php, edit.php, delete.php and dashboard.php. Tables are unchanged.
require __DIR__ . '/lib.php';

$self = 'Medicines.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!app_token_ok()) {
        app_redirect($self, false, 'The page expired. Please try again.');
    }
    health_handle_given_post($db, $self);
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    if ($action === 'restock') {
        $qty = (string) ($_POST['qty'] ?? '');
        $old = ['form' => 'restock', 'id' => (string) $id, 'qty' => $qty];
        $drug = one_row($db, 'SELECT drug_Name FROM inventory_drugs WHERE drug_ID = ?', 'i', $id);
        if (!$drug) {
            app_redirect($self, false, 'That medicine no longer exists.');
        }
        if (!preg_match('/^\d{1,6}$/', $qty) || (int) $qty < 1) {
            app_redirect($self, false, 'Enter how many arrived (1 or more).', $old);
        }
        run($db, 'UPDATE inventory_drugs SET drug_Qnty = drug_Qnty + ? WHERE drug_ID = ?', 'ii', (int) $qty, $id);
        app_redirect($self, true, "Added $qty to {$drug['drug_Name']}.");
    }

    if ($action === 'delete') {
        $drug = one_row($db, 'SELECT drug_Name FROM inventory_drugs WHERE drug_ID = ?', 'i', $id);
        $given = one_row($db, 'SELECT COUNT(*) AS n FROM inventory_drugs_release WHERE drug_ID = ?', 'i', $id)['n'];
        if ($drug && $given > 0) {
            app_redirect($self, false, "{$drug['drug_Name']} has been given out $given times, so it cannot be deleted.");
        }
        if ($drug) {
            run($db, 'DELETE FROM inventory_drugs WHERE drug_ID = ?', 'i', $id);
        }
        app_redirect($self, true, $drug ? "Deleted {$drug['drug_Name']}." : '');
    }

    if ($action === 'save') {
        $name = clean_name($_POST['name'] ?? '');
        $desc = clean_name($_POST['description'] ?? '');
        $qty = (string) ($_POST['qty'] ?? '');
        $exp = (string) ($_POST['expiry'] ?? '');
        $old = ['form' => 'medicine', 'id' => (string) $id, 'name' => $name, 'description' => $desc, 'qty' => $qty, 'expiry' => $exp];
        if ($name === '' || strlen($name) > 250) {
            app_redirect($self, false, 'Enter the medicine name.', $old);
        }
        if (strlen($desc) > 250) {
            app_redirect($self, false, 'Keep the description under 250 characters.', $old);
        }
        if (!preg_match('/^\d{1,7}$/', $qty)) {
            app_redirect($self, false, 'Enter the quantity in stock (0 or more).', $old);
        }
        if (!health_valid_date($exp)) {
            app_redirect($self, false, 'Enter the expiration date.', $old);
        }
        if (one_row($db, 'SELECT 1 FROM inventory_drugs WHERE drug_Name = ? AND drug_ID <> ?', 'si', $name, $id)) {
            app_redirect($self, false, "$name is already in the list. Use + Stock to add more.", $old);
        }
        if ($id > 0) {
            run($db, 'UPDATE inventory_drugs SET drug_Name = ?, drug_Description = ?, drug_Qnty = ?, drug_Expiration_Date = ? WHERE drug_ID = ?', 'ssisi', $name, $desc, (int) $qty, $exp, $id);
            app_redirect($self, true, "Updated $name.");
        }
        run($db, 'INSERT INTO inventory_drugs (drug_Name, drug_Description, drug_Qnty, drug_Expiration_Date) VALUES (?, ?, ?, ?)', 'ssis', $name, $desc, (int) $qty, $exp);
        app_redirect($self, true, "Added $name.");
    }
}

$flash = app_take_flash();
$reopen = ($flash && !$flash[0] && $flash[2]) ? $flash[2] : null;

$q = trim($_GET['q'] ?? '');
$like = '%' . $q . '%';
$drugs = all_rows($db, 'SELECT d.*, (SELECT COUNT(*) FROM inventory_drugs_release r WHERE r.drug_ID = d.drug_ID) AS given
                        FROM inventory_drugs d WHERE d.drug_Name LIKE ? OR d.drug_Description LIKE ? ORDER BY d.drug_Name', 'ss', $like, $like);
$allDrugs = all_rows($db, 'SELECT drug_ID, drug_Name, drug_Qnty, drug_Expiration_Date FROM inventory_drugs ORDER BY drug_Name');
$residents = health_residents($db);
$today = date('Y-m-d');
$soon = date('Y-m-d', strtotime('+30 days'));
$expired = count(all_rows($db, 'SELECT drug_ID FROM inventory_drugs WHERE drug_Expiration_Date < CURDATE()'));
$low = count(array_filter($allDrugs, function ($d) { return (int) $d['drug_Qnty'] <= LOW_STOCK; }));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo app_head('Medicines'); ?>
</head>
<body>
    <?php echo app_alert($flash); ?>

<?php if ($expired || $low) { ?>
    <div class="alert alert-warning d-flex flex-wrap gap-3" role="status">
<?php if ($expired) { ?>
        <span><i class="bi bi-exclamation-triangle" aria-hidden="true"></i> <?php echo $expired; ?> expired <?php echo $expired === 1 ? 'medicine' : 'medicines'; ?></span>
<?php } ?>
<?php if ($low) { ?>
        <span><i class="bi bi-box-seam" aria-hidden="true"></i> <?php echo $low; ?> low on stock (<?php echo LOW_STOCK; ?> or fewer)</span>
<?php } ?>
    </div>
<?php } ?>

    <div class="card shadow-sm">
        <div class="card-header bg-white py-3 d-flex flex-wrap align-items-center gap-2">
            <form method="get" class="d-flex gap-2 flex-grow-1" style="max-width: 420px" role="search">
                <input class="form-control" type="search" name="q" value="<?php echo e($q); ?>" placeholder="Search medicines" aria-label="Search medicines">
                <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search" aria-hidden="true"></i><span class="visually-hidden">Search</span></button>
            </form>
            <div class="ms-auto d-flex gap-2">
                <a class="btn btn-outline-primary" href="print.php" target="_blank"><i class="bi bi-printer" aria-hidden="true"></i> Print</a>
                <button class="btn btn-outline-primary js-give" type="button"><i class="bi bi-capsule" aria-hidden="true"></i> Give medicine</button>
                <button class="btn btn-primary js-medicine" type="button"><i class="bi bi-plus-lg" aria-hidden="true"></i> Medicine</button>
            </div>
        </div>
<?php if (!$drugs) { ?>
        <div class="card-body text-secondary"><?php echo $q !== '' ? 'No medicine matches "' . e($q) . '".' : 'No medicines yet. Add one with "+ Medicine".'; ?></div>
<?php } else { ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Medicine</th><th class="text-end">In stock</th><th>Expires</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
<?php foreach ($drugs as $d) {
        $exp = $d['drug_Expiration_Date'];
        $isExpired = $exp && $exp < $today;
        $isSoon = !$isExpired && $exp && $exp <= $soon;
        $isLow = (int) $d['drug_Qnty'] <= LOW_STOCK; ?>
                    <tr>
                        <td>
                            <div class="fw-semibold"><?php echo e($d['drug_Name']); ?></div>
<?php if ($d['drug_Description'] !== '' && $d['drug_Description'] !== null) { ?>
                            <div class="small text-secondary"><?php echo e($d['drug_Description']); ?></div>
<?php } ?>
                        </td>
                        <td class="text-end text-nowrap">
                            <?php echo number_format((int) $d['drug_Qnty']); ?>
<?php if ($isLow) { ?>
                            <span class="badge text-bg-warning ms-1">Low stock</span>
<?php } ?>
                        </td>
                        <td class="text-nowrap">
                            <?php echo $exp ? e(date('M j, Y', strtotime($exp))) : '<span class="text-secondary">&mdash;</span>'; ?>
<?php if ($isExpired) { ?>
                            <span class="badge text-bg-danger ms-1">Expired</span>
<?php } elseif ($isSoon) { ?>
                            <span class="badge text-bg-warning ms-1">Expires soon</span>
<?php } ?>
                        </td>
                        <td class="text-end text-nowrap">
                            <button class="btn btn-sm btn-outline-primary js-give" type="button" data-drug="<?php echo (int) $d['drug_ID']; ?>"<?php echo (int) $d['drug_Qnty'] < 1 || $isExpired ? ' disabled' : ''; ?><?php echo $isExpired ? ' title="Expired"' : ''; ?>>Give</button>
                            <button class="btn btn-sm btn-outline-primary js-restock" type="button" data-id="<?php echo (int) $d['drug_ID']; ?>" data-name="<?php echo e($d['drug_Name']); ?>"><i class="bi bi-plus-lg" aria-hidden="true"></i> Stock</button>
                            <button class="btn btn-sm btn-outline-secondary js-medicine" type="button" data-id="<?php echo (int) $d['drug_ID']; ?>" data-name="<?php echo e($d['drug_Name']); ?>" data-description="<?php echo e($d['drug_Description']); ?>" data-qty="<?php echo (int) $d['drug_Qnty']; ?>" data-expiry="<?php echo e($exp); ?>">Edit</button>
                            <button class="btn btn-sm btn-outline-danger js-delete" type="button" data-id="<?php echo (int) $d['drug_ID']; ?>" data-name="<?php echo e($d['drug_Name']); ?>" data-given="<?php echo (int) $d['given']; ?>" aria-label="Delete <?php echo e($d['drug_Name']); ?>"><i class="bi bi-trash" aria-hidden="true"></i></button>
                        </td>
                    </tr>
<?php } ?>
                </tbody>
            </table>
        </div>
<?php } ?>
    </div>

    <!-- Add or edit a medicine -->
    <div class="modal fade" id="medicineModal" tabindex="-1" aria-labelledby="medicineTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="medicineForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="medicineTitle">Add medicine</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
<?php if ($reopen && $reopen['form'] === 'medicine') { ?>
                    <div class="alert alert-danger" role="alert"><?php echo e($flash[1]); ?></div>
<?php } ?>
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="id" value="0">
                    <div class="mb-3">
                        <label class="form-label required" for="m_name">Medicine name</label>
                        <input class="form-control" id="m_name" name="name" maxlength="250" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="m_description">Description</label>
                        <input class="form-control" id="m_description" name="description" maxlength="250" placeholder="For example: for fever and headache">
                    </div>
                    <div class="row g-2">
                        <div class="col-5">
                            <label class="form-label required" for="m_qty">Quantity in stock</label>
                            <input class="form-control" type="number" min="0" step="1" id="m_qty" name="qty" required>
                        </div>
                        <div class="col-7">
                            <label class="form-label required" for="m_expiry">Expiration date</label>
                            <input class="form-control" type="date" id="m_expiry" name="expiry" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="medicineSave">Add</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Restock -->
    <div class="modal fade" id="restockModal" tabindex="-1" aria-labelledby="restockTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="restockForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="restockTitle">Add stock</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
<?php if ($reopen && $reopen['form'] === 'restock') { ?>
                    <div class="alert alert-danger" role="alert"><?php echo e($flash[1]); ?></div>
<?php } ?>
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="restock">
                    <input type="hidden" name="id">
                    <p class="fw-semibold" id="restockName"></p>
                    <label class="form-label required" for="r_qty">How many arrived?</label>
                    <input class="form-control" type="number" min="1" step="1" id="r_qty" name="qty" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add to stock</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Confirm delete -->
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="confirmForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="confirmTitle">Delete medicine</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id">
                    <p class="mb-0" id="confirmText"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" id="confirmCancel">Cancel</button>
                    <button type="submit" class="btn btn-danger" id="confirmBtn"><i class="bi bi-trash" aria-hidden="true"></i> Delete</button>
                </div>
            </form>
        </div>
    </div>

    <?php echo health_give_modal($self, $allDrugs, $residents, $reopen && $reopen['form'] === 'given', $flash[1] ?? ''); ?>

<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="js/health.js?v=<?php echo filemtime(__DIR__ . '/js/health.js'); ?>"></script>
<script>
(function () {
    var modal = function (id) { return bootstrap.Modal.getOrCreateInstance(document.getElementById(id)); };
    var mf = document.getElementById('medicineForm').elements;
    var rf = document.getElementById('restockForm').elements;
    var cf = document.getElementById('confirmForm').elements;

    function openMedicine(v) {
        mf.id.value = v.id || '0';
        mf.name.value = v.name || '';
        mf.description.value = v.description || '';
        mf.qty.value = v.qty === undefined ? '' : v.qty;
        mf.expiry.value = v.expiry || '';
        document.getElementById('medicineTitle').textContent = v.id && v.id !== '0' ? 'Edit medicine' : 'Add medicine';
        document.getElementById('medicineSave').textContent = v.id && v.id !== '0' ? 'Save changes' : 'Add';
        modal('medicineModal').show();
    }
    function openRestock(v) {
        rf.id.value = v.id;
        rf.qty.value = v.qty || '';
        document.getElementById('restockName').textContent = v.name;
        modal('restockModal').show();
    }

    document.addEventListener('click', function (ev) {
        var b = ev.target.closest('button');
        if (!b) return;
        var d = b.dataset;
        if (b.classList.contains('js-medicine')) {
            openMedicine({ id: d.id, name: d.name, description: d.description, qty: d.qty, expiry: d.expiry });
        } else if (b.classList.contains('js-restock')) {
            openRestock({ id: d.id, name: d.name });
        } else if (b.classList.contains('js-give')) {
            HealthGive.open({ drug: d.drug });
        } else if (b.classList.contains('js-delete')) {
            cf.id.value = d.id;
            var blocked = d.given > 0;
            document.getElementById('confirmText').textContent = blocked
                ? d.name + ' has been given out ' + d.given + ' times, so it cannot be deleted. Its records would otherwise disappear from the lists.'
                : 'Delete ' + d.name + ' from the list?';
            document.getElementById('confirmBtn').classList.toggle('d-none', blocked);
            document.getElementById('confirmCancel').textContent = blocked ? 'Close' : 'Cancel';
            modal('confirmModal').show();
        }
    });
<?php if ($reopen && $reopen['form'] === 'medicine') { ?>
    openMedicine(<?php echo json_encode($reopen, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>);
<?php } elseif ($reopen && $reopen['form'] === 'restock') {
        $rn = one_row($db, 'SELECT drug_Name FROM inventory_drugs WHERE drug_ID = ?', 'i', (int) $reopen['id']); ?>
    openRestock(<?php echo json_encode(['id' => $reopen['id'], 'qty' => $reopen['qty'], 'name' => $rn['drug_Name'] ?? ''], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>);
<?php } elseif ($reopen && $reopen['form'] === 'given') { ?>
    HealthGive.open(<?php echo json_encode($reopen, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>);
<?php } ?>
})();
</script>
</body>
</html>
