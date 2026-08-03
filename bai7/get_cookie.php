<?php

//sử dụng cookie $_COOKIE
//kiểm tra cookie
if (isset($_COOKIE['username']) && isset($_COOKIE['email'])) {
    echo "Chào mừng <b>" . $_COOKIE['username'] . "</b> đến với website <br>";
    echo "<a href='del_cookie.php'>Hủy cookie</a>";
} else {
    echo "Chưa có username nào được tạo";
}
