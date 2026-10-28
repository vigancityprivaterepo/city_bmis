<?php

 
require('db.php');
?>
<?php


$status = "";
if(isset($_POST['new']) && $_POST['new']==1)
{
$item = trim($_POST['item'] ?? '');
$description = trim($_POST['description'] ?? '');
$ucost = $_POST['ucost'] ?? '';
$quantity = $_POST['quantity'] ?? '';
$unit = trim($_POST['unit'] ?? '');
$total = $_POST['total'] ?? '';

if ($item === '' || $description === '' || $unit === '') {
	$status = "Item, description and unit are required.";
} elseif (!is_numeric($ucost) || !ctype_digit((string) $quantity) || !is_numeric($total)) {
	$status = "Unit cost and total must be numbers; quantity must be a whole number.";
} else {
	$stmt = mysqli_prepare($db, "INSERT INTO annual_procurement (`item`,`description`,`ucost`,`quantity`,`unit`,`total`) VALUES (?,?,?,?,?,?)");
	mysqli_stmt_bind_param($stmt, 'ssdisd', $item, $description, $ucost, $quantity, $unit, $total);
	if (mysqli_stmt_execute($stmt)) {
		$status = "New Record Inserted Successfully.</br></br><a href='AnnualProcurementPlan.php'>View Inserted Record</a>";
	} else {
		error_log('insert_procurement: ' . mysqli_stmt_error($stmt));
		$status = "Could not save the record. Please try again.";
	}
}
}

?>
<!DOCTYPE html>
<html>
<head>
<link href="css/design.css" rel="stylesheet" type="text/css">	
</head>
<body>
<div class="label">
</div>
						<body>
<div class="navbar" style="background-color: #e94b3c;">
<a href="view.php">HOME</a>
    <div class="dropdown">
      <button class="dropbtn">Insert New Record
        <i class="fa fa-caret-down"></i>
      </button>
      <div class="dropdown-content">
        <a href="insert_annual.php">Add new Annual Fund</a>
         <a href="insert_youth.php">Add new Annual Youth</a>
        <a href="insert_procurement.php">Add new Procurement</a> 
    </div>
      </div>
  <div class="dropdown">
      <button class="dropbtn">Edit Record
        <i class="fa fa-caret-down"></i>
      </button>
      <div class="dropdown-content">
        
      <a href="viewbrgy.php"> All Project</a> 
      <a href="viewsk.php">Youth Plan</a> 
        <a href="view_procurement.php"> Procurement Plan</a>   
  </div>
        </div>
        <div class="dropdown">
      <button class="dropbtn">View Record
        <i class="fa fa-caret-down"></i>
      </button>
      <div class="dropdown-content">
      <a href="view.php"> Annual Barangay Funds</a>
      <a href="viewbdf.php">Barangay Funds</a>    
      <a href="viewbdrrmc.php">BDRRMC Funds</a>   
      <a href="viewBCPC.php">BCPC Funds</a>   
      <a href="viewsenior.php">SCPD Funds</a> 
      <a href="view_sk.php">SK Funds</a>
       <a href="viewsk2.php">Youth Funds</a>
        </div>
        </div>
        </div>
             
					

<section class="down">
		<div class="banner">
		Add Annual Procurement Plan
		</div>
    <center>
		<form method="POST">
			
<form method="POST">
<p style="color:#FF0000;"><?php echo $status; ?></p>


<form name="form" method="post" action=""> 
<input type="hidden" name="new" value="1" />

<p>Item<br><input type="text" name="item" placeholder="Enter Here" required size="50"/>
</p>

<p>Description<br> <input type="text" name="description" placeholder="Enter Here" required size="50"/>
</p>
<p>Unit<br> <input type="text" name="unit" placeholder="Enter Here" required size="50"/>
</p>

<p>Unit Cost<br><input type="text" name="ucost" placeholder="Enter Here" required size="50"/>
</p>

<p>Quantity<br><input type="text" name="quantity" placeholder="Enter Here" required size="50"/>
</p>
<p>Total Cost<br><input type="text" name="total" placeholder="Enter Here" required size="50"/>
</p>

	<p> <input name="submit" type="submit" value="Submit" />
<a href="view_procurement.php">Cancel</a>
</p>
		</form>
	</section>
</body>

</html>