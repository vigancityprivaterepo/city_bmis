<?php
// Brings one barangay database up to date. Used by db/migrate.php (command line),
// db/barangay.php and the MIS admin page, so a barangay can be created from either.
//   - an empty database gets db/bmis_db.sql (the clean Vigan start)
//   - every file in db/migrations/ not yet listed in schema_migrations is applied, in
//     filename order, and recorded there
// Errors throw RuntimeException; progress lines go to $log.

function bmis_run_sql_file(mysqli $db, $file) {
    $sql = file_get_contents($file);
    if (!$db->multi_query($sql)) {
        throw new RuntimeException(basename($file) . ': ' . $db->error);
    }
    do {
        if ($res = $db->store_result()) {
            $res->free();
        }
        if ($db->errno) {
            throw new RuntimeException(basename($file) . ': ' . $db->error);
        }
    } while ($db->more_results() && $db->next_result());
    if ($db->errno) {
        throw new RuntimeException(basename($file) . ': ' . $db->error);
    }
    // bmis_db.sql turns autocommit off; without this the migration records written
    // afterwards would sit in an open transaction and be lost when the connection ends.
    if (!$db->query('SET autocommit = 1')) {
        throw new RuntimeException($db->error);
    }
}

// PHP migrations run in this process on $db (they reuse an existing $db; see db.php).
function bmis_run_php_migration(mysqli $db, $file) {
    if (!defined('BMIS_MIGRATING')) {
        define('BMIS_MIGRATING', true);
    }
    ob_start();
    try {
        (function () use ($db, $file) {
            require $file;
        })();
    } finally {
        $out = trim((string) ob_get_clean());
    }
    return $out;
}

function bmis_migration_files() {
    $files = glob(__DIR__ . '/migrations/*.{sql,php}', GLOB_BRACE);
    sort($files, SORT_STRING);
    return $files;
}

// filename => true for the migrations recorded as applied.
function bmis_applied_migrations(mysqli $db) {
    $applied = [];
    $res = $db->query('SELECT filename FROM schema_migrations');
    foreach ($res ? $res->fetch_all() : [] as $r) {
        $applied[$r[0]] = true;
    }
    return $applied;
}

// $mode: '' to apply, 'baseline' to record without running. Returns the number handled.
function bmis_migrate(mysqli $db, $dbName, $mode = '', $withDemo = false, ?callable $log = null) {
    $log = $log ?: function ($m) {};
    $tables = [];
    foreach ($db->query('SHOW TABLES')->fetch_all() as $t) {
        $tables[] = strtolower($t[0]);
    }
    $fresh = false;
    if (!in_array('schema_migrations', $tables, true)) {
        if ($tables && $mode !== 'baseline') {
            throw new RuntimeException("$dbName already has tables but no migration record.\n"
                . "If its migrations were applied by hand, run: php db/migrate.php --baseline");
        }
        if (!$db->query('CREATE TABLE schema_migrations (filename VARCHAR(190) NOT NULL PRIMARY KEY, applied_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4')) {
            throw new RuntimeException($db->error);
        }
        if (!$tables) {
            $fresh = true;
            $log("Loading db/bmis_db.sql into empty database $dbName");
            bmis_run_sql_file($db, __DIR__ . '/bmis_db.sql');
        }
    }

    $applied = bmis_applied_migrations($db);
    $pending = array_values(array_filter(bmis_migration_files(), function ($f) use ($applied) { return !isset($applied[basename($f)]); }));
    $record = $db->prepare('INSERT INTO schema_migrations (filename) VALUES (?)');
    foreach ($pending as $file) {
        $name = basename($file);
        if ($mode !== 'baseline') {
            $log("Applying $name");
            if (substr($name, -4) === '.php') {
                $out = bmis_run_php_migration($db, $file);
                if ($out !== '') {
                    $log($out);
                }
            } else {
                bmis_run_sql_file($db, $file);
            }
        }
        $record->bind_param('s', $name);
        if (!$record->execute()) {
            throw new RuntimeException($db->error);
        }
    }
    $log(($mode === 'baseline' ? 'Recorded ' : 'Applied ') . count($pending) . " migration(s) on $dbName.");

    if ($withDemo) {
        if (!$fresh) {
            $log("Demo data not loaded: $dbName was not empty.");
        } else {
            $log('Loading db/demo_data.sql');
            bmis_run_sql_file($db, __DIR__ . '/demo_data.sql');
            // The demo logins are stored as typed (password = username); hash them like real ones.
            $out = bmis_run_php_migration($db, __DIR__ . '/migrations/2026_10_28_03_hash_account_passwords.php');
            if ($out !== '') {
                $log($out);
            }
        }
    }
    return count($pending);
}
