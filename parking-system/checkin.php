<?php
include 'db.php';

if (!isset($_GET['qr'])) {
    die("Invalid Access");
}

$qr_raw = $_GET['qr'];

// Extract BOOKING ID
if (preg_match('/BOOKING_\d+/', $qr_raw, $matches)) {
    $qr = $matches[0];
} else {
    die("Invalid QR Format");
}

// Fetch booking
$stmt = $conn->prepare("SELECT * FROM bookings WHERE qr_code = ?");
$stmt->bind_param("s", $qr);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {

    $data = $result->fetch_assoc();
    
if ($data['status'] == 'confirmed') { 
    $update = $conn->prepare("UPDATE bookings SET status='checked-in' WHERE qr_code=?");
    $update->bind_param("s", $qr);
    $update->execute();
    $msg = "Check-in Successful";
    }
    }
    else{
        $msg = "Already Checked-In / Used";
    }

$stmt->close();
$conn->close();
?>
<html>
    <a href="payment_success.php?qr=<?php echo $qr; ?>" 
   class="btn btn-success w-100 mt-3">
    Complete Payment
    </a>
</html>
