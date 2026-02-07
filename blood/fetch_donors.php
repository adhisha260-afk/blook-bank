<?php
include 'db_connect.php';

header('Content-Type: application/json');

$query = "SELECT name, dept, year, last_donated FROM donors ORDER BY id DESC";
$result = $conn->query($query);

$donors = [];

while ($row = $result->fetch_assoc()) {
    $donors[] = $row;
}

echo json_encode($donors);
?>
