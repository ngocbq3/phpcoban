<?php
//Mảng trong PHP

//Mảng chỉ số
$arr1 = [2, 4, 6, 7, 13];

//mảng có key
$arr2 = [
    '2' => 10,
    'email' => 'admin@gmail.com',
    'name'  => 'Admin'
];

echo "<pre>";

print_r($arr1);
print_r($arr2);

//Truy cập phần tử mảng $arr1 có giá trị là 7
echo $arr1[3];
echo "<br>";

//Truy cập phần tử email trong mảng $arr2
echo $arr2['email'];


$search = array_search(6, $arr1);
echo "<br>";
echo ($search);
