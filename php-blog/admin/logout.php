<?php
session_start();

// Clear session variables
unset($_SESSION['auth']);
unset($_SESSION['auth_role']);
unset($_SESSION['auth_user']);

$_SESSION['message'] = "You've Successfully Logged Out";

// Redirect to login page
header("Location: ../index.php"); 
?>