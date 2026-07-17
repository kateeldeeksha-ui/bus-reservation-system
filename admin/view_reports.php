<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
include '../includes/db.php';

// Get total bookings
$bookings_result = $conn->query("SELECT COUNT(*) as total_bookings FROM bookings");
$bookings_data = $bookings_result->fetch_assoc();

// Get total buses
$buses_result = $conn->query("SELECT COUNT(*) as total_buses FROM buses");
$buses_data = $buses_result->fetch_assoc();

// Get total payments
$payments_result = $conn->query("
    SELECT SUM(buses.price) AS total_payments 
    FROM bookings 
    JOIN buses ON bookings.bus_id = buses.id
");
if (!$payments_result) {
    die("SQL Error: " . $conn->error);
}
$payments_data = $payments_result->fetch_assoc();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Reports</title>
    <link rel="stylesheet" href="reports.css">
</head>
<body>
    <header>
        <h1>Admin - Reports</h1>
    </header>

    <nav class="admin-nav">
        <a href="index.php" class="dashboard-btn">Dashboard</a>
        <a href="../logout.php" class="logout-btn">Logout</a>
    </nav>

    <div class="admin-container">
        <h2>System Overview</h2>
        <ul>
            <li><strong>Total Bookings:</strong> <?= $bookings_data['total_bookings'] ?></li>
            <li><strong>Total Buses:</strong> <?= $buses_data['total_buses'] ?></li>
            <li><strong>Total Payments:</strong> ₹<?= $payments_data['total_payments'] ?? 0 ?></li>

        </ul>
    </div>
</body>
</html>
