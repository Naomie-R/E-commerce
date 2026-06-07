<?php
// Shared navbar — include at top of every page after session_start()
$current = basename($_SERVER['PHP_SELF']);
?>
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;1,300;1,400&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- TOP NAVBAR -->
<nav class="navbar navbar-expand-lg bg-dark" style="position:sticky;top:0;z-index:1000;">
  <div class="container-fluid gap-3">
    <a href="index.php"><img src="images/logo3.png" alt="NR Store" class="logo"></a>
    <span class="brand-name">NR_Store</span>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#topNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-center" id="topNav">
      <form class="d-flex" action="search_product.php" method="get" style="max-width:540px;width:100%;">
        <input class="form-control" type="search" placeholder="Search for products..." name="search_data">
        <input type="submit" value="Search" class="btn btn-outline-light" name="search_data_product">
      </form>
    </div>

    <ul class="navbar-nav flex-row gap-1 ms-auto">
      <?php if(!isset($_SESSION['username'])): ?>
        <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-user-circle me-1"></i>Guest</a></li>
        <li class="nav-item"><a class="nav-link" href="./users_area/user_login.php"><i class="fas fa-sign-in-alt me-1"></i>Login</a></li>
      <?php else: ?>
        <li class="nav-item"><a class="nav-link" href="./users_area/profile.php"><i class="fas fa-user-circle me-1"></i><?php echo $_SESSION['username']; ?></a></li>
        <li class="nav-item"><a class="nav-link" href="./users_area/logout.php"><i class="fas fa-sign-out-alt me-1"></i>Logout</a></li>
      <?php endif; ?>
    </ul>
  </div>
</nav>

<!-- SECONDARY NAVBAR -->
<nav class="navbar navbar-expand-lg bg-secondary">
  <div class="container-fluid">
    <div class="collapse navbar-collapse" id="secNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link<?= $current=='index.php'?' active':'' ?>" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link<?= $current=='display_all.php'?' active':'' ?>" href="display_all.php">Products</a></li>
        <li class="nav-item"><a class="nav-link<?= $current=='contact.php'?' active':'' ?>" href="contact.php">Contact</a></li>
        <li class="nav-item"><a class="nav-link<?= $current=='about.php'?' active':'' ?>" href="about.php">About Us</a></li>
        <?php if(isset($_SESSION['username'])): ?>
          <li class="nav-item"><a class="nav-link" href="./users_area/profile.php">My Account</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="./users_area/user_registration.php">Register</a></li>
        <?php endif; ?>
      </ul>
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item">
          <a class="nav-link cart-link" href="cart.php">
            <i class="fa fa-shopping-cart"></i>
            <sup><?php cart_item(); ?></sup>
            &nbsp;Ksh <strong><?php total_cart_price(); ?></strong>
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- STORE BANNER -->
<div class="bg-dark text-center">
  <h3 class="fw-bold"><i>NR_Store</i></h3>
  <p><em>Your One-Stop Online Shop.</em></p>
</div>
