<?php
// Letterhead for printed reports: barangay logo on the left, municipal/city logo on the
// right, and "Republic of the Philippines / Province / City / BARANGAY" in between.
// Logos come from Clearance & Forms > Logos (ref_logo) and the place names from
// Barangay address (brgy_address_info), so every report matches the clearances.
// Works with TCPDF (print_logos_tcpdf + print_address_html) and FPDF (print_letterhead_fpdf).

function print_db() {
    static $conn = null;
    if ($conn === null) {
        require __DIR__ . '/../db.php';
        $conn = $db;
    }
    return $conn;
}

// ['province' => 'Ilocos Sur', 'city' => 'City of Vigan', 'brgy' => 'Mindoro']
// city is already "Municipality of X" unless the place is a city.
function print_place() {
    static $place = null;
    if ($place === null) {
        $res = mysqli_query(print_db(), 'SELECT brgy_Name, citymun_Name, province_Name FROM brgy_address_info LIMIT 1');
        $r = ($res ? mysqli_fetch_assoc($res) : null) ?: ['brgy_Name' => '', 'citymun_Name' => '', 'province_Name' => ''];
        $tc = function ($s) { return str_replace([' Of ', ' De '], [' of ', ' de '], ucwords(strtolower(trim((string) $s)))); };
        $city = $tc(str_replace('(Capital)', '', (string) $r['citymun_Name']));
        // The region, from the barangay list (ref_brgy) of this city: "Region I (Ilocos Region)".
        $region = '';
        $st = mysqli_prepare(print_db(), "SELECT rr.region_Name FROM ref_citymun c JOIN ref_region rr ON rr.region_Code = c.region_Code
                                         WHERE TRIM(REPLACE(UPPER(c.citymun_Name), '(CAPITAL)', '')) = UPPER(?) LIMIT 1");
        if ($st) {
            $cityRaw = trim(str_replace('(Capital)', '', (string) $r['citymun_Name']));
            mysqli_stmt_bind_param($st, 's', $cityRaw);
            mysqli_stmt_execute($st);
            $row = mysqli_fetch_row(mysqli_stmt_get_result($st));
            if ($row) {
                // "REGION I (ILOCOS REGION)": keep the Roman numeral in capitals.
                $region = preg_replace_callback('/\b([IVX]+(-[AB])?|CAR|NCR|BARMM)\b/i', function ($m) { return strtoupper($m[1]); }, ucwords(strtolower($row[0]), " (-"));
            }
        }
        $place = [
            'province' => $tc($r['province_Name']),
            'city' => stripos($city, 'City') === 0 ? $city : 'Municipality of ' . $city,
            'city_name' => $city, // "City of Vigan", or "Indang" for a municipality
            'region' => $region,
            'brgy' => $tc($r['brgy_Name']),
        ];
    }
    return $place;
}

// ['Barangay Logo' => bytes, 'Municipal Logo' => bytes], only images that decode.
function print_logos() {
    static $logos = null;
    if ($logos === null) {
        $logos = [];
        $res = mysqli_query(print_db(), "SELECT logo_Name, logo_img FROM ref_logo WHERE logo_Name IN ('Barangay Logo', 'Municipal Logo')");
        while ($res && $l = mysqli_fetch_assoc($res)) {
            if ($l['logo_img'] !== null && $l['logo_img'] !== '' && @getimagesizefromstring($l['logo_img'])) {
                $logos[$l['logo_Name']] = $l['logo_img'];
            }
        }
    }
    return $logos;
}

// Name of whoever holds an account position, e.g. 'Barangay Captain'.
function print_officer($position) {
    $st = print_db()->prepare('SELECT Fullname FROM accounts WHERE Position = ? LIMIT 1');
    $st->bind_param('s', $position);
    $st->execute();
    $r = $st->get_result()->fetch_assoc();
    return $r['Fullname'] ?? '';
}

// The four address lines as TCPDF HTML, centred, barangay in bold.
function print_address_html() {
    $p = print_place();
    $h = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
    return 'Republic of the Philippines<br>Province of ' . $h($p['province']) . '<br>' . $h($p['city'])
        . '<br><b>BARANGAY ' . $h(strtoupper($p['brgy'])) . '</b>';
}

// Both logos at the top of the current TCPDF page, $inset mm in from each edge.
function print_logos_tcpdf($pdf, $y = 10, $size = 22, $inset = 30) {
    $logos = print_logos();
    if (isset($logos['Barangay Logo'])) {
        $pdf->Image('@' . $logos['Barangay Logo'], $inset, $y, $size, $size, '', '', '', true);
    }
    if (isset($logos['Municipal Logo'])) {
        $pdf->Image('@' . $logos['Municipal Logo'], $pdf->getPageWidth() - $inset - $size, $y, $size, $size, '', '', '', true);
    }
}

// Logos and address lines on an FPDF page, starting at $y; leaves the cursor below them.
function print_letterhead_fpdf($pdf, $y = 10, $size = 22, $inset = 30, $font = 'Arial') {
    $logos = print_logos();
    $w = $pdf->GetPageWidth();
    foreach (['Barangay Logo' => $inset, 'Municipal Logo' => $w - $inset - $size] as $name => $x) {
        if (isset($logos[$name])) {
            $pdf->Image('data://text/plain;base64,' . base64_encode($logos[$name]), $x, $y, $size, $size, bmis_image_type($logos[$name]));
        }
    }
    $p = print_place();
    $pdf->SetY($y + 1);
    $lines = ['Republic of the Philippines', 'Province of ' . $p['province'], $p['city'], 'BARANGAY ' . strtoupper($p['brgy'])];
    foreach ($lines as $i => $line) {
        $pdf->SetFont($font, $i === 3 ? 'B' : '', 11);
        $pdf->SetX(0);
        $pdf->Cell($w, 5, $line, 0, 1, 'C');
    }
    $pdf->SetY(max($pdf->GetY(), $y + $size) + 3);
}
