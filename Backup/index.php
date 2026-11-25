<?php
// Account > Backup (Secretary only): download this barangay's whole database as one
// compressed SQL file, to keep on a flash drive or another computer. Each download is
// logged (when, by whom, how large) so the page can show when the last one was made.
require_once __DIR__ . '/../layout/app.php';
app_require_module('account');
require_once __DIR__ . '/dump.php';

if (($_SESSION['position'] ?? '') !== 'Barangay Secretary') {
    app_redirect('../account.php', false, 'Only the Barangay Secretary can make backups.');
}
$self = 'index.php';
$ready = (bool) mysqli_num_rows(mysqli_query($db, "SHOW TABLES LIKE 'backup_log'"));
$label = defined('BMIS_TENANT_NAME') ? 'Barangay ' . BMIS_TENANT_NAME : 'BMIS';
const BACKUP_REMIND_DAYS = 30;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!app_token_ok()) {
        app_redirect($self, false, 'The page expired. Please try again.');
    }
    @set_time_limit(600);
    $tmp = tempnam(sys_get_temp_dir(), 'bmisbak');
    try {
        $made = bmis_backup_write($db, $tmp, $label);
    } catch (Throwable $e) {
        @unlink($tmp);
        error_log('Backup failed: ' . $e->getMessage());
        app_redirect($self, false, 'The backup could not be made. Please try again; if it keeps failing, tell the system administrator.');
    }
    if ($ready) {
        $by = $_SESSION['fullname'] ?? ($_SESSION['position'] ?? null);
        $now = date('Y-m-d H:i:s');
        run($db, 'INSERT INTO backup_log (made_at, made_by, tables, size_bytes) VALUES (?, ?, ?, ?)', 'ssii', $now, $by, $made['tables'], $made['bytes']);
    }
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', defined('BMIS_TENANT') && BMIS_TENANT !== '' ? BMIS_TENANT : 'bmis'), '-'));
    while (ob_get_level()) {
        ob_end_clean();
    }
    header('Content-Type: application/gzip');
    header('Content-Disposition: attachment; filename="bmis-backup-' . $slug . '-' . date('Y-m-d-Hi') . '.sql.gz"');
    header('Content-Length: ' . $made['bytes']);
    header('Cache-Control: no-store');
    readfile($tmp);
    @unlink($tmp);
    exit;
}

$flash = app_take_flash();
$log = $ready ? all_rows($db, 'SELECT * FROM backup_log ORDER BY made_at DESC, id DESC LIMIT 10') : [];
$last = $log[0] ?? null;
$daysSince = $last ? (int) floor((time() - strtotime($last['made_at'])) / 86400) : null;
$size = function ($b) { return $b >= 1048576 ? number_format($b / 1048576, 1) . ' MB' : number_format(max(1, $b / 1024)) . ' KB'; };
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo app_head('Backup'); ?>
</head>
<body>
    <?php echo app_alert($flash); ?>
<?php if (!$last) { ?>
    <div class="alert alert-warning" role="status">No backup has been made yet. Download one now and keep it somewhere other than this computer.</div>
<?php } elseif ($daysSince >= BACKUP_REMIND_DAYS) { ?>
    <div class="alert alert-warning" role="status">The last backup is <?php echo $daysSince; ?> days old. Download a new one.</div>
<?php } ?>
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <h2 class="h5">Download a backup</h2>
            <p class="mb-3">One file with every record of <?php echo e($label); ?>: residents and their photos, clearances and receipts, blotter cases, finance, health, projects and all the rest. Keep it on a flash drive or another computer, not only on this one.</p>
            <p class="small text-secondary">Announcement pictures are files on the server (<code>Communication/image</code>), not database records, so they are not in this file.</p>
            <form method="post" action="<?php echo e($self); ?>" id="backupForm">
                <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                <button class="btn btn-primary" type="submit" id="backupBtn"><i class="bi bi-download" aria-hidden="true"></i> Download backup</button>
                <span class="small text-secondary ms-2" id="backupNote" hidden>Preparing the file; the download starts in a moment.</span>
            </form>
        </div>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-header">Recent backups</div>
<?php if (!$ready) { ?>
        <div class="card-body text-secondary">The backup log is not set up yet (run <code>php db/migrate.php</code>). Downloads still work.</div>
<?php } elseif (!$log) { ?>
        <div class="card-body text-secondary">None yet.</div>
<?php } else { ?>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Made</th><th>By</th><th class="text-end">Size</th></tr></thead>
                <tbody>
<?php foreach ($log as $b) { ?>
                    <tr>
                        <td class="text-nowrap"><?php echo e(date('M j, Y g:i A', strtotime($b['made_at']))); ?></td>
                        <td><?php echo e($b['made_by'] ?? ''); ?></td>
                        <td class="text-end text-nowrap"><?php echo e($size((int) $b['size_bytes'])); ?></td>
                    </tr>
<?php } ?>
                </tbody>
            </table>
        </div>
<?php } ?>
    </div>

    <details class="small text-secondary">
        <summary>How to restore a backup</summary>
        <p class="mt-2 mb-1">Restoring replaces the data in the database you restore into, so it is done by the system administrator:</p>
        <ol class="mb-0">
            <li>Unzip the <code>.sql.gz</code> file (7-Zip opens it) to get the <code>.sql</code> file.</li>
            <li>In phpMyAdmin, choose the barangay's database (or a new empty one), then Import and pick the <code>.sql</code> file.<br>
                Or from a command prompt: <code>mysql -u root DATABASE_NAME &lt; the-file.sql</code></li>
        </ol>
    </details>

<script>
document.getElementById('backupForm').addEventListener('submit', function () {
    // The file downloads in place; the page stays. Re-enable after a while for another try.
    var btn = document.getElementById('backupBtn'), note = document.getElementById('backupNote');
    btn.disabled = true; note.hidden = false;
    setTimeout(function () { btn.disabled = false; note.hidden = true; location.reload(); }, 8000);
});
</script>
</body>
</html>
