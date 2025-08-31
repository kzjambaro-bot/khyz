<?php
session_start();
include('../db.php');
include('authentication.php');

$user_id = $_SESSION['auth_user']['user_id'];
$id = intval($_GET['id']);

// Check ownership
$check = mysqli_query($con, "SELECT * FROM disciples WHERE id = $id AND created_by = '$user_id'");
if (mysqli_num_rows($check) == 0) {
    $_SESSION['message'] = "Unauthorized action!";
    header("Location: index.php");
    exit(0);
}

$row = mysqli_fetch_assoc($check);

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

    $query = "UPDATE disciples SET 
        name='$name', course='$course', status='$status', gns='$gns', bcl='$bcl',
        evangelism_101='$evangelism_101', disciple_making_101='$disciple_making_101',
        how_to_share_jca='$how_to_share_jca', evangelism='$evangelism'
        WHERE id='$id' AND created_by='$user_id'";

    if (mysqli_query($con, $query)) {
        $_SESSION['message'] = "Disciple updated successfully!";
        header("Location: index.php");
        exit(0);
    } else {
        $_SESSION['message'] = "Error updating disciple!";
        header("Location: index.php");
        exit(0);
    }
}
?>
