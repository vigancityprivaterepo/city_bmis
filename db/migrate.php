<?php
// Brings a database up to date: loads db/bmis_db.sql into an empty database, then applies
// every file in db/migrations/ that has not been applied yet, in filename order. Applied
// files are recorded in the schema_migrations table, so running this again is safe.
// The work is done by db/migrate_lib.php.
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
require __DIR__ . '/migrate_lib.php';

$mode = $argv[1] ?? '';
if (!in_array($mode, ['', '--baseline', '--status', '--with-demo'], true)) {
    fwrite(STDERR, "Usage: php db/migrate.php [--baseline|--status|--with-demo]\n");
    exit(2);
}

$db = mysqli_init();
if (!@$db->real_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT)) {
    fwrite(STDERR, 'migrate: cannot connect to ' . DB_NAME . ' on ' . DB_HOST . ': ' . mysqli_connect_error() . "\n");
    exit(1);
}
$db->set_charset('utf8mb4');

if ($mode === '--status') {
    $applied = bmis_applied_migrations($db);
    foreach (bmis_migration_files() as $f) {
        echo (isset($applied[basename($f)]) ? 'applied  ' : 'pending  ') . basename($f) . "\n";
    }
    exit(0);
}

try {
    bmis_migrate($db, DB_NAME, $mode === '--baseline' ? 'baseline' : '', $mode === '--with-demo', function ($m) { echo $m, "\n"; });
} catch (RuntimeException $e) {
    fwrite(STDERR, 'migrate: ' . $e->getMessage() . "\n");
    exit(1);
}
