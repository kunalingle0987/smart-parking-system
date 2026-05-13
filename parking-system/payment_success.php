<?php
include 'db.php';


$qr = $_GET['qr'] ?? '';

if ($qr) {

    $res = mysqli_query($conn, "SELECT slot_id FROM bookings WHERE qr_code='$qr'");
    $booking = mysqli_fetch_assoc($res);

    if ($booking) {
        $slot_id = $booking['slot_id'];

     
        mysqli_query($conn, "UPDATE bookings SET payment_status='paid', status='completed' WHERE qr_code='$qr'");

        mysqli_query($conn, "UPDATE parking_slots SET status='available' WHERE slot_id='$slot_id'");
    }
}

echo "<script>
        alert('Payment successful! Slot #$slot_id is now available.');
        window.location.href='index.php';
      </script>";
?>