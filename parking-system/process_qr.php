<?php
include 'db.php';

if (!isset($_GET['qr'])) {
    die(" Error: No QR code provided");
}

$qr = $_GET['qr'];

// 1. Find the booking
$stmt = $conn->prepare("SELECT * FROM bookings WHERE qr_code = ?");
$stmt->bind_param("s", $qr);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die(" Invalid QR Code");
}

$data = $result->fetch_assoc();
$status = $data['status'];
$slot_id = $data['slot_id'];

// 2. Determine Action Based on Status
if ($status === 'booked') {
    // Action: Check-in
    $update = $conn->prepare("UPDATE bookings SET status='checked-in' WHERE qr_code=?");
    $update->bind_param("s", $qr);
    $update->execute();
    echo " Check-in Successful! Welcome to Slot #$slot_id.";

} elseif ($status === 'checked-in') {
    // Action: Check-out
    $update = $conn->prepare("UPDATE bookings SET status='completed' WHERE qr_code = ?");
    $update->bind_param("s", $qr);
    $update->execute();

    // Free the parking slot
    $slotUpdate = $conn->prepare("UPDATE parking_slots SET status='available' WHERE id = ?");
    $slotUpdate->bind_param("i", $slot_id);
    $slotUpdate->execute();
    echo " Check-out Successful! Have a safe drive.";

} else {
    echo "This QR code has already been used (Status: $status).";
}

$stmt->close();
$conn->close();
?>