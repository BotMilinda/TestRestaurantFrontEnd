<?php

//start session
session_start();

define('SITEURL', 'http://localhost/restaurant/');
define('LOCALHOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'food_order');

$conn = mysqli_connect(LOCALHOST,DB_USERNAME,DB_PASSWORD) or die(mysqli_error($conn));//database connectiom
$db_select = mysqli_select_db($conn, DB_NAME) or die(mysqli_error($conn));//selecting database
?>