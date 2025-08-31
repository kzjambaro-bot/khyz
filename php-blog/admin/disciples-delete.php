<?php
include('../db.php');

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM disciples WHERE id=$id");
header("Location: disciples-view.php");
?>
