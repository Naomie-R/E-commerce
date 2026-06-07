<?php
include('includes/connect.php');
include('functions/common_function.php');
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search — NR Store</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php cart(); ?>
<?php include('includes/navbar.php'); ?>

<div class="container-fluid p-0">
  <div class="row g-0">
    <div class="col-md-10 p-4">
      <?php if(isset($_GET['search_data'])): ?>
      <div style="margin-bottom:28px;padding-bottom:16px;border-bottom:1px solid #f0e8ea;">
        <p style="font-size:10px;letter-spacing:4px;text-transform:uppercase;color:#C9788A;margin-bottom:4px;">Results for</p>
        <h2 style="font-family:'Cormorant Garamond',serif;font-size:34px;font-weight:300;color:#1A1A1A;margin:0;">"<?php echo htmlspecialchars($_GET['search_data']); ?>"</h2>
      </div>
      <?php endif; ?>
      <div class="row g-4">
        <?php
        if(isset($_GET['search_data_product'])) { search_product(); }
        else { getproducts(); }
        get_unique_categories();
        ?>
      </div>
    </div>
    <div class="col-md-2 bg-secondary p-0">
      <ul class="navbar-nav text-center">
        <li class="nav-item bg-dark"><a href="#" class="nav-link"><h4>Categories</h4></a></li>
        <?php getcategories(); ?>
      </ul>
    </div>
  </div>
</div>

<?php include('includes/footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
