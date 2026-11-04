<?php
// Resident Profiling dashboard: the coloured count panels, then one bar chart per
// breakdown (age group, sex, civil status, employment, purok, vulnerable sectors).
// Everything counts active, living residents, the same people as the Residents list.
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

// Age groups. A missing birthday is its own group (it used to count as an infant).
$ageGroups = ['Infant (under 1)' => 0, 'Children (1-12)' => 0, 'Teens (13-19)' => 0, 'Adult (20-59)' => 0, 'Senior Citizen (60+)' => 0];
$noBirthday = 0;
$today = new DateTime('today');
foreach ($residents as $r) {
    $bday = ($r['res_Bday'] && $r['res_Bday'] > '1000-01-01') ? date_create($r['res_Bday']) : false;
    if (!$bday) {
        $noBirthday++;
        continue;
    }
    $age = $bday->diff($today)->y;
    $key = $age < 1 ? 'Infant (under 1)' : ($age <= 12 ? 'Children (1-12)' : ($age <= 19 ? 'Teens (13-19)' : ($age <= 59 ? 'Adult (20-59)' : 'Senior Citizen (60+)')));
    $ageGroups[$key]++;
}
if ($noBirthday) {
    $ageGroups['Birthday not recorded'] = $noBirthday;
}
[$infants, $children, $teens, $adults, $seniors] = array_values(array_slice($ageGroups, 0, 5));

// Counts per value of one field, largest first; blanks become "Not recorded".
$tally = function ($field) use ($residents) {
    $out = [];
    foreach ($residents as $r) {
        $v = trim((string) $r[$field]);
        $v = $v === '' ? 'Not recorded' : $v;
        $out[$v] = ($out[$v] ?? 0) + 1;
    }
    arsort($out);
    if (isset($out['Not recorded'])) { // keep "Not recorded" last
        $n = $out['Not recorded'];
        unset($out['Not recorded']);
        $out['Not recorded'] = $n;
    }
    return $out;
};
$bySex = $tally('gender_Name');
$byCivil = $tally('marital_Name');
$byWork = $tally('occuStat_Name');
$byPurok = $tally('purok_Name');
ksort($byPurok, SORT_NATURAL); // Purok 1, 2, 3 … in order
if (isset($byPurok['Not recorded'])) {
    $n = $byPurok['Not recorded'];
    unset($byPurok['Not recorded']);
    $byPurok['Not recorded'] = $n;
}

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
$bySector = ['Senior Citizens' => $seniors, 'Persons with Disability' => $pwds, 'Solo Parents' => $soloParents];

$charts = [
    ['agechart', 'Residents by Age Group', $ageGroups],
    ['sexchart', 'Residents by Sex', $bySex],
    ['civilchart', 'Residents by Civil Status', $byCivil],
    ['workchart', 'Residents by Employment', $byWork],
    ['purokchart', 'Residents per Purok', $byPurok],
    ['sectorchart', 'Residents in Vulnerable Sectors', $bySector],
];
$e = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
$panel = function ($tone, $value, $label, $id = '') use ($e) {
    return '<div class="panel ' . $tone . '"><div class="panel-heading"><div class="row"><div class="col-xs-3"></div><div class="col-xs-9 text-right">'
        . '<div class="huge"' . ($id ? ' id="' . $id . '"' : '') . '>' . (int) $value . '</div><div>' . $e($label) . '</div></div></div></div></div>';
};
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
        /* Equal-height rows: a short chart no longer leaves a gap under it. */
        .chart-row { display: flex; flex-wrap: wrap; }
        .chart-row > [class*="col-"] { display: flex; }
        .chart-row .chart-panel { flex: 1; }
        .chart-panel { background: #fff; border: 1px solid #e3e1da; border-radius: 6px; padding: 14px 16px 10px; margin-bottom: 24px; }
        .chart-panel h4 { margin: 0 0 10px; font-size: 15px; font-weight: 600; color: #0e3b2c; }
        .chart-box { position: relative; }
        .chart-empty { color: #6b7280; padding: 24px 0; text-align: center; }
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

    <div class="row chart-row">
<?php foreach ($charts as [$id, $title, $data]) { ?>
        <div class="col-md-6">
            <div class="chart-panel">
                <h4 id="<?php echo $id; ?>-title"><?php echo $e($title); ?></h4>
<?php if ($total === 0) { ?>
                <div class="chart-empty">No residents yet.</div>
<?php } else { ?>
                <div class="chart-box" style="height: <?php echo 40 + 34 * count($data); ?>px;">
                    <canvas id="<?php echo $id; ?>" role="img" aria-labelledby="<?php echo $id; ?>-title"></canvas>
                </div>
<?php } ?>
                <table class="sr-only">
                    <caption><?php echo $e($title); ?></caption>
                    <tr><th scope="col">Group</th><th scope="col">Residents</th></tr>
<?php foreach ($data as $label => $n) { ?>
                    <tr><td><?php echo $e($label); ?></td><td><?php echo (int) $n; ?></td></tr>
<?php } ?>
                </table>
            </div>
        </div>
<?php } ?>
    </div>

    <script>
    (function () {
        if (!window.Chart) { return; }
        var ink = '#1f2937', muted = '#6b7280', bar = '#0f7a4c', total = <?php echo (int) $total; ?>;
        // The number at the end of each bar, so every value is readable without hovering.
        Chart.plugins.register({
            afterDatasetsDraw: function (chart) {
                var ctx = chart.chart.ctx;
                ctx.save();
                ctx.fillStyle = ink;
                ctx.font = '600 12px Bahnschrift, "Segoe UI", sans-serif';
                ctx.textBaseline = 'middle';
                chart.getDatasetMeta(0).data.forEach(function (el, i) {
                    var v = chart.data.datasets[0].data[i];
                    ctx.fillText(v, el._model.x + 6, el._model.y);
                });
                ctx.restore();
            }
        });
        var charts = <?php echo json_encode(array_map(function ($c) { return ['id' => $c[0], 'labels' => array_map('strval', array_keys($c[2])), 'data' => array_values($c[2])]; }, $charts)); ?>;
        charts.forEach(function (c) {
            var canvas = document.getElementById(c.id);
            if (!canvas) { return; }
            // Whole people on a round scale: 1, 2 or 5 per gridline, with room for the end label.
            var max = Math.max.apply(null, c.data.concat([1]));
            var step = [1, 2, 5, 10, 20, 50, 100, 200, 500].filter(function (s) { return max / s <= 6; })[0] || Math.ceil(max / 6);
            var top = Math.ceil(max / step) * step;
            if (top === max) { top += step; }
            new Chart(canvas, {
                type: 'horizontalBar',
                data: { labels: c.labels, datasets: [{ label: 'Residents', data: c.data, backgroundColor: bar, hoverBackgroundColor: '#0a5c39', borderWidth: 0 }] },
                options: {
                    maintainAspectRatio: false,
                    legend: { display: false },
                    layout: { padding: { right: 28 } },
                    tooltips: {
                        callbacks: {
                            label: function (item) {
                                var n = c.data[item.index];
                                return n + (n === 1 ? ' resident' : ' residents') + (total ? ' (' + Math.round(n * 100 / total) + '%)' : '');
                            }
                        }
                    },
                    scales: {
                        xAxes: [{ ticks: { beginAtZero: true, max: top, stepSize: step, fontColor: muted }, gridLines: { color: '#eeede8', zeroLineColor: '#d8d6cf' } }],
                        yAxes: [{ categoryPercentage: 0.75, barPercentage: 0.85, ticks: { fontColor: ink }, gridLines: { display: false } }]
                    }
                }
            });
        });
    })();
    </script>
</body>
</html>
