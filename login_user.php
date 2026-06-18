<?php
session_start();
include_once("connectdb.php");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>	
	
	<form action="login_user_db.php" method="post">
        <?php if (isset($_SESSION['error'])) : ?>
            <div class="error">
                <h3>
                    <?php 
                        echo $_SESSION['error'];
                        unset($_SESSION['error']);
                    ?>
                </h3>
            </div>
        <?php endif ?>
		
	<section  style=" background-image: url('images3/b2.jpg');"  class="min-vh-100 d-flex justify-content-center align-items-center" >		
	<div style="background-color:#2C2C2C; width: 400px; height: auto; border-radius: 24px;  border: 2px solid #102A93;" class="card">
  <div class="card-body">
	  <h3 style="color: white; font-size: 30px; margin-bottom: 20px;" > LOGIN USER</h3>	
  <div class=" mb-3 ">
    <label class="form-label" style="color: white; font-size: 17px;  margin-bottom: 13px; " required>Username</label>
    <input type="text" class="form-control" name="cususer" style=" border: 2px solid #102A93;"  autofocus required>
  </div>
  <div class=" mb-3">
    <label  class="form-label" style="color: white;  font-size: 15px; margin-bottom: 15px; " required>Password</label>
    <input type="password" class="form-control" name="cuspwd"  style=" border: 2px solid #102A93;" required>
  </div>
	  <button type="submit" name="login_user" class="btn btn-success">เข้าสู่ระบบ</button>
	  <a href="register_user.php"  class="btn btn-info">สมัครสมาชิก</a>
	   <a href="index.php"  class="btn btn-secondary">กลับหน้าหลัก</a>
    </div>
</div>
</form>

</body>
</html>