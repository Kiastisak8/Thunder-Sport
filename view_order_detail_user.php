<?php

@session_start();

?>
<!doctype html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
<meta charset="utf-8">
<title>รายการใบสั่งซื้อ</title>
</head>
<body style=" background-image: url('images3/d.jpg');" >
<div class="container">
      <div class="row">
        <div class="col-md-12 col-xs-12">
<nav class="navbar navbar-expand-lg  navbar-dark bg-dark">
  <div class="container-fluid">
     <a class="navbar-brand" href="index2.php">⌁ หน้าหลัก ⌁</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
		<li class="nav-item">
          <a class="nav-link" href="user_vieworder.php">กลับ</a>
        </li>
      </ul>
    </div>
  </div>
</nav>	
	</div>
	</div>
	</div>
			
			<center>
	<body>
		<div class="container">
      		<div class="row">
       			 <div class="col-md-12 col-xs-12">
                        <div class="card">
                            <h5 class="card-header">รายละเอียดใบสั่งซื้อ เลขที่ <?=$_GET['a'];?></h5>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                          <tr>
                                            <th scope="col">ที่</th>
                                            <th scope="col">สินค้า</th>
                                            <th scope="col">จำนวน</th>
                                          </tr>

  <?php
	include("connectdb.php");
	$sql = "SELECT  *  FROM  orders_detail
INNER JOIN product ON orders_detail.pid = product.p_id
WHERE orders_detail.oid = '".$_GET['a']."'  ";
	$rs = mysqli_query($conn, $sql) ;
	$i = 0;
	while ($data = mysqli_fetch_array($rs, MYSQLI_BOTH)) {
		$i++;
		$sum = $data['p_price'] * $data['item'] ;
		@$total += $sum;
?>
  <tr>
    <td style="color: black"><?=$i;?></td>
    <td style="color: black"><img src="images/<?=$data['p_picture'];?>" width="150"> <br>
    รหัสสินค้า: <?=$data['p_id'];?> <br>
	ชื่อสินค้า: <?=$data['p_name'];?> </br>
	SIZE: <?=$data['p_detail'];?> </td>  
	  
    <td style="color: black"><?=$data['item'];?> ชิ้น</td>

  </tr>
 <?php } ?>
  

</body>
</html>