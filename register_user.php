<?php

session_start();
include_once("connectdb.php");
?>

<!doctype html>
<html>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<head>
<meta charset="utf-8">
<title>REGISTER</title>
</head>

<body>
	<form method="post" action="register_user_db.php" enctype="multipart/form-data">
	 <?php include ('errors.php'); ?>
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
		
	<section style=" background-image: url('images3/a.jpg');" class="min-vh-100 d-flex justify-content-center align-items-center" >		
	<div style="background-color:#2C2C2C; width: 400px; height: auto; border-radius: 24px; border: 2px solid #3333FF;" class="card">
  <div class="card-body">
	  <h3 style="color: white; font-size: 30px; margin-bottom: 20px;" > สมัครสมาชิก</h3>
 <div class=" mb-3 ">
	 
    <label class="form-label" style="color: white; font-size: 17px;  margin-bottom: 13px;" required>ชื่อ-นามสกุล</label>
    <input type="text" class="form-control" name="cusname" style=" border: 2px solid #157515;" autofocus required>
  </div>
   <div class=" mb-3 ">
    <label class="form-label" style="color: white; font-size: 17px;  margin-bottom: 13px;" required>Email</label>
    <input type="text" class="form-control" name="cusEmail" style=" border: 2px solid #157515;" required>
  </div>
	<div class=" mb-3">
    <label  class="form-label" style="color: white;  font-size: 15px; margin-bottom: 15px;" required>เบอร์โทร</label>
    <input type="text" class="form-control" name="cusTel"  style=" border: 2px solid #157515;" required>
  </div>
  <div class=" mb-3 ">
    <label class="form-label" style="color: white; font-size: 17px;  margin-bottom: 13px;" required>Username</label>
    <input type="text" class="form-control" name="cususer"  style=" border: 2px solid #157515;" required>
  </div>
  <div class=" mb-3">
    <label  class="form-label" style="color: white;  font-size: 15px; margin-bottom: 15px;" required>Password</label>
    <input type="password" class="form-control" name="cuspwd1"  style=" border: 2px solid #157515;" required>
  </div><div class=" mb-3">
    <label  class="form-label" style="color: white;  font-size: 15px; margin-bottom: 15px;" required> Confirm Password</label>
    <input type="password" class="form-control" name="cuspwd2"  style=" border: 2px solid #157515;" required>
  </div>
	  <button type="submit" name="regis_user" class="btn btn-success">สมัคร</button>
	  <a href="login_user.php"   class="btn btn-outline-danger">ยกเลิก </a>
	  <a href="index.php"   class="btn btn-outline-warning">กลับหน้าหลัก </a>
    </div>
	
</div>
</div>
</form>

	</section>

</body>
</html>