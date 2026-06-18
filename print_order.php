<?php
@session_start();
?>
<html>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
<head>
<meta charset="utf-8">
<title>รายงานการสั่งซื้อ</title>
	    <meta name="viewport" content="width=device-width, initial-scale=1">
	    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

</head>
<body>
		<div class="container">
      		<div class="row">
       			 <div class="col-md-12 col-xs-12">
              <div class= "alert alert-primary h4 text-center mt-4" role="alert">
    การสั่งซื้อเสร็จสมบูรณ์
</div>
                  
<?php
	include("connectdb.php");
	$sql = "SELECT  *  FROM  address
WHERE address.ad_id = '".$_GET['a']."'  ";
	$rs = mysqli_query($conn, $sql) ;
	while ($data = mysqli_fetch_array($rs, MYSQLI_BOTH)) {
		?>			
    <td style="color:  black"> เลขที่ใบสั่งซื้อ: <?=$_GET['a'];?></td> <br> 						
    <td style="color:  black"> ชื่อ-นามสกุล: <?=$data['ad_name'];?></td> <br>
    <td style="color: black"> ที่อยู่การจัดส่ง: <?=$data['ad_ad'];?></td>
    <td style="color: black"> <?=$data['ad_pd'];?></td> <br>
	  <td style="color: black"> เบอร์โทรศัพท์: 0<?=$data['ad_tel'];?></td>

  <?php  }  ?>
 </div>
 </div>
</div>


          <div class="container">
      		        <div class="row">
       			           <div class="col-md-12 col-xs-12">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                          <tr>
   

          </thead>
        </table>
      </div>
    </div>
  </div>
</div>


<div class="container">
      		        <div class="row">
       			           <div class="col-md-12 col-xs-12">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                          <tr>
                                            <th scope="col">รหัสสินค้า</th>
                                            <th scope="col">ชื่อสินค้า</th>
                                            <th scope="col">จำนวน</th>
                                            <th scope="col">ราคา</th>
                                            <th scope="col">รวม </th>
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
    <td style="color: black"><?=$data['p_id'];?></td>
    <td style="color: black"><?=$data['p_name'];?> <br>
    <td style="color: black"><?=$data['item'];?></td>
    <td style="color: black"><?=number_format($data['p_price'],0);?></td>
    <td style="color: black"><?=number_format($sum,0);?></td>
  </tr>
 <?php } ?>
  
  <tr>
    <td style="color: black">&nbsp;</td>
    <td style="color: black">&nbsp;</td>
    <td style="color: black">&nbsp;</td>
    <th style="color: black">ราคารวมสินค้า</th>
    <th style="color: black"><?=number_format($total,0);?></th>
  </tr>

  <tr>
                                            <th scope="col">รหัสกล่อง</th>
                                            <th scope="col">ชื่อกล่อง</th>
                                            <th scope="col">จำนวน</th>
                                            <th scope="col">ราคา</th>
                                            <th scope="col">รวม </th>
                                          </tr>

  <?php
	include("connectdb.php");
	$sql2 = "SELECT  *  FROM  gift_detail
INNER JOIN gift ON gift_detail.gid = gift.g_id
WHERE gift_detail.oid = '".$_GET['a']."'  ";
	$rs = mysqli_query($conn, $sql2) ;
	$i = 0;
	while ($data = mysqli_fetch_array($rs, MYSQLI_BOTH)) {
		$i++;
		$sum1 = $data['g_price'] * $data['gfitem'] ;
		@$total1 += $sum1;
?>

  <tr>
    <td style="color: black"><?=$data['g_id'];?></td>
    <td style="color: black"><?=$data['g_name'];?> <br>
    <td style="color: black"><?=$data['gfitem'];?></td>
    <td style="color: black"><?=number_format($data['g_price'],0);?></td>
    <td style="color: black"><?=number_format($sum1,0);?></td>
  </tr>
 <?php } ?>
  
  <tr>
    <td style="color: black">&nbsp;</td>
    <td style="color: black">&nbsp;</td>
    <td style="color: black">&nbsp;</td>
    <th style="color: black">ราคารวมห่อของขวัญ</th>
    <th style="color: black"><?=number_format($total1,0);?></th>
  </tr>
 
          </thead>
        </table>
  <table width="100%" class="table">
  <?php
	
  if( @$alltotal += $total1 + $total ) {?>
  <tr>
		<td colspan="5" align="right" style="color: black"><strong>รวมราคาทั้งหมด</strong> &nbsp; </td>
		<td><strong style="color: black"><?=number_format($alltotal,0);?></strong></td>
		<td><strong style="color: black">บาท</strong></td>
		
	</tr>
<?php }?>
  

</table>
      </div>
    </div>
  </div>
  
</div>

  <center>
<button onclick ="window.print()" class= "btn btn-success">Print </button>

</body>
</html>

