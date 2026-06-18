<?php
@session_start();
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

	
	<a href="index.php"  class="btn btn-light">กลับหน้าหลัก</a>  
	<div class="container">
      		<div class="row">
       			 <div class="col-md-12 col-xs-12">
                        <div class="card">
	 <div class="card-body">
		  <div class="table-responsive">
	<img src="images3/b4.jpg" alt="Girl in a jacket" width="1100" height="400">
		 </div>
		 </div>
							 </div>
		 </div> </div>
		 </div>
	
<center>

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