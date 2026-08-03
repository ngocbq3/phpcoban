<?php

//hủy cookie
setcookie('username', '', time() - 3600);
setcookie('email', '', time() - 3600);

?>

<a href="get_cookie.php">Xem cookie</a>