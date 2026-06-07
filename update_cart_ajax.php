<?php
include('includes/connect.php');
include('functions/common_function.php');
session_start();

header('Content-Type: application/json');

if (isset($_POST['product_id']) && isset($_POST['quantity'])) {
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);
    $ip = getIPAddress();

    if ($quantity < 1) $quantity = 1;

    $update = "UPDATE cart_details SET quantity=$quantity WHERE ip_address='$ip' AND product_id=$product_id";
    $result = mysqli_query($con, $update);

    if ($result) {
        $total = 0;
        $cart_query = "SELECT * FROM cart_details WHERE ip_address='$ip'";
        $result_cart = mysqli_query($con, $cart_query);

        while ($row = mysqli_fetch_assoc($result_cart)) {
            $pid = $row['product_id'];
            $qty = $row['quantity'];
            $product_result = mysqli_query($con, "SELECT product_price FROM products WHERE product_id=$pid");
            $product = mysqli_fetch_assoc($product_result);
            $total += $product['product_price'] * $qty;
        }

        echo json_encode(['status' => 'success', 'subtotal' => $total]);
    } else {
        echo json_encode(['status' => 'error']);
    }
} else {
    echo json_encode(['status' => 'error']);
}
?>
