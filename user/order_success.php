<?php
session_start();
if (!isset($_GET['order_id'])) {
    header("Location: ../index.php");
    exit();
}
$order_id = intval($_GET['order_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5 text-center">
    <h2>🎉 Thank You for Your Order!</h2>
    <p class="lead">Your order has been placed successfully.</p>
    <p><strong>Order ID:</strong> <?= htmlspecialchars($order_id) ?></p>
    <a href="../index.php" class="btn btn-success mt-3">Return to Home</a>
</div>
</body>
</html>
