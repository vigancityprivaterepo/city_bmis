<?php
// Excel list of solo parents or persons with disability (Residents > Export), for DSWD /
// PDAO reporting. Same HTML-table .xls format as resident-export.php, with the place
// taken from Barangay address.
include('connections.php');
require_once __DIR__ . '/../layout/nav.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['id']) || !in_array('residents', bmis_role_module_keys($_SESSION['position'] ?? '', $_SESSION['committee'] ?? ''), true)) {
    header('Location: ../index.php');
    exit;
}

$sector = ($_POST['sector'] ?? $_GET['sector'] ?? '') === 'PWD' ? 'PWD' : 'Solo parent';
$h = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
$tc = function ($s) { return str_replace([' Of ', ' De ', ' Del '], [' of ', ' de ', ' del '], ucwords(strtolower(trim(str_replace('(Capital)', '', (string) $s))))); };
$place = mysqli_fetch_assoc(mysqli_query($db, 'SELECT brgy_Name, citymun_Name, province_Name FROM brgy_address_info LIMIT 1')) ?: ['brgy_Name' => '', 'citymun_Name' => '', 'province_Name' => ''];
$city = $tc($place['citymun_Name']);

$st = mysqli_prepare($db, "SELECT rd.res_lName, rd.res_fName, rd.res_mName, sfx.suffix, rd.res_Bday, rg.gender_Name, rms.marital_Name,
                                  rp.purok_Name, ra.address_House_No, ra.address_Street_Name, rc.contact_telnum, s.id_no, s.disability,
                                  TIMESTAMPDIFF(YEAR, rd.res_Bday, CURDATE()) AS age
                           FROM resident_sector s
                           JOIN resident_detail rd ON rd.res_ID = s.res_ID
                           LEFT JOIN ref_suffixname sfx ON sfx.suffix_ID = rd.suffix_ID
                           LEFT JOIN ref_gender rg ON rg.gender_ID = rd.gender_ID
                           LEFT JOIN ref_marital_status rms ON rms.marital_ID = rd.marital_ID
                           LEFT JOIN resident_address ra ON ra.res_ID = rd.res_ID
                           LEFT JOIN ref_purok rp ON rp.purok_ID = ra.purok_ID
                           LEFT JOIN resident_contact rc ON rc.res_ID = rd.res_ID
                           WHERE s.sector = ? AND rd.Status = 'Active' AND rd.res_ID NOT IN (SELECT res_ID FROM resident_death)
                           ORDER BY rd.res_lName, rd.res_fName");
mysqli_stmt_bind_param($st, 's', $sector);
mysqli_stmt_execute($st);
$rows = mysqli_fetch_all(mysqli_stmt_get_result($st), MYSQLI_ASSOC);

$isPwd = $sector === 'PWD';
$title = $isPwd ? 'PERSONS WITH DISABILITY' : 'SOLO PARENTS';
$out = '<center>Republic of the Philippines<br>Province of ' . $h($tc($place['province_Name'])) . '<br>'
    . $h(stripos($city, 'City') === 0 ? $city : 'Municipality of ' . $city) . '<br>BARANGAY ' . $h(strtoupper($place['brgy_Name'])) . '<br><br><b>LIST OF ' . $title . '</b><br>As of ' . date('F j, Y') . '</center><br>'
    . '<table border="1"><tr><th>#</th><th>Last name</th><th>First name</th><th>Middle name</th><th>Suffix</th><th>Sex</th><th>Birthdate</th><th>Age</th><th>Civil status</th><th>Purok</th><th>Address</th><th>Contact no.</th>'
    . ($isPwd ? '<th>Type of disability</th><th>PWD ID no.</th>' : '<th>Solo Parent ID no.</th>') . '</tr>';
foreach ($rows as $i => $r) {
    $addr = trim(($r['address_House_No'] ? $r['address_House_No'] . ' ' : '') . $r['address_Street_Name']);
    $out .= '<tr><td>' . ($i + 1) . '</td><td>' . $h($r['res_lName']) . '</td><td>' . $h($r['res_fName']) . '</td><td>' . $h($r['res_mName']) . '</td><td>' . $h($r['suffix'] === 'N/A' ? '' : $r['suffix'])
        . '</td><td>' . $h($r['gender_Name']) . '</td><td>' . $h($r['res_Bday']) . '</td><td>' . $h($r['res_Bday'] ? $r['age'] : '') . '</td><td>' . $h($r['marital_Name'])
        . '</td><td>' . $h($r['purok_Name']) . '</td><td>' . $h($addr) . '</td><td>' . $h($r['contact_telnum'])
        . ($isPwd ? '</td><td>' . $h($r['disability']) . '</td><td>' . $h($r['id_no']) : '</td><td>' . $h($r['id_no'])) . '</td></tr>';
}
if (!$rows) {
    $out .= '<tr><td colspan="' . ($isPwd ? 14 : 13) . '">None recorded.</td></tr>';
}
$out .= '</table>';

header('Content-Type: application/xls');
header('Content-Disposition: attachment; filename=' . ($isPwd ? 'PWD' : 'Solo-Parents') . '-report.xls');
echo $out;
