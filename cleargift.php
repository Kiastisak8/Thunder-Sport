<meta charset="utf-8">
<?php
	@session_start();
	$id3 = $_GET['id'] ;
	unset($_SESSION['gid'][$id3]) ;
	unset($_SESSION['gname'][$id3]) ;
	unset($_SESSION['gprice'][$id3]) ;
	unset($_SESSION['gdetail'][$id3]) ;
	unset($_SESSION['gpicture'][$id3]) ;
	unset($_SESSION['gitem'][$id3]) ;
	echo "<meta http-equiv=\"refresh\" content=\"0;URL=basket.php\">";

?>