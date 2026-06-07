<?php
include('includes/connect.php');
include('functions/common_function.php');
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us — NR Store</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include('includes/navbar.php'); ?>

<!-- Hero -->
<div class="about-hero" style="height:280px;display:flex;align-items:center;justify-content:center;">
    <h1>About NR Store</h1>
</div>

<div class="container py-5" style="margin-top:-60px;position:relative;z-index:2;">
    <div class="row justify-content-center">
        <div class="col-md-10 about-card p-5">
            <h3 class="mb-3 text-center">Who We Are</h3>
            <p class="text-muted text-center" style="font-size:15px;max-width:600px;margin:0 auto 40px;">
                Welcome to NR Store — a vibrant beauty marketplace crafted for trendsetters and savvy shoppers.
                We offer hand-picked makeup and beauty products, delivering quality and uniqueness in every order.
            </p>

            <h3 class="mt-4 mb-3 text-center">Our Mission</h3>
            <p class="text-muted text-center" style="font-size:15px;max-width:600px;margin:0 auto 40px;">
                To make beauty shopping simple, inspiring, and accessible — combining seamless experiences
                with products that bring confidence and delight to your daily life.
            </p>

            <h3 class="mt-4 mb-4 text-center">Why Shop With Us?</h3>
            <div class="row text-center about-features g-4">
                <div class="col-md-3 col-6">
                    <i class="fas fa-tags"></i>
                    <h6 class="mt-2">Best Prices</h6>
                    <p>Affordable deals on all items</p>
                </div>
                <div class="col-md-3 col-6">
                    <i class="fas fa-award"></i>
                    <h6 class="mt-2">Top Quality</h6>
                    <p>Only trusted products listed</p>
                </div>
                <div class="col-md-3 col-6">
                    <i class="fas fa-headset"></i>
                    <h6 class="mt-2">24/7 Support</h6>
                    <p>We're here when you need us</p>
                </div>
                <div class="col-md-3 col-6">
                    <i class="fas fa-heart"></i>
                    <h6 class="mt-2">Made with Love</h6>
                    <p>Curated with care for you</p>
                </div>
            </div>

            <p class="text-center mt-5">
                <a href="display_all.php" class="btn btn-secondary rounded-pill px-5 py-2">Start Shopping</a>
            </p>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
