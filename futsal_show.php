<?php
session_start();
require 'includes/db.php';
$conn = db_connect();
include 'includes/header.php';

$news_text = '';

$news = $conn->query("SELECT news_text FROM futsal_news ORDER BY id DESC LIMIT 1");

if ($news && $news->num_rows > 0) {
    $row = $news->fetch_assoc();
    $news_text = $row['news_text'];
}

// Fetch all futsals
$futsals_res = $conn->query("SELECT * FROM futsals ORDER BY id DESC");
?>
<!-- ===== News Ticker ===== -->
<div class="ticker-container">
    <div class="ticker-text"><?=htmlspecialchars($news_text)?></div>
</div>

<!-- ===== Futsal Cards ===== -->
<div class="futsal-container">
<?php while($f = $futsals_res->fetch_assoc()): ?>
    <div class="futsal-card">
        <?php if($f['logo'] != ''): ?>
            <img src="<?=htmlspecialchars($f['logo'])?>" alt="<?=htmlspecialchars($f['name'])?>">
        <?php endif; ?>
        <h3><?=htmlspecialchars($f['name'])?></h3>
        <p><?=htmlspecialchars($f['city'])?> | <?=htmlspecialchars($f['address'])?></p>

        <?php if(isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'user'): ?>
            <a href="user/search_futsal.php?futsal_id=<?= $f['id'] ?>">Book Now</a>
        <?php else: ?>
            <a href="login.php">Book Please</a>
        <?php endif; ?>

    </div>
<?php endwhile; ?>
</div>

<?php include 'includes/footer.php'; ?>

<style>
    /* ===== News Ticker ===== */
.ticker-container { background:#ffe816; overflow:hidden; white-space:nowrap; padding:10px 0; font-weight:bold; }
.ticker-text { display:inline-block; padding-left:100%; animation:ticker 20s linear infinite; color:#111; font-family:'Merriweather', Georgia, 'Times New Roman', serif; }
@keyframes ticker { 0% { transform: translateX(0); } 100% { transform: translateX(-100%); } }

/* ===== Futsal Cards ===== */
.futsal-container { display:flex; flex-wrap:wrap; justify-content:center; gap:20px; padding:30px 10px; }
.futsal-card { position:relative; background:linear-gradient(145deg,#85f369,#160c14,#f1620e); width:280px; height:390px;  border-radius:10px; overflow:hidden; transform:translateY(30px); opacity:0; animation: fadeInUp 0.8s forwards; box-shadow:0px 10px 5px rgba(235,24,24,0.97); cursor:pointer; transition:transform 0.3s, box-shadow 0.3s; }
.futsal-card img { width:100%; height:230px; object-fit:cover; }
.futsal-card h3 { margin:10px 0;  font-size:18px; color: hsla(78, 95%, 58%, 0.96);; text-align:center; margin-top: 20px }
.futsal-card p { font-size:14px; color: white;  text-align:center; margin-bottom:0px; margin-top:25px; }
.futsal-card a { display:block; text-align:center; padding:10px 0; margin:0 15px 15px 15px; background:#2563eb; color:#fff; text-decoration:none; border-radius:5px; transition:0.3s ease, transform 0.2s ease; margin-top: 20px; }
.futsal-card a:hover { background:#1d4ed8; transform:scale(1.05); }
.futsal-card:hover { transform:translateY(-10px) scale(1.03); box-shadow:0 8px 20px rgba(0,0,0,0.2); }

/* Trailer Button */
.trailer-btn { position:absolute; bottom:20px; left:50%; transform:translateX(-50%); background: #fcca29; color:#000; width:140px; font-weight:500; padding:12px 20px; border-radius:30px; text-decoration:none; opacity:0; display:flex; justify-content:center; align-items:center; transition:all 0.5s ease; gap:5px; }
.futsal-card:hover .trailer-btn { bottom:80px; opacity:1; }
.trailer-btn:hover { background:#ff1a3c; color:#fff; box-shadow:0 0 15px rgba(108,250,26,0.94); }

@keyframes fadeInUp { to { opacity:1; transform:translateY(0); } }
@media(max-width:768px){ .futsal-card { width:90%; } }
</style>