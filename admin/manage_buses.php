<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
if (isset($_GET['updated']) && $_GET['updated'] == 1) {
    $message = "Bus date updated successfully.";
}

include '../includes/db.php';

$message = "";

if (isset($_GET['delete'])) {
    $bus_id = intval($_GET['delete']);

    // Check if the bus has any bookings
    $bookingCheck = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE bus_id = $bus_id");
    $bookingData = $bookingCheck->fetch_assoc();

    // Check if the bus date is in the past
    $dateCheck = $conn->query("SELECT date FROM buses WHERE id = $bus_id");
    $busData = $dateCheck->fetch_assoc();
    $busDate = $busData['date'];

    if (strtotime($busDate) < strtotime(date('Y-m-d'))) {
        $message = "Cannot delete a bus with a past date.";
    } elseif ($bookingData['total'] > 0) {
        $message = "Cannot delete bus. It has existing bookings.";
    } else {
        if ($conn->query("DELETE FROM buses WHERE id=$bus_id") === TRUE) {
            $message = "Bus deleted successfully.";
        } else {
            $message = "Error deleting bus: " . $conn->error;
        }
    }
}


$result = $conn->query("SELECT * FROM buses");
?>

<!DOCTYPE html>

<html>
<head>
    <title>Manage Buses</title>
    <link rel="stylesheet" href="admin-style.css">
    <link rel="stylesheet" href="manage.css">
    <style>
        .popup-modal {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.3);
            display: flex;
            justify-content: center;
            align-items: center;
            animation: fadeIn 0.3s ease-in-out;
            z-index: 999;
        }

```
    .popup-content {
        background: linear-gradient(135deg, #e0f7fa, #b2ebf2);
        padding: 25px 40px;
        border-radius: 12px;
        text-align: center;
        animation: slideIn 0.4s ease;
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }

    .popup-content p {
        font-size: 17px;
        color: #004d40;
        margin-bottom: 15px;
    }

    .popup-content button {
        background-color: #00796b;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
    }

    .popup-content button:hover {
        background-color: #004d40;
    }

    @keyframes fadeIn {
        from { opacity: 0 }
        to { opacity: 1 }
    }

    @keyframes slideIn {
        from { transform: translateY(-20px); opacity: 0 }
        to { transform: translateY(0); opacity: 1 }
    }
</style>
```

</head>
<body>
<a href="index.php" class="back-button">← Back to Dashboard</a>
<h2>Manage Buses</h2>

<table border="1">
    <tr>
        <th>ID</th><th>Name</th><th>Route</th><th>Timings</th><th>Date</th><th>Seats</th><th>Price</th><th>Actions</th>
    </tr>
   <?php while($row = $result->fetch_assoc()): ?>
<tr style="<?= (strtotime($row['date']) < strtotime(date('Y-m-d'))) ? 'background-color: #ffdddd;' : '' ?>">
    <td><?= $row['id'] ?></td>
    <td><?= $row['bus_name'] ?></td>
    <td><?= $row['from_location'] ?> → <?= $row['to_location'] ?></td>
    <td><?=$row['departure_time']?> → <?=$row['arrival_time']?></td>
    <td><?= $row['date'] ?></td>
    <td><?= $row['available_seats'] ?>/<?= $row['total_seats'] ?></td>
    <td><?= $row['price'] ?></td>
    <td>
       <?php if (strtotime($row['date']) < strtotime(date('Y-m-d'))): ?>
    <a href="update_bus.php?id=<?= $row['id'] ?>">Update</a>
<?php else: ?>
    <a href="#" onclick="confirmDelete(<?= $row['id'] ?>)">Delete</a>
<?php endif; ?>

    </td>
</tr>
<?php endwhile; ?>

</table>

<?php if (!empty($message)): ?>

<div class="popup-modal" id="popup">
    <div class="popup-content">
        <p><?= htmlspecialchars($message); ?></p>
        <button onclick="document.getElementById('popup').style.display='none'">OK</button>
    </div>
</div>
<?php endif; ?>
<!-- Confirmation Popup -->
<div id="confirmModal" class="popup-modal" style="display: none;">
  <div class="popup-content">
    <p>Are you sure you want to delete this bus?</p>
    <button id="confirmYes">Yes, Delete</button>
    <button onclick="closeConfirm()">Cancel</button>
  </div>
</div>

<script>
  let deleteBusId = null;

  function confirmDelete(id) {
    deleteBusId = id;
    document.getElementById('confirmModal').style.display = 'flex';
  }

  function closeConfirm() {
    document.getElementById('confirmModal').style.display = 'none';
    deleteBusId = null;
  }

  document.getElementById('confirmYes').onclick = function () {
    if (deleteBusId !== null) {
      window.location.href = "?delete=" + deleteBusId;
    }
  };
</script>

</body>
</html>