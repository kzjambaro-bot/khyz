<?php
session_start();
include('../db.php');
include('includes/header.php');
include('authentication.php');

$user_id = $_SESSION['auth_user']['user_id'];

$query = "SELECT * FROM disciples WHERE created_by = '$user_id'";
$result = mysqli_query($con, $query);
?>
