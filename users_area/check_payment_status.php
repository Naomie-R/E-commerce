<?php
include('../includes/connect.php');

if (!isset($_GET['invoice'])) {
    echo "<div class='container mt-5 text-center'>
            <div class='alert alert-danger'>❌ Missing invoice number.</div>
          </div>";
    exit();
}

$invoice = $_GET['invoice'];

$get_payment = "SELECT * FROM user_payments WHERE invoice_number='$invoice' LIMIT 1";
$result = mysqli_query($con, $get_payment);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice Payment Check</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .status-card {
            max-width: 600px;
            margin: 100px auto;
            padding: 30px;
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            text-align: center;
        }
        .status-card h2 {
            font-weight: bold;
            color: #333;
        }
        .btn-status {
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="status-card">
        <?php
        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $status = $row['payment_status'];

            if ($status === 'Paid') {
                echo "<h2>✅ Payment Confirmed</h2>";
                echo "<p class='text-muted'>Invoice: <strong>$invoice</strong></p>";
                echo "<a href='profile.php?my_orders' class='btn btn-success btn-lg btn-status'>📦 Go to My Orders</a>";
            } else {
                echo "<h2>⏳ Payment Pending</h2>";
                echo "<p class='text-muted'>We're still waiting for your payment confirmation.</p>";
                echo "<a href='check_payment_status.php?invoice=$invoice' class='btn btn-warning btn-lg btn-status'>🔄 Refresh</a>";
            }
        } else {
            echo "<h2>❌ Payment Not Found</h2>";
            echo "<p class='text-muted'>No record was found for Invoice <strong>$invoice</strong>.</p>";
        }
        ?>
    </div>
</div>

</body>
</html>
