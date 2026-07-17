<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
include '../includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bus_name = $_POST['bus_name'];
   $from = trim(ucwords(strtolower($_POST['from_location'])));
$to = trim(ucwords(strtolower($_POST['to_location'])));

    $departure = $_POST['departure_time'];
    $arrival = $_POST['arrival_time'];
    $date = $_POST['date'];
    $seats = $_POST['seats'];
    $price=$_POST['price'];
    // Debugging output
echo "Bus Name: " . $bus_name . "<br>";
echo "From: " . $from . "<br>";
echo "To: " . $to . "<br>";
echo "Departure Time: " . $departure . "<br>";
echo "Arrival Time: " . $arrival . "<br>";
echo "Date: " . $date . "<br>";
echo "Seats: " . $seats . "<br>";
echo "Price: " . $price . "<br>";

// Check if the form data is coming through as expected

   $stmt = $conn->prepare("INSERT INTO buses (bus_name, from_location, to_location, departure_time, arrival_time, date, total_seats, available_seats, price) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssiii", $bus_name, $from, $to, $departure, $arrival, $date, $seats, $seats, $price);

    $stmt->execute();

    $_SESSION['success_message'] = "Bus added successfully!";
    header("Location: add_bus.php");
    exit();
}

$success_message = '';
if (isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add New Bus</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="addbus.css">
    <style>
       /* Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 999;
        }
        .modal {
            background: white;
            padding: 20px 30px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
            animation: fadeIn 0.3s ease-in-out;
        }
        .modal button {
            margin-top: 15px;
            padding: 8px 16px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
        }
        .modal button:hover {
            background-color: #0056b3;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
        #timeErrorModal {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0, 0, 0, 0.5);
    justify-content: center;
    align-items: center;
    z-index: 9999;
}

#timeErrorModal .modal {
    background: white;
    padding: 20px 30px;
    border-radius: 8px;
    text-align: center;
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    animation: fadeIn 0.3s ease-in-out;
}

    </style>
</head>
<body>
<a href="index.php" class="back-button">← Back to Dashboard</a>

<h2>Add New Bus</h2>
<form id="addBusForm" method="POST">
    <input type="text" name="bus_name" id="bus_name" placeholder="Bus Name" required pattern="[A-Za-z\s]+" title="Only letters and spaces allowed">
    
    <input type="text" name="from_location" placeholder="From" required pattern="[A-Za-z\s]+"title="Only letters and spaces allowed"required>
    <input type="text" name="to_location" placeholder="To"required pattern="[A-Za-z\s]+"title="Only letters and spaces allowed" required>

    <input type="text" id="departure_time" name="departure_time" placeholder="Departure Time" required>
    <input type="text" id="arrival_time" name="arrival_time" placeholder="Arrival Time" required>

    <input type="date" name="date" id="date" required min="<?= date('Y-m-d') ?>">
    
    <input type="number" name="seats" id="seats" placeholder="Total Seats" required min="1" max="50">
    <input type="number" name="price" id="price" placeholder="Total Price" required min="1">

    <button type="submit">Add Bus</button>
</form>


<!-- Flatpickr -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    flatpickr("#departure_time", {
        enableTime: true,
        noCalendar: true,
        dateFormat: "H:i",
        time_24hr: true
    });

    flatpickr("#arrival_time", {
        enableTime: true,
        noCalendar: true,
        dateFormat: "H:i",
        time_24hr: true
    });

    document.getElementById("addBusForm").addEventListener("submit", function(event) {
        const dep = document.getElementById("departure_time").value;
        const arr = document.getElementById("arrival_time").value;
        const seats = document.getElementById("seats").value;
        const price = document.getElementById("price").value;
        const date = document.getElementById("date").value;
        const today = new Date().toISOString().split('T')[0];

        const depTime = new Date(`${today}T${dep}`);
let arrTime = new Date(`${today}T${arr}`);

// If arrival is earlier than departure, assume it's next day
if (arrTime <= depTime) {
    arrTime.setDate(arrTime.getDate() + 1);
}


        // Seat and price should be positive
        if (parseInt(seats) < 1 || parseInt(price) < 1) {
            alert("Seats and Price must be positive numbers.");
            event.preventDefault();
            return;
        }

        // Date cannot be in the past
        if (date < today) {
            alert("Date cannot be in the past.");
            event.preventDefault();
            return;
        }

        // Bus name should contain only letters and spaces
        const busName = document.getElementById("bus_name").value;
        const namePattern = /^[A-Za-z\s]+$/;
        if (!namePattern.test(busName)) {
            alert("Bus name must contain only letters and spaces.");
            event.preventDefault();
        }
    });

    function closeTimeError() {
        document.getElementById("timeErrorModal").style.display = "none";
    }
</script>


<!-- Modal -->
<?php if (!empty($success_message)) : ?>
<div class="modal-overlay" id="successModal" style="display: flex;">
    <div class="modal">
        <h3><?= $success_message ?></h3>
        <button onclick="closeModal()">OK</button>
    </div>
</div>
<script>
    function closeModal() {
        document.getElementById("successModal").style.display = "none";
    }
</script>
<?php endif; ?>
<div id="timeErrorModal" class="modal-overlay">
    <div class="modal">
        <h3>Arrival time must be after departure time.</h3>
        <button onclick="closeTimeError()">OK</button>
    </div>
</div>

</body>
</html>
