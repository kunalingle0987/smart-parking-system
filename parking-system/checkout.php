<?php
include 'db.php';

$qr = $_GET['qr'] ?? '';

$stmt = $conn->prepare("SELECT * FROM bookings WHERE qr_code=?");
$stmt->bind_param("s", $qr);
$stmt->execute();
$result = $stmt->get_result();
$booking = $result->fetch_assoc();


// Rate
$rate = 100;
$total_price = $rate;

// Save calculated price but NOT complete booking yet
$update = $conn->prepare("
    UPDATE bookings 
    SET price=?, end_time=NOW()
    WHERE qr_code=?
");
$update->bind_param("is", $total_price, $qr);
$update->execute();

//  UPI Payment Link (CHANGE YOUR UPI ID)
$upi_id = "yourupi@okaxis";
$upi_link = "upi://pay?pa=$upi_id&pn=Parking&am=$total_price&cu=INR";
?>

<!DOCTYPE html>
<html>
<head>
<title>Pay Bill</title>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
</head>
<body style="text-align:center; background:#7eaefb; color:black;">

<h2>Payment Required</h2>

<p>Amount: ₹<?php echo $total_price; ?>addedTax</p>

<h3>Scan to Pay</h3>
<div id="payQR" style=" justify-content:center"></div>

<br>

<a href="<?php echo $upi_link; ?>" 
   style="padding:10px 20px; background:green; color:white;">
   Pay via UPI App
</a>

<br><br>

<form action="verify_payment.php" method="POST">
    <input type="hidden" name="qr" value="<?php echo $qr; ?>">
    <button type="submit" style="padding:10px; background:blue; color:white;">
        I Have Paid
    </button>
</form>

<br>

<form action="admin_override.php" method="POST">
    <input type="hidden" name="qr" value="<?php echo $qr; ?>">
    <input type="password" name="admin_code" placeholder="Admin Code">
    <button type="submit" style="background:red; color:white;">
        Admin Override
    </button>
</form>

<script>
new QRCode(document.getElementById("payQR"), {
    text: "<?php echo $upi_link; ?>",
    width: 180,
    height: 180
});
</script>

</body>
</html>
