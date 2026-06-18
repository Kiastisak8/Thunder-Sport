<?php 
    session_start();
    include('connectdb.php');

    $errors = array();

    if (isset($_POST['regis_user'])) {
        $cusname = mysqli_real_escape_string($conn, $_POST['cusname']);
        $cusEmail = mysqli_real_escape_string($conn, $_POST['cusEmail']);
		$cusTel = mysqli_real_escape_string($conn, $_POST['cusTel']);
        $cususer = mysqli_real_escape_string($conn, $_POST['cususer']);
	 	$cuspwd1 = mysqli_real_escape_string($conn, $_POST['cuspwd1']);
		$cuspwd2 = mysqli_real_escape_string($conn, $_POST['cuspwd2']);
		

        if (empty($cusname)) {
            array_push($errors, "Name is required");
        }

        if (empty($cusEmail)) {
            array_push($errors, "Email is required");
        }
		if (empty($cusTel)) {
            array_push($errors, "Tel is required");
        }
		if (empty($cususer)) {
            array_push($errors, "Username is required");
        }
		if (empty($cuspwd1)) {
            array_push($errors, "Passwords is required");
        }
		if ($cuspwd1 != $cuspwd2){
            array_push($errors, "The two passwords do not match");
        }
	
            $user_check_query = "SELECT * FROM cususer WHERE cus_user = '$cususer' OR cus_Email = '$cusEmail' ";
		 	$query = mysqli_query($conn, $user_check_query);
            $result = mysqli_fetch_assoc($query);

		if ($result){
			if ($result['cus_user']=== $cususer) {
				array_push($errors, "Name already exists");
			}
			if ($result['cus_Email']=== $cusEmail) {
				array_push($errors, "Email already exists");
			}
		}
		
        if (count($errors) == 0) {
            $cuspwd = md5($cuspwd1);
             
			$sql = "INSERT INTO cususer (cus_id, cus_name, cus_user, cus_pwd, cus_Email,cus_Tel) VALUES ('$null','$cusname','$cususer','$cuspwd','$cusEmail','$cusTel')";
			mysqli_query($conn, $sql);
			
			header ('location: register_alert.php');
			
        }else{
			array_push($errors,"Username or Email already exists");
			$_SESSION['error'] = "Username or Email already exists";
			header ("location: register_user.php");
		}
    }

?>