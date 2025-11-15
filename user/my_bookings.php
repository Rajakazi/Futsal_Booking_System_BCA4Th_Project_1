<?php
session_start();
require '../includes/db.php';
$conn = db_connect();
$user_id = $_SESSION['user_id'];
include '../includes/header.php';

$bookings = $conn->query("SELECT b.*, f.name as futsal_name, s.slot_date, s.start_time, s.end_time 
                          FROM bookings b 
                          JOIN slots s ON b.slot_id=s.id
                          JOIN futsals f ON s.futsal_id=f.id
                          WHERE b.user_id='$user_id'");

echo "<h2>My Bookings</h2>";
echo "<table border='1'><tr><th>Futsal</th><th>Date</th><th>Time</th><th>Status</th></tr>";
while($b = $bookings->fetch_assoc()){
    echo "<tr><td>".$b['futsal_name']."</td><td>".$b['slot_date']."</td><td>".$b['start_time']."-".$b['end_time']."</td><td>".$b['status']."</td></tr>";
}
echo "</table>";

include '../includes/footer.php';
?>
<style>
    /* Table container */
table {
    width: 90%;
    margin: 30px auto;
    border-collapse: collapse;
    font-family: Arial, sans-serif;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    border-radius: 10px;
    overflow: hidden;
}

/* Table header */
table th {
    background-color: #2563eb;
    color: #fff;
    padding: 12px 15px;
    text-align: left;
    font-size: 16px;
}

/* Table cells */
table td {
    padding: 12px 15px;
    font-size: 14px;
    color: #333;
    border-bottom: 1px solid #ddd;
}

/* Alternate row colors */
table tr:nth-child(even) {
    background-color: #f9f9f9;
}

/* Hover effect */
table tr:hover {
    background-color: #e0f2fe;
    transform: scale(1.01);
    transition: all 0.2s ease-in-out;
}

/* Responsive */
@media (max-width: 768px) {
    table, thead, tbody, th, td, tr {
        display: block;
        width: 100%;
    }
    thead tr {
        display: none; /* hide header on small screens */
    }
    tbody tr {
        margin-bottom: 20px;
        border: 1px solid #ccc;
        border-radius: 10px;
        padding: 10px;
    }
    tbody td {
        display: flex;
        justify-content: space-between;
        padding: 8px;
        border: none;
        border-bottom: 1px dashed #ccc;
    }
    tbody td::before {
        content: attr(data-label);
        font-weight: bold;
        color: #2563eb;
    }
}

</style>