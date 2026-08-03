<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('location: login.php');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
</head>

<body>
    Chào mừng <b><?= $_SESSION['username'] ?></b> đến với website của chúng tôi
    <br>
    <a href="logout.php">Thoát</a>
</body>

</html>