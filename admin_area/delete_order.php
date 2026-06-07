<?php
include('../includes/connect.php'); 

if (isset($_GET['delete_order'])) {
    $delete_order = intval($_GET['delete_order']); 

    $delete_query = "DELETE FROM `user_orders` WHERE order_id = $delete_order";
    $result = mysqli_query($con, $delete_query);

    if ($result) {
        echo "<script>alert('The order has been Deleted successfully');</script>";
        echo "<script>window.open('./index.php?list_orders','_self');</script>";
    }
}
?>
