<?php
include('includes/connect.php');
session_start();

if (isset($_POST['upload_image'])) {
    $admin_name = $_SESSION['admin_name'];

    // Get file info
    $admin_image = $_FILES['admin_image']['name'];
    $admin_image_tmp = $_FILES['admin_image']['tmp_name'];

    // Move uploaded file to folder
    move_uploaded_file($admin_image_tmp, "admin_images/$admin_image");

    // Update database
    $update_query = "UPDATE `admin_table` SET admin_image='$admin_image' WHERE admin_name='$admin_name'";
    $result = mysqli_query($con, $update_query);

    if ($result) {
        echo "<script>alert('Admin image updated successfully!'); window.location.href='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('Failed to update image.'); window.location.href='admin_dashboard.php';</script>";
    }
}
?>
