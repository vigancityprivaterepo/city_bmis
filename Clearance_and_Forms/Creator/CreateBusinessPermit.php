<?php
  $ctc = $_GET['ctc'];
  $or = $_GET['or'];
  $busid = $_GET['res_ID'];
  // The applicant's businesses already in the Business Registry, offered as they type.
  include_once '../connection.php';
  $knownBusinesses = [];
  try {
    $st = $db->prepare("SELECT name, address FROM biz_business WHERE owner_res_ID = ? ORDER BY status = 'Active' DESC, name");
    $rid = (int) $busid;
    $st->bind_param('i', $rid);
    $st->execute();
    $knownBusinesses = $st->get_result()->fetch_all(MYSQLI_ASSOC);
  } catch (Throwable $e) {
    $knownBusinesses = [];
  }
?>

<!DOCTYPE>
<html>
  <head>
    <meta charset="utf-8">
    <title>Create Business Permit</title>
    <link rel="stylesheet" type="text/css" href="../stylesheet.css">
    <link rel="stylesheet" type="text/css" href="../bootstrap.css">
    <script src="../js/jquery-2.1.3.js">
    </script>

  </head>

  <body>
    <div class="wrapper">
      
      <section class="sec1">
        <div class="qwe">
          <div class="input-container">
            <form action="../Clearances/BusinessPermit.php" method="POST">
              <input type="hidden" name="purpose" value="<?php echo (int) ($_GET['purpose'] ?? 0); ?>">

              <div class = "perBox">
                  <div class="titele center borderNow">
                    Business Details
                  </div>
                  <div class="left">
                    <label for="busid">Applicant ID:</label>
                    <input type="text" name="busid" id="busid" readonly="readonly"/><br><br>
                  </div>
                  <div class="right">
                    <label for="businessName">:</label>
                    <input type="text" name="businessName" id="businessName" placeholder="Input Business Name" list="knownBusinesses" autocomplete="off" />
                    <datalist id="knownBusinesses"><?php foreach ($knownBusinesses as $kb) { ?><option value="<?php echo htmlspecialchars($kb['name'], ENT_QUOTES, 'UTF-8'); ?>" data-address="<?php echo htmlspecialchars($kb['address'], ENT_QUOTES, 'UTF-8'); ?>"></option><?php } ?></datalist><br><br>
                  </div>
              </div>
              <div class = "perBox margint100">
                  <div class="titele center borderNow">
                    Business Address
                  </div>
                  <div class="left">
                    <label for="first">House No : </label>
                    <input type="text" name="houseNo" id="houseNo" placeholder="Input House Number"/><br><br>

                  </div>
                  <div class="right">
                    <label for="first">Street : </label>
                    <input type="text" name="street" id="street" placeholder="Input Street"/><br><br>
                  </div>
              </div>
              <div class = "perBox margint100">
                  <div class="titele center borderNow">
                    Application Reference
                  </div>
                  <div class="left">
                    <label for="first">CTC No.:</label>
                    <input type="text" name="ctcNo" id="ctcNo" readonly="readonly"/><br><br>

                  </div>
                  <div class="right">
                    <label for="first">O.R No:</label>
                    <input type="text" name="orNo" id="orNo" readonly="readonly"/><br><br>
                  </div>
              </div>
              <center>
              <div class="btn paddingT150">
                
                <button class="btn btn-success" type="submit">Submit</button>
                
              </div>
              </center>
            </form>
          </div>
        </div>
      </section>

      <section class="content">

      </section>
    </div>
    <script>
      document.getElementById("ctcNo").value = <?php echo json_encode((string) $ctc); ?>;
      document.getElementById("orNo").value = <?php echo json_encode((string) $or); ?>;
      document.getElementById("busid").value = <?php echo json_encode((string) $busid); ?>;
    </script>
      <script>
    // Picking a registered business fills its address (house number and street together).
    document.getElementById('businessName').addEventListener('change', function () {
      var v = this.value;
      Array.prototype.forEach.call(document.querySelectorAll('#knownBusinesses option'), function (o) {
        if (o.value === v && o.dataset.address) {
          document.getElementById('houseNo').value = '';
          document.getElementById('street').value = o.dataset.address;
        }
      });
    });
    </script>
</body>


</html>
