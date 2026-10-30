<?php
// Households: the barangay's household registry. The list shows every household with its
// head, members, purok and housing; households.php?id=N shows one household with its
// members. Adding, editing, adding/removing members and changing the head happen in popups.
require __DIR__ . '/household_lib.php';

$id = (int) ($_GET['id'] ?? 0);
$self = $id ? "households.php?id=$id" : 'households.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!app_token_ok()) {
        app_redirect($self, false, 'The page expired. Please try again.');
    }
    $action = $_POST['action'] ?? '';
    $puroks = hh_puroks($db);

    // Household details shared by "create" and "update".
    $details = function ($old) use ($puroks, $self) {
        $purok = (int) ($_POST['purok'] ?? 0);
        $address = clean_name($_POST['address'] ?? '');
        $housing = $_POST['housing'] ?? '';
        $notes = clean_name($_POST['notes'] ?? '');
        if (!isset($puroks[$purok])) {
            app_redirect($self, false, 'Choose the purok.', $old);
        }
        if ($address === '' || strlen($address) > 255) {
            app_redirect($self, false, 'Enter the address (house number, street).', $old);
        }
        if (!in_array($housing, HH_HOUSING, true)) {
            app_redirect($self, false, 'Choose the housing arrangement.', $old);
        }
        if (strlen($notes) > 255) {
            app_redirect($self, false, 'Keep the notes under 255 characters.', $old);
        }
        return [$purok, $address, $housing, $notes];
    };
    $old = array_map('strval', array_intersect_key($_POST, array_flip(['form', 'head', 'purok', 'address', 'housing', 'notes', 'member', 'relationship'])));

    if ($action === 'create') {
        $old['form'] = 'household';
        $head = hh_parse_free_resident($db, $_POST['head'] ?? '');
        if ($head === 0) {
            app_redirect($self, false, 'Choose the head of the household from the suggestions (residents already in a household are not listed).', $old);
        }
        [$purok, $address, $housing, $notes] = $details($old);
        $db->begin_transaction();
        $no = hh_next_number($db);
        run($db, 'INSERT INTO household (household_no, purok_ID, address, housing, notes) VALUES (?, ?, ?, ?, ?)', 'sisss', $no, $purok, $address, $housing, $notes);
        $newId = (int) $db->insert_id;
        run($db, "INSERT INTO household_member (household_id, res_ID, relationship) VALUES (?, ?, 'Head')", 'ii', $newId, $head);
        $db->commit();
        app_redirect("households.php?id=$newId", true, "Household $no created. Add its other members below.");
    }

    $hh = one_row($db, 'SELECT * FROM household WHERE household_id = ?', 'i', $id);
    if (!$hh) {
        app_redirect('households.php', false, 'That household no longer exists.');
    }
    $no = $hh['household_no'];

    if ($action === 'update') {
        $old['form'] = 'household';
        [$purok, $address, $housing, $notes] = $details($old);
        run($db, 'UPDATE household SET purok_ID = ?, address = ?, housing = ?, notes = ? WHERE household_id = ?', 'isssi', $purok, $address, $housing, $notes, $id);
        app_redirect($self, true, "Household $no updated.");
    }

    if ($action === 'add_member') {
        $old['form'] = 'member';
        $res = hh_parse_free_resident($db, $_POST['member'] ?? '');
        $rel = $_POST['relationship'] ?? '';
        if ($res === 0) {
            app_redirect($self, false, 'Choose the resident from the suggestions (residents already in a household are not listed).', $old);
        }
        if (!in_array($rel, HH_RELATIONSHIPS, true)) {
            app_redirect($self, false, 'Choose their relationship to the head.', $old);
        }
        run($db, 'INSERT INTO household_member (household_id, res_ID, relationship) VALUES (?, ?, ?)', 'iis', $id, $res, $rel);
        app_redirect($self, true, "Member added to household $no.");
    }

    $res = (int) ($_POST['res'] ?? 0);
    $member = one_row($db, 'SELECT relationship FROM household_member WHERE household_id = ? AND res_ID = ?', 'ii', $id, $res);

    if ($action === 'relationship' && $member) {
        $rel = $_POST['relationship'] ?? '';
        if ($member['relationship'] === 'Head' || !in_array($rel, HH_RELATIONSHIPS, true)) {
            app_redirect($self, false, 'Choose a relationship. To change the head, use "Make head" on another member.');
        }
        run($db, 'UPDATE household_member SET relationship = ? WHERE household_id = ? AND res_ID = ?', 'sii', $rel, $id, $res);
        app_redirect($self, true, 'Relationship updated.');
    }

    if ($action === 'make_head' && $member && $member['relationship'] !== 'Head') {
        // The old head stays in the household; their relationship to the new head must be set.
        $db->begin_transaction();
        run($db, "UPDATE household_member SET relationship = 'Other relative' WHERE household_id = ? AND relationship = 'Head'", 'i', $id);
        run($db, "UPDATE household_member SET relationship = 'Head' WHERE household_id = ? AND res_ID = ?", 'ii', $id, $res);
        $db->commit();
        app_redirect($self, true, 'Head of household changed. The previous head is now "Other relative"; set their relationship to the new head.');
    }

    if ($action === 'remove' && $member) {
        $count = (int) one_row($db, 'SELECT COUNT(*) AS n FROM household_member WHERE household_id = ?', 'i', $id)['n'];
        if ($member['relationship'] === 'Head' && $count > 1) {
            app_redirect($self, false, 'Make another member the head before removing the current head.');
        }
        run($db, 'DELETE FROM household_member WHERE household_id = ? AND res_ID = ?', 'ii', $id, $res);
        app_redirect($self, true, 'Member removed from the household. They can now be added to another household.');
    }

    if ($action === 'delete') {
        $db->begin_transaction();
        run($db, 'DELETE FROM household_member WHERE household_id = ?', 'i', $id);
        run($db, 'DELETE FROM household WHERE household_id = ?', 'i', $id);
        $db->commit();
        app_redirect('households.php', true, "Household $no deleted. Its members are no longer in a household; their resident records are unchanged.");
    }
    app_redirect($self, false, '');
}

$flash = app_take_flash();
$reopen = ($flash && !$flash[0] && $flash[2]) ? $flash[2] : null;
$puroks = hh_puroks($db);
$free = hh_unassigned($db);

// Address and purok of each free resident, to fill in a new household from its head.
$freeInfo = [];
foreach ($free as $r) {
    $freeInfo[hh_picker_label($r)] = ['address' => hh_address_text($r), 'purok' => (int) $r['purok_ID']];
}

if ($id) {
    $hh = one_row($db, 'SELECT * FROM household WHERE household_id = ?', 'i', $id);
    if (!$hh) {
        header('Location: households.php');
        exit;
    }
    $members = hh_members($db, $id);
} else {
    $q = trim($_GET['q'] ?? '');
    $purokFilter = (int) ($_GET['purok'] ?? 0);
    $like = '%' . $q . '%';
    $list = all_rows($db, "SELECT h.*, p.purok_Name,
                                  (SELECT COUNT(*) FROM household_member m WHERE m.household_id = h.household_id) AS members,
                                  rd.res_fName, rd.res_mName, rd.res_lName, rs.suffix
                           FROM household h
                           LEFT JOIN ref_purok p ON p.purok_ID = h.purok_ID
                           LEFT JOIN household_member hm ON hm.household_id = h.household_id AND hm.relationship = 'Head'
                           LEFT JOIN resident_detail rd ON rd.res_ID = hm.res_ID
                           LEFT JOIN ref_suffixname rs ON rs.suffix_ID = rd.suffix_ID
                           WHERE (? = 0 OR h.purok_ID = ?)
                             AND (? = '' OR h.household_no LIKE ? OR h.address LIKE ? OR CONCAT_WS(' ', rd.res_fName, rd.res_mName, rd.res_lName) LIKE ?)
                           ORDER BY h.household_no", 'iissss', $purokFilter, $purokFilter, $q, $like, $like, $like);
    $totals = one_row($db, "SELECT (SELECT COUNT(*) FROM household) AS households, (SELECT COUNT(*) FROM household_member) AS members");
}

$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo app_head($id ? 'Household ' . $hh['household_no'] : 'Households'); ?>
</head>
<body>
    <?php echo app_alert($flash); ?>

    <ul class="nav nav-tabs mb-0" aria-label="Residents views">
        <li class="nav-item"><a class="nav-link" href="resident.php">Residents</a></li>
        <li class="nav-item"><a class="nav-link active" aria-current="page" href="households.php">Households</a></li>
    </ul>

<?php if (!$id) { ?>
    <div class="card border-top-0 rounded-top-0 mb-3">
        <div class="card-header bg-white py-3 d-flex flex-wrap align-items-end gap-2">
            <form method="get" class="d-flex flex-wrap align-items-end gap-2" role="search">
                <div>
                    <label class="form-label" for="q">Search</label>
                    <input class="form-control" type="search" id="q" name="q" value="<?php echo e($q); ?>" placeholder="Household no., head or address">
                </div>
                <div>
                    <label class="form-label" for="purok">Purok</label>
                    <select class="form-select" id="purok" name="purok">
                        <option value="0">All puroks</option>
<?php foreach ($puroks as $pid => $pname) { ?>
                        <option value="<?php echo $pid; ?>"<?php echo $pid === $purokFilter ? ' selected' : ''; ?>><?php echo e($pname); ?></option>
<?php } ?>
                    </select>
                </div>
                <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search" aria-hidden="true"></i> Show</button>
            </form>
            <div class="ms-auto">
                <button class="btn btn-primary js-household" type="button"<?php echo $free ? '' : ' disabled title="Every resident is already in a household"'; ?>><i class="bi bi-plus-lg" aria-hidden="true"></i> Household</button>
            </div>
        </div>
        <div class="card-body border-bottom py-2 small text-secondary">
            <?php echo number_format((int) $totals['households']); ?> households, <?php echo number_format((int) $totals['members']); ?> residents in them.
            <?php echo count($free) ? number_format(count($free)) . ' active ' . (count($free) === 1 ? 'resident is' : 'residents are') . ' not in a household yet.' : 'Every active resident is in a household.'; ?>
        </div>
<?php if (!$list) { ?>
        <div class="card-body text-secondary"><?php echo $q !== '' || $purokFilter ? 'No household matches.' : 'No households yet. Start with "+ Household" and choose the head of the household.'; ?></div>
<?php } else { ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Household no.</th><th>Head of household</th><th class="text-end">Members</th><th>Purok</th><th>Address</th><th>Housing</th><th class="text-end">Record</th></tr></thead>
                <tbody>
<?php foreach ($list as $h) { ?>
                    <tr>
                        <td class="fw-semibold text-nowrap"><?php echo e($h['household_no']); ?></td>
                        <td><?php echo $h['res_lName'] !== null ? e(hh_name($h)) : '<span class="text-secondary">No head set</span>'; ?></td>
                        <td class="text-end"><?php echo (int) $h['members']; ?></td>
                        <td class="text-nowrap"><?php echo e($h['purok_Name']); ?></td>
                        <td><?php echo e($h['address']); ?></td>
                        <td><?php echo e($h['housing']); ?></td>
                        <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="households.php?id=<?php echo (int) $h['household_id']; ?>">Open</a></td>
                    </tr>
<?php } ?>
                </tbody>
            </table>
        </div>
<?php } ?>
    </div>
<?php } else { ?>
    <div class="card border-top-0 rounded-top-0 mb-3">
        <div class="card-header bg-white py-3 d-flex flex-wrap align-items-center gap-2">
            <span class="fs-5">Household details</span>
            <div class="ms-auto d-flex flex-wrap gap-2">
                <a class="btn btn-outline-secondary" href="households.php"><i class="bi bi-arrow-left" aria-hidden="true"></i> All households</a>
                <a class="btn btn-outline-primary" href="household_print.php?id=<?php echo $id; ?>" target="_blank"><i class="bi bi-printer" aria-hidden="true"></i> Print record</a>
                <button class="btn btn-outline-primary js-household" type="button" data-edit="1">Edit details</button>
                <button class="btn btn-outline-danger js-delete" type="button"><i class="bi bi-trash" aria-hidden="true"></i><span class="visually-hidden">Delete household</span></button>
            </div>
        </div>
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3 col-lg-2">Address</dt><dd class="col-sm-9 col-lg-4"><?php echo e($hh['address']); ?></dd>
                <dt class="col-sm-3 col-lg-2">Purok</dt><dd class="col-sm-9 col-lg-4"><?php echo e($puroks[(int) $hh['purok_ID']] ?? ''); ?></dd>
                <dt class="col-sm-3 col-lg-2">Housing</dt><dd class="col-sm-9 col-lg-4"><?php echo e($hh['housing']); ?></dd>
                <dt class="col-sm-3 col-lg-2">Recorded</dt><dd class="col-sm-9 col-lg-4"><?php echo e(date('M j, Y', strtotime($hh['created_at']))); ?></dd>
<?php if ($hh['notes'] !== '') { ?>
                <dt class="col-sm-3 col-lg-2">Notes</dt><dd class="col-sm-9 col-lg-10"><?php echo e($hh['notes']); ?></dd>
<?php } ?>
            </dl>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
            <span>Members <span class="fw-normal text-secondary"><?php echo count($members); ?></span></span>
            <button class="btn btn-sm btn-primary js-member" type="button"<?php echo $free ? '' : ' disabled title="Every resident is already in a household"'; ?>><i class="bi bi-plus-lg" aria-hidden="true"></i> Member</button>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Name</th><th>Relationship to head</th><th>Sex</th><th class="text-end">Age</th><th>Civil status</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
<?php foreach ($members as $m) { $isHead = $m['relationship'] === 'Head'; $age = hh_age($m['res_Bday']); ?>
                    <tr>
                        <td><a class="fw-semibold" href="profile-final.php?id=<?php echo (int) $m['res_ID']; ?>"><?php echo e(hh_name($m)); ?></a></td>
                        <td>
<?php if ($isHead) { ?>
                            <span class="badge text-bg-success">Head</span>
<?php } else { ?>
                            <form method="post" action="<?php echo e($self); ?>" class="d-flex gap-1">
                                <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                                <input type="hidden" name="action" value="relationship">
                                <input type="hidden" name="res" value="<?php echo (int) $m['res_ID']; ?>">
                                <select class="form-select form-select-sm js-autosave" name="relationship" aria-label="Relationship of <?php echo e(hh_name($m)); ?> to the head">
<?php foreach (HH_RELATIONSHIPS as $r) { ?>
                                    <option<?php echo $r === $m['relationship'] ? ' selected' : ''; ?>><?php echo e($r); ?></option>
<?php } ?>
                                </select>
                                <noscript><button class="btn btn-sm btn-outline-primary" type="submit">Save</button></noscript>
                            </form>
<?php } ?>
                        </td>
                        <td><?php echo e($m['gender_Name']); ?></td>
                        <td class="text-end"><?php echo $age === null ? '&ndash;' : $age; ?></td>
                        <td><?php echo e($m['marital_Name']); ?></td>
                        <td class="text-end text-nowrap">
<?php if (!$isHead) { ?>
                            <form method="post" action="<?php echo e($self); ?>" class="d-inline">
                                <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                                <input type="hidden" name="action" value="make_head">
                                <input type="hidden" name="res" value="<?php echo (int) $m['res_ID']; ?>">
                                <button class="btn btn-sm btn-outline-secondary" type="submit">Make head</button>
                            </form>
<?php } ?>
<?php if (!$isHead || count($members) === 1) { ?>
                            <button class="btn btn-sm btn-outline-danger js-remove" type="button" data-res="<?php echo (int) $m['res_ID']; ?>" data-name="<?php echo e(hh_name($m)); ?>" aria-label="Remove <?php echo e(hh_name($m)); ?> from the household"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
<?php } ?>
                        </td>
                    </tr>
<?php } ?>
                </tbody>
            </table>
        </div>
    </div>
<?php } ?>

    <datalist id="freeResidents">
<?php foreach ($freeInfo as $label => $_) { ?>
        <option value="<?php echo e($label); ?>">
<?php } ?>
    </datalist>

    <!-- New household / edit details -->
    <div class="modal fade" id="householdModal" tabindex="-1" aria-labelledby="householdTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="householdForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="householdTitle">New household</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
<?php if ($reopen && $reopen['form'] === 'household') { ?>
                    <div class="alert alert-danger" role="alert"><?php echo e($flash[1]); ?></div>
<?php } ?>
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="<?php echo $id ? 'update' : 'create'; ?>">
<?php if (!$id) { ?>
                    <div class="mb-3">
                        <label class="form-label required" for="head">Head of the household</label>
                        <input class="form-control" id="head" name="head" list="freeResidents" required autocomplete="off" placeholder="Type a resident's name">
                        <div class="form-text">The household gets the next number (<?php echo e(hh_next_number($db)); ?>). Address and purok fill in from the head's record.</div>
                    </div>
<?php } ?>
                    <div class="row g-2">
                        <div class="col-sm-8">
                            <label class="form-label required" for="address">Address</label>
                            <input class="form-control" id="address" name="address" maxlength="255" required placeholder="House no., street">
                        </div>
                        <div class="col-sm-4">
                            <label class="form-label required" for="hhPurok">Purok</label>
                            <select class="form-select" id="hhPurok" name="purok" required>
                                <option value="">Choose</option>
<?php foreach ($puroks as $pid => $pname) { ?>
                                <option value="<?php echo $pid; ?>"><?php echo e($pname); ?></option>
<?php } ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label required" for="housing">Housing</label>
                            <select class="form-select" id="housing" name="housing" required>
                                <option value="">Choose</option>
<?php foreach (HH_HOUSING as $hsg) { ?>
                                <option><?php echo e($hsg); ?></option>
<?php } ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="notes">Notes</label>
                            <input class="form-control" id="notes" name="notes" maxlength="255">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><?php echo $id ? 'Save changes' : 'Create household'; ?></button>
                </div>
            </form>
        </div>
    </div>

<?php if ($id) { ?>
    <!-- Add member -->
    <div class="modal fade" id="memberModal" tabindex="-1" aria-labelledby="memberTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="memberForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="memberTitle">Add member to <?php echo e($hh['household_no']); ?></h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
<?php if ($reopen && $reopen['form'] === 'member') { ?>
                    <div class="alert alert-danger" role="alert"><?php echo e($flash[1]); ?></div>
<?php } ?>
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="add_member">
                    <div class="mb-3">
                        <label class="form-label required" for="member">Resident</label>
                        <input class="form-control" id="member" name="member" list="freeResidents" required autocomplete="off" placeholder="Type a resident's name">
                        <div class="form-text">Residents already in a household are not listed.</div>
                    </div>
                    <label class="form-label required" for="relationship">Relationship to the head</label>
                    <select class="form-select" id="relationship" name="relationship" required>
                        <option value="">Choose</option>
<?php foreach (HH_RELATIONSHIPS as $r) { ?>
                        <option><?php echo e($r); ?></option>
<?php } ?>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add member</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Confirm remove / delete -->
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="confirmForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="confirmTitle">Remove member</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action">
                    <input type="hidden" name="res">
                    <p class="mb-0" id="confirmText"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger" id="confirmBtn">Remove</button>
                </div>
            </form>
        </div>
    </div>
<?php } ?>

<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    var modal = function (id) { return bootstrap.Modal.getOrCreateInstance(document.getElementById(id)); };
    var freeInfo = <?php echo json_encode($freeInfo, $jsonFlags); ?>;
    var current = <?php echo json_encode($id ? ['address' => $hh['address'], 'purok' => (string) (int) $hh['purok_ID'], 'housing' => $hh['housing'], 'notes' => $hh['notes']] : null, $jsonFlags); ?>;
    var hf = document.getElementById('householdForm').elements;

    function openHousehold(v) {
        Object.keys(v).forEach(function (k) { if (hf[k]) hf[k].value = v[k]; });
        modal('householdModal').show();
    }
    // Choosing the head fills in their address and purok (still editable).
    if (hf.head) {
        hf.head.addEventListener('change', function () {
            var info = freeInfo[hf.head.value];
            if (!info) return;
            if (!hf.address.value) hf.address.value = info.address;
            if (!hf.purok.value && info.purok) hf.purok.value = String(info.purok);
        });
    }
    document.querySelectorAll('.modal').forEach(function (el) {
        el.addEventListener('shown.bs.modal', function () { var f = el.querySelector('input:not([type=hidden]), select'); if (f) f.focus(); });
        el.addEventListener('hidden.bs.modal', function () { var a = el.querySelector('.modal-body > .alert'); if (a) a.remove(); });
    });
    // Changing a member's relationship saves it right away.
    document.querySelectorAll('.js-autosave').forEach(function (s) { s.addEventListener('change', function () { s.form.submit(); }); });

    document.addEventListener('click', function (ev) {
        var b = ev.target.closest('button');
        if (!b) return;
        if (b.classList.contains('js-household')) {
            openHousehold(b.dataset.edit ? current : { head: '', address: '', purok: '', housing: '', notes: '' });
        } else if (b.classList.contains('js-member')) {
            modal('memberModal').show();
        } else if (b.classList.contains('js-remove') || b.classList.contains('js-delete')) {
            var f = document.getElementById('confirmForm').elements;
            var del = b.classList.contains('js-delete');
            f.action.value = del ? 'delete' : 'remove';
            f.res.value = b.dataset.res || '';
            document.getElementById('confirmTitle').textContent = del ? 'Delete household' : 'Remove member';
            document.getElementById('confirmText').textContent = del
                ? 'Delete this household record? Its members stay in the residents list and can be added to another household.'
                : 'Remove ' + b.dataset.name + ' from this household? Their resident record is not changed.';
            document.getElementById('confirmBtn').textContent = del ? 'Delete household' : 'Remove';
            modal('confirmModal').show();
        }
    });
<?php if ($reopen && $reopen['form'] === 'household') { ?>
    openHousehold(<?php echo json_encode($reopen, $jsonFlags); ?>);
<?php } elseif ($reopen && $reopen['form'] === 'member') { ?>
    document.getElementById('memberForm').elements.member.value = <?php echo json_encode($reopen['member'] ?? '', $jsonFlags); ?>;
    document.getElementById('memberForm').elements.relationship.value = <?php echo json_encode($reopen['relationship'] ?? '', $jsonFlags); ?>;
    modal('memberModal').show();
<?php } ?>
})();
</script>
</body>
</html>
