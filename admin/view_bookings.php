<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
include '../includes/db.php';

$sql = "SELECT b.id, u.name as user, bs.bus_name, bs.from_location, bs.to_location, bs.price, b.seats_booked, b.booking_date, b.payment_status, b.discount_applied 
        FROM bookings b
        JOIN users u ON b.user_id = u.id
        JOIN buses bs ON b.bus_id = bs.id
        ORDER BY b.booking_date DESC";
$result = $conn->query($sql);
?>
<a href="index.php" class="back-button">← Back to Dashboard</a>
<h2>All Bookings</h2>
<link rel="stylesheet" href="bookings.css">
<div class="table-container">
<table border="1" cellpadding="8" cellspacing="0" style="border-collapse: collapse; width: 100%;">
    <tr>
        <th>ID</th>
        <th>User</th>
        <th>Bus</th>
        <th>Route</th>
        <th>Seats</th>
        <th>Original Price (Per Seat)</th>
        <th>Total Amount (Before Discount)</th>
        <th>Discount Applied</th>
        <th>Discount Amount</th>
        <th>Final Price Paid</th>
        <th>Booking Date</th>
        <th>Payment Status</th>
    </tr>
    <?php while($row = $result->fetch_assoc()):
        $originalPrice = (float)$row['price'];
        $seats = (int)$row['seats_booked'];
        $totalAmount = $originalPrice * $seats;
        $discountApplied = (bool)$row['discount_applied'];
        $discountAmount = $discountApplied ? $totalAmount * 0.20 : 0; // Assuming 20% discount only if discount_applied=1
        $finalPrice = $totalAmount - $discountAmount;
    ?>
    <tr>
        <td><?= htmlspecialchars($row['id']) ?></td>
        <td><?= htmlspecialchars($row['user']) ?></td>
        <td><?= htmlspecialchars($row['bus_name']) ?></td>
        <td><?= htmlspecialchars($row['from_location']) ?> → <?= htmlspecialchars($row['to_location']) ?></td>
        <td><?= $seats ?></td>
        <td>₹<?= number_format($originalPrice, 2) ?></td>
        <td>₹<?= number_format($totalAmount, 2) ?></td>
        <td style="color: <?= $discountApplied ? 'green' : 'red' ?>;">
            <?= $discountApplied ? 'Yes' : 'No' ?>
        </td>
        <td>₹<?= number_format($discountAmount, 2) ?></td>
        <td>₹<?= number_format($finalPrice, 2) ?></td>
        <td><?= htmlspecialchars($row['booking_date']) ?></td>
        <td style="color: <?= $row['payment_status'] === 'Paid' ? 'green' : 'red' ?>;">
            <?= htmlspecialchars($row['payment_status']) ?>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</div>
