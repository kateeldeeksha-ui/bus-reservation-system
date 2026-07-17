<?php
session_start();
include '../includes/db.php';

$message = "";
if (isset($_SESSION['popup_message'])) {
    $message = $_SESSION['popup_message'];
    unset($_SESSION['popup_message']);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        header("Location: userdashboard.php");
        exit();
    } else {
        $_SESSION['popup_message'] = "Invalid email or password";
        header("Location: login.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>User Login</title>
  <style>
.popup-modal {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.4);
  display: flex;
  justify-content: center;
  align-items: center;
  animation: fadeIn 0.3s ease-in-out;
  z-index: 1000;
}

.popup-content {
  background: white;
  padding: 20px 30px;
  border-radius: 10px;
  text-align: center;
  animation: slideIn 0.3s ease-out;
  box-shadow: 0 0 15px rgba(0,0,0,0.3);
}

.popup-content p {
  margin: 10px 0;
  color: #333;
  font-size: 16px;
}

.popup-content button {
  background-color: #00796b;
  color: white;
  border: none;
  padding: 8px 20px;
  border-radius: 5px;
  cursor: pointer;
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
</head>
<body>
<link rel="stylesheet" href="login.css">
<div class="container">
  <h2>User Login</h2>
  <form method="POST">
    <img src="../image/logo.png" alt="logo"class="logo">
    <label>Email:</label><br><input type="email" name="email" required><br>
    <label>Password:</label><br>
    <div style="position: relative;">
    <input type="password" name="password" id="password" required>
    <span onclick="togglePassword()" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;">
    👁️
    </span>
  </div>
  <br>
  <script>
function togglePassword() {
  const pwd = document.getElementById("password");
  pwd.type = pwd.type === "password" ? "text" : "password";
}
</script>

<a href="forgot_password.php">Forgot Password?</a><br><br>

    <button type="submit">Login</button>
  </form>
</div>

<?php if (!empty($message)): ?>
<div id="popup" class="popup-modal">
  <div class="popup-content">
    <p><?= htmlspecialchars($message); ?></p>
    <button onclick="document.getElementById('popup').style.display='none'">OK</button>
  </div>
</div>
<?php endif; ?>

</body>
</html>
