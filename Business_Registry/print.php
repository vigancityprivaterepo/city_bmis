<?php
// Printable list of businesses with this year's permit, with the same filters as the page:
//   print.php[?show=due|closed|all][&purok=2][&q=words]
require __DIR__ . '/lib.php';

$show = in_array($_GET['show'] ?? '', ['due', 'closed', 'all'], true) ? $_GET['show'] : 'active';
$purok = (int) ($_GET['purok'] ?? 0);
$q = trim((string) ($_GET['q'] ?? ''));
$year = (int) date('Y');
$puroks = biz_puroks($db);
$rows = [];
$total = 0;
foreach (biz_all($db) as $b) {
    if (($show === 'active' && $b['status'] !== 'Active') || ($show === 'closed' && $b['status'] !== 'Closed') || ($show === 'due' && !biz_is_due($b))
        || ($purok && (int) $b['purok_ID'] !== $purok) || ($q !== '' && stripos($b['name'] . ' ' . $b['owner'] . ' ' . $b['line'] . ' ' . $b['address'], $q) === false)) {
        continue;
    }
    $p = $b['this_year'];
    $total += $p ? (float) $p['amount'] : 0;
    $rows[] = [$b['name'], $b['line'], $b['owner'], trim($b['address'] . (isset($puroks[(int) $b['purok_ID']]) ? ', ' . $puroks[(int) $b['purok_ID']] : ''), ', '),
               $p ? 'Paid ' . date('M j', strtotime($p['issued_on'])) : ($b['status'] === 'Closed' ? 'Closed' : 'Not yet'), $p ? $p['or_number'] : '', $p && $p['amount'] !== null ? number_format((float) $p['amount'], 2) : ''];
}
$title = ['active' => 'BUSINESSES IN THE BARANGAY', 'due' => 'BUSINESSES DUE FOR PERMIT RENEWAL', 'closed' => 'CLOSED BUSINESSES', 'all' => 'BUSINESS REGISTRY'][$show];
$subtitle = 'Barangay business permits, ' . $year . ($purok ? ', ' . ($puroks[$purok] ?? '') : '') . ', as of ' . date('F j, Y');

$place = one_row($db, 'SELECT brgy_Name, citymun_Name, province_Name FROM brgy_address_info LIMIT 1') ?: ['brgy_Name' => '', 'citymun_Name' => '', 'province_Name' => ''];
$titleCase = function ($s) { return str_replace([' Of ', ' De '], [' of ', ' de '], ucwords(strtolower((string) $s))); };
$city = $titleCase($place['citymun_Name']);
$cityLine = stripos($city, 'City') === 0 ? $city : 'Municipality of ' . $city;
$officer = function ($position) use ($db) {
    return one_row($db, 'SELECT Fullname FROM accounts WHERE Position = ? LIMIT 1', 's', $position)['Fullname'] ?? '';
};
$logos = [];
foreach (all_rows($db, "SELECT logo_Name, logo_img FROM ref_logo WHERE logo_Name IN ('Barangay Logo', 'Municipal Logo')") as $l) {
    if ($l['logo_img'] !== null && $l['logo_img'] !== '' && @getimagesizefromstring($l['logo_img'])) {
        $logos[$l['logo_Name']] = $l['logo_img'];
    }
}

require_once __DIR__ . '/../Health_and_Sanitation/tcpdf/tcpdf.php';
$pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);
$pdf->SetTitle(ucwords(strtolower($title)));
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);
$pdf->SetMargins(12, 12, 12);
$pdf->SetAutoPageBreak(true, 14);
$pdf->SetFont('helvetica', '', 9);
$pdf->AddPage();
$pageW = $pdf->getPageWidth();
if (isset($logos['Barangay Logo'])) {
    $pdf->Image('@' . $logos['Barangay Logo'], 30, 10, 22, 22, '', '', '', true);
}
if (isset($logos['Municipal Logo'])) {
    $pdf->Image('@' . $logos['Municipal Logo'], $pageW - 52, 10, 22, 22, '', '', '', true);
}
$h = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
$cols = ['Business' => 19, 'Line of business' => 13, 'Owner' => 16, 'Address' => 20, $year . ' permit' => 11, 'OR No.' => 10, 'Amount' => 11];
$w = array_values($cols);
$html = '<div style="text-align:center; line-height:1.35;">Republic of the Philippines<br>Province of ' . $h($titleCase($place['province_Name'])) . '<br>' . $h($cityLine)
    . '<br><b>BARANGAY ' . $h(strtoupper($place['brgy_Name'])) . '</b><br><br><span style="font-size:13pt;"><b>' . $h($title) . '</b></span><br>' . $h($subtitle) . '</div><br>'
    . '<table border="0.4" cellpadding="3"><thead><tr style="background-color:#e3f5ec; font-weight:bold;">';
foreach ($cols as $label => $width) {
    $html .= '<th width="' . $width . '%">' . $h($label) . '</th>';
}
$html .= '</tr></thead><tbody>';
foreach ($rows as $r) {
    $html .= '<tr>';
    foreach ($r as $i => $cell) {
        $html .= '<td width="' . $w[$i] . '%"' . ($i === 6 ? ' align="right"' : '') . '>' . $h($cell) . '</td>';
    }
    $html .= '</tr>';
}
if (!$rows) {
    $html .= '<tr><td width="100%">No businesses.</td></tr>';
}
$html .= '<tr style="font-weight:bold;"><td width="' . (100 - $w[6]) . '%" align="right">TOTAL COLLECTED (' . count($rows) . ' ' . (count($rows) === 1 ? 'business' : 'businesses') . ')</td><td width="' . $w[6] . '%" align="right">' . number_format($total, 2) . '</td></tr>';
$html .= '</tbody></table><br><br><br><table cellpadding="2"><tr><td width="50%">Prepared by:<br><br><br><b>' . $h($officer('Barangay Treasurer')) . '</b><br>Barangay Treasurer</td>'
    . '<td width="50%">Noted by:<br><br><br><b>' . $h($officer('Barangay Captain')) . '</b><br>Punong Barangay</td></tr></table>';
$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output('business-registry-' . $year . '.pdf', 'I');
