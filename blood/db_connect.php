<?php
$servername = "blooddata";
$username = "root"; 
$password = "root"; 
$dbname = "bmce_blood_donation";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
