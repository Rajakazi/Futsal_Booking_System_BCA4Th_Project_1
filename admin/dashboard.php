<?php

require '../includes/db.php';
$conn = db_connect();
include '../includes/header.php';

// Count stats
$total_users = $conn->query("SELECT COUNT(*) as cnt FROM users")->fetch_assoc()['cnt'];
$total_futsals = $conn->query("SELECT COUNT(*) as cnt FROM futsals")->fetch_assoc()['cnt'];
$total_bookings = $conn->query("SELECT COUNT(*) as cnt FROM bookings")->fetch_assoc()['cnt'];
?>

<h2>Admin Dashboard</h2>
<p>Total Users: <?php echo $total_users; ?></p>
<p>Total Futsals: <?php echo $total_futsals; ?></p>
<p>Total Bookings: <?php echo $total_bookings; ?></p>

<a href="manage_users.php">Manage Users</a> | 
<a href="manage_futsals.php">Manage Futsals</a> | 
<a href="manage_bookings.php">Manage Bookings</a>

<?php include '../includes/footer.php'; ?>
