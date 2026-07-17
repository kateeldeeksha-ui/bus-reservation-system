<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$bus_id = $_GET['bus_id'];
$seats = $_GET['seats'];

// Get available seats
$check = $conn->prepare("SELECT available_seats FROM buses WHERE id=?");
$check->bind_param("i", $bus_id);
$check->execute();
$result = $check->get_result();
$bus = $result->fetch_assoc();

if ($bus['available_seats'] < $seats) {
    die("Not enough seats available.");
}

// Insert booking
$insert = $conn->prepare("INSERT INTO bookings (user_id, bus_id, seats_booked) VALUES (?, ?, ?)");
$insert->bind_param("iii", $user_id, $bus_id, $seats);
$insert->execute();

// Update seats
$update = $conn->prepare("UPDATE buses SET available_seats = available_seats - ? WHERE id=?");
$update->bind_param("ii", $seats, $bus_id);
$update->execute();

header("Location: ../booking_success.php");
exit();
