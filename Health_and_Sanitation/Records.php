<?php
// Health records on one page, one tab each: medicine given, vaccinations, pregnancies,
// newborns and deaths. Add, edit and delete happen in popups. Replaces distribute.php,
// vaccine.php, pregnant.php, birth.php, death.php, the view*/edit*/delete* pages and
// index.php. Tables are unchanged.
require __DIR__ . '/lib.php';

// Records that are just "resident + a few fields". 'past' fields cannot be in the future.
const RECORD_TABS = [
    'vaccinations' => ['label' => 'Vaccinations', 'table' => 'resident_vaccinated', 'id' => 'vac_ID', 'recorded' => 'vac_Date_Recorded', 'order' => 'vac_Date', 'print' => 'Print3.php',
        'fields' => [['col' => 'vac_Name', 'label' => 'Vaccine', 'type' => 'text', 'max' => 80], ['col' => 'vac_Date', 'label' => 'Date given', 'type' => 'date', 'past' => true]]],
    'pregnancies' => ['label' => 'Pregnancies', 'table' => 'resident_pregnant', 'id' => 'preg_ID', 'recorded' => 'preg_Date_Record', 'order' => 'preg_Labor', 'print' => null,
        'fields' => [['col' => 'preg_Date', 'label' => 'Date of conception', 'type' => 'date', 'past' => true], ['col' => 'preg_Labor', 'label' => 'Expected delivery', 'type' => 'date']]],
    'deaths' => ['label' => 'Deaths', 'table' => 'resident_death', 'id' => 'death_ID', 'recorded' => 'death_Date_Record', 'order' => 'death_Date', 'print' => null,
        'fields' => [['col' => 'death_Date', 'label' => 'Date of death', 'type' => 'date', 'past' => true], ['col' => 'death_Cost', 'label' => 'Cause of death', 'type' => 'text', 'max' => 250]]],
];
$tabs = ['given' => 'Medicine given'] + array_map(function ($t) { return $t['label']; }, RECORD_TABS) + ['newborns' => 'Newborns'];

$tab = isset($tabs[$_GET['tab'] ?? '']) ? $_GET['tab'] : 'given';
$q = trim($_GET['q'] ?? '');
$self = 'Records.php?tab=' . $tab . ($q !== '' ? '&q=' . rawurlencode($q) : '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!app_token_ok()) {
        app_redirect($self, false, 'The page expired. Please try again.');
    }
    health_handle_given_post($db, $self);
    $action = $_POST['action'] ?? '';
    $t = RECORD_TABS[$tab] ?? null;
    $id = (int) ($_POST['id'] ?? 0);
    if ($t && $action === 'delete_record') {
        run($db, "DELETE FROM {$t['table']} WHERE {$t['id']} = ?", 'i', $id);
        app_redirect($self, true, 'Record deleted.');
    }
    if ($t && $action === 'save_record') {
        $old = ['form' => 'record', 'id' => (string) $id, 'resident' => (string) ($_POST['resident'] ?? '')];
        $values = [];
        foreach ($t['fields'] as $f) {
            $values[$f['col']] = clean_name($_POST[$f['col']] ?? '');
            $old[$f['col']] = $values[$f['col']];
        }
        $resId = health_parse_resident($db, $_POST['resident'] ?? '');
        if ($resId === 0) {
            app_redirect($self, false, 'Choose the resident from the suggestions.', $old);
        }
        foreach ($t['fields'] as $f) {
            $v = $values[$f['col']];
            if ($f['type'] === 'date' && !health_valid_date($v)) {
                app_redirect($self, false, "Enter the {$f['label']}.", $old);
            }
            if ($f['type'] === 'date' && !empty($f['past']) && $v > date('Y-m-d')) {
                app_redirect($self, false, "The {$f['label']} cannot be in the future.", $old);
            }
            if ($f['type'] === 'text' && ($v === '' || strlen($v) > $f['max'])) {
                app_redirect($self, false, "Enter the {$f['label']} (up to {$f['max']} characters).", $old);
            }
        }
        if ($tab === 'pregnancies' && $values['preg_Labor'] <= $values['preg_Date']) {
            app_redirect($self, false, 'The expected delivery must be after the date of conception.', $old);
        }
        $cols = array_keys($values);
        if ($id > 0) {
            $set = implode(', ', array_map(function ($c) { return "$c = ?"; }, $cols));
            run($db, "UPDATE {$t['table']} SET res_ID = ?, $set WHERE {$t['id']} = ?", 'i' . str_repeat('s', count($cols)) . 'i', $resId, ...array_values($values), ...[$id]);
            app_redirect($self, true, 'Record updated.');
        }
        run($db, "INSERT INTO {$t['table']} (res_ID, " . implode(', ', $cols) . ", {$t['recorded']}) VALUES (?, " . str_repeat('?, ', count($cols)) . '?)',
            'i' . str_repeat('s', count($cols)) . 's', $resId, ...array_values($values), ...[date('Y-m-d H:i:s')]);
        app_redirect($self, true, 'Record added.');
    }
}

$flash = app_take_flash();
$reopen = ($flash && !$flash[0] && $flash[2]) ? $flash[2] : null;
$residents = health_residents($db);
$like = '%' . $q . '%';
$nameSql = "CONCAT_WS(' ', rd.res_fName, rd.res_mName, rd.res_lName)";

// Counts for the tab labels.
$counts = ['given' => one_row($db, 'SELECT COUNT(*) AS n FROM inventory_drugs_release')['n']];
foreach (RECORD_TABS as $k => $t) {
    $counts[$k] = one_row($db, "SELECT COUNT(*) AS n FROM {$t['table']}")['n'];
}
$newbornSql = 'FROM resident_detail rd LEFT JOIN ref_gender g ON g.gender_ID = rd.gender_ID WHERE TIMESTAMPDIFF(YEAR, rd.res_Bday, CURDATE()) BETWEEN 0 AND 1';
$counts['newborns'] = one_row($db, "SELECT COUNT(*) AS n $newbornSql")['n'];

$rows = [];
if ($tab === 'given') {
    $rows = all_rows($db, "SELECT r.*, d.drug_Name, rd.res_ID AS res_exists, rd.res_fName, rd.res_mName, rd.res_lName
                           FROM inventory_drugs_release r
                           LEFT JOIN inventory_drugs d ON d.drug_ID = r.drug_ID
                           LEFT JOIN resident_detail rd ON rd.res_ID = r.res_ID
                           WHERE ? = '' OR d.drug_Name LIKE ? OR $nameSql LIKE ?
                           ORDER BY r.drgrelease_Date_Record DESC, r.drgrelease_ID DESC", 'sss', $q, $like, $like);
    $drugs = all_rows($db, 'SELECT drug_ID, drug_Name, drug_Qnty, drug_Expiration_Date FROM inventory_drugs ORDER BY drug_Name');
} elseif ($tab === 'newborns') {
    $rows = all_rows($db, "SELECT rd.res_ID, rd.res_fName, rd.res_mName, rd.res_lName, rd.res_Bday, g.gender_Name,
                                  TIMESTAMPDIFF(MONTH, rd.res_Bday, CURDATE()) AS months
                           $newbornSql AND (? = '' OR $nameSql LIKE ?) ORDER BY rd.res_Bday DESC", 'ss', $q, $like);
} else {
    $t = RECORD_TABS[$tab];
    $textCols = array_column(array_filter($t['fields'], function ($f) { return $f['type'] === 'text'; }), 'col');
    $textSql = $textCols ? ' OR ' . implode(' OR ', array_map(function ($c) { return "x.$c LIKE ?"; }, $textCols)) : '';
    $rows = all_rows($db, "SELECT x.*, rd.res_ID AS res_exists, rd.res_fName, rd.res_mName, rd.res_lName
                           FROM {$t['table']} x LEFT JOIN resident_detail rd ON rd.res_ID = x.res_ID
                           WHERE ? = '' OR $nameSql LIKE ?$textSql
                           ORDER BY x.{$t['order']} DESC", 'ss' . str_repeat('s', count($textCols)), $q, $like, ...array_fill(0, count($textCols), $like));
}

function resident_cell($r) {
    if (!$r['res_exists']) {
        return '<span class="text-secondary">' . ((int) $r['res_ID'] > 0 ? 'Removed resident #' . (int) $r['res_ID'] : 'No resident recorded') . '</span>';
    }
    return '<span class="fw-semibold">' . e(trim(preg_replace('/\s+/', ' ', $r['res_fName'] . ' ' . $r['res_mName'] . ' ' . $r['res_lName']))) . '</span>';
}

function picker_value($r) {
    return $r['res_exists'] ? health_resident_label($r) : '';
}

function show_date($d) {
    return $d ? e(date('M j, Y', strtotime($d))) : '<span class="text-secondary">&ndash;</span>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo app_head('Health records'); ?>
</head>
<body>
    <?php echo app_alert($flash); ?>

<?php
    if ($tab === 'given') {
        $actions = '<a class="btn btn-outline-primary" href="print2.php" target="_blank"><i class="bi bi-printer" aria-hidden="true"></i> Print</a><button class="btn btn-primary js-give" type="button"><i class="bi bi-plus-lg" aria-hidden="true"></i> Give medicine</button>';
    } elseif ($tab === 'newborns') {
        $actions = '<a class="btn btn-outline-primary" href="../Resident_Profiling/resident.php"><i class="bi bi-person-plus" aria-hidden="true"></i> Add a baby in Residents</a>';
    } else {
        $actions = (RECORD_TABS[$tab]['print'] ? '<a class="btn btn-outline-primary" href="' . RECORD_TABS[$tab]['print'] . '" target="_blank"><i class="bi bi-printer" aria-hidden="true"></i> Print</a>' : '')
            . '<button class="btn btn-primary js-record" type="button"><i class="bi bi-plus-lg" aria-hidden="true"></i> Add record</button>';
    }
    echo ui_actions($actions);
    $icons = ['given' => 'capsule', 'vaccinations' => 'shield-plus', 'pregnancies' => 'heart-pulse-fill', 'deaths' => 'flower1', 'newborns' => 'balloon-heart-fill'];
    $tones = ['given' => 'green', 'vaccinations' => 'teal', 'pregnancies' => 'violet', 'deaths' => 'ink', 'newborns' => 'amber'];
    $cards = [];
    foreach ($tabs as $key => $label) {
        $cards[] = ['label' => $label, 'value' => (int) $counts[$key], 'icon' => $icons[$key] ?? 'clipboard2-pulse', 'tone' => $tones[$key] ?? 'green', 'href' => 'Records.php?tab=' . $key, 'active' => $key === $tab];
    }
    echo ui_stats($cards);
    echo ui_toolbar('records', '', 'health-' . $tab, 'Search by resident' . ($tab === 'given' ? ' or medicine' : ''));
?>
<?php if ($tab === 'newborns') { ?>
    <p class="small text-secondary">Residents aged 0–1 years, taken from their birthdays in Residents.</p>
<?php } ?>

<?php if (!$rows) { ?>
        <div class="list-empty"><?php echo $q !== '' ? 'Nothing matches "' . e($q) . '".' : 'No records yet.'; ?></div>
<?php } elseif ($tab === 'given') { ?>
        <div class="table-responsive">
            <table class="table list-rows" data-list="records">
                <thead><tr><th>Medicine</th><th>Date given</th><th class="text-end">Quantity</th><th>Given to</th><th data-no-export><span class="visually-hidden">Action</span></th></tr></thead>
                <tbody>
<?php foreach ($rows as $r) { $date = substr((string) $r['drgrelease_Date_Record'], 0, 10); ?>
                    <tr>
                        <td><div class="row-name"><span class="row-icon" aria-hidden="true"><i class="bi bi-capsule"></i></span><div class="row-title"><?php echo $r['drug_Name'] !== null ? e($r['drug_Name']) : '<span class="text-secondary">Deleted medicine #' . (int) $r['drug_ID'] . '</span>'; ?></div></div></td>
                        <td class="text-nowrap"><?php echo show_date($date); ?></td>
                        <td class="text-end"><?php echo (int) $r['drgrelease_Qnty']; ?></td>
                        <td><?php echo resident_cell($r); ?></td>
                        <td class="row-actions">
                            <div class="btn-group">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Actions for this record"><i class="bi bi-three-dots" aria-hidden="true"></i></button>
                                <ul class="dropdown-menu dropdown-menu-end">
<?php if ($r['drug_Name'] !== null) { ?>
                                    <li><button class="dropdown-item js-give" type="button" data-id="<?php echo (int) $r['drgrelease_ID']; ?>" data-drug="<?php echo (int) $r['drug_ID']; ?>" data-resident="<?php echo e(picker_value($r)); ?>" data-qty="<?php echo (int) $r['drgrelease_Qnty']; ?>" data-date="<?php echo e($date); ?>">Edit</button></li>
<?php } ?>
                                    <li><button class="dropdown-item text-danger js-delete" type="button" data-action="delete_given" data-id="<?php echo (int) $r['drgrelease_ID']; ?>" data-text="<?php echo e('Delete this record (' . (int) $r['drgrelease_Qnty'] . ' ' . ($r['drug_Name'] ?? 'deleted medicine') . ')?' . ($r['drug_Name'] !== null ? ' The quantity goes back into stock.' : '')); ?>">Delete</button></li>
                                </ul>
                            </div>
                        </td>
                    </tr>
<?php } ?>
                </tbody>
            </table>
        </div>
        <?php echo ui_pager('records'); ?>
<?php } elseif ($tab === 'newborns') { ?>
        <div class="table-responsive">
            <table class="table list-rows" data-list="records">
                <thead><tr><th>Name</th><th>Birthday</th><th>Age</th><th>Gender</th><th data-no-export><span class="visually-hidden">Profile</span></th></tr></thead>
                <tbody>
<?php foreach ($rows as $r) { $m = (int) $r['months']; ?>
                    <tr>
                        <td><div class="row-name"><span class="row-icon" aria-hidden="true"><i class="bi bi-balloon-heart-fill"></i></span><div class="row-title"><?php echo e(trim(preg_replace('/\s+/', ' ', $r['res_fName'] . ' ' . $r['res_mName'] . ' ' . $r['res_lName']))); ?></div></div></td>
                        <td class="text-nowrap"><?php echo show_date($r['res_Bday']); ?></td>
                        <td class="text-nowrap"><?php echo $m < 1 ? 'Under 1 month' : $m . ' ' . ($m === 1 ? 'month' : 'months'); ?></td>
                        <td><?php echo e($r['gender_Name']); ?></td>
                        <td class="row-actions"><a class="btn btn-sm btn-primary" href="../Resident_Profiling/profile-final.php?id=<?php echo (int) $r['res_ID']; ?>">View</a></td>
                    </tr>
<?php } ?>
                </tbody>
            </table>
        </div>
        <?php echo ui_pager('records'); ?>
<?php } else { $t = RECORD_TABS[$tab]; ?>
        <div class="table-responsive">
            <table class="table list-rows" data-list="records">
                <thead><tr><th>Resident</th><?php foreach ($t['fields'] as $f) { ?><th><?php echo e($f['label']); ?></th><?php } ?><th data-no-export><span class="visually-hidden">Action</span></th></tr></thead>
                <tbody>
<?php foreach ($rows as $r) {
        $data = ['id' => (int) $r[$t['id']], 'resident' => picker_value($r)];
        foreach ($t['fields'] as $f) {
            $data[$f['col']] = (string) $r[$f['col']];
        } ?>
                    <tr>
                        <td><div class="row-name"><span class="row-icon" aria-hidden="true"><i class="bi bi-<?php echo $icons[$tab] ?? 'person-fill'; ?>"></i></span><div><?php echo resident_cell($r); ?></div></div></td>
<?php foreach ($t['fields'] as $f) { ?>
                        <td<?php echo $f['type'] === 'date' ? ' class="text-nowrap"' : ''; ?>><?php echo $f['type'] === 'date' ? show_date($r[$f['col']]) : e($r[$f['col']]); ?></td>
<?php } ?>
                        <td class="row-actions">
                            <div class="btn-group">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Actions for this record"><i class="bi bi-three-dots" aria-hidden="true"></i></button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><button class="dropdown-item js-record" type="button" data-record="<?php echo e(json_encode($data)); ?>">Edit</button></li>
                                    <li><button class="dropdown-item text-danger js-delete" type="button" data-action="delete_record" data-id="<?php echo (int) $r[$t['id']]; ?>" data-text="Delete this record for <?php echo e(picker_value($r) ?: 'a removed resident'); ?>?">Delete</button></li>
                                </ul>
                            </div>
                        </td>
                    </tr>
<?php } ?>
                </tbody>
            </table>
        </div>
        <?php echo ui_pager('records'); ?>
<?php } ?>

<?php if (isset(RECORD_TABS[$tab])) { $t = RECORD_TABS[$tab]; ?>
    <div class="modal fade" id="recordModal" tabindex="-1" aria-labelledby="recordTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="recordForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="recordTitle">Add record</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
<?php if ($reopen && $reopen['form'] === 'record') { ?>
                    <div class="alert alert-danger" role="alert"><?php echo e($flash[1]); ?></div>
<?php } ?>
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="save_record">
                    <input type="hidden" name="id" value="0">
                    <div class="mb-3">
                        <label class="form-label required" for="f_resident">Resident</label>
                        <input class="form-control" id="f_resident" name="resident" list="residentList" required autocomplete="off" placeholder="Type a resident's name">
                    </div>
<?php foreach ($t['fields'] as $f) { ?>
                    <div class="mb-3">
                        <label class="form-label required" for="f_<?php echo $f['col']; ?>"><?php echo e($f['label']); ?></label>
                        <input class="form-control" id="f_<?php echo $f['col']; ?>" name="<?php echo $f['col']; ?>" type="<?php echo $f['type']; ?>" required<?php echo isset($f['max']) ? ' maxlength="' . $f['max'] . '"' : ''; ?><?php echo !empty($f['past']) ? ' max="' . date('Y-m-d') . '"' : ''; ?>>
                    </div>
<?php } ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="recordSave">Add</button>
                </div>
            </form>
        </div>
    </div>
    <datalist id="residentList">
<?php foreach ($residents as $label) { ?>
        <option value="<?php echo e($label); ?>">
<?php } ?>
    </datalist>
<?php } ?>

<?php if ($tab === 'given') { echo health_give_modal($self, $drugs, $residents, $reopen && $reopen['form'] === 'given', $flash[1] ?? ''); } ?>

    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="confirmForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="confirmTitle">Delete record</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action">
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
<script src="js/health.js?v=<?php echo filemtime(__DIR__ . '/js/health.js'); ?>"></script>
<script>
(function () {
    var modal = function (id) { return bootstrap.Modal.getOrCreateInstance(document.getElementById(id)); };
    var recordForm = document.getElementById('recordForm');

    function openRecord(v) {
        var editing = v.id && String(v.id) !== '0';
        Array.prototype.forEach.call(recordForm.elements, function (el) {
            if (el.name && el.name !== 'token' && el.name !== 'action') el.value = v[el.name] !== undefined ? v[el.name] : (el.name === 'id' ? '0' : '');
        });
        document.getElementById('recordTitle').textContent = editing ? 'Edit record' : 'Add record';
        document.getElementById('recordSave').textContent = editing ? 'Save changes' : 'Add';
        modal('recordModal').show();
    }

    document.addEventListener('click', function (ev) {
        var b = ev.target.closest('button');
        if (!b) return;
        var d = b.dataset;
        if (b.classList.contains('js-give')) {
            HealthGive.open({ id: d.id, drug: d.drug, resident: d.resident, qty: d.qty, date: d.date });
        } else if (b.classList.contains('js-record')) {
            openRecord(d.record ? JSON.parse(d.record) : {});
        } else if (b.classList.contains('js-delete')) {
            var f = document.getElementById('confirmForm').elements;
            f.action.value = d.action;
            f.id.value = d.id;
            document.getElementById('confirmText').textContent = d.text;
            modal('confirmModal').show();
        }
    });
<?php if ($reopen && $reopen['form'] === 'record' && isset(RECORD_TABS[$tab])) { ?>
    openRecord(<?php echo json_encode($reopen, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>);
<?php } elseif ($reopen && $reopen['form'] === 'given') { ?>
    HealthGive.open(<?php echo json_encode($reopen, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>);
<?php } ?>
})();
</script>
</body>
</html>
