<?php
session_start();
include('../includes/connect.php');
include('../functions/common_function.php');

// Redirect if not logged in
if (!isset($_SESSION['username'])) {
    header('Location: ../user_login.php');
    exit();
}

// Get user info
$username = $_SESSION['username'];
$get_user = "SELECT * FROM user_table WHERE username='$username'";
$result_user = mysqli_query($con, $get_user);
$row_user = mysqli_fetch_array($result_user);
$user_id = $row_user['user_id'];

// Get cart details
$ip_address = getIPAddress();
$cart_query = "
    SELECT c.product_id, c.quantity, p.product_price
    FROM cart_details c
    JOIN products p ON c.product_id = p.product_id
    WHERE c.ip_address = '$ip_address'
";
$cart_result = mysqli_query($con, $cart_query);

$total_price = 0;
$total_products = 0;
$cart_items = [];

// Build cart array and calculate totals
while ($row = mysqli_fetch_assoc($cart_result)) {
    $product_id = $row['product_id'];
    $quantity = $row['quantity'];
    $price = $row['product_price'];
    
    $total_price += ($price * $quantity);
    $total_products += $quantity;
    
    $cart_items[] = ['product_id' => $product_id, 'quantity' => $quantity];
}

// Stop if cart is empty
if ($total_price <= 0 || empty($cart_items)) {
    die("❌ Your cart is empty.");
}

// Generate a unique invoice number
$invoice_number = 'INV' . strtoupper(uniqid(mt_rand(100, 999)));
$order_status = 'pending';
$order_date = date('Y-m-d H:i:s');

// Insert into user_orders
$insert_order = "INSERT INTO user_orders 
    (user_id, amount_due, invoice_number, total_products, order_date, order_status)
    VALUES ('$user_id', '$total_price', '$invoice_number', '$total_products', '$order_date', '$order_status')";

$run_order = mysqli_query($con, $insert_order);

if ($run_order) {
    $order_id = mysqli_insert_id($con);
    $_SESSION['invoice_number'] = $invoice_number;

    // Insert each item into orders_pending
    foreach ($cart_items as $item) {
        $product_id = $item['product_id'];
        $quantity = $item['quantity'];

        $insert_pending = "INSERT INTO orders_pending 
            (user_id, invoice_number, product_id, quantity, order_status)
            VALUES ('$user_id', '$invoice_number', '$product_id', '$quantity', '$order_status')";
        mysqli_query($con, $insert_pending);
    }

    // Clear cart after success
    $delete_cart = "DELETE FROM cart_details WHERE ip_address = '$ip_address'";
    mysqli_query($con, $delete_cart);

    echo "<script>alert('✅ Order placed successfully! Please confirm your payment.');</script>";
    echo "<script>window.open('profile.php','_self');</script>";
} else {
    echo "<script>alert('❌ Failed to place the order. Please try again.');</script>";
}
?>
