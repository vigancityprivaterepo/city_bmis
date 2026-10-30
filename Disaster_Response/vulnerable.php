<?php
// Residents who need help first in an evacuation (infants, children under 5, pregnant
// women, senior citizens, PWDs, solo parents), by purok and household. Built from the
// resident records; nothing is entered here. Printable for pre-emptive evacuation.
require __DIR__ . '/lib.php';

$puroks = drr_puroks($db);
$purok = (int) ($_GET['purok'] ?? 0);
$tag = isset(DRR_TAGS[$_GET['tag'] ?? '']) ? $_GET['tag'] : '';
$people = drr_people($db);

// Vulnerable residents, grouped by purok, then household (or alone).
$groups = [];
$counts = array_fill_keys(array_keys(DRR_TAGS), 0);
$total = 0;
$allCount = 0; // vulnerable residents in the purok, whatever the reason
foreach ($people as $p) {
    if (!$p['tags'] || ($purok && $p['purok'] !== $purok)) {
        continue;
    }
    $allCount++;
    foreach ($p['tags'] as $t) {
        $counts[$t]++;
    }
    if ($tag !== '' && !in_array($tag, $p['tags'], true)) {
        continue;
    }
    $total++;
    $place = $puroks[$p['purok']] ?? 'Purok not recorded';
    $family = $p['household_id'] ? $p['household_no'] . ($p['address'] !== '' ? ', ' . $p['address'] : '') : 'Not in a household' . ($p['address'] !== '' ? ' (' . $p['address'] . ')' : '');
    $groups[$place][$family][] = $p;
}
uksort($groups, 'strnatcasecmp');
$query = array_filter(['purok' => $purok ?: '', 'tag' => $tag], 'strlen');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo app_head('Vulnerable residents'); ?>
</head>
<body>
<?php
    $href = function ($t) use ($purok) { $q = array_filter(['purok' => $purok ?: '', 'tag' => $t], 'strlen'); return 'vulnerable.php' . ($q ? '?' . http_build_query($q) : ''); };
    echo ui_actions('<a class="btn btn-outline-primary" target="_blank" href="print.php?list=vulnerable' . ($query ? '&amp;' . e(http_build_query($query)) : '') . '"><i class="bi bi-printer" aria-hidden="true"></i> Print checklist</a>');
    $tones = ['infant' => 'teal', 'child' => 'teal', 'pregnant' => 'violet', 'senior' => 'amber', 'pwd' => 'green', 'solo' => 'ink'];
    $icons = ['infant' => 'balloon-heart-fill', 'child' => 'balloon-fill', 'pregnant' => 'heart-pulse-fill', 'senior' => 'person-standing', 'pwd' => 'universal-access', 'solo' => 'person-fill'];
    $cards = [['label' => 'All vulnerable' . ($purok ? ', ' . ($puroks[$purok] ?? '') : ''), 'value' => $allCount, 'icon' => 'shield-fill-exclamation', 'tone' => 'red', 'href' => $href(''), 'active' => $tag === '']];
    foreach (DRR_TAGS as $t => $label) {
        $cards[] = ['label' => $label, 'value' => $counts[$t], 'icon' => $icons[$t], 'tone' => $tones[$t], 'href' => $href($t), 'active' => $tag === $t];
    }
    echo ui_stats($cards);
    $filter = '<form method="get" class="d-flex flex-wrap align-items-end gap-2">' . ($tag !== '' ? '<input type="hidden" name="tag" value="' . e($tag) . '">' : '')
        . '<div><label class="form-label" for="purok">Purok</label><select class="form-select" id="purok" name="purok"><option value="">All puroks</option>';
    foreach ($puroks as $pid => $pname) {
        $filter .= '<option value="' . $pid . '"' . ($pid === $purok ? ' selected' : '') . '>' . e($pname) . '</option>';
    }
    $filter .= '</select></div><button class="btn btn-primary" type="submit">Apply</button>' . ($purok ? '<a class="btn btn-link" href="' . e($href($tag)) . '">All puroks</a>' : '') . '</form>';
    echo ui_toolbar('vulnerable', $filter, 'vulnerable-residents', 'Search names or households', (bool) $purok);
?>
<?php if (!$groups) { ?>
    <div class="list-empty">No one matches. The list comes from birthdays, pregnancies and the PWD and solo parent records in Residents; keep those up to date.</div>
<?php } else { ?>
    <div class="table-responsive">
        <table class="table list-rows" data-list="vulnerable" id="vulnerable">
            <thead><tr><th>Name</th><th>Age</th><th>Sex</th><th>Purok</th><th>Household</th><th>Why</th></tr></thead>
            <tbody>
<?php foreach ($groups as $place => $families) { foreach ($families as $family => $list) { foreach ($list as $p) { ?>
                <tr>
                    <td><div class="row-name"><span class="row-icon" aria-hidden="true"><i class="bi bi-person-fill"></i></span><div class="row-title"><?php echo e($p['name']); ?></div></div></td>
                    <td><?php echo $p['age'] !== null ? (int) $p['age'] : '<span class="text-secondary">?</span>'; ?></td>
                    <td><?php echo e($p['sex']); ?></td>
                    <td><?php echo e($place); ?></td>
                    <td><?php echo e($family); ?></td>
                    <td data-export="<?php echo e(implode(', ', array_map(function ($t) { return DRR_TAGS[$t]; }, $p['tags']))); ?>"><?php echo drr_tag_html($p['tags']); ?></td>
                </tr>
<?php } } } ?>
            </tbody>
        </table>
    </div>
    <?php echo ui_pager('vulnerable'); ?>
<?php } ?>
</body>
</html>
