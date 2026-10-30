<?php
// Businesses in the barangay and their yearly business permit. Sidebar sections:
//   index.php             active businesses
//   index.php?show=due    active businesses without this year's permit
//   index.php?show=closed businesses that closed
//   index.php?show=all
// Add/edit, record a permit, close/reopen in popups. Permits issued through Clearance &
// Forms are recorded automatically (see record.php).
require __DIR__ . '/lib.php';

$shows = ['active' => 'Active', 'due' => 'Due for renewal', 'closed' => 'Closed', 'all' => 'All'];
$show = isset($shows[$_GET['show'] ?? '']) ? $_GET['show'] : 'active';
$purok = (int) ($_GET['purok'] ?? 0);
$q = trim((string) ($_GET['q'] ?? ''));
$query = array_filter(['show' => $show === 'active' ? '' : $show, 'purok' => $purok ?: '', 'q' => $q], 'strlen');
$self = 'index.php' . ($query ? '?' . http_build_query($query) : '');
$canEdit = biz_can_edit();
$year = (int) date('Y');
$residents = biz_residents($db);
$puroks = biz_puroks($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$canEdit || !app_token_ok()) {
        app_redirect($self, false, $canEdit ? 'The page expired. Please try again.' : 'You can view the registry but not change it.');
    }
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);
    $biz = $id ? one_row($db, 'SELECT * FROM biz_business WHERE business_id = ?', 'i', $id) : null;

    if ($action === 'save') {
        $old = ['form' => 'business'] + array_map('strval', array_intersect_key($_POST, array_flip(['id', 'name', 'line', 'owner', 'address', 'purok', 'contact', 'started_year', 'notes'])));
        $name = clean_name($_POST['name'] ?? '');
        $line = clean_name($_POST['line'] ?? '');
        $ownerText = clean_name($_POST['owner'] ?? '');
        $address = clean_name($_POST['address'] ?? '');
        $purokId = (int) ($_POST['purok'] ?? 0);
        $contact = clean_name($_POST['contact'] ?? '');
        $startedRaw = trim((string) ($_POST['started_year'] ?? ''));
        $notes = clean_name($_POST['notes'] ?? '');
        if ($id && !$biz) {
            app_redirect($self, false, 'That business is no longer in the registry.');
        }
        if ($name === '' || strlen($name) > 150) {
            app_redirect($self, false, 'Enter the name of the business.', $old);
        }
        // The owner: a resident picked from the list ("Name (#12)"), or a typed name.
        $ownerId = null;
        $ownerName = '';
        if (preg_match('/\(#(\d+)\)\s*$/', $ownerText, $m) && isset($residents[(int) $m[1]])) {
            $ownerId = (int) $m[1];
        } elseif ($ownerText !== '' && strlen($ownerText) <= 150) {
            $ownerName = preg_replace('/\s*\(#\d+\)\s*$/', '', $ownerText);
        } else {
            app_redirect($self, false, 'Enter the owner: pick a resident from the list, or type the name of an owner who is not a resident.', $old);
        }
        if ($purokId && !isset($puroks[$purokId])) {
            app_redirect($self, false, 'Choose a purok from the list.', $old);
        }
        if ($startedRaw !== '' && (!preg_match('/^\d{4}$/', $startedRaw) || (int) $startedRaw < 1900 || (int) $startedRaw > $year)) {
            app_redirect($self, false, "Enter the year it started, 1900 to $year, or leave it empty.", $old);
        }
        if (strlen($line) > 100 || strlen($address) > 255 || strlen($contact) > 50 || strlen($notes) > 255) {
            app_redirect($self, false, 'One of the fields is too long.', $old);
        }
        $dupe = one_row($db, 'SELECT 1 FROM biz_business WHERE LOWER(name) = LOWER(?) AND address = ? AND business_id <> ?', 'ssi', $name, $address, $id);
        if ($dupe) {
            app_redirect($self, false, "$name at that address is already in the registry.", $old);
        }
        $started = $startedRaw === '' ? null : (int) $startedRaw;
        $purokVal = $purokId ?: null;
        if ($id) {
            run($db, 'UPDATE biz_business SET name = ?, line = ?, owner_res_ID = ?, owner_name = ?, address = ?, purok_ID = ?, contact = ?, started_year = ?, notes = ? WHERE business_id = ?',
                'ssissisisi', $name, $line, $ownerId, $ownerName, $address, $purokVal, $contact, $started, $notes, $id);
            app_redirect($self, true, "Saved $name.");
        }
        run($db, "INSERT INTO biz_business (name, line, owner_res_ID, owner_name, address, purok_ID, contact, started_year, notes, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Active')",
            'ssissisis', $name, $line, $ownerId, $ownerName, $address, $purokVal, $contact, $started, $notes);
        app_redirect($self, true, "Added $name. Record its permit once it pays for $year.");
    }

    if (!$biz) {
        app_redirect($self, false, 'That business is no longer in the registry.');
    }

    if ($action === 'permit') {
        $old = ['form' => 'permit'] + array_map('strval', array_intersect_key($_POST, array_flip(['id', 'year', 'or_number', 'amount', 'issued_on'])));
        $pYear = (int) ($_POST['year'] ?? 0);
        $orNo = trim((string) ($_POST['or_number'] ?? ''));
        $amountRaw = trim((string) ($_POST['amount'] ?? ''));
        $amount = $amountRaw === '' ? null : parse_amount($amountRaw);
        $issued = (string) ($_POST['issued_on'] ?? '');
        $d = DateTime::createFromFormat('!Y-m-d', $issued);
        if ($pYear < 1990 || $pYear > $year + 1) {
            app_redirect($self, false, "Enter the permit year (up to $year, or " . ($year + 1) . ' for an early renewal).', $old);
        }
        if ($amountRaw !== '' && $amount === null) {
            app_redirect($self, false, 'Enter the amount paid, for example 300, or leave it empty.', $old);
        }
        if (strlen($orNo) > 30) {
            app_redirect($self, false, 'The OR number is too long.', $old);
        }
        if (!$d || $d->format('Y-m-d') !== $issued || $issued > date('Y-m-d')) {
            app_redirect($self, false, 'Enter the date it was issued (today or earlier).', $old);
        }
        if (one_row($db, 'SELECT 1 FROM biz_permit WHERE business_id = ? AND year = ?', 'ii', $id, $pYear)) {
            app_redirect($self, false, "{$biz['name']} already has its $pYear permit on record.", $old);
        }
        run($db, 'INSERT INTO biz_permit (business_id, year, or_number, amount, issued_on) VALUES (?, ?, ?, ?, ?)', 'iisds', $id, $pYear, $orNo, $amount, $issued);
        if ($biz['status'] !== 'Active') {
            run($db, "UPDATE biz_business SET status = 'Active', closed_on = NULL WHERE business_id = ?", 'i', $id);
        }
        app_redirect($self, true, "Recorded the $pYear permit of {$biz['name']}.");
    }

    if ($action === 'delete_permit') {
        run($db, 'DELETE FROM biz_permit WHERE permit_id = ? AND business_id = ?', 'ii', (int) ($_POST['permit_id'] ?? 0), $id);
        app_redirect($self, true, 'Permit entry removed.');
    }

    if ($action === 'close') {
        $closed = (string) ($_POST['closed_on'] ?? '');
        $d = DateTime::createFromFormat('!Y-m-d', $closed);
        if (!$d || $d->format('Y-m-d') !== $closed || $closed > date('Y-m-d')) {
            app_redirect($self, false, 'Enter the date it closed (today or earlier).');
        }
        run($db, "UPDATE biz_business SET status = 'Closed', closed_on = ? WHERE business_id = ?", 'si', $closed, $id);
        app_redirect($self, true, "{$biz['name']} is marked closed. It no longer counts as due for renewal.");
    }

    if ($action === 'reopen') {
        run($db, "UPDATE biz_business SET status = 'Active', closed_on = NULL WHERE business_id = ?", 'i', $id);
        app_redirect($self, true, "{$biz['name']} is active again.");
    }

    if ($action === 'delete') {
        if (one_row($db, 'SELECT 1 FROM biz_permit WHERE business_id = ?', 'i', $id)) {
            app_redirect($self, false, "{$biz['name']} has permits on record; mark it closed instead of deleting it.");
        }
        run($db, 'DELETE FROM biz_business WHERE business_id = ?', 'i', $id);
        app_redirect($self, true, "Deleted {$biz['name']}.");
    }
    app_redirect($self, false, '');
}

$flash = app_take_flash();
$reopen = ($flash && !$flash[0] && $flash[2]) ? $flash[2] : null;
$all = biz_all($db);
$counts = ['active' => 0, 'due' => 0, 'closed' => 0, 'all' => count($all)];
foreach ($all as $b) {
    $counts[$b['status'] === 'Active' ? 'active' : 'closed']++;
    $counts['due'] += biz_is_due($b) ? 1 : 0;
}
$list = array_values(array_filter($all, function ($b) use ($show, $purok, $q) {
    if ($show === 'active' && $b['status'] !== 'Active') return false;
    if ($show === 'closed' && $b['status'] !== 'Closed') return false;
    if ($show === 'due' && !biz_is_due($b)) return false;
    if ($purok && (int) $b['purok_ID'] !== $purok) return false;
    if ($q !== '' && stripos($b['name'] . ' ' . $b['owner'] . ' ' . $b['line'] . ' ' . $b['address'], $q) === false) return false;
    return true;
}));
$collected = 0;
foreach ($all as $b) {
    $collected += $b['this_year'] ? (float) $b['this_year']['amount'] : 0;
}
$late = biz_is_late();
$lines = array_values(array_unique(array_merge(BIZ_LINES, array_filter(array_column($all, 'line'), 'strlen'))));
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo app_head('Business Registry'); ?>
</head>
<body>
    <?php echo app_alert($flash); ?>
    <p class="text-secondary mb-3"><?php echo $counts['active']; ?> active <?php echo $counts['active'] === 1 ? 'business' : 'businesses'; ?>, <?php echo $counts['active'] - $counts['due']; ?> renewed for <?php echo $year; ?><?php echo $collected ? ' (' . peso($collected) . ' collected)' : ''; ?>.
<?php if ($counts['due']) { ?>
        <span class="<?php echo $late ? 'text-danger fw-semibold' : ''; ?>"><?php echo $counts['due']; ?> not yet renewed<?php echo $late ? ', past the January 20 deadline' : ''; ?>.</span>
<?php } elseif ($counts['active']) { ?>
        All have renewed.
<?php } ?>
    </p>

    <div class="card">
        <div class="card-header d-flex flex-wrap align-items-center gap-2">
            <nav class="d-flex flex-wrap gap-2" aria-label="Show">
<?php foreach ($shows as $key => $label) { ?>
                <a class="chip<?php echo $key === $show ? ' active' : ''; ?>" href="index.php<?php echo $key === 'active' ? '' : '?show=' . $key; ?>"<?php echo $key === $show ? ' aria-current="page"' : ''; ?>><?php echo e($label); ?> <span class="ms-1 opacity-75"><?php echo $counts[$key]; ?></span></a>
<?php } ?>
            </nav>
            <div class="ms-auto d-flex flex-wrap gap-2">
                <a class="btn btn-sm btn-outline-primary" target="_blank" href="print.php<?php echo $query ? '?' . e(http_build_query($query)) : ''; ?>">Print list</a>
<?php if ($canEdit) { ?>
                <button class="btn btn-sm btn-primary js-business" type="button">Add business</button>
<?php } ?>
            </div>
        </div>
        <div class="card-body border-bottom">
            <form method="get" class="d-flex flex-wrap align-items-end gap-2" role="search">
<?php if ($show !== 'active') { ?>
                <input type="hidden" name="show" value="<?php echo e($show); ?>">
<?php } ?>
                <div class="flex-grow-1" style="min-width: 14rem"><label class="form-label" for="q">Search</label><input class="form-control" type="search" id="q" name="q" value="<?php echo e($q); ?>" placeholder="Business, owner, line of business or address"></div>
                <div>
                    <label class="form-label" for="purok">Purok</label>
                    <select class="form-select" id="purok" name="purok">
                        <option value="">All puroks</option>
<?php foreach ($puroks as $pid => $pname) { ?>
                        <option value="<?php echo $pid; ?>"<?php echo $pid === $purok ? ' selected' : ''; ?>><?php echo e($pname); ?></option>
<?php } ?>
                    </select>
                </div>
                <button class="btn btn-outline-primary" type="submit">Search</button>
            </form>
        </div>
<?php if (!$list) { ?>
        <div class="card-body text-secondary"><?php echo $all ? 'No business matches.' : 'No businesses yet. Each business permit issued through Clearance & Forms adds its business here; you can also add the ones that have not applied yet.'; ?></div>
<?php } else { ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="businesses">
                <thead><tr><th>Business</th><th>Owner</th><th>Address</th><th><?php echo $year; ?> permit</th><th>Earlier permits</th><th><span class="visually-hidden">Actions</span></th></tr></thead>
                <tbody>
<?php foreach ($list as $b) {
        $id = (int) $b['business_id'];
        $data = ['id' => (string) $id, 'name' => $b['name'], 'line' => $b['line'], 'owner' => $b['owner_res_ID'] ? ($residents[(int) $b['owner_res_ID']] ?? $b['owner']) . ' (#' . (int) $b['owner_res_ID'] . ')' : $b['owner_name'],
                 'address' => $b['address'], 'purok' => (string) $b['purok_ID'], 'contact' => $b['contact'], 'started_year' => (string) $b['started_year'], 'notes' => $b['notes']];
        $history = array_map(function ($p) { return ['id' => (string) $p['permit_id'], 'year' => (string) $p['year'], 'or' => $p['or_number'], 'amount' => $p['amount'] !== null ? peso($p['amount']) : '', 'issued' => date('M j, Y', strtotime($p['issued_on'])), 'auto' => $p['release_ID'] !== null]; }, $b['permits']);
        $earlier = array_filter(array_column($b['permits'], 'year'), function ($y) use ($year) { return (int) $y !== $year; }); ?>
                    <tr>
                        <td><span class="fw-semibold"><?php echo e($b['name']); ?></span><?php echo $b['line'] !== '' ? '<div class="small text-secondary">' . e($b['line']) . '</div>' : ''; ?></td>
                        <td><?php echo $b['owner'] !== '' ? e($b['owner']) : '<span class="text-secondary">not recorded</span>'; ?><?php echo $b['contact'] !== '' ? '<div class="small text-secondary">' . e($b['contact']) . '</div>' : ''; ?></td>
                        <td><?php echo $b['address'] !== '' ? e($b['address']) : '<span class="text-secondary">none</span>'; ?><?php echo isset($puroks[(int) $b['purok_ID']]) ? '<div class="small text-secondary">' . e($puroks[(int) $b['purok_ID']]) . '</div>' : ''; ?></td>
                        <td class="text-nowrap">
<?php if ($b['this_year']) { ?>
                            <span class="badge text-bg-success">Paid</span><div class="small text-secondary"><?php echo $b['this_year']['or_number'] !== '' ? 'OR ' . e($b['this_year']['or_number']) : 'no OR noted'; ?><?php echo $b['this_year']['amount'] !== null ? ', ' . peso($b['this_year']['amount']) : ''; ?></div>
<?php } elseif ($b['status'] === 'Closed') { ?>
                            <span class="badge text-bg-secondary">Closed</span><div class="small text-secondary"><?php echo e(date('M j, Y', strtotime($b['closed_on']))); ?></div>
<?php } else { ?>
                            <span class="badge <?php echo $late ? 'text-bg-danger' : 'text-bg-warning'; ?>"><?php echo $late ? 'Late' : 'Due'; ?></span>
<?php } ?>
                        </td>
                        <td class="small"><?php echo $earlier ? e(implode(', ', $earlier)) : '<span class="text-secondary">none</span>'; ?></td>
                        <td class="text-end text-nowrap">
<?php if ($canEdit && biz_is_due($b)) { ?>
                            <button class="btn btn-sm btn-primary js-permit" type="button" data-id="<?php echo $id; ?>" data-name="<?php echo e($b['name']); ?>">Record permit</button>
<?php } ?>
                            <div class="btn-group">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="More for <?php echo e($b['name']); ?>"><i class="bi bi-three-dots" aria-hidden="true"></i></button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><button class="dropdown-item js-history" type="button" data-name="<?php echo e($b['name']); ?>" data-id="<?php echo $id; ?>" data-history="<?php echo e(json_encode($history)); ?>">Permit history</button></li>
<?php if ($canEdit) { ?>
                                    <li><button class="dropdown-item js-business" type="button" data-row="<?php echo e(json_encode($data)); ?>">Edit details</button></li>
                                    <li><button class="dropdown-item js-permit" type="button" data-id="<?php echo $id; ?>" data-name="<?php echo e($b['name']); ?>">Record a permit (other year)</button></li>
<?php if ($b['status'] === 'Active') { ?>
                                    <li><button class="dropdown-item js-close" type="button" data-id="<?php echo $id; ?>" data-name="<?php echo e($b['name']); ?>">Mark closed</button></li>
<?php } else { ?>
                                    <li><button class="dropdown-item js-simple" type="button" data-action="reopen" data-id="<?php echo $id; ?>">Mark active again</button></li>
<?php } ?>
<?php if (!$b['permits']) { ?>
                                    <li><button class="dropdown-item text-danger js-simple" type="button" data-action="delete" data-id="<?php echo $id; ?>">Delete (entered by mistake)</button></li>
<?php } } ?>
                                </ul>
                            </div>
                        </td>
                    </tr>
<?php } ?>
                </tbody>
            </table>
        </div>
<?php } ?>
    </div>

    <div class="modal fade" id="historyModal" tabindex="-1" aria-labelledby="historyTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header"><h2 class="modal-title h5" id="historyTitle">Permit history</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                <div class="modal-body" id="historyBody"></div>
            </div>
        </div>
    </div>

<?php if ($canEdit) { ?>
    <form method="post" action="<?php echo e($self); ?>" id="simpleForm" hidden>
        <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
        <input type="hidden" name="action">
        <input type="hidden" name="id">
        <input type="hidden" name="permit_id">
    </form>

    <div class="modal fade" id="businessModal" tabindex="-1" aria-labelledby="businessTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="businessForm">
                <div class="modal-header"><h2 class="modal-title h5" id="businessTitle">Add business</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                <div class="modal-body">
<?php if ($reopen && $reopen['form'] === 'business') { ?>
                    <div class="alert alert-danger" role="alert"><?php echo e($flash[1]); ?></div>
<?php } ?>
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="id" value="0">
                    <div class="row g-3">
                        <div class="col-sm-7"><label class="form-label required" for="b_name">Business name</label><input class="form-control" id="b_name" name="name" maxlength="150" required></div>
                        <div class="col-sm-5"><label class="form-label" for="b_line">Line of business</label><input class="form-control" id="b_line" name="line" maxlength="100" list="lineList"><datalist id="lineList"><?php foreach ($lines as $l) { ?><option value="<?php echo e($l); ?>"></option><?php } ?></datalist></div>
                        <div class="col-sm-7">
                            <label class="form-label required" for="b_owner">Owner</label>
                            <input class="form-control" id="b_owner" name="owner" maxlength="170" list="ownerList" required autocomplete="off" placeholder="Start typing a resident's name">
                            <datalist id="ownerList"><?php foreach ($residents as $rid => $rname) { ?><option value="<?php echo e($rname . ' (#' . $rid . ')'); ?>"></option><?php } ?></datalist>
                            <div class="form-text">Pick a resident from the list, or type the name of an owner from outside the barangay.</div>
                        </div>
                        <div class="col-sm-5"><label class="form-label" for="b_contact">Contact number</label><input class="form-control" id="b_contact" name="contact" maxlength="50"></div>
                        <div class="col-sm-7"><label class="form-label" for="b_address">Address</label><input class="form-control" id="b_address" name="address" maxlength="255" placeholder="House number and street"></div>
                        <div class="col-sm-5">
                            <label class="form-label" for="b_purok">Purok</label>
                            <select class="form-select" id="b_purok" name="purok">
                                <option value="">Not set</option>
<?php foreach ($puroks as $pid => $pname) { ?>
                                <option value="<?php echo $pid; ?>"><?php echo e($pname); ?></option>
<?php } ?>
                            </select>
                        </div>
                        <div class="col-sm-4"><label class="form-label" for="b_started">Year started</label><input class="form-control" id="b_started" name="started_year" inputmode="numeric" maxlength="4"></div>
                        <div class="col-sm-8"><label class="form-label" for="b_notes">Notes</label><input class="form-control" id="b_notes" name="notes" maxlength="255"></div>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary" id="businessSave">Add</button></div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="permitModal" tabindex="-1" aria-labelledby="permitTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="permitForm">
                <div class="modal-header"><h2 class="modal-title h5" id="permitTitle">Record permit</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                <div class="modal-body">
<?php if ($reopen && $reopen['form'] === 'permit') { ?>
                    <div class="alert alert-danger" role="alert"><?php echo e($flash[1]); ?></div>
<?php } ?>
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="permit">
                    <input type="hidden" name="id">
                    <p class="small text-secondary">For a permit issued outside BMIS, or before the registry. Permits issued through Clearance &amp; Forms are recorded on their own.</p>
                    <div class="row g-3">
                        <div class="col-4"><label class="form-label required" for="p_year">Year</label><input class="form-control" id="p_year" name="year" inputmode="numeric" maxlength="4" required></div>
                        <div class="col-8"><label class="form-label required" for="p_issued">Issued on</label><input class="form-control" type="date" id="p_issued" name="issued_on" max="<?php echo date('Y-m-d'); ?>" required></div>
                        <div class="col-6"><label class="form-label" for="p_or">OR number</label><input class="form-control" id="p_or" name="or_number" maxlength="30"></div>
                        <div class="col-6"><label class="form-label" for="p_amount">Amount paid</label><input class="form-control" id="p_amount" name="amount" inputmode="decimal" placeholder="0.00"></div>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Save</button></div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="closeModal" tabindex="-1" aria-labelledby="closeTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="closeForm">
                <div class="modal-header"><h2 class="modal-title h5" id="closeTitle">Mark closed</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                <div class="modal-body">
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="close">
                    <input type="hidden" name="id">
                    <p id="closeText"></p>
                    <label class="form-label" for="c_date">Date it closed</label>
                    <input class="form-control" type="date" id="c_date" name="closed_on" max="<?php echo date('Y-m-d'); ?>" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Mark closed</button></div>
            </form>
        </div>
    </div>
<?php } ?>

<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    var canEdit = <?php echo $canEdit ? 'true' : 'false'; ?>;
    var modal = function (id) { return bootstrap.Modal.getOrCreateInstance(document.getElementById(id)); };
    function set(form, v) { Object.keys(v).forEach(function (k) { var el = form.querySelector('[name="' + k + '"]'); if (el && typeof v[k] === 'string') el.value = v[k]; }); }
    function openBusiness(v) {
        var f = document.getElementById('businessForm');
        f.reset();
        set(f, Object.assign({ id: '0' }, v));
        var editing = v.id && v.id !== '0';
        document.getElementById('businessTitle').textContent = editing ? 'Edit ' + v.name : 'Add business';
        document.getElementById('businessSave').textContent = editing ? 'Save changes' : 'Add';
        modal('businessModal').show();
    }
    function openPermit(v) {
        var f = document.getElementById('permitForm');
        f.reset();
        set(f, Object.assign({ year: '<?php echo $year; ?>', issued_on: '<?php echo date('Y-m-d'); ?>' }, v));
        document.getElementById('permitTitle').textContent = 'Record permit' + (v.name ? ': ' + v.name : '');
        modal('permitModal').show();
    }
    // Permit history, with a remove link for entries made by hand.
    function showHistory(b) {
        var list = JSON.parse(b.dataset.history);
        var body = document.getElementById('historyBody');
        body.textContent = '';
        document.getElementById('historyTitle').textContent = 'Permits of ' + b.dataset.name;
        if (!list.length) { body.innerHTML = '<p class="text-secondary mb-0">No permits recorded yet.</p>'; }
        list.forEach(function (p) {
            var row = document.createElement('div');
            row.className = 'd-flex flex-wrap gap-2 align-items-baseline border-bottom py-2';
            var text = document.createElement('div');
            text.className = 'flex-grow-1';
            text.textContent = p.year + ': issued ' + p.issued + (p.or ? ', OR ' + p.or : '') + (p.amount ? ', ' + p.amount : '') + (p.auto ? ' (from Clearance & Forms)' : '');
            row.appendChild(text);
            if (canEdit) {
                var del = document.createElement('button');
                del.type = 'button';
                del.className = 'btn btn-sm btn-link text-danger p-0';
                del.textContent = 'Remove';
                del.addEventListener('click', function () { submitSimple('delete_permit', b.dataset.id, p.id); });
                row.appendChild(del);
            }
            body.appendChild(row);
        });
        modal('historyModal').show();
    }
    function submitSimple(action, id, permitId) {
        var f = document.getElementById('simpleForm');
        f.elements.action.value = action;
        f.elements.id.value = id;
        f.elements.permit_id.value = permitId || '';
        f.submit();
    }
    document.querySelectorAll('.modal').forEach(function (el) {
        el.addEventListener('hidden.bs.modal', function () { var a = el.querySelector('.modal-body > .alert'); if (a) a.remove(); });
    });
    document.addEventListener('click', function (ev) {
        var b = ev.target.closest('button');
        if (!b) return;
        if (b.classList.contains('js-history')) showHistory(b);
        if (b.classList.contains('js-business')) openBusiness(JSON.parse(b.dataset.row || '{}'));
        if (b.classList.contains('js-permit')) openPermit({ id: b.dataset.id, name: b.dataset.name });
        if (b.classList.contains('js-simple')) submitSimple(b.dataset.action, b.dataset.id);
        if (b.classList.contains('js-close')) {
            var f = document.getElementById('closeForm');
            f.elements.id.value = b.dataset.id;
            document.getElementById('closeText').textContent = 'Mark ' + b.dataset.name + ' as closed? It stops counting as due for renewal. Its permits stay on record.';
            modal('closeModal').show();
        }
    });
<?php if ($reopen && $reopen['form'] === 'business') { ?>
    openBusiness(<?php echo json_encode($reopen, $jsonFlags); ?>);
<?php } elseif ($reopen && $reopen['form'] === 'permit') { ?>
    openPermit(<?php echo json_encode($reopen, $jsonFlags); ?>);
<?php } ?>
})();
</script>
</body>
</html>
