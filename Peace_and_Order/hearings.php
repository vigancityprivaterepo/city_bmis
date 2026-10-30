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
    <nav class="d-flex flex-wrap gap-2 mb-3" aria-label="Show">
<?php foreach ($shows as $key => $label) { ?>
        <a class="chip<?php echo $key === $show ? ' active' : ''; ?>" href="hearings.php<?php echo $key === 'upcoming' ? '' : '?show=' . $key; ?>"<?php echo $key === $show ? ' aria-current="page"' : ''; ?>><?php echo e($label); ?> <span class="ms-1 opacity-75"><?php echo $counts[$key]; ?></span></a>
<?php } ?>
    </nav>

<?php if ($show === 'action') { ?>
    <div class="card">
        <div class="card-header"><h2 class="h6 mb-0">Open cases needing a step</h2></div>
<?php if (!$action) { ?>
        <div class="card-body text-secondary">Every open case has a hearing scheduled and is within its 15 days.</div>
<?php } else { ?>
        <div class="list-group list-group-flush" id="needsAction">
<?php foreach ($action as $c) { ?>
            <a class="list-group-item list-group-item-action d-flex flex-wrap gap-2 align-items-baseline" href="case.php?id=<?php echo (int) $c['incident_id']; ?>">
                <span class="fw-semibold">Case No. <?php echo (int) $c['incident_id']; ?>: <?php echo e($c['incident_title'] ?: 'Untitled'); ?></span>
                <span class="<?php echo $c['overdue'] ? 'text-danger' : 'text-secondary'; ?> small w-100"><?php echo e($c['need']); ?></span>
            </a>
<?php } ?>
        </div>
<?php } ?>
    </div>
<?php } else {
    $list = $show === 'past' ? $past : $upcoming; ?>
    <div class="card">
        <div class="card-header"><h2 class="h6 mb-0"><?php echo $show === 'past' ? 'Hearings held' : 'Upcoming hearings'; ?></h2></div>
<?php if (!$list) { ?>
        <div class="card-body text-secondary"><?php echo $show === 'past' ? 'No hearings recorded yet.' : 'No hearings scheduled. Open a case from "Cases needing action" or the incident list to schedule one.'; ?></div>
<?php } else { ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="hearingList">
                <thead><tr><th>When</th><th>Case</th><th>Stage</th><th>Venue</th><th>Summons</th><?php echo $show === 'past' ? '<th>Outcome</th>' : ''; ?></tr></thead>
                <tbody>
<?php foreach ($list as $h) { $day = substr($h['hearing_at'], 0, 10); ?>
                    <tr<?php echo $day === $today ? ' class="table-warning"' : ''; ?>>
                        <td class="text-nowrap"><?php echo $day === $today ? '<strong>Today</strong>' : e(date('D, M j, Y', strtotime($h['hearing_at']))); ?>, <?php echo e(date('g:i A', strtotime($h['hearing_at']))); ?></td>
                        <td><a href="case.php?id=<?php echo (int) $h['incident_id']; ?>">Case No. <?php echo (int) $h['incident_id']; ?></a><div class="small text-secondary"><?php echo e($h['incident_title']); ?></div></td>
                        <td><?php echo e($h['stage']); ?></td>
                        <td><?php echo $h['venue'] !== '' ? e($h['venue']) : '<span class="text-secondary">none</span>'; ?></td>
                        <td class="text-nowrap"><?php echo $h['summons_served_on'] ? 'Served ' . e(kp_date($h['summons_served_on'])) : '<span class="' . ($show === 'upcoming' ? 'text-danger' : 'text-secondary') . '">not yet served</span>'; ?></td>
<?php if ($show === 'past') { ?>
                        <td><span class="badge <?php echo $outcomeClass[$h['outcome']] ?? 'text-bg-secondary'; ?>"><?php echo e($h['outcome']); ?></span></td>
<?php } ?>
                    </tr>
<?php } ?>
                </tbody>
            </table>
        </div>
<?php } ?>
    </div>
<?php } ?>
</body>
</html>
