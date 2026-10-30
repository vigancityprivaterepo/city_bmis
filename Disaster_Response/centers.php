<?php
// Evacuation centers: name, location, capacity, contact person. Add/edit/delete in popups.
require __DIR__ . '/lib.php';

$self = 'centers.php';
$canEdit = drr_can_edit();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$canEdit || !app_token_ok()) {
        app_redirect($self, false, $canEdit ? 'The page expired. Please try again.' : 'You can view the centers but not change them.');
    }
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);
    if ($action === 'delete') {
        $row = one_row($db, 'SELECT name FROM drr_center WHERE center_id = ?', 'i', $id);
        $used = (int) one_row($db, 'SELECT (SELECT COUNT(*) FROM drr_evacuee WHERE center_id = ?) + (SELECT COUNT(*) FROM drr_outsider WHERE center_id = ?) AS n', 'ii', $id, $id)['n'];
        if ($row && $used) {
            app_redirect($self, false, "{$row['name']} has evacuees on record ($used), so it cannot be deleted.");
        }
        if ($row) {
            run($db, 'DELETE FROM drr_center WHERE center_id = ?', 'i', $id);
        }
        app_redirect($self, true, $row ? "Deleted {$row['name']}." : '');
    }
    if ($action === 'save') {
        $old = ['form' => 'center'] + array_map('strval', array_intersect_key($_POST, array_flip(['id', 'name', 'location', 'capacity', 'contact'])));
        $name = clean_name($_POST['name'] ?? '');
        $location = clean_name($_POST['location'] ?? '');
        $contact = clean_name($_POST['contact'] ?? '');
        $capacity = trim((string) ($_POST['capacity'] ?? ''));
        if ($name === '' || strlen($name) > 120) {
            app_redirect($self, false, 'Enter the name of the center, for example Barangay Hall or the elementary school.', $old);
        }
        if (!preg_match('/^\d{1,5}$/', $capacity) || (int) $capacity < 1) {
            app_redirect($self, false, 'Enter how many persons the center can hold, for example 150.', $old);
        }
        if (strlen($location) > 255 || strlen($contact) > 150) {
            app_redirect($self, false, 'The location or contact is too long.', $old);
        }
        if (one_row($db, 'SELECT 1 FROM drr_center WHERE name = ? AND center_id <> ?', 'si', $name, $id)) {
            app_redirect($self, false, "There is already a center named $name.", $old);
        }
        $cap = (int) $capacity;
        if ($id) {
            run($db, 'UPDATE drr_center SET name = ?, location = ?, capacity = ?, contact = ? WHERE center_id = ?', 'ssisi', $name, $location, $cap, $contact, $id);
        } else {
            run($db, 'INSERT INTO drr_center (name, location, capacity, contact) VALUES (?, ?, ?, ?)', 'ssis', $name, $location, $cap, $contact);
        }
        app_redirect($self, true, "Saved $name.");
    }
    app_redirect($self, false, '');
}

$flash = app_take_flash();
$reopen = ($flash && !$flash[0] && $flash[2]) ? $flash[2] : null;
// Persons in each center right now (any ongoing event).
$centers = all_rows($db, 'SELECT c.*, (SELECT COUNT(*) FROM drr_evacuee v WHERE v.center_id = c.center_id AND v.left_on IS NULL)
                                   + (SELECT COUNT(*) FROM drr_outsider o WHERE o.center_id = c.center_id AND o.left_on IS NULL) AS now,
                                 (SELECT COUNT(*) FROM drr_evacuee v WHERE v.center_id = c.center_id) + (SELECT COUNT(*) FROM drr_outsider o WHERE o.center_id = c.center_id) AS used
                          FROM drr_center c ORDER BY c.name');
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo app_head('Evacuation centers'); ?>
</head>
<body>
    <?php echo app_alert($flash); ?>
<?php
    $capacity = array_sum(array_column($centers, 'capacity'));
    $now = array_sum(array_column($centers, 'now'));
    echo ui_actions($canEdit ? '<button class="btn btn-primary js-center" type="button"><i class="bi bi-plus-lg" aria-hidden="true"></i> Add center</button>' : '');
    echo ui_stats([
        ['label' => 'Evacuation centers', 'value' => count($centers), 'icon' => 'house-heart-fill', 'tone' => 'ink'],
        ['label' => 'Total capacity (persons)', 'value' => number_format($capacity), 'icon' => 'people-fill', 'tone' => 'green'],
        ['label' => 'In the centers now', 'value' => $now, 'icon' => 'person-walking', 'tone' => $now ? 'amber' : 'teal'],
        ['label' => 'Centers full', 'value' => count(array_filter($centers, function ($c) { return (int) $c['now'] && (int) $c['now'] >= (int) $c['capacity']; })), 'icon' => 'exclamation-triangle-fill', 'tone' => 'red'],
    ]);
    echo ui_toolbar('centers', '', 'evacuation-centers', 'Search centers');
?>
<?php if (!$centers) { ?>
        <div class="list-empty">No evacuation centers yet. Add each place residents can be brought to, with how many persons it holds, before the next typhoon season.</div>
<?php } else { ?>
        <div class="table-responsive">
            <table class="table list-rows" data-list="centers" id="centers">
                <thead><tr><th>Center</th><th>Contact person</th><th>Capacity</th><th>There now</th><?php echo $canEdit ? '<th data-no-export><span class="visually-hidden">Action</span></th>' : ''; ?></tr></thead>
                <tbody>
<?php foreach ($centers as $c) {
        $full = (int) $c['now'] >= (int) $c['capacity']; ?>
                    <tr>
                        <td><div class="row-name"><span class="row-icon" aria-hidden="true"><i class="bi bi-house-heart-fill"></i></span><div><div class="row-title"><?php echo e($c['name']); ?></div><?php echo $c['location'] !== '' ? '<div class="row-sub">' . e($c['location']) . '</div>' : ''; ?></div></div></td>
                        <td><?php echo $c['contact'] !== '' ? e($c['contact']) : '<span class="text-secondary">none</span>'; ?></td>
                        <td><?php echo number_format((int) $c['capacity']); ?> persons</td>
                        <td class="<?php echo $full && (int) $c['now'] ? ' text-danger fw-semibold' : ''; ?>"><?php echo (int) $c['now']; ?><?php echo $full && (int) $c['now'] ? ' (full)' : ''; ?></td>
<?php if ($canEdit) { ?>
                        <td class="row-actions">
                            <div class="btn-group">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Actions for <?php echo e($c['name']); ?>"><i class="bi bi-three-dots" aria-hidden="true"></i></button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><button class="dropdown-item js-center" type="button" data-row="<?php echo e(json_encode(['id' => (string) $c['center_id'], 'name' => $c['name'], 'location' => $c['location'], 'capacity' => (string) $c['capacity'], 'contact' => $c['contact']])); ?>">Edit</button></li>
                                    <li><button class="dropdown-item text-danger js-delete" type="button" data-id="<?php echo (int) $c['center_id']; ?>" data-name="<?php echo e($c['name']); ?>"<?php echo (int) $c['used'] ? ' disabled title="Has evacuees on record"' : ''; ?>>Delete</button></li>
                                </ul>
                            </div>
                        </td>
<?php } ?>
                    </tr>
<?php } ?>
                </tbody>
            </table>
        </div>
        <?php echo ui_pager('centers'); ?>
<?php } ?>

<?php if ($canEdit) { ?>
    <div class="modal fade" id="centerModal" tabindex="-1" aria-labelledby="centerTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="centerForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="centerTitle">Add center</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
<?php if ($reopen) { ?>
                    <div class="alert alert-danger" role="alert"><?php echo e($flash[1]); ?></div>
<?php } ?>
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="id" value="0">
                    <div class="mb-3"><label class="form-label required" for="c_name">Name</label><input class="form-control" id="c_name" name="name" maxlength="120" required placeholder="Barangay Hall"></div>
                    <div class="mb-3"><label class="form-label" for="c_location">Location</label><input class="form-control" id="c_location" name="location" maxlength="255" placeholder="Street or landmark"></div>
                    <div class="row g-3">
                        <div class="col-sm-5"><label class="form-label required" for="c_capacity">Capacity (persons)</label><input class="form-control" type="number" id="c_capacity" name="capacity" min="1" max="99999" required></div>
                        <div class="col-sm-7"><label class="form-label" for="c_contact">Contact person</label><input class="form-control" id="c_contact" name="contact" maxlength="150" placeholder="Name and mobile number"></div>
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
                <div class="modal-header"><h2 class="modal-title h5" id="confirmTitle">Delete center</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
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
    var cf = document.getElementById('centerForm');
    var modal = function (id) { return bootstrap.Modal.getOrCreateInstance(document.getElementById(id)); };
    function openCenter(v) {
        var d = Object.assign({ id: '0', name: '', location: '', capacity: '', contact: '' }, v);
        ['id', 'name', 'location', 'capacity', 'contact'].forEach(function (k) { cf.elements[k].value = d[k]; });
        document.getElementById('centerTitle').textContent = d.id !== '0' ? 'Edit center' : 'Add center';
        modal('centerModal').show();
    }
    document.getElementById('centerModal').addEventListener('hidden.bs.modal', function () { var a = cf.querySelector('.modal-body > .alert'); if (a) a.remove(); });
    document.addEventListener('click', function (ev) {
        var b = ev.target.closest('button');
        if (!b) return;
        if (b.classList.contains('js-center')) openCenter(JSON.parse(b.dataset.row || '{}'));
        if (b.classList.contains('js-delete')) {
            document.getElementById('confirmForm').elements.id.value = b.dataset.id;
            document.getElementById('confirmText').textContent = 'Delete ' + b.dataset.name + ' from the list of evacuation centers?';
            modal('confirmModal').show();
        }
    });
<?php if ($reopen) { ?>
    openCenter(<?php echo json_encode($reopen, $jsonFlags); ?>);
<?php } ?>
})();
</script>
<?php } ?>
</body>
</html>
