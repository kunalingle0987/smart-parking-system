<?php
$conn = new mysqli("localhost", "root", "", "parkingdb");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>