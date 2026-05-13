<?php
// 1. Error Reporting (Keep this during development)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 2. Start Session & Database
session_start();
include 'db.php';


// 3. Capture Data from Dashboard
$user_id = $_SESSION['user_id'] ?? 1; // Default to 1 if no session exists
$slot_id = $_POST['slot_id'] ?? '';
$start = $_POST['start'] ?? '';
$end = $_POST['end'] ?? '';




// 4. Basic Validation
if (empty($slot_id) || empty($start) || empty($end)) {
    die("<div style='color:white; background:red; padding:20px;'> Missing Data: Please select a slot and both times.</div>");
}

// 5. Check if slot is already booked for that time range
$stmt = $conn->prepare("
    SELECT slot_id FROM bookings 
    WHERE slot_id = ? 
    AND status != 'completed'
    AND payment_status != 'paid'
    AND (start_time < ? AND end_time > ?)
");

if (!$stmt) {
    die("Prepare Error: " . $conn->error);
}

$stmt->bind_param("iss", $slot_id, $end, $start);
$stmt->execute();
$result = $stmt->get_result();



// 6. Pricing Logic (₹50 for peak hours 18:00-22:00, else ₹30)
$hour = (int)date("H", strtotime($start));
$price = ($hour >= 18 && $hour <= 22) ? 50 : 100;

// 7. Generate Unique QR Identifier
$qr = "BOOKING_" . strtoupper(uniqid());

// 8. Insert Booking
$insert = $conn->prepare("
    INSERT INTO bookings 
    (user_id, slot_id, start_time, end_time, price, qr_code, status)
    VALUES (?, ?, ?, ?, ?, ?, 'confirmed')
");

$insert->bind_param("iissis", $user_id, $slot_id, $start, $end, $price, $qr);

if (!$insert->execute()) {
    die("Execute Error: " . $insert->error);
}


// 9. Update Slot Status ONLY if current time is within booking range
$current_time = date("Y-m-d H:i:s");




// --- START OF HTML DISPLAY ---
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Success</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            text-align: center;
            background: #1d2736;
            color: white;
            padding: 40px;
        }
        .container {
            background: #3c485c;
            padding: 30px;
            border-radius: 20px;
            display: inline-block;
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
            max-width: 400px;
        }
        #qrcode {
            background: white;
            padding: 15px;
            border-radius: 10px;
            margin: 20px auto;
            display: inline-block;
        }
        .btn-back {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 25px;
            background: #3b82f6;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }
        .details {
            margin: 20px 0;
            text-align: left;
            border-top: 1px solid #334155;
            padding-top: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 style="color: #40f546;">Booking Confirmed</h2>
    
    <div class="details">
        <p><b>Slot ID:</b> <?php echo htmlspecialchars($slot_id); ?></p>
        <p><b>Total Price:</b> ₹<?php echo $price; ?></p>
        <p><b>Valid From:</b> <?php echo date('d M, h:i A', strtotime($start)); ?></p>
    </div>

    <h3> Entry QR Code</h3>
    <div id="qrcode"></div>
    <p style="font-size: 0.9rem; color: #94a3b8;">Save a screenshot of this QR code</p>


    <a href="index.php" class="btn-back">⬅ Back to Home</a>
</div>

<script>
    // Generate the QR code using the PHP variable $qr
    var qrcode = new QRCode(document.getElementById("qrcode"), {
        text: "http://10.243.122.77/parking-system/confirm.php?qr=<?php echo $qr; ?>"
,
        width: 180,
        height: 180,
        colorDark : "#000000",
        colorLight : "#ffffff",
        correctLevel : QRCode.CorrectLevel.H
    });
</script>

</body>
</html>