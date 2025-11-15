<?php

require '../includes/db.php';
$conn = db_connect();
include '../includes/header.php';

$users = $conn->query("SELECT * FROM users");

echo "<h2>All Users</h2>";
echo "<table border='1'><tr><th>ID</th><th>Name</th><th>Email</th><th>Type</th></tr>";
while($u = $users->fetch_assoc()){
    echo "<tr><td>".$u['id']."</td><td>".$u['name']."</td><td>".$u['email']."</td><td>".$u['type']."</td></tr>";
}
echo "</table>";

include '../includes/footer.php';
?>
