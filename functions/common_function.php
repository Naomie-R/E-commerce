<?php
// Ensure database connection is included only once
if (!isset($con)) {
    include_once('./includes/connect.php');
}

// ========== Get Products ========== //
if (!function_exists('getproducts')) {
    function getproducts() {
        global $con;
        if (!isset($_GET['category'])) {
            $select_query = "SELECT * FROM products ORDER BY rand()";
            $result_query = mysqli_query($con, $select_query);

            while ($row = mysqli_fetch_assoc($result_query)) {
                $product_id = $row['product_id'];
                $product_title = $row['product_title'];
                $product_description = $row['product_description'];
                $product_image = $row['product_image'] ?? 'default.jpg';
                $product_price = $row['product_price'];

                echo "<div class='col-md-4 mb-2 shadow-sm border-0 rounded-4 overflow-hidden bg-white h-100 d-flex flex-column'>
                        <div class='card'>
                            <img src='./admin_area/product_images/$product_image' class='card-img-top' alt='$product_title'>
                            <div class='card-body'>
                                <h5 class='card-title'>$product_title</h5>
                                <p class='card-text'>$product_description</p>
                                <p class='card-text'>Price: $product_price Kes</p>
                                <a href='display_all.php?add_to_cart=$product_id' class='btn btn-dark fw-bold'>Add to cart</a>
                            </div>
                        </div>
                    </div>";
            }
        }
    }
}

// ========== Get All Products ========== //
if (!function_exists('get_all_products')) {
    function get_all_products() {
        global $con;
        if (!isset($_GET['category'])) {
            $select_query = "SELECT * FROM products ORDER BY rand()";
            $result_query = mysqli_query($con, $select_query);

            while ($row = mysqli_fetch_assoc($result_query)) {
                $product_id = $row['product_id'];
                $product_title = $row['product_title'];
                $product_description = $row['product_description'];
                $product_image = $row['product_image'] ?? 'default.jpg';
                $product_price = $row['product_price'];

                echo "<div class='col-md-4 mb-2'>
                        <div class='card'>
                            <img src='./admin_area/product_images/$product_image' class='card-img-top' alt='$product_title'>
                            <div class='card-body'>
                                <h5 class='card-title'>$product_title</h5>
                                <p class='card-text'>$product_description</p>
                                <p class='card-text'>Price: $product_price Kes</p>
                                <a href='display_all.php?add_to_cart=$product_id' class='btn btn-dark fw-bold'>Add to cart</a>
                            </div>
                        </div>
                    </div>";
            }
        }
    }
}

// ========== Get Unique Category Products ========== //
if (!function_exists('get_unique_categories')) {
    function get_unique_categories() {
        global $con;
        if (isset($_GET['category'])) {
            $category_id = $_GET['category'];
            $select_query = "SELECT * FROM products WHERE category_id=$category_id";
            $result_query = mysqli_query($con, $select_query);
            $num_of_rows = mysqli_num_rows($result_query);

            if ($num_of_rows == 0) {
                echo "<h2 class='text-center text-danger'>No stock for this category</h2>";
            }

            while ($row = mysqli_fetch_assoc($result_query)) {
                $product_id = $row['product_id'];
                $product_title = $row['product_title'];
                $product_description = $row['product_description'];
                $product_image = $row['product_image'] ?? 'default.jpg';
                $product_price = $row['product_price'];

                echo "<div class='col-md-4 mb-2'>
                        <div class='card'>
                            <img src='./admin_area/product_images/$product_image' class='card-img-top' alt='$product_title'>
                            <div class='card-body'>
                                <h5 class='card-title'>$product_title</h5>
                                <p class='card-text'>$product_description</p>
                                <p class='card-text'>Price: $product_price Kes</p>
                                <a href='display_all.php?add_to_cart=$product_id' class='btn btn-dark'>Add to cart</a>
                            </div>
                        </div>
                    </div>";
            }
        }
    }
}

// ========== Display Categories in Sidebar ========== //
if (!function_exists('getcategories')) {
    function getcategories() {
        global $con;
        $select_categories = "SELECT * FROM categories";
        $result_categories = mysqli_query($con, $select_categories);

        while ($row_data = mysqli_fetch_assoc($result_categories)) {
            $category_title = $row_data['category_title'];
            $category_id = $row_data['category_id'];

            echo "<li class='nav-item'>
                    <a href='display_all.php?category=$category_id' class='nav-link text-light py-2'>$category_title</a>
                    <hr class='my-3 bg-light' style='opacity: 1.5;'>
                </li>";
        }
    }
}

// ========== Search Product ========== //
if (!function_exists('search_product')) {
    function search_product() {
        global $con;
        if (isset($_GET['search_data'])) {
            $search_value = $_GET['search_data'];
            $search_query = "SELECT * FROM products WHERE product_keywords LIKE '%$search_value%'";
            $result_query = mysqli_query($con, $search_query);
            $num_of_rows = mysqli_num_rows($result_query);

            if ($num_of_rows == 0) {
                echo "<h2 class='text-center text-danger'>No results match!</h2>";
            }

            while ($row = mysqli_fetch_assoc($result_query)) {
                $product_id = $row['product_id'];
                $product_title = $row['product_title'];
                $product_description = $row['product_description'];
                $product_image = $row['product_image'] ?? 'default.jpg';
                $product_price = $row['product_price'];

                echo "<div class='col-md-4 mb-2'>
                        <div class='card'>
                            <img src='./admin_area/product_images/$product_image' class='card-img-top' alt='$product_title'>
                            <div class='card-body'>
                                <h5 class='card-title'>$product_title</h5>
                                <p class='card-text'>$product_description</p>
                                <p class='card-text'>Price: $product_price </p>
                                <a href='display_all.php?add_to_cart=$product_id' class='btn btn-dark'>Add to cart</a>
                            </div>
                        </div>
                    </div>";
            }
        }
    }
}

// ========== Get IP Address ========== //
if (!function_exists('getIPAddress')) {
    function getIPAddress() {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            return $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            return $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            return $_SERVER['REMOTE_ADDR'];
        }
    }
}

// ========== Cart ========== //
if (!function_exists('cart')) {
    function cart() {
        global $con;
        if (isset($_GET['add_to_cart'])) {
            $ip = getIPAddress();
            $product_id = $_GET['add_to_cart'];
            $check_query = "SELECT * FROM cart_details WHERE ip_address='$ip' AND product_id=$product_id";
            $check_result = mysqli_query($con, $check_query);

            if (mysqli_num_rows($check_result) > 0) {
                echo "<script>alert('This item is already in your cart')</script>";
            } else {
                $insert_query = "INSERT INTO cart_details (product_id, ip_address, quantity) VALUES ($product_id, '$ip', 1)";
                mysqli_query($con, $insert_query);
                echo "<script>alert('Item added to cart')</script>";
            }
            echo "<script>window.open('display_all.php','_self')</script>";
        }
    }
}

// ========== Cart Item Count ========== //
if (!function_exists('cart_item')) {
    function cart_item() {
        global $con;
        $ip = getIPAddress();
        $query = "SELECT * FROM cart_details WHERE ip_address='$ip'";
        $result = mysqli_query($con, $query);
        echo mysqli_num_rows($result);
    }
}

// ========== Total Cart Price ========== //
if (!function_exists('total_cart_price')) {
    function total_cart_price() {
        global $con;
        $ip = getIPAddress();
        $total = 0;
        $query = "SELECT * FROM cart_details WHERE ip_address='$ip'";
        $result = mysqli_query($con, $query);

        while ($row = mysqli_fetch_assoc($result)) {
            $product_id = $row['product_id'];
            $product_query = mysqli_query($con, "SELECT product_price FROM products WHERE product_id=$product_id");

            while ($product = mysqli_fetch_assoc($product_query)) {
                $total += $product['product_price'];
            }
        }
        echo $total;
    }
}

// ========== User Order Details ========== //
if (!function_exists('get_user_order_details')) {
    function get_user_order_details() {
        global $con;
        if (isset($_SESSION['username'])) {
            $username = $_SESSION['username'];
            $user_query = "SELECT * FROM user_table WHERE username='$username'";
            $result = mysqli_query($con, $user_query);
            $user = mysqli_fetch_assoc($result);
            $user_id = $user['user_id'];

            $order_query = "SELECT * FROM user_orders WHERE user_id=$user_id AND order_status='pending'";
            $order_result = mysqli_query($con, $order_query);
            $order_count = mysqli_num_rows($order_result);

            if ($order_count > 0) {
                echo "<h3 class='text-center text-success mt-5 mb-2'>You have <span class='text-danger'>$order_count</span> pending orders</h3>
                      <p class='text-center'><a href='profile.php?my_orders' class='text-dark'>Order Details</a></p>";
            } else {
                echo "<h3 class='text-center text-success mt-5 mb-2'>You have zero pending orders</h3>
                      <p class='text-center'><a href='../display_all.php' class='text-dark'>Explore products</a></p>";
            }
        }
    }
}
?>
