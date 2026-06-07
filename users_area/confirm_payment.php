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

// Get invoice and order ID from latest order
$get_order = "SELECT * FROM user_orders WHERE user_id = '$user_id' ORDER BY order_id DESC LIMIT 1";
$result_order = mysqli_query($con, $get_order);
if ($result_order && mysqli_num_rows($result_order) > 0) {
    $row_order = mysqli_fetch_assoc($result_order);
    $invoice_number = $row_order['invoice_number'];
    $order_id = $row_order['order_id'];
} else {
    die("❌ No recent order found. Please place an order first.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Confirm Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f9f9f9;
        }
        .payment-box {
            max-width: 600px;
            margin: 80px auto;
            padding: 30px;
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
        }
        .payment-box h2 {
            margin-bottom: 20px;
            font-weight: bold;
            color: #333;
        }
        .btn-check-status {
            background-color: #007bff;
            border: none;
        }
        .btn-check-status:hover {
            background-color: #0056b3;
        }
        .btn-pay {
            background-color: #28a745;
            border: none;
        }
        .btn-pay:hover {
            background-color: #1e7e34;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="payment-box text-center">
        <h2>Confirm Your Payment</h2>
        <p><strong>Invoice Number:</strong> <?php echo htmlspecialchars($invoice_number); ?></p>
        <p class="text-muted"></p>

        <div class="d-grid gap-2 mt-4">
            <a href="pay_with_mpesa.php?order_id=<?php echo urlencode($order_id); ?>" class="btn btn-pay btn-lg text-white">
                📲 Pay with M-Pesa
            </a>
            <!--<a href="check_payment_status.php?invoice=<?php echo urlencode($invoice_number); ?>" class="btn btn-check-status btn-lg text-white">
                🔄 Check Payment Status
            </a>-->
        </div>
    </div>
</div>

</body>
</html>
