<?php
require '../includes/db.php';
$conn = db_connect();
include '../includes/header.php';

$bookings = $conn->query("SELECT b.*, u.name as user_name, f.name as futsal_name, s.slot_date, s.start_time, s.end_time 
                          FROM bookings b 
                          JOIN users u ON b.user_id=u.id
                          JOIN slots s ON b.slot_id=s.id
                          JOIN futsals f ON s.futsal_id=f.id");

echo "<h2>All Bookings</h2>";
echo "<table border='1'><tr><th>ID</th><th>User</th><th>Futsal</th><th>Date</th><th>Time</th><th>Status</th></tr>";
while($b = $bookings->fetch_assoc()){
    echo "<tr><td>".$b['id']."</td><td>".$b['user_name']."</td><td>".$b['futsal_name']."</td><td>".$b['slot_date']."</td><td>".$b['start_time']."-".$b['end_time']."</td><td>".$b['status']."</td></tr>";
}
echo "</table>";

include '../includes/footer.php';
?>
