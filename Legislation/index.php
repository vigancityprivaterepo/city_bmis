<?php
// Ordinances and resolutions of the Sangguniang Barangay: list, search, add/edit/delete
// in popups (Secretary only), print. Sidebar sections: all, ordinances, resolutions.
require __DIR__ . '/lib.php';

$kind = isset(MEASURE_KINDS[$_GET['kind'] ?? '']) ? $_GET['kind'] : '';
$year = (int) ($_GET['y'] ?? 0);
$q = trim((string) ($_GET['q'] ?? ''));
$status = in_array($_GET['status'] ?? '', MEASURE_STATUSES, true) ? $_GET['status'] : '';
$query = array_filter(['kind' => $kind, 'y' => $year ?: '', 'q' => $q, 'status' => $status], 'strlen');
$self = 'index.php' . ($query ? '?' . http_build_query($query) : '');
$canEdit = sb_can_edit();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$canEdit) {
        app_redirect($self, false, 'Only the Barangay Secretary can change the record.');
    }
    if (!app_token_ok()) {
        app_redirect($self, false, 'The page expired. Please try again.');
    }
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    if ($action === 'delete') {
        $row = one_row($db, 'SELECT kind, number FROM sb_measure WHERE measure_id = ?', 'i', $id);
        if ($row) {
            run($db, 'DELETE FROM sb_measure WHERE measure_id = ?', 'i', $id);
        }
        app_redirect($self, true, $row ? "Deleted {$row['kind']} No. {$row['number']}." : '');
    }

    if ($action === 'save') {
        $old = ['form' => 'measure'] + array_map('strval', array_intersect_key($_POST, array_flip(['id', 'kind', 'number', 'title', 'summary', 'author', 'committee', 'session_id', 'status', 'date_approved'])));
        $mKind = MEASURE_KINDS[$_POST['kind'] ?? ''] ?? null;
        $number = trim((string) ($_POST['number'] ?? ''));
        $title = clean_name($_POST['title'] ?? '');
        $summary = trim((string) ($_POST['summary'] ?? ''));
        $author = clean_name($_POST['author'] ?? '');
        $committee = (string) ($_POST['committee'] ?? '');
        $sessionId = (int) ($_POST['session_id'] ?? 0);
        $status = (string) ($_POST['status'] ?? '');
        $approvedRaw = (string) ($_POST['date_approved'] ?? '');
        $approved = $approvedRaw === '' ? null : sb_past_date($approvedRaw);

        if (!$mKind) {
            app_redirect($self, false, 'Choose whether it is an ordinance or a resolution.', $old);
        }
        if (!preg_match('/^[A-Za-z0-9][A-Za-z0-9\-\/ .]{0,29}$/', $number)) {
            app_redirect($self, false, 'Enter the number, for example 2026-03.', $old);
        }
        if ($title === '' || strlen($title) > 255) {
            app_redirect($self, false, 'Enter the title (up to 255 characters).', $old);
        }
        if (strlen($summary) > 5000 || strlen($author) > 150) {
            app_redirect($self, false, 'The summary or author is too long.', $old);
        }
        if ($committee !== '' && !in_array($committee, bmis_committees(), true)) {
            app_redirect($self, false, 'Choose a committee from the list, or none.', $old);
        }
        if (!in_array($status, MEASURE_STATUSES, true)) {
            app_redirect($self, false, 'Choose the status.', $old);
        }
        if ($approvedRaw !== '' && $approved === null) {
            app_redirect($self, false, 'Enter the date approved (today or earlier).', $old);
        }
        if ($status !== 'Draft' && $approved === null) {
            app_redirect($self, false, "An $status measure needs the date it was approved.", $old);
        }
        if ($sessionId && !one_row($db, 'SELECT 1 FROM sb_session WHERE session_id = ?', 'i', $sessionId)) {
            app_redirect($self, false, 'That session no longer exists.', $old);
        }
        if (one_row($db, 'SELECT 1 FROM sb_measure WHERE kind = ? AND number = ? AND measure_id <> ?', 'ssi', $mKind, $number, $id)) {
            app_redirect($self, false, "$mKind No. $number is already in the record.", $old);
        }
        $session = $sessionId ?: null;
        if ($id) {
            run($db, 'UPDATE sb_measure SET kind = ?, number = ?, title = ?, summary = ?, author = ?, committee = ?, session_id = ?, status = ?, date_approved = ? WHERE measure_id = ?',
                'ssssssissi', $mKind, $number, $title, $summary, $author, $committee, $session, $status, $approved, $id);
            app_redirect($self, true, "Saved $mKind No. $number.");
        }
        run($db, 'INSERT INTO sb_measure (kind, number, title, summary, author, committee, session_id, status, date_approved) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            'ssssssiss', $mKind, $number, $title, $summary, $author, $committee, $session, $status, $approved);
        app_redirect($self, true, "Added $mKind No. $number.");
    }
    app_redirect($self, false, '');
}

$flash = app_take_flash();
$reopen = ($flash && !$flash[0] && $flash[2]) ? $flash[2] : null;

$where = ['1'];
$types = '';
$params = [];
if ($kind !== '') {
    $where[] = 'm.kind = ?';
    $types .= 's';
    $params[] = MEASURE_KINDS[$kind];
}
if ($year) {
    $where[] = 'YEAR(COALESCE(m.date_approved, m.created_at)) = ?';
    $types .= 'i';
    $params[] = $year;
}
// Counts per status for the cards (within the chosen kind and year, before the status filter).
$statusCounts = array_fill_keys(MEASURE_STATUSES, 0);
foreach (all_rows($db, 'SELECT m.status, COUNT(*) AS n FROM sb_measure m WHERE ' . implode(' AND ', $where) . ' GROUP BY m.status', $types, ...$params) as $r) {
    $statusCounts[$r['status']] = (int) $r['n'];
}
if ($status !== '') {
    $where[] = 'm.status = ?';
    $types .= 's';
    $params[] = $status;
}
if ($q !== '') {
    $where[] = '(m.title LIKE ? OR m.number LIKE ? OR m.author LIKE ? OR m.summary LIKE ?)';
    $like = '%' . $q . '%';
    $types .= 'ssss';
    array_push($params, $like, $like, $like, $like);
}
$measures = all_rows($db, 'SELECT m.*, s.session_date, s.kind AS session_kind FROM sb_measure m LEFT JOIN sb_session s ON s.session_id = m.session_id
                           WHERE ' . implode(' AND ', $where) . ' ORDER BY COALESCE(m.date_approved, m.created_at) DESC, m.measure_id DESC', $types, ...$params);
$years = array_column(all_rows($db, 'SELECT DISTINCT YEAR(COALESCE(date_approved, created_at)) AS y FROM sb_measure ORDER BY y DESC'), 'y');
$sessions = all_rows($db, 'SELECT session_id, session_date, kind FROM sb_session ORDER BY session_date DESC');
$authors = array_keys(sb_members($db));
$nextNumbers = [];
foreach (MEASURE_KINDS as $key => $label) {
    $nextNumbers[$key] = sb_next_number($db, $label, (int) date('Y'));
}
$heading = $kind !== '' ? MEASURE_KINDS[$kind] . 's' : 'Ordinances and resolutions';
$stamp = ['Draft' => 'text-bg-secondary', 'Approved' => 'text-bg-success', 'Amended' => 'text-bg-warning', 'Repealed' => 'text-bg-danger'];
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo app_head('Ordinances & Resolutions'); ?>
</head>
<body>
    <?php echo app_alert($flash); ?>
<?php
    $base = array_filter(['kind' => $kind, 'y' => $year ?: ''], 'strlen');
    $href = function (array $extra) use ($base) { $q = array_filter($extra + $base, 'strlen'); return 'index.php' . ($q ? '?' . http_build_query($q) : ''); };
    echo ui_actions('<a class="btn btn-outline-primary" target="_blank" href="print.php' . ($query ? '?' . e(http_build_query($query)) : '') . '"><i class="bi bi-printer" aria-hidden="true"></i> Print list</a>'
        . ($canEdit ? '<button class="btn btn-primary js-measure" type="button" data-row="' . e(json_encode(['kind' => $kind ?: 'ordinance'])) . '"><i class="bi bi-plus-lg" aria-hidden="true"></i> Add ' . ($kind !== '' ? strtolower(MEASURE_KINDS[$kind]) : 'measure') . '</button>' : ''));
    echo ui_stats([
        ['label' => $kind !== '' ? MEASURE_KINDS[$kind] . 's' : 'All measures', 'value' => array_sum($statusCounts), 'icon' => 'journal-text', 'tone' => 'ink', 'href' => $href([]), 'active' => $status === ''],
        ['label' => 'Approved', 'value' => $statusCounts['Approved'], 'icon' => 'patch-check-fill', 'tone' => 'green', 'href' => $href(['status' => 'Approved']), 'active' => $status === 'Approved'],
        ['label' => 'Draft', 'value' => $statusCounts['Draft'], 'icon' => 'pencil-square', 'tone' => 'amber', 'href' => $href(['status' => 'Draft']), 'active' => $status === 'Draft'],
        ['label' => 'Amended or repealed', 'value' => $statusCounts['Amended'] + $statusCounts['Repealed'], 'icon' => 'arrow-repeat', 'tone' => 'red', 'href' => $href(['status' => 'Repealed']), 'active' => in_array($status, ['Amended', 'Repealed'], true)],
    ]);
    $filter = '<form method="get" class="d-flex flex-wrap align-items-end gap-2">'
        . ($kind !== '' ? '<input type="hidden" name="kind" value="' . e($kind) . '">' : '')
        . '<div><label class="form-label" for="y">Year</label><select class="form-select" id="y" name="y"><option value="">All years</option>';
    foreach ($years as $yy) {
        $filter .= '<option value="' . (int) $yy . '"' . ((int) $yy === $year ? ' selected' : '') . '>' . (int) $yy . '</option>';
    }
    $filter .= '</select></div><div><label class="form-label" for="st">Status</label><select class="form-select" id="st" name="status"><option value="">Any status</option>';
    foreach (MEASURE_STATUSES as $st) {
        $filter .= '<option' . ($st === $status ? ' selected' : '') . '>' . $st . '</option>';
    }
    $filter .= '</select></div><button class="btn btn-primary" type="submit">Apply</button>' . ($year || $status !== '' ? '<a class="btn btn-link" href="index.php' . ($kind !== '' ? '?kind=' . $kind : '') . '">Clear</a>' : '') . '</form>';
    echo ui_toolbar('measures', $filter, 'measures', 'Search title, number, author', (bool) $year);
?>
<?php if (!$measures) { ?>
    <div class="list-empty"><?php echo $q !== '' || $year || $status !== '' ? 'Nothing matches.' : ($canEdit ? 'No measures recorded yet. Add each ordinance and resolution as the council approves it, starting with this year\'s.' : 'No measures recorded yet. The Barangay Secretary adds them as the council approves them.'); ?></div>
<?php } else { ?>
    <div class="table-responsive">
        <table class="table list-rows" data-list="measures" id="measures">
            <thead><tr><th>Measure</th><th>Author</th><th>Committee</th><th>Approved</th><th>Status</th><?php echo $canEdit ? '<th data-no-export><span class="visually-hidden">Action</span></th>' : ''; ?></tr></thead>
            <tbody>
<?php foreach ($measures as $m) {
        $data = ['id' => (string) $m['measure_id'], 'kind' => array_search($m['kind'], MEASURE_KINDS, true), 'number' => $m['number'], 'title' => $m['title'], 'summary' => $m['summary'],
                 'author' => $m['author'], 'committee' => $m['committee'], 'session_id' => (string) ($m['session_id'] ?? ''), 'status' => $m['status'], 'date_approved' => (string) $m['date_approved']]; ?>
                <tr>
                    <td data-export="<?php echo e($m['kind'] . ' No. ' . $m['number'] . ': ' . $m['title']); ?>">
                        <div class="row-name"><span class="row-icon" aria-hidden="true"><i class="bi bi-file-earmark-text-fill"></i></span><div>
                            <div class="row-title"><?php echo e($m['kind'] . ' No. ' . $m['number']); ?></div>
                            <div class="row-sub"><?php echo e($m['title']); ?></div>
<?php if ($m['session_date']) { ?>
                            <div class="row-sub">Taken up at the <?php echo e(strtolower($m['session_kind'])); ?> session of <?php echo e(sb_date($m['session_date'])); ?></div>
<?php } ?>
                        </div></div>
                    </td>
                    <td><?php echo $m['author'] !== '' ? e($m['author']) : '<span class="text-secondary">none</span>'; ?></td>
                    <td><?php echo $m['committee'] !== '' ? e($m['committee']) : '<span class="text-secondary">none</span>'; ?></td>
                    <td class="text-nowrap"><?php echo $m['date_approved'] ? e(sb_date($m['date_approved'], 'M j, Y')) : '<span class="text-secondary">not yet</span>'; ?></td>
                    <td><span class="badge <?php echo $stamp[$m['status']] ?? 'text-bg-secondary'; ?>"><?php echo e($m['status']); ?></span></td>
<?php if ($canEdit) { ?>
                    <td class="row-actions">
                        <div class="btn-group">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Actions for <?php echo e($m['kind'] . ' No. ' . $m['number']); ?>"><i class="bi bi-three-dots" aria-hidden="true"></i></button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><button class="dropdown-item js-measure" type="button" data-row="<?php echo e(json_encode($data)); ?>">Edit</button></li>
                                <li><button class="dropdown-item text-danger js-delete" type="button" data-id="<?php echo (int) $m['measure_id']; ?>" data-name="<?php echo e($m['kind'] . ' No. ' . $m['number']); ?>">Delete</button></li>
                            </ul>
                        </div>
                    </td>
<?php } ?>
                </tr>
<?php } ?>
            </tbody>
        </table>
    </div>
    <?php echo ui_pager('measures'); ?>
<?php } ?>

<?php if ($canEdit) { ?>
    <div class="modal fade" id="measureModal" tabindex="-1" aria-labelledby="measureTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="measureForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="measureTitle">Add measure</h2>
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
                        <div class="col-sm-4">
                            <label class="form-label required" for="f_kind">Type</label>
                            <select class="form-select" id="f_kind" name="kind" required>
<?php foreach (MEASURE_KINDS as $key => $label) { ?>
                                <option value="<?php echo $key; ?>"><?php echo $label; ?></option>
<?php } ?>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <label class="form-label required" for="f_number">Number</label>
                            <input class="form-control" id="f_number" name="number" maxlength="30" required>
                            <div class="form-text" id="numberHelp"></div>
                        </div>
                        <div class="col-sm-4">
                            <label class="form-label required" for="f_status">Status</label>
                            <select class="form-select" id="f_status" name="status" required>
<?php foreach (MEASURE_STATUSES as $st) { ?>
                                <option><?php echo $st; ?></option>
<?php } ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label required" for="f_title">Title</label>
                            <input class="form-control" id="f_title" name="title" maxlength="255" required placeholder="An ordinance regulating ...">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="f_summary">Summary</label>
                            <textarea class="form-control" id="f_summary" name="summary" rows="3" maxlength="5000" placeholder="What it provides, in a few sentences"></textarea>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="f_author">Author</label>
                            <input class="form-control" id="f_author" name="author" maxlength="150" list="authorList" placeholder="Type or pick a council member">
                            <datalist id="authorList">
<?php foreach ($authors as $a) { ?>
                                <option value="<?php echo e($a); ?>"></option>
<?php } ?>
                            </datalist>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="f_committee">Committee</label>
                            <select class="form-select" id="f_committee" name="committee">
                                <option value="">None</option>
<?php foreach (bmis_committees() as $c) { ?>
                                <option><?php echo e($c); ?></option>
<?php } ?>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="f_session">Taken up at</label>
                            <select class="form-select" id="f_session" name="session_id">
                                <option value="">No session recorded</option>
<?php foreach ($sessions as $s) { ?>
                                <option value="<?php echo (int) $s['session_id']; ?>"><?php echo e($s['kind'] . ' session, ' . sb_date($s['session_date'])); ?></option>
<?php } ?>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="f_approved" id="approvedLabel">Date approved</label>
                            <input class="form-control" type="date" id="f_approved" name="date_approved" max="<?php echo date('Y-m-d'); ?>">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="measureSave">Add</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="confirmForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="confirmTitle">Delete</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id">
                    <p class="mb-0" id="confirmText"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>
<?php } ?>

<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<?php if ($canEdit) { ?>
<script>
(function () {
    var mf = document.getElementById('measureForm');
    var next = <?php echo json_encode($nextNumbers, $jsonFlags); ?>;
    var modal = function (id) { return bootstrap.Modal.getOrCreateInstance(document.getElementById(id)); };
    // A draft has no approval date yet; anything else needs one.
    function syncStatus() {
        var needs = mf.elements.status.value !== 'Draft';
        mf.elements.date_approved.required = needs;
        document.getElementById('approvedLabel').classList.toggle('required', needs);
    }
    function syncNumber(editing) {
        var n = next[mf.elements.kind.value];
        document.getElementById('numberHelp').textContent = editing ? '' : 'Next free number this year: ' + n;
        if (!editing && !mf.elements.number.dataset.typed) mf.elements.number.value = n;
    }
    function openMeasure(v) {
        var editing = v.id && v.id !== '0';
        var d = Object.assign({ id: '0', kind: 'ordinance', number: '', title: '', summary: '', author: '', committee: '', session_id: '', status: editing ? 'Approved' : 'Draft', date_approved: '' }, v);
        Object.keys(d).forEach(function (k) { if (mf.elements[k] && k !== 'form') mf.elements[k].value = d[k]; });
        delete mf.elements.number.dataset.typed;
        if (v.number) mf.elements.number.dataset.typed = '1';
        document.getElementById('measureTitle').textContent = editing ? 'Edit ' + mf.elements.kind.selectedOptions[0].text.toLowerCase() + ' No. ' + d.number : 'Add measure';
        document.getElementById('measureSave').textContent = editing ? 'Save changes' : 'Add';
        syncNumber(editing);
        syncStatus();
        modal('measureModal').show();
    }
    mf.elements.status.addEventListener('change', syncStatus);
    mf.elements.kind.addEventListener('change', function () { syncNumber(mf.elements.id.value !== '0'); });
    mf.elements.number.addEventListener('input', function () { mf.elements.number.dataset.typed = '1'; });
    document.getElementById('measureModal').addEventListener('shown.bs.modal', function () { mf.elements.title.focus(); });
    document.getElementById('measureModal').addEventListener('hidden.bs.modal', function () { var a = mf.querySelector('.modal-body > .alert'); if (a) a.remove(); });
    document.addEventListener('click', function (ev) {
        var b = ev.target.closest('button');
        if (!b) return;
        if (b.classList.contains('js-measure')) {
            openMeasure(JSON.parse(b.dataset.row || '{}'));
        } else if (b.classList.contains('js-delete')) {
            document.getElementById('confirmForm').elements.id.value = b.dataset.id;
            document.getElementById('confirmText').textContent = 'Delete ' + b.dataset.name + ' from the record? Use this only for a mistaken entry; a measure the council repealed should be marked Repealed instead.';
            modal('confirmModal').show();
        }
    });
<?php if ($reopen) { ?>
    openMeasure(<?php echo json_encode($reopen, $jsonFlags); ?>);
<?php } ?>
})();
</script>
<?php } ?>
</body>
</html>
