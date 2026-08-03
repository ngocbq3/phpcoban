<?php
session_start();

//Xóa từng session
unset($_SESSION['username']);
unset($_SESSION['email']);

//Xóa toàn bộ
session_destroy();
?>

<a href="get_session.php">Kiểm tra session</a>