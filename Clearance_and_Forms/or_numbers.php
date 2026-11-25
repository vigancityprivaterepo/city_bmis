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
    // A CTC number is also taken once it is in the CTC register (ctc_issue).
    $check = $kind === 'CTC' && ctc_register_ready($db)
        ? $db->prepare('SELECT 1 FROM form_release WHERE ctc_number = ? UNION ALL SELECT 1 FROM ctc_issue WHERE ctc_number = ? LIMIT 1')
        : $db->prepare("SELECT 1 FROM form_release WHERE $column = ? LIMIT 1");
    $two = $kind === 'CTC' && ctc_register_ready($db);
    $upd = $db->prepare('UPDATE or_booklet SET next_no = ? WHERE id = ?');
    $taken = null;
    foreach ($booklets as $b) {
        $n = (int) $b['next_no'];
        while ($n <= (int) $b['last_no']) {
            $candidate = or_format($n, $b['digits']);
            if ($two) {
                $check->bind_param('ss', $candidate, $candidate);
            } else {
                $check->bind_param('s', $candidate);
            }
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

// True once the CTC register table exists (migration 2026_11_11_01_create_ctc_issue.sql).
function ctc_register_ready($db) {
    static $ready = null;
    if ($ready === null) {
        $r = $db->query("SHOW TABLES LIKE 'ctc_issue'");
        $ready = $r && $r->num_rows > 0;
    }
    return $ready;
}

// True once CTCs can be voided (migration 2026_11_25_02_ctc_void.sql).
function ctc_void_ready($db) {
    static $ready = null;
    if ($ready === null) {
        $r = ctc_register_ready($db) ? $db->query("SHOW COLUMNS FROM ctc_issue LIKE 'voided_at'") : false;
        $ready = $r && $r->num_rows > 0;
    }
    return $ready;
}

// The CTCs issued in one month ('2026-11') that still count (not voided):
// ['count' => n, 'total' => pesos].
function ctc_month_total($db, $ym) {
    if (!ctc_register_ready($db)) {
        return ['count' => 0, 'total' => 0.0];
    }
    $st = $db->prepare("SELECT COUNT(*), COALESCE(SUM(total), 0) FROM ctc_issue WHERE DATE_FORMAT(issued_at, '%Y-%m') = ?"
        . (ctc_void_ready($db) ? ' AND voided_at IS NULL' : ''));
    $st->bind_param('s', $ym);
    $st->execute();
    $r = $st->get_result()->fetch_row();
    return ['count' => (int) $r[0], 'total' => round((float) $r[1], 2)];
}

// Community tax of an individual (Local Government Code, Sec. 157):
//   basic tax       ₱5.00
//   additional tax  ₱1.00 for every full ₱1,000 of gross receipts from business or
//                   profession, salaries or wages, and income from real property;
//                   at most ₱5,000.00
// No interest is charged (owner's decision, 2026-11-25). The 'interest' and 'rate' keys
// stay at 0 so CTCs issued earlier, which may carry interest, keep their stored amounts.
// $month is kept for callers; it no longer changes the amount.
function ctc_compute($business, $salary, $property, $month = 0) {
    $basic = 5.0;
    $income = max(0, (float) $business) + max(0, (float) $salary) + max(0, (float) $property);
    $additional = min(5000.0, floor($income / 1000));
    return ['basic' => $basic, 'additional' => $additional, 'rate' => 0, 'interest' => 0.0, 'total' => round($basic + $additional, 2)];
}

// The resident's CTC for the current year (a CTC is good for the whole calendar year):
// one issued here (ctc_issue), or one typed on a release this year (form_release),
// whichever is newer. Returns ['number' => ..., 'date' => ...] or null.
function ctc_on_record($db, $resId) {
    if (!$resId) {
        return null;
    }
    $sql = "SELECT ctc_number, release_Date AS at FROM form_release
            WHERE res_ID = ? AND ctc_number IS NOT NULL AND ctc_number <> '' AND YEAR(release_Date) = YEAR(CURDATE())";
    if (ctc_register_ready($db)) {
        $sql .= " UNION ALL SELECT ctc_number, issued_at AS at FROM ctc_issue WHERE res_ID = ? AND tax_year = YEAR(CURDATE())"
            . (ctc_void_ready($db) ? ' AND voided_at IS NULL' : '');
    }
    $st = $db->prepare($sql . ' ORDER BY at DESC LIMIT 1');
    if (!$st) {
        return null;
    }
    $resId = (int) $resId;
    if (ctc_register_ready($db)) {
        $st->bind_param('ii', $resId, $resId);
    } else {
        $st->bind_param('i', $resId);
    }
    $st->execute();
    $r = $st->get_result()->fetch_assoc();
    return $r ? ['number' => $r['ctc_number'], 'date' => $r['at']] : null;
}
