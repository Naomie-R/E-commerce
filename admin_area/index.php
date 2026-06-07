<!-- connect file -->
<?php
session_start();

// If admin is not logged in, redirect to login page
if (!isset($_SESSION['admin_name'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<?php 
include('../includes/connect.php');
include('../functions/common_function.php');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE-edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <!-- bootstrap css link -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
     

     <!-- font awesome link -->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

     <!-- css file -->
 <link rel="stylesheet" href="../style.css">
<style>
.admin_image{
    width:100px;
    object-fit: contain;
}
.footer{
    position: absolute;
    bottom:0;
}
body{
    overflow-x:hidden;
}
.product_img{
    width:100px;
    object-fit:contain;
}
.profile_img {
    width: 100px;
    height: 100px;
    border-radius: 0%;
    object-fit: cover;
}

</style>

</head>
<body>
    <!-- navbar -->
     <div class="container-fluid p-0">
        <!-- first child -->
        <nav class="navbar navbar-expand-lg navbarlight bg-dark">
            <div class="container-fluid">
                <style>.logo{
    width: 15%;
    height: 15%;
}</style>
                <img src="../images/logo3.png" alt="" class="logo">
                <nav class="class text-light fw-bold p-1">ADMIN DASHBOARD</nav>
                <nav class="navbar navbar-expand-lg navbarlight bg-dark">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <ul class="navbar-nav ms-auto">
    <?php
    if (isset($_SESSION['admin_name'])) {
        echo "
            <li class='nav-item'>
                <span class='nav-link text-light fw-bold'>Welcome " . $_SESSION['admin_name'] . "</span>
            </li>
            <li class='nav-item'>
                <a class='nav-link text-light fw-bold' href='logout.php'>Logout</a>
            </li>
        ";
    } else {
        echo "
            <li class='nav-item'>
                <a class='nav-link text-light fw-bold' href='admin_login.php'>Login</a>
            </li>
        ";
    }
    ?>
</ul>

                        </li>
                    </ul>
                </nav>
            </div>
        </nav>

        <!-- second child -->
         <div class="bg-light">
            <h3 class="text-center p-2">Manage details</h3>
         </div>

         <!-- third child -->
          <div class="row">
            <div class="col-md-12 bg-secondary d-flex justify-content-center align-items-center py-4">
  <!-- Admin Image -->
  <div class="me-4 text-center">
    <?php
    if (isset($_SESSION['admin_name'])) {
        $admin_name = $_SESSION['admin_name'];
        $user_query = "SELECT * FROM `admin_table` WHERE admin_name='$admin_name'";
        $result_image = mysqli_query($con, $user_query);

        if ($result_image && mysqli_num_rows($result_image) > 0) {
            $row_image = mysqli_fetch_assoc($result_image);
            $admin_image = (!empty($row_image['admin_image'])) ? $row_image['admin_image'] : 'default.png';
            echo "<img src='admin_images/$admin_image' class='profile_img' alt='Admin Profile'>";
        } else {
            echo "<p class='text-light'>Admin not found</p>";
        }
    }
    ?>
  </div>

  <!-- Dashboard Buttons -->
  <div class="d-flex flex-wrap justify-content-center" style="max-width: 700px;">
    <a href="insert_product.php" class="btn btn-info text-black fw-bold m-2">Insert Products</a>
    <a href="index.php?view_products" class="btn btn-info text-black fw-bold m-2">View Products</a>
    <a href="index.php?insert_category" class="btn btn-info text-black fw-bold m-2">Insert Categories</a>
    <a href="index.php?view_categories" class="btn btn-info text-black fw-bold m-2">View Categories</a>
    <a href="index.php?list_orders" class="btn btn-info text-black fw-bold m-2">All Orders</a>
    <a href="index.php?list_payments" class="btn btn-info text-black fw-bold m-2">All Payments</a>
    <a href="index.php?list_users" class="btn btn-info text-black fw-bold m-2">List Users</a>
    <a href="index.php?view_messages" class="btn btn-info text-black fw-bold m-2">View Messages</a>
  </div>
</div>

          </div>
          <!-- fourth child -->
           <div class="container my-3">
            <?php 
            if(isset($_GET['insert_category'])){
                include('insert_categories.php');
            } 
            
            if(isset($_GET['view_products'])){
                include('view_products.php'); 
            }
            if(isset($_GET['edit_products'])){
                include('edit_products.php'); 
            }
            if(isset($_GET['delete_product'])){
                include('delete_product.php'); 
            }
            if(isset($_GET['view_categories'])){
                include('view_categories.php'); 
            }
            
            if(isset($_GET['edit_category'])){
                include('edit_category.php'); 
            }
            
            if(isset($_GET['delete_category'])){
                include('delete_category.php'); 
            }
            
            if(isset($_GET['list_orders'])){
                include('list_orders.php');
            }
            if(isset($_GET['delete_order'])){
                include('delete_order.php');
            }
            if(isset($_GET['list_payments'])){
                include('list_payments.php');
            }
            if(isset($_GET['delete_payment'])){
                include('delete_payment.php');
            }
            if(isset($_GET['list_users'])){
                include('list_users.php');
            }
            if(isset($_GET['view_messages'])){
                include('view_messages.php');
            }
            if(isset($_GET['delete_user'])){
                include('delete_user.php');
            }
            if(isset($_GET['logout'])){
                include('admin_login.php');
            }
            ?>
           </div>
          
          <!-- last child -->
           <!-- <div class="bg-info p-3 text-center footer">
            <p>All rights reserved Design by NR-2025</p>
        </div> -->
             <?php include("../includes/footer.php") ?> 

     </div>

<!-- bootstrap js link -->
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
 <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>

</body>
</html>