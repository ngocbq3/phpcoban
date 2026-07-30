<?php

//lấy chuỗi con trong cuỗi cha sử dụng substr

echo substr("Hello world!", -6);

//Tìm vị trí chuỗi con trong chuỗi chính
$str = "Hoc lap trinh PHP";

echo "<br>";

echo strpos($str, "PHP");

//Thay thế chuỗi 

echo "<br>";
echo str_replace("PHP", "C#", $str);

//Chuyển chuỗi thành mảng

echo "<br>";
$str_array = explode(" ", $str);
print_r($str_array);

//Kiểm tra tính hợp lệ của email
echo "<br>";
$email = "longnhph12345@fpt.edu.vn";

//Kiểm tra email
if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "$email là 1 email hợp lệ";
} else {
    echo "$email không phải là 1 email hợp lệ";
}
