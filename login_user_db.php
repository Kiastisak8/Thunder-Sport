<?php 
    session_start();
    include('connectdb.php');

    $errors = array();

    if (isset($_POST['login_user'])) {
        $cususer = mysqli_real_escape_string($conn, $_POST['cususer']);
        $cuspwd = mysqli_real_escape_string($conn, $_POST['cuspwd']);

        if (empty($cususer)) {
            array_push($errors, "Username is required");
        }

        if (empty($cuspwd)) {
            array_push($errors, "Password is required");
        }

        if (count($errors) == 0) {
            $cuspwd = md5($cuspwd);
            $query = "SELECT * FROM cususer WHERE cus_user = '$cususer' AND cus_pwd = '$cuspwd' ";
            $result = mysqli_query($conn, $query);

            if (mysqli_num_rows($result) == 1) {
                $_SESSION['cususer'] = $cususer;
                header("location: index2.php");
            } else {
                array_push($errors, "Wrong Username or Password");
                $_SESSION['error'] =  " User หรือ Password ผิด!!";
                header("location: login_user.php");
            }
        } else {
            array_push($errors, "Username & Password is required");
            $_SESSION['error'] = "Username & Password is required";
            header("location: login_user.php");
        }
    }

?>