<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['auth'])) {
    $_SESSION['message'] = "Login first to access this page.";
    header("Location: ../index.php");
    exit(0);
}
?>
