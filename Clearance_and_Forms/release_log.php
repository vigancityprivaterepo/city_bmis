<?php
// Records a clearance or form in form_release when its printout opens, with the OR and
// CTC numbers typed on the Issue clearance page and the amount of its purpose.
// Reloading or reprinting the same OR for the same form does not log it twice.

function bmis_log_release($db, $formName, $resId, $orNo, $ctcNo) {
    // The Issue page sends the resident's ID with the printout. The printouts' own guess
    // (a LIKE search on the printed name) can land on another resident with a similar name.
    if (!empty($_GET['res_ID'])) {
        $resId = (int) $_GET['res_ID'];
    }
    $orNo = trim(substr((string) $orNo, 0, 30));
    $ctcNo = trim(substr((string) $ctcNo, 0, 30));
    $resId = ($resId === null || $resId === '') ? null : (int) $resId;

    // The form and its first purpose (the Issue page does not ask for a purpose).
    $st = $db->prepare('SELECT fcl.clearance_id, fcs.purpose_id, fcs.price
                        FROM finance_clearance_list fcl
                        LEFT JOIN finance_clearance_set fcs ON fcs.clearance_id = fcl.clearance_id
                        WHERE fcl.clearance_form = ?
                        ORDER BY fcs.purpose_id IS NULL, fcs.purpose_id LIMIT 1');
    $st->bind_param('s', $formName);
    $st->execute();
    $form = $st->get_result()->fetch_assoc();
    if (!$form) {
        return;
    }
    $formId = (int) $form['clearance_id'];
    $purposeId = $form['purpose_id'] !== null ? (int) $form['purpose_id'] : null;
    $amount = $form['price'] !== null ? (float) $form['price'] : null;

    // The purpose chosen on Issue clearance travels with the request ("purpose": its id).
    // Used only if it belongs to this form; otherwise the form's first purpose stays.
    $chosen = (int) ($_GET['purpose'] ?? $_POST['purpose'] ?? 0);
    if ($chosen > 0) {
        $st = $db->prepare('SELECT purpose_id, price FROM finance_clearance_set WHERE purpose_id = ? AND clearance_id = ?');
        $st->bind_param('ii', $chosen, $formId);
        $st->execute();
        if ($row = $st->get_result()->fetch_assoc()) {
            $purposeId = (int) $row['purpose_id'];
            $amount = (float) $row['price'];
        }
    }

    if ($orNo !== '') {
        $st = $db->prepare('SELECT 1 FROM form_release WHERE or_number = ? AND form_ID = ? LIMIT 1');
        $st->bind_param('si', $orNo, $formId);
        $st->execute();
        if ($st->get_result()->fetch_row()) {
            return;
        }
    }

    $or = $orNo === '' ? null : $orNo;
    $ctc = $ctcNo === '' ? null : $ctcNo;
    $now = date('Y-m-d H:i:s');
    $st = $db->prepare('INSERT INTO form_release (res_ID, form_ID, purpose_ID, or_number, ctc_number, amount_paid, release_Date) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $st->bind_param('iiissds', $resId, $formId, $purposeId, $or, $ctc, $amount, $now);
    $st->execute();
}
