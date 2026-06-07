<?php 
session_start();
include('../includes/connect.php');
include('../functions/common_function.php');

if (!isset($_GET['order_id'])) {
    die("❌ Error: No order selected for payment.");
}

$order_id = intval($_GET['order_id']); // safely cast to int

// Get the order info from the database
$order_query = "SELECT * FROM user_orders WHERE order_id = $order_id";
$result = mysqli_query($con, $order_query);

if (!$result || mysqli_num_rows($result) == 0) {
    die("❌ Error: Order not found.");
}

$order = mysqli_fetch_assoc($result);
$amount = $order['amount_due'];
$invoice_number = $order['invoice_number'];

if ($amount <= 0) {
    die("❌ Error: Order amount is invalid.");
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone = $_POST['phone'] ?? '';

    if (empty($phone)) {
        $error = "❌ Phone number is required.";
    } else {
        // Format phone to 2547...
        $phone = preg_replace('/^0/', '254', $phone);

        // M-Pesa Daraja credentials (Sandbox)
        $consumerKey = 'ITDnzG4OWJ3vJyrjSIUAGDPrrR93Oa7UUTsHrDgU8RdJDAbr';
        $consumerSecret = 'NQB3aogpexENFnrjKKi6p25RkQy84vsSH7G9dKVD79kb2fWXiMZquoxOs61E8C91';
        $BusinessShortCode = '174379';
        $passkey = 'bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919';
        $Timestamp = date('YmdHis');
        $Password = base64_encode($BusinessShortCode . $passkey . $Timestamp);
        $callback_url = " https://23890c92e57a.ngrok-free.app/ecommerce%20website/mpesa_callback.php?order_id=$order_id";

 
        // Get access token
        $access_url = 'https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials';
        $credentials = base64_encode($consumerKey . ':' . $consumerSecret);

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $access_url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, ['Authorization: Basic ' . $credentials]);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($curl);
        $result = json_decode($response);
        $access_token = $result->access_token ?? null;
        curl_close($curl);

        if (!$access_token) {
            $error = "❌ Failed to generate access token.";
        } else {
            // Prepare STK push
            $stk_url = 'https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest';
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $stk_url);
            curl_setopt($curl, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $access_token
            ]);

            $data = [
                "BusinessShortCode" => $BusinessShortCode,
                "Password" => $Password,
                "Timestamp" => $Timestamp,
                "TransactionType" => "CustomerPayBillOnline",
                "Amount" => $amount,
                "PartyA" => $phone,
                "PartyB" => $BusinessShortCode,
                "PhoneNumber" => $phone,
                "CallBackURL" => $callback_url,
                "AccountReference" => $invoice_number,
                "TransactionDesc" => "Payment for Order #" . $invoice_number
            ];

            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($curl);
            $response = json_decode($response, true);
            curl_close($curl);

            if (isset($response['ResponseCode']) && $response['ResponseCode'] == '0') {
    // Save initial payment record as Pending
    $current_date = date('Y-m-d H:i:s');
    $insert = "INSERT INTO user_payments (
        order_id, invoice_number, amount, payment_mode, phone, payment_status, date
    ) VALUES (
        '$order_id', '$invoice_number', '$amount', 'M-Pesa', '$phone', 'Pending', '$current_date'
    )";
    mysqli_query($con, $insert);

    // Show message to user and link to check status
    $success = "<div class='alert alert-info text-center'>
    ✅ STK push sent to your phone. Please complete the payment.
</div>
<div class='text-center mt-3'>
<a href='check_payment_status.php?invoice=" . urlencode($invoice_number) . "' class='btn btn-primary'>✅ Check Payment Status</a>
</div>";

}
else {
                $error = "❌ M-Pesa Error: " . ($response['errorMessage'] ?? json_encode($response));
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Pay with M-Pesa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5 p-4 bg-white rounded shadow">
    <h2 class="text-center mb-4 text-success">Pay for Order: <?php echo htmlspecialchars($invoice_number); ?></h2>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form action="" method="post" class="text-center">
        <div class="mb-3">
            <label class="form-label">Amount (KES):</label>
            <input type="text" name="amount_display" class="form-control text-center" value="<?php echo htmlspecialchars($amount); ?>" disabled>
        </div>
        <div class="mb-3">
            <label class="form-label">Phone Number:</label>
            <input type="text" name="phone" class="form-control text-center" placeholder="e.g. 254XXXXXXXXX" required>
        </div>
        <input type="submit" class="btn btn-success px-4" value="Pay Now">
    </form>
</div>
</body>
</html>
