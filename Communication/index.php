<?php
// Announcements: notices posted for the residents or for a group of officials, with a
// category and an optional picture. The Secretary and the Captain post, edit and delete
// them and keep the categories; everyone else with the module reads them.
// (Sending announcements by SMS was removed: the gateway and its table were broken.)
require_once __DIR__ . '/../layout/app.php';
app_require_module('announcements');

$self = 'index.php';
$canEdit = in_array($_SESSION['position'] ?? '', ['Barangay Secretary', 'Barangay Captain'], true);

$categories = array_column(all_rows($db, 'SELECT category FROM sms_category WHERE category IS NOT NULL AND category <> "" ORDER BY category'), 'category');
// Who an announcement is for: the residents, or one group of officials (as before).
$audiences = ['Residents'];
foreach (all_rows($db, 'SELECT position_Name FROM ref_position WHERE position_ID <> 1 ORDER BY position_ID') as $p) {
    $audiences[] = $p['position_Name'];
}

// The picture, if any: a real JPEG, PNG, GIF or WebP stored under a random name in image/
// (that folder refuses to run scripts). Returns the stored path, '' for none, or null on error.
function announce_picture() {
    $file = $_FILES['image'] ?? null;
    if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return '';
    }
    $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif', IMAGETYPE_WEBP => 'webp'];
    $info = ($file['error'] === UPLOAD_ERR_OK && is_uploaded_file($file['tmp_name'])) ? @getimagesize($file['tmp_name']) : false;
    if (!$info || !isset($types[$info[2]]) || $file['size'] > 5 * 1024 * 1024) {
        return null;
    }
    $path = 'image/' . bin2hex(random_bytes(12)) . '.' . $types[$info[2]];
    return move_uploaded_file($file['tmp_name'], __DIR__ . '/' . $path) ? $path : null;
}

// Older rows store "image/" for no picture.
function announce_has_picture($path) {
    return preg_match('#^image/[A-Za-z0-9_.-]+\.(jpe?g|png|gif|webp)$#i', (string) $path) && is_file(__DIR__ . '/' . $path);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$canEdit) {
        app_redirect($self, false, 'Only the Secretary and the Captain can change announcements.');
    }
    if (!app_token_ok()) {
        app_redirect($self, false, 'The page expired. Please try again.');
    }
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    if ($action === 'save') {
        $category = trim((string) ($_POST['category'] ?? ''));
        $audience = trim((string) ($_POST['receiver'] ?? ''));
        $text = trim((string) ($_POST['statement'] ?? ''));
        $old = ['form' => 'save', 'id' => (string) $id, 'category' => $category, 'receiver' => $audience, 'statement' => $text];
        if (!in_array($category, $categories, true)) {
            app_redirect($self, false, 'Choose a category.', $old);
        }
        if (!in_array($audience, $audiences, true)) {
            app_redirect($self, false, 'Choose who the announcement is for.', $old);
        }
        if ($text === '' || mb_strlen($text) > 1000) {
            app_redirect($self, false, 'Write the announcement (up to 1,000 characters).', $old);
        }
        $picture = announce_picture();
        if ($picture === null) {
            app_redirect($self, false, 'The picture must be a JPEG, PNG, GIF or WebP image of at most 5 MB.', $old);
        }
        if ($id > 0) {
            if ($picture !== '') {
                run($db, 'UPDATE announce SET category = ?, announcement = ?, receiver = ?, image = ? WHERE announceId = ?', 'ssssi', $category, $text, $audience, $picture, $id);
            } else {
                run($db, 'UPDATE announce SET category = ?, announcement = ?, receiver = ? WHERE announceId = ?', 'sssi', $category, $text, $audience, $id);
            }
            app_redirect($self, true, 'Saved the announcement.');
        }
        run($db, 'INSERT INTO announce (category, announcement, image, receiver, date) VALUES (?, ?, ?, ?, NOW())', 'ssss', $category, $text, $picture, $audience);
        app_redirect($self, true, 'Posted the announcement for ' . $audience . '.');
    }

    if ($action === 'delete') {
        run($db, 'DELETE FROM announce WHERE announceId = ?', 'i', $id);
        app_redirect($self, true, 'Deleted the announcement.');
    }

    // Categories
    $name = clean_name($_POST['name'] ?? '');
    if ($action === 'category_add' || $action === 'category_rename') {
        $old = ['form' => 'categories'];
        if ($name === '' || mb_strlen($name) > 60) {
            app_redirect($self, false, 'Type a category name (up to 60 characters).', $old);
        }
        $same = one_row($db, 'SELECT id FROM sms_category WHERE LOWER(category) = LOWER(?)', 's', $name);
        if ($same && (int) $same['id'] !== $id) {
            app_redirect($self, false, "The category \"$name\" already exists.", $old);
        }
        if ($action === 'category_add') {
            run($db, 'INSERT INTO sms_category (category) VALUES (?)', 's', $name);
            app_redirect($self, true, "Added the category \"$name\".", $old + ['ok' => 1]);
        }
        $was = one_row($db, 'SELECT category FROM sms_category WHERE id = ?', 'i', $id);
        if (!$was) {
            app_redirect($self, false, 'That category no longer exists.', $old);
        }
        run($db, 'UPDATE sms_category SET category = ? WHERE id = ?', 'si', $name, $id);
        run($db, 'UPDATE announce SET category = ? WHERE category = ?', 'ss', $name, $was['category']);
        app_redirect($self, true, "Renamed \"{$was['category']}\" to \"$name\".", $old + ['ok' => 1]);
    }
    if ($action === 'category_delete') {
        $was = one_row($db, 'SELECT category FROM sms_category WHERE id = ?', 'i', $id);
        $used = $was ? one_row($db, 'SELECT COUNT(*) AS n FROM announce WHERE category = ?', 's', $was['category']) : null;
        if ($used && (int) $used['n'] > 0) {
            app_redirect($self, false, "\"{$was['category']}\" is used by " . (int) $used['n'] . ' announcement(s); rename it instead.', ['form' => 'categories']);
        }
        run($db, 'DELETE FROM sms_category WHERE id = ?', 'i', $id);
        app_redirect($self, true, $was ? "Deleted the category \"{$was['category']}\"." : 'Deleted.', ['form' => 'categories', 'ok' => 1]);
    }
    app_redirect($self, false, 'Unknown action.');
}

$flash = app_take_flash();
$reopen = ($flash && $flash[2]) ? $flash[2] : null;
$catRows = all_rows($db, 'SELECT c.id, c.category, (SELECT COUNT(*) FROM announce a WHERE a.category = c.category) AS used FROM sms_category c ORDER BY c.category');
$audience = $_GET['for'] ?? '';
$rows = all_rows($db, 'SELECT * FROM announce ' . ($audience !== '' ? 'WHERE receiver = ? ' : '') . 'ORDER BY date DESC, announceId DESC', ...($audience !== '' ? ['s', $audience] : []));
$counts = [];
foreach (all_rows($db, 'SELECT receiver, COUNT(*) AS n FROM announce GROUP BY receiver') as $c) {
    $counts[$c['receiver']] = (int) $c['n'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo app_head('Announcements'); ?>
</head>
<body>
    <?php echo app_alert($flash && $flash[2] && ($flash[2]['form'] ?? '') === 'categories' ? null : $flash); ?>
<?php
    if ($canEdit) {
        echo ui_actions('<button class="btn btn-outline-primary js-categories" type="button">Categories</button>'
            . '<button class="btn btn-primary js-add" type="button">Post announcement</button>');
    }
    $views = [['label' => 'Everyone', 'value' => array_sum($counts), 'href' => 'index.php', 'active' => $audience === '']];
    foreach ($counts as $who => $n) {
        $views[] = ['label' => 'For ' . $who, 'value' => $n, 'href' => 'index.php?for=' . rawurlencode($who), 'active' => $audience === $who];
    }
    echo ui_stats($views);
    echo ui_toolbar('announcements', '', 'announcements', 'Search announcements');
?>
<?php if (!$rows) { ?>
    <div class="list-empty">No announcements yet.<?php echo $canEdit ? ' Use Post announcement.' : ''; ?></div>
<?php } else { ?>
    <div class="table-responsive">
        <table class="table list-rows" data-list="announcements">
            <thead><tr><th>Date</th><th>Announcement</th><th>For</th><th data-no-export>Picture</th><?php if ($canEdit) { ?><th data-no-export><span class="visually-hidden">Action</span></th><?php } ?></tr></thead>
            <tbody>
<?php foreach ($rows as $r) {
        $data = ['id' => (string) $r['announceId'], 'category' => $r['category'], 'receiver' => $r['receiver'], 'statement' => $r['announcement']]; ?>
                <tr>
                    <td class="text-nowrap"><?php echo $r['date'] && $r['date'][0] !== '0' ? e(date('M j, Y g:i A', strtotime($r['date']))) : '<span class="text-secondary">&ndash;</span>'; ?></td>
                    <td><div class="row-title"><?php echo e($r['category']); ?></div><div style="white-space: pre-line; max-width: 42rem"><?php echo e($r['announcement']); ?></div></td>
                    <td><?php echo e($r['receiver']); ?></td>
                    <td><?php if (announce_has_picture($r['image'])) { ?><a href="<?php echo e($r['image']); ?>" target="_blank"><img src="<?php echo e($r['image']); ?>" alt="Picture for this announcement" style="width: 64px; height: 48px; object-fit: cover; border-radius: 4px"></a><?php } else { ?><span class="text-secondary">&ndash;</span><?php } ?></td>
<?php if ($canEdit) { ?>
                    <td class="row-actions">
                        <div class="btn-group">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Actions for this announcement"><i class="bi bi-three-dots" aria-hidden="true"></i></button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><button class="dropdown-item js-edit" type="button" data-announce="<?php echo e(json_encode($data)); ?>">Edit</button></li>
                                <li><button class="dropdown-item text-danger js-delete" type="button" data-id="<?php echo (int) $r['announceId']; ?>">Delete</button></li>
                            </ul>
                        </div>
                    </td>
<?php } ?>
                </tr>
<?php } ?>
            </tbody>
        </table>
    </div>
    <?php echo ui_pager('announcements'); ?>
<?php } ?>

<?php if ($canEdit) { ?>
    <div class="modal fade" id="postModal" tabindex="-1" aria-labelledby="postTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" enctype="multipart/form-data" class="modal-content" id="postForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="postTitle">Post announcement</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
<?php if ($reopen && ($reopen['form'] ?? '') === 'save') { ?>
                    <div class="alert alert-danger" role="alert"><?php echo e($flash[1]); ?></div>
<?php } ?>
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="id" value="">
                    <div class="row g-2 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label required" for="category">Category</label>
                            <select class="form-select" id="category" name="category" required>
                                <option value="">Choose…</option>
<?php foreach ($categories as $c) { ?>
                                <option><?php echo e($c); ?></option>
<?php } ?>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label required" for="receiver">For</label>
                            <select class="form-select" id="receiver" name="receiver" required>
                                <option value="">Choose…</option>
<?php foreach ($audiences as $a) { ?>
                                <option><?php echo e($a); ?></option>
<?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required" for="statement">Announcement</label>
                        <textarea class="form-control" id="statement" name="statement" rows="5" maxlength="1000" required></textarea>
                    </div>
                    <div>
                        <label class="form-label" for="image">Picture <span class="text-secondary fw-normal">(optional)</span></label>
                        <input class="form-control" type="file" id="image" name="image" accept="image/jpeg,image/png,image/gif,image/webp" aria-describedby="imageHelp">
                        <div class="form-text" id="imageHelp">JPEG, PNG, GIF or WebP, up to 5 MB.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="postSave">Post</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="deleteForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="deleteTitle">Delete announcement</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id">
                    <p class="mb-0">Delete this announcement? This cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="categoryModal" tabindex="-1" aria-labelledby="categoryTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="categoryTitle">Categories</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
<?php if ($reopen && ($reopen['form'] ?? '') === 'categories') { ?>
                    <div class="alert <?php echo $flash[0] ? 'alert-success' : 'alert-danger'; ?>" role="<?php echo $flash[0] ? 'status' : 'alert'; ?>"><?php echo e($flash[1]); ?></div>
<?php } ?>
                    <form method="post" action="<?php echo e($self); ?>" class="d-flex gap-2 mb-3">
                        <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                        <input type="hidden" name="action" value="category_add">
                        <label class="visually-hidden" for="newCategory">New category</label>
                        <input class="form-control" id="newCategory" name="name" maxlength="60" placeholder="New category" required>
                        <button class="btn btn-primary" type="submit">Add</button>
                    </form>
<?php if (!$catRows) { ?>
                    <p class="text-secondary mb-0">No categories yet.</p>
<?php } else { ?>
                    <ul class="list-group">
<?php foreach ($catRows as $c) { ?>
                        <li class="list-group-item">
                            <form method="post" action="<?php echo e($self); ?>" class="d-flex gap-2 align-items-center">
                                <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                                <input type="hidden" name="id" value="<?php echo (int) $c['id']; ?>">
                                <label class="visually-hidden" for="cat<?php echo (int) $c['id']; ?>">Category name</label>
                                <input class="form-control form-control-sm" id="cat<?php echo (int) $c['id']; ?>" name="name" maxlength="60" value="<?php echo e($c['category']); ?>" required>
                                <span class="small text-secondary text-nowrap"><?php echo (int) $c['used']; ?> used</span>
                                <button class="btn btn-sm btn-outline-primary" type="submit" name="action" value="category_rename">Rename</button>
<?php if ((int) $c['used'] === 0) { ?>
                                <button class="btn btn-sm btn-outline-danger" type="submit" name="action" value="category_delete" formnovalidate aria-label="Delete <?php echo e($c['category']); ?>"><i class="bi bi-trash" aria-hidden="true"></i></button>
<?php } ?>
                            </form>
                        </li>
<?php } ?>
                    </ul>
<?php } ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
<?php } ?>

<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<?php if ($canEdit) { ?>
<script>
(function () {
    var modal = function (id) { return bootstrap.Modal.getOrCreateInstance(document.getElementById(id)); };
    var f = document.getElementById('postForm').elements;
    function openPost(v) {
        var edit = !!v.id;
        f.id.value = v.id || '';
        f.category.value = v.category || '';
        f.receiver.value = v.receiver || '';
        f.statement.value = v.statement || '';
        f.image.value = '';
        document.getElementById('postTitle').textContent = edit ? 'Edit announcement' : 'Post announcement';
        document.getElementById('postSave').textContent = edit ? 'Save' : 'Post';
        document.getElementById('imageHelp').textContent = edit ? 'Choose a picture only to replace the current one. JPEG, PNG, GIF or WebP, up to 5 MB.' : 'JPEG, PNG, GIF or WebP, up to 5 MB.';
        modal('postModal').show();
    }
    var postEl = document.getElementById('postModal');
    postEl.addEventListener('shown.bs.modal', function () { f.category.focus(); });
    postEl.addEventListener('hidden.bs.modal', function () { var a = postEl.querySelector('.modal-body > .alert'); if (a) a.remove(); });
    document.getElementById('categoryModal').addEventListener('shown.bs.modal', function () { document.getElementById('newCategory').focus(); });
    document.getElementById('postForm').addEventListener('submit', function () { document.getElementById('postSave').disabled = true; });

    document.addEventListener('click', function (ev) {
        var b = ev.target.closest('button');
        if (!b) return;
        if (b.classList.contains('js-add')) openPost({});
        else if (b.classList.contains('js-edit')) openPost(JSON.parse(b.dataset.announce));
        else if (b.classList.contains('js-categories')) modal('categoryModal').show();
        else if (b.classList.contains('js-delete')) {
            document.getElementById('deleteForm').elements.id.value = b.dataset.id;
            modal('deleteModal').show();
        }
    });
<?php if ($reopen && ($reopen['form'] ?? '') === 'save' && !$flash[0]) { ?>
    openPost(<?php echo json_encode($reopen, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>);
<?php } elseif ($reopen && ($reopen['form'] ?? '') === 'categories') { ?>
    modal('categoryModal').show();
<?php } ?>
})();
</script>
<?php } ?>
</body>
</html>
