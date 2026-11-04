<?php
// Manages the barangays served by this BMIS from the command line (the MIS admin page,
// admin/, does the same on the web). Each barangay has a code (its address,
// .../BMIS-master/<code>/), a name and its own database; the list and the MIS accounts
// are in the central database (DB_CENTRAL, default bmis_central). Run from the project root:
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
//   php db/barangay.php mis-user <username> "<Full name>"
//                                                  MIS account for the admin page; prints
//                                                  its password once
if (PHP_SAPI !== 'cli') {
    exit("Run from the command line.\n");
}
require __DIR__ . '/../config.php';
require __DIR__ . '/barangay_lib.php';

function out($msg) { echo $msg, "\n"; }

$cmd = $argv[1] ?? '';
try {
    $server = bmis_server();
    if ($cmd !== 'init' && !bmis_central_ready($server)) {
        throw new RuntimeException('run "php db/barangay.php init" first');
    }
    switch ($cmd) {
        case 'init':
            bmis_central_init($server);
            out('Central list ready in ' . DB_CENTRAL . '.');
            break;

        case 'add':
            $existing = '';
            foreach (array_slice($argv, 4) as $a) {
                if (strpos($a, '--db=') === 0) {
                    $existing = substr($a, 5);
                }
            }
            $b = bmis_barangay_add($server, $argv[2] ?? '', $argv[3] ?? '', $existing, 'out');
            out("Added {$b['name']}: address .../{$b['code']}/ uses database {$b['db']}.");
            if ($b['password'] !== null) {
                out("First login: admin / {$b['password']}  (change it after logging in)");
            }
            break;

        case 'list':
            out(sprintf('%-16s %-24s %-20s %-9s %-10s %s', 'CODE', 'NAME', 'DATABASE', 'STATUS', 'RESIDENTS', 'ADDED'));
            foreach (bmis_barangay_list($server) as $row) {
                out(sprintf('%-16s %-24s %-20s %-9s %-10s %s', $row['code'], $row['name'], $row['db_name'], $row['active'] ? 'active' : 'disabled', $row['residents'] ?? '?', $row['created_at']));
            }
            break;

        case 'disable':
        case 'enable':
            $code = strtolower(trim($argv[2] ?? ''));
            if (!bmis_barangay_set_active($server, $code, $cmd === 'enable')) {
                throw new RuntimeException("no change: \"$code\" is not in the list or is already {$cmd}d");
            }
            out("$code {$cmd}d.");
            break;

        case 'migrate-all':
            foreach (bmis_barangay_list($server) as $row) {
                out("== {$row['code']} ({$row['db_name']})");
                $db = new mysqli(DB_HOST, DB_USER, DB_PASS, $row['db_name'], DB_PORT);
                $db->set_charset('utf8mb4');
                bmis_migrate($db, $row['db_name'], '', false, 'out');
                $db->close();
            }
            break;

        case 'mis-user':
            $password = bmis_mis_user_add($server, $argv[2] ?? '', $argv[3] ?? '');
            out("MIS account {$argv[2]} created. Password: $password  (shown once)");
            break;

        default:
            throw new RuntimeException('commands: init | add <code> "<Name>" [--db=<database>] | list | disable <code> | enable <code> | migrate-all | mis-user <username> "<Full name>"');
    }
} catch (RuntimeException $e) {
    fwrite(STDERR, 'barangay: ' . $e->getMessage() . "\n");
    exit(1);
}
