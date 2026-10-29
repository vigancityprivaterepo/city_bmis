<?php
// Automatic OR numbers from the booklets registered in OR numbering (or_booklet).
// Booklets are used in the order they were added; a number already in the release
// log (for example typed by hand before booklets were set up) is skipped.

const OR_LOW_WARNING = 5;

function or_format($n, $digits) {
    return str_pad((string) $n, (int) $digits, '0', STR_PAD_LEFT);
}

// True once any booklet was registered: from then on OR numbers are never typed by hand.
function or_automatic($db) {
    $res = mysqli_query($db, 'SELECT 1 FROM or_booklet LIMIT 1');
    return $res && mysqli_fetch_row($res);
}

// The booklet currently in use (first one with numbers left), or null.
function or_current_booklet($db) {
    $res = mysqli_query($db, 'SELECT * FROM or_booklet WHERE next_no <= last_no ORDER BY id LIMIT 1');
    return $res ? mysqli_fetch_assoc($res) : null;
}

// Numbers left across all booklets.
function or_remaining($db) {
    $res = mysqli_query($db, 'SELECT COALESCE(SUM(last_no - next_no + 1), 0) FROM or_booklet WHERE next_no <= last_no');
    return $res ? (int) mysqli_fetch_row($res)[0] : 0;
}

// The number the next issue will get (for showing on the page; not reserved).
function or_preview($db) {
    $b = or_current_booklet($db);
    return $b ? or_format($b['next_no'], $b['digits']) : null;
}

// Take the next OR number for a release. Returns the formatted number, or null when
// every booklet is used up. Safe when two people issue at the same moment.
function or_take($db) {
    $db->begin_transaction();
    $res = mysqli_query($db, 'SELECT * FROM or_booklet WHERE next_no <= last_no ORDER BY id FOR UPDATE');
    $taken = null;
    while (!$taken && $res && ($b = mysqli_fetch_assoc($res))) {
        $n = (int) $b['next_no'];
        $check = $db->prepare('SELECT 1 FROM form_release WHERE or_number = ? LIMIT 1');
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
        $upd = $db->prepare('UPDATE or_booklet SET next_no = ? WHERE id = ?');
        $id = (int) $b['id'];
        $upd->bind_param('ii', $n, $id);
        $upd->execute();
    }
    $db->commit();
    return $taken;
}
