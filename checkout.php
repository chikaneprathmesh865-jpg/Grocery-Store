<?php
include('includes/connection.php');
session_start();

// If user is not logged in, redirect to login
if (!isset($_SESSION['username'])) {
    header('Location: ./user/user_login.php');
    exit;
}

$username = $_SESSION['username'];
$user_query = mysqli_query($con, "SELECT * FROM user_table WHERE username = '$username'");
$user_data = mysqli_fetch_assoc($user_query);
$user_id = $user_data['user_id'];

$items = [];
$total_amount = 0;

if (isset($_GET['buy_now']) && $_GET['buy_now'] == 1 && isset($_GET['product_id']) && isset($_GET['quantity'])) {
    // Buy Now Mode
    $product_id = intval($_GET['product_id']);
    $quantity = intval($_GET['quantity']);

    $product_query = mysqli_query($con, "SELECT * FROM products WHERE product_id = $product_id");
    if ($product = mysqli_fetch_assoc($product_query)) {
        $item = [
            'product_id' => $product_id,
            'product_name' => $product['product_name'],
            'product_price' => $product['Product_price'],
            'quantity' => $quantity,
            'subtotal' => $product['Product_price'] * $quantity
        ];
        $items[] = $item;
        $total_amount = $item['subtotal'];
    } else {
        die("Product not found.");
    }
} else {
    // Normal Cart Checkout Mode
    $cart_query = mysqli_query($con, "SELECT * FROM cart WHERE user_id = $user_id");
    while ($cart_item = mysqli_fetch_assoc($cart_query)) {
        $product_id = $cart_item['product_id'];
        $quantity = $cart_item['quantity'];

        $product_query = mysqli_query($con, "SELECT * FROM products WHERE product_id = $product_id");
        if ($product = mysqli_fetch_assoc($product_query)) {
            $item = [
                'product_id' => $product_id,
                'product_name' => $product['product_name'],
                'product_price' => $product['Product_price'],
                'quantity' => $quantity,
                'subtotal' => $product['Product_price'] * $quantity
            ];
            $items[] = $item;
            $total_amount += $item['subtotal'];
        }
    }
}

// Handle order placement
if (isset($_POST['place_order'])) {
    $insert_order = "INSERT INTO orders (user_id, total_amount, order_date) VALUES ($user_id, $total_amount, NOW())";
    mysqli_query($con, $insert_order);
    $order_id = mysqli_insert_id($con);

    foreach ($items as $item) {
        $pid = $item['product_id'];
        $qty = $item['quantity'];
        $price = $item['product_price'];

        $insert_item = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                        VALUES ($order_id, $pid, $qty, $price)";
        mysqli_query($con, $insert_item);
    }

    // Clear cart only if not Buy Now
    if (!isset($_GET['buy_now'])) {
        mysqli_query($con, "DELETE FROM cart WHERE user_id = $user_id");
    }

    echo "<script>alert('Order placed successfully!'); window.location.href='index.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">Checkout</h2>

    <?php if (count($items) > 0): ?>
        <form method="post">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price (₹)</th>
                        <th>Quantity</th>
                        <th>Subtotal (₹)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= $item['product_name']; ?></td>
                            <td><?= $item['product_price']; ?></td>
                            <td><?= $item['quantity']; ?></td>
                            <td><?= $item['subtotal']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr>
                        <td colspan="3" class="text-end"><strong>Total</strong></td>
                        <td><strong>₹<?= $total_amount; ?></strong></td>
                    </tr>
                </tbody>
            </table>
            <div class="text-end">
                <button type="submit" name="place_order" class="btn btn-success">Place Order</button>
            </div>
        </form>
    <?php else: ?>
        <p>No products to checkout.</p>
    <?php endif; ?>
</div>
</body>
</html>
