<html>

<head>
    <meta charset="utf-8" />
    <title>REPORT MODULE</title>
    <link rel="stylesheet" href="css/firstview.css" type="text/css" />
    <style>
    .btn {
        border-radius: 8px;
        background-color: #4CAF50;
        /* Green */
        border: none;
        color: white;
        padding: 4px 10px;
        text-align: center;
        text-decoration: none;
        display: inline-block;
        font-size: 16px;
        margin: 0px;
        -webkit-transition-duration: 0.4s;
        /* Safari */
        transition-duration: 0.4s;
        cursor: pointer;

    }


    .btn-success:hover {
        background-color: #008CBA;
        color: white;
    }
    </style>
</head>


<body>
    <a href="viewreport.php"><button class='btn btn-success'> back </button>
        <center>
    </a>
    <h1>UPLOAD FILE</h1>
    </center>
    <br><br>


    <?php
        session_start();
        $id=$_GET['id'];
        $pID= $_SESSION['position_ID'];
        require_once __DIR__ . '/../config.php';
        $dbh = new PDO("mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
        if(isset($_POST['btn'])){
            $title = $_POST['title'];
            $name = $_FILES['myfile']['name'];
            $type = $_FILES['myfile']['type'];
            $data = bmis_upload_contents('myfile');
            $stmt = $dbh->prepare("insert into `report_data` ( `position_ID`, `report_ID`, `reportdata_date`, `Title`, `reportdata_type`,`reportdata_use`) values(?, ?, NOW(), ?, ?, ?)");
            $stmt->bindValue(1, (int) $pID, PDO::PARAM_INT);
            $stmt->bindValue(2, (int) $id, PDO::PARAM_INT);
            $stmt->bindValue(3, $title);
            $stmt->bindParam(4,$type);
            $stmt->bindParam(5,$data, PDO::PARAM_LOB);
            $stmt->execute();
          echo "<script type='text/javascript'> alert('Successful'); </script>";
            header("location: view.php?id=" . (int) $id);
        }
?>
    <center>
        <form method="post" enctype="multipart/form-data">
            <input type="file" name="myfile" />
            <input type="text" name="title" placeholder="Input filename" required />
            <button name="btn"> IMPORT </button>
        </form>
    </center>






</body>

</html>