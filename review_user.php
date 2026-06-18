<?php
session_start();
?>

<?php 

	include("connectdb.php");

    if (!isset($_SESSION['cususer'])) {
        $_SESSION['msg'] = "You must log in first";
        header('location: login_user.php');
    }

    if (isset($_GET['logout'])) {
        session_destroy();
        unset($_SESSION['cususer']);
        header('location: login_user.php');
    }

?>

<!doctype html>
<html>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

	
<head>
<meta charset="utf-8">
<title>รีวิวสินค้า</title>
	    <meta name="viewport" content="width=device-width, initial-scale=1">
	    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
        <style>
        /* Note: Try to remove the following lines to see the effect of CSS positioning */
        .affix {
            top: 0;
            width: 75%;
            z-index: 9999 !important;
        }

        .affix + .container-fluid {
            padding-top: 70px;
        }
        </style>
</head>
	

<body style="background-color: #000033">

	
   <div class="homecontent">
        <!--  notification message -->
        <?php if (isset($_SESSION['success'])) : ?>
            <div class="success">
                <h3>
                    <?php 
                        echo $_SESSION['success'];
                        unset($_SESSION['success']);
                    ?>
                </h3>
            </div>
        <?php endif ?>
    
        <!-- logged in user information -->
        <?php if (isset($_SESSION['cususer'])) : ?>
          <h4 style="color: white"><p>Welcome : <strong>  <?php echo $_SESSION['cususer'] ; ?>  </strong></p></h4>
           
        <?php endif ?>
    </div>
			&nbsp; &nbsp; &nbsp; 
	<a href="index2.php"  class="btn btn-light">กลับหน้าหลัก</a>  
	
	<form method="post" action="" enctype="multipart/form-data">
	<section style="background-color: #000033;" class="min-vh-100 d-flex justify-content-center align-items-center" >		
	<div style="background-color:#2C2C2C; width: 500px; height: auto; border-radius: 24px; border: 2px solid #000099;" class="card">
  <div class="card-body">
	  <h3 style="color: white; font-size: 30px; margin-bottom: 20px;" >เเสดงความคิดเห็นเกี่ยวกับเว็บไซต์เเละสินค้าของเรา</h3>
   <div class=" mb-3 ">
    <label class="form-label"  style="color: white; font-size: 17px;  margin-bottom: 13px;" required>รีวิว</label>
    <input type="text" class="form-control" name="rv_detail" style=" border: 2px solid #157515;" autofocus required>
  </div>
  <div class=" mb-3">
    <label class="form-label" style="color: white; font-size: 17px;  margin-bottom: 13px; " required>คะแนนดาว ⭐</label>
    <select class="form-select"   name="rv_star" required  style=" border: 2px solid #157515;">
      <option selected disabled value="">เลือก...</option>
      <option> ⭐</option>
	  <option> ⭐ ⭐</option>
	  <option> ⭐ ⭐ ⭐</option>
    </select>
  </div>

	   <input type="submit" name="Submit"  value="ยืนยัน" class="btn btn-outline-success">
	   <a href="index2.php"   class="btn btn-outline-danger">ยกเลิก </a>
    </div>
</div>
</div>
</form>
	
	
	
<?php
	
	if(isset($_POST['Submit'])){
		include_once("connectdb.php");
		
$sql = "INSERT INTO `review` (`rv_id`, `rv_detail`, `rv_star`,`cususer`) VALUES (NULL,  '{$_POST['rv_detail']}', '{$_POST['rv_star']}','".$_SESSION['cususer']."')";
	
	
	mysqli_query($conn, $sql) or die ("ไม่สามรถเพิ่มข้อมูลได้");
	$bid = mysqli_insert_id($conn);
		
			
	echo "<script>" ;
	echo "alert('เพิ่มข้อมูลสำเร็จ');" ;
	echo "window.location='index2.php';" ;
	echo "</script>" ;
}	
	
?>
		
	

	
	</section>
	
	
	
<center>
	<body>
		<div class="container">
      		<div class="row">
       			 <div class="col-md-12 col-xs-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                          <tr>
											 <th scope="col">ผู้ใช้</th>  
                                            <th scope="col">รีวิว</th>
                                            <th scope="col">คะแนนดาว</th>
                                          </tr>
											
<?php
	include("connectdb.php");
	$sql = "select  *  from  review order by rv_id desc ";
	$rs = mysqli_query($conn, $sql) ;
	while ($data = mysqli_fetch_array($rs, MYSQLI_BOTH)) {
		?>									

  <tr> 
	 <td style="color: black"><?=$data['cususer'];?></td>  
    <td style="color: black"><?=$data['rv_detail'];?></td>
	<td style="color: black"><?=$data['rv_star'];?></td>
  </tr>
  

  <?php  }  ?>
											
 </div>
 </div>
</div>
</div>
</div>
</table>
</center>
	

</body>
</html>