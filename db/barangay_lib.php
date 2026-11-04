<?php
// The central list of barangays (one database each) and the MIS accounts that manage it,
// in the database DB_CENTRAL. Used by db/barangay.php (command line) and admin/ (web).
// Errors throw RuntimeException.
require_once __DIR__ . '/migrate_lib.php';

const BMIS_CODE_PATTERN = '/^[a-z0-9][a-z0-9-]{0,39}$/';

// A connection to the database server (no database selected).
function bmis_server() {
    $server = mysqli_init();
    if (!@$server->real_connect(DB_HOST, DB_USER, DB_PASS, null, DB_PORT)) {
        throw new RuntimeException('cannot connect to the database server: ' . mysqli_connect_error());
    }
    $server->set_charset('utf8mb4');
    return $server;
}

function bmis_central_name() {
    return '`' . str_replace('`', '', DB_CENTRAL) . '`';
}

function bmis_db_exists(mysqli $server, $name) {
    $st = $server->prepare('SELECT 1 FROM information_schema.schemata WHERE schema_name = ?');
    $st->bind_param('s', $name);
    $st->execute();
    return (bool) $st->get_result()->fetch_row();
}

function bmis_central_ready(mysqli $server) {
    $st = $server->prepare("SELECT 1 FROM information_schema.tables WHERE table_schema = ? AND table_name = 'barangay'");
    $name = DB_CENTRAL;
    $st->bind_param('s', $name);
    $st->execute();
    return (bool) $st->get_result()->fetch_row();
}

function bmis_central_init(mysqli $server) {
    $c = bmis_central_name();
    $ok = $server->query("CREATE DATABASE IF NOT EXISTS $c CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci")
        && $server->query("CREATE TABLE IF NOT EXISTS $c.barangay (
            code VARCHAR(40) NOT NULL PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            db_name VARCHAR(64) NOT NULL UNIQUE,
            active TINYINT(1) NOT NULL DEFAULT 1,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4")
        && $server->query("CREATE TABLE IF NOT EXISTS $c.mis_account (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(60) NOT NULL UNIQUE,
            fullname VARCHAR(120) NOT NULL,
            password VARCHAR(255) NOT NULL,
            active TINYINT(1) NOT NULL DEFAULT 1,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    if (!$ok) {
        throw new RuntimeException($server->error);
    }
}

function bmis_barangay_get(mysqli $server, $code) {
    $c = bmis_central_name();
    $st = $server->prepare("SELECT code, name, db_name, active, created_at FROM $c.barangay WHERE code = ?");
    $st->bind_param('s', $code);
    $st->execute();
    return $st->get_result()->fetch_assoc() ?: null;
}

// Adds a barangay. Without $existingDb a new database bmis_<code> is created from the
// clean start, named after the barangay, with a one-off admin password, returned as
// 'password'. With $existingDb that database is registered as it is.
function bmis_barangay_add(mysqli $server, $code, $name, $existingDb = '', ?callable $log = null) {
    $log = $log ?: function ($m) {};
    $code = strtolower(trim((string) $code));
    $name = trim((string) $name);
    if (!preg_match(BMIS_CODE_PATTERN, $code)) {
        throw new RuntimeException('The code may use only a-z, 0-9 and -, starting with a letter or digit (at most 40).');
    }
    if ($name === '') {
        throw new RuntimeException('Type the barangay name.');
    }
    if (file_exists(dirname(__DIR__) . '/' . $code)) {
        throw new RuntimeException("\"$code\" is the name of a folder or file of BMIS; choose another code.");
    }
    if (bmis_barangay_get($server, $code)) {
        throw new RuntimeException("\"$code\" is already in the list.");
    }
    $password = null;
    if ($existingDb !== '') {
        if (!bmis_db_exists($server, $existingDb)) {
            throw new RuntimeException("Database $existingDb does not exist.");
        }
        $dbName = $existingDb;
    } else {
        $dbName = 'bmis_' . str_replace('-', '_', $code);
        if (bmis_db_exists($server, $dbName)) {
            throw new RuntimeException("Database $dbName already exists; register it with --db=$dbName.");
        }
        if (!$server->query("CREATE DATABASE `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci")) {
            throw new RuntimeException($server->error);
        }
        $log("Created database $dbName.");
        $db = new mysqli(DB_HOST, DB_USER, DB_PASS, $dbName, DB_PORT);
        $db->set_charset('utf8mb4');
        bmis_migrate($db, $dbName, '', false, $log);
        // The barangay's own name in its address, and a one-off password for the first login.
        $password = bin2hex(random_bytes(5));
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $st = $db->prepare("UPDATE brgy_address_info SET brgy_Name = ? WHERE caller_Code = 'setter'");
        $st->bind_param('s', $name);
        $st->execute();
        $st = $db->prepare("UPDATE accounts SET Password = ? WHERE Username = 'admin'");
        $st->bind_param('s', $hash);
        $st->execute();
        $db->close();
    }
    $c = bmis_central_name();
    $st = $server->prepare("INSERT INTO $c.barangay (code, name, db_name) VALUES (?, ?, ?)");
    $st->bind_param('sss', $code, $name, $dbName);
    if (!$st->execute()) {
        throw new RuntimeException($server->error);
    }
    return ['code' => $code, 'name' => $name, 'db' => $dbName, 'password' => $password];
}

// Every barangay, with counts read from its own database.
function bmis_barangay_list(mysqli $server) {
    $c = bmis_central_name();
    $res = $server->query("SELECT code, name, db_name, active, created_at FROM $c.barangay ORDER BY name");
    $rows = [];
    while ($res && $row = $res->fetch_assoc()) {
        $d = '`' . str_replace('`', '', $row['db_name']) . '`';
        $r = $server->query("SELECT (SELECT COUNT(*) FROM $d.resident_detail WHERE Status = 'Active' AND res_ID NOT IN (SELECT res_ID FROM $d.resident_death)),
                                    (SELECT COUNT(*) FROM $d.accounts)");
        [$row['residents'], $row['accounts']] = $r ? array_map('intval', $r->fetch_row()) : [null, null];
        $a = $server->query("SELECT Username FROM $d.accounts WHERE position_id = 3 ORDER BY ID LIMIT 1");
        $row['admin_username'] = ($a && ($ar = $a->fetch_row())) ? $ar[0] : null;
        $rows[] = $row;
    }
    return $rows;
}

// The barangay's admin login: the account the clean start creates as "admin"
// (position_id 3; accounts added later in Accounts have 0). Null if there is none.
function bmis_barangay_admin_get(mysqli $server, $code) {
    $b = bmis_barangay_get($server, $code);
    if (!$b) {
        return null;
    }
    $d = '`' . str_replace('`', '', $b['db_name']) . '`';
    $res = $server->query("SELECT ID, Username, Fullname FROM $d.accounts WHERE position_id = 3 ORDER BY ID LIMIT 1");
    $row = $res ? $res->fetch_assoc() : null;
    return $row ? ['id' => (int) $row['ID'], 'username' => $row['Username'], 'fullname' => $row['Fullname'], 'db' => $b['db_name']] : null;
}

// Changes the username and, unless $password is '', the password of the barangay's
// admin login. Returns the account as bmis_barangay_admin_get gives it.
function bmis_barangay_admin_set(mysqli $server, $code, $username, $password) {
    $acc = bmis_barangay_admin_get($server, $code);
    if (!$acc) {
        throw new RuntimeException("Barangay \"$code\" has no admin account.");
    }
    $username = trim((string) $username);
    $password = (string) $password;
    if ($username === '' || strlen($username) > 100) {
        throw new RuntimeException('Type a username of at most 100 characters.');
    }
    if ($password !== '' && strlen($password) < 8) {
        throw new RuntimeException('A new password needs at least 8 characters (leave it empty to keep the current one).');
    }
    $d = '`' . str_replace('`', '', $acc['db']) . '`';
    $st = $server->prepare("SELECT 1 FROM $d.accounts WHERE Username = ? AND ID <> ?");
    $st->bind_param('si', $username, $acc['id']);
    $st->execute();
    if ($st->get_result()->fetch_row()) {
        throw new RuntimeException("The username \"$username\" is already used by another account of this barangay.");
    }
    $st = $server->prepare("UPDATE $d.accounts SET Username = ? WHERE ID = ?");
    $st->bind_param('si', $username, $acc['id']);
    $st->execute();
    if ($password !== '') {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $st = $server->prepare("UPDATE $d.accounts SET Password = ? WHERE ID = ?");
        $st->bind_param('si', $hash, $acc['id']);
        $st->execute();
    }
    $acc['username'] = $username;
    return $acc;
}

function bmis_barangay_set_active(mysqli $server, $code, $active) {
    $c = bmis_central_name();
    $active = $active ? 1 : 0;
    $st = $server->prepare("UPDATE $c.barangay SET active = ? WHERE code = ?");
    $st->bind_param('is', $active, $code);
    $st->execute();
    return $st->affected_rows > 0;
}

// New MIS account with a random password, returned once.
function bmis_mis_user_add(mysqli $server, $username, $fullname) {
    $username = trim((string) $username);
    $fullname = trim((string) $fullname);
    if (!preg_match('/^[A-Za-z0-9._-]{3,60}$/', $username) || $fullname === '') {
        throw new RuntimeException('Username: 3 to 60 letters, digits, dot, dash or underscore; and a full name.');
    }
    $password = bin2hex(random_bytes(6));
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $c = bmis_central_name();
    $st = $server->prepare("INSERT INTO $c.mis_account (username, fullname, password) VALUES (?, ?, ?)");
    $st->bind_param('sss', $username, $fullname, $hash);
    if (!$st->execute()) {
        throw new RuntimeException($server->errno === 1062 ? "\"$username\" already exists." : $server->error);
    }
    return $password;
}

function bmis_mis_login(mysqli $server, $username, $password) {
    $c = bmis_central_name();
    $st = $server->prepare("SELECT id, username, fullname, password FROM $c.mis_account WHERE username = ? AND active = 1");
    $st->bind_param('s', $username);
    $st->execute();
    $row = $st->get_result()->fetch_assoc();
    return ($row && password_verify((string) $password, $row['password'])) ? $row : null;
}
