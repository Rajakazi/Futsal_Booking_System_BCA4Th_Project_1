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

// Fetch slides
$slides_res = $conn->query("SELECT * FROM slider_images ORDER BY id DESC");
$slides = [];
while($row = $slides_res->fetch_assoc()) {
    $slides[] = $row;
}

?>

<!-- ===== Slider ===== -->
<div class="slider-container">
<?php foreach($slides as $s): ?>
    <div class="slider-slide" style="background-image:url('uploads/<?=htmlspecialchars($s['image_name'] ?? '')?>');">
        <div class="slider-overlay">
            <h2><?=htmlspecialchars($s['slide_text'] ?? '')?></h2>
            <?php if(!empty($s['slide_paragraph'] ?? '')): ?>
                <p><?=htmlspecialchars($s['slide_paragraph'])?></p>
            <?php endif; ?>
            <?php if(!empty($s['button_text'] ?? '') && !empty($s['button_link'] ?? '')): ?>
                <a href="<?=htmlspecialchars($s['button_link'])?>" target="_blank"><?=htmlspecialchars($s['button_text'])?></a>
            <?php endif; ?>
        </div>
    </div>
<?php endforeach; ?>
    <div class="slider-dots"></div>
</div>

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
            <a href="login.php">Futsal Book Now</a>
        <?php endif; ?>

    </div>
<?php endwhile; ?>
</div>

<?php include 'includes/footer.php'; ?>

<style>
    
/* ===== Slider ===== */
.slider-container { position:relative; width:100%; max-width:1500px; overflow:hidden; border-radius:1px; box-shadow:0 8px 25px rgba(248, 22, 22, 0.88); margin:auto; }
.slider-slide { position:relative; width:100%; height:450px; display:none; background-size:cover; background-position:center; }
.slider-slide.active { display:block; }
.slider-overlay { position:absolute; top:0; left:0; width:100%; height:100%; background: rgba(24, 17, 17, 0.59); display:flex; flex-direction:column; justify-content:center; align-items:center; text-align:center; padding:0 20px; }
.slider-overlay h2 { font-weight:700; color:#74f708ff; font-size:49px; margin-bottom:15px; text-shadow:2px 12px 15px #e2e9e2fc; font-family:'Merriweather', Georgia, 'Times New Roman', serif; }
.slider-overlay p { font-weight:600; color:hsla(59, 98%, 51%, 0.99); font-size:25px; margin-bottom:20px; max-width:700px; text-shadow:1px 10px 4px hsla(0, 73%, 57%, 0.97); font-family:'Lato', 'Open Sans', 'Gill Sans', Calibri, sans-serif; }
.slider-overlay a { display:inline-block; padding:12px 30px; background:#ff4c60; color:#fff; font-weight:bold;  border-radius:6px; text-decoration:none; transition:0.3s; font-family:'Times New Roman'; }
.slider-overlay a:hover { background:#ff1a3c; }
.slider-dots { position:absolute; bottom:20px; width:100%; text-align:center; }
.slider-dots span { display:inline-block; width:20px; height:4px; margin:0 6px; background: rgba(255,255,255,0.5); border-radius:20%; cursor:pointer; transition:0.3s; }
.slider-dots span.active { background:#ff4c60; }

/* ===== News Ticker ===== */
.ticker-container { background:#ffe816; overflow:hidden; white-space:nowrap; padding:10px 0; font-weight:bold; }
.ticker-text { display:inline-block; padding-left:100%; animation:ticker 20s linear infinite; color:#111; font-family:'Merriweather', Georgia, 'Times New Roman', serif; }
@keyframes ticker { 0% { transform: translateX(0); } 100% { transform: translateX(-100%); } }

/* ===== Futsal Cards ===== */
.futsal-container { display:flex; flex-wrap:wrap; justify-content:center; gap:25px; padding:30px 10px; }
.futsal-card { position:relative; background:linear-gradient(145deg,#85f369,#160c14,#f1620e); width:290px; height:390px;  border-radius:10px; overflow:hidden; transform:translateY(30px); opacity:0; animation: fadeInUp 0.8s forwards; box-shadow:0px 10px 5px rgba(235,24,24,0.97); cursor:pointer; transition:transform 0.3s, box-shadow 0.3s; }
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

<script>
// Fade in cards on scroll
document.addEventListener('DOMContentLoaded', () => {
    const cards = document.querySelectorAll('.futsal-card');
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if(entry.isIntersecting){
                entry.target.style.opacity = 1;
                entry.target.style.transform = "translateY(0)";
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });
    cards.forEach(card => observer.observe(card));
});

// Slider functionality

let slides = document.querySelectorAll('.slider-slide');
let dotsContainer = document.querySelector('.slider-dots');
let current = 0;

slides.forEach((s,i)=>{
    let dot = document.createElement('span');
    if(i===0) dot.classList.add('active');
    dot.addEventListener('click',()=>{ goToSlide(i); });
    dotsContainer.appendChild(dot);
});

function showSlide(index){
    slides.forEach(s=>s.classList.remove('active'));
    slides[index].classList.add('active');
    let dots = document.querySelectorAll('.slider-dots span');
    dots.forEach(d=>d.classList.remove('active'));
    dots[index].classList.add('active');
}
function goToSlide(index){ current=index; showSlide(current); }
function nextSlide(){ current=(current+1)%slides.length; showSlide(current); }
setInterval(nextSlide,5000);
showSlide(current);
</script>
