<?php

//làm việc với cooke
setcookie('username', 'Admin', time() + 60 * 60); //đặt thời gian tồn tại của cookie là 1 giờ
setcookie('email', 'admin@gmail.com', time() + 60 * 60);

?>
<a href="get_cookie.php">Xem cookie</a>