<?php
session_start();
include 'includes/db.php';

$from = trim(ucwords(strtolower($_GET['from'])));
$to = trim(ucwords(strtolower($_GET['to'])));
$date = $_GET['date'];


$sql = "SELECT * FROM buses WHERE from_location=? AND to_location=? AND date=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $from, $to, $date);
$stmt->execute();
$result = $stmt->get_result();
?>
<head>
  <style>
.popup-modal {
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  animation: fadeIn 0.3s ease-in-out;
  z-index: 9999;
}

.popup-content {
  background: linear-gradient(135deg,rgb(236, 222, 140),rgb(236, 199, 76));
  padding: 25px 35px;
  text-align: center;
  border-radius: 12px;
  box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
  color: #004d40;
  animation: slideIn 0.4s ease-out;
}

.popup-content p {
  margin-bottom: 15px;
  font-size: 18px;
  color:rgb(9, 6, 51);
}

.popup-content button {
  background-color: #00796b;
  color: white;
  border: none;
  padding: 10px 20px;
  border-radius: 8px;
  font-size: 16px;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.popup-content button:hover {
  background-color: #004d40;
}

@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

@keyframes slideIn {
  from { transform: translateY(-20px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}

</style>
<link rel="stylesheet" href="search.css">
</head>
<body>
<h2>Available Buses</h2>
<?php if ($result->num_rows > 0): ?>
  <table border="1">
    <tr>
      <th>Bus Name</th><th>Departure</th><th>Arrival</th><th>Available Seats</th><th>Action</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['bus_name'] ?></td>
        <td><?= $row['departure_time'] ?></td>
        <td><?= $row['arrival_time'] ?></td>
        <td><?= $row['available_seats'] ?></td>
        <td>
          <form method="GET" action="user/register.php">
            <input type="hidden" name="bus_id" value="<?= $row['id'] ?>">
            <input type="number" name="seats" value="1" min="1" max="<?= $row['available_seats'] ?>" required>
            <button type="submit">Book Now</button>
          </form>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
<?php else: ?>
<div id="popup" class="popup-modal">
  <div class="popup-content">
    <p>No buses available for the selected route and date.</p>
    <button onclick="redirectToHome()">OK</button>
  </div>
</div>

<script>
  function redirectToHome() {
    window.location.href = 'index.php';
  }
</script>
<?php endif; ?>


  
</body>

