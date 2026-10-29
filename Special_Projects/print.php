<?php
// One printout for the Special Projects lists, matching what the page shows:
//   print.php?list=projects&y=2018[&f=bdf]   Annual Investment Plan (one fund or all)
//   print.php?list=youth&y=2018              Youth investment plan
//   print.php?list=procurement               Procurement plan
// Place names and logos come from Clearance & Forms settings. Replaces the
// view_tblprint*.php printouts, whose totals came from whichever page was opened last.
require __DIR__ . '/lib.php';

$list = $_GET['list'] ?? 'projects';
$year = (int) ($_GET['y'] ?? date('Y'));
$fund = isset(PROJECT_FUNDS[$_GET['f'] ?? '']) ? $_GET['f'] : '';

function cell($s, $attrs = '') {
    return '<td' . $attrs . '>' . htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8') . '</td>';
}

function pdf_date($d) {
    return $d && $d !== '0000-00-00' ? date('M j, Y', strtotime($d)) : '';
}

$money = function ($n) { return number_format((float) $n, 2); };

if ($list === 'youth') {
    $title = 'ANNUAL BARANGAY YOUTH INVESTMENT PROGRAM';
    $subtitle = 'Budget Year ' . $year;
    $rows = all_rows($db, 'SELECT * FROM youth_investment WHERE year = ? ORDER BY start, youth_id', 'i', $year);
    $head = ['Gaps / issues' => 18, 'Programs / projects / activities' => 22, 'Result / targets / beneficiaries' => 20, 'Start' => 10, 'Completion' => 10, 'Cost' => 12, 'Status' => 8];
    $body = '';
    foreach ($rows as $r) {
        $body .= '<tr>' . cell($r['issues']) . cell($r['programs']) . cell($r['result']) . cell(pdf_date($r['start'])) . cell(pdf_date($r['end'])) . cell($money($r['amount']), ' align="right"') . cell($r['status']) . '</tr>';
    }
    $total = array_sum(array_column($rows, 'amount'));
    $totalSpan = 5;
} elseif ($list === 'procurement') {
    $title = 'ANNUAL PROCUREMENT PLAN';
    $subtitle = '';
    $rows = all_rows($db, 'SELECT * FROM annual_procurement ORDER BY item, id');
    $head = ['Item' => 26, 'Description' => 30, 'Quantity' => 10, 'Unit' => 8, 'Unit cost' => 12, 'Total' => 14];
    $body = '';
    foreach ($rows as $r) {
        $body .= '<tr>' . cell($r['item']) . cell($r['description']) . cell(number_format((int) $r['quantity']), ' align="right"') . cell($r['unit']) . cell($money($r['ucost']), ' align="right"') . cell($money($r['total']), ' align="right"') . '</tr>';
    }
    $total = array_sum(array_column($rows, 'total'));
    $totalSpan = 5;
} else {
    $list = 'projects';
    $title = $fund ? strtoupper(PROJECT_FUNDS[$fund][0]) : 'ANNUAL INVESTMENT PROGRAM';
    $subtitle = 'Details of Program / Project / Activity by Sector · Budget Year ' . $year;
    $rows = array_values(array_filter(all_rows($db, 'SELECT * FROM annual_project WHERE year = ? ORDER BY start, project_id', 'i', $year), function ($r) use ($fund) {
        return $fund === '' || project_fund_key($r['source']) === $fund;
    }));
    $head = ['AIP code' => 7, 'Programs / projects / activities' => 17, 'Implementing office' => 11, 'Start' => 9, 'Completion' => 9, 'Expected output' => 16, 'Source of funds' => 15, 'Cost' => 9, 'Status' => 7];
    $body = '';
    foreach ($rows as $r) {
        $body .= '<tr>' . cell((int) $r['aip'] ?: '') . cell($r['program']) . cell($r['department']) . cell(pdf_date($r['start'])) . cell(pdf_date($r['end']))
            . cell($r['e_output']) . cell($r['source']) . cell($money($r['amount']), ' align="right"') . cell($r['status']) . '</tr>';
    }
    $total = array_sum(array_column($rows, 'amount'));
    $totalSpan = 7;
}

$place = one_row($db, 'SELECT brgy_Name, citymun_Name, province_Name FROM brgy_address_info LIMIT 1') ?: ['brgy_Name' => '', 'citymun_Name' => '', 'province_Name' => ''];
$titleCase = function ($s) { return str_replace([' Of ', ' De '], [' of ', ' de '], ucwords(strtolower((string) $s))); };
$city = $titleCase($place['citymun_Name']);
$cityLine = stripos($city, 'City') === 0 ? $city : 'Municipality of ' . $city;
$officer = function ($position) use ($db) {
    $r = one_row($db, 'SELECT Fullname FROM accounts WHERE Position = ? LIMIT 1', 's', $position);
    return $r['Fullname'] ?? '';
};
$logos = [];
foreach (all_rows($db, "SELECT logo_Name, logo_img FROM ref_logo WHERE logo_Name IN ('Barangay Logo', 'Municipal Logo')") as $l) {
    if ($l['logo_img'] !== null && $l['logo_img'] !== '' && @getimagesizefromstring($l['logo_img'])) {
        $logos[$l['logo_Name']] = $l['logo_img'];
    }
}

require_once __DIR__ . '/../Health_and_Sanitation/tcpdf/tcpdf.php';
$pdf = new TCPDF($list === 'procurement' ? 'P' : 'L', 'mm', 'A4', true, 'UTF-8', false);
$pdf->SetTitle(ucwords(strtolower($title)) . ($subtitle ? ' ' . $year : ''));
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);
$pdf->SetMargins(12, 12, 12);
$pdf->SetAutoPageBreak(true, 14);
$pdf->SetFont('helvetica', '', 9);
$pdf->SetTextColor(0, 0, 0);
$pdf->AddPage();

$pageW = $pdf->getPageWidth();
if (isset($logos['Barangay Logo'])) {
    $pdf->Image('@' . $logos['Barangay Logo'], 30, 10, 22, 22, '', '', '', true);
}
if (isset($logos['Municipal Logo'])) {
    $pdf->Image('@' . $logos['Municipal Logo'], $pageW - 52, 10, 22, 22, '', '', '', true);
}

$h = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
$html = '<div style="text-align:center; line-height:1.35; color:#000000;">Republic of the Philippines<br>Province of ' . $h($titleCase($place['province_Name'])) . '<br>' . $h($cityLine)
    . '<br><b>BARANGAY ' . $h(strtoupper($place['brgy_Name'])) . '</b><br><br><span style="font-size:13pt;"><b>' . $h($title) . '</b></span>'
    . ($subtitle ? '<br>' . $h($subtitle) : '') . '</div><br>';

$html .= '<table border="0.4" cellpadding="3" style="color:#000000;"><thead><tr style="background-color:#e3f5ec; font-weight:bold;">';
foreach ($head as $label => $w) {
    $html .= '<th width="' . $w . '%" align="center">' . $h($label) . '</th>';
}
$html .= '</tr></thead><tbody>';
if ($body === '') {
    $html .= '<tr><td colspan="' . count($head) . '" align="center">No entries.</td></tr>';
} else {
    // TCPDF needs the widths on body cells too.
    $widths = array_values($head);
    $body = preg_replace_callback('#<tr>(.*?)</tr>#s', function ($m) use ($widths) {
        $i = 0;
        return '<tr>' . preg_replace_callback('#<td#', function () use (&$i, $widths) { return '<td width="' . $widths[$i++] . '%"'; }, $m[1]) . '</tr>';
    }, $body);
    $html .= $body;
}
$spanWidth = array_sum(array_slice(array_values($head), 0, $totalSpan));
$restWidth = 100 - $spanWidth - array_values($head)[$totalSpan];
$html .= '<tr style="font-weight:bold;"><td width="' . $spanWidth . '%" align="right">TOTAL</td><td width="' . array_values($head)[$totalSpan] . '%" align="right">' . $money($total) . '</td>'
    . ($restWidth > 0 ? '<td width="' . $restWidth . '%"></td>' : '') . '</tr>';
$html .= '</tbody></table><br><br><br>';

$html .= '<table cellpadding="2"><tr><td width="50%">Prepared by:<br><br><br><b>' . $h($officer('Barangay Treasurer')) . '</b><br>Barangay Treasurer</td>'
    . '<td width="50%">Approved by:<br><br><br><b>' . $h($officer('Barangay Captain')) . '</b><br>Punong Barangay</td></tr></table>';

$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output(preg_replace('/[^a-z0-9]+/', '-', strtolower($list . ' ' . ($list === 'procurement' ? '' : $year))) . '.pdf', 'I');
