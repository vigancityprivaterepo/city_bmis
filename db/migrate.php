<?php
// Brings a database up to date: loads db/bmis_db.sql into an empty database, then applies
// every file in db/migrations/ that has not been applied yet, in filename order. Applied
// files are recorded in the schema_migrations table, so running this again is safe.
//
//   php db/migrate.php             update the database named by DB_NAME
//   php db/migrate.php --baseline  record every migration as applied without running it,
//                                  for a database that was migrated by hand before this
//                                  runner existed (e.g. an XAMPP install)
//   php db/migrate.php --status    list applied and pending migrations
//   php db/migrate.php --with-demo on a new, empty database only: also load db/demo_data.sql
//                                  (demo residents and logins used by tests/*.php)
if (PHP_SAPI !== 'cli') {
    exit("Run from the command line.\n");
}
require __DIR__ . '/../config.php';

$mode = $argv[1] ?? '';
$withDemo = $mode === '--with-demo';
if ($withDemo) {
    $mode = '';
}
if (!in_array($mode, ['', '--baseline', '--status'], true)) {
    fwrite(STDERR, "Usage: php db/migrate.php [--baseline|--status|--with-demo]\n");
    exit(2);
}

function fail($msg) {
    fwrite(STDERR, "migrate: $msg\n");
    exit(1);
}

// Runs a file of SQL statements; stops at the first error.
function run_sql_file(mysqli $db, $file) {
    $sql = file_get_contents($file);
    if (!$db->multi_query($sql)) {
        fail(basename($file) . ': ' . $db->error);
    }
    do {
        if ($res = $db->store_result()) {
            $res->free();
        }
        if ($db->errno) {
            fail(basename($file) . ': ' . $db->error);
        }
    } while ($db->more_results() && $db->next_result());
    if ($db->errno) {
        fail(basename($file) . ': ' . $db->error);
    }
    // bmis_db.sql turns autocommit off; without this the migration records written
    // afterwards would sit in an open transaction and be lost when the script ends.
    $db->query('SET autocommit = 1') or fail($db->error);
}

$db = mysqli_init();
if (!@$db->real_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT)) {
    fail('cannot connect to ' . DB_NAME . ' on ' . DB_HOST . ': ' . mysqli_connect_error());
}
$db->set_charset('utf8mb4');

$tables = [];
foreach ($db->query('SHOW TABLES')->fetch_all() as $t) {
    $tables[] = strtolower($t[0]);
}
$tracked = in_array('schema_migrations', $tables, true);
$files = glob(__DIR__ . '/migrations/*.{sql,php}', GLOB_BRACE);
sort($files, SORT_STRING);

if (!$tracked) {
    if ($tables && $mode !== '--baseline') {
        fail(DB_NAME . " already has tables but no migration record.\n"
            . "If its migrations were applied by hand, run: php db/migrate.php --baseline");
    }
    $db->query('CREATE TABLE schema_migrations (filename VARCHAR(190) NOT NULL PRIMARY KEY, applied_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4')
        or fail($db->error);
    if (!$tables) {
        $fresh = true;
        echo "Loading db/bmis_db.sql into empty database " . DB_NAME . "\n";
        run_sql_file($db, __DIR__ . '/bmis_db.sql');
    }
}

$applied = [];
foreach ($db->query('SELECT filename FROM schema_migrations')->fetch_all() as $r) {
    $applied[$r[0]] = true;
}

$pending = array_filter($files, function ($f) use ($applied) { return !isset($applied[basename($f)]); });
if ($mode === '--status') {
    foreach ($files as $f) {
        echo (isset($applied[basename($f)]) ? 'applied  ' : 'pending  ') . basename($f) . "\n";
    }
    exit(0);
}

$record = $db->prepare('INSERT INTO schema_migrations (filename) VALUES (?)');
foreach ($pending as $file) {
    $name = basename($file);
    if ($mode !== '--baseline') {
        echo "Applying $name\n";
        if (substr($name, -4) === '.php') {
            // PHP migrations are standalone scripts that open their own connection.
            passthru(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($file), $code);
            if ($code !== 0) {
                fail("$name exited with code $code");
            }
        } else {
            run_sql_file($db, $file);
        }
    }
    $record->bind_param('s', $name);
    $record->execute() or fail($db->error);
}
echo ($mode === '--baseline' ? 'Recorded ' : 'Applied ') . count($pending) . ' migration(s) on ' . DB_NAME . ".\n";

if ($withDemo) {
    if (empty($fresh)) {
        echo "Demo data not loaded: " . DB_NAME . " was not empty.\n";
        exit(0);
    }
    echo "Loading db/demo_data.sql\n";
    run_sql_file($db, __DIR__ . '/demo_data.sql');
    // The demo logins are stored as typed (password = username); hash them like real ones.
    passthru(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(__DIR__ . '/migrations/2026_10_28_03_hash_account_passwords.php'), $code);
    if ($code !== 0) {
        fail('hashing the demo passwords failed');
    }
}
