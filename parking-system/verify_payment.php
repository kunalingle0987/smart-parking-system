<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['qr'])) {
    $qr = $_POST['qr'];


    $stmt = $conn->prepare("UPDATE bookings SET status='completed', payment_status='paid' WHERE qr_code=?");
    $stmt->bind_param("s", $qr);

    $stmt2 = $conn->prepare("UPDATE parking_slots SET status='available' WHERE slot_id=?");
        $stmt2->bind_param("i", $slot_id);

        if($stmt2->execute()){
            echo "Slot Updated Successfully";
        } else {
            echo "Error: " . $stmt2->error;
        }$stmt2 = $conn->prepare("UPDATE parking_slots SET status='available' WHERE slot_id=?");
        $stmt2->bind_param("i", $slot_id);

        if($stmt2->execute()){
            echo "Slot Updated Successfully";
        } else {
            echo "Error: " . $stmt2->error;
    }

    if ($stmt->execute()) {
        echo "<script>alert('Payment Successful! Slot is now Available.'); window.location.href='index.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>