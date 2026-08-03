<?php
session_start();

//Kiểm tra session
if (isset($_SESSION['username']) & isset($_SESSION['email'])) {
    echo "Xin chào <b>" . $_SESSION['username'] . "</b> đến với website <br>";
    echo "<a href='del_session.php'>Hủy session</a>";
} else {
    echo "Chưa có username nào được tạo";
}
