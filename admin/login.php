<?php
session_start();
include '../includes/db.php';

$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'];
    $password = md5($_POST['password']); // You can upgrade to password_hash() later

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND password = ?");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();

    if ($admin && $admin['email'] === 'admin@example.com') {
        $_SESSION['admin'] = true;
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        header("Location: index.php");
        exit();
    } else {
        $message = "Invalid admin credentials.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Login</title>
  <link rel="stylesheet" href="admin_style.css">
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

    .popup-content {
      background: linear-gradient(135deg, #dceefb, #c3e0e5);
      padding: 25px 35px;
      border-radius: 12px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
      animation: slideIn 0.4s ease;
      text-align: center;
    }

    .popup-content p {
      font-size: 16px;
      color: #333;
      margin-bottom: 15px;
    }

    .popup-content button {
      background-color: #009688;
      color: white;
      border: none;
      padding: 10px 18px;
      border-radius: 8px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .popup-content button:hover {
      background-color: #00796b;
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
</head>
<body>
<div class="admin-container">
  <h2>Admin Login</h2>
  <form method="POST">
    <label>Email:</label>
    <input type="email" name="email" required><br><br>
    <label>Password:</label>
    <input type="password" name="password" required><br><br>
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
