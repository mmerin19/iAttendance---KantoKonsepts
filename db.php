<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "kantokonsepts_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

date_default_timezone_set('Asia/Manila');
?>