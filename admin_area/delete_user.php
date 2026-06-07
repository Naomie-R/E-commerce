<?php
include('../includes/connect.php'); 

if (isset($_GET['delete_user'])) {
    $delete_user = intval($_GET['delete_user']); 

    $delete_query = "DELETE FROM `user_table` WHERE user_id = $delete_user";
    $result = mysqli_query($con, $delete_query);

    if ($result) {
        echo "<script>alert('The User has been Deleted successfully');</script>";
        echo "<script>window.open('./index.php?list_users','_self');</script>";
    }
}
?>
