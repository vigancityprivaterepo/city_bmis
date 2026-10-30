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

const DRR_DAMAGE_KINDS = ['Totally damaged house', 'Partially damaged house', 'Dead', 'Injured', 'Missing'];
const DRR_HOUSE_KINDS = ['Totally damaged house', 'Partially damaged house'];

// Why a non-resident evacuee needs help first, from what was noted at check-in.
function drr_outsider_tags(array $o) {
    $age = $o['age'] === null || $o['age'] === '' ? null : (int) $o['age'];
    $tags = [];
    if ($age !== null && $age < 1) {
        $tags[] = 'infant';
    } elseif ($age !== null && $age < 5) {
        $tags[] = 'child';
    }
    if ((int) $o['pregnant']) {
        $tags[] = 'pregnant';
    }
    if ($age !== null && $age >= 60) {
        $tags[] = 'senior';
    }
    if ((int) $o['pwd']) {
        $tags[] = 'pwd';
    }
    return $tags;
}

// Family key of a relief or evacuee row: "h12" (household), "r34" (lone resident) or
// "o:Juan Cruz" (non-resident family, by its head's name).
function drr_row_family_key(array $r) {
    return ($r['outsider_family'] ?? null) !== null && $r['outsider_family'] !== '' ? 'o:' . $r['outsider_family'] : drr_family_key($r['household_id'], $r['res_ID']);
}

// Everything about one event, residents and non-residents alike:
//   evacuees  [key, center_id, name, age, sex, tags, arrived_on, left_on, type (res|out), ref]
//   outsiderFamilies  key => [label, members, outsider]
//   relief, damage    the stored rows
//   summary   families, persons, male, female, still, residents, nonresidents, tags[],
//             centers[center_id => families, persons], items[item|unit => qty], served, damage[kind => n]
function drr_event_data($db, $eventId, array $people) {
    $evacuees = [];
    foreach (all_rows($db, 'SELECT v.*, rd.res_fName, rd.res_mName, rd.res_lName FROM drr_evacuee v LEFT JOIN resident_detail rd ON rd.res_ID = v.res_ID
                            WHERE v.event_id = ? ORDER BY v.household_id, v.res_ID', 'i', $eventId) as $v) {
        $p = $people[(int) $v['res_ID']] ?? null;
        $evacuees[] = ['key' => drr_family_key($v['household_id'], $v['res_ID']), 'center_id' => (int) $v['center_id'],
            'name' => $p['name'] ?? drr_name($v + ['suffix' => '']), 'age' => $p['age'] ?? null, 'sex' => $p['sex'] ?? '', 'tags' => $p['tags'] ?? [],
            'arrived_on' => $v['arrived_on'], 'left_on' => $v['left_on'], 'type' => 'res', 'ref' => (int) $v['res_ID']];
    }
    $outsiderFamilies = [];
    foreach (all_rows($db, 'SELECT * FROM drr_outsider WHERE event_id = ? ORDER BY family, outsider_id', 'i', $eventId) as $o) {
        $key = 'o:' . $o['family'];
        $evacuees[] = ['key' => $key, 'center_id' => (int) $o['center_id'], 'name' => $o['name'], 'age' => $o['age'] === null ? null : (int) $o['age'],
            'sex' => $o['sex'], 'tags' => drr_outsider_tags($o), 'arrived_on' => $o['arrived_on'], 'left_on' => $o['left_on'], 'type' => 'out', 'ref' => (int) $o['outsider_id']];
        if (!isset($outsiderFamilies[$key])) {
            $outsiderFamilies[$key] = ['label' => $o['family'] . ' family (non-resident' . ($o['origin'] !== '' ? ', from ' . $o['origin'] : '') . ')', 'members' => [], 'household_id' => null, 'res_ID' => null, 'outsider' => $o['family']];
        }
        $outsiderFamilies[$key]['members'][] = (int) $o['outsider_id'];
    }
    $relief = all_rows($db, 'SELECT * FROM drr_relief WHERE event_id = ? ORDER BY given_on DESC, relief_id DESC', 'i', $eventId);
    $damage = all_rows($db, "SELECT * FROM drr_damage WHERE event_id = ? ORDER BY FIELD(kind, 'Dead', 'Missing', 'Injured', 'Totally damaged house', 'Partially damaged house'), recorded_on", 'i', $eventId);

    $s = ['families' => 0, 'persons' => count($evacuees), 'male' => 0, 'female' => 0, 'still' => 0, 'residents' => 0, 'nonresidents' => 0,
          'tags' => array_fill_keys(array_keys(DRR_TAGS), 0), 'centers' => [], 'items' => [], 'served' => 0, 'damage' => array_fill_keys(DRR_DAMAGE_KINDS, 0)];
    $fams = [];
    foreach ($evacuees as $v) {
        $fams[$v['key']] = true;
        $s['centers'][$v['center_id']]['families'][$v['key']] = true;
        $s['centers'][$v['center_id']]['persons'] = ($s['centers'][$v['center_id']]['persons'] ?? 0) + 1;
        $s['male'] += $v['sex'] === 'Male' ? 1 : 0;
        $s['female'] += $v['sex'] === 'Female' ? 1 : 0;
        $s['still'] += $v['left_on'] === null ? 1 : 0;
        $s[$v['type'] === 'res' ? 'residents' : 'nonresidents']++;
        foreach ($v['tags'] as $t) {
            $s['tags'][$t]++;
        }
    }
    $s['families'] = count($fams);
    foreach ($relief as $r) {
        $k = $r['item'] . '|' . $r['unit'];
        $s['items'][$k] = ($s['items'][$k] ?? 0) + (float) $r['quantity'];
    }
    ksort($s['items'], SORT_NATURAL | SORT_FLAG_CASE);
    $s['served'] = count(array_unique(array_map('drr_row_family_key', $relief)));
    foreach ($damage as $d) {
        $s['damage'][$d['kind']] = ($s['damage'][$d['kind']] ?? 0) + 1;
    }
    return ['evacuees' => $evacuees, 'outsiderFamilies' => $outsiderFamilies, 'relief' => $relief, 'damage' => $damage, 'summary' => $s];
}
