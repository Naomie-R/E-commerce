<?php
include('./includes/connect.php'); // Adjust path if needed

$rawData = file_get_contents('php://input');
file_put_contents('callback_raw.json', $rawData);

$data = json_decode($rawData, true);

if (isset($data['Body']['stkCallback'])) {
    $callback = $data['Body']['stkCallback'];
    $resultCode = $callback['ResultCode'];
    $checkoutRequestID = $callback['CheckoutRequestID'];

    if ($resultCode == 0) {
        $meta = $callback['CallbackMetadata']['Item'];
        $info = [];

        foreach ($meta as $item) {
            $info[$item['Name']] = $item['Value'] ?? '';
        }

        $amount = $info['Amount'];
        $mpesaReceipt = $info['MpesaReceiptNumber'];
        $phone = $info['PhoneNumber'];
        $transactionDate = $info['TransactionDate'];
        $order_id = $_GET['order_id'] ?? null;

        if ($order_id) {
            // Update payment status
            $update = "UPDATE user_payments 
                       SET payment_status='Paid', 
                           phone='$phone' 
                       WHERE order_id='$order_id' LIMIT 1";
            mysqli_query($con, $update);

            // Update order status
            $update_order = "UPDATE user_orders 
                             SET order_status='Complete' 
                             WHERE order_id='$order_id' LIMIT 1";
            mysqli_query($con, $update_order);
        }

        file_put_contents('callback_debug.txt', "✅ Payment updated for Order ID: $order_id");
    } else {
        file_put_contents('callback_debug.txt', "❌ Payment failed. ResultCode: $resultCode");
    }
} else {
    file_put_contents('callback_debug.txt', "❌ Invalid callback received.");
}
