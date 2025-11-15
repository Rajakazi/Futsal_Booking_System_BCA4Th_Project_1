<?php
session_start();
require '../includes/db.php';
$conn = db_connect();
$city = $_GET['city'] ?? 'Kathmandu';
$futsals = $conn->query("SELECT * FROM futsals WHERE city='$city'");
?>

<form method="get">
    City: <input type="text" name="city">
    <input type="submit" value="Search">
</form>

<?php while($f = $futsals->fetch_assoc()){ ?>
<div class="futsal-card">
    <h3><?php echo $f['name']; ?></h3>
    <p><?php echo $f['address']; ?></p>
    <div class="slot-info">
        <?php
        $slots = $conn->query("SELECT * FROM slots WHERE futsal_id='".$f['id']."' AND status='available'");
        while($s = $slots->fetch_assoc()){
            echo "<span>".$s['slot_date']." ".$s['start_time']."-".$s['end_time']."</span>";
            echo " <a href='book_slot.php?slot_id=".$s['id']."'>Book</a>";
        }
        ?>
    </div>
</div>
<?php } ?>

<style>
    /* Body styling */
body {
    font-family: Arial, sans-serif;
    background-color: #f3f4f6;
    margin: 0;
    padding: 0;
}

/* Search form */
form {
    max-width: 400px;
    margin: 30px auto;
    display: flex;
    gap: 10px;
    justify-content: center;
}

form input[type="text"] {
    flex: 1;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
    transition: border 0.3s ease, box-shadow 0.3s ease;
}

form input[type="text"]:focus {
    border-color: #2563eb;
    box-shadow: 0 0 5px rgba(37,99,235,0.5);
    outline: none;
}

form input[type="submit"] {
    padding: 10px 20px;
    background: #2563eb;
    color: #fff;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.3s ease, transform 0.2s ease;
}

form input[type="submit"]:hover {
    background: #1d4ed8;
    transform: scale(1.05);
}

/* Futsal card */
.futsal-card {
    max-width: 600px;
    background: #fff;
    margin: 20px auto;
    padding: 20px 25px;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.futsal-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.2);
}

/* Futsal name */
.futsal-card h3 {
    margin: 0 0 10px 0;
    color: #111827;
}

/* Address and slots */
.futsal-card p {
    margin: 0 0 10px 0;
    color: #555;
}

.slot-info {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 5px;
}

.slot-info span {
    background: #f1f5f9;
    padding: 5px 10px;
    border-radius: 5px;
    font-size: 14px;
}

.slot-info a {
    background: #10b981;
    color: #fff;
    padding: 5px 10px;
    text-decoration: none;
    border-radius: 5px;
    transition: background 0.3s ease, transform 0.2s ease;
}

.slot-info a:hover {
    background: #059669;
    transform: scale(1.05);
}

/* Horizontal rule */
hr {
    border: 0;
    border-top: 1px solid #e5e7eb;
    margin: 20px 0;
}

/* Responsive */
@media(max-width: 600px) {
    .futsal-card {
        width: 90%;
        padding: 15px 20px;
    }

    .slot-info {
        flex-direction: column;
        align-items: flex-start;
    }
}

</style>
