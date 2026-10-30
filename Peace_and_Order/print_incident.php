<?php include_once('lib/init.php');

// Case incident report as a PDF. Layout uses plain tables only:
// see the note above the TCPDF section for why dompdf is no longer used.

if (!isset($_GET['print']) || $_GET['print'] === '') {
    header("Location: 404.html");
    exit;
}

function e($s) {
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

// "Last, First Middle Suffix" without empty parts or "N/A".
function person_name($last, $first, $middle, $suffix) {
    $suffix = ($suffix === 'N/A') ? '' : $suffix;
    $given = trim(implode(' ', array_filter([$first, $middle, $suffix], 'strlen')));
    return trim($last . ($given !== '' ? ', ' . $given : ''));
}

function resident_address($r) {
    return trim(implode(' ', array_filter([
        $r['address_Unit_Room_Floor_num'], $r['address_BuildingName'], $r['address_Lot_No'], $r['address_Block_No'],
        $r['address_House_No'], $r['address_Street_Name'], $r['address_Subdivision'],
    ], 'strlen')));
}

function detail_rows($rows) {
    // Label column 28% wide (TCPDF needs explicit widths).
    $html = '';
    foreach ($rows as $label => $value) {
        $html .= '<tr><td width="28%" style="font-weight:bold;">' . e($label) . '</td><td width="72%">' . ($value === '' || $value === null ? '&ndash;' : e($value)) . '</td></tr>';
    }
    return $html;
}

$case_no = $incident_title = $time = $date = $date_reported = $location = $narrative = '';
$results = $systems->getData($_GET['print']);
if ($results) {
    while ($row = mysqli_fetch_array($results)) {
        $case_no = $row['incident_id'];
        $incident_title = $row['incident_title'];
        $time = $row['time_incident'];
        $date = $row['date_incident'];
        $date_reported = $row['date_reported'];
        $location = $row['location'];
        $narrative = $row['narrative'];
    }
}

$offenders = '';
$offender = $systems->getOffender($_GET['print']);
if ($offender) {
    while ($off = mysqli_fetch_array($offender)) {
        if ($off['off_complainantType'] == 2) {
            $name = $off['offender_name'];
            $address = $off['offender_address'];
            $gender = $off['offender_gender'];
        } else {
            $res = $systems->getResidentDetails($off['off_res_ID']);
            $name = person_name($res[0]['res_lName'], $res[0]['res_fName'], $res[0]['res_mName'], $res[0]['suffix']);
            $address = resident_address($res[0]);
            $gender = $res[0]['gender_Name'];
        }
        $offenders .= detail_rows(['Name' => $name, 'Gender' => ucfirst((string) $gender), 'Address' => $address, 'Description' => $off['description']]);
        $offenders .= '<tr><td colspan="2"></td></tr>';
    }
}

$complainants = '';
$complainant = $systems->getComplainant($_GET['print']);
if ($complainant) {
    while ($compl = mysqli_fetch_array($complainant)) {
        if ($compl['complainantType_ID'] == 2) {
            $name = $compl['name'];
            $gender = $compl['gender'];
            $phone = $compl['phone_number'];
            $address = $compl['address'];
        } else {
            $res2 = $systems->getResidentDetails($compl['res_ID']);
            $name = person_name($res2[0]['res_lName'], $res2[0]['res_fName'], $res2[0]['res_mName'], $res2[0]['suffix']);
            $gender = $res2[0]['gender_Name'];
            $phone = $res2[0]['contact_telnum'] ?? '';
            $address = resident_address($res2[0]);
        }
        $complainants .= detail_rows(['Name' => $name, 'Gender' => ucfirst((string) $gender), 'Phone number' => $phone, 'Address' => $address]);
        $complainants .= '<tr><td colspan="2"></td></tr>';
    }
}

// Barangay / municipality / province from the database, like the other reports.
require_once __DIR__ . '/../db.php';
$brgy = mysqli_fetch_assoc(mysqli_query($db, "SELECT brgy_Name, citymun_Name, province_Name FROM brgy_address_info LIMIT 1")) ?: ['brgy_Name' => '', 'citymun_Name' => '', 'province_Name' => ''];
$place = ucwords(strtolower($brgy['citymun_Name'])) . ', ' . ucwords(strtolower($brgy['province_Name']));

$reported = $date_reported ? date('F j, Y g:i A', strtotime($date_reported)) : '';
$happened = trim(($date && $date > '1000-01-01' ? date('F j, Y', strtotime($date)) : '') . ($time ? ' ' . $time : ''));

// TCPDF (bundled with Health & Sanitation, PHP 8 compatible) instead of dompdf 0.8.2,
// which overlaps text and crashes on table layout under PHP 8.
require_once __DIR__ . '/../Health_and_Sanitation/tcpdf/tcpdf.php';

$pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
$pdf->SetTitle('Case Incident Report ' . $case_no);
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);
$pdf->SetMargins(18, 14, 18);
$pdf->SetAutoPageBreak(true, 16);
$pdf->SetFont('times', '', 11.5);
$pdf->AddPage();

$images = __DIR__ . '/assets/images/';
$section = function ($title) {
    return '<tr><td colspan="2" style="font-weight:bold; font-size:12pt; border-bottom:0.4px solid #888888;">' . e(strtoupper($title)) . '</td></tr>';
};

$html = '
<table cellpadding="2">
    <tr>
        <td width="18%" align="center"><img src="' . $images . 'indang_logo.png" width="72" height="72"></td>
        <td width="64%" align="center">Republic of the Philippines<br>' . e($place) . '<br><b>BARANGAY ' . e(strtoupper($brgy['brgy_Name'])) . '</b><br><br><span style="font-size:15pt; font-weight:bold;">CASE INCIDENT REPORT</span></td>
        <td width="18%" align="center"><img src="' . $images . '29243885_2343924225633094_5248052214366208000_n.png" width="72" height="72"></td>
    </tr>
</table>
<hr>
<table cellpadding="3">
    ' . detail_rows([
        'For record' => $incident_title,
        'Entry no.' => $case_no,
        'Location' => $location,
        'Date of incident' => $happened,
        'Date reported' => $reported,
    ]) . '
</table>
<br>
<table cellpadding="3">' . $section('Reporting person') . ($complainants ?: '<tr><td colspan="2">&ndash;</td></tr>') . '</table>
<br>
<table cellpadding="3">' . $section('Offender') . ($offenders ?: '<tr><td colspan="2">&ndash;</td></tr>') . '</table>
<br>
<table cellpadding="3">' . $section('Narrative') . '<tr><td colspan="2" style="text-align:justify; line-height:1.5;">' . nl2br(e($narrative)) . '</td></tr></table>
<br><br><br><br>
<table cellpadding="3">
    <tr>
        <td width="10%"></td>
        <td width="30%" align="center" style="border-top:0.4px solid #000000;">Prepared by</td>
        <td width="20%"></td>
        <td width="30%" align="center" style="border-top:0.4px solid #000000;">Barangay Captain</td>
        <td width="10%"></td>
    </tr>
</table>';

$pdf->writeHTML($html, true, false, true, false, '');
// Open in the browser's PDF viewer so it can be printed directly.
$pdf->Output('incident-case-' . $case_no . '.pdf', 'I');
