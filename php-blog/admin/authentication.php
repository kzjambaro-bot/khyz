<?php
session_start();

if (!isset($_SESSION['auth'])) {
    $_SESSION['message'] = "Login first to access the admin panel.";
    header("Location: ../index.php");
    exit(0);
} 
else {
    if ($_SESSION['auth_role'] != 1) {
        $_SESSION['message'] = "Unauthorized access.";
        header("Location: ../index.php");
        exit(0);
    }
}
?>
