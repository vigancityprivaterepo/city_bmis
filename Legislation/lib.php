<?php
// Ordinances & Resolutions: shared rules for the measures, sessions and print pages.
// The Barangay Secretary keeps the record; council members can read and print it.
require_once __DIR__ . '/../layout/app.php';
app_require_module('legislation');

const MEASURE_KINDS = ['ordinance' => 'Ordinance', 'resolution' => 'Resolution'];
const MEASURE_STATUSES = ['Draft', 'Approved', 'Amended', 'Repealed'];
const SESSION_KINDS = ['Regular', 'Special'];
// Positions that sit in the Sangguniang Barangay (attendance is taken for these).
const SB_POSITIONS = ['Barangay Captain', 'Barangay Councilor', 'SK Chairman'];

function sb_can_edit() {
    return ($_SESSION['position'] ?? '') === 'Barangay Secretary';
}

// Current council members from their accounts: name => role, Captain first.
function sb_members($db) {
    $members = [];
    $rows = all_rows($db, "SELECT Fullname, Position, Committee FROM accounts WHERE Position IN ('Barangay Captain', 'Barangay Councilor', 'SK Chairman')
                           ORDER BY FIELD(Position, 'Barangay Captain', 'Barangay Councilor', 'SK Chairman'), Fullname");
    foreach ($rows as $r) {
        $role = $r['Position'] === 'Barangay Captain' ? 'Punong Barangay' : ($r['Position'] === 'SK Chairman' ? 'SK Chairperson' : 'Kagawad');
        if ($r['Position'] === 'Barangay Councilor' && $r['Committee'] !== 'None') {
            $role .= ', ' . bmis_committee_canonical($r['Committee']);
        }
        $members[$r['Fullname']] = $role;
    }
    return $members;
}

// Next number for a kind in a year: "2026-01", "2026-02", ...
function sb_next_number($db, $kind, $year) {
    $max = 0;
    foreach (all_rows($db, 'SELECT number FROM sb_measure WHERE kind = ? AND number LIKE ?', 'ss', $kind, $year . '-%') as $r) {
        if (preg_match('/^\d{4}-(\d+)$/', $r['number'], $m)) {
            $max = max($max, (int) $m[1]);
        }
    }
    return sprintf('%d-%02d', $year, $max + 1);
}

function sb_date($d, $format = 'F j, Y') {
    return $d ? date($format, strtotime($d)) : '';
}

// A valid Y-m-d that is not after today, or null.
function sb_past_date($s) {
    $d = DateTime::createFromFormat('!Y-m-d', (string) $s);
    return $d && $d->format('Y-m-d') === $s && $s <= date('Y-m-d') ? $s : null;
}
