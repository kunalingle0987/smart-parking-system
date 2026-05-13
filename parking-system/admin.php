<?php
include 'db.php';

$total = $conn->query("SELECT COUNT(*) as t FROM bookings")->fetch_assoc()['t'];
$revenue = $conn->query("SELECT SUM(price) as r FROM bookings")->fetch_assoc()['r'];
?>

<h2>Admin Dashboard</h2>
<p>Total Bookings: <?php echo $total; ?></p>
<p>Total Revenue: ₹<?php echo $revenue; ?></p>
