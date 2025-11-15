<?php
session_start();
if(!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'manager'){
    header("Location: ../login.php");
    exit;
}

require '../includes/db.php';
$conn = db_connect();
include '../includes/header.php';

$manager_id = $_SESSION['user_id'];

// Fetch manager's futsal
$futsal_res = $conn->query("SELECT * FROM futsals WHERE manager_id='$manager_id'");
$futsal = $futsal_res->fetch_assoc();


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

<div class="dashboard-container">
    <h2>Manager Dashboard</h2>

    <?php if($futsal): ?>
        <p>Futsal Name: <?php echo htmlspecialchars($futsal['name']); ?></p>
        <div class="dashboard-links">
            <a href="my_futsal.php">Edit Futsal Info</a>
            <a href="manage_slots.php">Manage Slots</a>
        </div>

        <?php
        // Fetch bookings
        $bookings = $conn->query("
            SELECT b.id as booking_id, u.name as user_name, u.contact as user_contact, s.slot_date, s.start_time, s.end_time, b.status
            FROM bookings b
            JOIN slots s ON b.slot_id = s.id
            JOIN users u ON b.user_id = u.id
            WHERE s.futsal_id = '".$futsal['id']."'
            ORDER BY s.slot_date DESC, s.start_time ASC
        ");

        if($bookings->num_rows > 0):
        ?>
            <h3>Bookings</h3>
            <table class="dashboard-table">
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Contact</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                </tr>
                <?php while($b = $bookings->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $b['booking_id']; ?></td>
                        <td><?php echo htmlspecialchars($b['user_name']); ?></td>
                        <td><?php echo htmlspecialchars($b['user_contact']); ?></td>
                        <td><?php echo $b['slot_date']; ?></td>
                        <td><?php echo $b['start_time'] . " - " . $b['end_time']; ?></td>
                        <td><?php echo $b['status']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p>No bookings yet.</p>
        <?php endif; ?>

    <?php else: ?>
        <p>You have not added your futsal yet. <a href="my_futsal.php">Add Now</a></p>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>

<style>

    /* ===== News Ticker ===== */
.ticker-container { background:#ffe816; overflow:hidden; white-space:nowrap; padding:10px 0; font-weight:bold; }
.ticker-text { display:inline-block; padding-left:100%; animation:ticker 20s linear infinite; color:#111; font-family:'Merriweather', Georgia, 'Times New Roman', serif; }
@keyframes ticker { 0% { transform: translateX(0); } 100% { transform: translateX(-100%); } }

.dashboard-container {
    padding: 30px 15px;
    max-width: 1000px;
    margin: auto;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #4498ecff;
    border-radius: 10px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

/* Headings */
.dashboard-container h2 {
    text-align: center;
    color: #111827;
    font-size: 32px;
    margin-bottom: 20px;
}

.dashboard-container h3 {
    text-align: center;
    color: #2563eb;
    margin: 30px 0 20px;
}

/* Links */
.dashboard-links {
    text-align: center;
    margin-bottom: 20px;
}

.dashboard-links a {
    display: inline-block;
    margin: 10px 12px;
    padding: 10px 22px;
    background: #2563eb;
    color: #fff;
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
    transition: all 0.3s ease;
}

.dashboard-links a:hover {
    background: #1d4ed8;
    transform: scale(1.05);
}

/* Table */
.dashboard-table {
    width: 100%;
    border-collapse: collapse;
    margin: 0 auto 40px;
    background: #a75252ff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}

.dashboard-table th, .dashboard-table td {
    padding: 14px 10px;
    text-align: center;
    border-bottom: 1px solid #334e83ff;
}

.dashboard-table th {
    background-color: #2563eb;
    color: #fff;
}

.dashboard-table tr:hover {
    background-color: #05090eff;
}

/* Messages */
.dashboard-container p {
    text-align: center;
    font-size: 16px;
    color: #555;
    margin: 30px 0;
}

/* Responsive */
@media(max-width:768px){
    .dashboard-table th, .dashboard-table td {
        font-size: 14px;
        padding: 10px 6px;
    }
    .dashboard-links a {
        width: 80%;
        margin: 12px auto;
    }
}
</style>
