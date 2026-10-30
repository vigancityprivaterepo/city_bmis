<?php
// One disaster event: who is in which evacuation center (residents and non-residents),
// relief given to each family, damaged houses and casualties, and the situation report.
//   event.php?id=3[&tab=evacuees|relief|damage|report]
require __DIR__ . '/lib.php';

$id = (int) ($_GET['id'] ?? 0);
$event = one_row($db, 'SELECT * FROM drr_event WHERE event_id = ?', 'i', $id);
if (!$event) {
    header('Location: events.php');
    exit;
}
$tabs = ['evacuees' => 'Evacuees', 'relief' => 'Relief given', 'damage' => 'Damage & casualties', 'report' => 'Report'];
$tab = isset($tabs[$_GET['tab'] ?? '']) ? $_GET['tab'] : 'evacuees';
$self = 'event.php?id=' . $id . '&tab=' . $tab;
$canEdit = drr_can_edit();
$ended = $event['ended_on'];
$people = drr_people($db);
$families = drr_families($people);
$data = drr_event_data($db, $id, $people);
// Every family that can receive relief: resident families, and non-residents in this event.
$allFamilies = $families + $data['outsiderFamilies'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$canEdit || !app_token_ok()) {
        app_redirect($self, false, $canEdit ? 'The page expired. Please try again.' : 'You can view this event but not change it.');
    }
    $action = $_POST['action'] ?? '';
    $fam = $allFamilies[(string) ($_POST['family'] ?? '')] ?? null;
    // A date within the event: not before it started, not after it ended or today.
    $inEvent = function ($s) use ($event, $ended) {
        $d = drr_past_date((string) $s);
        return $d && $d >= $event['started_on'] && (!$ended || $d <= $ended) ? $d : null;
    };
    $range = 'between ' . drr_date($event['started_on']) . ' and ' . ($ended ? drr_date($ended) : 'today');
    $centerOk = function () use ($db) {
        return one_row($db, 'SELECT center_id, name, capacity FROM drr_center WHERE center_id = ?', 'i', (int) ($_POST['center'] ?? 0));
    };
    $overNote = function ($center) use ($db) {
        $now = (int) one_row($db, 'SELECT (SELECT COUNT(*) FROM drr_evacuee WHERE center_id = ? AND left_on IS NULL) + (SELECT COUNT(*) FROM drr_outsider WHERE center_id = ? AND left_on IS NULL) AS n',
            'ii', $center['center_id'], $center['center_id'])['n'];
        return $now > (int) $center['capacity'] ? " {$center['name']} now has $now persons, over its capacity of {$center['capacity']}." : '';
    };

    if ($action === 'checkin') {
        $old = ['form' => 'checkin'] + array_map('strval', array_intersect_key($_POST, array_flip(['family', 'center', 'arrived_on'])));
        $center = $centerOk();
        $arrived = $inEvent($_POST['arrived_on'] ?? '');
        if (!$fam || isset($fam['outsider'])) {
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
        app_redirect($self, true, "Checked in $added " . ($added === 1 ? 'person' : 'persons') . " at {$center['name']}." . $overNote($center));
    }

    // Non-residents: a family (by its head's name) with one row per person.
    if ($action === 'checkin_outsiders') {
        $names = (array) ($_POST['o_name'] ?? []);
        $persons = [];
        foreach ($names as $i => $n) {
            $persons[] = ['name' => (string) $n, 'sex' => (string) ($_POST['o_sex'][$i] ?? ''), 'age' => (string) ($_POST['o_age'][$i] ?? ''),
                          'pwd' => !empty($_POST['o_pwd'][$i]) ? 1 : 0, 'pregnant' => !empty($_POST['o_pregnant'][$i]) ? 1 : 0];
        }
        $old = ['form' => 'outsiders'] + array_map('strval', array_intersect_key($_POST, array_flip(['family', 'origin', 'center', 'arrived_on']))) + ['persons' => $persons];
        $family = clean_name($_POST['family'] ?? '');
        $origin = clean_name($_POST['origin'] ?? '');
        $center = $centerOk();
        $arrived = $inEvent($_POST['arrived_on'] ?? '');
        if ($family === '' || strlen($family) > 150) {
            app_redirect($self, false, 'Enter the name of the head of the family.', $old);
        }
        if (!$center) {
            app_redirect($self, false, 'Choose the evacuation center.', $old);
        }
        if (!$arrived) {
            app_redirect($self, false, "Enter the date they arrived, $range.", $old);
        }
        $rows = [];
        foreach ($persons as $p) {
            $name = clean_name($p['name']);
            if ($name === '') {
                continue;
            }
            if (strlen($name) > 150 || !in_array($p['sex'], ['Male', 'Female'], true)) {
                app_redirect($self, false, "Enter the name and sex of each person ($name).", $old);
            }
            if ($p['age'] !== '' && (!preg_match('/^\d{1,3}$/', $p['age']) || (int) $p['age'] > 120)) {
                app_redirect($self, false, "Enter $name's age in years (0 for a baby under one), or leave it empty.", $old);
            }
            $rows[] = ['name' => $name, 'sex' => $p['sex'], 'age' => $p['age'] === '' ? null : (int) $p['age'], 'pwd' => $p['pwd'], 'pregnant' => $p['sex'] === 'Female' ? $p['pregnant'] : 0];
        }
        if (!$rows) {
            app_redirect($self, false, 'Add at least one person, starting with the head of the family.', $old);
        }
        foreach ($rows as $r) {
            run($db, 'INSERT INTO drr_outsider (event_id, center_id, family, name, sex, age, pwd, pregnant, origin, arrived_on, left_on) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                'iisssiiisss', $id, $center['center_id'], $family, $r['name'], $r['sex'], $r['age'], $r['pwd'], $r['pregnant'], $origin, $arrived, $ended);
        }
        $n = count($rows);
        app_redirect($self, true, "Checked in the $family family ($n " . ($n === 1 ? 'person' : 'persons') . ") at {$center['name']}." . $overNote($center));
    }

    if ($action === 'went_home') {
        $left = $inEvent($_POST['left_on'] ?? date('Y-m-d')) ?? ($ended ?: date('Y-m-d'));
        if ($fam && isset($fam['outsider'])) {
            run($db, 'UPDATE drr_outsider SET left_on = GREATEST(arrived_on, ?) WHERE event_id = ? AND family = ? AND left_on IS NULL', 'sis', $left, $id, $fam['outsider']);
        } elseif ($fam) {
            foreach ($fam['members'] as $resId) {
                run($db, 'UPDATE drr_evacuee SET left_on = GREATEST(arrived_on, ?) WHERE event_id = ? AND res_ID = ? AND left_on IS NULL', 'sii', $left, $id, $resId);
            }
        }
        app_redirect($self, true, $fam ? $fam['label'] . ' marked as gone home on ' . drr_date($left) . '.' : '');
    }

    if ($action === 'remove_evacuee') {
        if (($_POST['type'] ?? '') === 'out') {
            run($db, 'DELETE FROM drr_outsider WHERE event_id = ? AND outsider_id = ?', 'ii', $id, (int) ($_POST['ref'] ?? 0));
        } else {
            run($db, 'DELETE FROM drr_evacuee WHERE event_id = ? AND res_ID = ?', 'ii', $id, (int) ($_POST['ref'] ?? 0));
        }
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
        $outsider = $fam['outsider'] ?? null;
        // The same item to the same family twice is usually a double entry; a second
        // distribution has to be confirmed.
        if ($outsider !== null) {
            $prior = one_row($db, 'SELECT given_on, quantity, unit FROM drr_relief WHERE event_id = ? AND item = ? AND outsider_family = ? ORDER BY given_on DESC LIMIT 1', 'iss', $id, $item, $outsider);
        } else {
            $prior = one_row($db, 'SELECT given_on, quantity, unit FROM drr_relief WHERE event_id = ? AND item = ? AND outsider_family IS NULL AND ' . ($fam['household_id'] ? 'household_id = ?' : 'household_id IS NULL AND res_ID = ?') . ' ORDER BY given_on DESC LIMIT 1',
                'isi', $id, $item, $fam['household_id'] ?? $fam['res_ID']);
        }
        if ($prior && empty($_POST['again'])) {
            app_redirect($self, false, $fam['label'] . " already received $item on " . drr_date($prior['given_on']) . ' (' . rtrim(rtrim($prior['quantity'], '0'), '.') . ' ' . $prior['unit'] . '). If this is another distribution, tick "This is another distribution" and save again.', $old + ['again_needed' => '1']);
        }
        run($db, 'INSERT INTO drr_relief (event_id, household_id, res_ID, outsider_family, item, quantity, unit, given_on, received_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            'iiissdsss', $id, $fam['household_id'], $fam['res_ID'], $outsider, $item, $qty, $unit, $given, $receivedBy);
        app_redirect($self, true, "Recorded $item for " . $fam['label'] . '.');
    }

    if ($action === 'delete_relief') {
        run($db, 'DELETE FROM drr_relief WHERE relief_id = ? AND event_id = ?', 'ii', (int) ($_POST['relief_id'] ?? 0), $id);
        app_redirect($self, true, 'Relief entry removed.');
    }

    // Damage and casualties. "who": h12 (household), p34 (resident), o56 (non-resident
    // evacuee) or x (typed name).
    if ($action === 'damage') {
        $old = ['form' => 'damage'] + array_map('strval', array_intersect_key($_POST, array_flip(['kind', 'who', 'name', 'notes', 'recorded_on'])));
        $kind = (string) ($_POST['kind'] ?? '');
        $who = (string) ($_POST['who'] ?? '');
        $notes = clean_name($_POST['notes'] ?? '');
        $recorded = $inEvent($_POST['recorded_on'] ?? '');
        $isHouse = in_array($kind, DRR_HOUSE_KINDS, true);
        if (!in_array($kind, DRR_DAMAGE_KINDS, true)) {
            app_redirect($self, false, 'Choose what happened.', $old);
        }
        $householdId = null;
        $resId = null;
        $name = '';
        if (preg_match('/^h(\d+)$/', $who, $m) && isset($families['h' . $m[1]]) && $isHouse) {
            $householdId = (int) $m[1];
            $name = $families['h' . $m[1]]['label'];
        } elseif (preg_match('/^p(\d+)$/', $who, $m) && isset($people[(int) $m[1]])) {
            $resId = (int) $m[1];
            $name = $people[$resId]['name'];
            $householdId = $isHouse ? $people[$resId]['household_id'] : null;
        } elseif (preg_match('/^o(\d+)$/', $who, $m) && ($o = one_row($db, 'SELECT name FROM drr_outsider WHERE outsider_id = ? AND event_id = ?', 'ii', (int) $m[1], $id))) {
            $name = $o['name'] . ' (non-resident)';
        } elseif ($who === 'x') {
            $name = clean_name($_POST['name'] ?? '');
            if ($name === '' || strlen($name) > 150) {
                app_redirect($self, false, 'Type the name of the person, or of the house owner.', $old);
            }
        } else {
            app_redirect($self, false, $isHouse ? 'Choose whose house it is.' : 'Choose the person.', $old);
        }
        if (!$recorded) {
            app_redirect($self, false, "Enter the date, $range.", $old);
        }
        if (strlen($notes) > 255) {
            app_redirect($self, false, 'Keep the notes under 255 characters.', $old);
        }
        $dupe = $householdId && $isHouse
            ? one_row($db, 'SELECT 1 FROM drr_damage WHERE event_id = ? AND kind IN (?, ?) AND household_id = ?', 'issi', $id, DRR_HOUSE_KINDS[0], DRR_HOUSE_KINDS[1], $householdId)
            : one_row($db, 'SELECT 1 FROM drr_damage WHERE event_id = ? AND ' . ($isHouse ? 'kind IN (\'' . implode("', '", DRR_HOUSE_KINDS) . '\')' : 'kind NOT IN (\'' . implode("', '", DRR_HOUSE_KINDS) . '\')') . ' AND name = ?', 'is', $id, $name);
        if ($dupe) {
            app_redirect($self, false, $isHouse ? "The house of $name is already recorded for this event; edit or remove that entry instead." : "$name is already recorded as a casualty of this event.", $old);
        }
        run($db, 'INSERT INTO drr_damage (event_id, kind, household_id, res_ID, name, notes, recorded_on) VALUES (?, ?, ?, ?, ?, ?, ?)',
            'isiisss', $id, $kind, $householdId, $resId, $name, $notes, $recorded);
        app_redirect($self, true, "Recorded: $kind, $name.");
    }

    if ($action === 'delete_damage') {
        run($db, 'DELETE FROM drr_damage WHERE damage_id = ? AND event_id = ?', 'ii', (int) ($_POST['damage_id'] ?? 0), $id);
        app_redirect($self, true, 'Entry removed.');
    }
    app_redirect($self, false, '');
}

$flash = app_take_flash();
$reopen = ($flash && !$flash[0] && $flash[2]) ? $flash[2] : null;
$centers = all_rows($db, 'SELECT * FROM drr_center ORDER BY name');
$s = $data['summary'];
$relief = $data['relief'];
$damage = $data['damage'];

// Who is where: center => family => persons.
$byCenter = [];
$evacFamilies = [];
foreach ($data['evacuees'] as $v) {
    $byCenter[$v['center_id']][$v['key']][] = $v;
    $evacFamilies[$v['key']] = true;
}
$familyLabel = function ($key) use ($allFamilies) {
    return $allFamilies[$key]['label'] ?? 'A family no longer in the records';
};
$outsiderPeople = array_values(array_filter($data['evacuees'], function ($v) { return $v['type'] === 'out'; }));
$knownItems = array_unique(array_merge(['Rice', 'Canned goods', 'Noodles', 'Drinking water', 'Hygiene kit', 'Sleeping mat', 'Blanket'], array_column(all_rows($db, 'SELECT DISTINCT item FROM drr_relief ORDER BY item'), 'item')));
$plural = function ($n, $one, $many) { return $n . ' ' . ($n === 1 ? $one : $many); };
$qtyText = function ($n) { return rtrim(rtrim(number_format((float) $n, 2), '0'), '.'); };
$hiddenToken = '<input type="hidden" name="token" value="' . e(app_token()) . '">';
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
$casualties = $s['damage']['Dead'] + $s['damage']['Injured'] + $s['damage']['Missing'];
$houses = $s['damage'][DRR_HOUSE_KINDS[0]] + $s['damage'][DRR_HOUSE_KINDS[1]];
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
    <p class="text-secondary mb-3"><?php echo $plural($s['families'], 'family', 'families'); ?>, <?php echo $plural($s['persons'], 'person', 'persons'); ?> evacuated<?php echo $s['still'] ? ", {$s['still']} still in a center" : ''; ?>. <?php echo $plural($s['served'], 'family', 'families'); ?> given relief.<?php echo $houses ? ' ' . $plural($houses, 'house', 'houses') . ' damaged.' : ''; ?><?php echo $casualties ? ' ' . $plural($casualties, 'casualty', 'casualties') . '.' : ''; ?></p>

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
            <div class="ms-auto d-flex flex-wrap gap-2">
                <button class="btn btn-sm btn-outline-primary js-outsiders" type="button">Check in non-residents</button>
                <button class="btn btn-sm btn-primary js-checkin" type="button">Check in a family</button>
            </div>
<?php } ?>
        </div>
<?php if (!$centers) { ?>
        <div class="card-body text-secondary">No evacuation centers are set up. <a href="centers.php">Add the centers</a> first.</div>
<?php } elseif (!$data['evacuees']) { ?>
        <div class="card-body text-secondary">No one is checked in yet. Check in each family as it arrives at a center; all members of a household come in together, and anyone who stayed home can be removed. People from outside the barangay go in with "Check in non-residents".</div>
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
                            <th colspan="3"><?php echo e($familyLabel($key)); ?> <span class="fw-normal text-secondary"><?php echo $plural(count($list), 'person', 'persons'); ?></span></th>
                            <td class="text-end">
<?php if ($canEdit && $open) { ?>
                                <button class="btn btn-sm btn-outline-primary js-home" type="button" data-family="<?php echo e($key); ?>" data-name="<?php echo e($familyLabel($key)); ?>">Went home</button>
<?php } ?>
                            </td>
                        </tr>
<?php foreach ($list as $v) { ?>
                        <tr>
                            <td class="ps-4"><?php echo e($v['name']); ?><?php echo $v['age'] !== null || $v['sex'] !== '' ? ' <span class="text-secondary small">' . e(trim(($v['age'] !== null ? $v['age'] : '') . ($v['sex'] !== '' ? ', ' . $v['sex'][0] : ''), ', ')) . '</span>' : ''; ?></td>
                            <td><?php echo drr_tag_html($v['tags']); ?></td>
                            <td class="small text-nowrap"><?php echo 'Arrived ' . e(drr_date($v['arrived_on'])); ?><?php echo $v['left_on'] ? '<br><span class="text-secondary">Went home ' . e(drr_date($v['left_on'])) . '</span>' : ''; ?></td>
                            <td class="text-end">
<?php if ($canEdit) { ?>
                                <form method="post" action="<?php echo e($self); ?>" class="d-inline">
                                    <?php echo $hiddenToken; ?>
                                    <input type="hidden" name="action" value="remove_evacuee">
                                    <input type="hidden" name="type" value="<?php echo $v['type']; ?>">
                                    <input type="hidden" name="ref" value="<?php echo (int) $v['ref']; ?>">
                                    <button class="btn btn-sm btn-link text-danger p-0" type="submit" aria-label="Remove <?php echo e($v['name']); ?> (did not evacuate)">Remove</button>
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
<?php if ($s['items']) { ?>
    <p class="mb-3"><span class="text-secondary">Given so far:</span>
        <?php $parts = []; foreach ($s['items'] as $k => $n) { [$item, $unit] = explode('|', $k, 2); $parts[] = '<strong>' . e($qtyText($n) . ($unit !== '' ? ' ' . $unit : '')) . '</strong> ' . e($item); } echo implode(' &middot; ', $parts); ?>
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
<?php foreach ($relief as $r) { $key = drr_row_family_key($r); ?>
                    <tr>
                        <td class="text-nowrap"><?php echo e(drr_date($r['given_on'])); ?></td>
                        <td><?php echo e($familyLabel($key)); ?><?php echo isset($evacFamilies[$key]) ? '' : ' <span class="small text-secondary">(not evacuated)</span>'; ?></td>
                        <td><?php echo e($r['item']); ?></td>
                        <td class="text-end text-nowrap"><?php echo e($qtyText($r['quantity']) . ($r['unit'] !== '' ? ' ' . $r['unit'] : '')); ?></td>
                        <td><?php echo $r['received_by'] !== '' ? e($r['received_by']) : '<span class="text-secondary">not noted</span>'; ?></td>
<?php if ($canEdit) { ?>
                        <td class="text-end">
                            <form method="post" action="<?php echo e($self); ?>" class="d-inline">
                                <?php echo $hiddenToken; ?>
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
<?php } elseif ($tab === 'damage') { ?>
    <div class="card">
        <div class="card-header d-flex flex-wrap align-items-center gap-2">
            <h3 class="h6 mb-0">Damage &amp; casualties <span class="fw-normal text-secondary"><?php echo count($damage); ?></span></h3>
<?php if ($canEdit) { ?>
            <button class="btn btn-sm btn-primary ms-auto js-damage" type="button">Record damage or casualty</button>
<?php } ?>
        </div>
<?php if (!$damage) { ?>
        <div class="card-body text-secondary">Nothing recorded. Record each damaged house (totally or partially) and each person who died, was injured or is missing.</div>
<?php } else { ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="damage">
                <thead><tr><th>What</th><th>Who / whose house</th><th>Notes</th><th>Date</th><?php echo $canEdit ? '<th><span class="visually-hidden">Actions</span></th>' : ''; ?></tr></thead>
                <tbody>
<?php foreach ($damage as $d) { $isHouse = in_array($d['kind'], DRR_HOUSE_KINDS, true); ?>
                    <tr>
                        <td><span class="badge <?php echo $isHouse ? 'text-bg-warning' : 'text-bg-danger'; ?>"><?php echo e($d['kind']); ?></span></td>
                        <td><?php echo e($d['name']); ?></td>
                        <td><?php echo $d['notes'] !== '' ? e($d['notes']) : '<span class="text-secondary">none</span>'; ?></td>
                        <td class="text-nowrap"><?php echo e(drr_date($d['recorded_on'])); ?></td>
<?php if ($canEdit) { ?>
                        <td class="text-end">
                            <form method="post" action="<?php echo e($self); ?>" class="d-inline">
                                <?php echo $hiddenToken; ?>
                                <input type="hidden" name="action" value="delete_damage">
                                <input type="hidden" name="damage_id" value="<?php echo (int) $d['damage_id']; ?>">
                                <button class="btn btn-sm btn-link text-danger p-0" type="submit" aria-label="Remove this entry">Remove</button>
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
                            <tr><th scope="row">Families</th><td class="text-end"><?php echo $s['families']; ?></td></tr>
                            <tr><th scope="row">Persons</th><td class="text-end"><?php echo $s['persons']; ?></td></tr>
                            <tr><th scope="row" class="fw-normal ps-3">Residents</th><td class="text-end"><?php echo $s['residents']; ?></td></tr>
                            <tr><th scope="row" class="fw-normal ps-3">Non-residents</th><td class="text-end"><?php echo $s['nonresidents']; ?></td></tr>
                            <tr><th scope="row" class="fw-normal ps-3">Male</th><td class="text-end"><?php echo $s['male']; ?></td></tr>
                            <tr><th scope="row" class="fw-normal ps-3">Female</th><td class="text-end"><?php echo $s['female']; ?></td></tr>
                            <tr><th scope="row">Still in a center</th><td class="text-end"><?php echo $s['still']; ?></td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="col-md-6">
                    <h4 class="h6">Vulnerable persons among them</h4>
                    <table class="table table-sm mb-0" id="reportVulnerable">
                        <tbody>
<?php foreach (DRR_TAGS as $t => $label) { ?>
                            <tr><th scope="row" class="fw-normal"><?php echo e($label); ?></th><td class="text-end"><?php echo $s['tags'][$t]; ?></td></tr>
<?php } ?>
                        </tbody>
                    </table>
                </div>
                <div class="col-md-6">
                    <h4 class="h6">Casualties and damaged houses</h4>
                    <table class="table table-sm mb-0" id="reportDamage">
                        <tbody>
<?php foreach (DRR_DAMAGE_KINDS as $k) { ?>
                            <tr><th scope="row" class="fw-normal"><?php echo e($k === 'Dead' || $k === 'Injured' || $k === 'Missing' ? $k : ucfirst(str_replace(' house', ' houses', $k))); ?></th><td class="text-end"><?php echo $s['damage'][$k]; ?></td></tr>
<?php } ?>
                        </tbody>
                    </table>
                </div>
                <div class="col-md-6">
                    <h4 class="h6">By center</h4>
                    <table class="table table-sm mb-0">
                        <thead><tr><th>Center</th><th class="text-end">Families</th><th class="text-end">Persons</th><th class="text-end">Capacity</th></tr></thead>
                        <tbody>
<?php foreach ($centers as $c) { if (empty($s['centers'][$c['center_id']])) { continue; } $cs = $s['centers'][$c['center_id']]; ?>
                            <tr><td><?php echo e($c['name']); ?></td><td class="text-end"><?php echo count($cs['families']); ?></td><td class="text-end"><?php echo $cs['persons']; ?></td><td class="text-end"><?php echo (int) $c['capacity']; ?></td></tr>
<?php } ?>
<?php echo $s['centers'] ? '' : '<tr><td colspan="4" class="text-secondary">No evacuees.</td></tr>'; ?>
                        </tbody>
                    </table>
                </div>
                <div class="col-md-6">
                    <h4 class="h6">Relief distributed <span class="fw-normal text-secondary">to <?php echo $plural($s['served'], 'family', 'families'); ?></span></h4>
                    <table class="table table-sm mb-0" id="reportRelief">
                        <tbody>
<?php foreach ($s['items'] as $k => $n) { [$item, $unit] = explode('|', $k, 2); ?>
                            <tr><th scope="row" class="fw-normal"><?php echo e($item); ?></th><td class="text-end"><?php echo e($qtyText($n) . ($unit !== '' ? ' ' . $unit : '')); ?></td></tr>
<?php } ?>
<?php echo $s['items'] ? '' : '<tr><td colspan="2" class="text-secondary">No relief recorded.</td></tr>'; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<?php } ?>

<?php if ($canEdit) {
    $alertFor = function ($form) use ($reopen, $flash) {
        if (!$reopen || $reopen['form'] !== $form) {
            return '';
        }
        return '<div class="alert alert-' . (!empty($reopen['again_needed']) ? 'warning' : 'danger') . '" role="alert">' . e($flash[1]) . '</div>';
    };
    $centerSelect = function ($fieldId) use ($centers) {
        $html = '<select class="form-select" id="' . $fieldId . '" name="center" required>';
        foreach ($centers as $c) {
            $html .= '<option value="' . (int) $c['center_id'] . '">' . e($c['name']) . '</option>';
        }
        return $html . '</select>';
    };
    $dateRange = 'min="' . e($event['started_on']) . '" max="' . e($ended ?: date('Y-m-d')) . '"'; ?>
    <div class="modal fade" id="checkinModal" tabindex="-1" aria-labelledby="checkinTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="checkinForm">
                <div class="modal-header"><h2 class="modal-title h5" id="checkinTitle">Check in a family</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                <div class="modal-body">
                    <?php echo $alertFor('checkin'); ?>
                    <?php echo $hiddenToken; ?>
                    <input type="hidden" name="action" value="checkin">
                    <div class="mb-3">
                        <label class="form-label required" for="ci_family">Family</label>
                        <select class="form-select" id="ci_family" name="family" required>
                            <option value="">Choose</option>
<?php foreach (['h' => 'Households', 'r' => 'Residents not in a household'] as $prefix => $group) { ?>
                            <optgroup label="<?php echo e($group); ?>">
<?php foreach ($families as $key => $f) { if ($key[0] !== $prefix) { continue; }
        $vul = 0; foreach ($f['members'] as $m) { $vul += $people[$m]['tags'] ? 1 : 0; } ?>
                                <option value="<?php echo e($key); ?>"><?php echo e($f['label'] . ' (' . count($f['members']) . ($vul ? ', ' . $vul . ' vulnerable' : '') . ')' . (isset($evacFamilies[$key]) ? ', already checked in' : '')); ?></option>
<?php } ?>
                            </optgroup>
<?php } ?>
                        </select>
                        <div class="form-text">Everyone in a household is checked in; remove anyone who stayed home.</div>
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-7"><label class="form-label required" for="ci_center">Center</label><?php echo $centerSelect('ci_center'); ?></div>
                        <div class="col-sm-5"><label class="form-label required" for="ci_date">Arrived</label><input class="form-control" type="date" id="ci_date" name="arrived_on" <?php echo $dateRange; ?> required></div>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Check in</button></div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="outsidersModal" tabindex="-1" aria-labelledby="outsidersTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="outsidersForm">
                <div class="modal-header"><h2 class="modal-title h5" id="outsidersTitle">Check in non-residents</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                <div class="modal-body">
                    <?php echo $alertFor('outsiders'); ?>
                    <?php echo $hiddenToken; ?>
                    <input type="hidden" name="action" value="checkin_outsiders">
                    <p class="small text-secondary">For evacuees who are not residents in BMIS, such as families from a neighboring barangay. They count in the report but are not added to the resident records.</p>
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6"><label class="form-label required" for="o_family">Head of the family</label><input class="form-control" id="o_family" name="family" maxlength="150" required placeholder="Full name"></div>
                        <div class="col-sm-6"><label class="form-label" for="o_origin">Where they came from</label><input class="form-control" id="o_origin" name="origin" maxlength="255" placeholder="Barangay, town"></div>
                        <div class="col-sm-7"><label class="form-label required" for="o_center">Center</label><?php echo $centerSelect('o_center'); ?></div>
                        <div class="col-sm-5"><label class="form-label required" for="o_date">Arrived</label><input class="form-control" type="date" id="o_date" name="arrived_on" <?php echo $dateRange; ?> required></div>
                    </div>
                    <fieldset>
                        <legend class="form-label fs-6">Persons <span class="small text-secondary fw-normal">(the head first)</span></legend>
                        <div id="outsiderRows"></div>
                        <button class="btn btn-sm btn-outline-primary" type="button" id="addOutsider">Add a person</button>
                    </fieldset>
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
                    <?php echo $hiddenToken; ?>
                    <input type="hidden" name="action" value="went_home">
                    <input type="hidden" name="family">
                    <p id="homeText"></p>
                    <label class="form-label" for="h_date">Date they left the center</label>
                    <input class="form-control" type="date" id="h_date" name="left_on" <?php echo $dateRange; ?> value="<?php echo e($ended ?: date('Y-m-d')); ?>">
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
                    <?php echo $alertFor('relief'); ?>
                    <?php echo $hiddenToken; ?>
                    <input type="hidden" name="action" value="relief">
                    <div class="mb-3">
                        <label class="form-label required" for="r_family">Family</label>
                        <select class="form-select" id="r_family" name="family" required>
                            <option value="">Choose</option>
<?php foreach (['evac' => 'Evacuated in this event', 'other' => 'Other families'] as $groupKey => $group) { ?>
                            <optgroup label="<?php echo e($group); ?>">
<?php foreach ($allFamilies as $key => $f) { if (isset($evacFamilies[$key]) !== ($groupKey === 'evac')) { continue; } ?>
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
                        <div class="col-sm-5"><label class="form-label required" for="r_date">Date given</label><input class="form-control" type="date" id="r_date" name="given_on" <?php echo $dateRange; ?> required></div>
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

    <div class="modal fade" id="damageModal" tabindex="-1" aria-labelledby="damageTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="damageForm">
                <div class="modal-header"><h2 class="modal-title h5" id="damageTitle">Record damage or casualty</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                <div class="modal-body">
                    <?php echo $alertFor('damage'); ?>
                    <?php echo $hiddenToken; ?>
                    <input type="hidden" name="action" value="damage">
                    <div class="mb-3">
                        <label class="form-label required" for="d_kind">What happened</label>
                        <select class="form-select" id="d_kind" name="kind" required>
                            <optgroup label="Houses">
                                <option>Totally damaged house</option>
                                <option>Partially damaged house</option>
                            </optgroup>
                            <optgroup label="Persons">
                                <option>Dead</option>
                                <option>Injured</option>
                                <option>Missing</option>
                            </optgroup>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required" for="d_who" id="whoLabel">Whose house</label>
                        <select class="form-select" id="d_who" name="who" required>
                            <option value="">Choose</option>
                            <optgroup label="Households" data-for="house">
<?php foreach ($families as $key => $f) { if ($key[0] !== 'h') { continue; } ?>
                                <option value="<?php echo e($key); ?>"><?php echo e($f['label']); ?></option>
<?php } ?>
                            </optgroup>
                            <optgroup label="Residents">
<?php foreach ($people as $p) { ?>
                                <option value="p<?php echo (int) $p['id']; ?>"><?php echo e($p['name']); ?></option>
<?php } ?>
                            </optgroup>
<?php if ($outsiderPeople) { ?>
                            <optgroup label="Non-resident evacuees" data-for="person">
<?php foreach ($outsiderPeople as $o) { ?>
                                <option value="o<?php echo (int) $o['ref']; ?>"><?php echo e($o['name']); ?></option>
<?php } ?>
                            </optgroup>
<?php } ?>
                            <option value="x">Someone not listed (type the name)</option>
                        </select>
                    </div>
                    <div class="mb-3" id="nameField" hidden><label class="form-label required" for="d_name">Name</label><input class="form-control" id="d_name" name="name" maxlength="150"></div>
                    <div class="row g-3">
                        <div class="col-sm-5"><label class="form-label required" for="d_date">Date</label><input class="form-control" type="date" id="d_date" name="recorded_on" <?php echo $dateRange; ?> required></div>
                        <div class="col-sm-7"><label class="form-label" for="d_notes">Notes</label><input class="form-control" id="d_notes" name="notes" maxlength="255" placeholder="Roof blown off; brought to the district hospital"></div>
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
    function fill(form, v) { Object.keys(v).forEach(function (k) { var el = form.querySelector('[name="' + k + '"]'); if (el && el.type !== 'hidden' && el.type !== 'checkbox' && typeof v[k] === 'string') el.value = v[k]; }); }
    function open(formId, modalId, dateField, v) {
        var f = document.getElementById(formId);
        f.reset();
        f.querySelector('[name="' + dateField + '"]').value = defaultDate;
        fill(f, v || {});
        modal(modalId).show();
        return f;
    }

    // Non-residents: one row per person.
    var rows = document.getElementById('outsiderRows');
    var n = 0;
    function addPerson(p) {
        p = p || {};
        var i = n++;
        var row = document.createElement('div');
        row.className = 'row g-2 align-items-end mb-2 outsider-row';
        row.innerHTML = '<div class="col-sm-5"><label class="form-label small" for="on' + i + '">Name</label><input class="form-control form-control-sm" id="on' + i + '" name="o_name[' + i + ']" maxlength="150"></div>'
            + '<div class="col-4 col-sm-2"><label class="form-label small" for="os' + i + '">Sex</label><select class="form-select form-select-sm" id="os' + i + '" name="o_sex[' + i + ']"><option value="">Choose</option><option>Male</option><option>Female</option></select></div>'
            + '<div class="col-3 col-sm-1"><label class="form-label small" for="oa' + i + '">Age</label><input class="form-control form-control-sm" id="oa' + i + '" name="o_age[' + i + ']" inputmode="numeric" maxlength="3"></div>'
            + '<div class="col-5 col-sm-4 d-flex gap-3 pb-1"><div class="form-check"><input class="form-check-input" type="checkbox" id="op' + i + '" name="o_pwd[' + i + ']" value="1"><label class="form-check-label small" for="op' + i + '">PWD</label></div>'
            + '<div class="form-check"><input class="form-check-input" type="checkbox" id="og' + i + '" name="o_pregnant[' + i + ']" value="1"><label class="form-check-label small" for="og' + i + '">Pregnant</label></div></div>';
        row.querySelector('[name^="o_name"]').value = p.name || '';
        row.querySelector('[name^="o_sex"]').value = p.sex || '';
        row.querySelector('[name^="o_age"]').value = p.age || '';
        row.querySelector('[name^="o_pwd"]').checked = !!p.pwd;
        row.querySelector('[name^="o_pregnant"]').checked = !!p.pregnant;
        rows.appendChild(row);
    }
    function openOutsiders(v) {
        v = v || {};
        rows.textContent = '';
        n = 0;
        var f = open('outsidersForm', 'outsidersModal', 'arrived_on', v);
        (v.persons && v.persons.length ? v.persons : [{}, {}, {}]).forEach(addPerson);
        return f;
    }
    document.getElementById('addOutsider').addEventListener('click', function () { addPerson(); rows.lastChild.querySelector('input').focus(); });

    // Damage: houses are chosen by household or resident; persons by resident or evacuee.
    var df = document.getElementById('damageForm');
    function syncDamage() {
        var house = ['Totally damaged house', 'Partially damaged house'].indexOf(df.elements.kind.value) !== -1;
        document.getElementById('whoLabel').textContent = house ? 'Whose house' : 'Who';
        df.querySelectorAll('optgroup[data-for]').forEach(function (g) { g.hidden = g.dataset.for !== (house ? 'house' : 'person'); g.disabled = g.hidden; });
        if (df.elements.who.selectedOptions[0] && df.elements.who.selectedOptions[0].parentNode.disabled) df.elements.who.value = '';
        var typed = df.elements.who.value === 'x';
        document.getElementById('nameField').hidden = !typed;
        df.elements.name.required = typed;
    }
    df.elements.kind.addEventListener('change', syncDamage);
    df.elements.who.addEventListener('change', syncDamage);

    document.querySelectorAll('.modal').forEach(function (el) {
        el.addEventListener('hidden.bs.modal', function () { var a = el.querySelector('.modal-body > .alert'); if (a) a.remove(); });
    });
    document.addEventListener('click', function (ev) {
        var b = ev.target.closest('button');
        if (!b) return;
        if (b.classList.contains('js-checkin')) open('checkinForm', 'checkinModal', 'arrived_on');
        if (b.classList.contains('js-outsiders')) openOutsiders();
        if (b.classList.contains('js-relief')) { open('reliefForm', 'reliefModal', 'given_on'); document.getElementById('againBox').hidden = true; }
        if (b.classList.contains('js-damage')) { open('damageForm', 'damageModal', 'recorded_on'); syncDamage(); }
        if (b.classList.contains('js-home')) {
            var f = document.getElementById('homeForm');
            f.elements.family.value = b.dataset.family;
            document.getElementById('homeText').textContent = 'Mark everyone in ' + b.dataset.name + ' who is still in the center as gone home.';
            modal('homeModal').show();
        }
    });
<?php if ($reopen && $reopen['form'] === 'checkin') { ?>
    open('checkinForm', 'checkinModal', 'arrived_on', <?php echo json_encode($reopen, $jsonFlags); ?>);
<?php } elseif ($reopen && $reopen['form'] === 'outsiders') { ?>
    openOutsiders(<?php echo json_encode($reopen, $jsonFlags); ?>);
<?php } elseif ($reopen && $reopen['form'] === 'relief') { ?>
    open('reliefForm', 'reliefModal', 'given_on', <?php echo json_encode($reopen, $jsonFlags); ?>);
    document.getElementById('againBox').hidden = <?php echo empty($reopen['again_needed']) ? 'true' : 'false'; ?>;
<?php } elseif ($reopen && $reopen['form'] === 'damage') { ?>
    open('damageForm', 'damageModal', 'recorded_on', <?php echo json_encode($reopen, $jsonFlags); ?>);
    syncDamage();
<?php } ?>
})();
</script>
<?php } ?>
</body>
</html>
