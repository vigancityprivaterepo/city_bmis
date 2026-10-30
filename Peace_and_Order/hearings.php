<?php
// Lupon hearings across all cases. Sidebar sections:
//   hearings.php               upcoming hearings (today on)
//   hearings.php?show=action   open cases that need a step: no hearing yet, a stage past its
//                              15 days, a failed mediation without a Pangkat hearing
//   hearings.php?show=past     hearings already held, newest first
require __DIR__ . '/kp_lib.php';

$shows = ['upcoming' => 'Upcoming', 'action' => 'Cases needing action', 'past' => 'Past hearings'];
$show = isset($shows[$_GET['show'] ?? '']) ? $_GET['show'] : 'upcoming';

$today = date('Y-m-d');
$all = all_rows($db, 'SELECT h.*, i.incident_title, i.status FROM kp_hearing h JOIN ms_incident i ON i.incident_id = h.incident_id ORDER BY h.hearing_at, h.hearing_id');
$byCase = [];
foreach ($all as $h) {
    $byCase[(int) $h['incident_id']][] = $h;
}
$upcoming = array_values(array_filter($all, function ($h) use ($today) { return substr($h['hearing_at'], 0, 10) >= $today && in_array($h['outcome'], ['Scheduled', 'Postponed'], true); }));
$past = array_reverse(array_values(array_filter($all, function ($h) use ($today) { return substr($h['hearing_at'], 0, 10) < $today || !in_array($h['outcome'], ['Scheduled', 'Postponed'], true); })));

// Open cases and what each needs next.
$action = [];
foreach (all_rows($db, 'SELECT incident_id, incident_title, date_reported FROM ms_incident WHERE status IS NULL OR status = ' . CASE_OPEN . ' ORDER BY date_reported') as $c) {
    $hs = $byCase[(int) $c['incident_id']] ?? [];
    $hasUpcoming = (bool) array_filter($hs, function ($h) use ($today) { return substr($h['hearing_at'], 0, 10) >= $today && $h['outcome'] === 'Scheduled'; });
    $progress = kp_progress($hs, true);
    if (!$hs) {
        $need = 'No hearing yet. Reported ' . kp_date($c['date_reported']) . '.';
    } elseif ($progress && $progress['overdue']) {
        $need = $progress['text'];
    } elseif ($progress && $progress['day'] === 0) {
        $need = $progress['text'];
    } elseif (!$hasUpcoming) {
        $need = 'No hearing scheduled.' . ($progress ? ' ' . $progress['text'] . '.' : '');
    } else {
        continue;
    }
    $action[] = $c + ['need' => $need, 'overdue' => $progress['overdue'] ?? false];
}
$counts = ['upcoming' => count($upcoming), 'action' => count($action), 'past' => count($past)];
$outcomeClass = ['Settled' => 'text-bg-success', 'Failed' => 'text-bg-danger', 'Postponed' => 'text-bg-warning', 'Complainant absent' => 'text-bg-warning', 'Respondent absent' => 'text-bg-warning'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo app_head('Lupon hearings'); ?>
</head>
<body>
<?php
    $settled = count(array_filter($all, function ($h) { return $h['outcome'] === 'Settled'; }));
    echo ui_actions('<a class="btn btn-outline-primary" href="incident.php"><i class="bi bi-list-ul" aria-hidden="true"></i> Incident list</a>');
    echo ui_stats([
        ['label' => 'Upcoming hearings', 'value' => $counts['upcoming'], 'icon' => 'calendar-event-fill', 'tone' => 'teal', 'href' => 'hearings.php', 'active' => $show === 'upcoming'],
        ['label' => 'Cases needing action', 'value' => $counts['action'], 'icon' => 'exclamation-triangle-fill', 'tone' => $counts['action'] ? 'red' : 'green', 'href' => 'hearings.php?show=action', 'active' => $show === 'action'],
        ['label' => 'Past hearings', 'value' => $counts['past'], 'icon' => 'clock-history', 'tone' => 'ink', 'href' => 'hearings.php?show=past', 'active' => $show === 'past'],
        ['label' => 'Settled at a hearing', 'value' => $settled, 'icon' => 'hand-thumbs-up-fill', 'tone' => 'green'],
    ]);
    echo ui_toolbar('hearings', '', 'lupon-' . $show, 'Search cases');
?>
<?php if ($show === 'action') { ?>
<?php if (!$action) { ?>
    <div class="list-empty">Every open case has a hearing scheduled and is within its 15 days.</div>
<?php } else { ?>
    <div class="table-responsive">
        <table class="table list-rows" data-list="hearings" id="needsAction">
            <thead><tr><th>Case</th><th>What is needed</th><th data-no-export><span class="visually-hidden">Action</span></th></tr></thead>
            <tbody>
<?php foreach ($action as $c) { ?>
                <tr>
                    <td><div class="row-name"><span class="row-icon" aria-hidden="true"><i class="bi bi-folder2-open"></i></span><div><div class="row-title">Case No. <?php echo (int) $c['incident_id']; ?>: <?php echo e($c['incident_title'] ?: 'Untitled'); ?></div><div class="row-sub">Reported <?php echo e(kp_date($c['date_reported'])); ?></div></div></div></td>
                    <td class="<?php echo $c['overdue'] ? 'text-danger' : ''; ?>"><?php echo e($c['need']); ?></td>
                    <td class="row-actions"><a class="btn btn-sm btn-primary" href="case.php?id=<?php echo (int) $c['incident_id']; ?>">View</a></td>
                </tr>
<?php } ?>
            </tbody>
        </table>
    </div>
    <?php echo ui_pager('hearings'); ?>
<?php } ?>
<?php } else {
    $list = $show === 'past' ? $past : $upcoming; ?>
<?php if (!$list) { ?>
    <div class="list-empty"><?php echo $show === 'past' ? 'No hearings recorded yet.' : 'No hearings scheduled. Open a case from "Cases needing action" or the incident list to schedule one.'; ?></div>
<?php } else { ?>
    <div class="table-responsive">
        <table class="table list-rows" data-list="hearings" id="hearingList">
            <thead><tr><th>Case</th><th>When</th><th>Stage</th><th>Venue</th><th>Summons</th><?php echo $show === 'past' ? '<th>Outcome</th>' : ''; ?><th data-no-export><span class="visually-hidden">Action</span></th></tr></thead>
            <tbody>
<?php foreach ($list as $h) { $day = substr($h['hearing_at'], 0, 10); ?>
                <tr>
                    <td><div class="row-name"><span class="row-icon" aria-hidden="true"><i class="bi bi-people-fill"></i></span><div><a class="row-title" href="case.php?id=<?php echo (int) $h['incident_id']; ?>">Case No. <?php echo (int) $h['incident_id']; ?></a><div class="row-sub"><?php echo e($h['incident_title']); ?></div></div></div></td>
                    <td class="text-nowrap"><?php echo $day === $today ? '<span class="badge text-bg-warning">Today</span>' : e(date('D, M j, Y', strtotime($h['hearing_at']))); ?><div class="row-sub"><?php echo e(date('g:i A', strtotime($h['hearing_at']))); ?></div></td>
                    <td><?php echo e($h['stage']); ?></td>
                    <td><?php echo $h['venue'] !== '' ? e($h['venue']) : '<span class="text-secondary">none</span>'; ?></td>
                    <td class="text-nowrap"><?php echo $h['summons_served_on'] ? 'Served ' . e(kp_date($h['summons_served_on'])) : '<span class="' . ($show === 'upcoming' ? 'text-danger' : 'text-secondary') . '">not yet served</span>'; ?></td>
<?php if ($show === 'past') { ?>
                    <td><span class="badge <?php echo $outcomeClass[$h['outcome']] ?? 'text-bg-secondary'; ?>"><?php echo e($h['outcome']); ?></span></td>
<?php } ?>
                    <td class="row-actions"><a class="btn btn-sm btn-primary" href="case.php?id=<?php echo (int) $h['incident_id']; ?>">View</a></td>
                </tr>
<?php } ?>
            </tbody>
        </table>
    </div>
    <?php echo ui_pager('hearings'); ?>
<?php } ?>
<?php } ?>
</body>
</html>
