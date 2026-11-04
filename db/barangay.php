<?php
// Manages the barangays served by this BMIS: each has a code (its address,
// .../BMIS-master/<code>/), a name and its own database. The list lives in the central
// database (DB_CENTRAL, default bmis_central). Run from the project root:
//
//   php db/barangay.php init                       create the central database and list
//   php db/barangay.php add <code> "<Name>"        new barangay: creates bmis_<code> from
//                                                  db/bmis_db.sql and the migrations, and
//                                                  prints the first login
//   php db/barangay.php add <code> "<Name>" --db=<existing database>
//                                                  register a database that already exists
//                                                  (e.g. add mindoro "Mindoro" --db=bmis_db)
//   php db/barangay.php list
//   php db/barangay.php disable <code>             block its address; data is kept
//   php db/barangay.php enable <code>
//   php db/barangay.php migrate-all                apply new migrations to every barangay
if (PHP_SAPI !== 'cli') {
    exit("Run from the command line.\n");
}
require __DIR__ . '/../config.php';

function out($msg) { echo $msg, "\n"; }
function fail($msg) { fwrite(STDERR, "barangay: $msg\n"); exit(1); }

$server = mysqli_init();
if (!@$server->real_connect(DB_HOST, DB_USER, DB_PASS, null, DB_PORT)) {
    fail('cannot connect to the database server: ' . mysqli_connect_error());
}
$server->set_charset('utf8mb4');
$central = '`' . str_replace('`', '', DB_CENTRAL) . '`';

function central_ready(mysqli $server) {
    $r = $server->query("SELECT 1 FROM information_schema.tables WHERE table_schema = '" . $server->real_escape_string(DB_CENTRAL) . "' AND table_name = 'barangay'");
    return $r && $r->num_rows === 1;
}
function db_exists(mysqli $server, $name) {
    $r = $server->query("SELECT 1 FROM information_schema.schemata WHERE schema_name = '" . $server->real_escape_string($name) . "'");
    return $r && $r->num_rows === 1;
}
// Runs db/migrate.php against one database; returns its exit code.
function migrate_db($dbName, $flag = '') {
    $env = 'DB_NAME=' . $dbName;
    putenv($env);
    passthru(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(__DIR__ . '/migrate.php') . ($flag ? ' ' . $flag : ''), $code);
    return $code;
}

$cmd = $argv[1] ?? '';
switch ($cmd) {
    case 'init':
        $server->query("CREATE DATABASE IF NOT EXISTS $central CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci") or fail($server->error);
        $server->query("CREATE TABLE IF NOT EXISTS $central.barangay (
            code VARCHAR(40) NOT NULL PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            db_name VARCHAR(64) NOT NULL UNIQUE,
            active TINYINT(1) NOT NULL DEFAULT 1,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4") or fail($server->error);
        out('Central list ready in ' . DB_CENTRAL . '.');
        break;

    case 'add':
        central_ready($server) or fail('run "php db/barangay.php init" first');
        $code = strtolower(trim($argv[2] ?? ''));
        $name = trim($argv[3] ?? '');
        $existing = '';
        foreach (array_slice($argv, 4) as $a) {
            if (strpos($a, '--db=') === 0) {
                $existing = substr($a, 5);
            }
        }
        if (!preg_match('/^[a-z0-9][a-z0-9-]{0,39}$/', $code) || $name === '') {
            fail('usage: add <code> "<Name>" [--db=<database>]; the code uses a-z, 0-9 and -');
        }
        if (file_exists(dirname(__DIR__) . '/' . $code)) {
            fail("\"$code\" is the name of a folder or file of BMIS; choose another code");
        }
        $st = $server->prepare("SELECT 1 FROM $central.barangay WHERE code = ?");
        $st->bind_param('s', $code);
        $st->execute();
        if ($st->get_result()->num_rows) {
            fail("\"$code\" is already in the list");
        }
        if ($existing !== '') {
            db_exists($server, $existing) or fail("database $existing does not exist");
            $dbName = $existing;
            $password = null;
        } else {
            $dbName = 'bmis_' . str_replace('-', '_', $code);
            if (db_exists($server, $dbName)) {
                fail("database $dbName already exists; to use it, add --db=$dbName");
            }
            $server->query("CREATE DATABASE `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci") or fail($server->error);
            out("Created database $dbName.");
            if (migrate_db($dbName) !== 0) {
                fail("setting up $dbName failed; it was left in place for inspection");
            }
            // The barangay's own name in its address, and a one-off password for the first login.
            $password = bin2hex(random_bytes(5));
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $db = new mysqli(DB_HOST, DB_USER, DB_PASS, $dbName, DB_PORT);
            $db->set_charset('utf8mb4');
            $st = $db->prepare("UPDATE brgy_address_info SET brgy_Name = ? WHERE caller_Code = 'setter'");
            $st->bind_param('s', $name);
            $st->execute();
            $st = $db->prepare("UPDATE accounts SET Password = ? WHERE Username = 'admin'");
            $st->bind_param('s', $hash);
            $st->execute();
        }
        $st = $server->prepare("INSERT INTO $central.barangay (code, name, db_name) VALUES (?, ?, ?)");
        $st->bind_param('sss', $code, $name, $dbName);
        $st->execute() or fail($server->error);
        out("Added $name: address .../$code/ uses database $dbName.");
        if ($password !== null) {
            out("First login: admin / $password  (change it after logging in)");
        }
        break;

    case 'list':
        central_ready($server) or fail('run "php db/barangay.php init" first');
        $r = $server->query("SELECT code, name, db_name, active, created_at FROM $central.barangay ORDER BY name");
        out(sprintf('%-16s %-24s %-20s %-9s %s', 'CODE', 'NAME', 'DATABASE', 'STATUS', 'ADDED'));
        while ($row = $r->fetch_assoc()) {
            out(sprintf('%-16s %-24s %-20s %-9s %s', $row['code'], $row['name'], $row['db_name'], $row['active'] ? 'active' : 'disabled', $row['created_at']));
        }
        break;

    case 'disable':
    case 'enable':
        central_ready($server) or fail('run "php db/barangay.php init" first');
        $code = strtolower(trim($argv[2] ?? ''));
        $active = $cmd === 'enable' ? 1 : 0;
        $st = $server->prepare("UPDATE $central.barangay SET active = ? WHERE code = ?");
        $st->bind_param('is', $active, $code);
        $st->execute();
        $st->affected_rows || fail("no change: \"$code\" is not in the list or is already {$cmd}d");
        out("$code {$cmd}d.");
        break;

    case 'migrate-all':
        central_ready($server) or fail('run "php db/barangay.php init" first');
        $r = $server->query("SELECT code, db_name FROM $central.barangay ORDER BY code");
        $failed = 0;
        while ($row = $r->fetch_assoc()) {
            out("== {$row['code']} ({$row['db_name']})");
            if (migrate_db($row['db_name']) !== 0) {
                $failed++;
            }
        }
        exit($failed ? 1 : 0);

    default:
        fail('commands: init | add <code> "<Name>" [--db=<database>] | list | disable <code> | enable <code> | migrate-all');
}
