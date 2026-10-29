<?php
// Special Projects pages: shared helpers, the role check, the funds projects are
// charged to, and how much each fund was allotted in Finance > Budget (NOE).
require_once __DIR__ . '/../layout/app.php';
app_require_module('projects');

// key => [name stored in annual_project.source, NOE account id in Finance > Budget, short label]
const PROJECT_FUNDS = [
    'bdf' => ['Barangay Development Fund', 1, 'Development Fund'],
    'sk' => ['Sangguniang Kabataan Fund', 2, 'SK Fund'],
    'scpd' => ['Senior Citizen Persons with Disability Fund', 3, 'Senior Citizen & PWD'],
    'bcpc' => ['Barangay Council For the Protection of Children Fund', 4, 'BCPC Fund'],
    'bdrrm' => ['Barangay Disaster Risk Reduction Management Fund', 5, 'BDRRM Fund'],
];
const YOUTH_FUND = ['Youth Investment Plan', 7];
const PROJECT_STATUSES = ['On-Going', 'Completed'];

// Fund key for a stored source name (names were saved with differing capitals).
function project_fund_key($source) {
    foreach (PROJECT_FUNDS as $key => $f) {
        if (strcasecmp($f[0], (string) $source) === 0) {
            return $key;
        }
    }
    return null;
}

// Amount allotted to a NOE account for a year in Finance > Budget, or null if not set.
function fund_allotted($db, $noeId, $year) {
    $row = one_row($db, 'SELECT SUM(noe_amount) AS total, COUNT(*) AS n FROM finance_fundoperation_noeset WHERE noe_id = ? AND noe_year = ?', 'ii', $noeId, $year);
    return $row && (int) $row['n'] > 0 ? (float) $row['total'] : null;
}

// Allotted / planned / remaining tile with a bar (red when planned is over the allotment).
function fund_tile($label, $allotted, $planned, $href = null, $active = false) {
    $over = $allotted !== null && $planned > $allotted;
    $pct = $allotted ? min(100, round($planned / $allotted * 100)) : 0;
    $tag = $href ? 'a' : 'div';
    $out = '<' . $tag . ($href ? ' href="' . e($href) . '"' : '') . ' class="card shadow-sm h-100 text-decoration-none text-body' . ($active ? ' border-success border-2' : '') . '"><div class="card-body p-3">';
    $out .= '<div class="small fw-semibold text-truncate" title="' . e($label) . '">' . e($label) . '</div>';
    $out .= '<div class="fs-5 fw-bold' . ($over ? ' text-danger' : '') . '">' . peso($planned) . '</div>';
    if ($allotted === null) {
        $out .= '<div class="small text-secondary">planned · no allotment in Budget</div>';
    } else {
        $left = $allotted - $planned;
        $out .= '<div class="progress my-1" style="height: 6px" role="progressbar" aria-label="Share of allotment planned" aria-valuenow="' . $pct . '" aria-valuemin="0" aria-valuemax="100"><div class="progress-bar ' . ($over ? 'bg-danger' : 'bg-success') . '" style="width: ' . ($over ? 100 : $pct) . '%"></div></div>';
        $out .= '<div class="small text-secondary">of ' . peso($allotted) . ' · ' . ($left < 0 ? '<span class="text-danger">' . peso(-$left) . ' over</span>' : peso($left) . ' left') . '</div>';
    }
    return $out . '</div></' . $tag . '>';
}

function show_date($d) {
    return $d && $d !== '0000-00-00' ? e(date('M j, Y', strtotime($d))) : '<span class="text-secondary">&ndash;</span>';
}

function valid_date($s) {
    $d = DateTime::createFromFormat('!Y-m-d', (string) $s);
    return $d && $d->format('Y-m-d') === $s;
}

// Shared checks for the start/end dates of projects and youth programs.
// Returns an error message or null.
function check_dates($start, $end) {
    if (!valid_date($start)) {
        return 'Enter the start date.';
    }
    if (!valid_date($end)) {
        return 'Enter the completion date.';
    }
    if ($end < $start) {
        return 'The completion date must be on or after the start date.';
    }
    return null;
}

function status_badge($status, $end) {
    $done = strcasecmp((string) $status, 'Completed') === 0;
    $html = '<span class="badge ' . ($done ? 'text-bg-success' : 'text-bg-light border') . '">' . e($done ? 'Completed' : 'On-going') . '</span>';
    if (!$done && $end && $end !== '0000-00-00' && $end < date('Y-m-d')) {
        $html .= ' <span class="badge text-bg-warning" title="Still on-going after its completion date">Past end date</span>';
    }
    return $html;
}
