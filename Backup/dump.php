<?php
// Writes the whole database $db is connected to as one SQL file (tables, then views),
// gzip-compressed, into $path. Pure PHP, so it works without mysqldump on the server.
// Binary columns (photos, logos, uploads) are written as hex so they survive intact.
// Returns ['tables' => count, 'bytes' => compressed size].

function bmis_backup_write(mysqli $db, $path, $label) {
    $gz = gzopen($path, 'wb6');
    if (!$gz) {
        throw new RuntimeException('Could not create the backup file.');
    }
    $put = function ($s) use ($gz) { gzwrite($gz, $s); };
    $dbName = (string) mysqli_fetch_row(mysqli_query($db, 'SELECT DATABASE()'))[0];

    $put("-- BMIS backup of " . $label . " (database `" . $dbName . "`)\n");
    $put("-- Made " . date('Y-m-d H:i:s') . ". Restore into an empty database with phpMyAdmin (Import)\n");
    $put("-- or: mysql -u root DATABASE_NAME < this-file.sql\n\n");
    $put("SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS = 0;\nSET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';\nSET time_zone = '+00:00';\n\n");
    $prevTz = (string) mysqli_fetch_row(mysqli_query($db, 'SELECT @@session.time_zone'))[0];
    mysqli_query($db, "SET time_zone = '+00:00'"); // timestamps exactly as stored

    $tables = [];
    $views = [];
    $res = mysqli_query($db, 'SHOW FULL TABLES');
    while ($row = mysqli_fetch_row($res)) {
        if ($row[1] === 'VIEW') {
            $views[] = $row[0];
        } else {
            $tables[] = $row[0];
        }
    }

    foreach ($tables as $t) {
        $q = '`' . str_replace('`', '``', $t) . '`';
        $create = mysqli_fetch_row(mysqli_query($db, "SHOW CREATE TABLE $q"))[1];
        $put("-- Table $q\nDROP TABLE IF EXISTS $q;\n$create;\n");

        // Rows are read one at a time (unbuffered) so large tables do not fill memory.
        $rows = mysqli_query($db, "SELECT * FROM $q", MYSQLI_USE_RESULT);
        $fields = mysqli_fetch_fields($rows);
        $binary = [];
        $numeric = [];
        foreach ($fields as $i => $f) {
            $binary[$i] = $f->charsetnr === 63 && in_array($f->type, [MYSQLI_TYPE_TINY_BLOB, MYSQLI_TYPE_MEDIUM_BLOB, MYSQLI_TYPE_LONG_BLOB, MYSQLI_TYPE_BLOB, MYSQLI_TYPE_STRING, MYSQLI_TYPE_VAR_STRING], true);
            $numeric[$i] = in_array($f->type, [MYSQLI_TYPE_TINY, MYSQLI_TYPE_SHORT, MYSQLI_TYPE_LONG, MYSQLI_TYPE_INT24, MYSQLI_TYPE_LONGLONG, MYSQLI_TYPE_DECIMAL, MYSQLI_TYPE_NEWDECIMAL, MYSQLI_TYPE_FLOAT, MYSQLI_TYPE_DOUBLE], true);
        }
        $batch = [];
        $batchSize = 0;
        $flush = function () use (&$batch, &$batchSize, $put, $q) {
            if ($batch) {
                $put("INSERT INTO $q VALUES\n" . implode(",\n", $batch) . ";\n");
            }
            $batch = [];
            $batchSize = 0;
        };
        while ($row = mysqli_fetch_row($rows)) {
            $vals = [];
            foreach ($row as $i => $v) {
                if ($v === null) {
                    $vals[] = 'NULL';
                } elseif ($binary[$i]) {
                    $vals[] = $v === '' ? "''" : '0x' . bin2hex($v);
                } elseif ($numeric[$i] && is_numeric($v)) {
                    $vals[] = $v;
                } else {
                    $vals[] = "'" . mysqli_real_escape_string($db, $v) . "'";
                }
            }
            $line = '(' . implode(',', $vals) . ')';
            $batch[] = $line;
            $batchSize += strlen($line);
            if ($batchSize > 512 * 1024 || count($batch) >= 500) {
                $flush();
            }
        }
        $flush();
        mysqli_free_result($rows);
        $put("\n");
    }

    foreach ($views as $v) {
        $q = '`' . str_replace('`', '``', $v) . '`';
        $create = mysqli_fetch_row(mysqli_query($db, "SHOW CREATE VIEW $q"))[1];
        // Drop the DEFINER so the view restores under any MySQL account.
        $create = preg_replace('/\sDEFINER=`[^`]*`@`[^`]*`/', '', $create);
        $put("-- View $q\nDROP VIEW IF EXISTS $q;\n$create;\n\n");
    }

    $put("SET FOREIGN_KEY_CHECKS = 1;\n-- End of backup\n");
    gzclose($gz);
    $st = mysqli_prepare($db, 'SET time_zone = ?');
    mysqli_stmt_bind_param($st, 's', $prevTz);
    mysqli_stmt_execute($st);
    clearstatcache(true, $path);
    return ['tables' => count($tables) + count($views), 'bytes' => (int) filesize($path)];
}
