<?php

//Mảng trong php
$arr = [1, 2, 3];

$arr1 = [5, 5.5, 7, 'Hello'];

//In mảng
echo "<pre>";
print_r($arr);

print_r($arr1);
echo "</pre>";

//Vòng lặp foreach
//In ra từng phần tử của mảng arr1
foreach ($arr1 as $key => $item) {
    echo "Phần tử $key: có giá trị $item <br>";
}

//Vòng for cho mảng
$total_item_array = count($arr1);
for ($i = 0; $i < $total_item_array; $i++) {
    echo "Phần tử $i có giá trị: " . $arr1[$i] . "<br>";
}
