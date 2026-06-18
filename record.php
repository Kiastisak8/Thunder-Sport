<?php
session_start();
	
if (!isset($_SESSION['cususer'])) {
        $_SESSION['msg'] = "You must log in first";
    }

    if (isset($_GET['logout'])) {
        session_destroy();
        unset($_SESSION['cususer']);
        
    }
?>
<meta charset="utf-8">
<?php

	include("connectdb.php");
		   

	foreach($_SESSION['sid'] as $pid) {
			$sum[$pid] = $_SESSION['sprice'][$pid] * $_SESSION['sitem'][$pid] ;
			@$total += $sum[$pid] ;
	}

	foreach($_SESSION['gid'] as $gfid) {
		$sum[$gfid] = $_SESSION['gprice'][$gfid] * $_SESSION['gitem'][$gfid] ;
		@$gtotal += $sum[$gfid] ;
		}

	( @$alltotal += $gtotal + $total ) ;

			
	$sql = "insert into `orders` values('', '$alltotal', CURRENT_TIMESTAMP,'⚠ รอตรวจสอบ' ,'".$_SESSION['cususer']."');" ;
	mysqli_query($conn, $sql) or die ("insert error") ;
	$id = mysqli_insert_id($conn);
	
	foreach($_SESSION['sid'] as $pid) {
		$sql2 = "insert into orders_detail values('', '$id', '".$_SESSION['sid'][$pid]."', '".$_SESSION['sitem'][$pid]."','".$sum[$pid]."');" ;
		mysqli_query($conn, $sql2);
	}

	foreach($_SESSION['gid'] as $gfid) {
		$sql3 = "insert into gift_detail values('', '$id', '".$_SESSION['gid'][$gfid]."', '".$_SESSION['gitem'][$gfid]."','".$sum[$gfid]."');" ;
		mysqli_query($conn, $sql3);
	}



	
 // ตัดสต็อกสิค้า
	foreach($_SESSION['sid'] as $pid) {
		$sql4 = "update product set amount= amount - '" .$_SESSION['sitem'][$pid]. "'
		where p_id= '" .$_SESSION['sid'][$pid]. "'" ;
		mysqli_query($conn, $sql4);
	}

	
echo "<meta http-equiv=\"refresh\" content=\"0;URL=order_alert.php\">";


