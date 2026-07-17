<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "bus_reservation"; // use your DB name

$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
