<?php
// The officials printed on clearances and permits, taken from Accounts (the list the
// Secretary keeps up to date): Punong Barangay, each councilor with their committee,
// SK Chairperson, Secretary and Treasurer. Someone without an account is left off.
require_once __DIR__ . '/../layout/nav.php';

function clearance_officials($db) {
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $cache = ['captain' => '', 'council' => [], 'sk' => '', 'secretary' => '', 'treasurer' => ''];
    $res = mysqli_query($db, "SELECT Fullname, Position, Committee FROM accounts
        WHERE Position IN ('Barangay Captain', 'Barangay Councilor', 'SK Chairman', 'Barangay Secretary', 'Barangay Treasurer')
        ORDER BY ID");
    $order = array_flip(bmis_committees());
    while ($res && $r = mysqli_fetch_assoc($res)) {
        $name = trim((string) $r['Fullname']);
        switch ($r['Position']) {
            case 'Barangay Captain':   $cache['captain'] = $cache['captain'] ?: $name; break;
            case 'SK Chairman':        $cache['sk'] = $cache['sk'] ?: $name; break;
            case 'Barangay Secretary': $cache['secretary'] = $cache['secretary'] ?: $name; break;
            case 'Barangay Treasurer': $cache['treasurer'] = $cache['treasurer'] ?: $name; break;
            default:
                $committee = trim((string) $r['Committee']);
                $committee = ($committee === '' || strcasecmp($committee, 'None') === 0) ? '' : bmis_committee_canonical($committee);
                $cache['council'][] = [$name, $committee];
        }
    }
    usort($cache['council'], function ($a, $b) use ($order) {
        return ($order[$a[1]] ?? 99) <=> ($order[$b[1]] ?? 99);
    });
    return $cache;
}

// The officials column of a printout, in the printouts' own markup.
function clearance_council_html($db) {
    $o = clearance_officials($db);
    $rows = [[$o['captain'], 'Punong Barangay']];
    foreach ($o['council'] as [$name, $committee]) {
        $rows[] = [$name, $committee !== '' ? $committee : 'Barangay Kagawad'];
    }
    $rows[] = [$o['sk'], 'SK Chairperson'];
    $rows[] = [$o['secretary'], 'Secretary'];
    $rows[] = [$o['treasurer'], 'Treasurer'];
    $h = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
    $html = '';
    foreach ($rows as $i => [$name, $role]) {
        if ($name === '') {
            continue;
        }
        $html .= '            <div class="names">' . ($i === 0 ? '<br>' : '') . '<span id="name-input">' . $h($name) . "</span><br></div>\n"
            . '            <div class="posi">' . $h($role) . "</div>\n            <br>\n";
    }
    return $html;
}

function clearance_captain($db) {
    return htmlspecialchars(clearance_officials($db)['captain'], ENT_QUOTES, 'UTF-8');
}
