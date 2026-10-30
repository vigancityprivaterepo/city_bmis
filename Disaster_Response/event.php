<?php
// One disaster event: who is in which evacuation center, relief given to each family,
// and the summary report for the city DRRM office.
//   event.php?id=3[&tab=evacuees|relief|report]
require __DIR__ . '/lib.php';

$id = (int) ($_GET['id'] ?? 0);
$event = one_row($db, 'SELECT * FROM drr_event WHERE event_id = ?', 'i', $id);
if (!$event) {
    header('Location: events.php');
    exit;
}
$tabs = ['evacuees' => 'Evacuees', 'relief' => 'Relief given', 'report' => 'Report'];
$tab = isset($tabs[$_GET['tab'] ?? '']) ? $_GET['tab'] : 'evacuees';
$self = 'event.php?id=' . $id . '&tab=' . $tab;
$canEdit = drr_can_edit();
$ended = $event['ended_on'];
$people = drr_people($db);
$families = drr_families($people);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$canEdit || !app_token_ok()) {
        app_redirect($self, false, $canEdit ? 'The page expired. Please try again.' : 'You can view this event but not change it.');
    }
    $action = $_POST['action'] ?? '';
    $fam = $families[(string) ($_POST['family'] ?? '')] ?? null;
    // A date within the event: not before it started, not after it ended or today.
    $inEvent = function ($s) use ($event, $ended) {
        $d = drr_past_date((string) $s);
        return $d && $d >= $event['started_on'] && (!$ended || $d <= $ended) ? $d : null;
    };
    $range = 'between ' . drr_date($event['started_on']) . ' and ' . ($ended ? drr_date($ended) : 'today');

    if ($action === 'checkin') {
        $old = ['form' => 'checkin'] + array_map('strval', array_intersect_key($_POST, array_flip(['family', 'center', 'arrived_on'])));
        $center = one_row($db, 'SELECT center_id, name, capacity FROM drr_center WHERE center_id = ?', 'i', (int) ($_POST['center'] ?? 0));
        $arrived = $inEvent($_POST['arrived_on'] ?? '');
        if (!$fam) {
            app_redirect($self, false, 'Choose the family or resident to check in.', $old);
        }
        if (!$center) {
            app_redirect($self, false, 'Choose the evacuation center.', $old);
        }
        if (!$arrived) {
            app_redirect($self, false, "Enter the date they arrived, $range.", $old);
        }
        $added = 0;
        foreach ($fam['members'] as $resId) {
            if (one_row($db, 'SELECT 1 FROM drr_evacuee WHERE event_id = ? AND res_ID = ?', 'ii', $id, $resId)) {
                continue;
            }
            run($db, 'INSERT INTO drr_evacuee (event_id, res_ID, center_id, household_id, arrived_on, left_on) VALUES (?, ?, ?, ?, ?, ?)',
                'iiiiss', $id, $resId, $center['center_id'], $fam['household_id'], $arrived, $ended);
            $added++;
        }
        if (!$added) {
            app_redirect($self, false, 'Everyone in ' . $fam['label'] . ' is already checked in for this event.', $old);
        }
        $now = (int) one_row($db, 'SELECT COUNT(*) AS n FROM drr_evacuee WHERE center_id = ? AND left_on IS NULL', 'i', $center['center_id'])['n'];
        $over = $now > (int) $center['capacity'] ? " {$center['name']} now has $now persons, over its capacity of {$center['capacity']}." : '';
        app_redirect($self, true, "Checked in $added " . ($added === 1 ? 'person' : 'persons') . " at {$center['name']}." . $over);
    }

    if ($action === 'went_home') {
        $left = $inEvent($_POST['left_on'] ?? date('Y-m-d')) ?? ($ended ?: date('Y-m-d'));
        if ($fam) {
            foreach ($fam['members'] as $resId) {
                run($db, 'UPDATE drr_evacuee SET left_on = GREATEST(arrived_on, ?) WHERE event_id = ? AND res_ID = ? AND left_on IS NULL', 'sii', $left, $id, $resId);
            }
        }
        app_redirect($self, true, $fam ? $fam['label'] . ' marked as gone home on ' . drr_date($left) . '.' : '');
    }

    if ($action === 'remove_evacuee') {
        $resId = (int) ($_POST['res_ID'] ?? 0);
        run($db, 'DELETE FROM drr_evacuee WHERE event_id = ? AND res_ID = ?', 'ii', $id, $resId);
        app_redirect($self, true, 'Removed from the evacuees of this event.');
    }

    if ($action === 'relief') {
        $old = ['form' => 'relief'] + array_map('strval', array_intersect_key($_POST, array_flip(['family', 'item', 'quantity', 'unit', 'given_on', 'received_by'])));
        $item = clean_name($_POST['item'] ?? '');
        $unit = clean_name($_POST['unit'] ?? '');
        $receivedBy = clean_name($_POST['received_by'] ?? '');
        $qty = parse_amount($_POST['quantity'] ?? '');
        $given = $inEvent($_POST['given_on'] ?? '');
        if (!$fam) {
            app_redirect($self, false, 'Choose the family that received it.', $old);
        }
        if ($item === '' || strlen($item) > 80) {
            app_redirect($self, false, 'Enter the item, for example Rice.', $old);
        }
        if ($qty === null) {
            app_redirect($self, false, 'Enter the quantity, for example 5.', $old);
        }
        if (strlen($unit) > 20 || strlen($receivedBy) > 150) {
            app_redirect($self, false, 'The unit or the name of who received it is too long.', $old);
        }
        if (!$given) {
            app_redirect($self, false, "Enter the date it was given, $range.", $old);
        }
        // The same item to the same family twice is usually a double entry; a second
        // distribution has to be confirmed.
        $prior = one_row($db, 'SELECT given_on, quantity, unit FROM drr_relief WHERE event_id = ? AND item = ? AND ' . ($fam['household_id'] ? 'household_id = ?' : 'household_id IS NULL AND res_ID = ?') . ' ORDER BY given_on DESC LIMIT 1',
            'isi', $id, $item, $fam['household_id'] ?? $fam['res_ID']);
        if ($prior && empty($_POST['again'])) {
            app_redirect($self, false, $fam['label'] . " already received $item on " . drr_date($prior['given_on']) . ' (' . rtrim(rtrim($prior['quantity'], '0'), '.') . ' ' . $prior['unit'] . '). If this is another distribution, tick "This is another distribution" and save again.', $old + ['again_needed' => '1']);
        }
        run($db, 'INSERT INTO drr_relief (event_id, household_id, res_ID, item, quantity, unit, given_on, received_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            'iiisdsss', $id, $fam['household_id'], $fam['res_ID'], $item, $qty, $unit, $given, $receivedBy);
        app_redirect($self, true, "Recorded $item for " . $fam['label'] . '.');
    }

    if ($action === 'delete_relief') {
        run($db, 'DELETE FROM drr_relief WHERE relief_id = ? AND event_id = ?', 'ii', (int) ($_POST['relief_id'] ?? 0), $id);
        app_redirect($self, true, 'Relief entry removed.');
    }
    app_redirect($self, false, '');
}

$flash = app_take_flash();
$reopen = ($flash && !$flash[0] && $flash[2]) ? $flash[2] : null;

$centers = all_rows($db, 'SELECT * FROM drr_center ORDER BY name');
$evacuees = all_rows($db, 'SELECT v.*, rd.res_fName, rd.res_mName, rd.res_lName, c.name AS center FROM drr_evacuee v
                           JOIN drr_center c ON c.center_id = v.center_id LEFT JOIN resident_detail rd ON rd.res_ID = v.res_ID
                           WHERE v.event_id = ? ORDER BY c.name, v.household_id, v.res_ID', 'i', $id);
$relief = all_rows($db, 'SELECT * FROM drr_relief WHERE event_id = ? ORDER BY given_on DESC, relief_id DESC', 'i', $id);

// Who is where, and the family each evacuee belongs to.
$byCenter = [];
$evacFamilies = [];
foreach ($evacuees as $v) {
    $key = drr_family_key($v['household_id'], $v['res_ID']);
    $byCenter[$v['center_id']][$key][] = $v;
    $evacFamilies[$key] = true;
}
$familyLabel = function ($key) use ($families) {
    return $families[$key]['label'] ?? 'A family no longer in the records';
};
$personName = function ($v) use ($people) {
    return $people[(int) $v['res_ID']]['name'] ?? drr_name($v + ['suffix' => '']);
};

// Report figures.
$tagCounts = array_fill_keys(array_keys(DRR_TAGS), 0);
$sexCounts = ['Male' => 0, 'Female' => 0];
foreach ($evacuees as $v) {
    $p = $people[(int) $v['res_ID']] ?? null;
    foreach ($p['tags'] ?? [] as $t) {
        $tagCounts[$t]++;
    }
    if ($p && isset($sexCounts[$p['sex']])) {
        $sexCounts[$p['sex']]++;
    }
}
$itemTotals = [];
foreach ($relief as $r) {
    $k = $r['item'] . '|' . $r['unit'];
    $itemTotals[$k] = ($itemTotals[$k] ?? 0) + (float) $r['quantity'];
}
ksort($itemTotals, SORT_NATURAL | SORT_FLAG_CASE);
$served = count(array_unique(array_map(function ($r) { return drr_family_key($r['household_id'], $r['res_ID']); }, $relief)));
$stillIn = count(array_filter($evacuees, function ($v) { return $v['left_on'] === null; }));
$knownItems = array_unique(array_merge(['Rice', 'Canned goods', 'Noodles', 'Drinking water', 'Hygiene kit', 'Sleeping mat', 'Blanket'], array_column(all_rows($db, 'SELECT DISTINCT item FROM drr_relief ORDER BY item'), 'item')));
$plural = function ($n, $one, $many) { return $n . ' ' . ($n === 1 ? $one : $many); };
$qtyText = function ($n) { return rtrim(rtrim(number_format((float) $n, 2), '0'), '.'); };
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo app_head($event['name']); ?>
</head>
<body>
    <?php echo app_alert($flash); ?>
    <p class="mb-2"><a href="events.php">&lsaquo; All events</a></p>
    <div class="d-flex flex-wrap align-items-baseline gap-2 mb-2">
        <span class="badge <?php echo $ended ? 'text-bg-secondary' : 'text-bg-danger'; ?>"><?php echo $ended ? 'Ended' : 'Ongoing'; ?></span>
        <span class="text-secondary"><?php echo e($event['kind']); ?>, <?php echo e(drr_date($event['started_on'])); ?><?php echo $ended ? ' to ' . e(drr_date($ended)) : ''; ?></span>
    </div>
    <p class="text-secondary mb-3"><?php echo $plural(count($evacFamilies), 'family', 'families'); ?>, <?php echo $plural(count($evacuees), 'person', 'persons'); ?> evacuated<?php echo $stillIn ? ", $stillIn still in a center" : ''; ?>. <?php echo $plural($served, 'family', 'families'); ?> given relief.</p>

    <ul class="nav nav-tabs mb-3">
<?php foreach ($tabs as $key => $label) { ?>
        <li class="nav-item"><a class="nav-link<?php echo $key === $tab ? ' active' : ''; ?>"<?php echo $key === $tab ? ' aria-current="page"' : ''; ?> href="event.php?id=<?php echo $id; ?>&amp;tab=<?php echo $key; ?>"><?php echo e($label); ?></a></li>
<?php } ?>
    </ul>

<?php if ($tab === 'evacuees') { ?>
    <div class="card">
        <div class="card-header d-flex flex-wrap align-items-center gap-2">
            <h3 class="h6 mb-0">Evacuees by center</h3>
<?php if ($canEdit && $centers) { ?>
            <button class="btn btn-sm btn-primary ms-auto js-checkin" type="button">Check in a family</button>
<?php } ?>
        </div>
<?php if (!$centers) { ?>
        <div class="card-body text-secondary">No evacuation centers are set up. <a href="centers.php">Add the centers</a> first.</div>
<?php } elseif (!$evacuees) { ?>
        <div class="card-body text-secondary">No one is checked in yet. Check in each family as it arrives at a center; all members of a household come in together, and anyone who stayed home can be removed.</div>
<?php } else { ?>
<?php foreach ($centers as $c) {
        if (empty($byCenter[$c['center_id']])) { continue; }
        $here = 0;
        foreach ($byCenter[$c['center_id']] as $list) { foreach ($list as $v) { $here += $v['left_on'] === null ? 1 : 0; } } ?>
        <section class="evac-center">
            <h4 class="evac-center-head"><?php echo e($c['name']); ?> <span class="<?php echo $here > (int) $c['capacity'] ? 'text-danger fw-semibold' : 'text-secondary'; ?>"><?php echo $here; ?> of <?php echo (int) $c['capacity']; ?> there now</span></h4>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <tbody>
<?php foreach ($byCenter[$c['center_id']] as $key => $list) {
            $open = count(array_filter($list, function ($v) { return $v['left_on'] === null; })); ?>
                        <tr class="evac-family">
                            <th colspan="3"><?php echo e($familyLabel($key)); ?> <span class="fw-normal text-secondary"><?php echo count($list); ?> <?php echo count($list) === 1 ? 'person' : 'persons'; ?></span></th>
                            <td class="text-end">
<?php if ($canEdit && $open) { ?>
                                <button class="btn btn-sm btn-outline-primary js-home" type="button" data-family="<?php echo e($key); ?>" data-name="<?php echo e($familyLabel($key)); ?>">Went home</button>
<?php } ?>
                            </td>
                        </tr>
<?php foreach ($list as $v) { $p = $people[(int) $v['res_ID']] ?? null; ?>
                        <tr>
                            <td class="ps-4"><?php echo e($personName($v)); ?><?php echo $p && $p['age'] !== null ? ' <span class="text-secondary small">' . (int) $p['age'] . ($p['sex'] !== '' ? ', ' . e($p['sex'][0]) : '') . '</span>' : ''; ?></td>
                            <td><?php echo $p ? drr_tag_html($p['tags']) : ''; ?></td>
                            <td class="small text-nowrap"><?php echo 'Arrived ' . e(drr_date($v['arrived_on'])); ?><?php echo $v['left_on'] ? '<br><span class="text-secondary">Went home ' . e(drr_date($v['left_on'])) . '</span>' : ''; ?></td>
                            <td class="text-end">
<?php if ($canEdit) { ?>
                                <form method="post" action="<?php echo e($self); ?>" class="d-inline">
                                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                                    <input type="hidden" name="action" value="remove_evacuee">
                                    <input type="hidden" name="res_ID" value="<?php echo (int) $v['res_ID']; ?>">
                                    <button class="btn btn-sm btn-link text-danger p-0" type="submit" aria-label="Remove <?php echo e($personName($v)); ?> (did not evacuate)">Remove</button>
                                </form>
<?php } ?>
                            </td>
                        </tr>
<?php } } ?>
                    </tbody>
                </table>
            </div>
        </section>
<?php } } ?>
    </div>
<?php } elseif ($tab === 'relief') { ?>
<?php if ($itemTotals) { ?>
    <p class="mb-3"><span class="text-secondary">Given so far:</span>
        <?php $parts = []; foreach ($itemTotals as $k => $n) { [$item, $unit] = explode('|', $k, 2); $parts[] = '<strong>' . e($qtyText($n) . ($unit !== '' ? ' ' . $unit : '')) . '</strong> ' . e($item); } echo implode(' &middot; ', $parts); ?>
    </p>
<?php } ?>
    <div class="card">
        <div class="card-header d-flex flex-wrap align-items-center gap-2">
            <h3 class="h6 mb-0">Relief given <span class="fw-normal text-secondary"><?php echo count($relief); ?></span></h3>
<?php if ($canEdit) { ?>
            <button class="btn btn-sm btn-primary ms-auto js-relief" type="button">Record relief</button>
<?php } ?>
        </div>
<?php if (!$relief) { ?>
        <div class="card-body text-secondary">Nothing recorded yet. Record each item as it is handed to a family; BMIS warns if the same family already received that item.</div>
<?php } else { ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="relief">
                <thead><tr><th>Date</th><th>Family</th><th>Item</th><th class="text-end">Quantity</th><th>Received by</th><?php echo $canEdit ? '<th><span class="visually-hidden">Actions</span></th>' : ''; ?></tr></thead>
                <tbody>
<?php foreach ($relief as $r) { $key = drr_family_key($r['household_id'], $r['res_ID']); ?>
                    <tr>
                        <td class="text-nowrap"><?php echo e(drr_date($r['given_on'])); ?></td>
                        <td><?php echo e($familyLabel($key)); ?><?php echo isset($evacFamilies[$key]) ? '' : ' <span class="small text-secondary">(not evacuated)</span>'; ?></td>
                        <td><?php echo e($r['item']); ?></td>
                        <td class="text-end text-nowrap"><?php echo e($qtyText($r['quantity']) . ($r['unit'] !== '' ? ' ' . $r['unit'] : '')); ?></td>
                        <td><?php echo $r['received_by'] !== '' ? e($r['received_by']) : '<span class="text-secondary">not noted</span>'; ?></td>
<?php if ($canEdit) { ?>
                        <td class="text-end">
                            <form method="post" action="<?php echo e($self); ?>" class="d-inline">
                                <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                                <input type="hidden" name="action" value="delete_relief">
                                <input type="hidden" name="relief_id" value="<?php echo (int) $r['relief_id']; ?>">
                                <button class="btn btn-sm btn-link text-danger p-0" type="submit" aria-label="Remove this relief entry">Remove</button>
                            </form>
                        </td>
<?php } ?>
                    </tr>
<?php } ?>
                </tbody>
            </table>
        </div>
<?php } ?>
    </div>
<?php } else { ?>
    <div class="card">
        <div class="card-header d-flex flex-wrap align-items-center gap-2">
            <h3 class="h6 mb-0">Situation report</h3>
            <a class="btn btn-sm btn-outline-primary ms-auto" target="_blank" href="print.php?event=<?php echo $id; ?>">Print report</a>
        </div>
        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-6">
                    <h4 class="h6">Evacuated</h4>
                    <table class="table table-sm mb-0" id="reportEvacuated">
                        <tbody>
                            <tr><th scope="row">Families</th><td class="text-end"><?php echo count($evacFamilies); ?></td></tr>
                            <tr><th scope="row">Persons</th><td class="text-end"><?php echo count($evacuees); ?></td></tr>
                            <tr><th scope="row" class="fw-normal ps-3">Male</th><td class="text-end"><?php echo $sexCounts['Male']; ?></td></tr>
                            <tr><th scope="row" class="fw-normal ps-3">Female</th><td class="text-end"><?php echo $sexCounts['Female']; ?></td></tr>
                            <tr><th scope="row">Still in a center</th><td class="text-end"><?php echo $stillIn; ?></td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="col-md-6">
                    <h4 class="h6">Vulnerable persons among them</h4>
                    <table class="table table-sm mb-0" id="reportVulnerable">
                        <tbody>
<?php foreach (DRR_TAGS as $t => $label) { ?>
                            <tr><th scope="row" class="fw-normal"><?php echo e($label); ?></th><td class="text-end"><?php echo $tagCounts[$t]; ?></td></tr>
<?php } ?>
                        </tbody>
                    </table>
                </div>
                <div class="col-md-6">
                    <h4 class="h6">By center</h4>
                    <table class="table table-sm mb-0">
                        <thead><tr><th>Center</th><th class="text-end">Families</th><th class="text-end">Persons</th><th class="text-end">Capacity</th></tr></thead>
                        <tbody>
<?php foreach ($centers as $c) { if (empty($byCenter[$c['center_id']])) { continue; } ?>
                            <tr><td><?php echo e($c['name']); ?></td><td class="text-end"><?php echo count($byCenter[$c['center_id']]); ?></td><td class="text-end"><?php echo array_sum(array_map('count', $byCenter[$c['center_id']])); ?></td><td class="text-end"><?php echo (int) $c['capacity']; ?></td></tr>
<?php } ?>
<?php echo $byCenter ? '' : '<tr><td colspan="4" class="text-secondary">No evacuees.</td></tr>'; ?>
                        </tbody>
                    </table>
                </div>
                <div class="col-md-6">
                    <h4 class="h6">Relief distributed <span class="fw-normal text-secondary">to <?php echo $served; ?> <?php echo $served === 1 ? 'family' : 'families'; ?></span></h4>
                    <table class="table table-sm mb-0" id="reportRelief">
                        <tbody>
<?php foreach ($itemTotals as $k => $n) { [$item, $unit] = explode('|', $k, 2); ?>
                            <tr><th scope="row" class="fw-normal"><?php echo e($item); ?></th><td class="text-end"><?php echo e($qtyText($n) . ($unit !== '' ? ' ' . $unit : '')); ?></td></tr>
<?php } ?>
<?php echo $itemTotals ? '' : '<tr><td colspan="2" class="text-secondary">No relief recorded.</td></tr>'; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<?php } ?>

<?php if ($canEdit) { ?>
    <div class="modal fade" id="checkinModal" tabindex="-1" aria-labelledby="checkinTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="checkinForm">
                <div class="modal-header"><h2 class="modal-title h5" id="checkinTitle">Check in a family</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                <div class="modal-body">
<?php if ($reopen && $reopen['form'] === 'checkin') { ?>
                    <div class="alert alert-danger" role="alert"><?php echo e($flash[1]); ?></div>
<?php } ?>
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="checkin">
                    <div class="mb-3">
                        <label class="form-label required" for="ci_family">Family</label>
                        <select class="form-select" id="ci_family" name="family" required>
                            <option value="">Choose</option>
<?php foreach (['h' => 'Households', 'r' => 'Residents not in a household'] as $prefix => $group) { ?>
                            <optgroup label="<?php echo e($group); ?>">
<?php foreach ($families as $key => $f) { if ($key[0] !== $prefix) { continue; }
        $vul = 0; foreach ($f['members'] as $m) { $vul += $people[$m]['tags'] ? 1 : 0; } ?>
                                <option value="<?php echo e($key); ?>"<?php echo isset($evacFamilies[$key]) ? ' data-in="1"' : ''; ?>><?php echo e($f['label'] . ' (' . count($f['members']) . ($vul ? ', ' . $vul . ' vulnerable' : '') . ')' . (isset($evacFamilies[$key]) ? ', already checked in' : '')); ?></option>
<?php } ?>
                            </optgroup>
<?php } ?>
                        </select>
                        <div class="form-text">Everyone in a household is checked in; remove anyone who stayed home.</div>
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-7">
                            <label class="form-label required" for="ci_center">Center</label>
                            <select class="form-select" id="ci_center" name="center" required>
<?php foreach ($centers as $c) { ?>
                                <option value="<?php echo (int) $c['center_id']; ?>"><?php echo e($c['name']); ?></option>
<?php } ?>
                            </select>
                        </div>
                        <div class="col-sm-5"><label class="form-label required" for="ci_date">Arrived</label><input class="form-control" type="date" id="ci_date" name="arrived_on" min="<?php echo e($event['started_on']); ?>" max="<?php echo e($ended ?: date('Y-m-d')); ?>" required></div>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Check in</button></div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="homeModal" tabindex="-1" aria-labelledby="homeTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="homeForm">
                <div class="modal-header"><h2 class="modal-title h5" id="homeTitle">Went home</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                <div class="modal-body">
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="went_home">
                    <input type="hidden" name="family">
                    <p id="homeText"></p>
                    <label class="form-label" for="h_date">Date they left the center</label>
                    <input class="form-control" type="date" id="h_date" name="left_on" min="<?php echo e($event['started_on']); ?>" max="<?php echo e($ended ?: date('Y-m-d')); ?>" value="<?php echo e($ended ?: date('Y-m-d')); ?>">
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Save</button></div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="reliefModal" tabindex="-1" aria-labelledby="reliefTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="reliefForm">
                <div class="modal-header"><h2 class="modal-title h5" id="reliefTitle">Record relief</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                <div class="modal-body">
<?php if ($reopen && $reopen['form'] === 'relief') { ?>
                    <div class="alert alert-<?php echo !empty($reopen['again_needed']) ? 'warning' : 'danger'; ?>" role="alert"><?php echo e($flash[1]); ?></div>
<?php } ?>
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="relief">
                    <div class="mb-3">
                        <label class="form-label required" for="r_family">Family</label>
                        <select class="form-select" id="r_family" name="family" required>
                            <option value="">Choose</option>
<?php foreach (['evac' => 'Evacuated in this event', 'other' => 'Other families'] as $groupKey => $group) { ?>
                            <optgroup label="<?php echo e($group); ?>">
<?php foreach ($families as $key => $f) { if (isset($evacFamilies[$key]) !== ($groupKey === 'evac')) { continue; } ?>
                                <option value="<?php echo e($key); ?>"><?php echo e($f['label']); ?></option>
<?php } ?>
                            </optgroup>
<?php } ?>
                        </select>
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-6"><label class="form-label required" for="r_item">Item</label><input class="form-control" id="r_item" name="item" maxlength="80" list="itemList" required><datalist id="itemList"><?php foreach ($knownItems as $i) { ?><option value="<?php echo e($i); ?>"></option><?php } ?></datalist></div>
                        <div class="col-6 col-sm-3"><label class="form-label required" for="r_qty">Quantity</label><input class="form-control" id="r_qty" name="quantity" inputmode="decimal" required></div>
                        <div class="col-6 col-sm-3"><label class="form-label" for="r_unit">Unit</label><input class="form-control" id="r_unit" name="unit" maxlength="20" list="unitList" placeholder="kg"><datalist id="unitList"><option value="kg"></option><option value="pack"></option><option value="can"></option><option value="piece"></option><option value="box"></option><option value="liter"></option><option value="sack"></option></datalist></div>
                        <div class="col-sm-5"><label class="form-label required" for="r_date">Date given</label><input class="form-control" type="date" id="r_date" name="given_on" min="<?php echo e($event['started_on']); ?>" max="<?php echo e($ended ?: date('Y-m-d')); ?>" required></div>
                        <div class="col-sm-7"><label class="form-label" for="r_by">Received by</label><input class="form-control" id="r_by" name="received_by" maxlength="150" placeholder="Name of who signed for it"></div>
                    </div>
                    <div class="form-check mt-3" id="againBox" hidden>
                        <input class="form-check-input" type="checkbox" id="r_again" name="again" value="1">
                        <label class="form-check-label" for="r_again">This is another distribution, not a double entry</label>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Save</button></div>
            </form>
        </div>
    </div>
<?php } ?>

<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<?php if ($canEdit) { ?>
<script>
(function () {
    var modal = function (id) { return bootstrap.Modal.getOrCreateInstance(document.getElementById(id)); };
    var defaultDate = <?php echo json_encode($ended ?: date('Y-m-d')); ?>;
    // By name, not form.elements[k]: form.elements.item is a method, not the Item field.
    function fill(form, v) { Object.keys(v).forEach(function (k) { var el = form.querySelector('[name="' + k + '"]'); if (el && el.type !== 'hidden' && el.type !== 'checkbox') el.value = v[k]; }); }
    function openCheckin(v) {
        var f = document.getElementById('checkinForm');
        f.reset();
        f.elements.arrived_on.value = defaultDate;
        fill(f, v || {});
        modal('checkinModal').show();
    }
    function openRelief(v) {
        var f = document.getElementById('reliefForm');
        f.reset();
        f.elements.given_on.value = defaultDate;
        fill(f, v || {});
        document.getElementById('againBox').hidden = !(v && v.again_needed);
        modal('reliefModal').show();
    }
    document.querySelectorAll('.modal').forEach(function (el) {
        el.addEventListener('hidden.bs.modal', function () { var a = el.querySelector('.modal-body > .alert'); if (a) a.remove(); });
    });
    document.addEventListener('click', function (ev) {
        var b = ev.target.closest('button');
        if (!b) return;
        if (b.classList.contains('js-checkin')) openCheckin();
        if (b.classList.contains('js-relief')) openRelief();
        if (b.classList.contains('js-home')) {
            var f = document.getElementById('homeForm');
            f.elements.family.value = b.dataset.family;
            document.getElementById('homeText').textContent = 'Mark everyone in ' + b.dataset.name + ' who is still in the center as gone home.';
            modal('homeModal').show();
        }
    });
<?php if ($reopen && $reopen['form'] === 'checkin') { ?>
    openCheckin(<?php echo json_encode($reopen, $jsonFlags); ?>);
<?php } elseif ($reopen && $reopen['form'] === 'relief') { ?>
    openRelief(<?php echo json_encode($reopen, $jsonFlags); ?>);
<?php } ?>
})();
</script>
<?php } ?>
</body>
</html>
