<?php
// Clearance report: how many of each clearance or form were released in a period and
// the amount they represent (by type with purposes, or by month), followed by the
// details of every receipt: OR number, requestor and amount. Community tax certificates
// issued in the period (Community tax, ctc.php) follow as a collection of their own: they
// are not clearances and are reported apart. The CSV export and the printout carry every
// part, for reporting to the City Treasury and for compliance.
require_once __DIR__ . '/../layout/app.php';
app_require_module('clearance');
require_once __DIR__ . '/or_numbers.php';

// Period: one of the presets, or a custom from/to range; this month by default.
function report_date($s, $fallback) {
    $d = DateTime::createFromFormat('!Y-m-d', (string) $s);
    return $d && $d->format('Y-m-d') === $s ? $s : $fallback;
}
$presets = [
    'month' => ['This month', date('Y-m-01'), date('Y-m-d')],
    'last-month' => ['Last month', date('Y-m-01', strtotime('first day of last month')), date('Y-m-t', strtotime('first day of last month'))],
    'quarter' => ['This quarter', date('Y-') . sprintf('%02d', (int) (ceil(date('n') / 3) * 3 - 2)) . '-01', date('Y-m-d')],
    'year' => ['This year', date('Y-01-01'), date('Y-m-d')],
    'last-year' => ['Last year', (date('Y') - 1) . '-01-01', (date('Y') - 1) . '-12-31'],
];
$period = $_GET['period'] ?? '';
if (isset($presets[$period])) {
    [, $from, $to] = $presets[$period];
} else {
    $from = report_date($_GET['from'] ?? '', date('Y-m-01'));
    $to = report_date($_GET['to'] ?? '', date('Y-m-d'));
    if ($to < $from) {
        [$from, $to] = [$to, $from];
    }
    $period = 'custom';
    foreach ($presets as $key => [, $pf, $pt]) {
        if ($pf === $from && $pt === $to) {
            $period = $key;
        }
    }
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

// Community tax certificates issued in the period; left out when one clearance type is chosen.
$showCtc = $type === 0 && ctc_register_ready($db);
$ctcs = $showCtc
    ? all_rows($db, 'SELECT * FROM ctc_issue WHERE issued_at >= ? AND issued_at < DATE_ADD(?, INTERVAL 1 DAY) ORDER BY issued_at, ctc_number', 'ss', $from, $to)
    : [];
$ctcTotal = ['basic' => 0.0, 'additional' => 0.0, 'interest' => 0.0, 'total' => 0.0];
// A voided CTC is still listed (the form number was used) but adds nothing.
$ctcVoid = function ($c) { return !empty($c['voided_at']); };
$ctcName = function ($c) use ($ctcVoid) { return $c['name'] . ($ctcVoid($c) ? ' (VOID: ' . $c['void_reason'] . ')' : ''); };
foreach ($ctcs as $c) {
    if ($ctcVoid($c)) {
        continue;
    }
    $ctcTotal['basic'] += (float) $c['basic_tax'];
    $ctcTotal['additional'] += (float) $c['additional_tax'];
    $ctcTotal['interest'] += (float) $c['interest'];
    $ctcTotal['total'] += (float) $c['total'];
}
$ctcCounted = count(array_filter($ctcs, function ($c) use ($ctcVoid) { return !$ctcVoid($c); }));
$ctcLabel = $ctcCounted . ' ' . ($ctcCounted === 1 ? 'CTC' : 'CTCs') . (count($ctcs) > $ctcCounted ? ', ' . (count($ctcs) - $ctcCounted) . ' void' : '');
// Interest is no longer charged; its column shows only while a listed CTC carries some.
$ctcInterest = (bool) array_filter($ctcs, function ($c) { return (float) $c['interest'] > 0; });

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
    fputcsv($out, ['Report of clearances and forms released', $periodLabel, $typeName ?: 'All clearances and forms'], ',', '"', '');
    fputcsv($out, [], ',', '"', '');
    fputcsv($out, ['Summary'], ',', '"', '');
    if ($group === 'month') {
        fputcsv($out, ['Month', 'Released', 'Amount (PHP)'], ',', '"', '');
        foreach ($byMonth as $ym => $m) {
            fputcsv($out, [$monthLabel($ym), $m['count'], number_format($m['amount'], 2, '.', '')], ',', '"', '');
        }
        fputcsv($out, ['Total', $total['count'], number_format($total['amount'], 2, '.', '')], ',', '"', '');
    } else {
        fputcsv($out, ['Clearance / form', 'Purpose', 'Released', 'Amount (PHP)'], ',', '"', '');
        foreach ($byType as $name => $t) {
            foreach ($t['purposes'] as $purpose => $p) {
                fputcsv($out, [$name, $purpose, $p['count'], number_format($p['amount'], 2, '.', '')], ',', '"', '');
            }
        }
        fputcsv($out, ['Total', '', $total['count'], number_format($total['amount'], 2, '.', '')], ',', '"', '');
    }
    fputcsv($out, [], ',', '"', '');
    fputcsv($out, ['Details of receipts'], ',', '"', '');
    fputcsv($out, ['Date', 'OR no.', 'Requestor', 'Clearance / form', 'Purpose', 'CTC no.', 'Amount (PHP)'], ',', '"', '');
    foreach ($releases as $r) {
        fputcsv($out, [substr($r['release_Date'], 0, 10), $r['or_number'], release_requestor($r), $r['clearance_form'] ?? $unknownType,
            $r['purpose'], $r['ctc_number'], number_format(release_amount($r), 2, '.', '')], ',', '"', '');
    }
    fputcsv($out, ['Total', '', '', '', '', '', number_format($total['amount'], 2, '.', '')], ',', '"', '');
    if ($showCtc) {
        $n = function ($v) { return number_format((float) $v, 2, '.', ''); };
        fputcsv($out, [], ',', '"', '');
        fputcsv($out, ['Community tax certificates'], ',', '"', '');
        $ci = function (array $row) use ($ctcInterest) { if (!$ctcInterest) { array_splice($row, 5, 1); } return $row; };
        fputcsv($out, $ci(['Date', 'CTC no.', 'Taxpayer', 'Basic (PHP)', 'Additional (PHP)', 'Interest (PHP)', 'Total (PHP)']), ',', '"', '');
        foreach ($ctcs as $c) {
            $z = $ctcVoid($c);
            fputcsv($out, $ci([substr($c['issued_at'], 0, 10), $c['ctc_number'], $ctcName($c), $n($z ? 0 : $c['basic_tax']), $n($z ? 0 : $c['additional_tax']), $n($z ? 0 : $c['interest']), $n($z ? 0 : $c['total'])]), ',', '"', '');
        }
        fputcsv($out, $ci(['Total', $ctcLabel, '', $n($ctcTotal['basic']), $n($ctcTotal['additional']), $n($ctcTotal['interest']), $n($ctcTotal['total'])]), ',', '"', '');
    }
    fputcsv($out, [], ',', '"', '');
    fputcsv($out, [$notes], ',', '"', '');
    exit;
}

// ---- PDF: summary, then every receipt, then signatories ----
if ($export === 'pdf') {
    require_once __DIR__ . '/../layout/print_header.php';
    $h = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
    $officer = function ($position) use ($db) {
        $r = one_row($db, 'SELECT Fullname FROM accounts WHERE Position = ? LIMIT 1', 's', $position);
        return $r['Fullname'] ?? '';
    };
    $th = 'style="background-color:#e3f5ec; font-weight:bold;"';

    $html = '<div style="text-align:center; line-height:1.35; color:#000000;">' . print_address_html() . '<br><br>'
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
        $html .= '<tr nobr="true"><td width="13%">' . $h((string) $r['or_number'] !== '' ? $r['or_number'] : '–') . '</td><td width="12%">' . $h(date('m/d/Y', strtotime($r['release_Date'])))
            . '</td><td width="28%">' . $h(release_requestor($r)) . '</td><td width="33%">' . $h($nature) . '</td><td width="14%" align="right">' . number_format(release_amount($r), 2) . '</td></tr>';
    }
    $html .= '<tr style="font-weight:bold;"><td width="86%" align="right">TOTAL (' . $total['count'] . ' ' . ($total['count'] === 1 ? 'receipt' : 'receipts') . ')</td><td width="14%" align="right">' . number_format($total['amount'], 2) . '</td></tr></table>';

    if ($showCtc) {
        $wName = $ctcInterest ? 28 : 39;
        $html .= '<p style="font-weight:bold;">COMMUNITY TAX CERTIFICATES</p><table border="0.4" cellpadding="4" style="color:#000000;">'
            . '<thead><tr ' . $th . '><td width="12%">CTC no.</td><td width="12%">Date</td><td width="' . $wName . '%">Taxpayer</td><td width="11%" align="right">Basic</td><td width="13%" align="right">Additional</td>' . ($ctcInterest ? '<td width="11%" align="right">Interest</td>' : '') . '<td width="13%" align="right">Total</td></tr></thead>';
        foreach ($ctcs as $c) {
            $amt = function ($v) use ($c, $ctcVoid) { return $ctcVoid($c) ? '–' : number_format($v, 2); };
            $html .= '<tr nobr="true"><td width="12%">' . $h($c['ctc_number']) . '</td><td width="12%">' . $h(date('m/d/Y', strtotime($c['issued_at']))) . '</td><td width="' . $wName . '%">' . $h($ctcName($c))
                . '</td><td width="11%" align="right">' . $amt($c['basic_tax']) . '</td><td width="13%" align="right">' . $amt($c['additional_tax'])
                . '</td>' . ($ctcInterest ? '<td width="11%" align="right">' . $amt($c['interest']) . '</td>' : '') . '<td width="13%" align="right">' . $amt($c['total']) . '</td></tr>';
        }
        if (!$ctcs) {
            $html .= '<tr><td width="100%" align="center">No community tax certificates were issued in this period.</td></tr>';
        }
        $html .= '<tr style="font-weight:bold;"><td width="' . (24 + $wName) . '%" align="right">TOTAL (' . $ctcLabel . ')</td><td width="11%" align="right">' . number_format($ctcTotal['basic'], 2)
            . '</td><td width="13%" align="right">' . number_format($ctcTotal['additional'], 2) . '</td>' . ($ctcInterest ? '<td width="11%" align="right">' . number_format($ctcTotal['interest'], 2) . '</td>' : '')
            . '<td width="13%" align="right">' . number_format($ctcTotal['total'], 2) . '</td></tr></table>';
    }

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
    print_logos_tcpdf($pdf, 12);
    $pdf->writeHTML($html, true, false, true, false, '');
    $pdf->Output('clearance-report-' . $from . '-to-' . $to . '.pdf', 'I');
    exit;
}

// ---- Page ----
$query = function ($changes) use ($from, $to, $type, $group) {
    $q = array_merge(['from' => $from, 'to' => $to, 'type' => $type ?: null, 'group' => $group === 'month' ? 'month' : null], $changes);
    return 'Report.php?' . http_build_query(array_filter($q, function ($v) { return $v !== null && $v !== ''; }));
};
$maxCount = $byType ? max(array_column($byType, 'count')) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo app_head('Clearance report'); ?>
</head>
<body>
<?php
    echo ui_actions('<a class="btn btn-outline-primary" href="' . e($query(['export' => 'csv'])) . '">Export CSV</a>'
        . '<a class="btn btn-primary" target="_blank" href="' . e($query(['export' => 'pdf'])) . '">Print report</a>');
?>
    <div class="list-filter">
        <form method="get" class="d-flex flex-wrap align-items-end gap-2" id="reportForm">
                <div>
                    <label class="form-label" for="period">Period</label>
                    <select class="form-select" id="period" name="period">
<?php foreach ($presets as $key => [$label]) { ?>
                        <option value="<?php echo $key; ?>"<?php echo $period === $key ? ' selected' : ''; ?>><?php echo $label; ?></option>
<?php } ?>
                        <option value="custom"<?php echo $period === 'custom' ? ' selected' : ''; ?>>Custom dates</option>
                    </select>
                </div>
                <div class="js-custom"<?php echo $period === 'custom' ? '' : ' hidden'; ?>>
                    <label class="form-label" for="from">From</label>
                    <input class="form-control" type="date" id="from" name="from" value="<?php echo e($from); ?>">
                </div>
                <div class="js-custom"<?php echo $period === 'custom' ? '' : ' hidden'; ?>>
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
                <button class="btn btn-primary js-custom" type="submit"<?php echo $period === 'custom' ? '' : ' hidden'; ?>>Show</button>
            </form>
    </div>
    <script>
    // Choosing from a dropdown shows the report at once; custom dates wait for Show.
    (function () {
        var form = document.getElementById('reportForm');
        form.addEventListener('change', function (ev) {
            var custom = form.elements.period.value === 'custom';
            form.querySelectorAll('.js-custom').forEach(function (el) { el.hidden = !custom; });
            if (ev.target.tagName === 'SELECT' && !custom) {
                form.elements.from.disabled = form.elements.to.disabled = true; // the period sets the dates
                form.submit();
            }
        });
    })();
    </script>

    <div class="card shadow-sm mb-3">
        <div class="card-header d-flex flex-wrap justify-content-between gap-2">
            <span>Summary · <?php echo $typeName ? e($typeName) : 'All clearances and forms'; ?> · <?php echo e($periodLabel); ?></span>
            <span class="fw-normal text-secondary"><span id="totalCount"><?php echo number_format($total['count']); ?></span> released · <?php echo peso($total['amount']); ?> · <?php echo $group === 'month' ? 'By month' : 'By clearance type'; ?></span>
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
                        <td class="text-end text-nowrap"><?php echo $p['amount'] > 0 || $p['price'] !== null ? peso($p['amount']) : '<span class="text-secondary">&ndash;</span>'; ?></td>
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
                        <td class="fw-semibold text-nowrap"><?php echo (string) $r['or_number'] !== '' ? e($r['or_number']) : '<span class="text-secondary fw-normal">&ndash;</span>'; ?></td>
                        <td><?php echo e(release_requestor($r)); ?></td>
                        <td><?php echo e($r['clearance_form'] ?? $unknownType); ?><?php echo $r['purpose'] !== null ? '<div class="small text-secondary">' . e($r['purpose']) . '</div>' : ''; ?></td>
                        <td class="text-nowrap"><?php echo (string) $r['ctc_number'] !== '' ? e($r['ctc_number']) : '<span class="text-secondary">&ndash;</span>'; ?></td>
                        <td class="text-end text-nowrap"><?php echo peso(release_amount($r)); ?></td>
                    </tr>
<?php } ?>
                </tbody>
                <tfoot><tr class="fw-bold"><td colspan="5" class="text-end">Total</td><td class="text-end text-nowrap"><?php echo peso($total['amount']); ?></td></tr></tfoot>
            </table>
        </div>
<?php } ?>
    </div>
<?php if ($showCtc) { ?>
    <div class="card shadow-sm mt-3" id="ctcs">
        <div class="card-header d-flex flex-wrap justify-content-between gap-2">
            <span>Community tax certificates</span>
            <span class="fw-normal text-secondary"><?php echo e($ctcLabel); ?> · <?php echo peso($ctcTotal['total']); ?></span>
        </div>
<?php if (!$ctcs) { ?>
        <div class="card-body text-secondary">No community tax certificates were issued in this period.</div>
<?php } else { ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Date</th><th>CTC no.</th><th>Taxpayer</th><th class="text-end">Basic</th><th class="text-end">Additional</th><?php if ($ctcInterest) { ?><th class="text-end">Interest</th><?php } ?><th class="text-end">Total</th></tr></thead>
                <tbody>
<?php foreach ($ctcs as $c) { $cv = $ctcVoid($c); ?>
                    <tr<?php echo $cv ? ' class="is-void"' : ''; ?>>
                        <td class="text-nowrap"><?php echo e(date('M j, Y g:i A', strtotime($c['issued_at']))); ?></td>
                        <td class="fw-semibold text-nowrap"><?php echo e($c['ctc_number']); ?></td>
                        <td><?php echo e($c['name']); ?><?php if ($cv) { ?> <span class="badge text-bg-secondary">Void</span><div class="small"><?php echo e($c['void_reason']); ?></div><?php } ?></td>
                        <td class="text-end text-nowrap"><?php echo peso($c['basic_tax']); ?></td>
                        <td class="text-end text-nowrap"><?php echo peso($c['additional_tax']); ?></td>
<?php if ($ctcInterest) { ?>
                        <td class="text-end text-nowrap"><?php echo peso($c['interest']); ?></td>
<?php } ?>
                        <td class="text-end text-nowrap"><?php echo peso($c['total']); ?></td>
                    </tr>
<?php } ?>
                </tbody>
                <tfoot><tr class="fw-bold"><td colspan="3" class="text-end">Total</td><td class="text-end text-nowrap"><?php echo peso($ctcTotal['basic']); ?></td><td class="text-end text-nowrap"><?php echo peso($ctcTotal['additional']); ?></td><?php if ($ctcInterest) { ?><td class="text-end text-nowrap"><?php echo peso($ctcTotal['interest']); ?></td><?php } ?><td class="text-end text-nowrap"><?php echo peso($ctcTotal['total']); ?></td></tr></tfoot>
            </table>
        </div>
<?php } ?>
    </div>
<?php } ?>
    <p class="small text-secondary mt-2 mb-0"><?php echo e($notes); ?><?php echo isset($byType[$unknownType]) ? ' "Unknown type" covers older releases whose clearance type was not recorded or was deleted.' : ''; ?></p>
</body>
</html>
