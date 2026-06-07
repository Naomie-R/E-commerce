<!-- connect file -->
<?php 
include('../includes/connect.php');
include('../functions/common_function.php');
session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ecommerce Website using PHP and MySQL.</title>
    <!-- boortstrap CSS link --> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
        <style>
body{
    overflow-x:hidden;
}
.profile_img{
    width:100%;
    margin:auto;
    display:block;
    height: 100%;
    object-fit:contain;
}
.edit_image{
    width:100px;
    height:100px;
    object-fit:contain;
}
     </style>
 <!-- font awesome link -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

   <!-- css file -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- navbar -->
     <div class="container-fluid p-0">
       <!-- first child --> 
         <nav class="navbar navbar-expand-lg bg-dark">
          <style>.logo{
    width: 15%;
    height: 15%;
}</style>
  <div class="container-fluid">
    <img src="../images/logo3.png" alt=""class="logo">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
   <!-- <div class="text-light fw-bold">NR_Store</div>-->
   
     <!-- <div class="d-flex justify-content-center my-2 w-100">
  <form class="d-flex" action="search_product.php" method="get" style="max-width: 600px; width: 100%;">
    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" name="search_data"/>
    <input type="submit" value="Search" class="btn btn-outline-light" name="search_data_product">
  </form>-->
</div>
<?php
        if(!isset($_SESSION['username'])){
  echo"   <li class='nav-item'>
          <a class='nav-link text-light fw-bold' href='#'>Welcome Guest</a>
        </li>";
}else{
  echo "<li class='nav-item'>
          <a class='nav-link text-light fw-bold' href='#'>Welcome ".$_SESSION['username']."</a>
        </li>";
}
if(!isset($_SESSION['username'])){
  echo" <li class='nav-item'>
          <a class='nav-link text-light fw-bold' href='./users_area/user_login.php'>Login</a>
        </li>";
}else{
  echo "<li class='nav-item'>
          <a class='nav-link text-light fw-bold' href='logout.php'>Logout</a>
        </li>";
}

?>
    </div>
  </div>
</nav>

<!-- calling cart function -->
 <?php
cart();
 ?>

<!-- second child -->
<nav class="navbar navbar-expand-lg navabar-dark bg-secondary">
  <ul class="navbar-nav me-auto">
        
  </ul>
  <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active text-light fw-bold" aria-current="page" href="../index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-light fw-bold" href="../display_all.php">Products</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-light fw-bold" href="../contact.php">Contacts</a>
        </li>
        <?php

if(isset($_SESSION['username'])){
  echo "<li class='nav-item'>
          <a class='nav-link text-light fw-bold' href='../users_area/profile.php'>My Account</a>
        </li>";
}else{
  echo "<li class='nav-item'>
          <a class='nav-link text-light fw-bold' href='../users_area/user_registration.php'> Register</a>
        </li>";
}

?>
         
         <li class="nav-item">
          <a class="nav-link text-light fw-bold" href="../cart.php"><i class="fa fa-shopping-cart" aria-hidden="true"></i><sup><?php  cart_item();?></sup></a>
           <li class="nav-item">
          <a class="nav-link text-light fw-bold" href="#">Total Price: <?php total_cart_price();?>Ksh</a>
        </li>
        </li>
      </ul>
</nav>

<!-- third child --> 
<div class="bg-dark">
  <h3 class="text-center text-light fw-bold"><i>NR_Store</i></h3>
  <p class="text-center text-light"><em>Your One-Stop Online Shop.</em></p>
</div>

<!-- fourth child -->
 <div class="row">
    <div class="col-md-2">
<ul class="navbar-nav bg-secondary text-center" style="height:100vh">
<li class="nav-item bg-dark">
          <a class="nav-link text-light" href="#"><h4>Your Profile</h4></a>
        </li>   
        
        <?php
$username=$_SESSION['username'];
$user_query="select * from `user_table` where username='$username'";
$result_image=mysqli_query($con,$user_query);
$row_image=mysqli_fetch_array($result_image);
$user_image=$row_image['user_image'];
echo "<li class='nav-item'>
          <img src='./user_images/$user_image' class='profile_img my-4' alt=''>
        </li>"

?>
           
        <li class="nav-item ">
          <a class="nav-link text-light" href="profile.php">Pending orders</a>
        </li>
        <li class="nav-item ">
          <a class="nav-link text-light" href="profile.php?edit_account">Edit Account</a>
        </li>
        <li class="nav-item ">
          <a class="nav-link text-light" href="profile.php?my_orders">My orders</a>
        </li>
        <li class="nav-item ">
          <a class="nav-link text-light" href="profile.php?delete_account">Delete Account</a>
        </li>
        <li class="nav-item ">
          <a class="nav-link text-light" href="logout.php">Logout</a>
        </li>
</ul>
    </div>
    <div class="col-md-10 text-center">
        <?php get_user_order_details();
        if(isset($_GET['edit_account'])){
            include('edit_account.php');
        }
        if(isset($_GET['my_orders'])){
            include('user_orders.php');
        }
        if(isset($_GET['delete_account'])){
            include('delete_account.php');
        }
        ?>
    </div>
 </div>



<!-- last child -->
<!-- include footer -->
 <?php include("../includes/footer.php") ?> 
     </div>

<!-- bootstrap js link -->
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
</body>
</html>