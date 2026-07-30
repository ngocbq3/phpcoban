<?php

//Hàm trả về giá trị
function getSum($num1, $num2)
{
    $sum = $num1 + $num2;
    return $sum;
}

//Lời gọi hàm
$num1 = 19;
$num2 = 80;
echo getSum($num1, $num2);
