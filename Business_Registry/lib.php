<?php
// Business Registry: shared rules for the list and the printout. The Secretary, the
// Treasurer and the Ways and Means councilor keep it; the Captain reads it.
require_once __DIR__ . '/../layout/app.php';
app_require_module('business');

// Barangay business permits are renewed in January (deadline January 20).
const BIZ_RENEWAL_DEADLINE = '01-20';
const BIZ_LINES = ['Sari-sari store', 'Eatery / carinderia', 'Bakery', 'Hardware', 'Pharmacy', 'Rice retail', 'Meat / fish vendor', 'Water refilling station',
    'Beauty parlor / barbershop', 'Repair shop', 'Internet / computer shop', 'Boarding house / apartment', 'Junk shop', 'Tricycle / transport', 'Farm / poultry', 'Other'];

function biz_can_edit() {
    $position = $_SESSION['position'] ?? '';
    return in_array($position, ['Barangay Secretary', 'Barangay Treasurer'], true)
        || ($position === 'Barangay Councilor' && bmis_committee_canonical($_SESSION['committee'] ?? '') === 'Ways and Means');
}

function biz_resident_name($r) {
    return trim(preg_replace('/\s+/', ' ', $r['res_fName'] . ' ' . $r['res_mName'] . ' ' . $r['res_lName']));
}

// Active residents for the owner picker: "Juan Dela Cruz (#12)".
function biz_residents($db) {
    $out = [];
    foreach (all_rows($db, "SELECT res_ID, res_fName, res_mName, res_lName FROM resident_detail WHERE Status = 'Active' AND res_ID NOT IN (SELECT res_ID FROM resident_death) ORDER BY res_lName, res_fName") as $r) {
        $out[(int) $r['res_ID']] = biz_resident_name($r);
    }
    return $out;
}

function biz_puroks($db) {
    $out = [];
    foreach (all_rows($db, 'SELECT purok_ID, purok_Name FROM ref_purok ORDER BY purok_ID') as $p) {
        $out[(int) $p['purok_ID']] = $p['purok_Name'];
    }
    return $out;
}

// Every business with its owner's name, its permit years and this year's permit.
function biz_all($db) {
    $permits = [];
    foreach (all_rows($db, 'SELECT * FROM biz_permit ORDER BY year DESC') as $p) {
        $permits[(int) $p['business_id']][] = $p;
    }
    $rows = all_rows($db, 'SELECT b.*, rd.res_fName, rd.res_mName, rd.res_lName FROM biz_business b LEFT JOIN resident_detail rd ON rd.res_ID = b.owner_res_ID ORDER BY b.name');
    foreach ($rows as &$b) {
        $b['owner'] = $b['res_fName'] !== null ? biz_resident_name($b) : $b['owner_name'];
        $b['permits'] = $permits[(int) $b['business_id']] ?? [];
        $b['this_year'] = null;
        foreach ($b['permits'] as $p) {
            if ((int) $p['year'] === (int) date('Y')) {
                $b['this_year'] = $p;
            }
        }
    }
    return $rows;
}

// Due for renewal: active, and no permit yet for this year.
function biz_is_due(array $b) {
    return $b['status'] === 'Active' && !$b['this_year'];
}

// After January 20 an unrenewed permit is late, not just due.
function biz_is_late() {
    return date('m-d') > BIZ_RENEWAL_DEADLINE;
}
