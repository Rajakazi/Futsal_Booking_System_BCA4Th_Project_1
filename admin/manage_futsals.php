<?php
require '../includes/db.php';
$conn = db_connect();
include '../includes/header.php';

$futsals = $conn->query("SELECT f.*, u.name as manager_name FROM futsals f LEFT JOIN users u ON f.manager_id=u.id");

echo "<h2>All Futsals</h2>";
echo "<table border='1'><tr><th>ID</th><th>Name</th><th>City</th><th>Manager</th></tr>";
while($f = $futsals->fetch_assoc()){
    echo "<tr><td>".$f['id']."</td><td>".$f['name']."</td><td>".$f['city']."</td><td>".$f['manager_name']."</td></tr>";
}
echo "</table>";

include '../includes/footer.php';
?>
