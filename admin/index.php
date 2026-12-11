<?php
// MIS admin: sign in, then the list of barangays (residents, accounts, status), add a
// barangay (creates its database and shows its first login once), and disable or enable
// one. Each barangay opens at its own address, .../BMIS-master/<code>/.
require __DIR__ . '/lib.php';

$error = '';
$viganBarangays = require __DIR__ . '/../db/vigan_barangays.php';
try {
    $server = bmis_server();
    $ready = bmis_central_ready($server);
} catch (RuntimeException $ex) {
    $server = null;
    $ready = false;
    $error = 'The central database cannot be reached: ' . $ex->getMessage();
}
$action = $_POST['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $server && $ready) {
    if ($action === 'login') {
        $mis = admin_token_ok() ? bmis_mis_login($server, trim((string) ($_POST['username'] ?? '')), (string) ($_POST['password'] ?? '')) : null;
        if ($mis) {
            session_regenerate_id(true);
            $_SESSION['mis'] = ['id' => (int) $mis['id'], 'username' => $mis['username'], 'fullname' => $mis['fullname']];
            admin_redirect();
        }
        sleep(1); // slows down password guessing
        $error = 'Wrong username or password.';
    } elseif (admin_user() && !admin_token_ok()) {
        admin_redirect(['err', 'The page expired. Please try again.']);
    } elseif (admin_user() && $action === 'add') {
        try {
            $name = (string) ($_POST['name'] ?? '');
            if (!in_array($name, $viganBarangays, true)) {
                throw new RuntimeException('Choose the barangay from the list of Vigan barangays.');
            }
            foreach (bmis_barangay_list($server) as $r) {
                if (strcasecmp($r['name'], $name) === 0) {
                    throw new RuntimeException("$name is already in the list, at /{$r['code']}/.");
                }
            }
            @set_time_limit(300);
            $b = bmis_barangay_add($server, $_POST['code'] ?? '', $name);
            admin_redirect(['new', $b]);
        } catch (RuntimeException $ex) {
            admin_redirect(['err', $ex->getMessage(), ['code' => $_POST['code'] ?? '', 'name' => $_POST['name'] ?? '']]);
        }
    } elseif (admin_user() && $action === 'set_login') {
        $code = (string) ($_POST['code'] ?? '');
        try {
            $acc = bmis_barangay_admin_set($server, $code, $_POST['username'] ?? '', (string) ($_POST['password'] ?? ''));
            $b = bmis_barangay_get($server, $code);
            admin_redirect(['login', ['name' => $b['name'], 'code' => $code, 'username' => $acc['username'], 'password' => (string) ($_POST['password'] ?? '')]]);
        } catch (RuntimeException $ex) {
            admin_redirect(['err', $ex->getMessage()]);
        }
    } elseif (admin_user() && in_array($action, ['enable', 'disable'], true)) {
        $code = (string) ($_POST['code'] ?? '');
        bmis_barangay_set_active($server, $code, $action === 'enable');
        admin_redirect(['ok', ($action === 'enable' ? 'Enabled ' : 'Disabled ') . $code . '.']);
    }
}

$flash = $_SESSION['admin_flash'] ?? null;
unset($_SESSION['admin_flash']);
$user = admin_user();
// The address without a barangay as the browser sees it: /BMIS-master/ on XAMPP, / on Docker.
$rootUrl = rtrim(str_replace('\\', '/', dirname(dirname($_SERVER['SCRIPT_NAME'] ?? '/admin/index.php'))), '/') . '/';
$rows = ($user && $server && $ready) ? bmis_barangay_list($server) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo admin_head('BMIS · MIS admin'); ?>
    <style>
        body.admin-page { min-height: 100vh; background: linear-gradient(rgba(244, 246, 249, .9), rgba(244, 246, 249, .9)), url("../assets/img/city-hall.jpg") center / cover no-repeat fixed; }
        .admin-bar { background: #343a40; color: #fff; padding: 12px 0; box-shadow: 0 1px 3px rgba(0, 0, 0, .2); }
        .admin-bar a { color: #c2c7d0; }
        .admin-bar a:hover { color: #fff; }
        .admin-brand { font-weight: 300; font-size: 20px; display: flex; align-items: center; gap: 10px; }
        .admin-brand .fa-solid { color: #34d399; }
        .admin-brand small { font-weight: 400; font-size: 14px; color: #c2c7d0; }
        .code-chip { white-space: nowrap; font-family: Consolas, monospace; background: #ecfdf5; border-radius: 4px; padding: 1px 6px; }
        .first-login { font-family: Consolas, monospace; font-size: 15px; }
    </style>
</head>
<?php if (!$user) { ?>
<body class="login-page">
    <main class="login-box">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <p class="h1"><b>BMIS</b> Admin</p>
                <p class="login-place">MIS admin · City of Vigan</p>
            </div>
            <div class="card-body">
                <p class="login-box-msg">Sign in to manage the barangays</p>
<?php if (!$ready && !$error) { ?>
                <div class="alert alert-warning">The central list is not set up yet. Run <code>php db/barangay.php init</code>, then create an account with <code>php db/barangay.php mis-user &lt;username&gt; "&lt;Full name&gt;"</code>.</div>
<?php } ?>
<?php if ($error) { ?>
                <div class="alert alert-danger" role="alert"><?php echo e($error); ?></div>
<?php } ?>
                <form method="post" autocomplete="off">
                    <input type="hidden" name="token" value="<?php echo e(admin_token()); ?>">
                    <input type="hidden" name="action" value="login">
                    <div class="mb-3">
                        <label class="form-label" for="username">Username</label>
                        <input class="form-control" id="username" name="username" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">Password</label>
                        <input class="form-control" id="password" name="password" type="password" required>
                    </div>
                    <button class="btn btn-primary w-100" type="submit">Sign in</button>
                </form>
            </div>
        </div>
    </main>
<?php } else { ?>
<body class="admin-page">
    <header class="admin-bar">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="admin-brand"><i class="fa-solid fa-building-columns" aria-hidden="true"></i>BMIS <small>MIS admin</small></div>
            <div><?php echo e($user['fullname']); ?> · <a href="logout.php"><i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i> Log out</a></div>
        </div>
    </header>
    <main class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0">Barangays</h1>
            <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#addModal">Add barangay</button>
        </div>
<?php if ($flash && $flash[0] === 'new') { $b = $flash[1]; ?>
        <div class="alert alert-success" role="status">
            <b>Barangay <?php echo e($b['name']); ?> added.</b> Its address: <a href="../<?php echo e($b['code']); ?>/" target="_blank"><?php echo e($b['code']); ?>/</a><br>
            First login: <span class="first-login">admin / <?php echo e($b['password']); ?></span>
        </div>
<?php } elseif ($flash && $flash[0] === 'login') { $l = $flash[1]; ?>
        <div class="alert alert-success" role="status">
            <b>Admin login of <?php echo e($l['name']); ?> changed.</b>
            <span class="first-login"><?php echo e($l['username']) . ($l['password'] !== '' ? ' / ' . e($l['password']) : ''); ?></span><?php echo $l['password'] === '' ? ' (password unchanged)' : ''; ?>.
        </div>
<?php } elseif ($flash && $flash[0] === 'ok') { ?>
        <div class="alert alert-success" role="status"><?php echo e($flash[1]); ?></div>
<?php } elseif ($flash && $flash[0] === 'err') { ?>
        <div class="alert alert-danger" role="alert"><?php echo e($flash[1]); ?></div>
<?php } ?>
        <div class="table-responsive">
            <table class="table list-rows align-middle">
                <thead><tr><th>Barangay</th><th>Address</th><th class="text-end">Residents</th><th class="text-end">Accounts</th><th>Status</th><th>Added</th><th><span class="visually-hidden">Actions</span></th></tr></thead>
                <tbody>
<?php if (!$rows) { ?>
                    <tr><td colspan="7" class="text-secondary">No barangays yet. Add the first one.</td></tr>
<?php } ?>
<?php foreach ($rows as $r) { ?>
                    <tr>
                        <td><b><?php echo e($r['name']); ?></b><div class="text-secondary small">database <?php echo e($r['db_name']); ?></div><?php echo $r['admin_username'] !== null ? '<div class="text-secondary small">admin login <b>' . e($r['admin_username']) . '</b></div>' : ''; ?></td>
                        <td><span class="code-chip">/<?php echo e($r['code']); ?>/</span></td>
                        <td class="text-end"><?php echo $r['residents'] === null ? '?' : (int) $r['residents']; ?></td>
                        <td class="text-end"><?php echo $r['accounts'] === null ? '?' : (int) $r['accounts']; ?></td>
                        <td><?php echo $r['active'] ? '<span class="badge text-bg-success">Active</span>' : '<span class="badge text-bg-secondary">Disabled</span>'; ?></td>
                        <td><?php echo e(date('M j, Y', strtotime($r['created_at']))); ?></td>
                        <td class="text-end text-nowrap">
<?php if ($r['active']) { ?>
                            <a class="btn btn-sm btn-outline-primary" href="../<?php echo e($r['code']); ?>/" target="_blank">Open</a>
<?php } ?>
<?php if ($r['admin_username'] !== null) { ?>
                            <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="modal" data-bs-target="#loginModal" data-code="<?php echo e($r['code']); ?>" data-name="<?php echo e($r['name']); ?>" data-username="<?php echo e($r['admin_username']); ?>">Admin login</button>
<?php } ?>
                            <form method="post" class="d-inline" onsubmit="return confirm('<?php echo $r['active'] ? 'Disable ' . e($r['name']) . '? Its address stops working; its records are kept.' : 'Enable ' . e($r['name']) . '?'; ?>');">
                                <input type="hidden" name="token" value="<?php echo e(admin_token()); ?>">
                                <input type="hidden" name="code" value="<?php echo e($r['code']); ?>">
                                <button class="btn btn-sm btn-outline-secondary" name="action" value="<?php echo $r['active'] ? 'disable' : 'enable'; ?>"><?php echo $r['active'] ? 'Disable' : 'Enable'; ?></button>
                            </form>
                        </td>
                    </tr>
<?php } ?>
                </tbody>
            </table>
        </div>
    </main>

    <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" method="post" id="addForm">
                <input type="hidden" name="token" value="<?php echo e(admin_token()); ?>">
                <input type="hidden" name="action" value="add">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="addTitle">Add barangay</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="name">Barangay name</label>
                        <select class="form-select" id="name" name="name" required>
                            <option value="">Choose a Vigan barangay…</option>
<?php $taken = array_map('strtolower', array_column($rows, 'name')); $picked = $flash[2]['name'] ?? '';
foreach ($viganBarangays as $vn) { $used = in_array(strtolower($vn), $taken, true); ?>
                            <option value="<?php echo e($vn); ?>"<?php echo $used ? ' disabled' : ''; ?><?php echo (!$used && $vn === $picked) ? ' selected' : ''; ?>><?php echo e($vn) . ($used ? ' (already added)' : ''); ?></option>
<?php } ?>
                        </select>
                    </div>
                    <div class="mb-1">
                        <label class="form-label" for="code">Address code</label>
                        <div class="input-group">
                            <span class="input-group-text"><?php echo e($rootUrl); ?></span>
                            <input class="form-control" id="code" name="code" required maxlength="40" pattern="[a-z0-9][a-z0-9\-]*" value="<?php echo e($flash[2]['code'] ?? ''); ?>" placeholder="tamag">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="addGo">Create barangay</button>
                </div>
            </form>
        </div>
    </div>
    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" method="post" autocomplete="off">
                <input type="hidden" name="token" value="<?php echo e(admin_token()); ?>">
                <input type="hidden" name="action" value="set_login">
                <input type="hidden" name="code" id="l_code">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="loginTitle">Admin login of <span id="l_name"></span></h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="l_username">Username</label>
                        <input class="form-control" id="l_username" name="username" required maxlength="100">
                    </div>
                    <div>
                        <label class="form-label" for="l_password">New password</label>
                        <div class="input-group">
                            <input class="form-control" id="l_password" name="password" type="text" minlength="8" autocomplete="new-password">
                            <button class="btn btn-outline-secondary" type="button" id="l_generate">Generate</button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save login</button>
                </div>
            </form>
        </div>
    </div>
    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
        // Suggest the code from the name; creating the database takes a few seconds.
        var nameIn = document.getElementById('name'), codeIn = document.getElementById('code'), touched = codeIn.value !== '';
        codeIn.addEventListener('input', function () { touched = true; });
        nameIn.addEventListener('change', function () {
            if (!touched) { codeIn.value = nameIn.value.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 40); }
        });
        document.getElementById('loginModal').addEventListener('show.bs.modal', function (ev) {
            var d = ev.relatedTarget.dataset;
            document.getElementById('l_code').value = d.code;
            document.getElementById('l_name').textContent = d.name;
            document.getElementById('l_username').value = d.username;
            document.getElementById('l_password').value = '';
        });
        document.getElementById('l_generate').addEventListener('click', function () {
            var a = new Uint8Array(6), s = '';
            crypto.getRandomValues(a);
            a.forEach(function (x) { s += ('0' + x.toString(16)).slice(-2); });
            document.getElementById('l_password').value = s;
        });
        document.getElementById('addForm').addEventListener('submit', function () {
            var go = document.getElementById('addGo');
            go.disabled = true;
            go.textContent = 'Creating…';
        });
<?php if ($flash && $flash[0] === 'err' && !empty($flash[2])) { ?>
        bootstrap.Modal.getOrCreateInstance(document.getElementById('addModal')).show();
<?php } ?>
    </script>
<?php } ?>
</body>
</html>
