<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="adash.css"> 
</head>
<body>

    <header>
        <h1>Admin Dashboard</h1>
    </header>

    <nav class="admin-nav">
        
        <a href="../logout.php" class="logout-btn">Logout</a>
    </nav>

    <div class="admin-container">
        <h2>Welcome, Admin!</h2>
        <p>From here, you can manage buses, bookings, and view details about trips.</p>

        <div class="dashboard-links">
            <a href="manage_buses.php">Manage Buses</a>
            <a href="add_bus.php">Add Bus</a>
            <a href="view_bookings.php">View Bookings</a>
            <a href="view_reports.php">View Reports</a>
        </div>
    </div>

</body>
</html>
