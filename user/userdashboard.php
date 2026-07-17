<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user's bookings with price and payment status
$stmt = $conn->prepare("SELECT bookings.id AS booking_id, buses.bus_name, buses.from_location, buses.to_location, buses.date, 
                        bookings.seats_booked, bookings.payment_status, bookings.discount_applied, buses.price 
                        FROM bookings 
                        JOIN buses ON bookings.bus_id = buses.id 
                        WHERE bookings.user_id = ?");

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

?>
<link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Roboto', sans-serif;
        background: linear-gradient(135deg, #e0f7fa, #fff);
        margin: 20px;
        text-align: center;
    }
.no-bookings-message {
    background-color:rgb(235, 251, 255);
    color:rgb(40, 79, 198);
    border: 1px solid rgb(154, 239, 174);
    padding: 20px;
    border-radius: 10px;
    width: 60%;
    margin: 40px auto;
    font-size: 18px;
    font-weight: 500;
    box-shadow: 0 0 10px rgba(198, 40, 40, 0.2);
}
    h2, h3 {
        color:rgb(4, 46, 87);
    }

    table {
        width: 90%;
        margin: 30px auto;
        border-collapse: collapse;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        border-radius: 12px;
        overflow: hidden;
        background-color: #ffffff;
    }

    th, td {
    padding: 15px;
    text-align: center;
    transition: background-color 0.3s ease;
    color: #2c3e50; /* Dark text for contrast */
    font-size: 16px;
}


    th {
        background-color: #00796b;
        color: white;
        font-weight: 600;
    }

    tr:nth-child(even) {
        background-color: #f1f1f1;
    }

    tr:hover {
        background-color: #c8e6c9;
        transform: scale(1.01);
        transition: all 0.3s ease;
    }

    button {
        background: #00796b;
        color: white;
        padding: 8px 14px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    button:hover {
        background: #004d40;
    }

    a {
        color: #00796b;
        text-decoration: none;
        font-weight: bold;
        margin: 0 10px;
    }

    a:hover {
        text-decoration: underline;
    }

    .status-paid {
        color: green;
        font-weight: bold;
    }
</style>

<link rel="stylesheet" href="dashboard.css">

<h2>Welcome, <?= $_SESSION['user_name']; ?>!</h2>

<a href="../book.php">Start Booking</a> | 
<a href="../logout.php">Logout</a>

<h3>Your Bookings</h3>

<?php if ($result->num_rows > 0): ?>
<table border="1">
    <tr>
        <th>Bus</th>
        <th>Route</th>
        <th>Date</th>
        <th>Seats Booked</th>
        <th>Total Price</th>
        <th>Discount Applied</th>
        <th>Status</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
<?php
    $original_total = $row['seats_booked'] * $row['price'];
    $discount = $row['discount_applied'] ? $original_total * 0.20 : 0;
    $final_total = $original_total - $discount;
?>
<tr>
    <td><?= htmlspecialchars($row['bus_name']) ?></td>
    <td><?= htmlspecialchars($row['from_location']) ?> → <?= htmlspecialchars($row['to_location']) ?></td>
    <td><?= htmlspecialchars($row['date']) ?></td>
    <td><?= $row['seats_booked'] ?></td>
    <td>
        <?php if ($row['discount_applied']): ?>
            <span style="text-decoration: line-through; color: #888;">₹<?= number_format($original_total, 2) ?></span>
            <br>
            <span style="color: green;">₹<?= number_format($final_total, 2) ?></span>
        <?php else: ?>
            ₹<?= number_format($original_total, 2) ?>
        <?php endif; ?>
    </td>
    <td>
        <?php if ($row['discount_applied']): ?>
            <span style="color: green;">20% Off</span>
        <?php else: ?>
            -
        <?php endif; ?>
    </td>
    <td>
        <?php if ($row['payment_status'] === 'Paid'): ?>
            <span class="status-paid">Paid</span>
        <?php else: ?>
            <form method="POST" action="payment.php" style="display:inline;">
                <input type="hidden" name="booking_id" value="<?= $row['booking_id'] ?>">
                <button type="submit">Pay Now</button>
            </form>
        <?php endif; ?>
    </td>
</tr>
<?php endwhile; ?>

</table>
<?php else: ?>
    <div class="no-bookings-message">
        🚌 You have no bookings yet. <br>
    </div>
<?php endif; ?>

