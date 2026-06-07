
<?php 
include('includes/connect.php');
include('functions/common_function.php');
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ecommerce Website using PHP and MySQL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        body { overflow-x: hidden; }
        .logo { width: 15%; height: 15%; }
        .cart_img { width: 100px; height: auto; }
    </style>
</head>
<body>
    <div class="container-fluid p-0">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg bg-dark">
            <div class="container-fluid">
                <img src="images/logo3.png" alt="" class="logo">
                <div class="text-light fw-bold">NR_Store</div>
                <div class="d-flex justify-content-center my-2 w-100">
                    <form class="d-flex" action="search_product.php" method="get" style="max-width: 600px; width: 100%;">
                        <input class="form-control me-2" type="search" placeholder="Search" name="search_data"/>
                        <input type="submit" value="Search" class="btn btn-outline-light" name="search_data_product">
                    </form>
                </div>
                <ul class="navbar-nav ms-auto">
                    <?php
                        if(!isset($_SESSION['username'])){
                            echo "<li class='nav-item'><a class='nav-link text-light fw-bold' href='#'>Welcome Guest</a></li>";
                            echo "<li class='nav-item'><a class='nav-link text-light fw-bold' href='./users_area/user_login.php'>Login</a></li>";
                        } else {
                            echo "<li class='nav-item'><a class='nav-link text-light fw-bold' href='#'>Welcome ".$_SESSION['username']."</a></li>";
                            echo "<li class='nav-item'><a class='nav-link text-light fw-bold' href='./users_area/logout.php'>Logout</a></li>";
                        }
                    ?>
                </ul>
            </div>
        </nav>

        <?php cart(); ?>

        <!-- Second Navbar -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
            <div class="container-fluid">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link text-light fw-bold" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link text-light fw-bold" href="display_all.php">Products</a></li>
                    <li class="nav-item"><a class="nav-link text-light fw-bold" href="contact.php">Contacts</a></li>
                    <li class="nav-item"><a class="nav-link text-light fw-bold" href="about.php">About Us</a></li>
                    <?php
                        if(isset($_SESSION['username'])){
                            echo "<li class='nav-item'><a class='nav-link text-light fw-bold' href='./users_area/profile.php'>My Account</a></li>";
                        } else {
                            echo "<li class='nav-item'><a class='nav-link text-light fw-bold' href='./users_area/user_registration.php'>Register</a></li>";
                        }
                    ?>
                    
                    <li class="nav-item">
                        <a class="nav-link text-light fw-bold" href="cart.php"><i class="fa fa-shopping-cart"></i><sup><?php cart_item(); ?></sup></a>
                    </li>
                    <li class="nav-item">
    <a class="nav-link text-light fw-bold navbar-total-price" id="navbar-total" href="#">Total Price: <?php total_cart_price(); ?> Ksh</a>
</li>
                </ul>
            </div>
        </nav>

        <!-- Banner -->
        <div class="bg-dark text-light text-center p-2">
            <h3><i>NR_Store</i></h3>
            <p><em>Your One-Stop Online Shop.</em></p>
        </div>

        <!-- Cart Table -->
        <div class="container">
            <form action="" method="post">
                <table class="table table-bordered text-center">
                    <?php
                        $get_ip_add = getIPAddress();
                        $total_price = 0;
                        $cart_query = "SELECT * FROM `cart_details` WHERE ip_address='$get_ip_add'";
                        $result = mysqli_query($con, $cart_query);
                        $result_count = mysqli_num_rows($result);

                        if($result_count > 0){
                            echo "
                            <thead>
                                <tr>
                                    <th>Product Title</th>
                                    <th>Product Image</th>
                                    <th>Quantity</th>
                                    <th>Total Price</th>
                                    <th>Remove</th>
                                    <th colspan='2'>Operations</th>
                                </tr>
                            </thead>
                            <tbody>
                            ";

                            while($row = mysqli_fetch_array($result)){
                                $product_id = $row['product_id'];
                                $qty = $row['quantity'];

                                $select_product = "SELECT * FROM `products` WHERE product_id='$product_id'";
                                $result_product = mysqli_query($con, $select_product);
                                $product = mysqli_fetch_assoc($result_product);

                                $product_title = $product['product_title'];
                                $product_image = $product['product_image'];
                                $product_price = $product['product_price'];
                                $product_total = $product_price * $qty;
                                $total_price += $product_total;
                    ?>
                    <tr>
                        <td><?php echo $product_title; ?></td>
                        <td><img src="./admin_area/product_images/<?php echo $product_image; ?>" class="cart_img" alt=""></td>
                        <td>
                            <input type="number" name="qty[<?php echo $product_id; ?>]" value="<?php echo $qty; ?>" class="form-control w-50 mx-auto quantity-input" min="1">
                        </td>
                        <td><?php echo $product_total; ?> Ksh</td>
                        <td>
                            <input type="checkbox" name="removeitem[]" value="<?php echo $product_id; ?>">
                        </td>
                        <td colspan="2">
                            <button type="button" data-product-id="<?php echo $product_id; ?>" class="btn btn-info btn-sm fw-bold update-cart-btn">Update Cart</button>
                            <input type="submit" value="Remove Item" name="remove_cart" class="btn btn-danger btn-sm fw-bold">
                        </td>
                    </tr>
                    <?php
                            }
                        } else {
                            echo "<h2 class='text-center text-danger'>Cart is empty</h2>";
                        }
                    ?>
                    </tbody>
                </table>

                <!-- Subtotal + Buttons -->
                <div class="d-flex justify-content-between mb-5">
                    <?php if($result_count > 0): ?>
                        <h4 class="px-3">Subtotal: <strong class="text-info subtotal-price" id="subtotal"><?php echo $total_price; ?> Ksh</strong></h4>
                        <div>
                            <input type="submit" value="Continue Shopping" name="continue_shopping" class="btn btn-info fw-bold px-3 py-2">
                            <a href="./users_area/checkout.php" class="btn btn-secondary fw-bold px-3 py-2 text-light text-decoration-none">Checkout</a>
                        </div>
                    <?php else: ?>
                        <input type="submit" value="Continue Shopping" name="continue_shopping" class="btn btn-info fw-bold px-3 py-2">
                    <?php endif; ?>
                </div>
            </form>



            <?php
                // Update Quantity Logic
                if (isset($_POST['update_cart']) && isset($_POST['qty'])) {
                    foreach ($_POST['qty'] as $product_id => $qty) {
                        $qty = intval($qty);
                        if ($qty > 1) {
                            $update_cart = "UPDATE `cart_details` SET quantity=$qty WHERE ip_address='$get_ip_add' AND product_id=$product_id";
                            mysqli_query($con, $update_cart);
                        }
                    }
                    echo "<script>window.open('cart.php','_self')</script>";
                }

                // Remove Items
                if (isset($_POST['remove_cart']) && isset($_POST['removeitem'])) {
                    foreach ($_POST['removeitem'] as $remove_id) {
                        $delete_query = "DELETE FROM `cart_details` WHERE product_id=$remove_id AND ip_address='$get_ip_add'";
                        mysqli_query($con, $delete_query);
                    }
                    echo "<script>window.open('cart.php','_self')</script>";
                }

                // Continue Shopping
                if (isset($_POST['continue_shopping'])) {
                    echo "<script>window.open('display_all.php','_self')</script>";
                }
            ?>
        </div>

        <!-- Footer -->
        <?php include("./includes/footer.php") ?>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.querySelectorAll('.update-cart-btn').forEach(button => {
    button.addEventListener('click', function () {
        const row = this.closest('tr');
        const productId = this.dataset.productId;
        const quantity = row.querySelector('.quantity-input').value;

        fetch('update_cart_ajax.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `product_id=${productId}&quantity=${quantity}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                // Update subtotal and navbar
                document.getElementById('subtotal').innerText = data.subtotal + " Ksh";
                document.getElementById('navbar-total').innerText = "Total Price: " + data.subtotal + " Ksh";

                // Optional: reload just the cart table if needed
                // location.reload(); // Not needed unless you want full refresh
            } else {
                alert("Update failed");
            }
        })
        .catch(error => console.error('Error:', error));
    });
});
</script>




</body>
</html>
