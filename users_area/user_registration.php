<?php
include('../includes/connect.php');
include('../functions/common_function.php');
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><title>Register — NR Store</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;1,300&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
    <style>
        body{background:linear-gradient(135deg,#1A1A1A 0%,#2d1520 50%,#1A1A1A 100%);min-height:100vh;}
        .reg-wrap{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:40px 16px;}
        .reg-card{background:white;border-radius:24px;padding:48px 40px;width:100%;max-width:480px;box-shadow:0 20px 60px rgba(0,0,0,.35);animation:fadeInUp .6s ease;}
        .reg-logo{font-family:'Cormorant Garamond',serif;font-size:28px;font-style:italic;color:#C9788A;letter-spacing:3px;text-align:center;margin-bottom:6px;display:block;}
        .reg-divider{width:36px;height:2px;background:#C9788A;margin:0 auto 28px;border-radius:2px;}
        .reg-subtitle{font-size:10px;letter-spacing:5px;text-transform:uppercase;color:#9A8A8E;text-align:center;margin-bottom:28px;}
    </style>
</head>
<body>
<div class="reg-wrap">
  <div class="reg-card">
    <a href="../index.php" class="reg-logo">NR Store</a>
    <div class="reg-divider"></div>
    <p class="reg-subtitle">Create your account</p>
    <form action="" method="post" enctype="multipart/form-data">
      <div class="mb-3"><label class="form-label">Username</label><input type="text" class="form-control" name="user_username" placeholder="Choose a username" required autocomplete="off"></div>
      <div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control" name="user_email" placeholder="your@email.com" required autocomplete="off"></div>
      <div class="mb-3"><label class="form-label">Profile Image</label><input type="file" class="form-control" name="user_image" required></div>
      <div class="mb-3"><label class="form-label">Password</label><input type="password" class="form-control" name="user_password" placeholder="Create a password" required></div>
      <div class="mb-3"><label class="form-label">Confirm Password</label><input type="password" class="form-control" name="conf_user_password" placeholder="Repeat password" required></div>
      <div class="mb-3"><label class="form-label">Address</label><input type="text" class="form-control" name="user_address" placeholder="Your delivery address" required></div>
      <div class="mb-4"><label class="form-label">Mobile Number</label><input type="text" class="form-control" name="user_contact" placeholder="+254 7XX XXX XXX" required></div>
      <input type="submit" value="Create Account" name="user_register" style="width:100%;">
      <p style="text-align:center;margin-top:18px;font-size:13px;color:#9A8A8E;">Already have an account? <a href="user_login.php" style="color:#C9788A;font-weight:500;">Login</a></p>
    </form>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
<?php
if(isset($_POST['user_register'])){
    $user_username=$_POST['user_username'];$user_email=$_POST['user_email'];
    $user_password=$_POST['user_password'];$conf_user_password=$_POST['conf_user_password'];
    $user_address=$_POST['user_address'];$user_contact=$_POST['user_contact'];
    if(isset($_FILES['user_image'])&&$_FILES['user_image']['error']===UPLOAD_ERR_OK){
        $user_image=$_FILES['user_image']['name'];
        move_uploaded_file($_FILES['user_image']['tmp_name'],"./user_images/$user_image");
    }else{$user_image='';}
    $hash_password=password_hash($user_password,PASSWORD_DEFAULT);
    $user_ip=getIPAddress();
    $result=mysqli_query($con,"SELECT * FROM user_table WHERE username='$user_username' OR user_email='$user_email'");
    if(mysqli_num_rows($result)>0){echo "<script>alert('Username or Email already exists')</script>";}
    elseif($user_password!=$conf_user_password){echo "<script>alert('Passwords do not match')</script>";}
    else{
        mysqli_query($con,"INSERT INTO user_table (username,user_email,user_password,user_image,user_ip,user_address,user_mobile) VALUES ('$user_username','$user_email','$hash_password','$user_image','$user_ip','$user_address','$user_contact')");
        $result_cart=mysqli_query($con,"SELECT * FROM cart_details WHERE ip_address='$user_ip'");
        if(mysqli_num_rows($result_cart)>0){$_SESSION['username']=$user_username;echo "<script>alert('You have items in your cart');window.open('checkout.php','_self');</script>";}
        else{echo "<script>window.open('../display_all.php','_self');</script>";}
    }
}
?>
