<?php

@session_start();

?>
<!doctype html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
<meta charset="utf-8">
<title>การจัดส่ง</title>
</head>
<body style=" background-image: url('images3/c.jpg');" >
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
                            <h3 class="card-header">ตรวจสอบการจัดส่ง</h3>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                          <tr>
											                      <th scope="col">วันที่จัดส่ง</th>
                                            <th scope="col">เลขorder</th>
											                      <th scope="col">ชื่อผู้รับ</th>
                                            <th scope="col">เลขTrack</th>
                                            <th scope="col">บริษัทจัดส่ง</th>        
                                          </tr>
											
											
<?php
	include("connectdb.php"); 
	$sql = "select  *  from  track order by t_id  desc  ";
	$rs = mysqli_query($conn, $sql) ;
	while ($data = mysqli_fetch_array($rs, MYSQLI_BOTH)) {
?>
	
  <tr>
	<td style="color: black"><?=$data['t_date'];?></td>
  <td style="color: black"><?=$data['t_oid'];?></td>
	<td style="color: black"><?=$data['t_name'];?></td>
    <td style="color: black"><?=$data['t_number'];?></td>
    <td style="color: black"><?=$data['t_company'];?></td>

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