<?php
// Disaster events (typhoon, flood, fire, ...): add, edit, end, delete. Each event
// opens into its evacuees, relief and report (event.php).
require __DIR__ . '/lib.php';

$self = 'events.php';
$canEdit = drr_can_edit();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$canEdit || !app_token_ok()) {
        app_redirect($self, false, $canEdit ? 'The page expired. Please try again.' : 'You can view events but not change them.');
    }
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);
    if ($action === 'delete') {
        $row = one_row($db, 'SELECT name, (SELECT COUNT(*) FROM drr_evacuee WHERE event_id = e.event_id) + (SELECT COUNT(*) FROM drr_outsider WHERE event_id = e.event_id) + (SELECT COUNT(*) FROM drr_relief WHERE event_id = e.event_id) + (SELECT COUNT(*) FROM drr_damage WHERE event_id = e.event_id) AS n FROM drr_event e WHERE event_id = ?', 'i', $id);
        if ($row && (int) $row['n'] > 0) {
            app_redirect($self, false, "{$row['name']} has evacuees, relief or damage on record, so it cannot be deleted.");
        }
        if ($row) {
            run($db, 'DELETE FROM drr_event WHERE event_id = ?', 'i', $id);
        }
        app_redirect($self, true, $row ? "Deleted {$row['name']}." : '');
    }
    if ($action === 'save') {
        $old = ['form' => 'event'] + array_map('strval', array_intersect_key($_POST, array_flip(['id', 'name', 'kind', 'started_on', 'ended_on', 'notes'])));
        $name = clean_name($_POST['name'] ?? '');
        $kind = (string) ($_POST['kind'] ?? '');
        $start = drr_past_date((string) ($_POST['started_on'] ?? ''));
        $endRaw = (string) ($_POST['ended_on'] ?? '');
        $end = $endRaw === '' ? null : drr_past_date($endRaw);
        $notes = trim((string) ($_POST['notes'] ?? ''));
        if ($name === '' || strlen($name) > 120) {
            app_redirect($self, false, 'Enter the name of the event, for example Typhoon Kristine.', $old);
        }
        if (!in_array($kind, DRR_EVENT_KINDS, true)) {
            app_redirect($self, false, 'Choose the type of event.', $old);
        }
        if (!$start) {
            app_redirect($self, false, 'Enter the date it started (today or earlier).', $old);
        }
        if ($endRaw !== '' && (!$end || $end < $start)) {
            app_redirect($self, false, 'The end date must be on or after the start, and not after today.', $old);
        }
        if (strlen($notes) > 5000) {
            app_redirect($self, false, 'The notes are too long.', $old);
        }
        if ($id) {
            run($db, 'UPDATE drr_event SET name = ?, kind = ?, started_on = ?, ended_on = ?, notes = ? WHERE event_id = ?', 'sssssi', $name, $kind, $start, $end, $notes, $id);
        } else {
            run($db, 'INSERT INTO drr_event (name, kind, started_on, ended_on, notes) VALUES (?, ?, ?, ?, ?)', 'sssss', $name, $kind, $start, $end, $notes);
            $id = (int) $db->insert_id;
        }
        // An event that has ended sends home everyone still in a center.
        if ($end) {
            run($db, 'UPDATE drr_evacuee SET left_on = GREATEST(arrived_on, ?) WHERE event_id = ? AND left_on IS NULL', 'si', $end, $id);
            run($db, 'UPDATE drr_outsider SET left_on = GREATEST(arrived_on, ?) WHERE event_id = ? AND left_on IS NULL', 'si', $end, $id);
        }
        app_redirect($self, true, "Saved $name." . ($end ? ' It is marked as ended; anyone still in a center was marked as gone home.' : ''));
    }
    app_redirect($self, false, '');
}

$flash = app_take_flash();
$reopen = ($flash && !$flash[0] && $flash[2]) ? $flash[2] : null;
$events = all_rows($db, "SELECT e.*,
        (SELECT COUNT(*) FROM drr_evacuee v WHERE v.event_id = e.event_id) + (SELECT COUNT(*) FROM drr_outsider o WHERE o.event_id = e.event_id) AS persons,
        (SELECT COUNT(DISTINCT COALESCE(CONCAT('h', v.household_id), CONCAT('r', v.res_ID))) FROM drr_evacuee v WHERE v.event_id = e.event_id)
          + (SELECT COUNT(DISTINCT o.family) FROM drr_outsider o WHERE o.event_id = e.event_id) AS families,
        (SELECT COUNT(*) FROM drr_evacuee v WHERE v.event_id = e.event_id AND v.left_on IS NULL) + (SELECT COUNT(*) FROM drr_outsider o WHERE o.event_id = e.event_id AND o.left_on IS NULL) AS now,
        (SELECT COUNT(DISTINCT COALESCE(CONCAT('o', r.outsider_family), CONCAT('h', r.household_id), CONCAT('r', r.res_ID))) FROM drr_relief r WHERE r.event_id = e.event_id) AS served,
        (SELECT COUNT(*) FROM drr_damage d WHERE d.event_id = e.event_id) AS damage
    FROM drr_event e ORDER BY e.ended_on IS NULL DESC, e.started_on DESC, e.event_id DESC");
$hasCenters = (bool) one_row($db, 'SELECT 1 FROM drr_center LIMIT 1');
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo app_head('Disaster events'); ?>
</head>
<body>
    <?php echo app_alert($flash); ?>
<?php if (!$hasCenters) { ?>
    <div class="alert alert-warning" role="status">No evacuation centers are set up yet, so no one can be checked in. <a href="centers.php">Add the centers</a> first.</div>
<?php } ?>
<?php
    echo ui_actions($canEdit ? '<button class="btn btn-primary js-event" type="button"><i class="bi bi-plus-lg" aria-hidden="true"></i> Add event</button>' : '');
    echo ui_stats([
        ['label' => 'Events', 'value' => count($events), 'icon' => 'cloud-lightning-rain-fill', 'tone' => 'ink'],
        ['label' => 'Ongoing', 'value' => count(array_filter($events, function ($e) { return $e['ended_on'] === null; })), 'icon' => 'exclamation-octagon-fill', 'tone' => 'red'],
        ['label' => 'In evacuation centers now', 'value' => array_sum(array_column($events, 'now')), 'icon' => 'house-heart-fill', 'tone' => 'amber'],
        ['label' => 'Families given relief', 'value' => array_sum(array_column($events, 'served')), 'icon' => 'box2-heart-fill', 'tone' => 'green'],
    ]);
    echo ui_toolbar('events', '', 'disaster-events', 'Search events');
?>
<?php if (!$events) { ?>
        <div class="list-empty">No events yet. When a typhoon, flood or fire hits the barangay, add it here, then check evacuees into the centers and record the relief given.</div>
<?php } else { ?>
        <div class="table-responsive">
            <table class="table list-rows" data-list="events" id="events">
                <thead><tr><th>Event</th><th>Dates</th><th>Evacuated</th><th>In centers now</th><th>Families given relief</th><th>Status</th><th data-no-export><span class="visually-hidden">Action</span></th></tr></thead>
                <tbody>
<?php foreach ($events as $ev) {
        $ongoing = $ev['ended_on'] === null;
        $data = ['id' => (string) $ev['event_id'], 'name' => $ev['name'], 'kind' => $ev['kind'], 'started_on' => $ev['started_on'], 'ended_on' => (string) $ev['ended_on'], 'notes' => $ev['notes']]; ?>
                    <tr>
                        <td><div class="row-name"><span class="row-icon" aria-hidden="true"><i class="bi bi-cloud-lightning-rain-fill"></i></span><div><a class="row-title" href="event.php?id=<?php echo (int) $ev['event_id']; ?>"><?php echo e($ev['name']); ?></a><div class="row-sub"><?php echo e($ev['kind']); ?></div></div></div></td>
                        <td class="text-nowrap"><?php echo e(drr_date($ev['started_on'])); ?><?php echo $ongoing ? '' : ' to ' . e(drr_date($ev['ended_on'])); ?></td>
                        <td class="text-nowrap"><?php echo (int) $ev['families']; ?> <?php echo (int) $ev['families'] === 1 ? 'family' : 'families'; ?>, <?php echo (int) $ev['persons']; ?> <?php echo (int) $ev['persons'] === 1 ? 'person' : 'persons'; ?></td>
                        <td><?php echo (int) $ev['now']; ?></td>
                        <td><?php echo (int) $ev['served']; ?></td>
                        <td><span class="badge <?php echo $ongoing ? 'text-bg-danger' : 'text-bg-secondary'; ?>"><?php echo $ongoing ? 'Ongoing' : 'Ended'; ?></span></td>
                        <td class="row-actions">
                            <a class="btn btn-sm btn-primary" href="event.php?id=<?php echo (int) $ev['event_id']; ?>">View</a>
<?php if ($canEdit) { ?>
                            <div class="btn-group">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="More for <?php echo e($ev['name']); ?>"><i class="bi bi-three-dots" aria-hidden="true"></i></button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><button class="dropdown-item js-event" type="button" data-row="<?php echo e(json_encode($data)); ?>"><?php echo $ongoing ? 'Edit or end' : 'Edit'; ?></button></li>
<?php if (!(int) $ev['persons'] && !(int) $ev['served'] && !(int) $ev['damage']) { ?>
                                    <li><button class="dropdown-item text-danger js-delete" type="button" data-id="<?php echo (int) $ev['event_id']; ?>" data-name="<?php echo e($ev['name']); ?>">Delete</button></li>
<?php } ?>
                                </ul>
                            </div>
<?php } ?>
                        </td>
                    </tr>
<?php } ?>
                </tbody>
            </table>
        </div>
        <?php echo ui_pager('events'); ?>
<?php } ?>

<?php if ($canEdit) { ?>
    <div class="modal fade" id="eventModal" tabindex="-1" aria-labelledby="eventTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="eventForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="eventTitle">Add event</h2>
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
                        <div class="col-sm-7"><label class="form-label required" for="e_name">Name</label><input class="form-control" id="e_name" name="name" maxlength="120" required placeholder="Typhoon Kristine"></div>
                        <div class="col-sm-5">
                            <label class="form-label required" for="e_kind">Type</label>
                            <select class="form-select" id="e_kind" name="kind" required>
<?php foreach (DRR_EVENT_KINDS as $k) { ?>
                                <option><?php echo e($k); ?></option>
<?php } ?>
                            </select>
                        </div>
                        <div class="col-sm-6"><label class="form-label required" for="e_start">Started</label><input class="form-control" type="date" id="e_start" name="started_on" max="<?php echo date('Y-m-d'); ?>" required></div>
                        <div class="col-sm-6"><label class="form-label" for="e_end">Ended</label><input class="form-control" type="date" id="e_end" name="ended_on" max="<?php echo date('Y-m-d'); ?>"><div class="form-text">Leave empty while it is ongoing. Ending it marks everyone still in a center as gone home.</div></div>
                        <div class="col-12"><label class="form-label" for="e_notes">Notes</label><textarea class="form-control" id="e_notes" name="notes" rows="3" maxlength="5000" placeholder="Signal number, areas hit, damage"></textarea></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="confirmForm">
                <div class="modal-header"><h2 class="modal-title h5" id="confirmTitle">Delete event</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                <div class="modal-body">
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id">
                    <p class="mb-0" id="confirmText"></p>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-danger">Delete</button></div>
            </form>
        </div>
    </div>
<?php } ?>
<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<?php if ($canEdit) { ?>
<script>
(function () {
    var ef = document.getElementById('eventForm');
    var modal = function (id) { return bootstrap.Modal.getOrCreateInstance(document.getElementById(id)); };
    function openEvent(v) {
        var d = Object.assign({ id: '0', name: '', kind: 'Typhoon', started_on: '<?php echo date('Y-m-d'); ?>', ended_on: '', notes: '' }, v);
        ['id', 'name', 'kind', 'started_on', 'ended_on', 'notes'].forEach(function (k) { ef.elements[k].value = d[k]; });
        document.getElementById('eventTitle').textContent = d.id !== '0' ? 'Edit ' + d.name : 'Add event';
        modal('eventModal').show();
    }
    document.getElementById('eventModal').addEventListener('hidden.bs.modal', function () { var a = ef.querySelector('.modal-body > .alert'); if (a) a.remove(); });
    document.addEventListener('click', function (ev) {
        var b = ev.target.closest('button');
        if (!b) return;
        if (b.classList.contains('js-event')) openEvent(JSON.parse(b.dataset.row || '{}'));
        if (b.classList.contains('js-delete')) {
            document.getElementById('confirmForm').elements.id.value = b.dataset.id;
            document.getElementById('confirmText').textContent = 'Delete ' + b.dataset.name + '? Nothing has been recorded for it yet.';
            modal('confirmModal').show();
        }
    });
<?php if ($reopen) { ?>
    openEvent(<?php echo json_encode($reopen, $jsonFlags); ?>);
<?php } ?>
})();
</script>
<?php } ?>
</body>
</html>
