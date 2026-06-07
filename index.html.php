<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>NR Store — Beauty & Makeup</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;1,300&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .hero { height:100vh; background:url('images/shop.png') no-repeat center/cover; display:flex; align-items:center; justify-content:center; text-align:center; color:white; position:relative; }
        .hero-overlay { position:absolute; inset:0; background:linear-gradient(160deg,rgba(0,0,0,.62) 0%,rgba(139,74,87,.35) 100%); z-index:1; }
        .hero-content { z-index:2; animation:fadeInUp .9s ease both; }
        .hero-nav { position:absolute; top:0; left:0; right:0; z-index:10; padding:24px 48px; display:flex; align-items:center; justify-content:space-between; background:linear-gradient(to bottom,rgba(0,0,0,.5),transparent); }
        .hero-nav-brand { font-family:'Cormorant Garamond',serif; font-size:26px; font-style:italic; color:white; letter-spacing:3px; }
        .hero-nav-links { display:flex; gap:6px; }
        .hero-nav-link { color:rgba(255,255,255,.82); font-size:11px; letter-spacing:2px; text-transform:uppercase; padding:8px 16px; border-radius:20px; transition:.3s; }
        .hero-nav-link:hover { background:rgba(255,255,255,.15); color:white; }
        .promo-pill { display:inline-flex; align-items:center; gap:8px; background:rgba(201,120,138,.25); border:1px solid rgba(240,192,202,.4); color:#F0C0CA; font-size:11px; letter-spacing:2px; text-transform:uppercase; padding:6px 20px; border-radius:30px; margin-bottom:22px; backdrop-filter:blur(8px); }
        .scroll-hint { position:absolute; bottom:36px; left:50%; transform:translateX(-50%); z-index:3; display:flex; flex-direction:column; align-items:center; gap:10px; color:rgba(255,255,255,.6); font-size:10px; letter-spacing:3px; text-transform:uppercase; }
        .scroll-line { width:1px; height:44px; background:linear-gradient(to bottom,rgba(240,192,202,.8),transparent); animation:float 2s ease-in-out infinite; }
        .feature-strip { background:#FDF0F2; border-top:1px solid rgba(201,120,138,.15); border-bottom:1px solid rgba(201,120,138,.15); padding:20px 0; }
        .feature-item { display:flex; align-items:center; gap:12px; justify-content:center; }
        .feature-item i { color:#C9788A; font-size:18px; }
        .feature-item span { font-size:11px; letter-spacing:2px; text-transform:uppercase; font-weight:500; color:#2C2C2C; }
    </style>
</head>
<body>
<div class="hero">
    <div class="hero-overlay"></div>
    <nav class="hero-nav">
        <div class="hero-nav-brand">NR Store</div>
        <div class="hero-nav-links">
            <a href="index.php" class="hero-nav-link">Home</a>
            <a href="display_all.php" class="hero-nav-link">Shop</a>
            <a href="about.php" class="hero-nav-link">About</a>
            <?php if(isset($_SESSION['username'])): ?>
            <a href="users_area/profile.php" class="hero-nav-link">My Account</a>
            <?php else: ?>
            <a href="users_area/user_login.php" class="hero-nav-link">Login</a>
            <?php endif; ?>
        </div>
    </nav>
    <div class="hero-content">
        <div class="promo-pill"><i class="fas fa-star fa-xs"></i> New Collection 2025</div>
        <h1 style="font-family:'Cormorant Garamond',serif;font-size:clamp(48px,8vw,90px);font-weight:300;color:white;letter-spacing:4px;font-style:italic;text-shadow:0 4px 30px rgba(0,0,0,.3);margin-bottom:16px;">Welcome to<br>NR Store</h1>
        <p style="font-size:13px;letter-spacing:4px;text-transform:uppercase;color:rgba(240,192,202,.9);margin-bottom:38px;">Discover beautiful products curated just for you</p>
        <a href="display_all.php" class="btn-start">Start Shopping</a>
    </div>
    <div class="scroll-hint"><div class="scroll-line"></div><span>Scroll</span></div>
</div>
<div class="feature-strip">
    <div class="container">
        <div class="row g-3">
            <div class="col-6 col-md-3"><div class="feature-item"><i class="fas fa-truck"></i><span>Free Delivery</span></div></div>
            <div class="col-6 col-md-3"><div class="feature-item"><i class="fas fa-undo"></i><span>Easy Returns</span></div></div>
            <div class="col-6 col-md-3"><div class="feature-item"><i class="fas fa-shield-alt"></i><span>Secure Payment</span></div></div>
            <div class="col-6 col-md-3"><div class="feature-item"><i class="fas fa-headset"></i><span>24/7 Support</span></div></div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
