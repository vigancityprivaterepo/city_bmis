<?php
// Blotter case statuses (ms_incident.status) and which of them clear the offender.
// Used by the incident list, the settle popup, Issue clearance and the notifications.
const CASE_OPEN = 0;
const CASE_CERTIFIED = 6;
const CASE_STATUSES = [
    0 => 'Open',
    1 => 'Mediated (4a)',
    2 => 'Conciliated (4b)',
    3 => 'Arbitrated (4a)',
    4 => 'Arbitrated (4b)',
    5 => 'Dismissed (4c)',
    6 => 'Certified to file action (4d)',
];
// Settled at the barangay: the offender can get a clearance again.
// Open and certified-to-file-action cases still block it.
const CASE_SETTLED = [1, 2, 3, 4, 5];

function case_status_name($status) {
    return CASE_STATUSES[(int) $status] ?? 'Open';
}

function case_is_settled($status) {
    return $status !== null && in_array((int) $status, CASE_SETTLED, true);
}

// SQL condition for a case that still blocks a clearance, e.g. case_unsettled_sql('msi').
function case_unsettled_sql($alias = '') {
    $col = ($alias !== '' ? $alias . '.' : '') . 'status';
    return "($col IS NULL OR $col NOT IN (" . implode(', ', CASE_SETTLED) . '))';
}
