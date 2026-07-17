<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<link rel="stylesheet" href="booksuccess.css">
<div class="confirmation-container">
    <h2>Booking Confirmed!</h2>
    <p>Your seats have been successfully booked.</p>
    <a href="user/userdashboard.php">Go to Dashboard</a>
</div>

