<?php
// Printable list of ordinances and/or resolutions, with the same filters as the page:
//   print.php[?kind=ordinance|resolution][&y=2026][&q=words]
require __DIR__ . '/lib.php';

$kind = isset(MEASURE_KINDS[$_GET['kind'] ?? '']) ? $_GET['kind'] : '';
$year = (int) ($_GET['y'] ?? 0);
$q = trim((string) ($_GET['q'] ?? ''));

$where = ['1'];
$types = '';
$params = [];
if ($kind !== '') {
    $where[] = 'kind = ?';
    $types .= 's';
    $params[] = MEASURE_KINDS[$kind];
}
if ($year) {
    $where[] = 'YEAR(COALESCE(date_approved, created_at)) = ?';
    $types .= 'i';
    $params[] = $year;
}
if ($q !== '') {
    $where[] = '(title LIKE ? OR number LIKE ? OR author LIKE ? OR summary LIKE ?)';
    $like = '%' . $q . '%';
    $types .= 'ssss';
    array_push($params, $like, $like, $like, $like);
}
$rows = all_rows($db, 'SELECT * FROM sb_measure WHERE ' . implode(' AND ', $where) . ' ORDER BY kind, COALESCE(date_approved, created_at), number', $types, ...$params);

$title = $kind !== '' ? strtoupper(MEASURE_KINDS[$kind]) . 'S' : 'ORDINANCES AND RESOLUTIONS';
$subtitle = 'Sangguniang Barangay' . ($year ? ' · ' . $year : '') . ($q !== '' ? ' · matching "' . $q . '"' : '');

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
$pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);
$pdf->SetTitle(ucwords(strtolower($title)));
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
$html = '<div style="text-align:center; line-height:1.35;">Republic of the Philippines<br>Province of ' . $h($titleCase($place['province_Name'])) . '<br>' . $h($cityLine)
    . '<br><b>BARANGAY ' . $h(strtoupper($place['brgy_Name'])) . '</b><br><br><span style="font-size:13pt;"><b>' . $h($title) . '</b></span><br>' . $h($subtitle) . '</div><br>';

$cols = ['Type' => 9, 'No.' => 8, 'Title' => 33, 'Author' => 15, 'Committee' => 14, 'Date approved' => 11, 'Status' => 10];
$html .= '<table border="0.4" cellpadding="3"><thead><tr style="background-color:#e3f5ec; font-weight:bold;">';
foreach ($cols as $label => $w) {
    $html .= '<th width="' . $w . '%" align="center">' . $h($label) . '</th>';
}
$html .= '</tr></thead><tbody>';
if (!$rows) {
    $html .= '<tr><td width="100%" align="center">No measures recorded.</td></tr>';
}
$w = array_values($cols);
foreach ($rows as $r) {
    $html .= '<tr><td width="' . $w[0] . '%">' . $h($r['kind']) . '</td><td width="' . $w[1] . '%">' . $h($r['number']) . '</td><td width="' . $w[2] . '%">' . $h($r['title']) . '</td>'
        . '<td width="' . $w[3] . '%">' . $h($r['author']) . '</td><td width="' . $w[4] . '%">' . $h($r['committee']) . '</td>'
        . '<td width="' . $w[5] . '%">' . $h(sb_date($r['date_approved'], 'M j, Y')) . '</td><td width="' . $w[6] . '%">' . $h($r['status']) . '</td></tr>';
}
$html .= '</tbody></table><br><br><br>';
$html .= '<table cellpadding="2"><tr><td width="50%">Prepared by:<br><br><br><b>' . $h($officer('Barangay Secretary')) . '</b><br>Barangay Secretary</td>'
    . '<td width="50%">Attested by:<br><br><br><b>' . $h($officer('Barangay Captain')) . '</b><br>Punong Barangay</td></tr></table>';

$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output(preg_replace('/[^a-z0-9]+/', '-', strtolower($title . ($year ? ' ' . $year : ''))) . '.pdf', 'I');
