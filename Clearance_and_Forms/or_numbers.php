<?php
// Automatic numbers from the booklets registered in OR & CTC numbering (or_booklet):
// official receipts (kind 'OR') and community tax certificates (kind 'CTC').
// Booklets of a kind are used in the order they were added; a number already in the
// release log (for example typed by hand before booklets were set up) is skipped.

const OR_LOW_WARNING = 5;
const BOOKLET_KINDS = ['OR' => 'Official receipt (OR)', 'CTC' => 'Community tax certificate (CTC)'];

function or_format($n, $digits) {
    return str_pad((string) $n, (int) $digits, '0', STR_PAD_LEFT);
}

function or_kind($kind) {
    return isset(BOOKLET_KINDS[$kind]) ? $kind : 'OR';
}

// True once any booklet of this kind was registered: from then on these numbers
// are never typed by hand.
function or_automatic($db, $kind = 'OR') {
    $st = $db->prepare('SELECT 1 FROM or_booklet WHERE kind = ? LIMIT 1');
    if (!$st) {
        return false;
    }
    $kind = or_kind($kind);
    $st->bind_param('s', $kind);
    $st->execute();
    return (bool) $st->get_result()->fetch_row();
}

// The booklet of this kind in use (first one with numbers left), or null.
function or_current_booklet($db, $kind = 'OR') {
    $st = $db->prepare('SELECT * FROM or_booklet WHERE kind = ? AND next_no <= last_no ORDER BY id LIMIT 1');
    if (!$st) {
        return null;
    }
    $kind = or_kind($kind);
    $st->bind_param('s', $kind);
    $st->execute();
    return $st->get_result()->fetch_assoc();
}

// Numbers of this kind left across all booklets.
function or_remaining($db, $kind = 'OR') {
    $st = $db->prepare('SELECT COALESCE(SUM(last_no - next_no + 1), 0) FROM or_booklet WHERE kind = ? AND next_no <= last_no');
    if (!$st) {
        return 0;
    }
    $kind = or_kind($kind);
    $st->bind_param('s', $kind);
    $st->execute();
    return (int) $st->get_result()->fetch_row()[0];
}

// The number the next issue will get (for showing on the page; not reserved).
function or_preview($db, $kind = 'OR') {
    $b = or_current_booklet($db, $kind);
    return $b ? or_format($b['next_no'], $b['digits']) : null;
}

// Take the next number of this kind. Returns the formatted number, or null when every
// booklet of the kind is used up. Safe when two people issue at the same moment.
function or_take($db, $kind = 'OR') {
    $kind = or_kind($kind);
    $column = $kind === 'CTC' ? 'ctc_number' : 'or_number';
    $db->begin_transaction();
    $st = $db->prepare('SELECT * FROM or_booklet WHERE kind = ? AND next_no <= last_no ORDER BY id FOR UPDATE');
    $st->bind_param('s', $kind);
    $st->execute();
    $booklets = $st->get_result()->fetch_all(MYSQLI_ASSOC);
    $check = $db->prepare("SELECT 1 FROM form_release WHERE $column = ? LIMIT 1");
    $upd = $db->prepare('UPDATE or_booklet SET next_no = ? WHERE id = ?');
    $taken = null;
    foreach ($booklets as $b) {
        $n = (int) $b['next_no'];
        while ($n <= (int) $b['last_no']) {
            $candidate = or_format($n, $b['digits']);
            $check->bind_param('s', $candidate);
            $check->execute();
            $n++;
            if (!$check->get_result()->fetch_row()) {
                $taken = $candidate;
                break;
            }
        }
        $id = (int) $b['id'];
        $upd->bind_param('ii', $n, $id);
        $upd->execute();
        if ($taken) {
            break;
        }
    }
    $db->commit();
    return $taken;
}

// The resident's CTC for the current year, if one was recorded on a release this year
// (a CTC is good for the whole calendar year). Returns ['number' => ..., 'date' => ...] or null.
function ctc_on_record($db, $resId) {
    if (!$resId) {
        return null;
    }
    $st = $db->prepare("SELECT ctc_number, release_Date FROM form_release
                        WHERE res_ID = ? AND ctc_number IS NOT NULL AND ctc_number <> '' AND YEAR(release_Date) = YEAR(CURDATE())
                        ORDER BY release_Date DESC, release_ID DESC LIMIT 1");
    if (!$st) {
        return null;
    }
    $resId = (int) $resId;
    $st->bind_param('i', $resId);
    $st->execute();
    $r = $st->get_result()->fetch_assoc();
    return $r ? ['number' => $r['ctc_number'], 'date' => $r['release_Date']] : null;
}
