<?php  
    include('connections.php');
    $query ="SELECT COUNT(res_ID) AS total FROM resident_detail";  
    $result = mysqli_query($db, $query);  
    $row = mysqli_fetch_assoc( $result );
    $num_rows=$row['total'];


    $query11 = 0;
    $query111 = 0;
    $query1111111 = 0;
    $query1111 = 0;
    $query11111 = 0;
  
    // Solo parents and persons with disability among active, living residents (Residents > sectors).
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

    $query1 ="SELECT res_Bday FROM resident_detail";  
    $result1 = mysqli_query($db, $query1);  
    $today = date('Y-m-d');
        
    while ($row=mysqli_fetch_array($result1)){
        $dob = $row['res_Bday'];

        $diff = date_diff(date_create($dob), date_create($today));
        
        $age= $diff->format('%y');
        if($age==0){
            $query11++; 
        }
        elseif($age>=1 && $age<=12){ // 12-year-olds are children (were counted as senior citizens)
            $query1111111++; 
        }
        elseif($age>=13 && $age<=19){
            $query111++; 
        }
        elseif($age>=20 && $age<=59){
            $query1111++; 
        }
        else{
            $query11111++; 
        }
        
    }  
 ?>

<!DOCTYPE html>
<html lang="en">


<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Dashboard</title>

    <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <link href="../vendor/metisMenu/metisMenu.min.css" rel="stylesheet">

    <link href="../dist/css/sb-admin-2.css" rel="stylesheet">

    <link href="../vendor/morrisjs/morris.css" rel="stylesheet">

    <link href="../vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <script src="../../../assets/vendor/chartjs/2.5.0/Chart.min.js"></script>
    <style>
        /* Solid colours like the other panels, ones not used elsewhere on this page:
           teal for solo parents, violet for persons with disability (white text, AA). */
        .panel-solo { border-color: #0e7c86; }
        .panel-solo > .panel-heading { background-color: #0e7c86; border-color: #0e7c86; color: #fff; }
        .panel-pwd { border-color: #6a3fb5; }
        .panel-pwd > .panel-heading { background-color: #6a3fb5; border-color: #6a3fb5; color: #fff; }
    </style>

</head>

<body>

    <div class="row">
        <div class="col-lg-12">
            <center>
                <h3 class="page-header">Resident Profiling Dashboard</h3>
            </center>
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->
    <div class="row">
        <div class="col-md-4">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <div class="row">
                        <div class="col-xs-3">

                        </div>
                        <div class="col-xs-9 text-right">
                            <div class="huge"><?php echo $num_rows; ?></div>
                            <div>Total Residents</div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
        <div class="col-md-4">
            <div class="panel panel-primary">
                <div class="panel-heading">
                    <div class="row">
                        <div class="col-xs-3">

                        </div>
                        <div class="col-xs-9 text-right">
                            <div class="huge"><?php echo $query11; ?></div>
                            <div>Infants</div>
                        </div>
                    </div>
                </div>

            </div>

        </div>


        <div class="col-md-4">
            <div class="panel panel-red">
                <div class="panel-heading">
                    <div class="row">
                        <div class="col-xs-3">
                        </div>
                        <div class="col-xs-9 text-right">
                            <div class="huge"><?php echo $query1111111; ?></div>
                            <div>Children</div>
                        </div>
                    </div>
                </div>

            </div>


        </div>



        <div class=" col-md-4">
            <div class="panel panel-yellow">
                <div class="panel-heading">
                    <div class="row">
                        <div class="col-xs-3">

                        </div>
                        <div class="col-xs-9 text-right">
                            <div class="huge"><?php echo $query111; ?></div>
                            <div>Teens</div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <div class="col-md-4">
            <div class="panel panel-green">
                <div class="panel-heading">
                    <div class="row">
                        <div class="col-xs-3">

                        </div>
                        <div class="col-xs-9 text-right">
                            <div class="huge"><?php echo $query1111; ?></div>
                            <div>Adult</div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <div class="col-md-4">
            <div class="panel panel-danger">
                <div class="panel-heading">
                    <div class="row">
                        <div class="col-xs-3">

                        </div>
                        <div class="col-xs-9 text-right">
                            <div class="huge"><?php echo $query11111; ?></div>
                            <div>Senior Citizen</div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <div class="col-md-6">
            <div class="panel panel-solo">
                <div class="panel-heading">
                    <div class="row">
                        <div class="col-xs-3"></div>
                        <div class="col-xs-9 text-right">
                            <div class="huge" id="soloParents"><?php echo $soloParents; ?></div>
                            <div>Solo Parents</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="panel panel-pwd">
                <div class="panel-heading">
                    <div class="row">
                        <div class="col-xs-3"></div>
                        <div class="col-xs-9 text-right">
                            <div class="huge" id="pwds"><?php echo $pwds; ?></div>
                            <div>Persons with Disability</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>



    </div>

    <div>


        <div style="max-width: 720px; margin: 24px auto;">
            <canvas id="piechart" aria-label="Resident Population Graph" role="img"></canvas>
        </div>
        <script type="text/javascript">
        // Was Google Charts (needs internet); bundled Chart.js draws the same data offline.
        new Chart(document.getElementById('piechart'), {
            type: 'pie',
            data: {
                labels: ['Infant', 'Children', 'Teens', 'Adult', 'Senior Citizen'],
                datasets: [{
                    data: [<?php echo (int) $query11; ?>, <?php echo (int) $query1111111; ?>, <?php echo (int) $query111; ?>, <?php echo (int) $query1111; ?>, <?php echo (int) $query11111; ?>],
                    backgroundColor: ['#14aa6c', '#3b82f6', '#f59e0b', '#0e3b2c', '#c0392b']
                }]
            },
            options: {
                title: { display: true, text: 'Resident Population Graph' },
                legend: { position: 'right' }
            }
        });
        </script>
        <div style="max-width: 720px; margin: 24px auto;">
            <canvas id="sectorchart" aria-label="Residents in vulnerable sectors" role="img"></canvas>
        </div>
        <script type="text/javascript">
        // Sectors overlap with each other and with the age groups, so they get their own bar
        // chart instead of slices in the population pie (a pie must add up to everyone).
        new Chart(document.getElementById('sectorchart'), {
            type: 'bar',
            data: {
                labels: ['Solo Parents', 'Persons with Disability', 'Senior Citizens'],
                datasets: [{
                    label: 'Residents',
                    data: [<?php echo (int) $soloParents; ?>, <?php echo (int) $pwds; ?>, <?php echo (int) $query11111; ?>],
                    backgroundColor: ['#0e7c86', '#6a3fb5', '#c0392b']
                }]
            },
            options: {
                title: { display: true, text: 'Residents in Vulnerable Sectors' },
                legend: { display: false },
                // Whole people only: step by 1 for small counts, wider steps for big ones.
                scales: { yAxes: [{ ticks: { beginAtZero: true, stepSize: <?php echo max(1, (int) ceil(max($soloParents, $pwds, $query11111) / 8)); ?> } }] }
            }
        });
        </script>



    </div>
    <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="../vendor/metisMenu/metisMenu.min.js"></script>
    <script src="../vendor/raphael/raphael.min.js"></script>
    <script src="../vendor/morrisjs/morris.min.js"></script>
    <script src="../dist/js/sb-admin-2.js"></script>

</body>

</html>