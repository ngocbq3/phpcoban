<?php
//Để bắt đầu làm việc với session

session_start();

//Tạo session
$_SESSION['username'] = "admin";
$_SESSION['email'] = "admin@gmail.com";

?>
<a href="get_session.php">kiểm tra session</a>