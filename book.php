<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: user/login.php");
    exit();
}
$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM buses WHERE available_seats > 0 AND date >= CURDATE()";
$result = $conn->query($sql);

if (!$result) {
    die("Query failed: " . $conn->error);
}
?>
<link rel="stylesheet" href="book.css">
<h2>Select a Bus to Book</h2>
<table border="1">
  <tr>
    <th>Bus Name</th>
    <th>Route</th>
    <th>Date</th>
    <th>Seats Available</th>
    <th>Price</th>
    <th>Action</th>
  </tr>
  <?php while ($bus = $result->fetch_assoc()): ?>
    <tr>
      <td><?= $bus['bus_name'] ?></td>
      <td><?= $bus['from_location'] ?> → <?= $bus['to_location'] ?></td>
      <td><?= $bus['date'] ?></td>
      <td><?= $bus['available_seats'] ?></td>
      <td>₹<?= $bus['price'] ?></td>

      <td>
        <form method="get" action="user/process_booking.php">
          <input type="hidden" name="bus_id" value="<?= $bus['id'] ?>">
          <input type="number" name="seats" min="1" max="<?= $bus['available_seats'] ?>" value="1" required>
          <button type="submit">Book Now</button>
        </form>
      </td>
    </tr>
  <?php endwhile; ?>
</table>
