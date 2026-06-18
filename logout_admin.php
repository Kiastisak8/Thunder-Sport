<?php session_start() ;
       unset($_SESSION['aid']);
       unset($_SESSION['aname']);

	echo "กำลังออกจากระบบ กรุณารอสักครู่....";
	echo "<meta http-equiv=\"refresh\" content=\"2;URL=login_admin.php\">";
	//header("Location: index.php");

?>