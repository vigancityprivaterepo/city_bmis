<?php
// OR numbering: the pre-printed official receipt booklets Issue clearance takes its
// OR numbers from. Add a booklet (first and last number), adjust the next number
// (for example after a spoiled receipt), or delete a booklet nothing was issued from.
require_once __DIR__ . '/../layout/app.php';
app_require_module('clearance');
require_once __DIR__ . '/or_numbers.php';

$self = 'ORSettings.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!app_token_ok()) {
        app_redirect($self, false, 'The page expired. Please try again.');
    }
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    if ($action === 'add') {
        $firstRaw = trim($_POST['first'] ?? '');
        $lastRaw = trim($_POST['last'] ?? '');
        $old = ['form' => 'add', 'first' => $firstRaw, 'last' => $lastRaw];
        if (!preg_match('/^\d{1,15}$/', $firstRaw) || !preg_match('/^\d{1,15}$/', $lastRaw)) {
            app_redirect($self, false, 'Enter the first and last OR numbers printed on the booklet, digits only.', $old);
        }
        $first = (int) $firstRaw;
        $last = (int) $lastRaw;
        if ($last < $first) {
            app_redirect($self, false, 'The last number must be the same as or after the first number.', $old);
        }
        if ($last - $first >= 10000) {
            app_redirect($self, false, 'That is more than 10,000 receipts. Check the numbers; add one booklet at a time.', $old);
        }
        $overlap = one_row($db, 'SELECT first_no, last_no, digits FROM or_booklet WHERE first_no <= ? AND last_no >= ?', 'ii', $last, $first);
        if ($overlap) {
            app_redirect($self, false, 'These numbers overlap the booklet ' . or_format($overlap['first_no'], $overlap['digits']) . '–' . or_format($overlap['last_no'], $overlap['digits']) . '.', $old);
        }
        // Keep leading zeros as printed (e.g. 0012345).
        $digits = strlen($firstRaw) > strlen((string) $first) ? strlen($firstRaw) : 0;
        $by = $_SESSION['fullname'] ?? ($_SESSION['position'] ?? null);
        run($db, 'INSERT INTO or_booklet (first_no, last_no, next_no, digits, created_by) VALUES (?, ?, ?, ?, ?)', 'iiiis', $first, $last, $first, $digits, $by);
        app_redirect($self, true, 'Added the booklet ' . or_format($first, $digits) . '–' . or_format($last, $digits) . ' (' . ($last - $first + 1) . ' receipts).');
    }

    $b = one_row($db, 'SELECT * FROM or_booklet WHERE id = ?', 'i', $id);
    if (!$b) {
        app_redirect($self, false, 'That booklet no longer exists.');
    }
    $range = or_format($b['first_no'], $b['digits']) . '–' . or_format($b['last_no'], $b['digits']);

    if ($action === 'next') {
        $nextRaw = trim($_POST['next'] ?? '');
        $old = ['form' => 'next', 'id' => (string) $id, 'next' => $nextRaw];
        if (!preg_match('/^\d{1,15}$/', $nextRaw) || (int) $nextRaw < (int) $b['first_no'] || (int) $nextRaw > (int) $b['last_no'] + 1) {
            app_redirect($self, false, "Enter a number from the booklet $range.", $old);
        }
        run($db, 'UPDATE or_booklet SET next_no = ? WHERE id = ?', 'ii', (int) $nextRaw, $id);
        $msg = (int) $nextRaw > (int) $b['last_no'] ? "Marked the booklet $range as used up." : 'The next OR from this booklet is now ' . or_format((int) $nextRaw, $b['digits']) . '.';
        app_redirect($self, true, $msg);
    }

    if ($action === 'delete') {
        if ((int) $b['next_no'] !== (int) $b['first_no']) {
            app_redirect($self, false, "Receipts were already issued from the booklet $range, so it is kept for the records.");
        }
        run($db, 'DELETE FROM or_booklet WHERE id = ?', 'i', $id);
        app_redirect($self, true, "Deleted the booklet $range.");
    }
}

$flash = app_take_flash();
$reopen = ($flash && !$flash[0] && $flash[2]) ? $flash[2] : null;
$booklets = all_rows($db, 'SELECT * FROM or_booklet ORDER BY id');
$current = or_current_booklet($db);
$remaining = or_remaining($db);
$preview = or_preview($db);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo app_head('OR numbering'); ?>
</head>
<body>
    <?php echo app_alert($flash); ?>

    <div class="row g-3 mb-3">
        <div class="col-md-4"><div class="card shadow-sm h-100"><div class="card-body">
            <div class="text-secondary small">Next OR number</div>
            <div class="fs-3 fw-bold" id="nextOr"><?php echo $preview !== null ? e($preview) : '&mdash;'; ?></div>
            <div class="small text-secondary"><?php echo $preview !== null ? 'Filled in automatically on Issue clearance.' : ($booklets ? 'Every booklet is used up. Issuing is paused until the next booklet is added.' : 'No booklet yet. Staff type the OR by hand until one is added.'); ?></div>
        </div></div></div>
        <div class="col-md-4"><div class="card shadow-sm h-100"><div class="card-body">
            <div class="text-secondary small">Receipts left</div>
            <div class="fs-3 fw-bold<?php echo $remaining <= OR_LOW_WARNING ? ' text-danger' : ''; ?>"><?php echo number_format($remaining); ?></div>
            <div class="small text-secondary">In all booklets<?php echo $current ? ', ' . number_format((int) $current['last_no'] - (int) $current['next_no'] + 1) . ' in the one in use' : ''; ?>.</div>
        </div></div></div>
        <div class="col-md-4 d-flex align-items-stretch">
            <button class="btn btn-primary w-100 js-add" type="button"><i class="bi bi-plus-lg" aria-hidden="true"></i> Add booklet</button>
        </div>
    </div>
<?php if ($remaining > 0 && $remaining <= OR_LOW_WARNING) { ?>
    <div class="alert alert-warning" role="status"><i class="bi bi-exclamation-triangle" aria-hidden="true"></i> Only <?php echo $remaining; ?> receipts left. Add the next booklet before it runs out.</div>
<?php } ?>

    <div class="card shadow-sm">
        <div class="card-header">OR booklets <span class="fw-normal text-secondary">· used in the order they were added</span></div>
<?php if (!$booklets) { ?>
        <div class="card-body text-secondary">No booklets yet. Add the booklet in use with its first and last OR number, and Issue clearance will number receipts automatically.</div>
<?php } else { ?>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Booklet</th><th>Status</th><th>Next OR</th><th class="text-end">Issued</th><th class="text-end">Left</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
<?php foreach ($booklets as $b) {
        $total = (int) $b['last_no'] - (int) $b['first_no'] + 1;
        $left = max(0, (int) $b['last_no'] - (int) $b['next_no'] + 1);
        $issued = $total - $left;
        $inUse = $current && (int) $current['id'] === (int) $b['id'];
        $status = $left === 0 ? ['Used up', 'text-bg-light border'] : ($inUse ? ['In use', 'text-bg-success'] : ['Waiting', 'text-bg-light border']); ?>
                    <tr>
                        <td class="fw-semibold text-nowrap"><?php echo e(or_format($b['first_no'], $b['digits']) . ' – ' . or_format($b['last_no'], $b['digits'])); ?>
                            <div class="small text-secondary fw-normal">Added <?php echo e(date('M j, Y', strtotime($b['created_at']))); ?><?php echo $b['created_by'] ? ' by ' . e($b['created_by']) : ''; ?></div></td>
                        <td><span class="badge <?php echo $status[1]; ?>"><?php echo $status[0]; ?></span></td>
                        <td class="text-nowrap"><?php echo $left ? e(or_format($b['next_no'], $b['digits'])) : '<span class="text-secondary">&mdash;</span>'; ?></td>
                        <td class="text-end"><?php echo number_format($issued); ?></td>
                        <td class="text-end"><?php echo number_format($left); ?></td>
                        <td class="text-end text-nowrap">
                            <button class="btn btn-sm btn-outline-primary js-next" type="button" data-id="<?php echo (int) $b['id']; ?>" data-next="<?php echo e(or_format($b['next_no'], $b['digits'])); ?>" data-range="<?php echo e(or_format($b['first_no'], $b['digits']) . '–' . or_format($b['last_no'], $b['digits'])); ?>">Change next</button>
<?php if ($issued === 0) { ?>
                            <button class="btn btn-sm btn-outline-danger js-delete" type="button" data-id="<?php echo (int) $b['id']; ?>" data-range="<?php echo e(or_format($b['first_no'], $b['digits']) . '–' . or_format($b['last_no'], $b['digits'])); ?>" aria-label="Delete booklet"><i class="bi bi-trash" aria-hidden="true"></i></button>
<?php } ?>
                        </td>
                    </tr>
<?php } ?>
                </tbody>
            </table>
        </div>
<?php } ?>
    </div>
    <p class="small text-secondary mt-2 mb-0">A spoiled or cancelled receipt: use "Change next" to move past it. Numbers already in the release log are skipped automatically.</p>

    <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="addForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="addTitle">Add OR booklet</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
<?php if ($reopen && $reopen['form'] === 'add') { ?>
                    <div class="alert alert-danger" role="alert"><?php echo e($flash[1]); ?></div>
<?php } ?>
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="add">
                    <p class="text-secondary small">Type the first and last OR numbers printed on the booklet (Accountable Form No. 51).</p>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label required" for="first">First OR no.</label>
                            <input class="form-control" id="first" name="first" inputmode="numeric" pattern="[0-9]{1,15}" title="Digits only" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label required" for="last">Last OR no.</label>
                            <input class="form-control" id="last" name="last" inputmode="numeric" pattern="[0-9]{1,15}" title="Digits only" required>
                        </div>
                    </div>
                    <div class="form-text" id="addCount"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add booklet</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="nextModal" tabindex="-1" aria-labelledby="nextTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="nextForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="nextTitle">Change next OR number</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
<?php if ($reopen && $reopen['form'] === 'next') { ?>
                    <div class="alert alert-danger" role="alert"><?php echo e($flash[1]); ?></div>
<?php } ?>
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="next">
                    <input type="hidden" name="id">
                    <p class="mb-2">Booklet <span class="fw-semibold" id="nextRange"></span></p>
                    <label class="form-label required" for="next">Next OR no. to use</label>
                    <input class="form-control" id="next" name="next" inputmode="numeric" pattern="[0-9]{1,15}" title="Digits only" required>
                    <div class="form-text">For example, type the number after a spoiled receipt. One past the last number marks the booklet as used up.</div>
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
                <div class="modal-header">
                    <h2 class="modal-title h5" id="confirmTitle">Delete booklet</h2>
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
                    <button type="submit" class="btn btn-danger"><i class="bi bi-trash" aria-hidden="true"></i> Delete</button>
                </div>
            </form>
        </div>
    </div>

<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    var modal = function (id) { return bootstrap.Modal.getOrCreateInstance(document.getElementById(id)); };
    var add = document.getElementById('addForm').elements;
    var nf = document.getElementById('nextForm').elements;

    // Show how many receipts the typed range holds.
    function count() {
        var a = parseInt(add.first.value, 10), b = parseInt(add.last.value, 10);
        document.getElementById('addCount').textContent = a >= 0 && b >= a ? (b - a + 1) + ' receipts' : '';
    }
    add.first.addEventListener('input', count);
    add.last.addEventListener('input', count);

    function openAdd(v) {
        add.first.value = v.first || '';
        add.last.value = v.last || '';
        count();
        modal('addModal').show();
    }
    function openNext(v) {
        nf.id.value = v.id;
        nf.next.value = v.next;
        document.getElementById('nextRange').textContent = v.range;
        modal('nextModal').show();
    }
    ['addModal', 'nextModal'].forEach(function (id) {
        var el = document.getElementById(id);
        el.addEventListener('shown.bs.modal', function () { el.querySelector('input:not([type=hidden])').focus(); });
        el.addEventListener('hidden.bs.modal', function () { var a = el.querySelector('.modal-body > .alert'); if (a) a.remove(); });
    });

    document.addEventListener('click', function (ev) {
        var b = ev.target.closest('button');
        if (!b) return;
        var d = b.dataset;
        if (b.classList.contains('js-add')) openAdd({});
        else if (b.classList.contains('js-next')) openNext({ id: d.id, next: d.next, range: d.range });
        else if (b.classList.contains('js-delete')) {
            document.getElementById('confirmForm').elements.id.value = d.id;
            document.getElementById('confirmText').textContent = 'Delete the booklet ' + d.range + '? No receipts were issued from it.';
            modal('confirmModal').show();
        }
    });
<?php if ($reopen && $reopen['form'] === 'add') { ?>
    openAdd(<?php echo json_encode($reopen, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>);
<?php } elseif ($reopen && $reopen['form'] === 'next') {
        $rb = one_row($db, 'SELECT * FROM or_booklet WHERE id = ?', 'i', (int) $reopen['id']); ?>
    openNext(<?php echo json_encode(['id' => $reopen['id'], 'next' => $reopen['next'], 'range' => $rb ? or_format($rb['first_no'], $rb['digits']) . '–' . or_format($rb['last_no'], $rb['digits']) : ''], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>);
<?php } ?>
})();
</script>
</body>
</html>
