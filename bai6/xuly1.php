<?php
//Lấy dữ liệu theo phương thức get

$hoten = $_GET['hoten'];

$ngaysinh = $_GET['ngaysinh'];

$email = $_GET['email'];

$matkhau = $_GET['matkhau'];

echo "Họ tên: $hoten <br>";
echo "Ngày sinh: $ngaysinh <br>";
echo "email: $email <br>";
echo "Mật khẩu: $matkhau <br>";
