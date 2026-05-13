<?php
include 'db.php';

$qr = $_GET['qr'] ?? '';

if (!$qr) {
    die("Invalid QR");
}


$stmt = $conn->prepare("UPDATE bookings SET status='confirmed' WHERE qr_code=?");
$stmt->bind_param("s", $qr);
$stmt->execute();


$stmt = $conn->prepare("SELECT slot_id FROM bookings WHERE qr_code=?");
$stmt->bind_param("s", $qr);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Booking not found");
}

$booking = $result->fetch_assoc();
$slot_id = $booking['slot_id'];


$slot_update = $conn->prepare("UPDATE parking_slots SET status='occupied' WHERE slot_id=?");
$slot_update->bind_param("i", $slot_id);
$slot_update->execute();

?>
<!DOCTYPE html>
<html>
<head>
    <title>Entry Confirmed</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
</head>
<body style="text-align:center; font-family:Arial; background:#7eaefb; color:black;">
    <h2 style="color:lime;">Entry Confirmed</h2>
    <p>Slot ID: <?php echo $slot_id; ?></p>
    <h3>Exit QR Code</h3>
    <div id="exitQR"></div>
    <br><br>
    <a href="checkout.php?qr=<?php echo $qr; ?>" style="padding:10px 20px; background:red; color:white; text-decoration:none;">Exit Parking</a>

    <script>
    new QRCode(document.getElementById("exitQR"), {
        text: "http://localhost/parking-system/checkout.php?qr=<?php echo $qr; ?>",
        width: 180,
        height: 180
    });
    </script>
</body>
</html>