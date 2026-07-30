<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php

    $students = [
        ['mssv' => 'ph12345', 'name' => 'Nguyễn Văn Nam'],
        ['mssv' => 'ph12346', 'name' => 'Trần Bình Trọng'],
        ['mssv' => 'ph12347', 'name' => 'Vương Long']
    ];

    

    ?>

    
    <table border="1">
        <tr>
            <th>MSSV</th>
            <th>Name</th>
        </tr>

        <?php foreach ($students as $student) : ?>
            <tr>
                <td><?= $student['mssv'] ?></td>
                <td><?php echo $student['name'] ?></td>
            </tr>
        <?php endforeach ?>
    </table>
</body>

</html>