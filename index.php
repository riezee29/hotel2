<?php
require "config.php";
$prices = $pdo->query("SELECT * FROM prices ORDER BY id")->fetchAll();
$counts = $pdo->query("SELECT room_type, COUNT(*) total FROM rooms WHERE is_active=1 GROUP BY room_type")->fetchAll();
$countMap = [];
foreach ($counts as $c) $countMap[$c['room_type']] = $c['total'];
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Welcome | 24/7 Hotel</title><link rel="stylesheet" href="style.css"></head>
<body>
<header class="topbar"><a class="brand" href="index.php">24/7 HOTEL</a><nav>
<a href="index.php">Home</a><?php if (logged_in()): ?><a href="<?=($_SESSION['role']==='moderator'?'admin.php':'customer.php')?>">Dashboard</a><a href="logout.php">Logout</a><?php else: ?><a href="login.php">Login</a><a class="nav-button" href="register.php">Create account</a><?php endif; ?>
</nav></header>
<section class="hero"><div class="hero-content"><span class="eyebrow">COMFORT • CONVENIENCE • VALUE</span><h1>Your room, your time.</h1><p>Book a room that fits your schedule. Our hotel is open 24 hours a day, 7 days a week.</p><a class="button" href="<?=logged_in()?(($_SESSION['role']==='moderator')?'admin.php':'customer.php'):'register.php'?>">Book a room</a></div></section>
<main class="container"><div class="section-heading"><div><span class="eyebrow">ROOM OPTIONS</span><h2>Choose your room</h2></div><p>Room availability depends on your selected check-in and check-out time.</p></div>
<div class="room-grid">
<?php foreach ($prices as $p): ?><article class="room-card"><div class="room-symbol">✦</div><h3><?=h($p['room_type'])?></h3><p><?=h($countMap[$p['room_type']] ?? 0)?> rooms in this category</p><div class="price-list"><div><span>3 hours</span><strong>₱<?=number_format($p['price_3_hours'],2)?></strong></div><div><span>10 hours</span><strong>₱<?=number_format($p['price_10_hours'],2)?></strong></div><div><span>22 hours</span><strong>₱<?=number_format($p['price_22_hours'],2)?></strong></div></div></article><?php endforeach; ?>
</div><div class="info-strip"><div><strong>24/7</strong><span>Open every day</span></div><div><strong>20</strong><span>Total rooms</span></div><div><strong>3, 10, or 22</strong><span>Hour booking options</span></div></div>
</main><footer>© <?=date('Y')?> 24/7 Hotel Reservation System</footer></body></html>
