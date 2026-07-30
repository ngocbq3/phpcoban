<?php

//Biến toàn cục
$varGlobal = 10;

function getGlobal()
{
    global $varGlobal;
    echo "Biến toàn cục: $varGlobal";
    //Biến cục bộ
    $varLocal = "Tôi là biến cục bộ chỉ được sử dụng ở trong hàm này";
}

//gọi hàm
getGlobal();
