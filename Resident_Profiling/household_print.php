<?php
// Printable household record: barangay letterhead, household details and its members,
// with lines for the head of the household and the barangay secretary to sign.
require __DIR__ . '/household_lib.php';

$id = (int) ($_GET['id'] ?? 0);
$hh = one_row($db, 'SELECT h.*, p.purok_Name FROM household h LEFT JOIN ref_purok p ON p.purok_ID = h.purok_ID WHERE h.household_id = ?', 'i', $id);
if (!$hh) {
    header('Location: households.php');
    exit;
}
$members = hh_members($db, $id);
$head = '';
foreach ($members as $m) {
    if ($m['relationship'] === 'Head') {
        $head = trim(preg_replace('/\s+/', ' ', $m['res_fName'] . ' ' . $m['res_mName'] . ' ' . $m['res_lName']));
    }
}
$place = one_row($db, 'SELECT brgy_Name, citymun_Name, province_Name FROM brgy_address_info LIMIT 1') ?: ['brgy_Name' => '', 'citymun_Name' => '', 'province_Name' => ''];
$tc = function ($s) { return str_replace([' Of ', ' De ', ' Del '], [' of ', ' de ', ' del '], ucwords(strtolower(trim(str_replace('(Capital)', '', (string) $s))))); };
$city = $tc($place['citymun_Name']);
$secretary = one_row($db, "SELECT Fullname FROM accounts WHERE Position = 'Barangay Secretary' LIMIT 1");
$h = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
$seal = one_row($db, "SELECT logo_img FROM ref_logo WHERE logo_Name = 'Barangay Logo' LIMIT 1");
$sealImg = $seal && $seal['logo_img'] && @getimagesizefromstring($seal['logo_img']) ? $seal['logo_img'] : null;

$rows = '';
$n = 0;
foreach ($members as $m) {
    $n++;
    $age = hh_age($m['res_Bday']);
    $rows .= '<tr nobr="true"><td width="5%" align="right">' . $n . '</td><td width="33%">' . $h(hh_name($m)) . '</td><td width="18%">' . $h($m['relationship'])
        . '</td><td width="9%">' . $h($m['gender_Name']) . '</td><td width="15%">' . $h($m['res_Bday'] ? date('m/d/Y', strtotime($m['res_Bday'])) : '')
        . '</td><td width="6%" align="right">' . ($age === null ? '' : $age) . '</td><td width="14%">' . $h($m['marital_Name']) . '</td></tr>';
}

$html = '<div style="text-align:center; line-height:1.35; color:#000000;">Republic of the Philippines<br>Province of ' . $h($tc($place['province_Name'])) . '<br>'
    . $h(stripos($city, 'City') === 0 ? $city : 'Municipality of ' . $city) . '<br><b>BARANGAY ' . $h(strtoupper($place['brgy_Name'])) . '</b><br><br>'
    . '<span style="font-size:13pt;"><b>HOUSEHOLD RECORD</b></span></div><br>'
    . '<table cellpadding="3" style="color:#000000;">'
    . '<tr><td width="22%"><b>Household no.</b></td><td width="28%">' . $h($hh['household_no']) . '</td><td width="18%"><b>Purok</b></td><td width="32%">' . $h($hh['purok_Name']) . '</td></tr>'
    . '<tr><td width="22%"><b>Head of household</b></td><td width="28%">' . $h($head) . '</td><td width="18%"><b>Housing</b></td><td width="32%">' . $h($hh['housing']) . '</td></tr>'
    . '<tr><td width="22%"><b>Address</b></td><td width="78%">' . $h($hh['address']) . '</td></tr>'
    . ($hh['notes'] !== '' ? '<tr><td width="22%"><b>Notes</b></td><td width="78%">' . $h($hh['notes']) . '</td></tr>' : '')
    . '</table><br>'
    . '<table border="0.4" cellpadding="4" style="color:#000000;"><thead><tr style="background-color:#e3f5ec; font-weight:bold;">'
    . '<td width="5%" align="right">#</td><td width="33%">Name</td><td width="18%">Relationship to head</td><td width="9%">Sex</td><td width="15%">Birthdate</td><td width="6%" align="right">Age</td><td width="14%">Civil status</td></tr></thead>'
    . $rows
    . '<tr style="font-weight:bold;"><td width="86%" align="right">Members</td><td width="14%">' . count($members) . '</td></tr></table>'
    . '<p style="font-size:8pt; color:#444444;">Printed ' . date('M j, Y g:i A') . '.</p><br><br>'
    . '<table cellpadding="2" style="color:#000000;" nobr="true"><tr>'
    . '<td width="50%">Certified correct:<br><br><br><b>' . $h($head) . '</b><br>Head of household</td>'
    . '<td width="50%">Recorded by:<br><br><br><b>' . $h($secretary['Fullname'] ?? '') . '</b><br>Barangay Secretary</td></tr></table>';

require_once __DIR__ . '/../Health_and_Sanitation/tcpdf/tcpdf.php';
$pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
$pdf->SetTitle('Household record ' . $hh['household_no']);
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);
$pdf->SetMargins(15, 14, 15);
$pdf->SetAutoPageBreak(true, 14);
$pdf->SetFont('helvetica', '', 9.5);
$pdf->SetTextColor(0, 0, 0);
$pdf->AddPage();
if ($sealImg) {
    $pdf->Image('@' . $sealImg, 30, 12, 22, 22, '', '', '', true);
}
$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output('household-' . $hh['household_no'] . '.pdf', 'I');
