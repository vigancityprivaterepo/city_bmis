<?php
// Clearance types, purposes and amounts on one page.
// Replaces ClearanceType.php, ClearanceSetPrice.php, ViewClearanceList.php,
// ViewClearancePurposeAmount.php and their insert/update/delete scripts.
session_start();
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../layout/nav.php';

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
                $msg = $existing ? "\"$type\" already exists." : "Added \"$type\".";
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
            $name = clean_name($_POST['name'] ?? '');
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
    header('Location: ClearanceSettings.php');
    exit;
}

$flash = $_SESSION['clearance_settings_flash'] ?? null;
unset($_SESSION['clearance_settings_flash']);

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
</head>
<body>
<?php if ($flash && $flash[1] !== '') { ?>
    <div class="alert <?php echo $flash[0] ? 'alert-success' : 'alert-danger'; ?>" role="<?php echo $flash[0] ? 'status' : 'alert'; ?>"><?php echo e($flash[1]); ?></div>
<?php } ?>

    <div class="row g-3">
        <div class="col-lg-4">
            <form method="post" class="card shadow-sm" id="settingsForm">
                <div class="card-header" id="formTitle">Add clearance or purpose</div>
                <div class="card-body">
                    <input type="hidden" name="token" value="<?php echo e($token); ?>">
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="purpose_id" id="purposeId" value="0">
                    <div class="mb-3">
                        <label class="form-label required" for="type">Clearance type</label>
                        <input class="form-control" id="type" name="type" list="typeList" maxlength="100" required autocomplete="off" placeholder="Choose or type a new one">
                        <datalist id="typeList">
<?php foreach ($types as $t) { ?>
                            <option value="<?php echo e($t['clearance_form']); ?>">
<?php } ?>
                        </datalist>
                        <div class="form-text">A new name adds a new clearance type.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="purpose">Purpose</label>
                        <input class="form-control" id="purpose" name="purpose" maxlength="100" placeholder="For example: Scholarship">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="amount">Amount (₱)</label>
                        <input class="form-control text-end" id="amount" name="amount" type="number" min="0" step="1" inputmode="numeric" placeholder="0">
                        <div class="form-text">Needed when you enter a purpose.</div>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary" type="submit" id="saveBtn"><i class="bi bi-check-lg" aria-hidden="true"></i> <span>Add</span></button>
                        <button class="btn btn-outline-secondary d-none" type="button" id="cancelEdit">Cancel</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header">Clearance types, purposes and amounts</div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Purpose</th><th class="text-end">Amount</th><th class="text-end">Actions</th></tr></thead>
<?php foreach ($types as $t) { $builtIn = is_built_in($t['clearance_form']); ?>
                        <tbody>
                            <tr class="table-light">
                                <th colspan="2">
                                    <?php echo e($t['clearance_form']); ?>
<?php if ($builtIn) { ?>
                                    <span class="badge text-bg-light border fw-normal ms-1" title="Has a printable template">Template</span>
<?php } ?>
                                </th>
                                <td class="text-end text-nowrap">
                                    <button class="btn btn-sm btn-outline-primary js-add" type="button" data-type="<?php echo e($t['clearance_form']); ?>"><i class="bi bi-plus-lg" aria-hidden="true"></i> Purpose</button>
<?php if (!$builtIn) { ?>
                                    <button class="btn btn-sm btn-outline-secondary js-rename" type="button" data-id="<?php echo (int) $t['clearance_id']; ?>" data-name="<?php echo e($t['clearance_form']); ?>">Rename</button>
                                    <button class="btn btn-sm btn-outline-danger js-delete-type" type="button" data-id="<?php echo (int) $t['clearance_id']; ?>" data-name="<?php echo e($t['clearance_form']); ?>" data-count="<?php echo count($t['purposes']); ?>" data-logs="<?php echo (int) $t['logs']; ?>" aria-label="Delete <?php echo e($t['clearance_form']); ?>"><i class="bi bi-trash" aria-hidden="true"></i></button>
<?php } ?>
                                </td>
                            </tr>
<?php if (!$t['purposes']) { ?>
                            <tr><td colspan="3" class="text-secondary ps-4">No purposes yet.</td></tr>
<?php } ?>
<?php foreach ($t['purposes'] as $p) { ?>
                            <tr>
                                <td class="ps-4"><?php echo e($p['purpose']); ?></td>
                                <td class="text-end">₱<?php echo number_format($p['price'], 2); ?></td>
                                <td class="text-end text-nowrap">
                                    <button class="btn btn-sm btn-outline-primary js-edit" type="button" data-id="<?php echo (int) $p['purpose_id']; ?>" data-type="<?php echo e($t['clearance_form']); ?>" data-purpose="<?php echo e($p['purpose']); ?>" data-amount="<?php echo (int) $p['price']; ?>">Edit</button>
                                    <button class="btn btn-sm btn-outline-danger js-delete-purpose" type="button" data-id="<?php echo (int) $p['purpose_id']; ?>" data-name="<?php echo e($p['purpose']); ?>" data-logs="<?php echo (int) $p['logs']; ?>" aria-label="Delete <?php echo e($p['purpose']); ?>"><i class="bi bi-trash" aria-hidden="true"></i></button>
                                </td>
                            </tr>
<?php } ?>
                        </tbody>
<?php } ?>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <form method="post" id="actionForm" class="d-none">
        <input type="hidden" name="token" value="<?php echo e($token); ?>">
        <input type="hidden" name="action">
        <input type="hidden" name="purpose_id">
        <input type="hidden" name="type_id">
        <input type="hidden" name="name">
    </form>

<script>
(function () {
    var form = document.getElementById('settingsForm');
    var title = document.getElementById('formTitle');
    var saveLabel = document.querySelector('#saveBtn span');
    var cancel = document.getElementById('cancelEdit');
    var action = document.getElementById('actionForm');

    function fill(id, type, purpose, amount) {
        form.purpose_id.value = id;
        form.type.value = type;
        form.purpose.value = purpose;
        form.amount.value = amount;
        var editing = id !== '0';
        title.textContent = editing ? 'Edit purpose' : 'Add clearance or purpose';
        saveLabel.textContent = editing ? 'Save changes' : 'Add';
        cancel.classList.toggle('d-none', !editing);
        form.purpose.required = editing;
        form.scrollIntoView({ behavior: 'smooth', block: 'start' });
        (type ? form.purpose : form.type).focus();
    }

    function send(fields) {
        Object.keys(fields).forEach(function (k) { action.elements[k].value = fields[k]; });
        action.submit();
    }

    // An amount is required once a purpose is typed.
    form.purpose.addEventListener('input', function () { form.amount.required = form.purpose.value.trim() !== ''; });
    cancel.addEventListener('click', function () { fill('0', '', '', ''); });

    document.addEventListener('click', function (ev) {
        var b = ev.target.closest('button');
        if (!b) return;
        var d = b.dataset;
        if (b.classList.contains('js-add')) {
            fill('0', d.type, '', '');
        } else if (b.classList.contains('js-edit')) {
            fill(d.id, d.type, d.purpose, d.amount);
            form.amount.required = true;
        } else if (b.classList.contains('js-delete-purpose')) {
            var note = d.logs > 0 ? '\n\nIt appears in ' + d.logs + ' release logs; those logs will no longer show its amount.' : '';
            if (confirm('Delete the purpose "' + d.name + '"?' + note)) send({ action: 'delete_purpose', purpose_id: d.id });
        } else if (b.classList.contains('js-rename')) {
            var name = prompt('New name for "' + d.name + '":', d.name);
            if (name && name.trim() && name.trim() !== d.name) send({ action: 'rename_type', type_id: d.id, name: name.trim() });
        } else if (b.classList.contains('js-delete-type')) {
            if (d.logs > 0) {
                alert('"' + d.name + '" appears in ' + d.logs + ' release logs, so it cannot be deleted. You can rename it instead.');
                return;
            }
            var extra = d.count > 0 ? ' and its ' + d.count + ' purpose(s)' : '';
            if (confirm('Delete "' + d.name + '"' + extra + '?')) send({ action: 'delete_type', type_id: d.id });
        }
    });
})();
</script>
</body>
</html>
