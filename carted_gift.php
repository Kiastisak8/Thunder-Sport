<?php 
	session_start();
	include("connectdb.php");
	$sql = "select * from gift where g_id='".@$_GET['id']."' ";
	$rs = mysqli_query($conn, $sql) ;
	$data = mysqli_fetch_array($rs);
	@$id = $_GET['id'] ;

		$_SESSION['gid'][$id] = $data['g_id'];
		$_SESSION['gname'][$id] = $data['g_name'];
		$_SESSION['gprice'][$id] = $data['g_price'];
		$_SESSION['gdetail'][$id] = $data['g_detail'];
		$_SESSION['gpicture'][$id] = $data['g_picture'];
		$_SESSION['gext'][$id] = $data['g_ext'];
		@$_SESSION['gitem'][$id]++;   
		
        echo "<meta http-equiv=\"refresh\" content=\"0;URL=basket.php\">";

?>