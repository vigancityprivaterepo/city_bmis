<?php
session_start();
 
include('connections.php');
require_once __DIR__ . '/sectors.php';
require_once __DIR__ . '/../layout/app.php';
require_once __DIR__ . '/resident_links.php';
$isSecretary = ($_SESSION['position'] ?? '') === 'Barangay Secretary';
// Removed residents (Status Not Active): the Secretary can restore them or, if nothing
// points to them, delete them for good (remove.php).
$showRemoved = $isSecretary && ($_GET['show'] ?? '') === 'removed';
$flash = app_take_flash();
 
$query ="SELECT * FROM resident_detail ORDER BY res_ID DESC";  
$result = mysqli_query($db, $query);  
 
 
$largestNumber= $rid= "";
                           $rowSQL = mysqli_query($db, "SELECT MAX( res_ID ) AS max FROM `resident_detail`;" );
                                  $row = mysqli_fetch_array( $rowSQL );
                                  $largestNumber = $row['max'];
                                    $rid= $largestNumber+1;
 
 
$largestocc= $oid= "";
                           $rowSQL = mysqli_query($db, "SELECT MAX( occupation_ID ) AS max FROM `ref_occupation`;" );
                                  $row = mysqli_fetch_array( $rowSQL );
                                  $largestocc = $row['max'];
                                    $oid= $largestocc+1;
                              
 
$largest_address= $aid= "";
                           $rowSQL = mysqli_query($db, "SELECT MAX( address_ID ) AS max FROM `resident_address`;" );
                                  $row = mysqli_fetch_array( $rowSQL );
                                  $largest_address= $row['max'];
                                    $aid= $largest_address+1;
                                 
 
$largest_contact= $cid= "";
                           $rowSQL = mysqli_query($db, "SELECT MAX( contact_ID ) AS max FROM `resident_contact`;" );
                                  $row = mysqli_fetch_array( $rowSQL );
                                  $largest_contact= $row['max'];
                                    $cid= $largest_contact+1;
                                 
 
$res_fname = $res_mname = $res_lname = $res_suffix = $res_gender = $res_bdate = $res_bdate = $res_civilstatus= $res_contactnum =$res_id = $res_contacttype = $res_religion = $res_occupationstatus= $res_occupation =$res_height= $res_weight= $res_citizenship=  $res_houseno=   $res_purokno= $res_region= $res_address= $res_brgy="" ;

 $res_building= $res_lot= $res_block= $res_phase=$res_street =$res_subd= "";

 $res_unit=  "0";     

$isuffix= $igender= $icstatus = $ictype= $irel= $ioccst= $iocc= $iciti= $ipurok=$iadd= $ibrgy="" ;



  if ($_SERVER["REQUEST_METHOD"]== "POST"){
$res_fname=$_POST["res_fname"];
        }
        

 if ($_SERVER["REQUEST_METHOD"]== "POST"){
$res_mname=$_POST["res_mname"];
        }
        

 if ($_SERVER["REQUEST_METHOD"]== "POST"){
$res_lname=$_POST["res_lname"];
        }


 if ($_SERVER["REQUEST_METHOD"]== "POST"){
     $isuffix=$_POST["res_suffix"];
       }

        if ($_SERVER["REQUEST_METHOD"]== "POST"){
             $suffix= "";
                        $rows = mysqli_query($db, "SELECT suffix_ID  FROM `ref_suffixname` where suffix = '$isuffix';" );
                                  $row = mysqli_fetch_array( $rows );
                                  $suffix = $row['suffix_ID'];
             $res_suffix=$suffix;
        }





if ($_SERVER["REQUEST_METHOD"]== "POST"){
     $igender=$_POST["res_gender"];
       }

        if ($_SERVER["REQUEST_METHOD"]== "POST"){
             $gender= "";
                        $rows = mysqli_query($db, "SELECT gender_ID  FROM `ref_gender` where gender_Name = '$igender';" );
                                  $row = mysqli_fetch_array( $rows );
                                  $gender = $row['gender_ID'];
             $res_gender=$gender;
        }


 if ($_SERVER["REQUEST_METHOD"]== "POST"){
$res_bdate=$_POST["res_bdate"];
        }
 

if ($_SERVER["REQUEST_METHOD"]== "POST"){
     $icstatus=$_POST["res_civilstatus"];
       }

        if ($_SERVER["REQUEST_METHOD"]== "POST"){
             $cstatus= "";
                        $rows = mysqli_query($db, "SELECT marital_ID  FROM `ref_marital_status` where marital_Name = '$icstatus';" );
                                  $row = mysqli_fetch_array( $rows );
                                  $cstatus = $row['marital_ID'];
             $res_civilstatus=$cstatus;
        }



 if ($_SERVER["REQUEST_METHOD"]== "POST"){
$res_contactnum=$_POST["res_contactnum"];
        }

if ($_SERVER["REQUEST_METHOD"]== "POST"){
     $ictype=$_POST["res_contacttype"];
       }

        if ($_SERVER["REQUEST_METHOD"]== "POST"){
             $ctype= "";
                        $rows = mysqli_query($db, "SELECT contactType_ID  FROM `ref_contact` where contactType_Name = '$ictype';" );
                                  $row = mysqli_fetch_array( $rows );
                                  $ctype = $row['contactType_ID'];
             $res_contacttype=$ctype;
        }


 
if ($_SERVER["REQUEST_METHOD"]== "POST"){
     $irel=$_POST["res_religion"];
       }

        if ($_SERVER["REQUEST_METHOD"]== "POST"){
             $relig= "";
                        $rows = mysqli_query($db, "SELECT religion_ID  FROM `ref_religion` where religion_name = '$irel';" );
                                  $row = mysqli_fetch_array( $rows );
                                  $relig = $row['religion_ID'];
             $res_religion= $relig;
        }


if ($_SERVER["REQUEST_METHOD"]== "POST"){
     $ioccst=$_POST["res_occupationstatus"];
       }

        if ($_SERVER["REQUEST_METHOD"]== "POST"){
             $occst= "";
                        $rows = mysqli_query($db, "SELECT occuStat_ID  FROM `ref_occupation_status` where occuStat_Name = '$ioccst';" );
                                  $row = mysqli_fetch_array( $rows );
                                  $occst = $row['occuStat_ID'];
             $res_occupationstatus=$occst;
        }


if ($_SERVER["REQUEST_METHOD"]== "POST"){
     $iocc=$_POST["res_occupation"];
       }

        if ($_SERVER["REQUEST_METHOD"]== "POST"){
            
          
            $res_occupation=$oid;
            
           
                        $rows = mysqli_query($db, "SELECT occupation_ID  FROM `ref_occupation` where occupation_Name = '$iocc';" );
                                  $row = mysqli_fetch_array( $rows );
                                  $occ = $row['occupation_ID'];
            
             $res_occupation=$occ;
        }


 if ($_SERVER["REQUEST_METHOD"]== "POST"){
$res_height=$_POST["res_height"];
        }

 if ($_SERVER["REQUEST_METHOD"]== "POST"){
$res_weight=$_POST["res_weight"];
        }


if ($_SERVER["REQUEST_METHOD"]== "POST"){
     $iciti=$_POST["res_citizenship"];
       }

        if ($_SERVER["REQUEST_METHOD"]== "POST"){
             $citi= "";
                        $rows = mysqli_query($db, "SELECT country_ID  FROM `ref_country` where country_citizenship = '$iciti';" );
                                  $row = mysqli_fetch_array( $rows );
                                  $citi= $row['country_ID'];
             $res_citizenship= $citi;
        }


  if ($_SERVER["REQUEST_METHOD"]== "POST"){
$res_unit=$_POST["res_unit"];
        }
        


if ($_SERVER["REQUEST_METHOD"]== "POST"){
$res_building=$_POST["res_building"];
        }
        

 if ($_SERVER["REQUEST_METHOD"]== "POST"){
$res_lot=$_POST["res_lot"];
        }
        

 if ($_SERVER["REQUEST_METHOD"]== "POST"){
$res_block=$_POST["res_block"];
        }


 if ($_SERVER["REQUEST_METHOD"]== "POST"){
$res_phase=$_POST["res_phase"];
        }
    
if ($_SERVER["REQUEST_METHOD"]== "POST"){
$res_houseno=$_POST["res_houseno"];
        } 


if ($_SERVER["REQUEST_METHOD"]== "POST"){
$res_street=$_POST["res_street"];
        }
        

 if ($_SERVER["REQUEST_METHOD"]== "POST"){
$res_subd=$_POST["res_subd"];
        }

if ($_SERVER["REQUEST_METHOD"]== "POST"){
$res_trabaho=$_POST["res_trabaho"];
        }


if ($_SERVER["REQUEST_METHOD"]== "POST"){
     $ipurok=$_POST["res_purokno"];
       }

        if ($_SERVER["REQUEST_METHOD"]== "POST"){
             $purok= "";
             $region= "";
                        $rows = mysqli_query($db, "SELECT purok_ID,region_Code  FROM `ref_purok` where purok_Name = '$ipurok';" );
                                  $row = mysqli_fetch_array( $rows );
                                  $purok = $row['purok_ID'];
                                  $region = $row['region_Code'];
            
             $res_purokno=$purok;
            
             $res_region=$region;
        }



if ($_SERVER["REQUEST_METHOD"]== "POST"){
     $iadd=$_POST["res_address"];
       }

        if ($_SERVER["REQUEST_METHOD"]== "POST"){
             $address= "";
                        $rows = mysqli_query($db, "SELECT addressType_ID  FROM `ref_address` where addressType_Name = '$iadd';" );
                                  $row = mysqli_fetch_array( $rows );
                                  $address= $row['addressType_ID'];
             $res_address= $address;
        }





if ($_SERVER["REQUEST_METHOD"]== "POST"){
 $file = addslashes(bmis_upload_contents('image'));
}
?>

<?php
  

       
   
 
If($rid && $res_fname  && $res_lname  && $res_gender && $res_bdate && $res_civilstatus  && $res_religion  && $res_citizenship){
  
    
     if($res_trabaho){
         $res_occupation=$oid;
          $query=mysqli_query($db,"INSERT INTO ref_occupation(occupation_Name,occupation_ID) VALUES('$res_trabaho','$oid') ");
     }
    
        $query=mysqli_query($db,"INSERT INTO resident_detail(res_ID,res_Img, 
res_fName, res_mName,res_lName,suffix_ID, gender_ID, res_Bday, marital_ID,religion_ID,res_Height,res_Weight, occuStat_ID,occupation_ID,country_ID,Status) VALUES('$rid','$file','$res_fname','$res_mname','$res_lname','$res_suffix','$res_gender','$res_bdate','$res_civilstatus','$res_religion','$res_height', '$res_weight','$res_occupationstatus','$res_occupation','$res_citizenship','Active') ");
    if (!$query) {
        error_log('resident.php insert failed: ' . mysqli_error($db));
        echo "<script type='text/javascript'>alert('Could not save the resident. Please check the details and try again.'); history.back();</script>";
        exit;
    }
    sectors_save($db, $rid);
    echo "<script type='text/javascript'>alert('submitted successfully!')</script>";
    
    
        if ($rid  && $res_citizenship){
             $query=mysqli_query($db,"INSERT INTO resident_contact(contact_ID,contact_telnum,res_ID,contactType_ID,country_ID) VALUES('$cid','$res_contactnum','$rid','$res_contacttype','$res_citizenship') ");
            
        }
    
          if ( $rid && $res_houseno && $res_purokno && $res_address){
             $query=mysqli_query($db,"INSERT INTO resident_address(address_ID,address_Unit_Room_Floor_num,res_ID,address_BuildingName,address_Lot_No,address_Block_No,address_Phase_No,address_House_No,address_Street_Name,address_Subdivision,country_ID,purok_ID,region_ID,addressType_ID) VALUES('$aid','$res_unit','$rid','$res_building',' $res_lot',' $res_block','$res_phase','$res_houseno','$res_street','$res_subd','$res_citizenship','$res_purokno','$res_region','$res_address') ");
            
        }
         
        
    header('Location: profile.php');
       
    }



?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Residents</title>

    <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../assets/css/bmis-theme.css?v=<?php echo filemtime(__DIR__ . "/../assets/css/bmis-theme.css"); ?>" rel="stylesheet">
    <script src="../assets/vendor/jquery/jquery-3.3.1.min.js"></script>
    <script src="../assets/js/bmis-list.js?v=<?php echo filemtime(__DIR__ . "/../assets/js/bmis-list.js"); ?>" defer></script>
      </head>
  <body>
<?php
require_once __DIR__ . '/../layout/nav.php';
$canIssueClearance = in_array('clearance', bmis_role_module_keys($_SESSION['position'] ?? '', $_SESSION['committee'] ?? ''), true);
?>
<div class="bmis-page-actions"><span class="dropdown">
      <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="bi bi-download" aria-hidden="true"></i> Excel lists</button>
      <form class="dropdown-menu dropdown-menu-end p-1" method="post" action="resident-export.php" target="_blank">
        <button class="dropdown-item" type="submit" name="resident">All residents (Excel)</button>
        <button class="dropdown-item" type="submit" name="male">Male (Excel)</button>
        <button class="dropdown-item" type="submit" name="female">Female (Excel)</button>
        <button class="dropdown-item" type="submit" name="Infant">Infants (Excel)</button>
        <button class="dropdown-item" type="submit" name="Minor">Minors (Excel)</button>
        <button class="dropdown-item" type="submit" name="Teen">Teens (Excel)</button>
        <button class="dropdown-item" type="submit" name="Adult">Adults (Excel)</button>
        <button class="dropdown-item" type="submit" name="Senior">Senior citizens (Excel)</button>
        <button class="dropdown-item" type="submit" name="sector" value="Solo parent" formaction="sector-export.php">Solo parents (Excel)</button>
        <button class="dropdown-item" type="submit" name="sector" value="PWD" formaction="sector-export.php">Persons with disability (Excel)</button>
        <button class="dropdown-item" type="submit" name="employed">Employed (Excel)</button>
        <button class="dropdown-item" type="submit" name="unemployed">Unemployed (Excel)</button>
        <button class="dropdown-item" type="submit" name="death">Deceased (Excel)</button>
      </form>
    </span><a class="btn btn-outline-primary" href="households.php"><i class="bi bi-house-door" aria-hidden="true"></i> Households</a><?php if ($isSecretary) { ?><a class="btn btn-outline-primary" href="<?php echo $showRemoved ? 'resident.php' : 'resident.php?show=removed'; ?>"><i class="bi bi-<?php echo $showRemoved ? 'people' : 'archive'; ?>" aria-hidden="true"></i> <?php echo $showRemoved ? 'Residents list' : 'Removed residents'; ?></a><button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal"><i class="bi bi-plus-lg" aria-hidden="true"></i> Add resident</button><?php } ?></div>

<!-- Modal -->
<div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title h5" id="myModalLabel">New resident</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
 
      <form method ="POST" enctype="multipart/form-data" action="<?php htmlspecialchars("PHP_SELF");?>" >
<?php
// Options for a select, straight from a reference table (same queries as before).
$options = function ($sql, $column) use ($db) {
  $res = mysqli_query($db, $sql);
  while ($row = mysqli_fetch_array($res)) {
    echo '<option>' . htmlspecialchars((string) $row[$column], ENT_QUOTES, 'UTF-8') . '</option>';
  }
};
?>
<script>
    function numbersOnly(input){
        var regex=/[^0-9]/gi;
        input.value=input.value.replace(regex,"");
    }
</script>
      <div class="modal-body">

        <h5 class="section-title">Personal</h5>
        <div class="row g-3 mb-4">
          <div class="col-md-4">
            <label class="form-label required" for="res_fname">First name</label>
            <input type="text" maxlength="20" required class="form-control" id="res_fname" name="res_fname">
          </div>
          <div class="col-md-4">
            <label class="form-label" for="res_mname">Middle name</label>
            <input type="text" maxlength="20" class="form-control" id="res_mname" name="res_mname">
          </div>
          <div class="col-md-4">
            <label class="form-label required" for="res_lname">Last name</label>
            <input type="text" maxlength="20" class="form-control" id="res_lname" name="res_lname" required>
          </div>
          <div class="col-md-3">
            <label class="form-label" for="res_suffix">Suffix</label>
            <select class="form-select" id="res_suffix" name="res_suffix">
              <?php $options("SELECT * FROM ref_suffixname", 'suffix'); ?>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label required" for="res_gender">Sex</label>
            <select required class="form-select" id="res_gender" name="res_gender">
              <option value="" disabled selected>Choose…</option>
              <?php $options("SELECT * FROM ref_gender", 'gender_Name'); ?>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label required" for="res_bdate">Birthdate</label>
            <input required class="form-control" type="date" id="res_bdate" name="res_bdate" onblur="getAge();" onchange="getAge();">
          </div>
          <div class="col-md-2">
            <label class="form-label" for="res_age">Age</label>
            <input type="number" readonly class="form-control-plaintext fw-semibold" id="res_age" placeholder="—">
          </div>
          <div class="col-md-4">
            <label class="form-label required" for="res_civilstatus">Civil status</label>
            <select required class="form-select" id="res_civilstatus" name="res_civilstatus">
              <option value="" disabled selected>Choose…</option>
              <?php $options("SELECT * FROM ref_marital_status", 'marital_Name'); ?>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label required" for="res_citizenship">Citizenship</label>
            <select required class="form-select" id="res_citizenship" name="res_citizenship">
              <option value="" disabled selected>Choose…</option>
              <?php $options("SELECT * FROM ref_country where country_ID=169", 'country_citizenship'); ?>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label required" for="res_religion">Religion</label>
            <select required class="form-select" id="res_religion" name="res_religion">
              <option value="" disabled selected>Choose…</option>
              <?php $options("SELECT * FROM ref_religion", 'religion_Name'); ?>
            </select>
          </div>
        </div>

        <h5 class="section-title">Address</h5>
        <div class="row g-3 mb-4">
          <div class="col-md-3">
            <label class="form-label required" for="res_houseno">House no.</label>
            <input type="text" onkeypress="return isNumberKey(event)" maxlength="15" required class="form-control" id="res_houseno" name="res_houseno">
          </div>
          <div class="col-md-5">
            <label class="form-label" for="res_street">Street</label>
            <input type="text" maxlength="15" class="form-control" id="res_street" name="res_street">
          </div>
          <div class="col-md-4">
            <label class="form-label" for="res_subd">Subdivision</label>
            <input type="text" maxlength="20" class="form-control" id="res_subd" name="res_subd">
          </div>
          <div class="col-md-4">
            <label class="form-label required" for="res_purokno">Purok</label>
            <select required class="form-select" id="res_purokno" name="res_purokno">
              <option value="" disabled selected>Choose…</option>
              <?php $options("SELECT * FROM ref_purok", 'purok_Name'); ?>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label required" for="res_address">Address type</label>
            <select required class="form-select" id="res_address" name="res_address">
              <option value="" disabled selected>Choose…</option>
              <?php $options("SELECT * FROM ref_address", 'addressType_Name'); ?>
            </select>
          </div>
          <div class="col-12">
            <details>
              <summary class="text-secondary small">More address details (unit, building, lot, block, phase)</summary>
              <div class="row g-3 mt-1">
                <div class="col-md-4">
                  <label class="form-label" for="res_unit">Unit-Room-Floor</label>
                  <input type="text" maxlength="20" class="form-control" id="res_unit" name="res_unit">
                </div>
                <div class="col-md-8">
                  <label class="form-label" for="res_building">Building name</label>
                  <input type="text" maxlength="15" class="form-control" id="res_building" name="res_building">
                </div>
                <div class="col-md-4">
                  <label class="form-label" for="res_lot">Lot</label>
                  <input type="text" onkeypress="return isNumberKey(event)" maxlength="15" class="form-control" id="res_lot" name="res_lot">
                </div>
                <div class="col-md-4">
                  <label class="form-label" for="res_block">Block</label>
                  <input type="text" onkeypress="return isNumberKey(event)" maxlength="15" class="form-control" id="res_block" name="res_block">
                </div>
                <div class="col-md-4">
                  <label class="form-label" for="res_phase">Phase</label>
                  <input type="text" onkeypress="return isNumberKey(event)" maxlength="15" class="form-control" id="res_phase" name="res_phase">
                </div>
              </div>
            </details>
          </div>
        </div>

        <details class="card mb-3">
          <summary class="card-header">Contact &amp; work <span class="text-secondary fw-normal">(optional)</span></summary>
          <div class="card-body row g-3">
            <div class="col-md-4">
              <label class="form-label" for="res_contacttype">Contact type</label>
              <select class="form-select" id="res_contacttype" name="res_contacttype" onchange="maxLengthFunction()">
                <option value="" disabled selected>Choose…</option>
                <?php $options("SELECT * FROM ref_contact", 'contactType_Name'); ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label" for="res_contactnum">Contact number</label>
              <input type="text" maxlength="11" class="form-control" id="res_contactnum" name="res_contactnum" onkeyup="numbersOnly(this)" inputmode="numeric">
            </div>
            <div class="col-md-2">
              <label class="form-label" for="res_height">Height</label>
              <input type="number" class="form-control" id="res_height" name="res_height" placeholder="cm">
            </div>
            <div class="col-md-2">
              <label class="form-label" for="res_weight">Weight</label>
              <input type="number" class="form-control" id="res_weight" name="res_weight" placeholder="kg">
            </div>
            <div class="col-md-4">
              <label class="form-label" for="res_occupationstatus">Occupation status</label>
              <select class="form-select" id="res_occupationstatus" name="res_occupationstatus">
                <option value="" disabled selected></option>
                <?php $options("SELECT * FROM ref_occupation_status", 'occuStat_Name'); ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label" for="res_occupation">Occupation</label>
              <select class="form-select" id="res_occupation" name="res_occupation" disabled>
                <option value="" disabled selected>Choose…</option>
                <?php $options("SELECT * FROM ref_occupation", 'occupation_Name'); ?>
                <option value="Others">Others</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label" for="res_trabaho">Other occupation</label>
              <input type="text" maxlength="20" class="form-control" id="res_trabaho" name="res_trabaho" disabled>
            </div>
          </div>
        </details>

        <details class="card">
          <summary class="card-header">Photo <span class="text-secondary fw-normal">(optional, under 300 KB)</span></summary>
          <div class="card-body">
            <input class="form-control" type="file" name="image" id="image" accept="image/*">
            <div id="image-holder" class="mt-2"></div>
          </div>
        </details>
<style type="text/css">
  .thumb-image { max-width: 200px; max-height: 200px; border-radius: .5rem; }
  #myModal details > summary { cursor: pointer; }
</style>
<script>
 $(function () {
        $("#res_contacttype").change(function () {
            document.getElementById("res_contactnum").disabled = ($(this).val() == "N/A");
        });
        $("#res_occupationstatus").change(function () {
            document.getElementById("res_occupation").disabled = ($(this).val() == "Unemployed");
        });
        $("#res_occupation").change(function () {
            document.getElementById("res_trabaho").disabled = ($(this).val() != "Others");
        });
    });
</script>
        <?php echo sectors_form_html(); ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Cancel</button>
        <input type="submit" name="insert" id="insert" value="Save resident" class="btn btn-primary" />
      </div>
      </form>
    </div>
  </div>
</div>


<?php
         // Active, living residents with what the list, search and filter chips need.
         $query = "SELECT rd.res_ID, rd.res_fName, rd.res_mName, rd.res_lName, sfx.suffix, rd.res_Bday, rms.marital_Name, rg.gender_Name,
                     ros.occuStat_Name, rp.purok_Name, TIMESTAMPDIFF(YEAR, rd.res_Bday, CURDATE()) AS age,
                     (rd.res_Img IS NOT NULL AND LENGTH(rd.res_Img) > 0) AS has_photo,
                     (SELECT GROUP_CONCAT(sector ORDER BY sector SEPARATOR '|') FROM resident_sector rsec WHERE rsec.res_ID = rd.res_ID) AS sectors
                   FROM resident_detail rd
                   LEFT JOIN ref_suffixname sfx ON rd.suffix_ID = sfx.suffix_ID
                   LEFT JOIN ref_marital_status rms ON rd.marital_ID = rms.marital_ID
                   LEFT JOIN ref_gender rg ON rd.gender_ID = rg.gender_ID
                   LEFT JOIN ref_occupation_status ros ON rd.occuStat_ID = ros.occuStat_ID
                   LEFT JOIN resident_address ra ON ra.res_ID = rd.res_ID
                   LEFT JOIN ref_purok rp ON rp.purok_ID = ra.purok_ID
                   WHERE rd.res_ID NOT IN (SELECT res_ID FROM resident_death) AND " . ($showRemoved ? "rd.Status <> 'Active'" : "rd.Status = 'Active'") . "
                   ORDER BY rd.res_lName, rd.res_fName";
         $result = mysqli_query($db, $query);
         $e = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
?>
<?php
  $listRows = [];
  while ($row = mysqli_fetch_array($result)) {
    $listRows[] = $row;
  }
  $linksOf = $isSecretary ? resident_links($db) : [];
  $countOf = function ($test) use ($listRows) { return count(array_filter($listRows, $test)); };
  $cards = [
    'all' => ['Residents', count($listRows), 'people-fill', 'ink'],
    'male' => ['Male', $countOf(function ($r) { return strtolower((string) $r['gender_Name']) === 'male'; }), 'gender-male', 'teal'],
    'female' => ['Female', $countOf(function ($r) { return strtolower((string) $r['gender_Name']) === 'female'; }), 'gender-female', 'violet'],
    'senior' => ['Senior citizens', $countOf(function ($r) { return $r['res_Bday'] && (int) $r['age'] >= 60; }), 'person-standing', 'amber'],
    'solo' => ['Solo parents', $countOf(function ($r) { return strpos((string) $r['sectors'], 'Solo parent') !== false; }), 'person-fill', 'green'],
    'pwd' => ['Persons with disability', $countOf(function ($r) { return strpos((string) $r['sectors'], 'PWD') !== false; }), 'universal-access', 'red'],
  ];
?>
<?php echo app_alert($flash); ?>
<?php if ($showRemoved) { ?>
<h2 class="h5 mb-3">Removed residents</h2>
<?php } ?>
<div class="stat-row" role="group" aria-label="Show residents">
<?php foreach ($cards as $key => $c) { ?>
  <label class="stat-card tone-<?php echo $c[3]; ?>" for="filter-<?php echo $key; ?>" data-card="<?php echo $key; ?>" role="button">
    <span class="stat-icon" aria-hidden="true"><i class="bi bi-<?php echo $c[2]; ?>"></i></span>
    <span><span class="stat-label d-block"><?php echo $c[0]; ?></span><span class="stat-value d-block"><?php echo (int) $c[1]; ?></span></span>
  </label>
<?php } ?>
</div>
<div class="list-toolbar">
  <button class="btn btn-sm btn-tool" type="button" data-list-filter="residents" aria-expanded="false" aria-controls="filter-residents"><i class="bi bi-funnel-fill" aria-hidden="true"></i> Filter</button>
  <button class="btn btn-sm btn-tool" type="button" data-list-export="residents" data-file="residents"><i class="bi bi-file-earmark-arrow-down-fill" aria-hidden="true"></i> Export</button>
  <input type="search" class="form-control form-control-sm list-search" id="residentSearch" data-list-search="residents" placeholder="Search name, purok, status" aria-label="Search residents">
</div>
<div class="list-filter" id="filter-residents" hidden>
  <div class="d-flex flex-wrap gap-1" role="group" aria-label="Filter residents">
<?php foreach (['all' => 'All', 'male' => 'Male', 'female' => 'Female', 'infant' => 'Infant', 'minor' => 'Minor', 'teen' => 'Teen', 'adult' => 'Adult', 'senior' => 'Senior', 'employed' => 'Employed', 'unemployed' => 'Unemployed', 'solo' => 'Solo parent', 'pwd' => 'PWD'] as $key => $label) { ?>
    <input type="radio" class="btn-check" name="residentFilter" id="filter-<?php echo $key; ?>" value="<?php echo $key; ?>"<?php echo $key === 'all' ? ' checked' : ''; ?>>
    <label class="chip" for="filter-<?php echo $key; ?>"><?php echo $label; ?></label>
<?php } ?>
  </div>
</div>
<div class="table-responsive">
  <table class="table list-rows" id="mytable" data-list="residents">
    <thead>
      <tr><th scope="col">Name</th><th scope="col">Sex</th><th scope="col">Age</th><th scope="col">Purok</th><th scope="col">Civil status</th><th scope="col" data-no-export><span class="visually-hidden">Action</span></th></tr>
    </thead>
    <tbody>
<?php foreach ($listRows as $row) {
          $status = (string) $row['occuStat_Name'];
          $employment = stripos($status, 'Unemployed') === 0 ? 'unemployed' : ((stripos($status, 'Employed') === 0 || stripos($status, 'Overseas') === 0) ? 'employed' : '');
          $name = $row['res_lName'] . ', ' . $row['res_fName'] . ($row['res_mName'] !== '' ? ' ' . $row['res_mName'] : '') . ($row['suffix'] && $row['suffix'] !== 'N/A' ? ' ' . $row['suffix'] : '');
          $sectors = $row['sectors'] ? explode('|', $row['sectors']) : []; ?>
      <tr data-sex="<?php echo $e(strtolower($row['gender_Name'])); ?>" data-age="<?php echo $row['res_Bday'] ? (int) $row['age'] : ''; ?>" data-employment="<?php echo $employment; ?>" data-sectors="<?php echo $e(strtolower(implode(' ', str_replace(' ', '-', $sectors)))); ?>">
        <td><div class="row-name"><?php if ($row['has_photo']) { ?><button type="button" class="row-photo js-photo" data-id="<?php echo (int) $row['res_ID']; ?>" data-name="<?php echo $e($name); ?>" aria-label="See the photo of <?php echo $e($name); ?>"><img src="photo.php?id=<?php echo (int) $row['res_ID']; ?>&amp;size=thumb" alt="" loading="lazy" width="36" height="36"></button><?php } else { ?><span class="row-icon" aria-hidden="true"><?php echo $e(strtoupper(substr((string) $row['res_lName'], 0, 1))); ?></span><?php } ?><div><div class="row-title"><?php echo $e($name); ?></div><div class="row-sub"><?php echo $e($status !== '' ? $status : 'Occupation not recorded'); ?><?php foreach ($sectors as $sec) { ?> <span class="badge text-bg-info ms-1"><?php echo $e($sec === 'PWD' ? 'PWD' : 'Solo parent'); ?></span><?php } ?></div></div></div></td>
        <td><?php echo $e($row['gender_Name']); ?></td>
        <td><?php echo $row['res_Bday'] ? (int) $row['age'] : ''; ?></td>
        <td><?php echo $e($row['purok_Name']); ?></td>
        <td><?php echo $e($row['marital_Name']); ?></td>
        <td class="row-actions">
          <a href="profile-final.php?id=<?php echo (int) $row['res_ID']; ?>" class="btn btn-sm btn-primary">View</a>
          <div class="btn-group">
            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="More for <?php echo $e($name); ?>"><i class="bi bi-three-dots" aria-hidden="true"></i></button>
            <ul class="dropdown-menu dropdown-menu-end">
<?php if ($_SESSION['position'] != "Barangay Captain") { ?>
              <li><a class="dropdown-item" href="Edit.php?id=<?php echo (int) $row['res_ID']; ?>">Edit</a></li>
<?php } ?>
<?php if ($canIssueClearance) { ?>
              <li><a class="dropdown-item" href="../Clearance_and_Forms/index.php?res_ID=<?php echo (int) $row['res_ID']; ?>">Issue clearance</a></li>
<?php } ?>
              <li><a class="dropdown-item" href="households.php">Households</a></li>
<?php if ($isSecretary) {
        $links = $linksOf[(int) $row['res_ID']] ?? []; ?>
              <li><hr class="dropdown-divider"></li>
<?php if ($showRemoved) { ?>
              <li><button type="button" class="dropdown-item js-remove" data-action="restore" data-id="<?php echo (int) $row['res_ID']; ?>" data-name="<?php echo $e($name); ?>">Restore to the list</button></li>
<?php } else { ?>
              <li><button type="button" class="dropdown-item js-remove" data-action="archive" data-id="<?php echo (int) $row['res_ID']; ?>" data-name="<?php echo $e($name); ?>">Remove from the list</button></li>
<?php } ?>
<?php if ($links) { ?>
              <li><span class="dropdown-item disabled" title="<?php echo $e(resident_links_text($links)); ?>">Can't delete: has records</span></li>
<?php } else { ?>
              <li><button type="button" class="dropdown-item text-danger js-remove" data-action="delete" data-id="<?php echo (int) $row['res_ID']; ?>" data-name="<?php echo $e($name); ?>">Delete permanently</button></li>
<?php } ?>
<?php } ?>
            </ul>
          </div>
        </td>
      </tr>
<?php } ?>
    </tbody>
  </table>
</div>
<div class="list-pager" data-list-pager="residents"></div>

<?php if ($isSecretary) { ?>
<div class="modal fade" id="removeModal" tabindex="-1" aria-labelledby="removeTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" method="post" action="remove.php">
      <input type="hidden" name="token" value="<?php echo $e(app_token()); ?>">
      <input type="hidden" name="id" id="removeId">
      <input type="hidden" name="action" id="removeAction">
      <input type="hidden" name="show" value="<?php echo $showRemoved ? 'removed' : ''; ?>">
      <div class="modal-header">
        <h2 class="modal-title h5" id="removeTitle">Remove resident</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body"><p class="mb-0" id="removeText"></p></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary" id="removeGo">Remove</button>
      </div>
    </form>
  </div>
</div>
<script>
  document.addEventListener('click', function (ev) {
    var b = ev.target.closest('.js-remove');
    if (!b) return;
    var name = b.dataset.name, act = b.dataset.action;
    var copy = {
      archive: ['Remove from the list', name + ' will no longer appear in the residents list. Their records stay, and you can restore them from Removed residents.', 'Remove', 'btn-primary'],
      restore: ['Restore resident', name + ' will appear in the residents list again.', 'Restore', 'btn-primary'],
      'delete': ['Delete permanently', name + ' and their address, contacts and other details will be deleted. This cannot be undone.', 'Delete permanently', 'btn-danger']
    }[act];
    document.getElementById('removeId').value = b.dataset.id;
    document.getElementById('removeAction').value = act;
    document.getElementById('removeTitle').textContent = copy[0];
    document.getElementById('removeText').textContent = copy[1];
    var go = document.getElementById('removeGo');
    go.textContent = copy[2];
    go.className = 'btn ' + copy[3];
    bootstrap.Modal.getOrCreateInstance(document.getElementById('removeModal')).show();
  });
</script>
<?php } ?>
<div class="modal fade" id="photoModal" tabindex="-1" aria-labelledby="photoTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title h5" id="photoTitle">Photo</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <img id="photoLarge" class="photo-large" alt="">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
        <a class="btn btn-primary" id="photoProfile" href="#">View profile</a>
      </div>
    </div>
  </div>
</div>

<script>
  $('#image').bind('change', function () {
  var filename = $("#image").val();
  if (/^\s*$/.test(filename)) {
    $(".file-upload").removeClass('active');
    $("#noFile").text("No file chosen..."); 
  }
  else {
    $(".file-upload").addClass('active');
    $("#noFile").text(filename.replace("C:\\fakepath\\", "")); 
  }
});
</script>
      
<script type="text/javascript">

function getAge(){
    var dob = document.getElementById('res_bdate').value;
    dob = new Date(dob);
    var today = new Date();
    var age = Math.floor((today-dob) / (365.25 * 24 * 60 * 60 * 1000));
    document.getElementById('res_age').value=age;
}

</script>
  
<script src="../assets/vendor/sweetalert/sweetalert.min.js"></script>
<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('click', function (ev) {
  var b = ev.target.closest('.js-photo');
  if (!b) return;
  var img = document.getElementById('photoLarge');
  img.src = 'photo.php?id=' + encodeURIComponent(b.dataset.id);
  img.alt = 'Photo of ' + b.dataset.name;
  document.getElementById('photoTitle').textContent = b.dataset.name;
  document.getElementById('photoProfile').href = 'profile-final.php?id=' + encodeURIComponent(b.dataset.id);
  bootstrap.Modal.getOrCreateInstance(document.getElementById('photoModal')).show();
});
</script>
<script>
// Resident list: free-text search plus one filter chip (same age and
// employment groups as the Excel exports in resident-export.php).
(function () {
  var table = document.getElementById('mytable');
  var rows = Array.prototype.slice.call(table.querySelectorAll('tbody tr'));
  var groups = {
    all: function () { return true; },
    male: function (r) { return r.dataset.sex === 'male'; },
    female: function (r) { return r.dataset.sex === 'female'; },
    infant: function (r) { return inAge(r, 0, 1); },
    minor: function (r) { return inAge(r, 1, 17); },
    teen: function (r) { return inAge(r, 13, 19); },
    adult: function (r) { return inAge(r, 20, 59); },
    senior: function (r) { return inAge(r, 60, 100); },
    employed: function (r) { return r.dataset.employment === 'employed'; },
    unemployed: function (r) { return r.dataset.employment === 'unemployed'; },
    solo: function (r) { return (' ' + r.dataset.sectors + ' ').indexOf(' solo-parent ') !== -1; },
    pwd: function (r) { return (' ' + r.dataset.sectors + ' ').indexOf(' pwd ') !== -1; }
  };
  function inAge(r, min, max) {
    if (r.dataset.age === '') return false;
    var age = Number(r.dataset.age);
    return age >= min && age <= max;
  }
  function apply() {
    var checked = document.querySelector('input[name="residentFilter"]:checked');
    var key = checked ? checked.value : 'all';
    var test = groups[key];
    rows.forEach(function (r) {
      if (test(r)) r.removeAttribute('data-out'); else r.setAttribute('data-out', '');
    });
    document.querySelectorAll('[data-card]').forEach(function (c) { c.classList.toggle('active', c.dataset.card === key); });
    table.dispatchEvent(new Event('list:refresh'));
  }
  document.querySelectorAll('input[name="residentFilter"]').forEach(function (el) {
    el.addEventListener('change', apply);
  });
  document.addEventListener('DOMContentLoaded', apply);
})();
</script>
      
      <script type="text/javascript">
   var uploadField = document.getElementById("image");

uploadField.onchange = function() {
    if(this.files[0].size > 307200){
      swal("ERROR", "Check the size of your image it must be less than 300 kb size or check the file you've selected it must be an image file type.");
       this.value = "";
    };
};
 </script>
      
      
 
  <script>
$(document).ready(function() {
        $("#image").on('change', function() {
          //Get count of selected files
          var countFiles = $(this)[0].files.length;
          var imgPath = $(this)[0].value;
          var extn = imgPath.substring(imgPath.lastIndexOf('.') + 1).toLowerCase();
          var image_holder = $("#image-holder");
          image_holder.empty();
          if (extn == "gif" || extn == "png" || extn == "jpg" || extn == "jpeg") {
            if (typeof(FileReader) != "undefined") {
              //loop for each file selected for uploaded.
              for (var i = 0; i < countFiles; i++) 
              {
                var reader = new FileReader();
                reader.onload = function(e) {
                  $("<img />", {
                    "src": e.target.result,
                    "class": "thumb-image"
                  }).appendTo(image_holder);
                }
                image_holder.show();
                reader.readAsDataURL($(this)[0].files[i]);
              }
            } else {
               swal("ERROR", "This browser does not support FileReader.");
            }
          } else {
           swal("ERROR", "Check the size of your image it must be less than 300 kb size or check the file you've selected it must be an image file type.");
          }
        });
      });
</script>

 <script>  
 $(document).ready(function(){  
      $('#insert').click(function(){  
           var image_name = $('#image').val();
           // Photo is optional; only check the file type when one is chosen.
           if(image_name != '')
           {
                var extension = $('#image').val().split('.').pop().toLowerCase();  
                if(jQuery.inArray(extension, ['gif','png','jpg','jpeg']) == -1)  
                {  
                    swal("ERROR", "Invalid image file.");  
                     $('#image').val('');  
                     return false;  
                }  
           }  
      });  
 });  
 </script> 




  
      
 <script type="text/javascript">
  $(function(){
    var dtToday = new Date();
    
    var month = dtToday.getMonth() + 1;
    var day = dtToday.getDate();
    var year = dtToday.getFullYear();
    if(month < 10)
        month = '0' + month.toString();
    if(day < 10)
        day = '0' + day.toString();
    
    var maxDate = year + '-' + month + '-' + day;
    $('#res_bdate').attr('max', maxDate);
});
 </script>
<script type="text/javascript">
  $(function() {

  $('#res_fname').keydown(function (e) {
  
    if (e.shiftKey || e.ctrlKey || e.altKey) {
    
      e.preventDefault();
      
    } else {
    
      var key = e.keyCode;
      
      if (!((key == 8) || (key == 32) || (key == 46) || (key >= 35 && key <= 40) || (key >= 65 && key <= 90))) {
      
        e.preventDefault();
        
      }

    }
    
  });
  
});
</script>
<script type="text/javascript">
  $(function() {

  $('#res_mname').keydown(function (e) {
  
    if (e.shiftKey || e.ctrlKey || e.altKey) {
    
      e.preventDefault();
      
    } else {
    
      var key = e.keyCode;
      
      if (!((key == 8) || (key == 32) || (key == 46) || (key >= 35 && key <= 40) || (key >= 65 && key <= 90))) {
      
        e.preventDefault();
        
      }

    }
    
  });
  
});
</script>
<script type="text/javascript">
  $(function() {

  $('#res_lname').keydown(function (e) {
  
    if (e.shiftKey || e.ctrlKey || e.altKey) {
    
      e.preventDefault();
      
    } else {
    
      var key = e.keyCode;
      
      if (!((key == 8) || (key == 32) || (key == 46) || (key >= 35 && key <= 40) || (key >= 65 && key <= 90))) {
      
        e.preventDefault();
        
      }

    }
    
  });
  
});
</script>
      
      
      <script type="application/javascript">

  function isNumberKey(evt)
      {
         var charCode = (evt.which) ? evt.which : event.keyCode
         if (charCode > 31 && (charCode < 48 || charCode > 57))
            return false;

         return true;
      }

</script>

<script type="text/javascript">
   function maxLengthFunction()
{

   var ddl = document.getElementById("res_contacttype");
   var strOption = ddl.options[ddl.selectedIndex].text

   if(strOption == "Mobile")
       document.getElementById("res_contactnum").maxLength="11";
  if(strOption == "Home") 
       document.getElementById("res_contactnum").maxLength="7";
     if(strOption == "Work")
       document.getElementById("res_contactnum").maxLength="11";
  if(strOption == "Fax") 
       document.getElementById("res_contactnum").maxLength="10";
      if(strOption == "Etc") 
       document.getElementById("res_contactnum").maxLength="11";
}
    </script>
  </body>  
</html>