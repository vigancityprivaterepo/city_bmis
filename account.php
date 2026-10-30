<?php
// Accounts. Everyone sees "My account" (their details, edit their own name/email/device,
// change their password). The Barangay Secretary also manages every other account:
// add, edit (position, committee, password reset) and delete, in popups.
// Replaces account.php's old list, accountinsert.php, accountedit.php,
// accounteditadmin.php, accountdelete.php, admin.php and adminedit.php.
require_once __DIR__ . '/layout/app.php';

if (empty($_SESSION['id'])) {
    header('Location: index.php');
    exit;
}

const ACCOUNT_POSITIONS = ['Barangay Captain', 'Barangay Councilor', 'Barangay Treasurer', 'Barangay Health Worker', 'SK Chairman'];
const ACCOUNT_COMMITTEES = ['Peace and Order', 'Health,Education & Sport', 'Agriculture', 'Infrastructure', 'Budget & Appropriation', 'Ways and Means', 'Clean and Green'];
// One account each (from the old accountinsert.php); councilors: at most 7, one per committee.
const ACCOUNT_SINGLE = ['Barangay Captain', 'Barangay Treasurer', 'SK Chairman'];
const ACCOUNT_MAX_COUNCILORS = 7;
const PASSWORD_MIN = 8;

$me = (int) $_SESSION['id'];
$isSecretary = ($_SESSION['position'] ?? '') === 'Barangay Secretary';
$self = 'account.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!app_token_ok()) {
        app_redirect($self, false, 'The page expired. Please try again.');
    }
    $action = $_POST['action'] ?? '';
    $old = array_map('strval', array_intersect_key($_POST, array_flip(['form', 'id', 'fullname', 'username', 'email', 'device', 'position', 'committee'])));

    // My own details: name, email, device ID (never position or committee).
    if ($action === 'my_details') {
        $old['form'] = 'mine';
        $name = clean_name($_POST['fullname'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $device = trim($_POST['device'] ?? '');
        if ($name === '' || strlen($name) > 100) {
            app_redirect($self, false, 'Enter your full name.', $old);
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            app_redirect($self, false, 'Enter a valid email address, or leave it empty.', $old);
        }
        if (strlen($device) > 100) {
            app_redirect($self, false, 'The device ID is too long.', $old);
        }
        run($db, 'UPDATE accounts SET Fullname = ?, Emailaddress = ?, device_Id = ? WHERE ID = ?', 'sssi', $name, $email, $device, $me);
        $_SESSION['fullname'] = $name;
        $_SESSION['emailaddress'] = $email;
        $_SESSION['device_Id'] = $device;
        app_redirect($self, true, 'Your details were saved.');
    }

    if ($action === 'my_password') {
        $current = (string) ($_POST['current'] ?? '');
        $new = (string) ($_POST['new'] ?? '');
        $row = one_row($db, 'SELECT Password FROM accounts WHERE ID = ?', 'i', $me);
        if (!$row || !password_verify($current, $row['Password'])) {
            app_redirect($self, false, 'Your current password is not correct.', ['form' => 'password']);
        }
        if (strlen($new) < PASSWORD_MIN) {
            app_redirect($self, false, 'Choose a new password of at least ' . PASSWORD_MIN . ' characters.', ['form' => 'password']);
        }
        if ($new !== (string) ($_POST['confirm'] ?? '')) {
            app_redirect($self, false, 'The two new passwords do not match.', ['form' => 'password']);
        }
        $hash = password_hash($new, PASSWORD_DEFAULT);
        run($db, 'UPDATE accounts SET Password = ? WHERE ID = ?', 'si', $hash, $me);
        app_redirect($self, true, 'Your password was changed. Use it the next time you sign in.');
    }

    // Everything below is the Secretary managing other accounts.
    if (!$isSecretary) {
        app_redirect($self, false, 'Only the Barangay Secretary can manage other accounts.');
    }
    $id = (int) ($_POST['id'] ?? 0);
    if ($id === $me && in_array($action, ['save', 'delete'], true)) {
        app_redirect($self, false, 'Use "My account" for your own account.');
    }

    if ($action === 'delete') {
        $row = one_row($db, 'SELECT Fullname FROM accounts WHERE ID = ?', 'i', $id);
        if ($row) {
            run($db, 'DELETE FROM accounts WHERE ID = ?', 'i', $id);
        }
        app_redirect($self, true, $row ? "Deleted the account of {$row['Fullname']}." : '');
    }

    if ($action === 'save') {
        $old['form'] = 'account';
        $name = clean_name($_POST['fullname'] ?? '');
        $user = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $device = trim($_POST['device'] ?? '');
        $position = $_POST['position'] ?? '';
        $committee = $position === 'Barangay Councilor' ? ($_POST['committee'] ?? '') : 'None';
        $password = (string) ($_POST['password'] ?? '');
        $existing = $id ? one_row($db, 'SELECT * FROM accounts WHERE ID = ?', 'i', $id) : null;
        if ($id && !$existing) {
            app_redirect($self, false, 'That account no longer exists.');
        }
        // Committees already on record (e.g. Finance, Sports) stay allowed for that account.
        $committees = array_merge(ACCOUNT_COMMITTEES, $existing && $existing['Committee'] !== 'None' ? [$existing['Committee']] : []);
        if ($name === '' || strlen($name) > 100) {
            app_redirect($self, false, 'Enter the full name.', $old);
        }
        if (!preg_match('/^[A-Za-z0-9._-]{3,30}$/', $user)) {
            app_redirect($self, false, 'Choose a username of 3 to 30 letters, numbers, dots, dashes or underscores.', $old);
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            app_redirect($self, false, 'Enter a valid email address, or leave it empty.', $old);
        }
        if (!in_array($position, ACCOUNT_POSITIONS, true)) {
            app_redirect($self, false, 'Choose the position.', $old);
        }
        if ($position === 'Barangay Councilor' && !in_array($committee, $committees, true)) {
            app_redirect($self, false, 'Choose the councilor\'s committee.', $old);
        }
        if (!$id && strlen($password) < PASSWORD_MIN) {
            app_redirect($self, false, 'Set a first password of at least ' . PASSWORD_MIN . ' characters.', $old);
        }
        if ($id && $password !== '' && strlen($password) < PASSWORD_MIN) {
            app_redirect($self, false, 'A new password needs at least ' . PASSWORD_MIN . ' characters (leave it empty to keep the current one).', $old);
        }
        if (one_row($db, 'SELECT 1 FROM accounts WHERE Username = ? AND ID <> ?', 'si', $user, $id)) {
            app_redirect($self, false, "The username \"$user\" is already in use.", $old);
        }
        if (in_array($position, ACCOUNT_SINGLE, true) && ($holder = one_row($db, 'SELECT Fullname FROM accounts WHERE Position = ? AND ID <> ?', 'si', $position, $id))) {
            app_redirect($self, false, "There can be only one $position, and {$holder['Fullname']} already holds it.", $old);
        }
        if ($position === 'Barangay Councilor') {
            $count = (int) one_row($db, "SELECT COUNT(*) AS n FROM accounts WHERE Position = 'Barangay Councilor' AND ID <> ?", 'i', $id)['n'];
            if ($count >= ACCOUNT_MAX_COUNCILORS) {
                app_redirect($self, false, 'There are already ' . ACCOUNT_MAX_COUNCILORS . ' councilor accounts, the most allowed.', $old);
            }
            if ($holder = one_row($db, "SELECT Fullname FROM accounts WHERE Position = 'Barangay Councilor' AND Committee = ? AND ID <> ?", 'si', $committee, $id)) {
                app_redirect($self, false, "{$holder['Fullname']} already has the $committee committee.", $old);
            }
        }
        if ($id) {
            run($db, 'UPDATE accounts SET Fullname = ?, Username = ?, Emailaddress = ?, device_Id = ?, Position = ?, Committee = ? WHERE ID = ?',
                'ssssssi', $name, $user, $email, $device, $position, $committee, $id);
            if ($password !== '') {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                run($db, 'UPDATE accounts SET Password = ? WHERE ID = ?', 'si', $hash, $id);
            }
            app_redirect($self, true, "Saved the account of $name." . ($password !== '' ? ' Their password was reset; give them the new one.' : ''));
        }
        $hash = password_hash($password, PASSWORD_DEFAULT);
        run($db, 'INSERT INTO accounts (Fullname, Username, Emailaddress, device_Id, Password, Position, Committee, position_id) VALUES (?, ?, ?, ?, ?, ?, ?, 0)',
            'sssssss', $name, $user, $email, $device, $hash, $position, $committee);
        app_redirect($self, true, "Added the account of $name. They sign in as \"$user\" with the password you set.");
    }
    app_redirect($self, false, '');
}

$flash = app_take_flash();
$reopen = ($flash && !$flash[0] && $flash[2]) ? $flash[2] : null;
$mine = one_row($db, 'SELECT * FROM accounts WHERE ID = ?', 'i', $me);
$others = $isSecretary ? all_rows($db, "SELECT * FROM accounts WHERE ID <> ? ORDER BY FIELD(Position, 'Barangay Captain', 'Barangay Councilor', 'Barangay Treasurer', 'SK Chairman', 'Barangay Health Worker'), Fullname", 'i', $me) : [];
// The Secretary's list, grouped by position: seats per position and which are still open.
$roster = [];
foreach (['Barangay Captain' => 1, 'Barangay Councilor' => ACCOUNT_MAX_COUNCILORS, 'Barangay Treasurer' => 1, 'SK Chairman' => 1, 'Barangay Health Worker' => 0] as $p => $seats) {
    $roster[$p] = ['title' => $p === 'Barangay Councilor' ? 'Barangay Councilors' : ($p === 'Barangay Health Worker' ? 'Barangay Health Workers' : $p), 'seats' => $seats, 'rows' => []];
}
foreach ($others as $a) {
    $key = isset($roster[$a['Position']]) ? $a['Position'] : 'other';
    $roster[$key] ??= ['title' => 'Other positions', 'seats' => 0, 'rows' => []];
    $roster[$key]['rows'][] = $a;
}
$roster['Barangay Councilor']['openCommittees'] = array_values(array_diff(ACCOUNT_COMMITTEES, array_column($roster['Barangay Councilor']['rows'], 'Committee')));
if (isset($roster['other']) && !$roster['other']['rows']) {
    unset($roster['other']);
}
$initials = function ($name) {
    $parts = preg_split('/\s+/', trim(preg_replace('/[^A-Za-z\s]/', ' ', $name)));
    $first = $parts[0] ?? '';
    $last = count($parts) > 1 ? end($parts) : '';
    return strtoupper(substr($first, 0, 1) . substr($last, 0, 1)) ?: '?';
};
$blank = function ($value) {
    return $value !== '' && $value !== '0' ? e($value) : '<span class="text-secondary">&ndash;</span>';
};
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
$v = function ($path) { return filemtime(__DIR__ . '/' . $path); };
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Accounts</title>
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/vendor/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/bmis-theme.css?v=<?php echo $v('assets/css/bmis-theme.css'); ?>">
</head>
<body>
    <?php echo app_alert($flash); ?>

    <section class="account-card mb-4" aria-labelledby="mineHead">
        <div class="account-card-id">
            <span class="account-initials" aria-hidden="true"><?php echo e($initials($mine['Fullname'] ?? '')); ?></span>
            <div>
                <h2 class="account-name" id="mineHead"><?php echo e($mine['Fullname'] ?? ''); ?></h2>
                <div class="account-role"><?php echo e($mine['Position'] ?? ''); ?><?php echo ($mine['Committee'] ?? 'None') !== 'None' ? ' &middot; ' . e($mine['Committee']) . ' committee' : ''; ?></div>
            </div>
        </div>
        <dl class="account-facts">
            <div><dt>Username</dt><dd><?php echo e($mine['Username'] ?? ''); ?></dd></div>
            <div><dt>Email</dt><dd><?php echo $blank($mine['Emailaddress'] ?? ''); ?></dd></div>
            <div><dt>SMS device ID</dt><dd><?php echo $blank($mine['device_Id'] ?? ''); ?></dd></div>
        </dl>
        <div class="account-card-actions">
            <button class="btn btn-sm btn-outline-primary js-mine" type="button"><i class="bi bi-pencil" aria-hidden="true"></i> Edit my details</button>
            <button class="btn btn-sm btn-outline-primary js-password" type="button"><i class="bi bi-key" aria-hidden="true"></i> Change password</button>
        </div>
<?php if (!$isSecretary) { ?>
        <p class="account-note">Your position and committee are set by the Barangay Secretary.</p>
<?php } ?>
    </section>

<?php if ($isSecretary) { ?>
    <div class="card" id="accounts">
        <div class="card-header d-flex flex-wrap align-items-center gap-2">
            <span>Officials with accounts <span class="fw-normal text-secondary"><?php echo count($others); ?></span></span>
            <button class="btn btn-sm btn-primary ms-auto js-account" type="button"><i class="bi bi-plus-lg" aria-hidden="true"></i> Account</button>
        </div>
<?php foreach ($roster as $position => $group) {
        $seats = $group['seats'];
        $filled = count($group['rows']); ?>
        <section class="roster-group" aria-label="<?php echo e($group['title']); ?>">
            <h3 class="roster-head">
                <span><?php echo e($group['title']); ?></span>
<?php if ($seats) { ?>
                <span class="roster-count"><?php echo $filled; ?> of <?php echo $seats; ?></span>
<?php } ?>
            </h3>
<?php foreach ($group['rows'] as $a) {
            $data = ['id' => (string) $a['ID'], 'fullname' => $a['Fullname'], 'username' => $a['Username'], 'email' => $a['Emailaddress'],
                     'device' => $a['device_Id'] === '0' ? '' : $a['device_Id'], 'position' => $a['Position'], 'committee' => $a['Committee']];
            // Committees outside the list open no modules for a councilor (see layout/nav.php).
            $noModules = !bmis_role_module_keys($a['Position'], $a['Committee']); ?>
            <div class="roster-row">
                <span class="account-initials account-initials-sm" aria-hidden="true"><?php echo e($initials($a['Fullname'])); ?></span>
                <div class="roster-who">
                    <div class="fw-semibold"><?php echo e($a['Fullname']); ?></div>
                    <div class="roster-meta"><?php echo e($a['Username']); ?><?php echo $a['Emailaddress'] !== '' ? ' &middot; ' . e($a['Emailaddress']) : ''; ?></div>
                </div>
<?php if ($a['Committee'] !== 'None') { ?>
                <div class="roster-committee">
                    <span class="badge <?php echo $noModules ? 'text-bg-danger' : 'text-bg-success'; ?>"><?php echo e($a['Committee']); ?></span>
<?php if ($noModules) { ?>
                    <div class="small text-danger mt-1">Not a listed committee, so this account opens no modules. Edit to choose one.</div>
<?php } ?>
                </div>
<?php } elseif ($position === 'other') { ?>
                <div class="roster-committee"><span class="badge text-bg-secondary"><?php echo e($a['Position']); ?></span></div>
<?php } ?>
                <div class="roster-actions">
                    <button class="btn btn-sm btn-outline-primary js-account" type="button" data-row="<?php echo e(json_encode($data)); ?>">Edit</button>
                    <button class="btn btn-sm btn-outline-danger js-delete" type="button" data-id="<?php echo (int) $a['ID']; ?>" data-name="<?php echo e($a['Fullname']); ?>" aria-label="Delete the account of <?php echo e($a['Fullname']); ?>"><i class="bi bi-trash" aria-hidden="true"></i></button>
                </div>
            </div>
<?php }
        if ($seats && $filled < $seats) { ?>
            <div class="roster-row roster-vacant">
                <span class="roster-vacant-mark" aria-hidden="true"><i class="bi bi-person-dash"></i></span>
                <div class="roster-who">
                    <div><?php echo $seats - $filled === 1 && $seats === 1 ? 'No account yet' : ($seats - $filled) . ' ' . ($seats - $filled === 1 ? 'seat' : 'seats') . ' without an account'; ?></div>
<?php if ($position === 'Barangay Councilor' && $group['openCommittees']) { ?>
                    <div class="roster-meta">Committees without a councilor: <?php echo e(implode(', ', $group['openCommittees'])); ?></div>
<?php } ?>
                </div>
                <div class="roster-actions">
                    <button class="btn btn-sm btn-outline-primary js-account" type="button" data-row="<?php echo e(json_encode(['position' => $position])); ?>"><i class="bi bi-plus-lg" aria-hidden="true"></i> Add</button>
                </div>
            </div>
<?php }
        if (!$seats && !$filled) { ?>
            <div class="roster-row roster-vacant"><div class="roster-who">None yet.</div>
                <div class="roster-actions"><button class="btn btn-sm btn-outline-primary js-account" type="button" data-row="<?php echo e(json_encode(['position' => $position])); ?>"><i class="bi bi-plus-lg" aria-hidden="true"></i> Add</button></div>
            </div>
<?php } ?>
        </section>
<?php } ?>
    </div>
<?php } ?>

    <!-- My details -->
    <div class="modal fade" id="mineModal" tabindex="-1" aria-labelledby="mineTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="mineForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="mineTitle">Edit my details</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
<?php if ($reopen && $reopen['form'] === 'mine') { ?>
                    <div class="alert alert-danger" role="alert"><?php echo e($flash[1]); ?></div>
<?php } ?>
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="my_details">
                    <div class="mb-3"><label class="form-label required" for="m_fullname">Full name</label><input class="form-control" id="m_fullname" name="fullname" maxlength="100" required></div>
                    <div class="mb-3"><label class="form-label" for="m_email">Email</label><input class="form-control" type="email" id="m_email" name="email" maxlength="100"></div>
                    <div><label class="form-label" for="m_device">SMS device ID</label><input class="form-control" id="m_device" name="device" maxlength="100"><div class="form-text">Only if you send announcements by SMS from a phone.</div></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Change password -->
    <div class="modal fade" id="passwordModal" tabindex="-1" aria-labelledby="passwordTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="passwordForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="passwordTitle">Change password</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
<?php if ($reopen && $reopen['form'] === 'password') { ?>
                    <div class="alert alert-danger" role="alert"><?php echo e($flash[1]); ?></div>
<?php } ?>
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="my_password">
                    <div class="mb-3"><label class="form-label required" for="p_current">Current password</label><input class="form-control" type="password" id="p_current" name="current" required autocomplete="current-password"></div>
                    <div class="mb-3"><label class="form-label required" for="p_new">New password</label><input class="form-control" type="password" id="p_new" name="new" required minlength="<?php echo PASSWORD_MIN; ?>" autocomplete="new-password"><div class="form-text">At least <?php echo PASSWORD_MIN; ?> characters.</div></div>
                    <div><label class="form-label required" for="p_confirm">New password again</label><input class="form-control" type="password" id="p_confirm" name="confirm" required minlength="<?php echo PASSWORD_MIN; ?>" autocomplete="new-password"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Change password</button>
                </div>
            </form>
        </div>
    </div>

<?php if ($isSecretary) { ?>
    <!-- Add / edit another account -->
    <div class="modal fade" id="accountModal" tabindex="-1" aria-labelledby="accountTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="accountForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="accountTitle">Add account</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
<?php if ($reopen && $reopen['form'] === 'account') { ?>
                    <div class="alert alert-danger" role="alert"><?php echo e($flash[1]); ?></div>
<?php } ?>
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="id" value="0">
                    <div class="row g-3">
                        <div class="col-sm-7"><label class="form-label required" for="a_fullname">Full name</label><input class="form-control" id="a_fullname" name="fullname" maxlength="100" required></div>
                        <div class="col-sm-5"><label class="form-label required" for="a_username">Username</label><input class="form-control" id="a_username" name="username" maxlength="30" pattern="[A-Za-z0-9._\-]{3,30}" title="3 to 30 letters, numbers, dots, dashes or underscores" required autocomplete="off"></div>
                        <div class="col-sm-6">
                            <label class="form-label required" for="a_position">Position</label>
                            <select class="form-select" id="a_position" name="position" required>
                                <option value="">Choose</option>
<?php foreach (ACCOUNT_POSITIONS as $p) { ?>
                                <option><?php echo e($p); ?></option>
<?php } ?>
                            </select>
                        </div>
                        <div class="col-sm-6" id="committeeField">
                            <label class="form-label required" for="a_committee">Committee</label>
                            <select class="form-select" id="a_committee" name="committee">
                                <option value="">Choose</option>
<?php foreach (ACCOUNT_COMMITTEES as $c) { ?>
                                <option><?php echo e($c); ?></option>
<?php } ?>
                            </select>
                        </div>
                        <div class="col-sm-6"><label class="form-label" for="a_email">Email</label><input class="form-control" type="email" id="a_email" name="email" maxlength="100"></div>
                        <div class="col-sm-6"><label class="form-label" for="a_device">SMS device ID</label><input class="form-control" id="a_device" name="device" maxlength="100"></div>
                        <div class="col-sm-6">
                            <label class="form-label" for="a_password" id="passwordLabel">Password</label>
                            <input class="form-control" type="password" id="a_password" name="password" minlength="<?php echo PASSWORD_MIN; ?>" autocomplete="new-password">
                            <div class="form-text" id="passwordHelp"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="accountSave">Add account</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Confirm delete -->
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="confirmForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="confirmTitle">Delete account</h2>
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
                    <button type="submit" class="btn btn-danger"><i class="bi bi-trash" aria-hidden="true"></i> Delete account</button>
                </div>
            </form>
        </div>
    </div>
<?php } ?>

<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    var modal = function (id) { return bootstrap.Modal.getOrCreateInstance(document.getElementById(id)); };
    var mine = <?php echo json_encode(['fullname' => $mine['Fullname'] ?? '', 'email' => $mine['Emailaddress'] ?? '', 'device' => ($mine['device_Id'] ?? '') === '0' ? '' : ($mine['device_Id'] ?? '')], $jsonFlags); ?>;
    var af = document.getElementById('accountForm');

    function fill(form, v) {
        Object.keys(v).forEach(function (k) { if (form.elements[k]) form.elements[k].value = v[k]; });
    }
    // The committee only applies to councilors.
    function syncCommittee() {
        var councilor = af.elements.position.value === 'Barangay Councilor';
        document.getElementById('committeeField').hidden = !councilor;
        af.elements.committee.required = councilor;
    }
    function openAccount(v) {
        var editing = v.id && v.id !== '0';
        fill(af, Object.assign({ id: '0', fullname: '', username: '', email: '', device: '', position: '', committee: '', password: '' }, v));
        // Keep a committee already on record (e.g. Finance) selectable for that account.
        var sel = af.elements.committee;
        if (v.committee && v.committee !== 'None' && !Array.prototype.some.call(sel.options, function (o) { return o.value === v.committee; })) {
            sel.add(new Option(v.committee, v.committee)); sel.value = v.committee;
        }
        if (v.committee === 'None') sel.value = '';
        af.elements.password.value = '';
        af.elements.password.required = !editing;
        document.getElementById('passwordLabel').textContent = editing ? 'New password' : 'First password';
        document.getElementById('passwordLabel').classList.toggle('required', !editing);
        document.getElementById('passwordHelp').textContent = editing ? 'Leave empty to keep their current password.' : 'At least <?php echo PASSWORD_MIN; ?> characters. Give it to them; they can change it under My account.';
        document.getElementById('accountTitle').textContent = editing ? 'Edit account' : 'Add account';
        document.getElementById('accountSave').textContent = editing ? 'Save changes' : 'Add account';
        syncCommittee();
        modal('accountModal').show();
    }
    if (af) af.elements.position.addEventListener('change', syncCommittee);

    document.querySelectorAll('.modal').forEach(function (el) {
        el.addEventListener('shown.bs.modal', function () { var f = el.querySelector('input:not([type=hidden]), select'); if (f) f.focus(); });
        el.addEventListener('hidden.bs.modal', function () { var a = el.querySelector('.modal-body > .alert'); if (a) a.remove(); });
    });

    document.addEventListener('click', function (ev) {
        var b = ev.target.closest('button');
        if (!b) return;
        if (b.classList.contains('js-mine')) {
            fill(document.getElementById('mineForm'), mine);
            modal('mineModal').show();
        } else if (b.classList.contains('js-password')) {
            document.getElementById('passwordForm').reset();
            modal('passwordModal').show();
        } else if (b.classList.contains('js-account')) {
            openAccount(b.dataset.row ? JSON.parse(b.dataset.row) : {});
        } else if (b.classList.contains('js-delete')) {
            document.getElementById('confirmForm').elements.id.value = b.dataset.id;
            document.getElementById('confirmText').textContent = 'Delete the account of ' + b.dataset.name + '? They will no longer be able to sign in. Records they made stay.';
            modal('confirmModal').show();
        }
    });
<?php if ($reopen && $reopen['form'] === 'mine') { ?>
    fill(document.getElementById('mineForm'), <?php echo json_encode($reopen, $jsonFlags); ?>);
    modal('mineModal').show();
<?php } elseif ($reopen && $reopen['form'] === 'password') { ?>
    modal('passwordModal').show();
<?php } elseif ($reopen && $reopen['form'] === 'account') { ?>
    openAccount(<?php echo json_encode($reopen, $jsonFlags); ?>);
<?php } ?>
})();
</script>
</body>
</html>
