<?php
include 'db.php';

$qr = $_POST['qr'] ?? '';
$code = $_POST['admin_code'] ?? '';

//  Change this code
$ADMIN_CODE = "1234";

if ($code !== $ADMIN_CODE) {
    die("<h3 style='color:red;'> Invalid Admin Code</h3>");
}

// Complete without payment
$conn->query("
UPDATE bookings 
SET payment_status='skipped', status='completed' 
WHERE qr_code='$qr'
");

// Free slot
$conn->query("
UPDATE parking_slots 
SET status='available' 
WHERE slot_id = (SELECT slot_id FROM bookings WHERE qr_code='$qr')
");

echo "<h2 style='color:orange;'> Admin Override Successful</h2>";
echo "<a href='index.php'>Back</a>";
