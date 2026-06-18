<?php
@session_start();

unset($_SESSION['sid']) ;
unset($_SESSION['sname']) ;
unset($_SESSION['sprice']) ;
unset($_SESSION['sdetail']) ;
unset($_SESSION['spicture']) ;
unset($_SESSION['sitem']) ;

unset($_SESSION['gid']) ;
unset($_SESSION['gname']) ;
unset($_SESSION['gprice']) ;
unset($_SESSION['gdetail']) ;
unset($_SESSION['gpicture']) ;
unset($_SESSION['gfitem']) ;


echo"<script language=\"JavaScript\">";
echo"alert('✅✅ยืนยันการสั่งซื้อเรียบร้อย รอติดตามการจัดส่ง')";
echo"</script>";
echo "<meta http-equiv=\"refresh\" content=\"2;URL=basket.php\">";

?>
<meta charset="utf-8">
