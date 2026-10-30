<?php
// Household registry helpers (Residents > Households): role check, the lists used by
// the forms, and the resident picker. Tables: household, household_member
// (db/migrations/2026_10_30_01_create_households.sql).
require_once __DIR__ . '/../layout/app.php';
app_require_module('residents');

// Relationship to the head of the household (PSA / RBI wording).
const HH_RELATIONSHIPS = ['Spouse', 'Son/Daughter', 'Stepson/Stepdaughter', 'Son/Daughter-in-law', 'Grandson/Granddaughter',
    'Father/Mother', 'Brother/Sister', 'Other relative', 'Boarder', 'Domestic helper', 'Non-relative'];
const HH_HOUSING = ['Owned', 'Rented', 'Rent-free with consent of owner', 'Rent-free without consent of owner'];

function hh_name($r) {
    $suffix = ($r['suffix'] ?? '') !== '' && ($r['suffix'] ?? '') !== 'N/A' ? ' ' . $r['suffix'] : '';
    return trim(preg_replace('/\s+/', ' ', trim((string) $r['res_lName']) . ', ' . trim($r['res_fName'] . ' ' . $r['res_mName']) . $suffix), ', ');
}

function hh_age($bday) {
    $d = DateTime::createFromFormat('!Y-m-d', (string) $bday);
    return $d && $d <= new DateTime('today') ? $d->diff(new DateTime('today'))->y : null;
}

// "House 12, Rizal St., Blk 3, Lot 4" from a resident's address row.
function hh_address_text($a) {
    $parts = array_filter([
        $a['address_House_No'] ? 'House ' . $a['address_House_No'] : '',
        trim((string) $a['address_Street_Name']),
        $a['address_Block_No'] ? 'Blk ' . $a['address_Block_No'] : '',
        $a['address_Lot_No'] ? 'Lot ' . $a['address_Lot_No'] : '',
        trim((string) $a['address_Subdivision']),
    ], 'strlen');
    return implode(', ', $parts);
}

// Active, living residents not yet in any household (for the picker), with their address.
function hh_unassigned($db) {
    return all_rows($db, "SELECT rd.res_ID, rd.res_fName, rd.res_mName, rd.res_lName, rs.suffix,
                                 ra.address_House_No, ra.address_Street_Name, ra.address_Block_No, ra.address_Lot_No, ra.address_Subdivision, ra.purok_ID
                          FROM resident_detail rd
                          LEFT JOIN ref_suffixname rs ON rs.suffix_ID = rd.suffix_ID
                          LEFT JOIN resident_address ra ON ra.res_ID = rd.res_ID
                          WHERE rd.Status = 'Active'
                            AND rd.res_ID NOT IN (SELECT res_ID FROM resident_death)
                            AND rd.res_ID NOT IN (SELECT res_ID FROM household_member)
                          ORDER BY rd.res_lName, rd.res_fName");
}

function hh_picker_label($r) {
    return hh_name($r) . ' (#' . (int) $r['res_ID'] . ')';
}

// Resident id from picker text, only if they are still free to join a household.
function hh_parse_free_resident($db, $text) {
    if (!preg_match('/\(#(\d+)\)\s*$/', (string) $text, $m)) {
        return 0;
    }
    $id = (int) $m[1];
    $ok = one_row($db, "SELECT 1 FROM resident_detail WHERE res_ID = ? AND res_ID NOT IN (SELECT res_ID FROM household_member)", 'i', $id);
    return $ok ? $id : 0;
}

function hh_next_number($db) {
    $row = one_row($db, "SELECT MAX(CAST(SUBSTRING(household_no, 4) AS UNSIGNED)) AS n FROM household WHERE household_no LIKE 'HH-%'");
    return 'HH-' . str_pad((string) ((int) ($row['n'] ?? 0) + 1), 4, '0', STR_PAD_LEFT);
}

function hh_puroks($db) {
    $out = [];
    foreach (all_rows($db, 'SELECT purok_ID, purok_Name FROM ref_purok ORDER BY purok_ID') as $p) {
        $out[(int) $p['purok_ID']] = $p['purok_Name'];
    }
    return $out;
}

function hh_members($db, $id) {
    return all_rows($db, "SELECT hm.res_ID, hm.relationship, rd.res_fName, rd.res_mName, rd.res_lName, rd.res_Bday, rs.suffix, g.gender_Name, ms.marital_Name
                          FROM household_member hm
                          JOIN resident_detail rd ON rd.res_ID = hm.res_ID
                          LEFT JOIN ref_suffixname rs ON rs.suffix_ID = rd.suffix_ID
                          LEFT JOIN ref_gender g ON g.gender_ID = rd.gender_ID
                          LEFT JOIN ref_marital_status ms ON ms.marital_ID = rd.marital_ID
                          WHERE hm.household_id = ?
                          ORDER BY hm.relationship = 'Head' DESC, rd.res_Bday", 'i', $id);
}
