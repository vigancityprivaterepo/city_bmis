<?php
// Lupon / Katarungang Pambarangay hearings (RA 7160, Secs. 399-422): shared rules for
// the hearings list, the case page and the summons printout. Who can use them: the
// Peace & Order module (Secretary, Captain, Peace and Order councilor).
require_once __DIR__ . '/../layout/app.php';
require_once __DIR__ . '/case_status.php';
app_require_module('peace');

const KP_STAGES = ['Mediation' => 'Mediation by the Punong Barangay', 'Conciliation' => 'Conciliation by the Pangkat', 'Arbitration' => 'Arbitration'];
// What happened at a hearing. "Settled" also settles the case; "Failed" ends the stage.
const KP_OUTCOMES = ['Scheduled', 'Held, continued', 'Settled', 'Failed', 'Postponed', 'Complainant absent', 'Respondent absent'];
// Case status a settlement at each stage gives (see case_status.php).
const KP_SETTLED_STATUS = ['Mediation' => 1, 'Conciliation' => 2, 'Arbitration' => 3];
// Days each stage may take, counted from its first hearing (Sec. 410): mediation 15;
// conciliation 15, which the Pangkat may extend by another 15.
const KP_DAYS = ['Mediation' => 15, 'Conciliation' => 15];
const KP_EXTENSION = 15;

function kp_date($d, $format = 'M j, Y') {
    return $d ? date($format, strtotime($d)) : '';
}

// Complainants and respondents of a case, as names.
function kp_parties($db, $incidentId) {
    $name = function ($r) {
        return trim(preg_replace('/\s+/', ' ', $r['res_fName'] !== null ? $r['res_fName'] . ' ' . $r['res_mName'] . ' ' . $r['res_lName'] : (string) $r['other']));
    };
    $complainants = array_map($name, all_rows($db, 'SELECT rd.res_fName, rd.res_mName, rd.res_lName, rp.name AS other FROM ms_reporting_person rp
                                                     LEFT JOIN resident_detail rd ON rd.res_ID = rp.res_ID WHERE rp.incident_id = ? ORDER BY rp.person_id', 'i', $incidentId));
    $respondents = array_map($name, all_rows($db, 'SELECT rd.res_fName, rd.res_mName, rd.res_lName, o.offender_name AS other FROM ms_incident_offender o
                                                    LEFT JOIN resident_detail rd ON rd.res_ID = o.res_ID WHERE o.incident_id = ? ORDER BY o.offender_id', 'i', $incidentId));
    return ['complainants' => array_values(array_filter($complainants, 'strlen')), 'respondents' => array_values(array_filter($respondents, 'strlen'))];
}

// Where a case stands in the KP process, from its hearings (oldest first):
// [stage, day, days, ends, overdue, text] for the stage in progress, or null.
function kp_progress(array $hearings, $caseOpen) {
    $first = [];
    $failed = [];
    foreach ($hearings as $h) {
        if (!in_array($h['outcome'], ['Scheduled', 'Postponed'], true) || strtotime($h['hearing_at']) <= time()) {
            $first[$h['stage']] = $first[$h['stage']] ?? substr($h['hearing_at'], 0, 10);
        }
        if ($h['outcome'] === 'Failed') {
            $failed[$h['stage']] = true;
        }
    }
    if (!$caseOpen) {
        return null;
    }
    foreach (['Conciliation', 'Mediation'] as $stage) {
        if (!isset($first[$stage]) || isset($failed[$stage])) {
            continue;
        }
        $days = KP_DAYS[$stage];
        $start = new DateTime($first[$stage]);
        $ends = (clone $start)->modify("+$days days");
        $day = $start->diff(new DateTime('today'))->days + 1;
        $overdue = new DateTime('today') > $ends;
        $text = "$stage: day $day of $days, ends " . $ends->format('M j, Y');
        if ($overdue && $stage === 'Conciliation') {
            $text .= '. Past the 15 days; the Pangkat may extend once by ' . KP_EXTENSION . ' days, else issue a certification to file action.';
        } elseif ($overdue) {
            $text .= '. Past the 15 days; refer the case to the Pangkat for conciliation.';
        }
        return ['stage' => $stage, 'day' => $day, 'days' => $days, 'ends' => $ends->format('Y-m-d'), 'overdue' => $overdue, 'text' => $text];
    }
    if (isset($failed['Mediation']) && !isset($first['Conciliation'])) {
        return ['stage' => 'Conciliation', 'day' => 0, 'days' => KP_DAYS['Conciliation'], 'ends' => null, 'overdue' => false,
                'text' => 'Mediation failed. Constitute the Pangkat and schedule the first conciliation hearing.'];
    }
    return null;
}
