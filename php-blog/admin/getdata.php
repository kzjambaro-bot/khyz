<?php
include('../db.php');

$data = [
    'boys' => ['Active' => 0, 'Inactive' => 0, 'Involved' => 0, 'Engaged' => 0],
    'girls' => ['Active' => 0, 'Inactive' => 0, 'Involved' => 0, 'Engaged' => 0]
];

// Query for boys
$query_boys = "SELECT status, COUNT(*) as count FROM disciples WHERE gender = 'Male' GROUP BY status";
$result_boys = mysqli_query($con, $query_boys);
while ($row = mysqli_fetch_assoc($result_boys)) {
    $data['boys'][$row['status']] = (int)$row['count'];
}

// Query for girls
$query_girls = "SELECT status, COUNT(*) as count FROM disciples WHERE gender = 'Female' GROUP BY status";
$result_girls = mysqli_query($con, $query_girls);
while ($row = mysqli_fetch_assoc($result_girls)) {
    $data['girls'][$row['status']] = (int)$row['count'];
}

// Count total boys
$total_boys_query = "SELECT COUNT(*) as total FROM disciples WHERE gender = 'Male'";
$total_boys_result = mysqli_query($con, $total_boys_query);
$total_boys = mysqli_fetch_assoc($total_boys_result)['total'];

// Count total girls
$total_girls_query = "SELECT COUNT(*) as total FROM disciples WHERE gender = 'Female'";
$total_girls_result = mysqli_query($con, $total_girls_query);
$total_girls = mysqli_fetch_assoc($total_girls_result)['total'];

$data['total_boys'] = (int)$total_boys;
$data['total_girls'] = (int)$total_girls;

echo json_encode($data);
