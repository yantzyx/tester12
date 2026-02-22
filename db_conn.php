<?php
// db_conn.php
$sname = "localhost";
$uname = "root";
$password = "";
$db_name = "zians";

$conn = mysqli_connect($sname, $uname, $password, $db_name);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to handle special characters
mysqli_set_charset($conn, "utf8mb4");
?>