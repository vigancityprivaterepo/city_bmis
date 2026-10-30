<?php
// What points to a resident elsewhere in BMIS. A resident with any of these cannot be
// deleted permanently (the record would lose who it was about); they can only be removed
// from the list. Their own detail rows (RESIDENT_OWN_TABLES) are deleted along with them.

// table => [column, label for the message]
const RESIDENT_LINK_TABLES = [
    'form_release' => ['res_ID', 'clearance or form released'],
    'form_request' => ['res_ID', 'form request'],
    'ms_incident_offender' => ['res_ID', 'blotter case as respondent'],
    'ms_reporting_person' => ['res_ID', 'blotter case as complainant'],
    'inventory_drugs_release' => ['res_ID', 'medicine given'],
    'resident_vaccinated' => ['res_ID', 'vaccination'],
    'resident_pregnant' => ['res_ID', 'pregnancy record'],
    'resident_death' => ['res_ID', 'death record'],
    'resident_newborn' => ['res_ID', 'newborn record'],
    'household_member' => ['res_ID', 'household'],
    'drr_evacuee' => ['res_ID', 'evacuation'],
    'drr_relief' => ['res_ID', 'relief given'],
    'drr_damage' => ['res_ID', 'damage or casualty record'],
    'biz_business' => ['owner_res_ID', 'business'],
    'brgy_official_detail' => ['res_ID', 'term as barangay official'],
    'brgy_official_position' => ['res_ID', 'barangay official position'],
    'resident_family' => ['family_res_ID', 'family link from another resident'],
];
const RESIDENT_OWN_TABLES = ['resident_address', 'resident_contact', 'resident_email', 'resident_family', 'resident_education_attainment', 'resident_sector'];

// res_ID => [label => count], for one resident ($id) or all.
function resident_links($db, $id = null) {
    $out = [];
    foreach (RESIDENT_LINK_TABLES as $table => [$col, $label]) {
        $sql = "SELECT $col AS rid, COUNT(*) AS n FROM $table WHERE $col IS NOT NULL" . ($id !== null ? " AND $col = " . (int) $id : '') . " GROUP BY $col";
        $res = mysqli_query($db, $sql);
        while ($res && $row = mysqli_fetch_assoc($res)) {
            $out[(int) $row['rid']][$label] = (int) $row['n'];
        }
    }
    return $out;
}

// "2 clearances or forms released, 1 household"
function resident_links_text(array $links) {
    $parts = [];
    foreach ($links as $label => $n) {
        $parts[] = $n . ' ' . $label;
    }
    return implode(', ', $parts);
}
