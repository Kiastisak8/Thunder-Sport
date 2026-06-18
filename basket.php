<?php
	session_start();
	include("connectdb.php");
	$sql = "select * from product where p_id='".@$_GET['id']."' ";
	$rs = mysqli_query($conn, $sql) ;
	$data = mysqli_fetch_array($rs, MYSQLI_BOTH);
	@$id = $_GET['id'] ;
	
	if(isset($_GET['id'])) {

    if (!isset($_SESSION['cususer'])) {
        $_SESSION['msg'] = "You must log in first";
        header('location: login_user.php');
    }

    if (isset($_GET['logout'])) {
        session_destroy();
        unset($_SESSION['cususer']);
        header('location: login_user.php');
    }

	}
?>
<!doctype html>
<html>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<head>
<meta charset="utf-8">
<title>ตะกร้าสินค้า</title>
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
          <a class="nav-link active" aria-current="page" href="index2.php">ALLPRODUCT</a>
        </li>
<?php
	$sql2 = "select  *  from product_type ";
	$rs2 = mysqli_query($conn, $sql2) ;
	while ($data2 = mysqli_fetch_array($rs2, MYSQLI_BOTH)) {
?>
        <li class="nav-item">
          <a class="nav-link active"href="index2.php?pt=<?=$data2['p_type'];?>" class="btn btn-info"><?=$data2['pt_name'];?></a>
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
<h2 style="color: white">ตะกร้าสินค้า 🛒</h2>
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
<a href="index2.php"  class="btn btn-light">กลับไปเลือกสินค้า</a>  

	

<br><br>
<table width="100%" class="table">
	<tr>
		<th width="5%" style="color: white">ที่</th>
		<th width="19%" style="color: white">รูปสินค้า</th>
		<th width="24%" style="color: white">ชื่อสินค้า</th>
		<th width="14%" style="color: white">ราคา/ชิ้น</th> 
    <th width="15%" style="color: white">จํานวนในเลือก</th>
		<th width="15%" style="color: white">ราคารวม</th> 
    <th width="14%" style="color: white">เพิ่ม - ลด</th>
		<th width="9%" style="color: white">&nbsp;</th>
	</tr>
	
  <?php
	
  if(!empty($_SESSION['sid'])) {
    foreach($_SESSION['sid'] as $pid) {
      @$i++;
      $sum[$pid] = $_SESSION['sprice'][$pid] * $_SESSION['sitem'][$pid] ;
      @$total += $sum[$pid] ;

  ?>    
	
	<tr>
		<td style="color: white"><?=$i;?></td>
		<td> <img src="images/<?=$_SESSION['spicture'][$pid];?>" width="120" ></td>
		<td style="color: white"><?=$_SESSION['sname'][$pid];?></td>
		<td style="color: white"><?=number_format($_SESSION['sprice'][$pid],0);?></td>
    <td style="color: white"><?=number_format($_SESSION['sitem'][$pid],0);?></td>
		<td style="color: white"><?=number_format($sum[$pid],0);?></td>


    <td>
    <?php if($_SESSION['sitem'][$pid] < $_SESSION['samount'][$pid]) { ?>
      <a href ="carted.php?id=<?=$pid;?>" class="btn btn-outline-success">+</a>
      <?php }?>
    <?php if($_SESSION['sitem'][$pid] >1) { ?>
      <a href ="carted_del.php?id=<?=$pid;?>" class="btn btn-outline-danger">-</a>
    <?php }?>
    </td>


		<td><a href="clearbasket.php?id=<?=$pid;?>" class="btn btn-danger" style="color: white">ลบ</a></td>

	
<?php } // end foreach ?>
	<tr>
		<td colspan="5" align="right" style="color: white"><strong>รวมราคา</strong> &nbsp; </td>
		<td><strong style="color: white"><?=number_format($total,0);?></strong></td>
		<td><strong style="color: white">บาท</strong></td>
		
	</tr>
<?php 	
} else {
?>
	<tr>
		<td colspan="7" height="50" align="center" style="color: white">ไม่มีสินค้าในตะกร้า</td>
	</tr>
<?php } // end if ?>
</table>


<br><br>
<h4 style="color: white">กล่องของขวัญ   &nbsp;&nbsp;&nbsp;&nbsp;
<a href="gift.php"  class="btn btn-success">👉 ห่อของขวัญ</a> &nbsp;&nbsp; <a href="carted_gift.php?id=3"  class="btn btn-danger"> 👉ไม่ห่อ</a>  </h4>  
<table width="100%" class="table">
	<tr>
		<th width="5%" style="color: white">ที่</th>
		<th width="19%" style="color: white">รูปกล่องของขวัญ</th>
		<th width="24%" style="color: white">ชื่อ</th>
		<th width="14%" style="color: white">ราคา</th> 
    <th width="15%" style="color: white">จํานวนในเลือก</th>
		<th width="15%" style="color: white">ราคารวม</th> 
    <th width="14%" style="color: white">เพิ่ม - ลด</th>
		<th width="9%" style="color: white">&nbsp;</th>
	</tr>
	


  <?php
	
  if(!empty($_SESSION['gid'])) {
    foreach($_SESSION['gid'] as $gfid) {
      @$i++;
      $sum[$gfid] = $_SESSION['gprice'][$gfid] * $_SESSION['gitem'][$gfid] ;
      @$gtotal += $sum[$gfid] ;

  ?>    
	
	<tr>
		<td style="color: white"><?=$i;?></td>
		<td> <img src="images_gift/<?=$_SESSION['gpicture'][$gfid];?>" width="120" ></td>
		<td style="color: white"><?=$_SESSION['gname'][$gfid];?></td>
		<td style="color: white"><?=number_format($_SESSION['gprice'][$gfid],0);?></td>
    <td style="color: white"><?=number_format($_SESSION['gitem'][$gfid],0);?></td>
		<td style="color: white"><?=number_format($sum[$gfid],0);?></td>


    <td>
      <a href ="carted_gift.php?id=<?=$gfid;?>" class="btn btn-outline-success">+</a>
    <?php if($_SESSION['gitem'][$gfid] >1) { ?>
      <a href ="carted_gift_del.php?id=<?=$gfid;?>" class="btn btn-outline-danger">-</a>
    <?php }?>
    </td>


		<td><a href="cleargift.php?id=<?=$gfid;?>" class="btn btn-danger" style="color: white">ลบ</a></td>

	
<?php } // end foreach ?>
	<tr>
		<td colspan="5" align="right" style="color: white"><strong>รวมราคา</strong> &nbsp; </td>
		<td><strong style="color: white"><?=number_format($gtotal,0);?></strong></td>
		<td><strong style="color: white">บาท</strong></td>
		
	</tr>
  
<?php 	


}

else {
?>
	<tr>
  <td colspan="7" height="50" align="center" style="color: white">ไม่มีสินค้าในตะกร้า</td>
	</tr>
<?php } // end if ?>
</table>

<br><br>
<table width="100%" class="table">
  <?php
	
  if( @$alltotal += $gtotal + $total ) {?>
  <tr>
		<td colspan="5" align="right" style="color: white"><strong>รวมราคาทั้งหมด</strong> &nbsp; </td>
		<td><strong style="color: white"><?=number_format($alltotal,0);?></strong></td>
		<td><strong style="color: white">บาท</strong></td>
		
	</tr>
<?php }?>
  

</table>






	


<form method="post" action=" " enctype="multipart/form-data">
	<section  style=" background-image: url('images3/z.jpg');"  class="min-vh-100 d-flex justify-content-center align-items-center" >		
	<div style="background-color:#2C2C2C; width: 500px; height: auto; border-radius: 24px; border: 2px solid #157515;" class="card">
  <div class="card-body">
	  <h3 style="color: white; font-size: 30px; margin-bottom: 20px;" > กรอกรายละเอียดการจัดส่ง</h3>
	  

	  
<div class="d-flex p-2 bd-highlight">
 <div class=" col-md-8 ">
    <label class="form-label" style="color: white; font-size: 17px;  margin-bottom: 13px;" required>ชื่อ-นามสกุล (ผู้รับ)</label>
    <input type="text" class="form-control" name="adname" style="border: 2px solid #D69F00; width: 250px" autofocus required>
  </div>
   <div class="col-mb-3 ">
    <label class="form-label" style="color: white; font-size: 17px;  margin-bottom: 13px;" required>เบอร์โทรศัพท์</label>
    <input type="text" class="form-control" name="adtel" style="border: 2px solid #D69F00; width: 150px" required>
  </div>
</div>
	  
	  
<div class="d-flex p-2 bd-highlight">
  <div class=" col-md-8">
    <label class="form-label" style="color: white; font-size: 17px;  margin-bottom: 13px;" required>ที่อยู่</label>
    <input type="text" class="form-control" name="adad" style="border: 2px solid #D69F00;  height: 100px; width: 250px" required>
  </div>
  <div class="col-mb-3">
    <label  class="form-label" style="color: white;  font-size: 17px; margin-bottom: 13px;" required>รหัสไปรษณีย์</label>
    <input type="text" class="form-control" name="adpd"  style="border: 2px solid #D69F00; width: 100px" required>
	  </div>
</div>
		  
<div class="d-flex p-2 bd-highlight">
  <div class="col-mb-8">
	  <br></br>
	  
<div class="col-mb-3">
	<img src="images3/K.jpg" alt="Girl in a jacket" width="300" height="100"> <br></br>

<input type="text" value="0561601097" id="myInput">
<button onclick="myFunction()">คัดลอก</button>
<script>
function myFunction() {
  var copyText = document.getElementById("myInput");
  copyText.select();
  copyText.setSelectionRange(0, 99999)
  document.execCommand("copy");
}
</script>
<br>
    <label class="form-label" style="color: white; font-size: 17px;  margin-bottom: 13px; " required>แนบสลิปการโอน</label>
    <input type="file" class="form-control" name="ad_picture" required style="border: 2px solid #D69F00; width: 250px">
    <div class="invalid-feedback" >Example invalid form file feedback</div>
  </div>
	</div>
</div>
</div>
<input type="submit" name="Submit" style="color:gold" value="ยืนยันการสั่งซื้อ"  class="btn btn-outline-success" style="border-radius: 24px;">	
<a href="index2.php"   class="btn btn-outline-danger">ยกเลิก </a>
</div>
</form>
	



<?php
	
	
	if(isset($_POST['Submit'])){
		include_once("connectdb.php");
	
	$path = $_FILES['ad_picture']['name'];
	$ext = pathinfo($path, PATHINFO_EXTENSION);	
		
	$sql = "INSERT INTO `address` (`ad_id`, `ad_name`, `ad_tel`, `ad_ad`, `ad_pd`, `ad_picture`, `ad_ext`) VALUES (NULL, '{$_POST['adname']}', '{$_POST['adtel']}', '{$_POST['adad']}', '{$_POST['adpd']}', '{$path}', '.{$ext}')";
	
	mysqli_query($conn, $sql) or die ("ระบุที่อยู่ไปรษณีย์ไม่สำเร็จ");
	$bid = mysqli_insert_id($conn);
		
	copy($_FILES['ad_picture']['tmp_name'],"images_money/".$bid.".".$ext);	
		
	echo "<meta http-equiv=\"refresh\" content=\"2;URL=record.php\">";
			
}	
	
?>
</section>
	
</blockquote>
</body>
</html>


