<?php
session_start();
include('../db.php');
include('authentication.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $course = mysqli_real_escape_string($con, $_POST['course']);
    $status = mysqli_real_escape_string($con, $_POST['status']);
    $gns = mysqli_real_escape_string($con, $_POST['gns']);
    $bcl = mysqli_real_escape_string($con, $_POST['bcl']);
    $evangelism_101 = mysqli_real_escape_string($con, $_POST['evangelism_101']);
    $disciple_making_101 = mysqli_real_escape_string($con, $_POST['disciple_making_101']);
    $how_to_share_jca = isset($_POST['how_to_share_jca']) ? 'Yes' : 'No';
    $evangelism = mysqli_real_escape_string($con, $_POST['evangelism']);

    $created_by = $_SESSION['auth_user']['user_id'];

    $query = "INSERT INTO disciples 
        (name, course, status, gns, bcl, evangelism_101, disciple_making_101, how_to_share_jca, evangelism, created_by) 
        VALUES 
        ('$name', '$course', '$status', '$gns', '$bcl', '$evangelism_101', '$disciple_making_101', '$how_to_share_jca', '$evangelism', '$created_by')";

    if (mysqli_query($con, $query)) {
        $_SESSION['message'] = "Disciple added successfully!";
        header("Location: index.php");
        exit(0);
    } else {
        $_SESSION['message'] = "Error adding disciple!";
        header("Location: index.php");
        exit(0);
    }
}
?>
