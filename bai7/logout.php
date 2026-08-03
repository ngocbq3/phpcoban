<?php

session_start();

session_destroy();

//Chuyển trang sang trang login
header('location: login.php');
