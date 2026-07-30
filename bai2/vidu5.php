<?php

//Ví dụ về break: thoát khỏi vòng lặp
for ($i = 1; $i < 100000; $i++) {
    echo "$i. Vòng lặp có break<br>";

    if ($i % 10 == 0) {
        break;
    }
}

//Ví dụ về continue: tiếp tục thực hiện
for ($i = 1; $i < 100; $i++) {
    if ($i % 2 == 0) {
        continue;
    }
    echo "$i. Vòng lặp có continue<br>";
}
