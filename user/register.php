<?php
session_start();
include '../includes/db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"];

    // Check if user already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $_SESSION['popup_message'] = 'User already exists. Please login.';
header("Location: login.php");
exit();

    }

    // Register the user
    $name = $_POST["name"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $password);

    if ($stmt->execute()) {
        $_SESSION['user_id'] = $stmt->insert_id;
        $_SESSION['user_name'] = $name;

        // Redirect based on booking status
        if (isset($_SESSION['pending_bus_id']) && isset($_SESSION['pending_seats'])) {
            $bus_id = $_SESSION['pending_bus_id'];
            $seats = $_SESSION['pending_seats'];
            unset($_SESSION['pending_bus_id'], $_SESSION['pending_seats']); // clear after use
            header("Location: book.php?bus_id=$bus_id&seats=$seats");
            exit();
        } else {
            header("Location: userdashboard.php");
            exit();
        }
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <link rel="stylesheet" href="reg.css">
</head>
<body>

<form method="POST">
    <img src="../image/logo.png" alt="logo"class="logo">
  <h2>Register</h2>
  <input type="text" name="name" placeholder="Name" required><br>
  <input type="email" name="email" placeholder="Email" required><br>
  <input type="password" name="password" placeholder="Password" required><br>
  <button type="submit">Register</button>
  <!-- Add this section below the button -->
    <p style="margin-top: 10px;">Already a user? <a href="login.php">Login here</a></p>
</form>

</body>
</html>
