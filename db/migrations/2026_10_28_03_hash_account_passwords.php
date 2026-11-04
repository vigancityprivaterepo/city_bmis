<?php
// One-off: replace plaintext passwords in `accounts` with password_hash().
// Safe to re-run: rows already holding a hash are skipped.
// Run from the project root: php db/migrations/2026_10_28_03_hash_account_passwords.php
// db/migrate_lib.php also runs it in-process (BMIS_MIGRATING), reusing its connection.
if (PHP_SAPI !== 'cli' && !defined('BMIS_MIGRATING')) {
	exit("Run from the command line.\n");
}
require __DIR__ . '/../../db.php';

$rows = mysqli_query($db, "SELECT ID, Password FROM accounts");
$update = mysqli_prepare($db, "UPDATE accounts SET Password = ? WHERE ID = ?");
$hashed = 0;
$skipped = 0;
while ($row = mysqli_fetch_assoc($rows)) {
	if (password_get_info($row['Password'])['algo'] !== null) {
		$skipped++;
		continue;
	}
	$hash = password_hash($row['Password'], PASSWORD_DEFAULT);
	mysqli_stmt_bind_param($update, 'si', $hash, $row['ID']);
	mysqli_stmt_execute($update);
	$hashed++;
}
echo "Hashed $hashed account(s), skipped $skipped already hashed.\n";
