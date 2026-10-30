<?php
// Summons to the respondents for one hearing (KP Form No. 9), with the barangay letterhead.
//   summons.php?hearing=12
require __DIR__ . '/kp_lib.php';

$h = one_row($db, 'SELECT h.*, i.incident_title, i.case_incident FROM kp_hearing h JOIN ms_incident i ON i.incident_id = h.incident_id WHERE h.hearing_id = ?', 'i', (int) ($_GET['hearing'] ?? 0));
if (!$h) {
    header('Location: hearings.php');
    exit;
}
$parties = kp_parties($db, (int) $h['incident_id']);
$place = one_row($db, 'SELECT brgy_Name, citymun_Name, province_Name FROM brgy_address_info LIMIT 1') ?: ['brgy_Name' => '', 'citymun_Name' => '', 'province_Name' => ''];
$titleCase = function ($s) { return str_replace([' Of ', ' De '], [' of ', ' de '], ucwords(strtolower((string) $s))); };
$city = $titleCase($place['citymun_Name']);
$cityLine = stripos($city, 'City') === 0 ? $city : 'Municipality of ' . $city;
$logos = [];
foreach (all_rows($db, "SELECT logo_Name, logo_img FROM ref_logo WHERE logo_Name IN ('Barangay Logo', 'Municipal Logo')") as $l) {
    if ($l['logo_img'] !== null && $l['logo_img'] !== '' && @getimagesizefromstring($l['logo_img'])) {
        $logos[$l['logo_Name']] = $l['logo_img'];
    }
}
$captain = one_row($db, "SELECT Fullname FROM accounts WHERE Position = 'Barangay Captain' LIMIT 1")['Fullname'] ?? '';
$signer = $h['stage'] === 'Mediation' ? ($h['presiding'] !== '' ? preg_replace('/\s*\(Punong Barangay\)$/', '', $h['presiding']) : $captain) : $h['presiding'];
$signerTitle = $h['stage'] === 'Mediation' ? 'Punong Barangay' : 'Pangkat Chairman';
$ordinal = function ($n) { $s = ['th', 'st', 'nd', 'rd']; $v = $n % 100; return $n . ($s[($v - 20) % 10] ?? $s[$v] ?? $s[0]); };
$at = strtotime($h['hearing_at']);
$purpose = $h['stage'] === 'Mediation' ? 'mediation' : ($h['stage'] === 'Conciliation' ? 'conciliation' : 'arbitration');

require_once __DIR__ . '/../Health_and_Sanitation/tcpdf/tcpdf.php';
$pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
$pdf->SetTitle('Summons, Barangay Case No. ' . (int) $h['incident_id']);
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);
$pdf->SetMargins(20, 14, 20);
$pdf->SetAutoPageBreak(true, 16);
$pdf->SetFont('helvetica', '', 11);
$pdf->AddPage();
$pageW = $pdf->getPageWidth();
if (isset($logos['Barangay Logo'])) {
    $pdf->Image('@' . $logos['Barangay Logo'], 22, 12, 22, 22, '', '', '', true);
}
if (isset($logos['Municipal Logo'])) {
    $pdf->Image('@' . $logos['Municipal Logo'], $pageW - 44, 12, 22, 22, '', '', '', true);
}
$e = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
$names = function (array $list) use ($e) { return $list ? implode('<br>', array_map($e, $list)) : '______________________________'; };
$html = '<div style="text-align:center; line-height:1.35;">Republic of the Philippines<br>Province of ' . $e($titleCase($place['province_Name'])) . '<br>' . $e($cityLine)
    . '<br><b>BARANGAY ' . $e(strtoupper($place['brgy_Name'])) . '</b><br>OFFICE OF THE LUPONG TAGAPAMAYAPA</div><br><br>'
    . '<table cellpadding="2"><tr><td width="55%">' . $names($parties['complainants']) . '<br><i>Complainant/s</i><br><br>- against -<br><br>' . $names($parties['respondents']) . '<br><i>Respondent/s</i></td>'
    . '<td width="45%">Barangay Case No. <b>' . (int) $h['incident_id'] . '</b><br><br>For: ' . $e($h['incident_title'] ?: $h['case_incident']) . '</td></tr></table><br><br>'
    . '<div style="text-align:center; font-size:14pt;"><b>SUMMONS</b></div><br>'
    . '<p>TO: ' . ($parties['respondents'] ? $e(implode(', ', $parties['respondents'])) : '______________________________') . '<br><i>Respondent/s</i></p>'
    . '<p style="text-align:justify; line-height:1.6;">You are hereby summoned to appear before me in person, together with your witnesses, on the <b>' . $ordinal((int) date('j', $at)) . '</b> day of <b>'
    . date('F, Y', $at) . '</b>, at <b>' . date('g:i A', $at) . '</b>' . ($h['venue'] !== '' ? ' at the <b>' . $e($h['venue']) . '</b>' : '') . ', then and there to answer to a complaint made before me, copy of which is attached hereto, for '
    . $purpose . ' of your dispute with the complainant/s.</p>'
    . '<p style="text-align:justify; line-height:1.6;">You are hereby warned that if you refuse or willfully fail to appear in obedience to this summons, you may be barred from filing any counterclaim arising from said complaint.</p>'
    . '<p style="text-align:justify; line-height:1.6;">FAIL NOT or else face punishment as for contempt of court.</p>'
    . '<p>This ' . $ordinal((int) date('j')) . ' day of ' . date('F, Y') . '.</p><br><br>'
    . '<table><tr><td width="50%"></td><td width="50%" align="center"><b>' . $e(strtoupper($signer)) . '</b><br>' . $signerTitle . '</td></tr></table><br><br>'
    . '<div style="font-size:9pt; color:#333333;">OFFICER\'S RETURN<br>I served this summons upon the respondent/s on the ____ day of ______________, 20___, by handing it to them personally / leaving it at their dwelling with __________________.<br><br>______________________________<br>Officer</div>'
    . '<div style="font-size:8pt; color:#555555; text-align:right;">KP Form No. 9</div>';
$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output('summons-case-' . (int) $h['incident_id'] . '.pdf', 'I');
