<?php

$str = "Chào mừng đến với lớp học PHP cơ bản";
echo $str . "<br>";
//lấy chuỗi con
echo substr($str, 0, 5);

echo "<br>";

//Thay thế chuỗi
echo str_replace("PHP", "C#", $str);
echo "<br>";

//chuỗi ký tự in thường
echo strtolower($str);
echo "<br>";

//Chuỗi ký tự in hoa
echo strtoupper($str);
