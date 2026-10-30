<?php
// Called by Clearance_and_Forms/Clearances/BusinessPermit.php when a business permit is
// issued: finds the owner's business by name (or adds it) and records the permit for
// this year with the OR number and amount from the release log. No role check here: the
// permit page is reached through Issue clearance, which has its own.

function biz_record_permit($db, $resId, $name, $address, $orNo) {
    $name = trim(preg_replace('/\s+/', ' ', (string) $name));
    $address = trim(preg_replace('/\s+/', ' ', (string) $address));
    $resId = (int) $resId;
    if ($name === '' || $resId <= 0 || strlen($name) > 150) {
        return;
    }
    $st = $db->prepare('SELECT business_id FROM biz_business WHERE owner_res_ID = ? AND LOWER(name) = LOWER(?) ORDER BY status = \'Active\' DESC, business_id LIMIT 1');
    if (!$st) {
        return;
    }
    $st->bind_param('is', $resId, $name);
    $st->execute();
    $row = $st->get_result()->fetch_assoc();
    if ($row) {
        $businessId = (int) $row['business_id'];
        // A permit means it is operating: reopen it if it was marked closed.
        $st = $db->prepare("UPDATE biz_business SET status = 'Active', closed_on = NULL WHERE business_id = ?");
        $st->bind_param('i', $businessId);
        $st->execute();
    } else {
        $purok = null;
        $st = $db->prepare('SELECT purok_ID FROM resident_address WHERE res_ID = ? LIMIT 1');
        $st->bind_param('i', $resId);
        $st->execute();
        $a = $st->get_result()->fetch_assoc();
        $purok = $a && $a['purok_ID'] ? (int) $a['purok_ID'] : null;
        $address = substr($address, 0, 255);
        $st = $db->prepare("INSERT INTO biz_business (name, owner_res_ID, address, purok_ID, status, notes) VALUES (?, ?, ?, ?, 'Active', 'Added when its business permit was issued.')");
        $st->bind_param('sisi', $name, $resId, $address, $purok);
        $st->execute();
        $businessId = (int) $db->insert_id;
    }

    // The release just logged for this permit (by OR number, else the owner's latest today).
    $orNo = trim(substr((string) $orNo, 0, 30));
    if ($orNo !== '') {
        $st = $db->prepare("SELECT fr.release_ID, fr.amount_paid FROM form_release fr JOIN finance_clearance_list fcl ON fcl.clearance_id = fr.form_ID
                            WHERE fcl.clearance_form = 'Business Permit' AND fr.or_number = ? ORDER BY fr.release_ID DESC LIMIT 1");
        $st->bind_param('s', $orNo);
    } else {
        $st = $db->prepare("SELECT fr.release_ID, fr.amount_paid FROM form_release fr JOIN finance_clearance_list fcl ON fcl.clearance_id = fr.form_ID
                            WHERE fcl.clearance_form = 'Business Permit' AND fr.res_ID = ? AND DATE(fr.release_Date) = CURDATE() ORDER BY fr.release_ID DESC LIMIT 1");
        $st->bind_param('i', $resId);
    }
    $st->execute();
    $release = $st->get_result()->fetch_assoc();
    $year = (int) date('Y');
    $today = date('Y-m-d');
    $releaseId = $release ? (int) $release['release_ID'] : null;
    $amount = $release && $release['amount_paid'] !== null ? (float) $release['amount_paid'] : null;
    // One permit per business per year; printing the same permit again changes nothing.
    $st = $db->prepare('INSERT IGNORE INTO biz_permit (business_id, year, or_number, amount, issued_on, release_ID) VALUES (?, ?, ?, ?, ?, ?)');
    $st->bind_param('iisdsi', $businessId, $year, $orNo, $amount, $today, $releaseId);
    $st->execute();
}
