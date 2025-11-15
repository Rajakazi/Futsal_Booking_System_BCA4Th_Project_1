<?php
session_start();
require '../includes/db.php';
$conn = db_connect();
$user_id = $_SESSION['user_id'];
$slot_id = $_GET['slot_id'];

$stmt = $conn->prepare("INSERT INTO bookings (user_id, slot_id) VALUES (?,?)");
$stmt->bind_param("ii",$user_id,$slot_id);
$stmt->execute();

$conn->query("UPDATE slots SET status='booked' WHERE id='$slot_id'");
echo "Booking confirmed! <a href='my_bookings.php'>My Bookings</a>";
?>
