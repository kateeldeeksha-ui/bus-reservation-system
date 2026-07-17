<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Online Bus Reservation</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body><!-- Navigation -->
  <header>
    <div class="logo">
  <img src="image/logo.png" alt="Go Bus Logo" class="logo-img">
  <span>GO BUS</span>
</div>

    <nav>
      <ul>
    <li><a href="index.php">Home</a></li>
    <li><a href="admin/login.php">Login</a></li>
    <li><a href="user/register.php">Register</a></li>
      </ul>
    </nav>
  </header>

  <!-- Hero Section -->
  <section class="hero">
  <h1>Book Your Bus Tickets Online</h1>
    <p><b>Fast. Easy. Secure.</b></p>
    <form action="search.php" method="GET" class="search-form" onsubmit="return validateSearchForm()">
  <input type="text" name="from" id="from" placeholder="From" required pattern="[A-Za-z\s]+" title="Only letters and spaces allowed">
  <input type="text" name="to" id="to" placeholder="To" required pattern="[A-Za-z\s]+" title="Only letters and spaces allowed">
  <input type="date" name="date" id="date" required min="<?= date('Y-m-d') ?>">
  <button type="submit">Search Buses</button>





      <div class="offer-banner">
  🎉 First Booking Offer: <strong>Get 20% OFF</strong> on your first ticket!
</div>

    </form>
  </section>
  <!-- Services -->
  <section class="features">
    <div class="feature">
      <h3>Wide Routes</h3>
      <p>We cover major cities across the country.</p>
    </div>
    <div class="feature">
      <h3>Easy Booking</h3>
      <p>Book your tickets in just a few clicks.</p>
    </div>
    <div class="feature">
      <h3>24/7 Support</h3>
      <p>We are here to help you anytime.</p>
    </div>
  </section>
<!-- About Us -->
<!-- Place this after the features section and before the footer -->
<section class="about-us animated">
  <div class="about-box">
    <h2>About Us</h2>
    <p>
      Welcome to <strong>BusReservation</strong> – your one-stop solution for convenient and affordable bus travel across the country.
    </p>
    <p>
      We connect cities, ensure timely service, and provide easy booking at your fingertips.
    </p>

    <div class="contact-info">
      <h3>Contact Us</h3>
      <p><strong>Email:</strong> support@busreservation.com</p>
      <p><strong>Phone:</strong> +91 98765 43210</p>
      <p><strong>Address:</strong> 123 Main Road, Mangalore, India</p>
    </div>
  </div>
</section>
 <!-- Footer -->
<footer style="text-align:center; padding: 20px; background: #f1f1f1;">
  <p>&copy; <b>2025 BusReserve. All rights reserved.</b></p>
  <div style="margin-top: 10px;">
    <a href="https://facebook.com" target="_blank" style="margin: 0 10px; color: #3b5998;"><i class="fab fa-facebook fa-lg"></i></a>
    <a href="https://instagram.com" target="_blank" style="margin: 0 10px; color: #e1306c;"><i class="fab fa-instagram fa-lg"></i></a>
    <a href="https://wa.me/" target="_blank" style="margin: 0 10px; color: #25D366;"><i class="fab fa-whatsapp fa-lg"></i></a>
    <a href="https://twitter.com" target="_blank" style="margin: 0 10px; color: #000;"><i class="fab fa-x-twitter fa-lg"></i></a>
  </div>
</footer>
<!-- Flatpickr Date Picker -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
  // Initialize flatpickr for date input
  flatpickr("#date", {
    dateFormat: "d-m-Y",       // Shows dd-mm-yyyy
    minDate: "today",          // Disable past dates
    allowInput: true           // Allow manual typing
  });

  
<script>
function validateSearchForm() {
  const from = document.getElementById('from').value.trim();
  const to = document.getElementById('to').value.trim();
  const date = document.getElementById('date').value;
  const today = new Date().toISOString().split('T')[0];

  const namePattern = /^[A-Za-z\s]+$/;

  if (!namePattern.test(from) || !namePattern.test(to)) {
    alert("Please enter valid city names (letters and spaces only).");
    return false;
  }

  if (date < today) {
    alert("Date cannot be in the past.");
    return false;
  }

  return true;
}
</script>

</body>
</html>
