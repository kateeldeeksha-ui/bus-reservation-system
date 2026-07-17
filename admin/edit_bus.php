<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
include '../includes/db.php';

if (!isset($_GET['id'])) {
    header("Location: manage_buses.php");
    exit();
}
if (isset($_SESSION['success_message'])) {
    $message = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}

$bus_id = intval($_GET['id']);
$message = "";

// Fetch existing bus details
$stmt = $conn->prepare("SELECT * FROM buses WHERE id = ?");
$stmt->bind_param("i", $bus_id);
$stmt->execute();
$result = $stmt->get_result();
$bus = $result->fetch_assoc();

if (!$bus) {
    echo "Bus not found.";
    exit();
}

// Handle update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bus_name = $_POST['bus_name'];
    $from = $_POST['from_location'];
    $to = $_POST['to_location'];
    $departure = $_POST['departure_time'];
    $arrival = $_POST['arrival_time'];
    $date = $_POST['date'];
    $seats = intval($_POST['seats']);
    $price = intval($_POST['price']);

    $stmt = $conn->prepare("UPDATE buses SET bus_name=?, from_location=?, to_location=?, departure_time=?, arrival_time=?, date=?, total_seats=?, available_seats=?, price=? WHERE id=?");
    $stmt->bind_param("ssssssiiii", $bus_name, $from, $to, $departure, $arrival, $date, $seats, $seats, $price, $bus_id);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Bus updated successfully!";
        header("Location: manage_buses.php");
        exit();
    } else {
        $message = "Error updating bus.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Bus</title>
    <link rel="stylesheet" href="addbus.css">
</head>
<body>
<a href="manage_buses.php" class="back-button">← Back</a>
<h2>Edit Bus</h2>

<?php if (!empty($message)): ?>
    <p style="color: red;"><?= $message ?></p>
<?php endif; ?>

<form method="POST">
    <input type="text" name="bus_name" value="<?= htmlspecialchars($bus['bus_name']) ?>" required>
    <input type="text" name="from_location" value="<?= htmlspecialchars($bus['from_location']) ?>" required>
    <input type="text" name="to_location" value="<?= htmlspecialchars($bus['to_location']) ?>" required>
    <input type="text" name="departure_time" value="<?= htmlspecialchars($bus['departure_time']) ?>" required>
    <input type="text" name="arrival_time" value="<?= htmlspecialchars($bus['arrival_time']) ?>" required>
    <input type="date" name="date" value="<?= htmlspecialchars($bus['date']) ?>" required>
    <input type="number" name="seats" value="<?= htmlspecialchars($bus['total_seats']) ?>" min="1" required>
    <input type="number" name="price" value="<?= htmlspecialchars($bus['price']) ?>" min="1" required>
    <button type="submit">Update Bus</button>
</form>
</body>
</html>
