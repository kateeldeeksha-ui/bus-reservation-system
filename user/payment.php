<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

include '../includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['booking_id'])) {
    $booking_id = intval($_POST['booking_id']);
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("SELECT b.seats_booked, bs.price, bs.from_location, bs.to_location, b.booking_date
                            FROM bookings b
                            JOIN buses bs ON b.bus_id = bs.id
                            WHERE b.id = ? AND b.user_id = ?");
    $stmt->bind_param("ii", $booking_id, $user_id);
    $stmt->execute();
    $stmt->bind_result($seats, $price, $from_location, $to_location, $booking_date);
    if (!$stmt->fetch()) {
        $stmt->close();
        header("Location: userdashboard.php");
        exit();
    }
    $stmt->close();

    $total = $seats * $price;

    $check = $conn->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ?");
    $check->bind_param("i", $user_id);
    $check->execute();
    $check->bind_result($booking_count);
    $check->fetch();
    $check->close();

    $discount_applied = false;
    $discount = 0;

    if ($booking_count == 1) {
        $discount = $total * 0.20;
        $total -= $discount;
        $discount_applied = true;
    }
    $original_total = $seats * $price; // Store original before discount

    $discount_applied_int = $discount_applied ? 1 : 0;
    $update = $conn->prepare("UPDATE bookings SET payment_status = 'Paid', discount_applied = ? WHERE id = ?");
    $update->bind_param("ii", $discount_applied_int, $booking_id);
    $update->execute();
    $update->close();
} else {
    header("Location: userdashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        body {
            font-family: Arial;
            text-align: center;
            background: #f0f8ff;
            padding: 50px;
        }

        .payment-box {
            border: 2px solid #4CAF50;
            padding: 30px;
            display: inline-block;
            background: #f9fff9;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        button {
            background: #4CAF50;
            color: white;
            padding: 10px 25px;
            border: none;
            margin-top: 20px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0,0,0,0.4);
            align-items: center;
            justify-content: center;
        }

        .modal.show {
            display: flex;
        }

        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 10px;
            max-width: 500px;
            width: 100%;
            text-align: center;
        }

      .ticket {
    position: relative;
    border: 2px dashed #4CAF50;
    padding: 30px;
    border-radius: 10px;
    background-image: url('../image/logo.png');
    background-repeat: no-repeat;
    background-position: center;
    background-size: cover;
    background-color:rgb(217, 232, 230);
    text-align: center;
    color: #222;
    font-weight: bold;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}
    
.ticket::before {
    content: '';
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background-color: rgba(255, 255, 255, 0.7); /* Adjust transparency */
    border-radius: 10px;
    z-index: 0;
}

.ticket * {
    position: relative;
    z-index: 1;
}


        .ticket p {
            margin: 10px 0;
            font-size: 16px;
        }

        .no-print {
            margin-top: 15px;
        }
    </style>
</head>
<body>

<div class="payment-box">
    <h2>Proceed to Payment</h2>
    <p><strong>Booking ID:</strong> <?= htmlspecialchars($booking_id) ?></p>
    <?php if ($discount_applied): ?>
        <p style="color: green;"><strong>Discount Applied:</strong> ₹<?= number_format($discount, 2) ?> (20% Off)</p>
    <?php endif; ?>
    <p><strong>Total to Pay:</strong> ₹<?= number_format($total, 2) ?></p>
    <button onclick="showSuccessModal()">Pay ₹<?= number_format($total, 2) ?></button>
</div>

<!-- Success Modal -->
<div id="successModal" class="modal">
    <div class="modal-content">
        <h3>Payment Successful!</h3>
        <p>Thank you for booking.</p>
        <button onclick="showTicket()">Generate Ticket</button>
    </div>
</div>

<!-- Ticket Modal -->
<div id="ticketModal" class="modal">
    <div class="modal-content">
       <div id="ticket-content" class="ticket">
    <h3 style="text-align:center;">E-Ticket</h3>
    <p><strong>Booking ID:</strong> <?= htmlspecialchars($booking_id) ?></p>
    <p><strong>Route:</strong> <?= htmlspecialchars($from_location) ?> → <?= htmlspecialchars($to_location) ?></p>
    <p><strong>Travel Date:</strong> <?= date("F j, Y", strtotime($booking_date)) ?></p>
    <p><strong>Seats:</strong> <?= $seats ?></p>
    
    <?php if ($discount_applied): ?>
        <p><strong>Original Total:</strong> ₹<?= number_format($original_total, 2) ?></p>
        <p style="color: green;"><strong>Discount Applied:</strong> ₹<?= number_format($discount, 2) ?> (20% Off)</p>
        <p><strong>Total Paid:</strong> ₹<?= number_format($total, 2) ?></p>
        <p style="color: green;"><strong>20% First Booking Discount Applied!</strong></p>
    <?php else: ?>
        <p><strong>Total Paid:</strong> ₹<?= number_format($total, 2) ?></p>
    <?php endif; ?>

    <p><strong>Status:</strong> Paid</p>
</div>

        <button class="no-print" onclick="downloadTicket()">Download Ticket</button>
        <button class="no-print" onclick="redirect()">Close</button>
    </div>
</div>

<script>
    function showSuccessModal() {
        document.getElementById('successModal').classList.add('show');
    }

    function showTicket() {
        document.getElementById('successModal').classList.remove('show');
        document.getElementById('ticketModal').classList.add('show');
    }

    function redirect() {
        window.location.href = 'userdashboard.php';
    }

   function downloadTicket() {
    const element = document.getElementById('ticket-content');

    // Wait for browser to fully paint the element (important!)
    requestAnimationFrame(() => {
        setTimeout(() => {
            const opt = {
                margin: 0.5,
                filename: 'e-ticket_<?= $booking_id ?>.pdf',
                image: { type: 'jpeg', quality: 1 },
                html2canvas: { scale: 2, useCORS: true },
                jsPDF: { unit: 'in', format: 'letter', orientation: 'portrait' }
            };

            html2pdf().set(opt).from(element).save();
        }, 250); // Small delay ensures border is fully rendered
    });
}

</script>

</body>
</html>
