<?php
// Printouts with the barangay letterhead:
//   print.php?list=vulnerable[&purok=2][&tag=senior]   residents to evacuate first
//   print.php?event=3                                  situation report of one event
require __DIR__ . '/lib.php';

$h = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
$qtyText = function ($n) { return rtrim(rtrim(number_format((float) $n, 2), '0'), '.'); };
$people = drr_people($db);
$puroks = drr_puroks($db);
$table = function (array $cols, array $rows) use ($h) {
    $html = '<table border="0.4" cellpadding="3"><thead><tr style="background-color:#e3f5ec; font-weight:bold;">';
    foreach ($cols as $label => $w) {
        $html .= '<th width="' . $w . '%">' . $h($label) . '</th>';
    }
    $html .= '</tr></thead><tbody>';
    $w = array_values($cols);
    foreach ($rows as $r) {
        $html .= '<tr>';
        foreach (array_values($r) as $i => $cell) {
            $html .= '<td width="' . $w[$i] . '%">' . $h($cell) . '</td>';
        }
        $html .= '</tr>';
    }
    if (!$rows) {
        $html .= '<tr><td width="100%">None.</td></tr>';
    }
    return $html . '</tbody></table>';
};

$eventId = (int) ($_GET['event'] ?? 0);
if ($eventId) {
    $event = one_row($db, 'SELECT * FROM drr_event WHERE event_id = ?', 'i', $eventId);
    if (!$event) {
        header('Location: events.php');
        exit;
    }
    $title = 'SITUATION REPORT: ' . strtoupper($event['name']);
    $subtitle = $event['kind'] . ', ' . drr_date($event['started_on'], 'F j, Y') . ($event['ended_on'] ? ' to ' . drr_date($event['ended_on'], 'F j, Y') : ' (ongoing as of ' . date('F j, Y') . ')');
    $evacuees = all_rows($db, 'SELECT v.*, c.name AS center, c.capacity FROM drr_evacuee v JOIN drr_center c ON c.center_id = v.center_id WHERE v.event_id = ? ORDER BY c.name', 'i', $eventId);
    $relief = all_rows($db, 'SELECT * FROM drr_relief WHERE event_id = ?', 'i', $eventId);
    $families = [];
    $centers = [];
    $tags = array_fill_keys(array_keys(DRR_TAGS), 0);
    $sex = ['Male' => 0, 'Female' => 0];
    foreach ($evacuees as $v) {
        $key = drr_family_key($v['household_id'], $v['res_ID']);
        $families[$key] = true;
        $centers[$v['center']]['families'][$key] = true;
        $centers[$v['center']]['persons'] = ($centers[$v['center']]['persons'] ?? 0) + 1;
        $centers[$v['center']]['capacity'] = $v['capacity'];
        $p = $people[(int) $v['res_ID']] ?? null;
        foreach ($p['tags'] ?? [] as $t) {
            $tags[$t]++;
        }
        if ($p && isset($sex[$p['sex']])) {
            $sex[$p['sex']]++;
        }
    }
    $items = [];
    foreach ($relief as $r) {
        $k = $r['item'] . '|' . $r['unit'];
        $items[$k] = ($items[$k] ?? 0) + (float) $r['quantity'];
    }
    ksort($items, SORT_NATURAL | SORT_FLAG_CASE);
    $served = count(array_unique(array_map(function ($r) { return drr_family_key($r['household_id'], $r['res_ID']); }, $relief)));

    $body = '<b>Evacuated</b><br>' . $table(['' => 70, 'Number' => 30], [
        ['Families', count($families)], ['Persons', count($evacuees)], ['Male', $sex['Male']], ['Female', $sex['Female']],
        ['Still in a center', count(array_filter($evacuees, function ($v) { return $v['left_on'] === null; }))],
    ]) . '<br><br><b>Vulnerable persons among the evacuees</b><br>' . $table(['' => 70, 'Number' => 30], array_map(function ($t, $label) use ($tags) { return [$label, $tags[$t]]; }, array_keys(DRR_TAGS), DRR_TAGS))
        . '<br><br><b>By evacuation center</b><br>' . $table(['Center' => 40, 'Families' => 20, 'Persons' => 20, 'Capacity' => 20], array_map(function ($name, $c) { return [$name, count($c['families']), $c['persons'], $c['capacity']]; }, array_keys($centers), $centers))
        . '<br><br><b>Relief distributed to ' . $served . ' ' . ($served === 1 ? 'family' : 'families') . '</b><br>' . $table(['Item' => 70, 'Total' => 30], array_map(function ($k, $n) use ($qtyText) { [$item, $unit] = explode('|', $k, 2); return [$item, $qtyText($n) . ($unit !== '' ? ' ' . $unit : '')]; }, array_keys($items), $items))
        . ($event['notes'] !== '' ? '<br><br><b>Notes</b><br>' . nl2br($h($event['notes'])) : '');
    $file = 'situation-report-' . $eventId;
    $orientation = 'P';
} else {
    $purok = (int) ($_GET['purok'] ?? 0);
    $tag = isset(DRR_TAGS[$_GET['tag'] ?? '']) ? $_GET['tag'] : '';
    $title = 'VULNERABLE RESIDENTS' . ($tag !== '' ? ': ' . strtoupper(DRR_TAGS[$tag]) : '');
    $subtitle = ($purok ? ($puroks[$purok] ?? '') : 'All puroks') . ', as of ' . date('F j, Y');
    $rows = [];
    foreach ($people as $p) {
        if (!$p['tags'] || ($purok && $p['purok'] !== $purok) || ($tag !== '' && !in_array($tag, $p['tags'], true))) {
            continue;
        }
        $rows[] = [$puroks[$p['purok']] ?? '', $p['household_id'] ? $p['household_no'] : '', $p['name'], $p['age'] ?? '', $p['sex'], $p['address'],
                   implode(', ', array_map(function ($t) { return DRR_TAGS[$t]; }, $p['tags'])), ''];
    }
    usort($rows, function ($a, $b) { return [$a[0], $a[1], $a[2]] <=> [$b[0], $b[1], $b[2]]; });
    $body = $table(['Purok' => 9, 'Household' => 9, 'Name' => 20, 'Age' => 5, 'Sex' => 7, 'Address' => 20, 'Why' => 18, 'Evacuated (tick)' => 12], $rows);
    $file = 'vulnerable-residents';
    $orientation = 'L';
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
$pdf = new TCPDF($orientation, 'mm', 'A4', true, 'UTF-8', false);
$pdf->SetTitle(ucwords(strtolower($title)));
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);
$pdf->SetMargins(12, 12, 12);
$pdf->SetAutoPageBreak(true, 14);
$pdf->SetFont('helvetica', '', 9);
$pdf->AddPage();
$pageW = $pdf->getPageWidth();
if (isset($logos['Barangay Logo'])) {
    $pdf->Image('@' . $logos['Barangay Logo'], 22, 10, 22, 22, '', '', '', true);
}
if (isset($logos['Municipal Logo'])) {
    $pdf->Image('@' . $logos['Municipal Logo'], $pageW - 44, 10, 22, 22, '', '', '', true);
}
$html = '<div style="text-align:center; line-height:1.35;">Republic of the Philippines<br>Province of ' . $h($titleCase($place['province_Name'])) . '<br>' . $h($cityLine)
    . '<br><b>BARANGAY ' . $h(strtoupper($place['brgy_Name'])) . '</b><br>Barangay Disaster Risk Reduction and Management Committee<br><br><span style="font-size:13pt;"><b>' . $h($title) . '</b></span><br>' . $h($subtitle) . '</div><br>'
    . $body . '<br><br><br>'
    . '<table cellpadding="2"><tr><td width="50%">Prepared by:<br><br><br><b>' . $h($officer('Barangay Secretary')) . '</b><br>Barangay Secretary</td>'
    . '<td width="50%">Noted by:<br><br><br><b>' . $h($officer('Barangay Captain')) . '</b><br>Punong Barangay, BDRRMC Chairperson</td></tr></table>';
$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output($file . '.pdf', 'I');
