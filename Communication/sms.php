<?php
   include ("smsGateway.php");
   
   
   
   // if (isset($_SESSION['receiver']) and isset($_SESSION['emailaddress']) and isset($_SESSION['password']) and isset($_SESSION['device_Id']))
   // {
     
   	// $device_Id = $_SESSION['device_Id'];
   	// $email = $_SESSION['email'];
   	// $password = $_SESSION['password'];
   $username = $_SESSION['USER'];
   $st = mysqli_prepare($db, "SELECT * FROM accounts where Username = ?");
   mysqli_stmt_bind_param($st, 's', $username);
   mysqli_stmt_execute($st);
   $sql = mysqli_stmt_get_result($st);
   while($row = mysqli_fetch_assoc($sql))
   {
   	$email = $row['Emailaddress'];
   	$device_Id = $row['device_Id'];

   	$_SESSION['email'] = $row['Emailaddress'];
   
   }
   
   
   $receiver  = $_SESSION['receiver'];
   	$st = mysqli_prepare($db, "SELECT * FROM sms where position = ?");
   	mysqli_stmt_bind_param($st, 's', $receiver);
   	mysqli_stmt_execute($st);
   	$query = mysqli_stmt_get_result($st);
       	 while($row1 = mysqli_fetch_assoc($query))
      	{	
      			$number = $row1['mobileNo'];
   			$message = $row1['message'];
   
   
   			
   
   			$smsGateway = new SmsGateway();
   			$result = $smsGateway->sendMessageToNumber($number, $message, $device_Id);
   
   	}
   
   
   // if ($receiver == "Barangay Officials")
   // {	
   // 	$res = mysqli_query($db, "SELECT date, announcement, announceId, contact_telnum FROM brgy_official_detail, announce GROUP BY brgy_official_detail.contact_telnum, announce.announcement");
   //     	 while($row = mysqli_fetch_assoc($res))
   //    	{	
   //    			$announceId = $row['announceId'];
   //    			$number = $row['contact_telnum'];
   // 			$message = $row['announcement'];
   // 			$result = $smsGateway->sendMessageToNumber($number, $message, $device_Id);
   			
   // 			$sql = "INSERT INTO sms (mobileNo, message)  VALUES ('$number', '$message')" or die("Error");
   // 			if ($db->query($sql) === TRUE) 
   // 			{
   
   // 			}
   
   // 	}
   // }
   
   
   
   
   
   	
   // }	 
   ?>