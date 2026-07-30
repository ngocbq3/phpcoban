<?php

//Lấy dữ liệu của form sử dụng phương thức post

$hoten = htmlspecialchars($_POST['hoten']) ;

$ngaysinh = $_POST['ngaysinh'];

$email = $_POST['email'];

$matkhau = $_POST['matkhau'];

echo "Họ tên: $hoten <br>";
echo "Ngày sinh: $ngaysinh <br>";
echo "email: $email <br>";
echo "Mật khẩu: $matkhau <br>";



