<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "project_store";

$conn = new mysqli("localhost", "root", "", "project_store");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

