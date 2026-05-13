<?php
include 'db.php';
$result = $conn->query("SELECT * FROM parking_slots");
while($row = $result->fetch_assoc()){
    $class = $row['status']=='available'?'green':'red';
    echo "<div class='slot $class'>".$row['slot_number']."</div>";
}
?>