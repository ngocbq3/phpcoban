<?php
//Vòng lặp
//Vòng lặp for

for ($i = 1; $i <= 10; $i++) {
    echo "$i. Xin chào thế giới <br>";
}

//Vòng lặp while
$dem = 6;

while ($dem > 1) {
    echo "$dem Số lần lặp while <br>";
    $dem--;
}

//Vòng lặp do .. while
$dem = 6;
do {
    echo "$dem. Vòng lặp do .. while <br>";
    $dem--;
} while ($dem > 1);
