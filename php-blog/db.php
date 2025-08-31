<?php
$host = "localhost";
$username = "root";
$password = ""; // Default for XAMPP
$database = "blog"; // CHANGE THIS to your real database name

$con = mysqli_connect($host, $username, $password, $database);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
