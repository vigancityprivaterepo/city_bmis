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
foreach ($people as $p) {
    if (!$p['tags'] || ($purok && $p['purok'] !== $purok)) {
        continue;
    }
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
    <div class="card mb-3">
        <div class="card-body d-flex flex-wrap align-items-end gap-3">
            <form method="get" class="d-flex flex-wrap align-items-end gap-2" id="filterForm">
                <div>
                    <label class="form-label" for="purok">Purok</label>
                    <select class="form-select" id="purok" name="purok" onchange="this.form.submit()">
                        <option value="">All puroks</option>
<?php foreach ($puroks as $pid => $pname) { ?>
                        <option value="<?php echo $pid; ?>"<?php echo $pid === $purok ? ' selected' : ''; ?>><?php echo e($pname); ?></option>
<?php } ?>
                    </select>
                </div>
<?php if ($tag !== '') { ?>
                <input type="hidden" name="tag" value="<?php echo e($tag); ?>">
<?php } ?>
                <noscript><button class="btn btn-outline-primary" type="submit">Show</button></noscript>
            </form>
            <a class="btn btn-outline-primary ms-auto" target="_blank" href="print.php?list=vulnerable<?php echo $query ? '&amp;' . e(http_build_query($query)) : ''; ?>">Print list</a>
        </div>
        <div class="card-body border-top pt-3">
            <nav class="d-flex flex-wrap gap-2" aria-label="Show only">
                <a class="chip<?php echo $tag === '' ? ' active' : ''; ?>" href="vulnerable.php<?php echo $purok ? '?purok=' . $purok : ''; ?>"<?php echo $tag === '' ? ' aria-current="page"' : ''; ?>>All vulnerable</a>
<?php foreach (DRR_TAGS as $t => $label) { ?>
                <a class="chip<?php echo $tag === $t ? ' active' : ''; ?>" href="vulnerable.php?<?php echo e(http_build_query(array_filter(['purok' => $purok ?: '', 'tag' => $t], 'strlen'))); ?>"<?php echo $tag === $t ? ' aria-current="page"' : ''; ?>><?php echo e($label); ?> <span class="ms-1 opacity-75"><?php echo $counts[$t]; ?></span></a>
<?php } ?>
            </nav>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h2 class="h6 mb-0"><?php echo $total; ?> <?php echo $total === 1 ? 'resident' : 'residents'; ?><?php echo $purok ? ' in ' . e($puroks[$purok] ?? '') : ''; ?></h2></div>
<?php if (!$groups) { ?>
        <div class="card-body text-secondary">No one matches. The list comes from birthdays, pregnancies and the PWD and solo parent records in Residents; keep those up to date.</div>
<?php } else { ?>
        <div class="table-responsive">
            <table class="table align-middle mb-0" id="vulnerable">
                <thead><tr><th>Name</th><th class="text-end">Age</th><th>Sex</th><th>Why</th></tr></thead>
<?php foreach ($groups as $place => $families) { ?>
                <tbody>
                    <tr class="vul-purok"><th colspan="4" scope="colgroup"><?php echo e($place); ?></th></tr>
<?php foreach ($families as $family => $list) { ?>
                    <tr class="vul-family"><td colspan="4"><?php echo e($family); ?></td></tr>
<?php foreach ($list as $p) { ?>
                    <tr>
                        <td class="ps-4"><?php echo e($p['name']); ?></td>
                        <td class="text-end"><?php echo $p['age'] !== null ? (int) $p['age'] : '<span class="text-secondary">?</span>'; ?></td>
                        <td><?php echo e($p['sex']); ?></td>
                        <td><?php echo drr_tag_html($p['tags']); ?></td>
                    </tr>
<?php } } ?>
                </tbody>
<?php } ?>
            </table>
        </div>
<?php } ?>
    </div>
</body>
</html>
