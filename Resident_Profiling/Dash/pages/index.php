<?php
// Resident Profiling dashboard: the coloured count panels, then a chart per question,
// each in the form that suits it: a population pyramid (age by sex), split bars for
// sex and civil status, columns per purok, ranked bars for employment, and meters for
// the vulnerable sectors. Everything counts active, living residents, the same people
// as the Residents list.
include('connections.php');

$residents = [];
$res = mysqli_query($db, "SELECT rd.res_ID, rd.res_Bday, rg.gender_Name, rms.marital_Name, ros.occuStat_Name, rp.purok_Name
    FROM resident_detail rd
    LEFT JOIN ref_gender rg ON rg.gender_ID = rd.gender_ID
    LEFT JOIN ref_marital_status rms ON rms.marital_ID = rd.marital_ID
    LEFT JOIN ref_occupation_status ros ON ros.occuStat_ID = rd.occuStat_ID
    LEFT JOIN resident_address ra ON ra.res_ID = rd.res_ID
    LEFT JOIN ref_purok rp ON rp.purok_ID = ra.purok_ID
    WHERE rd.Status = 'Active' AND rd.res_ID NOT IN (SELECT res_ID FROM resident_death)
    GROUP BY rd.res_ID");
while ($res && $row = mysqli_fetch_assoc($res)) {
    $residents[] = $row;
}
$total = count($residents);

// Age groups, overall and by sex. A missing birthday is its own group (it used to
// count as an infant).
$groupNames = ['Infant (under 1)', 'Children (1-12)', 'Teens (13-19)', 'Adult (20-59)', 'Senior Citizen (60+)'];
$ageGroups = array_fill_keys($groupNames, 0);
$pyramid = ['Male' => array_fill_keys($groupNames, 0), 'Female' => array_fill_keys($groupNames, 0)];
$noBirthday = 0;
$today = new DateTime('today');
foreach ($residents as $r) {
    $bday = ($r['res_Bday'] && $r['res_Bday'] > '1000-01-01') ? date_create($r['res_Bday']) : false;
    if (!$bday) {
        $noBirthday++;
        continue;
    }
    $age = $bday->diff($today)->y;
    $key = $groupNames[$age < 1 ? 0 : ($age <= 12 ? 1 : ($age <= 19 ? 2 : ($age <= 59 ? 3 : 4)))];
    $ageGroups[$key]++;
    $sex = ucfirst(strtolower(trim((string) $r['gender_Name'])));
    if (isset($pyramid[$sex])) {
        $pyramid[$sex][$key]++;
    }
}
[$infants, $children, $teens, $adults, $seniors] = array_values($ageGroups);

// Counts per value of one field, largest first; blanks become "Not recorded", kept last.
$tally = function ($field, $sortByName = false) use ($residents) {
    $out = [];
    foreach ($residents as $r) {
        $v = trim((string) $r[$field]);
        $v = $v === '' ? 'Not recorded' : $v;
        $out[$v] = ($out[$v] ?? 0) + 1;
    }
    $sortByName ? ksort($out, SORT_NATURAL) : arsort($out);
    if (isset($out['Not recorded'])) {
        $n = $out['Not recorded'];
        unset($out['Not recorded']);
        $out['Not recorded'] = $n;
    }
    return $out;
};
$bySex = $tally('gender_Name');
$byCivil = $tally('marital_Name');
$byWork = $tally('occuStat_Name');
$byPurok = $tally('purok_Name', true);

// Solo parents and persons with disability among the same residents (Residents > sectors).
$sectorCount = function ($sector) use ($db) {
    $st = mysqli_prepare($db, "SELECT COUNT(*) FROM resident_sector s JOIN resident_detail rd ON rd.res_ID = s.res_ID
                               WHERE s.sector = ? AND rd.Status = 'Active' AND rd.res_ID NOT IN (SELECT res_ID FROM resident_death)");
    if (!$st) { return 0; }
    mysqli_stmt_bind_param($st, 's', $sector);
    mysqli_stmt_execute($st);
    return (int) mysqli_fetch_row(mysqli_stmt_get_result($st))[0];
};
$soloParents = $sectorCount('Solo parent');
$pwds = $sectorCount('PWD');

// Categorical colours in a fixed order (checked for colour-blind separation). Male and
// female keep slots 1 and 2 everywhere; civil status starts at slot 3.
$series = ['#2a78d6', '#eb6834', '#1baf7a', '#eda100', '#e87ba4', '#008300', '#6250d6'];
$sexColor = ['Male' => $series[0], 'Female' => $series[1]];
$e = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
$pct = function ($n) use ($total) { return $total ? (int) round($n * 100 / $total) : 0; };
$panel = function ($tone, $value, $label, $id = '') use ($e) {
    return '<div class="panel ' . $tone . '"><div class="panel-heading"><div class="row"><div class="col-xs-3"></div><div class="col-xs-9 text-right">'
        . '<div class="huge"' . ($id ? ' id="' . $id . '"' : '') . '>' . (int) $value . '</div><div>' . $e($label) . '</div></div></div></div></div>';
};
// A screen-reader table with the numbers behind a figure.
$srTable = function ($caption, array $rows) use ($e) {
    $html = '<table class="sr-only"><caption>' . $e($caption) . '</caption><tr><th scope="col">Group</th><th scope="col">Residents</th></tr>';
    foreach ($rows as $label => $n) {
        $html .= '<tr><td>' . $e($label) . '</td><td>' . (int) $n . '</td></tr>';
    }
    return $html . '</table>';
};
// One whole split into parts: a tall bar of blocks with each share printed on it,
// and a legend of names with counts underneath.
$splitBar = function ($caption, array $parts, array $colors) use ($e, $pct, $srTable) {
    $html = '<div class="split" role="img" aria-label="' . $e($caption) . '">';
    $i = 0;
    foreach ($parts as $label => $n) {
        $c = $colors[$label] ?? $colors[$i] ?? '#9aa0a6';
        $i++;
        if (!$n) { continue; }
        $light = in_array($c, ['#eb6834', '#1baf7a', '#eda100', '#e87ba4'], true);
        $html .= '<div class="split-part" style="flex:' . (int) $n . ';background:' . $c . ';color:' . ($light ? '#0b0b0b' : '#fff') . '" title="' . $e($label . ': ' . $n) . '">'
            . ($pct($n) >= 12 ? $pct($n) . '%' : '') . '</div>';
    }
    $html .= '</div><ul class="split-legend">';
    $i = 0;
    foreach ($parts as $label => $n) {
        $c = $colors[$label] ?? $colors[$i] ?? '#9aa0a6';
        $i++;
        $html .= '<li><span class="swatch" style="background:' . $c . '"></span>' . $e($label) . ' <b>' . (int) $n . '</b> <span class="muted">' . $pct($n) . '%</span></li>';
    }
    return $html . '</ul>' . $srTable($caption, $parts);
};
$civilColors = array_slice($series, 2);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
    <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../dist/css/sb-admin-2.css" rel="stylesheet">
    <script src="../../../assets/vendor/chartjs/2.5.0/Chart.min.js"></script>
    <style>
        /* Solid colours like the other panels, ones not used elsewhere on this page:
           teal for solo parents, violet for persons with disability (white text, AA). */
        .panel-solo { border-color: #0e7c86; }
        .panel-solo > .panel-heading { background-color: #0e7c86; border-color: #0e7c86; color: #fff; }
        .panel-pwd { border-color: #6a3fb5; }
        .panel-pwd > .panel-heading { background-color: #6a3fb5; border-color: #6a3fb5; color: #fff; }
        /* Equal-height rows: a short card no longer leaves a gap under it. */
        .chart-row { display: flex; flex-wrap: wrap; }
        .chart-row > [class*="col-"] { display: flex; flex-direction: column; }
        .chart-row .chart-panel { flex: 1; }
        .chart-panel { background: #fff; border: 1px solid #e3e1da; border-radius: 6px; padding: 14px 16px 12px; margin-bottom: 24px; }
        .chart-panel h4 { margin: 0 0 4px; font-size: 15px; font-weight: 600; color: #0e3b2c; }
        .chart-panel .sub { margin: 0 0 12px; color: #52514e; font-size: 12.5px; }
        .chart-box { position: relative; }
        .chart-empty { color: #6b7280; padding: 24px 0; text-align: center; }
        .legend-inline { list-style: none; padding: 0; margin: 0 0 8px; display: flex; gap: 16px; font-size: 13px; color: #0b0b0b; }
        .swatch { display: inline-block; width: 12px; height: 12px; border-radius: 3px; margin-right: 6px; vertical-align: -1px; }
        /* Split bar: blocks with a 2px gap, rounded outer ends. */
        .split { display: flex; gap: 2px; height: 40px; border-radius: 6px; overflow: hidden; margin: 6px 0 12px; }
        .split-part { display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 13px; min-width: 4px; }
        .split-legend { list-style: none; padding: 0; margin: 0; display: flex; flex-wrap: wrap; gap: 6px 18px; font-size: 13px; color: #0b0b0b; }
        .split-legend .muted, .meter-row .muted { color: #52514e; font-weight: 400; }
        .split-block + .split-block { margin-top: 18px; padding-top: 14px; border-top: 1px solid #eeede8; }
        .split-block h5 { margin: 0; font-size: 13px; font-weight: 600; color: #52514e; text-transform: uppercase; letter-spacing: .04em; }
        /* Meters: one share of all residents each, on a light track of the same green. */
        .meter-row { display: grid; grid-template-columns: 170px 1fr 92px; align-items: center; gap: 12px; padding: 10px 0; }
        .meter-row + .meter-row { border-top: 1px solid #eeede8; }
        .meter-label { font-size: 13.5px; color: #0b0b0b; }
        .meter-track { height: 12px; background: #dcefe5; border-radius: 6px; overflow: hidden; }
        .meter-fill { height: 100%; background: #0f7a4c; border-radius: 6px; }
        .meter-value { text-align: right; font-size: 13.5px; font-weight: 600; color: #0b0b0b; }
    </style>
</head>
<body>
    <div class="row">
        <div class="col-md-4"><?php echo $panel('panel-info', $total, 'Total Residents'); ?></div>
        <div class="col-md-4"><?php echo $panel('panel-primary', $infants, 'Infants'); ?></div>
        <div class="col-md-4"><?php echo $panel('panel-red', $children, 'Children'); ?></div>
        <div class="col-md-4"><?php echo $panel('panel-yellow', $teens, 'Teens'); ?></div>
        <div class="col-md-4"><?php echo $panel('panel-green', $adults, 'Adult'); ?></div>
        <div class="col-md-4"><?php echo $panel('panel-danger', $seniors, 'Senior Citizen'); ?></div>
        <div class="col-md-6"><?php echo $panel('panel-solo', $soloParents, 'Solo Parents', 'soloParents'); ?></div>
        <div class="col-md-6"><?php echo $panel('panel-pwd', $pwds, 'Persons with Disability', 'pwds'); ?></div>
    </div>

<?php if ($total === 0) { ?>
    <div class="chart-panel"><div class="chart-empty">No residents yet. The charts appear once residents are added.</div></div>
<?php } else { ?>
    <div class="row chart-row">
        <div class="col-md-7">
            <div class="chart-panel">
                <h4 id="agechart-title">Population Pyramid</h4>
                <p class="sub">Residents by age group and sex<?php echo $noBirthday ? ' · ' . $noBirthday . ' without a birthday not shown' : ''; ?></p>
                <ul class="legend-inline">
                    <li><span class="swatch" style="background:<?php echo $sexColor['Male']; ?>"></span>Male</li>
                    <li><span class="swatch" style="background:<?php echo $sexColor['Female']; ?>"></span>Female</li>
                </ul>
                <div class="chart-box" style="height: 250px;">
                    <canvas id="agechart" role="img" aria-labelledby="agechart-title"></canvas>
                </div>
                <table class="sr-only">
                    <caption>Residents by age group and sex</caption>
                    <tr><th scope="col">Age group</th><th scope="col">Male</th><th scope="col">Female</th></tr>
<?php foreach ($groupNames as $g) { ?>
                    <tr><td><?php echo $e($g); ?></td><td><?php echo $pyramid['Male'][$g]; ?></td><td><?php echo $pyramid['Female'][$g]; ?></td></tr>
<?php } ?>
                </table>
            </div>
        </div>
        <div class="col-md-5">
            <div class="chart-panel">
                <div class="split-block" id="sexchart">
                    <h5>Sex</h5>
                    <?php echo $splitBar('Residents by sex', $bySex, $sexColor + ['Not recorded' => '#9aa0a6']); ?>
                </div>
                <div class="split-block" id="civilchart">
                    <h5>Civil status</h5>
                    <?php echo $splitBar('Residents by civil status', $byCivil, $civilColors + ['Not recorded' => '#9aa0a6']); ?>
                </div>
            </div>
        </div>
    </div>

    <div class="row chart-row">
        <div class="col-md-6">
            <div class="chart-panel">
                <h4 id="purokchart-title">Residents per Purok</h4>
                <p class="sub">Where residents live</p>
                <div class="chart-box" style="height: 240px;">
                    <canvas id="purokchart" role="img" aria-labelledby="purokchart-title"></canvas>
                </div>
                <?php echo $srTable('Residents per purok', $byPurok); ?>
            </div>
        </div>
        <div class="col-md-6">
            <div class="chart-panel">
                <h4 id="workchart-title">Employment</h4>
                <p class="sub">Residents by occupation status, most first</p>
                <div class="chart-box" style="height: <?php echo 50 + 34 * count($byWork); ?>px;">
                    <canvas id="workchart" role="img" aria-labelledby="workchart-title"></canvas>
                </div>
                <?php echo $srTable('Residents by employment', $byWork); ?>
            </div>
        </div>
    </div>

    <div class="chart-panel" id="sectorchart">
        <h4>Vulnerable Sectors</h4>
        <p class="sub">Share of all <?php echo $total; ?> residents</p>
<?php foreach (['Senior Citizens' => $seniors, 'Persons with Disability' => $pwds, 'Solo Parents' => $soloParents] as $label => $n) { ?>
        <div class="meter-row">
            <span class="meter-label"><?php echo $e($label); ?></span>
            <span class="meter-track" role="meter" aria-label="<?php echo $e($label); ?>" aria-valuemin="0" aria-valuemax="<?php echo $total; ?>" aria-valuenow="<?php echo $n; ?>"><span class="meter-fill" style="display:block;width:<?php echo $pct($n); ?>%"></span></span>
            <span class="meter-value"><?php echo $n; ?> <span class="muted">· <?php echo $pct($n); ?>%</span></span>
        </div>
<?php } ?>
    </div>
<?php } ?>

    <script>
    (function () {
        if (!window.Chart || !document.getElementById('agechart')) { return; }
        var ink = '#1f2937', muted = '#52514e', green = '#0f7a4c', grid = '#eeede8', total = <?php echo (int) $total; ?>;
        var font = 'Bahnschrift, "Segoe UI", sans-serif';
        Chart.defaults.global.defaultFontFamily = font;

        // Numbers at the end of each bar (charts that set endLabels), so every value can be
        // read without hovering. Zero bars get no label.
        Chart.plugins.register({
            afterDatasetsDraw: function (chart) {
                if (!chart.options.endLabels) { return; }
                var ctx = chart.chart.ctx, horizontal = chart.config.type === 'horizontalBar';
                ctx.save();
                ctx.fillStyle = ink;
                ctx.font = '600 12px ' + font;
                chart.data.datasets.forEach(function (ds, d) {
                    chart.getDatasetMeta(d).data.forEach(function (el, i) {
                        var v = Math.abs(ds.data[i]);
                        if (!v) { return; }
                        var m = el._model;
                        if (horizontal) {
                            ctx.textBaseline = 'middle';
                            ctx.textAlign = ds.data[i] < 0 ? 'right' : 'left';
                            ctx.fillText(v, m.x + (ds.data[i] < 0 ? -6 : 6), m.y);
                        } else {
                            ctx.textBaseline = 'bottom';
                            ctx.textAlign = 'center';
                            ctx.fillText(v, m.x, m.y - 4);
                        }
                    });
                });
                ctx.restore();
            }
        });
        // A round scale in whole people (1, 2 or 5 per gridline) with room for the end label.
        function scale(max) {
            max = Math.max(1, max);
            var step = [1, 2, 5, 10, 20, 50, 100, 200, 500].filter(function (s) { return max / s <= 6; })[0] || Math.ceil(max / 6);
            var top = Math.ceil(max / step) * step;
            return { step: step, top: top === max ? top + step : top };
        }
        function plural(n) { return n + (n === 1 ? ' resident' : ' residents') + (total ? ' (' + Math.round(n * 100 / total) + '%)' : ''); }

        // Population pyramid: males to the left (stored negative), females to the right.
        var groups = <?php echo json_encode(array_reverse($groupNames)); ?>;
        var male = <?php echo json_encode(array_values(array_reverse($pyramid['Male']))); ?>;
        var female = <?php echo json_encode(array_values(array_reverse($pyramid['Female']))); ?>;
        var ps = scale(Math.max.apply(null, male.concat(female)));
        new Chart(document.getElementById('agechart'), {
            type: 'horizontalBar',
            data: {
                labels: groups,
                datasets: [
                    { label: 'Male', data: male.map(function (n) { return -n; }), backgroundColor: '<?php echo $sexColor['Male']; ?>', borderWidth: 0 },
                    { label: 'Female', data: female, backgroundColor: '<?php echo $sexColor['Female']; ?>', borderWidth: 0 }
                ]
            },
            options: {
                maintainAspectRatio: false, endLabels: true, legend: { display: false },
                layout: { padding: { left: 8, right: 8 } },
                tooltips: { callbacks: { label: function (item, data) { return data.datasets[item.datasetIndex].label + ': ' + plural(Math.abs(item.xLabel)); } } },
                scales: {
                    xAxes: [{ stacked: true, ticks: { min: -ps.top, max: ps.top, stepSize: ps.step, fontColor: muted, callback: function (v) { return Math.abs(v); } }, gridLines: { color: grid, zeroLineColor: '#b9b7af' } }],
                    yAxes: [{ stacked: true, categoryPercentage: 0.8, barPercentage: 0.9, ticks: { fontColor: ink }, gridLines: { display: false } }]
                }
            }
        });

        // Residents per purok: columns, one green.
        var purok = <?php echo json_encode(['labels' => array_map('strval', array_keys($byPurok)), 'data' => array_values($byPurok)]); ?>;
        var cs = scale(Math.max.apply(null, purok.data));
        new Chart(document.getElementById('purokchart'), {
            type: 'bar',
            data: { labels: purok.labels, datasets: [{ label: 'Residents', data: purok.data, backgroundColor: green, hoverBackgroundColor: '#0a5c39', borderWidth: 0 }] },
            options: {
                maintainAspectRatio: false, endLabels: true, legend: { display: false },
                layout: { padding: { top: 18 } },
                tooltips: { callbacks: { label: function (item) { return plural(purok.data[item.index]); } } },
                scales: {
                    xAxes: [{ categoryPercentage: Math.min(0.6, 0.15 * purok.labels.length + 0.05), barPercentage: 0.9, ticks: { fontColor: ink }, gridLines: { display: false } }],
                    yAxes: [{ ticks: { beginAtZero: true, max: cs.top, stepSize: cs.step, fontColor: muted }, gridLines: { color: grid, zeroLineColor: '#b9b7af' } }]
                }
            }
        });

        // Employment: ranked bars, most first, one green.
        var work = <?php echo json_encode(['labels' => array_map('strval', array_keys($byWork)), 'data' => array_values($byWork)]); ?>;
        var ws = scale(Math.max.apply(null, work.data));
        new Chart(document.getElementById('workchart'), {
            type: 'horizontalBar',
            data: { labels: work.labels, datasets: [{ label: 'Residents', data: work.data, backgroundColor: green, hoverBackgroundColor: '#0a5c39', borderWidth: 0 }] },
            options: {
                maintainAspectRatio: false, endLabels: true, legend: { display: false },
                layout: { padding: { right: 24 } },
                tooltips: { callbacks: { label: function (item) { return plural(work.data[item.index]); } } },
                scales: {
                    xAxes: [{ ticks: { beginAtZero: true, max: ws.top, stepSize: ws.step, fontColor: muted }, gridLines: { color: grid, zeroLineColor: '#b9b7af' } }],
                    yAxes: [{ categoryPercentage: 0.75, barPercentage: 0.85, ticks: { fontColor: ink }, gridLines: { display: false } }]
                }
            }
        });
    })();
    </script>
</body>
</html>
