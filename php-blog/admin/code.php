<?php
session_start();
include('../db.php'); // Make sure this file sets $con

if (!$con) {
    die("Database connection failed.");
}

// SAVE DISCIPLE
if (isset($_POST['save_disciple'])) {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $course = mysqli_real_escape_string($con, $_POST['course']);
    $year_level = mysqli_real_escape_string($con, $_POST['year']);
    $discipler = mysqli_real_escape_string($con, $_POST['discipler']);
    $status = mysqli_real_escape_string($con, $_POST['status']);
    $gns = mysqli_real_escape_string($con, $_POST['gns']);
    $bcl = mysqli_real_escape_string($con, $_POST['bcl']);
    $evangelism_101 = mysqli_real_escape_string($con, $_POST['evangelism_101']);
    $disciple_making_101 = mysqli_real_escape_string($con, $_POST['disciple_making_101']);
    $evangelism = mysqli_real_escape_string($con, $_POST['evangelism']);
    $gender = mysqli_real_escape_string($con, $_POST['gender']);
    $how_to_share_jca = isset($_POST['how_to_share_jca']) ? 1 : 0;

     $query = "INSERT INTO disciples 
        (name, course, year_level, discipler, status, gns, bcl, evangelism_101, disciple_making_101, evangelism, gender, how_to_share_jca) 
        VALUES 
        ('$name', '$course', '$year_level', '$discipler', '$status', '$gns', '$bcl', '$evangelism_101', '$disciple_making_101', '$evangelism', '$gender', '$how_to_share_jca')";

    $query_run = mysqli_query($con, $query);

        if ($query_run) {
        $_SESSION['message'] = "Disciple Added Successfully!";
        if ($_POST['gender'] === 'Female') {
            header("Location: disciples-viewgirls.php");
        } else {
            header("Location: disciples-view.php");
        }
        exit(0);
    } else {
        $_SESSION['message'] = "Something went wrong. Please try again.";
        if ($_POST['gender'] === 'Female') {
            header("Location: disciples-viewgirls.php");
        } else {
            header("Location: disciples-view.php");
        }
        exit(0);
    }
}

// DELETE DISCIPLE
if (isset($_POST['delete_disciple'])) {
    $delete_id = mysqli_real_escape_string($con, $_POST['delete_id']);

    // Optional: check if disciple exists before deleting
    $check = mysqli_query($con, "SELECT * FROM disciples WHERE id = '$delete_id'");
    if (mysqli_num_rows($check) > 0) {
        $delete_query = "DELETE FROM disciples WHERE id = '$delete_id'";
        $delete_run = mysqli_query($con, $delete_query);

        if ($delete_run) {
            $_SESSION['message'] = "Disciple deleted successfully";
        } else {
            $_SESSION['message'] = "Error deleting disciple";
        }
    } else {
        $_SESSION['message'] = "Disciple not found";
    }

    header("Location: disciples-view.php");
    exit(0);
}
?>
