<?php
session_start();
include '../includes/db.php';

if ($_SESSION['role'] !== 'admin') {
  header("Location: ../login.php");
  exit();
}

$id = $_GET['id'] ?? 0;

// Delete related bookings first (to avoid foreign key error)
$conn->prepare("DELETE FROM bookings WHERE bus_id = ?")->execute([$id]);

// Then delete the bus
$delete = $conn->prepare("DELETE FROM buses WHERE id = ?");
$delete->bind_param("i", $id);
$delete->execute();

header("Location: manage_buses.php");
exit();
