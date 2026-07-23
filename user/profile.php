<?php
include('../includes/connection.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start(); 
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first');</script>";
    echo "<script>window.open('user_login.php', '_self');</script>";
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user details from database
$query = "SELECT * FROM `user` WHERE user_id = '$user_id'";
$result = mysqli_query($con, $query);
$user_data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center">Welcome, <?php echo htmlspecialchars($user_data['username']); ?>!</h2>
    <div class="card mt-4">
        <div class="card-header bg-info text-white">Your Profile Details</div>
        <div class="card-body">
            <p><strong>Username:</strong> <?php echo htmlspecialchars($user_data['username']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user_data['email']); ?></p>
            <!-- Add more fields as needed -->
        </div>
    </div>
</div>
</body>
</html>
