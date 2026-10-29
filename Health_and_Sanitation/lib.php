<?php
// Health & Sanitation pages: shared helpers, the role check, the resident picker
// and the stock-keeping rules for medicine given to residents.
require_once __DIR__ . '/../layout/app.php';
app_require_module('health');

const LOW_STOCK = 10;

// Residents for the picker, as "Last, First Middle (#id)".
function health_residents($db) {
    $out = [];
    foreach (all_rows($db, 'SELECT res_ID, res_fName, res_mName, res_lName FROM resident_detail ORDER BY res_lName, res_fName') as $r) {
        $out[(int) $r['res_ID']] = health_resident_label($r);
    }
    return $out;
}

function health_resident_label($r) {
    $name = trim(preg_replace('/\s+/', ' ', trim((string) $r['res_lName']) . ', ' . trim($r['res_fName'] . ' ' . $r['res_mName'])), ', ');
    return $name . ' (#' . (int) $r['res_ID'] . ')';
}

// Resident id from the picker text, or 0 when it does not name a resident.
function health_parse_resident($db, $text) {
    if (!preg_match('/\(#(\d+)\)\s*$/', (string) $text, $m)) {
        return 0;
    }
    return one_row($db, 'SELECT res_ID FROM resident_detail WHERE res_ID = ?', 'i', (int) $m[1]) ? (int) $m[1] : 0;
}

function health_valid_date($s) {
    $d = DateTime::createFromFormat('!Y-m-d', (string) $s);
    return $d && $d->format('Y-m-d') === $s;
}

// Record medicine given (or change an earlier record) and keep the stock right:
// the old quantity goes back to its medicine, the new one is taken from stock.
// Returns an error message, or null when saved.
function health_save_given($db, $releaseId, $drugId, $resId, $qty, $date) {
    $db->begin_transaction();
    if ($releaseId > 0) {
        $old = one_row($db, 'SELECT drug_ID, drgrelease_Qnty FROM inventory_drugs_release WHERE drgrelease_ID = ? FOR UPDATE', 'i', $releaseId);
        if (!$old) {
            $db->rollback();
            return 'That record no longer exists.';
        }
        run($db, 'UPDATE inventory_drugs SET drug_Qnty = drug_Qnty + ? WHERE drug_ID = ?', 'ii', (int) $old['drgrelease_Qnty'], (int) $old['drug_ID']);
    }
    $drug = one_row($db, 'SELECT drug_Name, drug_Qnty, drug_Expiration_Date FROM inventory_drugs WHERE drug_ID = ? FOR UPDATE', 'i', $drugId);
    if (!$drug) {
        $db->rollback();
        return 'Choose a medicine from the list.';
    }
    if ($drug['drug_Expiration_Date'] && $date > $drug['drug_Expiration_Date']) {
        $db->rollback();
        return "{$drug['drug_Name']} expired on " . date('M j, Y', strtotime($drug['drug_Expiration_Date'])) . ', so it cannot be given after that date.';
    }
    if ((int) $drug['drug_Qnty'] < $qty) {
        $db->rollback();
        return "Only {$drug['drug_Qnty']} {$drug['drug_Name']} left in stock.";
    }
    // Keep the time of day for today's records; other dates are stored at midnight.
    $stamp = $date === date('Y-m-d') ? date('Y-m-d H:i:s') : $date . ' 00:00:00';
    if ($releaseId > 0) {
        run($db, 'UPDATE inventory_drugs_release SET drug_ID = ?, res_ID = ?, drgrelease_Qnty = ?, drgrelease_Date_Record = ? WHERE drgrelease_ID = ?', 'iiisi', $drugId, $resId, $qty, $stamp, $releaseId);
    } else {
        run($db, 'INSERT INTO inventory_drugs_release (drug_ID, res_ID, drgrelease_Qnty, drgrelease_Date_Record) VALUES (?, ?, ?, ?)', 'iiis', $drugId, $resId, $qty, $stamp);
    }
    run($db, 'UPDATE inventory_drugs SET drug_Qnty = drug_Qnty - ? WHERE drug_ID = ?', 'ii', $qty, $drugId);
    $db->commit();
    return null;
}

// Delete a medicine-given record and put its quantity back in stock (if the medicine still exists).
function health_delete_given($db, $releaseId) {
    $db->begin_transaction();
    $old = one_row($db, 'SELECT drug_ID, drgrelease_Qnty FROM inventory_drugs_release WHERE drgrelease_ID = ? FOR UPDATE', 'i', $releaseId);
    if ($old) {
        run($db, 'UPDATE inventory_drugs SET drug_Qnty = drug_Qnty + ? WHERE drug_ID = ?', 'ii', (int) $old['drgrelease_Qnty'], (int) $old['drug_ID']);
        run($db, 'DELETE FROM inventory_drugs_release WHERE drgrelease_ID = ?', 'i', $releaseId);
    }
    $db->commit();
    return (bool) $old;
}

// Shared popup for recording medicine given; used on Medicines and on Records.
function health_give_modal($self, $drugs, $residents, $reopen, $error) {
    ob_start(); ?>
    <div class="modal fade" id="giveModal" tabindex="-1" aria-labelledby="giveTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" action="<?php echo e($self); ?>" class="modal-content" id="giveForm">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="giveTitle">Give medicine</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
<?php if ($reopen) { ?>
                    <div class="alert alert-danger" role="alert"><?php echo e($error); ?></div>
<?php } ?>
                    <input type="hidden" name="token" value="<?php echo e(app_token()); ?>">
                    <input type="hidden" name="action" value="save_given">
                    <input type="hidden" name="id" value="0">
                    <div class="mb-3">
                        <label class="form-label required" for="g_drug">Medicine</label>
                        <select class="form-select" id="g_drug" name="drug" required>
                            <option value="">Choose a medicine</option>
<?php foreach ($drugs as $d) { ?>
                            <option value="<?php echo (int) $d['drug_ID']; ?>"><?php echo e($d['drug_Name'] . ' — ' . $d['drug_Qnty'] . ' in stock' . ($d['drug_Expiration_Date'] && $d['drug_Expiration_Date'] < date('Y-m-d') ? ' (expired)' : '')); ?></option>
<?php } ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required" for="g_resident">Given to</label>
                        <input class="form-control" id="g_resident" name="resident" list="residentList" required autocomplete="off" placeholder="Type a resident's name">
                    </div>
                    <div class="row g-2">
                        <div class="col-5">
                            <label class="form-label required" for="g_qty">Quantity</label>
                            <input class="form-control" type="number" min="1" step="1" id="g_qty" name="qty" required>
                        </div>
                        <div class="col-7">
                            <label class="form-label required" for="g_date">Date given</label>
                            <input class="form-control" type="date" id="g_date" name="date" required max="<?php echo date('Y-m-d'); ?>">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="giveSave">Save</button>
                </div>
            </form>
        </div>
    </div>
    <datalist id="residentList">
<?php foreach ($residents as $label) { ?>
        <option value="<?php echo e($label); ?>">
<?php } ?>
    </datalist>
<?php
    return ob_get_clean();
}

// Handles the save_given / delete_given posts shared by Medicines and Records.
function health_handle_given_post($db, $self) {
    $action = $_POST['action'] ?? '';
    if ($action === 'delete_given') {
        $ok = health_delete_given($db, (int) ($_POST['id'] ?? 0));
        app_redirect($self, true, $ok ? 'Record deleted; its quantity is back in stock.' : '');
    }
    if ($action !== 'save_given') {
        return;
    }
    $old = ['form' => 'given', 'id' => (string) (int) ($_POST['id'] ?? 0), 'drug' => (string) ($_POST['drug'] ?? ''),
            'resident' => (string) ($_POST['resident'] ?? ''), 'qty' => (string) ($_POST['qty'] ?? ''), 'date' => (string) ($_POST['date'] ?? '')];
    $resId = health_parse_resident($db, $_POST['resident'] ?? '');
    $qty = (string) ($_POST['qty'] ?? '');
    $date = (string) ($_POST['date'] ?? '');
    if ($resId === 0) {
        app_redirect($self, false, 'Choose the resident from the suggestions.', $old);
    }
    if (!preg_match('/^\d{1,6}$/', $qty) || (int) $qty < 1) {
        app_redirect($self, false, 'Enter a quantity of 1 or more.', $old);
    }
    if (!health_valid_date($date) || $date > date('Y-m-d')) {
        app_redirect($self, false, 'Enter the date given (not in the future).', $old);
    }
    $err = health_save_given($db, (int) $old['id'], (int) ($_POST['drug'] ?? 0), $resId, (int) $qty, $date);
    if ($err !== null) {
        app_redirect($self, false, $err, $old);
    }
    app_redirect($self, true, (int) $old['id'] > 0 ? 'Record updated.' : 'Medicine given recorded; stock updated.');
}
