<?php

//mảng kết hợp

$students = [
    ['mssv' => 'ph12345', 'name' => 'Nguyễn Văn Nam'],
    ['mssv' => 'ph12346', 'name' => 'Trần Bình Trọng'],
    ['mssv' => 'ph12347', 'name' => 'Vương Long']
];

//Truy cập phần tử

echo $students[0]['name'];
echo "<br>";
echo $students[1]['name'];
echo "<br>";
echo $students[2]['name'];
echo "<br>";

//Dùng vòng lặp
foreach ($students as $student) {
    echo "MSSV: " . $student['mssv'];
    echo " Name: " . $student['name'];
    echo "<br>";
}
