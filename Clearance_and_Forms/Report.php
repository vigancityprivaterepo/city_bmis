<?php
// Clearance report: how many of each clearance or form were released in a period,
// and the amount they represent, by type (with purposes), by month, or as an OR listing
// (each receipt with its payor, for City Treasury reporting).
// Export as CSV or print as PDF for reporting and compliance.
require_once __DIR__ . '/../layout/app.php';
app_require_module('clearance');

// Period: from/to dates, defaulting to this month.
function report_date($s, $fallback) {
    $d = DateTime::createFromFormat('!Y-m-d', (string) $s);
    return $d && $d->format('Y-m-d') === $s ? $s : $fallback;
}
$from = report_date($_GET['from'] ?? '', date('Y-m-01'));
$to = report_date($_GET['to'] ?? '', date('Y-m-d'));
if ($to < $from) {
    [$from, $to] = [$to, $from];
}
$type = (int) ($_GET['type'] ?? 0);
$group = in_array($_GET['group'] ?? '', ['month', 'or'], true) ? $_GET['group'] : 'type';
$withOr = !empty($_GET['withor']);
$export = $_GET['export'] ?? '';

$types = all_rows($db, 'SELECT clearance_id, clearance_form FROM finance_clearance_list ORDER BY clearance_form');
$typeName = '';
foreach ($types as $t) {
    if ((int) $t['clearance_id'] === $type) {
        $typeName = $t['clearance_form'];
    }
}
if ($typeName === '') {
    $type = 0;
}

// Every release in the period. The amount is what was recorded as paid; releases
// logged before amounts were kept use their purpose's current price.
$withOrFlag = $withOr ? 1 : 0;
$releases = all_rows($db, "SELECT r.release_ID, r.res_ID, r.release_Date, r.or_number, r.ctc_number, r.amount_paid,
                                  l.clearance_id, l.clearance_form, s.purpose, s.price, rd.res_fName, rd.res_mName, rd.res_lName
                           FROM form_release r
                           LEFT JOIN finance_clearance_list l ON l.clearance_id = r.form_ID
                           LEFT JOIN finance_clearance_set s ON s.purpose_id = r.purpose_ID
                           LEFT JOIN resident_detail rd ON rd.res_ID = r.res_ID
                           WHERE r.release_Date >= ? AND r.release_Date < DATE_ADD(?, INTERVAL 1 DAY)
                             AND (? = 0 OR r.form_ID = ?)
                             AND (? = 0 OR (r.or_number IS NOT NULL AND r.or_number <> ''))
                           ORDER BY r.release_Date, r.or_number", 'ssiii', $from, $to, $type, $type, $withOrFlag);

$unknownType = 'Unknown type (older releases)';
$total = ['count' => 0, 'amount' => 0.0, 'unpriced' => 0];
$byType = [];
$byMonth = [];
$residents = [];
foreach ($releases as $r) {
    $name = $r['clearance_form'] ?? $unknownType;
    $purpose = $r['purpose'] ?? 'No purpose recorded';
    $amount = $r['amount_paid'] !== null ? (float) $r['amount_paid'] : ($r['price'] !== null ? (float) $r['price'] : 0.0);
    $month = substr($r['release_Date'], 0, 7);

    $byType[$name] = $byType[$name] ?? ['count' => 0, 'amount' => 0.0, 'purposes' => []];
    $byType[$name]['count']++;
    $byType[$name]['amount'] += $amount;
    $byType[$name]['purposes'][$purpose] = $byType[$name]['purposes'][$purpose] ?? ['count' => 0, 'amount' => 0.0, 'price' => $r['price']];
    $byType[$name]['purposes'][$purpose]['count']++;
    $byType[$name]['purposes'][$purpose]['amount'] += $amount;

    $byMonth[$month] = $byMonth[$month] ?? ['count' => 0, 'amount' => 0.0, 'types' => []];
    $byMonth[$month]['count']++;
    $byMonth[$month]['amount'] += $amount;
    $byMonth[$month]['types'][$name] = ($byMonth[$month]['types'][$name] ?? 0) + 1;

    $total['count']++;
    $total['amount'] += $amount;
    if ($r['amount_paid'] === null && $r['price'] === null) {
        $total['unpriced']++;
    }
    if ($r['res_ID']) {
        $residents[$r['res_ID']] = true;
    }
}
// Most released first; the unknown group last.
uksort($byType, function ($a, $b) use ($byType, $unknownType) {
    if (($a === $unknownType) !== ($b === $unknownType)) {
        return $a === $unknownType ? 1 : -1;
    }
    return [$byType[$b]['count'], $a] <=> [$byType[$a]['count'], $b];
});
foreach ($byType as &$t) {
    uasort($t['purposes'], function ($a, $b) { return $b['count'] <=> $a['count']; });
}
unset($t);
krsort($byMonth);

$periodLabel = date('M j, Y', strtotime($from)) . ' – ' . date('M j, Y', strtotime($to));
$topType = '';
foreach ($byType as $name => $t) {
    if ($name !== $unknownType) {
        $topType = $name;
        break;
    }
}
$monthLabel = function ($ym) { return date('F Y', strtotime($ym . '-01')); };

function release_payor($r) {
    $name = trim(preg_replace('/\s+/', ' ', ($r['res_fName'] ?? '') . ' ' . ($r['res_mName'] ?? '') . ' ' . ($r['res_lName'] ?? '')));
    return $name !== '' ? $name : 'No resident recorded';
}

function release_amount($r) {
    return $r['amount_paid'] !== null ? (float) $r['amount_paid'] : (float) ($r['price'] ?? 0);
}
$orCount = count(array_filter($releases, function ($r) { return (string) $r['or_number'] !== ''; }));

// ---- CSV export ----
if ($export === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="clearance-report-' . $from . '-to-' . $to . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF"); // Excel reads UTF-8 (₱, ñ) correctly with a BOM
    fputcsv($out, ['Clearance report', $periodLabel, $typeName ?: 'All clearances and forms']);
    fputcsv($out, []);
    if ($group === 'or') {
        fputcsv($out, ['Date', 'OR no.', 'CTC no.', 'Payor', 'Clearance / form', 'Purpose', 'Amount (PHP)']);
        foreach ($releases as $r) {
            fputcsv($out, [substr($r['release_Date'], 0, 10), $r['or_number'], $r['ctc_number'], release_payor($r), $r['clearance_form'] ?? $unknownType,
                $r['purpose'], number_format(release_amount($r), 2, '.', '')]);
        }
        fputcsv($out, ['Total', '', '', '', '', $total['count'] . ' receipts', number_format($total['amount'], 2, '.', '')]);
        exit;
    } elseif ($group === 'month') {
        fputcsv($out, ['Month', 'Released', 'Amount (PHP)']);
        foreach ($byMonth as $ym => $m) {
            fputcsv($out, [$monthLabel($ym), $m['count'], number_format($m['amount'], 2, '.', '')]);
        }
    } else {
        fputcsv($out, ['Clearance / form', 'Purpose', 'Released', 'Amount (PHP)']);
        foreach ($byType as $name => $t) {
            foreach ($t['purposes'] as $purpose => $p) {
                fputcsv($out, [$name, $purpose, $p['count'], number_format($p['amount'], 2, '.', '')]);
            }
        }
    }
    fputcsv($out, ['Total', '', $total['count'], number_format($total['amount'], 2, '.', '')]);
    exit;
}

// ---- PDF ----
if ($export === 'pdf') {
    $h = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
    $place = one_row($db, 'SELECT brgy_Name, citymun_Name, province_Name FROM brgy_address_info LIMIT 1') ?: ['brgy_Name' => '', 'citymun_Name' => '', 'province_Name' => ''];
    $tc = function ($s) { return str_replace([' Of ', ' De '], [' of ', ' de '], ucwords(strtolower((string) $s))); };
    $city = $tc($place['citymun_Name']);
    $secretary = one_row($db, "SELECT Fullname FROM accounts WHERE Position = 'Barangay Secretary' LIMIT 1");
    $captain = one_row($db, "SELECT Fullname FROM accounts WHERE Position = 'Barangay Captain' LIMIT 1");

    $html = '<div style="text-align:center; line-height:1.35; color:#000000;">Republic of the Philippines<br>Province of ' . $h($tc($place['province_Name'])) . '<br>'
        . $h(stripos($city, 'City') === 0 ? $city : 'Municipality of ' . $city) . '<br><b>BARANGAY ' . $h(strtoupper($place['brgy_Name'])) . '</b><br><br>'
        . '<span style="font-size:13pt;"><b>' . ($group === 'or' ? 'LIST OF OFFICIAL RECEIPTS ISSUED' : 'REPORT OF CLEARANCES AND FORMS RELEASED') . '</b></span><br>'
        . ($group === 'or' ? 'Barangay clearances, certifications and permits<br>' : '') . $h($periodLabel) . ($typeName ? ' · ' . $h($typeName) : '') . '</div><br>';
    $html .= '<table border="0.4" cellpadding="4" style="color:#000000;"><tr style="background-color:#e3f5ec; font-weight:bold;">';
    if ($group === 'or') {
        $html .= '<th width="12%">OR no.</th><th width="12%">Date</th><th width="28%">Payor</th><th width="34%">Nature of collection</th><th width="14%" align="right">Amount</th></tr>';
        foreach ($releases as $r) {
            $nature = ($r['clearance_form'] ?? $unknownType) . ($r['purpose'] !== null ? ' – ' . $r['purpose'] : '');
            $html .= '<tr><td width="12%">' . $h($r['or_number'] ?: '—') . '</td><td width="12%">' . $h(date('m/d/Y', strtotime($r['release_Date']))) . '</td><td width="28%">' . $h(release_payor($r))
                . '</td><td width="34%">' . $h($nature) . '</td><td width="14%" align="right">' . number_format(release_amount($r), 2) . '</td></tr>';
        }
    } elseif ($group === 'month') {
        $html .= '<th width="50%">Month</th><th width="20%" align="right">Released</th><th width="30%" align="right">Amount</th></tr>';
        foreach ($byMonth as $ym => $m) {
            $html .= '<tr><td width="50%">' . $h($monthLabel($ym)) . '</td><td width="20%" align="right">' . $m['count'] . '</td><td width="30%" align="right">' . number_format($m['amount'], 2) . '</td></tr>';
        }
    } else {
        $html .= '<th width="35%">Clearance / form</th><th width="35%">Purpose</th><th width="12%" align="right">Released</th><th width="18%" align="right">Amount</th></tr>';
        foreach ($byType as $name => $t) {
            $first = true;
            foreach ($t['purposes'] as $purpose => $p) {
                $html .= '<tr><td width="35%">' . ($first ? '<b>' . $h($name) . '</b>' : '') . '</td><td width="35%">' . $h($purpose) . '</td><td width="12%" align="right">' . $p['count'] . '</td><td width="18%" align="right">' . number_format($p['amount'], 2) . '</td></tr>';
                $first = false;
            }
            if (count($t['purposes']) > 1) {
                $html .= '<tr style="font-style:italic;"><td width="35%"></td><td width="35%" align="right">Subtotal</td><td width="12%" align="right">' . $t['count'] . '</td><td width="18%" align="right">' . number_format($t['amount'], 2) . '</td></tr>';
            }
        }
    }
    if (!$releases) {
        $html .= '<tr><td colspan="' . ($group === 'or' ? 5 : 4) . '" align="center">No clearances or forms were released in this period.</td></tr>';
    }
    if ($group === 'or') {
        $html .= '<tr style="font-weight:bold;"><td width="86%" align="right">TOTAL (' . $total['count'] . ' ' . ($total['count'] === 1 ? 'receipt' : 'receipts') . ')</td><td width="14%" align="right">' . number_format($total['amount'], 2) . '</td></tr></table>';
    } else {
        $html .= '<tr style="font-weight:bold;"><td width="' . ($group === 'month' ? 50 : 70) . '%" align="right">TOTAL</td><td width="' . ($group === 'month' ? 20 : 12) . '%" align="right">' . $total['count'] . '</td><td width="' . ($group === 'month' ? 30 : 18) . '%" align="right">' . number_format($total['amount'], 2) . '</td></tr></table>';
    }
    $notes = $group === 'or'
        ? ($total['count'] - $orCount > 0 ? ($total['count'] - $orCount) . ' releases have no OR number (logged before OR numbers were kept). ' : '')
        : 'Residents served: ' . count($residents) . '. ';
    $html .= '<p style="font-size:8pt; color:#444444;">' . $notes . 'Releases logged before amounts were kept use their purpose\'s current price' . ($total['unpriced'] ? '; ' . $total['unpriced'] . ' had no purpose and no amount' : '') . '. Generated ' . date('M j, Y g:i A') . '.</p><br><br>';
    if ($group === 'or') {
        $treasurer = one_row($db, "SELECT Fullname FROM accounts WHERE Position = 'Barangay Treasurer' LIMIT 1");
        $html .= '<table cellpadding="2" style="color:#000000;"><tr><td width="50%">Prepared by:<br><br><br><b>' . $h($secretary['Fullname'] ?? '') . '</b><br>Barangay Secretary</td>'
            . '<td width="50%">Certified correct:<br><br><br><b>' . $h($treasurer['Fullname'] ?? '') . '</b><br>Barangay Treasurer</td></tr></table>';
    } else {
        $html .= '<table cellpadding="2" style="color:#000000;"><tr><td width="50%">Prepared by:<br><br><br><b>' . $h($secretary['Fullname'] ?? '') . '</b><br>Barangay Secretary</td>'
            . '<td width="50%">Noted by:<br><br><br><b>' . $h($captain['Fullname'] ?? '') . '</b><br>Punong Barangay</td></tr></table>';
    }

    require_once __DIR__ . '/../Health_and_Sanitation/tcpdf/tcpdf.php';
    $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
    $pdf->SetTitle('Clearance report ' . $from . ' to ' . $to);
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);
    $pdf->SetMargins(15, 14, 15);
    $pdf->SetAutoPageBreak(true, 14);
    $pdf->SetFont('helvetica', '', 9.5);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->AddPage();
    $pdf->writeHTML($html, true, false, true, false, '');
    $pdf->Output('clearance-report-' . $from . '-to-' . $to . '.pdf', 'I');
    exit;
}

// ---- Page ----
$query = function ($changes) use ($from, $to, $type, $group, $withOr) {
    $q = array_merge(['from' => $from, 'to' => $to, 'type' => $type ?: null, 'group' => $group === 'type' ? null : $group, 'withor' => $withOr ? 1 : null], $changes);
    return 'Report.php?' . http_build_query(array_filter($q, function ($v) { return $v !== null && $v !== ''; }));
};
$presets = [
    'Today' => [date('Y-m-d'), date('Y-m-d')],
    'This month' => [date('Y-m-01'), date('Y-m-d')],
    'Last month' => [date('Y-m-01', strtotime('first day of last month')), date('Y-m-t', strtotime('first day of last month'))],
    'This quarter' => [date('Y-') . sprintf('%02d', (int) (ceil(date('n') / 3) * 3 - 2)) . '-01', date('Y-m-d')],
    'This year' => [date('Y-01-01'), date('Y-m-d')],
    'Last year' => [(date('Y') - 1) . '-01-01', (date('Y') - 1) . '-12-31'],
];
$maxCount = $byType ? max(array_column($byType, 'count')) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo app_head('Clearance report'); ?>
</head>
<body>
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form method="get" class="d-flex flex-wrap align-items-end gap-2" id="reportForm">
                <div>
                    <label class="form-label" for="from">From</label>
                    <input class="form-control" type="date" id="from" name="from" value="<?php echo e($from); ?>">
                </div>
                <div>
                    <label class="form-label" for="to">To</label>
                    <input class="form-control" type="date" id="to" name="to" value="<?php echo e($to); ?>">
                </div>
                <div>
                    <label class="form-label" for="type">Clearance / form</label>
                    <select class="form-select" id="type" name="type">
                        <option value="">All clearances and forms</option>
<?php foreach ($types as $t) { ?>
                        <option value="<?php echo (int) $t['clearance_id']; ?>"<?php echo (int) $t['clearance_id'] === $type ? ' selected' : ''; ?>><?php echo e($t['clearance_form']); ?></option>
<?php } ?>
                    </select>
                </div>
                <div>
                    <label class="form-label" for="group">Show totals</label>
                    <select class="form-select" id="group" name="group">
                        <option value="">By clearance type</option>
                        <option value="month"<?php echo $group === 'month' ? ' selected' : ''; ?>>By month</option>
                        <option value="or"<?php echo $group === 'or' ? ' selected' : ''; ?>>OR listing (each receipt)</option>
                    </select>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" id="withor" name="withor" value="1"<?php echo $withOr ? ' checked' : ''; ?>>
                    <label class="form-check-label" for="withor">Only with an OR number</label>
                </div>
                <button class="btn btn-primary" type="submit"><i class="bi bi-funnel" aria-hidden="true"></i> Show</button>
                <div class="ms-auto d-flex gap-2">
                    <a class="btn btn-outline-primary" href="<?php echo e($query(['export' => 'csv'])); ?>"><i class="bi bi-filetype-csv" aria-hidden="true"></i> Export CSV</a>
                    <a class="btn btn-outline-primary" target="_blank" href="<?php echo e($query(['export' => 'pdf'])); ?>"><i class="bi bi-printer" aria-hidden="true"></i> Print</a>
                </div>
            </form>
            <div class="d-flex flex-wrap gap-2 mt-3" aria-label="Quick periods">
<?php foreach ($presets as $label => [$pf, $pt]) { $on = $pf === $from && $pt === $to; ?>
                <a class="chip text-decoration-none<?php echo $on ? ' active' : ''; ?>" href="<?php echo e($query(['from' => $pf, 'to' => $pt])); ?>"<?php echo $on ? ' aria-current="true"' : ''; ?>><?php echo $label; ?></a>
<?php } ?>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-3"><div class="card shadow-sm h-100"><div class="card-body">
            <div class="text-secondary small">Released</div>
            <div class="fs-4 fw-bold" id="totalCount"><?php echo number_format($total['count']); ?></div>
        </div></div></div>
        <div class="col-6 col-lg-3"><div class="card shadow-sm h-100"><div class="card-body">
            <div class="text-secondary small">Amount</div>
            <div class="fs-4 fw-bold text-success" id="totalAmount"><?php echo peso($total['amount']); ?></div>
        </div></div></div>
        <div class="col-6 col-lg-3"><div class="card shadow-sm h-100"><div class="card-body">
            <div class="text-secondary small">Residents served</div>
            <div class="fs-4 fw-bold"><?php echo number_format(count($residents)); ?></div>
        </div></div></div>
        <div class="col-6 col-lg-3"><div class="card shadow-sm h-100"><div class="card-body">
            <div class="text-secondary small">Most released</div>
            <div class="fs-6 fw-bold text-truncate" title="<?php echo e($topType); ?>"><?php echo $topType !== '' ? e($topType) : '&mdash;'; ?></div>
<?php if ($topType !== '') { ?>
            <div class="small text-secondary"><?php echo $byType[$topType]['count']; ?> released</div>
<?php } ?>
        </div></div></div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between gap-2">
            <span><?php echo $typeName ? e($typeName) : 'All clearances and forms'; ?> · <?php echo e($periodLabel); ?></span>
            <span class="fw-normal text-secondary"><?php echo ['month' => 'By month', 'or' => 'OR listing', 'type' => 'By clearance type'][$group]; ?></span>
        </div>
<?php if (!$releases) { ?>
        <div class="card-body text-secondary">No clearances or forms were released in this period.</div>
<?php } elseif ($group === 'or') { ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Date</th><th>OR no.</th><th>Payor</th><th>Clearance / form</th><th>CTC no.</th><th class="text-end">Amount</th></tr></thead>
                <tbody>
<?php foreach ($releases as $r) { ?>
                    <tr>
                        <td class="text-nowrap"><?php echo e(date('M j, Y g:i A', strtotime($r['release_Date']))); ?></td>
                        <td class="fw-semibold text-nowrap"><?php echo (string) $r['or_number'] !== '' ? e($r['or_number']) : '<span class="text-secondary fw-normal">&mdash;</span>'; ?></td>
                        <td><?php echo e(release_payor($r)); ?></td>
                        <td><?php echo e($r['clearance_form'] ?? $unknownType); ?><?php echo $r['purpose'] !== null ? '<div class="small text-secondary">' . e($r['purpose']) . '</div>' : ''; ?></td>
                        <td class="text-nowrap"><?php echo (string) $r['ctc_number'] !== '' ? e($r['ctc_number']) : '<span class="text-secondary">&mdash;</span>'; ?></td>
                        <td class="text-end text-nowrap"><?php echo peso(release_amount($r)); ?></td>
                    </tr>
<?php } ?>
                </tbody>
                <tfoot><tr class="fw-bold"><td colspan="5" class="text-end">Total · <?php echo number_format($total['count']); ?> <?php echo $total['count'] === 1 ? 'receipt' : 'receipts'; ?></td><td class="text-end text-nowrap"><?php echo peso($total['amount']); ?></td></tr></tfoot>
            </table>
        </div>
<?php } elseif ($group === 'month') { ?>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Month</th><th>Most released</th><th class="text-end">Released</th><th class="text-end">Amount</th></tr></thead>
                <tbody>
<?php foreach ($byMonth as $ym => $m) { arsort($m['types']); ?>
                    <tr>
                        <td class="fw-semibold text-nowrap"><a href="<?php echo e($query(['from' => $ym . '-01', 'to' => date('Y-m-t', strtotime($ym . '-01')), 'group' => null])); ?>"><?php echo e($monthLabel($ym)); ?></a></td>
                        <td class="small text-secondary"><?php echo e(implode(', ', array_map(function ($n, $c) { return "$n ($c)"; }, array_keys(array_slice($m['types'], 0, 3, true)), array_slice($m['types'], 0, 3)))); ?></td>
                        <td class="text-end"><?php echo number_format($m['count']); ?></td>
                        <td class="text-end text-nowrap"><?php echo peso($m['amount']); ?></td>
                    </tr>
<?php } ?>
                </tbody>
                <tfoot><tr class="fw-bold"><td colspan="2" class="text-end">Total</td><td class="text-end"><?php echo number_format($total['count']); ?></td><td class="text-end text-nowrap"><?php echo peso($total['amount']); ?></td></tr></tfoot>
            </table>
        </div>
<?php } else { ?>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Clearance / form · purpose</th><th style="width: 30%">Share</th><th class="text-end">Released</th><th class="text-end">Amount</th></tr></thead>
<?php foreach ($byType as $name => $t) { $pct = $total['count'] ? round($t['count'] / $total['count'] * 100) : 0; ?>
                <tbody>
                    <tr class="table-light">
                        <th><?php echo e($name); ?></th>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="progress flex-grow-1" style="height: 8px" role="progressbar" aria-label="Share of releases" aria-valuenow="<?php echo $pct; ?>" aria-valuemin="0" aria-valuemax="100"><div class="progress-bar bg-success" style="width: <?php echo $maxCount ? round($t['count'] / $maxCount * 100) : 0; ?>%"></div></div>
                                <span class="small text-secondary" style="width: 3rem"><?php echo $pct; ?>%</span>
                            </div>
                        </td>
                        <th class="text-end"><?php echo number_format($t['count']); ?></th>
                        <th class="text-end text-nowrap"><?php echo peso($t['amount']); ?></th>
                    </tr>
<?php foreach ($t['purposes'] as $purpose => $p) { ?>
                    <tr>
                        <td class="ps-4 text-secondary"><?php echo e($purpose); ?><?php echo $p['price'] !== null ? ' · ' . peso($p['price']) . ' each' : ''; ?></td>
                        <td></td>
                        <td class="text-end"><?php echo number_format($p['count']); ?></td>
                        <td class="text-end text-nowrap"><?php echo $p['price'] !== null ? peso($p['amount']) : '<span class="text-secondary">&mdash;</span>'; ?></td>
                    </tr>
<?php } ?>
                </tbody>
<?php } ?>
                <tfoot><tr class="fw-bold"><td colspan="2" class="text-end">Total</td><td class="text-end"><?php echo number_format($total['count']); ?></td><td class="text-end text-nowrap"><?php echo peso($total['amount']); ?></td></tr></tfoot>
            </table>
        </div>
<?php } ?>
    </div>
    <p class="small text-secondary mt-2 mb-0"><?php echo $total['count'] - $orCount > 0 ? number_format($total['count'] - $orCount) . ' releases in this period have no OR number (logged before OR numbers were kept). ' : ''; ?>Amounts are what was recorded as paid; releases logged before that use their purpose's current price in Finance → Clearance types &amp; amounts<?php echo $total['unpriced'] ? '; ' . number_format($total['unpriced']) . ' releases in this period have no purpose and are counted without an amount' : ''; ?>.<?php echo isset($byType[$unknownType]) ? ' "Unknown type" covers older releases whose clearance type was not recorded or was deleted.' : ''; ?></p>
</body>
</html>
