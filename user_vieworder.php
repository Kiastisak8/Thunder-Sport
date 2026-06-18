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
          <a class="nav-link" href="track.php">เช็คการจัดส่ง</a>
        </li>
      </ul>
    </div>
  </div>
</nav>	
	</div>
	</div>
	</div>
	
	<center>
		<div class="container">
      		<div class="row">
       			 <div class="col-md-12 col-xs-12">
                        <div class="card">
                            <h3 class="card-header">รายการสั่งซื้อ</h3>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                          <tr>
                                            <th scope="col">Username</th>
                                            <th scope="col">order</th>
                                            <th scope="col">Date/Time</th>
                                            <th scope="col">Total</th>
                                            <th scope="col">status</th>
                                            <th scope="col">view product</th>

											
											</tr>
											
											
<?php
	include("connectdb.php"); 
	@$kw = $_POST['kw'] ;
	@$pt = $_GET[' orders'] ;
	$sql = "select * from orders   where odate like '%$kw%'  order by oid  desc  ";
	$rs = mysqli_query($conn, $sql ) ;
	$i = 0;
	while ($data = mysqli_fetch_array($rs, MYSQLI_BOTH)) {
		$i++;
		if( ($i % 3) == 1) {
			echo "<div class='row' align='center' style='width:100%;'>";
		}
?>
	
  	<tr>
	<td style="color: black"><?=$data['cususer'];?></td>
  <td style="color: black"><?=$data['oid'];?></td>
    <td style="color: black"><?=$data['odate'];?></td>
    <td style="color: black"><?=number_format($data['ototal'],0);?></td>
	<td style="color: black"><?=$data['status'];?></td>
  <td><a href="view_order_detail_user.php?a=<?=$data['oid'];?>" class="btn btn-sm btn-primary">View</a></td>
	</tr>	
	  <?php  }  ?>	
 
  </div>
 </div>
</div>
</div>
</div>	
</body>
</center>

</html>