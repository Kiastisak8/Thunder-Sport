
<?php 
    session_start();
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <head>
    <meta charset="utf-8">
    <title>กล่องของขวัญ</title>
    <link href="bootstrap.css" rel="stylesheet" type="text/css">
    
    </head>
    
    <body style=" background-image: url('images3/z.jpg');" >
    <div class="container">
          <div class="row">
            <div class="col-md-12 col-xs-12">
    <nav class="navbar navbar-expand-lg  navbar-dark bg-dark">
      <div class="container-fluid">
         <a class="navbar-brand" href="">⌁ TunderShop ⌁</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="gift.php">ALLPRODUCT</a>
            </li>
    <?php
      $sql2 = "select  *  from gift_type ";
      $rs2 = mysqli_query($conn, $sql2) ;
      while ($data2 = mysqli_fetch_array($rs2, MYSQLI_BOTH)) {
    ?>
            <li class="nav-item">
              <a class="nav-link active"href="gift.php?gt=<?=$data2['g_type'];?>" class="btn btn-info"><?=$data2['g_name'];?></a>
            </li>
    <?php } ?>
        
          </ul>
        </div>
      </div>
    </nav>	
      </div>
      </div>
      </div>

    
    <blockquote>
    <h2 style="color: white">ห่อกล่องของขวัญ 🎁</h2>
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
            <h4 style="color: white"><p>User : <strong>  <?php echo $_SESSION['cususer'] ; ?>  </strong></p></h4>
            <?php endif ?>
        </div>
    <a href="basket2.php"  class="btn btn-light">กลับไปหน้าตะกร้า</a> 
      
      
			

			
	</div>
	</div>
	</div>

<div class="container">
      <div class="row">
        <div class="col-md-15 col-xs-15">
<?php
	@$gw = $_POST['gw'] ;
	@$gt = $_GET['gt'] ;
	if (isset($_GET['gt'])) {
		$s = "and (g_type = '$gt')"; 
	} else {
		$s = "";	
	}
	$sql = "select * from gift where ( g_name like '%$gw%' or g_detail like '%$gw%' ) $s ";
	$rs = mysqli_query($conn, $sql) ;
	$i = 0;
	while ($data = mysqli_fetch_array($rs, MYSQLI_BOTH)) {
		$i++;
		if( ($i % 3) == 1) {
			echo "<div class='row' align='center' style='width:100%;'>";
		}
?> 
 <div class="col-md-4" >
    <div class="thumbnail" style="background-color: #2C2C2C; height: 400; border-radius: 14px; border: 2px solid #0000CC;">
      <img src="images_gift/<?=$data['g_id'].$data['g_ext'];?>" width="200" style="border-radius: 14px;" >
      <div class="caption">
        <h4 style="color: white" ><?=$data['g_name'];?></h4>
        <h4 style="color: white" ><?=number_format($data['g_price'],0);?> บาท</h4>
		<h4 style="color: white" ><?=$data['g_detail'];?></h4> 
    <br>
    <a href="carted_gift.php?id=<?=$data['g_id'];?>" class="btn btn-success">เลือก</a>
     
			
      </div>
    </div>
  </div>

<?php 
		if ( ($i % 3 ) == 0){
			echo "</div>";	
		}
	} // end while

	mysqli_close($conn);
?>
		  
		  
		  </div>
	</div>
	</div>
</body>
</html>