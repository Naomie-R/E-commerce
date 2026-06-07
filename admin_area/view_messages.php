<?php
include('../includes/connect.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Messages - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">User Messages</h2>
        <table class="table table-bordered table-striped">
            <thead class="table-bg-info">
                <tr>
                    <th class='bg-info'>#</th>
                    <th class='bg-info'>Name</th>
                    <th class='bg-info'>Email</th>
                    <th class='bg-info'>Subject</th>
                    <th class='bg-info'>Message</th>
                    <th class='bg-info'>Date Sent</th>
                    <th class='bg-info'>Delete Message</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT * FROM contact_messages ORDER BY created_at DESC";
                $result = mysqli_query($con, $query);
                $count = 1;

                while ($row = mysqli_fetch_assoc($result)) {
                    $id = $row['id']; // Fix here: get the correct ID
                    echo "<tr>
                        <td class='bg-secondary text-light'>{$count}</td>
                        <td class='bg-secondary text-light'>{$row['name']}</td>
                        <td class='bg-secondary text-light'>{$row['email']}</td>
                        <td class='bg-secondary text-light'>{$row['subject']}</td>
                        <td class='bg-secondary text-light'>{$row['message']}</td>
                        <td class='bg-secondary text-light'>{$row['created_at']}</td>
                        <td class='bg-secondary text-light'><a href='index.php?view_messages&delete_message={$id}' 
                               class='text-light' 
                               onclick=\"return confirm('Are you sure you want to delete this message?');\">
                               <i class='fa-solid fa-trash'></i>
                            </a>
                        </td>
                    </tr>";
                    $count++;
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>

<?php
// Deletion logic after the HTML
if (isset($_GET['delete_message'])) {
    $delete_id = $_GET['delete_message'];
    $delete_query = "DELETE FROM contact_messages WHERE id = $delete_id";
    $run_delete = mysqli_query($con, $delete_query);

    if ($run_delete) {
        echo "<script>alert('Message deleted successfully!');</script>";
        echo "<script>window.location.href='index.php?view_messages';</script>";
    } else {
        echo "<script>alert('Failed to delete the message.');</script>";
    }
}
?>
