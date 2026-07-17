<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
include '../includes/db.php';

$bus_id = intval($_GET['id']);
$message = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_date = $_POST['date'];

    $update = $conn->prepare("UPDATE buses SET date = ? WHERE id = ?");
    $update->bind_param("si", $new_date, $bus_id);

   if ($update->execute()) {
    header("Location: manage_buses.php?updated=1");
    exit();
} else {
    $message = "Error updating date: " . $conn->error;
}

}

// Fetch current date
$result = $conn->query("SELECT bus_name, date FROM buses WHERE id = $bus_id");
$bus = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Bus Date</title>
    <link rel="stylesheet" href="admin-style.css">
    <style>
        form {
            width: 350px;
            margin: 50px auto;
            background: #f2f2f2;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        label, input {
            display: block;
            width: 100%;
            margin-bottom: 12px;
        }
        input[type="date"] {
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            padding: 10px;
            background-color: #00796b;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }
        .message {
            text-align: center;
            margin: 10px auto;
            color: green;
        }
    </style>
</head>
<body>

<?php if ($message): ?>
    <div class="message"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<form method="POST">
    <h3>Update Date for: <br><?= htmlspecialchars($bus['bus_name']) ?></h3>

    <label>New Date:</label>
    <input type="date" name="date" value="<?= $bus['date'] ?>" min="<?= date('Y-m-d') ?>" required>


    <button type="submit">Update Date</button>
</form>

</body>
</html>
