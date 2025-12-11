<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "032";

// *** เปลี่ยน $con เป็น $connect ***
$connect = mysqli_connect($host, $user, $pass, $db); 

if (!$connect) { 
    die("Database connection failed: " . mysqli_connect_error());
}
?>