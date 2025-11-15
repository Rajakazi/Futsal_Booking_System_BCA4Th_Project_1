<?php
session_start();

// केवल user type को लागि allow
if(!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'user') {
    header("Location: ../login.php");
    exit;
}

// Database include र connection
include '../includes/db.php';
$conn = db_connect(); // db connection create गर्नुहोस्

// Header include
include '../includes/header.php';

// अब मात्र query गर्नुहोस्
$city = $_GET['city'] ?? 'Kathmandu';
$futsals = $conn->query("SELECT * FROM futsals WHERE city='$city'");

// News ticker
$news_text = '';
$news = $conn->query("SELECT news_text FROM futsal_news ORDER BY id DESC LIMIT 1");
if ($news && $news->num_rows > 0) {
    $row = $news->fetch_assoc();
    $news_text = $row['news_text'];
}
?>


<!-- ===== News Ticker ===== -->
<div class="ticker-container">
    <div class="ticker-text"><?=htmlspecialchars($news_text)?></div>
</div>
<h2>Welcome User!</h2>

   <!-- ===== Top Controls ===== -->
<div class="top-controls">
    <div class="my-booking">
        <a href="my_bookings.php">My Booking</a>
    </div>
    <form method="get" class="search-form">
        <input type="text" name="city" placeholder="Enter City">
        <input type="submit" value="Search">
    </form>
</div>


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

<?php include '../includes/footer.php'; ?>
<style>

/* Top controls container */
.top-controls {
    display: flex;
    justify-content: space-between;
    align-items: center;
    max-width: 800px;
    margin: 30px auto;
    gap: 10px;
    flex-wrap: wrap;
}

/* My Booking button */
.my-booking a {
    display: inline-block;
    padding: 10px 20px;
    background: #2563eb;
    color: #fff;
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
    transition: background 0.3s ease, transform 0.2s ease;
}

.my-booking a:hover {
    background: #1d4ed8;
    transform: scale(1.05);
}

/* Search form */
.search-form {
    display: flex;
    gap: 10px;
    flex: 1;
    justify-content: flex-end;
}

.search-form input[type="text"] {
    flex: 1;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
}

.search-form input[type="text"]:focus {
    border-color: #2563eb;
    outline: none;
    box-shadow: 0 0 5px rgba(37,99,235,0.5);
}

.search-form input[type="submit"] {
    padding: 10px 20px;
    background: #2563eb;
    color: #fff;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.3s ease, transform 0.2s ease;
}

.search-form input[type="submit"]:hover {
    background: #1d4ed8;
    transform: scale(1.05);
}

/* Responsive adjustments */
@media(max-width: 600px) {
    .top-controls {
        flex-direction: column;
        align-items: stretch;
    }
    .search-form {
        justify-content: stretch;
    }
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


/* ===== News Ticker ===== */
.ticker-container { background:#ffe816; overflow:hidden; white-space:nowrap; padding:10px 0; font-weight:bold; }
.ticker-text { display:inline-block; padding-left:100%; animation:ticker 20s linear infinite; color:#111; font-family:'Merriweather', Georgia, 'Times New Roman', serif; }
@keyframes ticker { 0% { transform: translateX(0); } 100% { transform: translateX(-100%); } }

    /* Body styling */
body {
    font-family: Arial, sans-serif;
    background-color: #f3f4f6;
    margin: 0;
    padding: 0;
}

/* Heading */
h2 {
    text-align: center;
    margin-top: 40px;
    color: #111827;
    font-size: 28px;
}

/* Card container */
.dashboard-container {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 20px;
    margin: 40px auto;
}

/* Individual card */
.dashboard-card {
    background: #fff;
    padding: 30px 25px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    text-align: center;
    width: 200px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
}

/* Card hover effect */
.dashboard-card:hover {
    transform: translateY(-8px) scale(1.05);
    box-shadow: 0 12px 25px rgba(0,0,0,0.2);
}

/* Card buttons / links */
.dashboard-card a {
    display: block;
    margin-top: 15px;
    padding: 10px 20px;
    background: #2563eb;
    color: #fff;
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
    transition: background 0.3s ease, transform 0.2s ease;
}

.dashboard-card a:hover {
    background: #1d4ed8;
    transform: scale(1.05);
}

/* Responsive */
@media(max-width: 768px) {
    .dashboard-container {
        flex-direction: column;
        align-items: center;
    }
    .dashboard-card {
        width: 80%;
    }
}

</style>