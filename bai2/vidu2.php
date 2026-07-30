<?php

//Cấu trúc điều khiển
$diem = 8.5;

if ($diem >= 9) {
    echo "Đạt loại học lực xuất sắc";
} else if ($diem >= 8) {
    echo "Đạt loại học lực giỏi";
} elseif ($diem >= 7 && $diem < 8) {
    echo "Đạt loại học lực khá";
} elseif ($diem >= 5 && $diem < 7) {
    echo "Đạt loại học lực TB";
} else {
    echo "Đạt loại học lực yếu";
}
