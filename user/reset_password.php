<?php
session_start();
include '../includes/db.php';

$message = "";
$showPopup = false;

// Ensure email is available in session
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

// Process form submission for resetting the password
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_SESSION['email'];  // Get the email from session
    $newPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Update the password in the database
    $stmt = $conn->prepare("UPDATE users SET password=? WHERE email=?");
    $stmt->bind_param("ss", $newPassword, $email);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        $message = "Password has been reset successfully. Redirecting to login...";
        $showPopup = true;
        session_destroy();  // Optionally destroy session to force re-login
    } else {
        $message = "Error updating password.";
        $showPopup = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reset Password</title>
  <style>
    body {
      background: linear-gradient(to right, #76b852, #8DC26F, #61a0d9);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: Arial, sans-serif;
    }

    form {
      background-color: rgba(255, 255, 255, 0.95);
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      width: 320px;
      text-align: center;
    }

    h3 {
      margin-bottom: 20px;
      color: #333;
      font-size: 24px;
    }

    input[type="password"] {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 16px;
    }

    button {
      width: 100%;
      padding: 12px;
      background-color: #76b852;
      border: none;
      border-radius: 5px;
      color: white;
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    button:hover {
      background-color: #5a9c42;
    }

    .popup {
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%) scale(0.9);
      background: white;
      border-radius: 10px;
      padding: 30px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
      opacity: 0;
      visibility: hidden;
      text-align: center;
      z-index: 100;
      transition: all 0.4s ease;
    }

    .popup.show {
      opacity: 1;
      visibility: visible;
      transform: translate(-50%, -50%) scale(1);
    }

    .popup p {
      font-size: 18px;
      margin-bottom: 10px;
      color: #333;
    }
  </style>
</head>
<body>

<form method="POST">
  <h3>Reset Password</h3>
  <input type="password" name="password" placeholder="New password" required><br><br>
  <button type="submit">Reset Password</button>
</form>

<?php if ($showPopup): ?>
  <div class="popup show" id="popupBox">
    <p><?= $message ?></p>
  </div>
  <?php if (strpos($message, 'successfully') !== false): ?>
    <script>
      setTimeout(() => {
        window.location.href = 'login.php';  // Redirect to login page after success
      }, 3000);
    </script>
  <?php endif; ?>
<?php endif; ?>

</body>
</html>
