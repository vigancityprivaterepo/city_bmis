<?php
// Clearance report: how many of each clearance or form were released in a period and
// the amount they represent (by type with purposes, or by month), followed by the
// details of every receipt: OR number, requestor and amount. The CSV export and the
// printout carry both parts, for reporting to the City Treasury and for compliance.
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
$group = ($_GET['group'] ?? '') === 'month' ? 'month' : 'type';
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
$releases = all_rows($db, "SELECT r.release_ID, r.res_ID, r.release_Date, r.or_number, r.ctc_number, r.amount_paid,
                                  l.clearance_id, l.clearance_form, s.purpose, s.price, rd.res_fName, rd.res_mName, rd.res_lName
                           FROM form_release r
                           LEFT JOIN finance_clearance_list l ON l.clearance_id = r.form_ID
                           LEFT JOIN finance_clearance_set s ON s.purpose_id = r.purpose_ID
                           LEFT JOIN resident_detail rd ON rd.res_ID = r.res_ID
                           WHERE r.release_Date >= ? AND r.release_Date < DATE_ADD(?, INTERVAL 1 DAY)
                             AND (? = 0 OR r.form_ID = ?)
                           ORDER BY r.release_Date, r.or_number", 'ssii', $from, $to, $type, $type);

$unknownType = 'Unknown type (older releases)';

function release_requestor($r) {
    $name = trim(preg_replace('/\s+/', ' ', ($r['res_fName'] ?? '') . ' ' . ($r['res_mName'] ?? '') . ' ' . ($r['res_lName'] ?? '')));
    return $name !== '' ? $name : 'No resident recorded';
}

function release_amount($r) {
    return $r['amount_paid'] !== null ? (float) $r['amount_paid'] : (float) ($r['price'] ?? 0);
}

$total = ['count' => 0, 'amount' => 0.0, 'unpriced' => 0, 'no_or' => 0];
$byType = [];
$byMonth = [];
$residents = [];
foreach ($releases as $r) {
    $name = $r['clearance_form'] ?? $unknownType;
    $purpose = $r['purpose'] ?? 'No purpose recorded';
    $amount = release_amount($r);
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
    if ((string) $r['or_number'] === '') {
        $total['no_or']++;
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
$notes = ($total['no_or'] ? number_format($total['no_or']) . ' releases have no OR number (logged before OR numbers were kept). ' : '')
    . 'Amounts are what was recorded as paid; releases logged before that use their purpose\'s current price'
    . ($total['unpriced'] ? ', and ' . number_format($total['unpriced']) . ' had no purpose and no amount' : '') . '.';

// ---- CSV export: summary, then every receipt ----
if ($export === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="clearance-report-' . $from . '-to-' . $to . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF"); // Excel reads UTF-8 (₱, ñ) correctly with a BOM
    fputcsv($out, ['Report of clearances and forms released', $periodLabel, $typeName ?: 'All clearances and forms']);
    fputcsv($out, []);
    fputcsv($out, ['Summary']);
    if ($group === 'month') {
        fputcsv($out, ['Month', 'Released', 'Amount (PHP)']);
        foreach ($byMonth as $ym => $m) {
            fputcsv($out, [$monthLabel($ym), $m['count'], number_format($m['amount'], 2, '.', '')]);
        }
        fputcsv($out, ['Total', $total['count'], number_format($total['amount'], 2, '.', '')]);
    } else {
        fputcsv($out, ['Clearance / form', 'Purpose', 'Released', 'Amount (PHP)']);
        foreach ($byType as $name => $t) {
            foreach ($t['purposes'] as $purpose => $p) {
                fputcsv($out, [$name, $purpose, $p['count'], number_format($p['amount'], 2, '.', '')]);
            }
        }
        fputcsv($out, ['Total', '', $total['count'], number_format($total['amount'], 2, '.', '')]);
    }
    fputcsv($out, []);
    fputcsv($out, ['Details of receipts']);
    fputcsv($out, ['Date', 'OR no.', 'Requestor', 'Clearance / form', 'Purpose', 'CTC no.', 'Amount (PHP)']);
    foreach ($releases as $r) {
        fputcsv($out, [substr($r['release_Date'], 0, 10), $r['or_number'], release_requestor($r), $r['clearance_form'] ?? $unknownType,
            $r['purpose'], $r['ctc_number'], number_format(release_amount($r), 2, '.', '')]);
    }
    fputcsv($out, ['Total', '', '', '', '', '', number_format($total['amount'], 2, '.', '')]);
    fputcsv($out, []);
    fputcsv($out, [$notes]);
    exit;
}

// ---- PDF: summary, then every receipt, then signatories ----
if ($export === 'pdf') {
    $h = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
    $place = one_row($db, 'SELECT brgy_Name, citymun_Name, province_Name FROM brgy_address_info LIMIT 1') ?: ['brgy_Name' => '', 'citymun_Name' => '', 'province_Name' => ''];
    $tc = function ($s) { return str_replace([' Of ', ' De '], [' of ', ' de '], ucwords(strtolower((string) $s))); };
    $city = $tc($place['citymun_Name']);
    $officer = function ($position) use ($db) {
        $r = one_row($db, 'SELECT Fullname FROM accounts WHERE Position = ? LIMIT 1', 's', $position);
        return $r['Fullname'] ?? '';
    };
    $th = 'style="background-color:#e3f5ec; font-weight:bold;"';

    $html = '<div style="text-align:center; line-height:1.35; color:#000000;">Republic of the Philippines<br>Province of ' . $h($tc($place['province_Name'])) . '<br>'
        . $h(stripos($city, 'City') === 0 ? $city : 'Municipality of ' . $city) . '<br><b>BARANGAY ' . $h(strtoupper($place['brgy_Name'])) . '</b><br><br>'
        . '<span style="font-size:13pt;"><b>REPORT OF CLEARANCES AND FORMS RELEASED</b></span><br>' . $h($periodLabel) . ($typeName ? ' · ' . $h($typeName) : '') . '</div>';

    // Summary
    $html .= '<p style="font-weight:bold;">SUMMARY</p><table border="0.4" cellpadding="4" style="color:#000000;">';
    if ($group === 'month') {
        $html .= '<tr ' . $th . '><td width="50%">Month</td><td width="20%" align="right">Released</td><td width="30%" align="right">Amount</td></tr>';
        foreach ($byMonth as $ym => $m) {
            $html .= '<tr><td width="50%">' . $h($monthLabel($ym)) . '</td><td width="20%" align="right">' . $m['count'] . '</td><td width="30%" align="right">' . number_format($m['amount'], 2) . '</td></tr>';
        }
        $html .= '<tr style="font-weight:bold;"><td width="50%" align="right">TOTAL</td><td width="20%" align="right">' . $total['count'] . '</td><td width="30%" align="right">' . number_format($total['amount'], 2) . '</td></tr>';
    } else {
        $html .= '<tr ' . $th . '><td width="35%">Clearance / form</td><td width="35%">Purpose</td><td width="12%" align="right">Released</td><td width="18%" align="right">Amount</td></tr>';
        foreach ($byType as $name => $t) {
            $first = true;
            foreach ($t['purposes'] as $purpose => $p) {
                $html .= '<tr><td width="35%">' . ($first ? '<b>' . $h($name) . '</b>' : '') . '</td><td width="35%">' . $h($purpose) . '</td><td width="12%" align="right">' . $p['count'] . '</td><td width="18%" align="right">' . number_format($p['amount'], 2) . '</td></tr>';
                $first = false;
            }
        }
        $html .= '<tr style="font-weight:bold;"><td width="70%" align="right">TOTAL</td><td width="12%" align="right">' . $total['count'] . '</td><td width="18%" align="right">' . number_format($total['amount'], 2) . '</td></tr>';
    }
    if (!$releases) {
        $html .= '<tr><td colspan="4" align="center">No clearances or forms were released in this period.</td></tr>';
    }
    $html .= '</table>';

    // Details of receipts
    $html .= '<p style="font-weight:bold;">DETAILS OF RECEIPTS</p><table border="0.4" cellpadding="4" style="color:#000000;">'
        . '<thead><tr ' . $th . '><td width="13%">OR no.</td><td width="12%">Date</td><td width="28%">Requestor</td><td width="33%">Clearance / form</td><td width="14%" align="right">Amount</td></tr></thead>';
    foreach ($releases as $r) {
        $nature = ($r['clearance_form'] ?? $unknownType) . ($r['purpose'] !== null ? ' – ' . $r['purpose'] : '');
        $html .= '<tr nobr="true"><td width="13%">' . $h((string) $r['or_number'] !== '' ? $r['or_number'] : '—') . '</td><td width="12%">' . $h(date('m/d/Y', strtotime($r['release_Date'])))
            . '</td><td width="28%">' . $h(release_requestor($r)) . '</td><td width="33%">' . $h($nature) . '</td><td width="14%" align="right">' . number_format(release_amount($r), 2) . '</td></tr>';
    }
    $html .= '<tr style="font-weight:bold;"><td width="86%" align="right">TOTAL (' . $total['count'] . ' ' . ($total['count'] === 1 ? 'receipt' : 'receipts') . ')</td><td width="14%" align="right">' . number_format($total['amount'], 2) . '</td></tr></table>';

    $html .= '<p style="font-size:8pt; color:#444444;">Residents served: ' . count($residents) . '. ' . $h($notes) . ' Generated ' . date('M j, Y g:i A') . '.</p><br>';
    $html .= '<table cellpadding="2" style="color:#000000;" nobr="true"><tr>'
        . '<td width="34%">Prepared by:<br><br><br><b>' . $h($officer('Barangay Secretary')) . '</b><br>Barangay Secretary</td>'
        . '<td width="33%">Certified correct:<br><br><br><b>' . $h($officer('Barangay Treasurer')) . '</b><br>Barangay Treasurer</td>'
        . '<td width="33%">Noted by:<br><br><br><b>' . $h($officer('Barangay Captain')) . '</b><br>Punong Barangay</td></tr></table>';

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
$query = function ($changes) use ($from, $to, $type, $group) {
    $q = array_merge(['from' => $from, 'to' => $to, 'type' => $type ?: null, 'group' => $group === 'month' ? 'month' : null], $changes);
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
                    <label class="form-label" for="group">Summary</label>
                    <select class="form-select" id="group" name="group">
                        <option value="">By clearance type</option>
                        <option value="month"<?php echo $group === 'month' ? ' selected' : ''; ?>>By month</option>
                    </select>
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

    <div class="card shadow-sm mb-3">
        <div class="card-header d-flex flex-wrap justify-content-between gap-2">
            <span>Summary · <?php echo $typeName ? e($typeName) : 'All clearances and forms'; ?> · <?php echo e($periodLabel); ?></span>
            <span class="fw-normal text-secondary"><?php echo $group === 'month' ? 'By month' : 'By clearance type'; ?></span>
        </div>
<?php if (!$releases) { ?>
        <div class="card-body text-secondary">No clearances or forms were released in this period.</div>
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
                        <td class="text-end text-nowrap"><?php echo $p['amount'] > 0 || $p['price'] !== null ? peso($p['amount']) : '<span class="text-secondary">&mdash;</span>'; ?></td>
                    </tr>
<?php } ?>
                </tbody>
<?php } ?>
                <tfoot><tr class="fw-bold"><td colspan="2" class="text-end">Total</td><td class="text-end"><?php echo number_format($total['count']); ?></td><td class="text-end text-nowrap"><?php echo peso($total['amount']); ?></td></tr></tfoot>
            </table>
        </div>
<?php } ?>
    </div>

    <div class="card shadow-sm" id="receipts">
        <div class="card-header d-flex flex-wrap justify-content-between gap-2">
            <span>Details of receipts</span>
            <span class="fw-normal text-secondary"><?php echo number_format($total['count']); ?> <?php echo $total['count'] === 1 ? 'receipt' : 'receipts'; ?> · <?php echo peso($total['amount']); ?></span>
        </div>
<?php if (!$releases) { ?>
        <div class="card-body text-secondary">No receipts in this period.</div>
<?php } else { ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Date</th><th>OR no.</th><th>Requestor</th><th>Clearance / form</th><th>CTC no.</th><th class="text-end">Amount</th></tr></thead>
                <tbody>
<?php foreach ($releases as $r) { ?>
                    <tr>
                        <td class="text-nowrap"><?php echo e(date('M j, Y g:i A', strtotime($r['release_Date']))); ?></td>
                        <td class="fw-semibold text-nowrap"><?php echo (string) $r['or_number'] !== '' ? e($r['or_number']) : '<span class="text-secondary fw-normal">&mdash;</span>'; ?></td>
                        <td><?php echo e(release_requestor($r)); ?></td>
                        <td><?php echo e($r['clearance_form'] ?? $unknownType); ?><?php echo $r['purpose'] !== null ? '<div class="small text-secondary">' . e($r['purpose']) . '</div>' : ''; ?></td>
                        <td class="text-nowrap"><?php echo (string) $r['ctc_number'] !== '' ? e($r['ctc_number']) : '<span class="text-secondary">&mdash;</span>'; ?></td>
                        <td class="text-end text-nowrap"><?php echo peso(release_amount($r)); ?></td>
                    </tr>
<?php } ?>
                </tbody>
                <tfoot><tr class="fw-bold"><td colspan="5" class="text-end">Total</td><td class="text-end text-nowrap"><?php echo peso($total['amount']); ?></td></tr></tfoot>
            </table>
        </div>
<?php } ?>
    </div>
    <p class="small text-secondary mt-2 mb-0"><?php echo e($notes); ?><?php echo isset($byType[$unknownType]) ? ' "Unknown type" covers older releases whose clearance type was not recorded or was deleted.' : ''; ?></p>
</body>
</html>
