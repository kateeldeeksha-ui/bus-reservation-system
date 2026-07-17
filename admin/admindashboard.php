<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
?>

<h2>Admin Dashboard</h2>
<ul>
    <li><a href="add_bus.php">Add New Bus</a></li>
    <li><a href="manage_buses.php">Manage Buses</a></li>
    <li><a href="view_bookings.php">View All Bookings</a></li>
    <li><a href="../logout.php">Logout</a></li>
    <link rel="stylesheet" href="admin-style.css">

</ul>
