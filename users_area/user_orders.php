<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('../includes/connect.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php
if (!isset($_SESSION['username'])) {
    echo "<script>window.open('../user_login.php','_self')</script>";
    exit();
}

$username = $_SESSION['username'];
$get_user = "SELECT * FROM `user_table` WHERE username='$username'";
$result = mysqli_query($con, $get_user);
$row_fetch = mysqli_fetch_assoc($result);
$user_id = $row_fetch['user_id'];
?>

<div class="container mt-5">
    <h3 class="text-success mb-4"> All My Orders</h3>
    <div class="table-responsive">
        <table class="table table-bordered table-striped text-center">
            <thead class="table-primary">
                <tr>
                    <th>#</th>
                    <th>Amount Due</th>
                    <th>Total Products</th>
                    <th>Invoice Number</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody class="table-light">
                <?php
                $get_order_details = "SELECT * FROM `user_orders` WHERE user_id = $user_id ORDER BY order_date DESC";
                $result_orders = mysqli_query($con, $get_order_details);
                $number = 1;

                while ($row_orders = mysqli_fetch_assoc($result_orders)) {
                    $order_id = $row_orders['order_id'];
                    $amount_due = $row_orders['amount_due'];
                    $total_products = $row_orders['total_products'];
                    $invoice_number = $row_orders['invoice_number'];
                    $order_status = $row_orders['order_status'];
                    $order_date = $row_orders['order_date'];

                    // Clean invoice display
                    $invoice_display = (!empty($invoice_number) && $invoice_number !== '0') 
                        ? $invoice_number 
                        : "<span class='text-danger'>N/A</span>";

                    echo "<tr>
                        <td>$number</td>
                        <td>Ksh $amount_due</td>
                        <td>$total_products</td>
                        <td>$invoice_display</td>
                        <td>$order_date</td>
                        <td>";

                    echo ($order_status === 'Complete') 
                        ? "<span class='text-success fw-bold'> Complete</span>" 
                        : "<span class='text-danger fw-bold'> Incomplete</span>";

                    echo "</td><td>";

                    if ($order_status === 'pending') {
                        echo "<a href='confirm_payment.php?order_id=$order_id' class='text-dark'>Confirm</a>";
                    } else {
                        echo "<span class='text-success'>Paid</span>";
                    }

                    echo "</td></tr>";
                    $number++;
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
