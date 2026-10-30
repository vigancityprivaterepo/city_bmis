<?php
// Disaster Response (BDRRM): shared rules. Residents come from Resident Profiling
// (active and living only); households from Residents > Households; sectors and
// pregnancies from their own records. Council officials and the Secretary record;
// the Barangay Health Worker reads.
require_once __DIR__ . '/../layout/app.php';
app_require_module('disaster');

const DRR_EVENT_KINDS = ['Typhoon', 'Flood', 'Storm surge', 'Landslide', 'Earthquake', 'Fire', 'Other'];
// Why a resident needs help first in an evacuation, in the order they are listed.
const DRR_TAGS = ['infant' => 'Infant', 'child' => 'Child under 5', 'pregnant' => 'Pregnant', 'senior' => 'Senior citizen', 'pwd' => 'PWD', 'solo' => 'Solo parent'];

function drr_can_edit() {
    return in_array($_SESSION['position'] ?? '', ['Barangay Secretary', 'Barangay Captain', 'Barangay Councilor'], true);
}

function drr_name($r) {
    $suffix = ($r['suffix'] ?? '') !== '' && ($r['suffix'] ?? '') !== 'N/A' ? ' ' . $r['suffix'] : '';
    return trim(preg_replace('/\s+/', ' ', trim((string) $r['res_lName']) . ', ' . trim($r['res_fName'] . ' ' . $r['res_mName']) . $suffix), ', ');
}

function drr_date($d, $format = 'M j, Y') {
    return $d ? date($format, strtotime($d)) : '';
}

// A valid Y-m-d that is not after today, or null.
function drr_past_date($s) {
    $d = DateTime::createFromFormat('!Y-m-d', (string) $s);
    return $d && $d->format('Y-m-d') === $s && $s <= date('Y-m-d') ? $s : null;
}

// Every active, living resident with what the response needs to know about them:
// res_ID => [name, age, sex, purok_ID, household_id, household_no, address, tags[]].
function drr_people($db) {
    $sectors = [];
    foreach (all_rows($db, 'SELECT res_ID, sector FROM resident_sector') as $s) {
        $sectors[(int) $s['res_ID']][] = $s['sector'];
    }
    $pregnant = array_flip(array_map('intval', array_column(all_rows($db,
        'SELECT DISTINCT res_ID FROM resident_pregnant WHERE preg_Labor >= CURDATE() OR (preg_Labor IS NULL AND preg_Date >= CURDATE() - INTERVAL 280 DAY)'), 'res_ID')));
    $rows = all_rows($db, "SELECT rd.res_ID, rd.res_fName, rd.res_mName, rd.res_lName, rs.suffix, rd.res_Bday, g.gender_Name,
                                  hm.household_id, h.household_no, h.address AS hh_address, h.purok_ID AS hh_purok,
                                  ra.purok_ID AS res_purok, ra.address_House_No, ra.address_Street_Name
                           FROM resident_detail rd
                           LEFT JOIN ref_suffixname rs ON rs.suffix_ID = rd.suffix_ID
                           LEFT JOIN ref_gender g ON g.gender_ID = rd.gender_ID
                           LEFT JOIN household_member hm ON hm.res_ID = rd.res_ID
                           LEFT JOIN household h ON h.household_id = hm.household_id
                           LEFT JOIN resident_address ra ON ra.res_ID = rd.res_ID
                           WHERE rd.Status = 'Active' AND rd.res_ID NOT IN (SELECT res_ID FROM resident_death)
                           ORDER BY rd.res_lName, rd.res_fName");
    $today = new DateTime('today');
    $people = [];
    foreach ($rows as $r) {
        $id = (int) $r['res_ID'];
        $bday = DateTime::createFromFormat('!Y-m-d', (string) $r['res_Bday']);
        $age = $bday && $bday <= $today ? $bday->diff($today)->y : null;
        $tags = [];
        if ($age !== null && $age < 1) {
            $tags[] = 'infant';
        } elseif ($age !== null && $age < 5) {
            $tags[] = 'child';
        }
        if (isset($pregnant[$id])) {
            $tags[] = 'pregnant';
        }
        if ($age !== null && $age >= 60) {
            $tags[] = 'senior';
        }
        if (in_array('PWD', $sectors[$id] ?? [], true)) {
            $tags[] = 'pwd';
        }
        if (in_array('Solo parent', $sectors[$id] ?? [], true)) {
            $tags[] = 'solo';
        }
        $own = trim(($r['address_House_No'] ? 'House ' . $r['address_House_No'] . ', ' : '') . (string) $r['address_Street_Name'], ', ');
        $people[$id] = [
            'id' => $id,
            'name' => drr_name($r),
            'age' => $age,
            'sex' => (string) $r['gender_Name'],
            'purok' => (int) ($r['household_id'] ? $r['hh_purok'] : $r['res_purok']),
            'household_id' => $r['household_id'] ? (int) $r['household_id'] : null,
            'household_no' => (string) $r['household_no'],
            'address' => $r['household_id'] ? (string) $r['hh_address'] : $own,
            'tags' => $tags,
        ];
    }
    return $people;
}

// Families for check-in and relief: a household, or a resident who is not in one.
// Key "h12" or "r34" => [label, members (res_IDs), household_id, res_ID].
function drr_families(array $people) {
    $families = [];
    foreach ($people as $p) {
        if ($p['household_id']) {
            $key = 'h' . $p['household_id'];
            if (!isset($families[$key])) {
                $families[$key] = ['label' => $p['household_no'] . ($p['address'] !== '' ? ', ' . $p['address'] : ''), 'members' => [], 'household_id' => $p['household_id'], 'res_ID' => null];
            }
            $families[$key]['members'][] = $p['id'];
        } else {
            $families['r' . $p['id']] = ['label' => $p['name'] . ' (not in a household)', 'members' => [$p['id']], 'household_id' => null, 'res_ID' => $p['id']];
        }
    }
    uasort($families, function ($a, $b) { return strnatcasecmp($a['label'], $b['label']); });
    return $families;
}

// The family key of a stored row (household_id or res_ID).
function drr_family_key($householdId, $resId) {
    return $householdId ? 'h' . (int) $householdId : 'r' . (int) $resId;
}

function drr_tag_html(array $tags) {
    $out = '';
    foreach ($tags as $t) {
        $out .= '<span class="badge text-bg-warning me-1">' . e(DRR_TAGS[$t]) . '</span>';
    }
    return $out;
}

function drr_puroks($db) {
    $out = [];
    foreach (all_rows($db, 'SELECT purok_ID, purok_Name FROM ref_purok ORDER BY purok_ID') as $p) {
        $out[(int) $p['purok_ID']] = $p['purok_Name'];
    }
    return $out;
}
