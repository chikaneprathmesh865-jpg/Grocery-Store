<?php
session_start();
include('../includes/connection.php');

if (!isset($_GET['order_id'])) {
    echo "Order ID missing.";
    exit();
}

$order_id = intval($_GET['order_id']);

// Fetch order info
$order_query = "SELECT * FROM orders WHERE order_id = $order_id";
$order_result = mysqli_query($con, $order_query);
$order = mysqli_fetch_assoc($order_result);

// Fetch ordered items
$items_query = "SELECT oi.*, p.product_name FROM order_items oi
                JOIN products p ON oi.product_id = p.product_id
                WHERE oi.order_id = $order_id";
$items_result = mysqli_query($con, $items_query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Summary</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4 text-center">Thank You! Your Order is Confirmed</h2>

    <div class="card mb-4">
        <div class="card-header">Customer Details</div>
        <div class="card-body">
            <p><strong>Name:</strong> <?= $order['first_name'] . ' ' . $order['last_name'] ?></p>
            <p><strong>Email:</strong> <?= $order['email'] ?></p>
            <p><strong>Phone:</strong> <?= $order['phone'] ?></p>
            <p><strong>Address:</strong> <?= $order['address1'] . ', ' . $order['address2'] . ', ' . $order['city'] . ', ' . $order['state'] . ' - ' . $order['postcode'] ?></p>
            <p><strong>Payment Mode:</strong> <?= $order['payment_mode'] ?></p>
            <p><strong>Status:</strong> <?= $order['order_status'] ?></p>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">Ordered Products</div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price (₹)</th>
                        <th>Quantity</th>
                        <th>Total (₹)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total = 0;
                    while ($item = mysqli_fetch_assoc($items_result)) {
                        $item_total = $item['price'] * $item['quantity'];
                        $total += $item_total;
                        echo "<tr>
                            <td>{$item['product_name']}</td>
                            <td>" . number_format($item['price'], 2) . "</td>
                            <td>{$item['quantity']}</td>
                            <td>" . number_format($item_total, 2) . "</td>
                        </tr>";
                    }
                    ?>
                    <tr>
                        <td colspan="3" class="text-end"><strong>Grand Total</strong></td>
                        <td><strong>₹<?= number_format($total, 2) ?></strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="text-center">
        <a href="../index.php" class="btn btn-success">Back to Home</a>
    </div>
</div>
</body>
</html>
