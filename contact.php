<?php
session_start();
include('includes/connect.php');
include('functions/common_function.php');

if(!isset($_SESSION['username'])){
    echo "<script>alert('Please login to send a message.');window.location.href='users_area/user_login.php';</script>";
    exit();
}
$username = $_SESSION['username'];
$user_query = "SELECT * FROM user_table WHERE username='$username'";
$user_result = mysqli_query($con,$user_query);
$user_data = mysqli_fetch_assoc($user_result);
$user_name = $user_data['username'];
$user_email = $user_data['user_email'] ?? '';

if(isset($_POST['send_message'])){
    $subject = mysqli_real_escape_string($con,$_POST['subject']);
    $message = mysqli_real_escape_string($con,$_POST['message']);
    $created_at = date('Y-m-d H:i:s');
    $insert_query = "INSERT INTO contact_messages (name,email,subject,message,created_at) VALUES ('$user_name','$user_email','$subject','$message','$created_at')";
    $result_insert = mysqli_query($con,$insert_query);
    if($result_insert){ echo "<script>alert('Message sent successfully!');</script>"; }
    else { echo "<script>alert('Failed to send message.');</script>"; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact — NR Store</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include('includes/navbar.php'); ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="contact-card p-5 rounded-4 bg-white shadow">
                <p style="font-size:10px;letter-spacing:4px;text-transform:uppercase;color:#C9788A;margin-bottom:6px;">Get in touch</p>
                <h2 style="font-family:'Cormorant Garamond',serif;font-size:34px;font-weight:300;margin-bottom:28px;">Write to Us</h2>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Your Name</label>
                        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user_name); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Your Email</label>
                        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user_email); ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subject</label>
                        <input type="text" name="subject" class="form-control" required placeholder="How can we help?">
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Message</label>
                        <textarea name="message" class="form-control" rows="5" required placeholder="Your message..."></textarea>
                    </div>
                    <button type="submit" name="send_message" class="btn btn-secondary w-100 py-2">
                        <i class="fas fa-paper-plane me-2"></i>Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
