<?php
// Clearance types, purposes and amounts on one page.
// Replaces ClearanceType.php, ClearanceSetPrice.php, ViewClearanceList.php,
// ViewClearancePurposeAmount.php and their insert/update/delete scripts.
session_start();
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../layout/nav.php';
require_once __DIR__ . '/../layout/ui.php';

if (empty($_SESSION['id']) || !in_array('finance', bmis_role_module_keys($_SESSION['position'] ?? '', $_SESSION['committee'] ?? ''), true)) {
    header('Location: ../index.php');
    exit;
}

// Names that Clearance_and_Forms/index.php routes to a printable template.
// Renaming or deleting these would make "Issue clearance" say "template not available".
const BUILT_IN_FORMS = [
    'Barangay Clearance', 'Building Permit', 'Barangay Building Permit', 'Business Permit', 'Barangay Business Permit',
    'Certificate of Indigency', 'Indigency', 'Barangay Logging', 'Logging Permit', 'Logging', 'Tree Cutting', 'Cutting Trees',
    'Electrical Permit', 'Barangay Electrical Permit', 'Barangay Fencing', 'Fencing', 'Fencing Permit', 'Barangay Fencing Permit',
    'Working Permit', 'Barangay Working Permit', 'Film Making', 'Film Making Permit', 'Shooting Permit',
    'Barangay Transient Information', 'Transient Information', 'Barangay Transient',
];

function e($s) {
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

function clean_name($s) {
    return trim(preg_replace('/\s+/', ' ', (string) $s));
}

function is_built_in($name) {
    foreach (BUILT_IN_FORMS as $b) {
        if (strcasecmp($b, $name) === 0) {
            return true;
        }
    }
    return false;
}

function one_row($db, $sql, $types = '', ...$params) {
    $st = $db->prepare($sql);
    if ($types !== '') {
        $st->bind_param($types, ...$params);
    }
    $st->execute();
    $res = $st->get_result();
    return $res ? $res->fetch_assoc() : null;
}

function run($db, $sql, $types, ...$params) {
    $st = $db->prepare($sql);
    $st->bind_param($types, ...$params);
    return $st->execute();
}

if (empty($_SESSION['clearance_settings_token'])) {
    $_SESSION['clearance_settings_token'] = bin2hex(random_bytes(16));
}
$token = $_SESSION['clearance_settings_token'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ok = true;
    $msg = '';
    $action = $_POST['action'] ?? '';

    if (!hash_equals($token, $_POST['token'] ?? '')) {
        [$ok, $msg] = [false, 'The page expired. Please try again.'];
    } elseif ($action === 'save') {
        $type = clean_name($_POST['type'] ?? '');
        $purpose = clean_name($_POST['purpose'] ?? '');
        $amountRaw = str_replace(',', '', trim($_POST['amount'] ?? ''));
        $purposeId = (int) ($_POST['purpose_id'] ?? 0);

        if ($type === '' || strlen($type) > 100) {
            [$ok, $msg] = [false, 'Enter a clearance type (up to 100 characters).'];
        } elseif ($purpose === '' && $purposeId > 0) {
            [$ok, $msg] = [false, 'Enter the purpose.'];
        } elseif ($purpose !== '' && (strlen($purpose) > 100 || !preg_match('/^\d{1,9}$/', $amountRaw))) {
            [$ok, $msg] = [false, 'Enter the amount in whole pesos, for example 50.'];
        } else {
            $existing = one_row($db, 'SELECT clearance_id, clearance_form FROM finance_clearance_list WHERE clearance_form = ?', 's', $type);
            if ($existing) {
                $typeId = (int) $existing['clearance_id'];
                $type = $existing['clearance_form'];
            } else {
                run($db, 'INSERT INTO finance_clearance_list (clearance_form) VALUES (?)', 's', $type);
                $typeId = (int) $db->insert_id;
            }

            if ($purpose === '') {
                [$ok, $msg] = $existing ? [false, "\"$type\" already exists."] : [true, "Added \"$type\"."];
            } else {
                $amount = (int) $amountRaw;
                $dupe = one_row($db, 'SELECT purpose_id FROM finance_clearance_set WHERE clearance_id = ? AND purpose = ? AND purpose_id <> ?', 'isi', $typeId, $purpose, $purposeId);
                if ($dupe) {
                    [$ok, $msg] = [false, "\"$type\" already has the purpose \"$purpose\"."];
                } elseif ($purposeId > 0) {
                    run($db, 'UPDATE finance_clearance_set SET clearance_id = ?, purpose = ?, price = ? WHERE purpose_id = ?', 'isii', $typeId, $purpose, $amount, $purposeId);
                    $msg = "Updated \"$purpose\" for \"$type\".";
                } else {
                    run($db, 'INSERT INTO finance_clearance_set (clearance_id, purpose, price) VALUES (?, ?, ?)', 'isi', $typeId, $purpose, $amount);
                    $msg = "Added \"$purpose\" to \"$type\".";
                }
            }
        }
    } elseif ($action === 'delete_purpose') {
        $id = (int) ($_POST['purpose_id'] ?? 0);
        $row = one_row($db, 'SELECT purpose FROM finance_clearance_set WHERE purpose_id = ?', 'i', $id);
        if ($row) {
            run($db, 'DELETE FROM finance_clearance_set WHERE purpose_id = ?', 'i', $id);
            $msg = "Deleted the purpose \"{$row['purpose']}\".";
        }
    } elseif ($action === 'rename_type' || $action === 'delete_type') {
        $id = (int) ($_POST['type_id'] ?? 0);
        $row = one_row($db, 'SELECT clearance_form FROM finance_clearance_list WHERE clearance_id = ?', 'i', $id);
        if (!$row) {
            [$ok, $msg] = [false, 'That clearance type no longer exists.'];
        } elseif (is_built_in($row['clearance_form'])) {
            [$ok, $msg] = [false, "\"{$row['clearance_form']}\" has a printable template, so it cannot be renamed or deleted."];
        } elseif ($action === 'rename_type') {
            $name = clean_name($_POST['type'] ?? '');
            if ($name === '' || strlen($name) > 100) {
                [$ok, $msg] = [false, 'Enter the new name (up to 100 characters).'];
            } elseif (one_row($db, 'SELECT 1 FROM finance_clearance_list WHERE clearance_form = ? AND clearance_id <> ?', 'si', $name, $id)) {
                [$ok, $msg] = [false, "\"$name\" already exists."];
            } else {
                run($db, 'UPDATE finance_clearance_list SET clearance_form = ? WHERE clearance_id = ?', 'si', $name, $id);
                $msg = "Renamed \"{$row['clearance_form']}\" to \"$name\".";
            }
        } else {
            $logs = one_row($db, 'SELECT COUNT(*) AS n FROM form_release WHERE form_ID = ?', 'i', $id)['n'];
            if ($logs > 0) {
                [$ok, $msg] = [false, "\"{$row['clearance_form']}\" appears in $logs release logs, so it cannot be deleted."];
            } else {
                run($db, 'DELETE FROM finance_clearance_set WHERE clearance_id = ?', 'i', $id);
                run($db, 'DELETE FROM finance_clearance_list WHERE clearance_id = ?', 'i', $id);
                $msg = "Deleted \"{$row['clearance_form']}\" and its purposes.";
            }
        }
    }

    $_SESSION['clearance_settings_flash'] = [$ok, $msg];
    // Reopen the popup with what was typed when a save or rename fails.
    if (!$ok && in_array($action, ['save', 'rename_type'], true)) {
        $_SESSION['clearance_settings_old'] = array_intersect_key($_POST, array_flip(['action', 'mode', 'type', 'purpose', 'amount', 'purpose_id', 'type_id']));
    }
    header('Location: ClearanceSettings.php');
    exit;
}

$flash = $_SESSION['clearance_settings_flash'] ?? null;
$old = $_SESSION['clearance_settings_old'] ?? null;
unset($_SESSION['clearance_settings_flash'], $_SESSION['clearance_settings_old']);

$types = [];
$res = $db->query('SELECT l.clearance_id, l.clearance_form, (SELECT COUNT(*) FROM form_release r WHERE r.form_ID = l.clearance_id) AS logs
                   FROM finance_clearance_list l ORDER BY l.clearance_form');
while ($row = $res->fetch_assoc()) {
    $row['purposes'] = [];
    $types[$row['clearance_id']] = $row;
}
$res = $db->query('SELECT s.purpose_id, s.clearance_id, s.purpose, s.price, (SELECT COUNT(*) FROM form_release r WHERE r.purpose_ID = s.purpose_id) AS logs
                   FROM finance_clearance_set s ORDER BY s.purpose');
while ($row = $res->fetch_assoc()) {
    if (isset($types[$row['clearance_id']])) {
        $types[$row['clearance_id']]['purposes'][] = $row;
    }
}

// After a failed save or rename the popup reopens with the error inside it.
$reopen = null;
if ($old && $flash && !$flash[0]) {
    $reopen = [
        'mode' => in_array($old['mode'] ?? '', ['type', 'purpose', 'edit', 'rename'], true) ? $old['mode'] : 'type',
        'values' => array_map('strval', array_intersect_key($old, array_flip(['type', 'purpose', 'amount', 'purpose_id', 'type_id']))),
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Clearance settings</title>
    <link rel="stylesheet" href="../assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/vendor/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/bmis-theme.css?v=<?php echo filemtime(__DIR__ . '/../assets/css/bmis-theme.css'); ?>">
    <script src="../assets/js/bmis-list.js?v=<?php echo filemtime(__DIR__ . '/../assets/js/bmis-list.js'); ?>" defer></script>
</head>
<body>
<?php if ($flash && $flash[1] !== '' && !$reopen) { ?>
    <div class="alert <?php echo $flash[0] ? 'alert-success' : 'alert-danger'; ?>" role="<?php echo $flash[0] ? 'status' : 'alert'; ?>"><?php echo e($flash[1]); ?></div>
<?php } ?>

<?php
    echo ui_actions('<button class="btn btn-primary js-add-type" type="button"><i class="bi bi-plus-lg" aria-hidden="true"></i> Add clearance type</button>');
    $purposeCount = array_sum(array_map(function ($t) { return count($t['purposes']); }, $types));
    echo ui_stats([
        ['label' => 'Clearance types', 'value' => count($types), 'icon' => 'file-earmark-text-fill', 'tone' => 'ink'],
        ['label' => 'Purposes with an amount', 'value' => $purposeCount, 'icon' => 'tags-fill', 'tone' => 'green'],
        ['label' => 'With a printable template', 'value' => count(array_filter($types, function ($t) { return is_built_in($t['clearance_form']); })), 'icon' => 'printer-fill', 'tone' => 'teal'],
    ]);
    echo ui_toolbar('types', '', 'clearance-types-and-amounts', 'Search types or purposes');
?>
    <div class="table-responsive">
        <table class="table list-rows" data-list="types">
            <thead><tr><th>Clearance type</th><th>Purposes and amounts</th><th data-no-export><span class="visually-hidden">Action</span></th></tr></thead>
            <tbody>
<?php foreach ($types as $t) { $builtIn = is_built_in($t['clearance_form']); ?>
                <tr>
                    <td><div class="row-name"><span class="row-icon" aria-hidden="true"><i class="bi bi-file-earmark-text-fill"></i></span><div><div class="row-title"><?php echo e($t['clearance_form']); ?></div><?php echo $builtIn ? '<div class="row-sub">Has a printable template</div>' : ''; ?></div></div></td>
                    <td data-export="<?php echo e(implode('; ', array_map(function ($p) { return $p['purpose'] . ' ' . number_format($p['price'], 2); }, $t['purposes']))); ?>">
<?php if (!$t['purposes']) { ?>
                        <span class="text-secondary">No purposes yet.</span>
<?php } else { ?>
                        <ul class="list-unstyled mb-0">
<?php foreach ($t['purposes'] as $p) { ?>
                            <li class="d-flex flex-wrap align-items-center gap-2 py-1">
                                <span class="me-auto"><?php echo e($p['purpose']); ?>: <strong>₱<?php echo number_format($p['price'], 2); ?></strong></span>
                                <button class="btn btn-sm btn-link p-0 js-edit" type="button" data-id="<?php echo (int) $p['purpose_id']; ?>" data-type="<?php echo e($t['clearance_form']); ?>" data-purpose="<?php echo e($p['purpose']); ?>" data-amount="<?php echo (int) $p['price']; ?>">Edit</button>
                                <button class="btn btn-sm btn-link text-danger p-0 js-delete-purpose" type="button" data-id="<?php echo (int) $p['purpose_id']; ?>" data-name="<?php echo e($p['purpose']); ?>" data-logs="<?php echo (int) $p['logs']; ?>">Delete</button>
                            </li>
<?php } ?>
                        </ul>
<?php } ?>
                    </td>
                    <td class="row-actions">
                        <button class="btn btn-sm btn-outline-primary js-add" type="button" data-type="<?php echo e($t['clearance_form']); ?>"><i class="bi bi-plus-lg" aria-hidden="true"></i> Purpose</button>
<?php if (!$builtIn) { ?>
                        <div class="btn-group">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="More for <?php echo e($t['clearance_form']); ?>"><i class="bi bi-three-dots" aria-hidden="true"></i></button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><button class="dropdown-item js-rename" type="button" data-id="<?php echo (int) $t['clearance_id']; ?>" data-name="<?php echo e($t['clearance_form']); ?>">Rename</button></li>
                                <li><button class="dropdown-item text-danger js-delete-type" type="button" data-id="<?php echo (int) $t['clearance_id']; ?>" data-name="<?php echo e($t['clearance_form']); ?>" data-count="<?php echo count($t['purposes']); ?>" data-logs="<?php echo (int) $t['logs']; ?>">Delete type</button></li>
                            </ul>
                        </div>
<?php } ?>
                    </td>
                </tr>
<?php } ?>
            </tbody>
        </table>
    </div>
    <?php echo ui_pager('types'); ?>

    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" class="modal-content" id="editForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="editTitle">Add clearance type</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
<?php if ($reopen) { ?>
                    <div class="alert alert-danger" role="alert"><?php echo e($flash[1]); ?></div>
<?php } ?>
                    <input type="hidden" name="token" value="<?php echo e($token); ?>">
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="mode" value="type">
                    <input type="hidden" name="purpose_id" value="0">
                    <input type="hidden" name="type_id" value="0">
                    <div class="mb-3">
                        <label class="form-label required" for="type" id="typeLabel">Clearance type</label>
                        <input class="form-control" id="type" name="type" list="typeList" maxlength="100" required autocomplete="off">
                        <datalist id="typeList">
<?php foreach ($types as $t) { ?>
                            <option value="<?php echo e($t['clearance_form']); ?>">
<?php } ?>
                        </datalist>
                    </div>
                    <div class="row g-2 js-purpose-fields">
                        <div class="col-sm-8">
                            <label class="form-label required" for="purpose">Purpose</label>
                            <input class="form-control" id="purpose" name="purpose" maxlength="100" placeholder="For example: Scholarship">
                        </div>
                        <div class="col-sm-4">
                            <label class="form-label required" for="amount">Amount (₱)</label>
                            <input class="form-control text-end" id="amount" name="amount" type="number" min="0" step="1" inputmode="numeric" placeholder="0">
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
            <form method="post" class="modal-content" id="confirmForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="confirmTitle">Delete</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="token" value="<?php echo e($token); ?>">
                    <input type="hidden" name="action">
                    <input type="hidden" name="purpose_id">
                    <input type="hidden" name="type_id">
                    <p class="mb-0" id="confirmText"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" id="confirmCancel">Cancel</button>
                    <button type="submit" class="btn btn-danger" id="confirmBtn"><i class="bi bi-trash" aria-hidden="true"></i> Delete</button>
                </div>
            </form>
        </div>
    </div>

<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    var editEl = document.getElementById('editModal');
    var form = document.getElementById('editForm');
    var editModal = new bootstrap.Modal(editEl);
    var purposeFields = form.querySelector('.js-purpose-fields');
    var cform = document.getElementById('confirmForm');
    var confirmModal = new bootstrap.Modal(document.getElementById('confirmModal'));

    var modes = {
        type:    { title: 'Add clearance type', label: 'Clearance type', save: 'Add', action: 'save', purpose: false },
        purpose: { title: 'Add purpose', label: 'Clearance type', save: 'Add', action: 'save', purpose: true },
        edit:    { title: 'Edit purpose', label: 'Clearance type', save: 'Save changes', action: 'save', purpose: true },
        rename:  { title: 'Rename clearance type', label: 'New name', save: 'Rename', action: 'rename_type', purpose: false }
    };

    // v: {type, purpose, amount, purpose_id, type_id}
    function openEdit(mode, v) {
        var m = modes[mode];
        form.elements.action.value = m.action;
        form.elements.mode.value = mode;
        form.elements.purpose_id.value = v.purpose_id || '0';
        form.elements.type_id.value = v.type_id || '0';
        form.elements.type.value = v.type || '';
        form.elements.purpose.value = v.purpose || '';
        form.elements.amount.value = v.amount === undefined ? '' : v.amount;
        document.getElementById('editTitle').textContent = m.title;
        document.getElementById('typeLabel').textContent = m.label;
        document.getElementById('saveBtn').textContent = m.save;
        purposeFields.classList.toggle('d-none', !m.purpose);
        form.elements.purpose.required = form.elements.amount.required = m.purpose;
        // No suggestions while renaming; adding a purpose starts at the purpose field.
        if (mode === 'rename') form.elements.type.removeAttribute('list'); else form.elements.type.setAttribute('list', 'typeList');
        form.dataset.focus = mode === 'purpose' ? 'purpose' : 'type';
        editModal.show();
    }
    editEl.addEventListener('shown.bs.modal', function () {
        form.elements[form.dataset.focus].focus();
    });
    // A server error belongs to the attempt that caused it; drop it once the popup closes.
    editEl.addEventListener('hidden.bs.modal', function () {
        var err = form.querySelector('.alert');
        if (err) err.remove();
    });

    function openConfirm(title, text, fields) {
        document.getElementById('confirmTitle').textContent = title;
        document.getElementById('confirmText').textContent = text;
        document.getElementById('confirmBtn').classList.toggle('d-none', !fields);
        document.getElementById('confirmCancel').textContent = fields ? 'Cancel' : 'Close';
        if (fields) Object.keys(fields).forEach(function (k) { cform.elements[k].value = fields[k]; });
        confirmModal.show();
    }

    document.addEventListener('click', function (ev) {
        var b = ev.target.closest('button');
        if (!b) return;
        var d = b.dataset;
        if (b.classList.contains('js-add-type')) {
            openEdit('type', {});
        } else if (b.classList.contains('js-add')) {
            openEdit('purpose', { type: d.type });
        } else if (b.classList.contains('js-edit')) {
            openEdit('edit', { type: d.type, purpose: d.purpose, amount: d.amount, purpose_id: d.id });
        } else if (b.classList.contains('js-rename')) {
            openEdit('rename', { type: d.name, type_id: d.id });
        } else if (b.classList.contains('js-delete-purpose')) {
            var note = d.logs > 0 ? ' It appears in ' + d.logs + ' release logs; those logs will no longer show its amount.' : '';
            openConfirm('Delete purpose', 'Delete the purpose "' + d.name + '"?' + note, { action: 'delete_purpose', purpose_id: d.id, type_id: '' });
        } else if (b.classList.contains('js-delete-type')) {
            if (d.logs > 0) {
                openConfirm('Cannot delete', '"' + d.name + '" appears in ' + d.logs + ' release logs, so it cannot be deleted. You can rename it instead.', null);
            } else {
                var extra = d.count > 0 ? ' and its ' + d.count + ' purpose(s)' : '';
                openConfirm('Delete clearance type', 'Delete "' + d.name + '"' + extra + '?', { action: 'delete_type', type_id: d.id, purpose_id: '' });
            }
        }
    });
<?php if ($reopen) { ?>

    openEdit(<?php echo json_encode($reopen['mode']); ?>, <?php echo json_encode($reopen['values'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>);
<?php } ?>
})();
</script>
</body>
</html>
