<?php
session_start();
include '../includes/db.php';

$message = "";
$showPopup = false;

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'];

    // Check if the email exists in the database
    $stmt = $conn->prepare("SELECT email FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Email exists, update the reset process (sending a reset link in real life, but we'll simplify here)
        $_SESSION['email'] = $email;  // Store email in session
        $message = "Reset link has been sent to your email.";
        $showPopup = true;
    } else {
        $message = "Email not found. Please try again.";
        $showPopup = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Forgot Password</title>
  <style>
    body {
      background: linear-gradient(to right, #76b852, #8DC26F, #61a0d9);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: Arial, sans-serif;
    }

    .form-container {
      background-color: rgba(255, 255, 255, 0.95);
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      width: 300px;
      text-align: center;
    }

    h3 {
      margin-bottom: 20px;
      color: #333;
      font-size: 24px;
    }

    input[type="email"] {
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

<div class="form-container">
  <form method="POST">
    <h3>Forgot Password</h3>
    <input type="email" name="email" placeholder="Enter your email" required><br><br>
    <button type="submit">Reset Password</button>
  </form>
</div>

<?php if ($showPopup): ?>
  <div class="popup show" id="popupBox">
    <p><?= $message ?></p>
  </div>
  <?php if (strpos($message, 'Reset link') !== false): ?>
    <script>
      setTimeout(() => {
        window.location.href = 'reset_password.php';  // Redirect to reset password page
      }, 3000);
    </script>
  <?php endif; ?>
<?php endif; ?>

</body>
</html>
