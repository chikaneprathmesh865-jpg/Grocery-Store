<?php
session_start();
include('../includes/connection.php');
include('../functions/common_function.php');
$get_ip_add = getIPAddress();

if (!isset($_SESSION['username'])) {
    header('Location: ../user/user_login.php');
    exit();
}

$is_buy_now = isset($_GET['buy_now']) && $_GET['buy_now'] == '1';
$subtotal = 0;
$buy_now_data = [];

// Helper: parse price string like '40$' or '40' to float
function parse_price($price_str) {
    $num = preg_replace('/[^0-9.]/', '', $price_str);
    return $num === '' ? 0.0 : floatval($num);
}

if ($is_buy_now) {
    $product_id = intval($_GET['product_id']);
    $quantity = max(1, intval($_GET['quantity'] ?? 1));
    $product_query = "SELECT * FROM `products` WHERE product_id = '$product_id'";
    $product_result = mysqli_query($con, $product_query);
    $product = mysqli_fetch_assoc($product_result);
    $price = parse_price($product['Product_price']);
    $total = $price * $quantity;
    $subtotal += $total;

    $buy_now_data[] = [
        'product_id' => $product_id,
        'quantity' => $quantity,
        'price' => $price,
        'name' => $product['product_name'],
        'total' => $total
    ];
} else {
    $cart_query = "SELECT * FROM `cart` WHERE ip_address = '$get_ip_add'";
    $cart_result = mysqli_query($con, $cart_query);

    while ($row = mysqli_fetch_assoc($cart_result)) {
        $product_id = $row['product_id'];
        $qty = $row['quantity'];
        $product_query = "SELECT * FROM `products` WHERE product_id = '$product_id'";
        $product_result = mysqli_query($con, $product_query);
        $product = mysqli_fetch_assoc($product_result);
    $price = parse_price($product['Product_price']);
        $total = $price * $qty;
        $subtotal += $total;

        $buy_now_data[] = [
            'product_id' => $product_id,
            'quantity' => $qty,
            'price' => $price,
            'name' => $product['product_name'],
            'total' => $total
        ];
    }
}

$discount = 10;
$subtotal_after_discount = $subtotal - $discount;
$gst = $subtotal_after_discount * 0.01;
$grand_total = $subtotal_after_discount + $gst;

if (isset($_POST['place_order'])) {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $address1 = $_POST['address1'];
    $address2 = $_POST['address2'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $postcode = $_POST['postcode'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $payment_mode = $_POST['payment_mode'];
    $order_status = "Pending";
    $order_date = date('Y-m-d H:i:s');

    $insert_order = "INSERT INTO orders (user_ip, first_name, last_name, address1, address2, city, state, postcode, phone, email, payment_mode, order_status, order_date)
                     VALUES ('$get_ip_add', '$first_name', '$last_name', '$address1', '$address2', '$city', '$state', '$postcode', '$phone', '$email', '$payment_mode', '$order_status', '$order_date')";
    mysqli_query($con, $insert_order);
    $order_id = mysqli_insert_id($con);

    foreach ($buy_now_data as $item) {
        // Before inserting, check stock availability
        $product_id_i = intval($item['product_id']);
        $quantity_i = intval($item['quantity']);
        $pq = mysqli_query($con, "SELECT stock_quantity FROM products WHERE product_id = $product_id_i");
        $prod = $pq ? mysqli_fetch_assoc($pq) : null;
        $stock_available = $prod ? intval($prod['stock_quantity']) : 0;
        if ($stock_available < $quantity_i) {
            echo "<script>alert('Insufficient stock for product ID: $product_id_i. Available: $stock_available'); window.history.back();</script>";
            // Roll back the inserted order and items for safety
            mysqli_query($con, "DELETE FROM order_items WHERE order_id = $order_id");
            mysqli_query($con, "DELETE FROM orders WHERE order_id = $order_id");
            exit();
        }

        $insert_item = "INSERT INTO order_items (order_id, product_id, quantity, price)
                        VALUES ('$order_id', '$product_id_i', '$quantity_i', '{$item['price']}')";
        mysqli_query($con, $insert_item);

        // Decrease stock
        $new_stock = $stock_available - $quantity_i;
        mysqli_query($con, "UPDATE products SET stock_quantity = $new_stock WHERE product_id = $product_id_i");
    }

    if (!empty($_POST['payment_id'])) {
        $payment_id = $_POST['payment_id'];
        $payment_status = $_POST['payment_status'];
        $payment_amount = $_POST['payment_amount'];

        $insert_payment = "INSERT INTO payment (order_id, payment_id, payment_status, amount) VALUES (?, ?, ?, ?)";
        $stmt = $con->prepare($insert_payment);
        $stmt->bind_param("issi", $order_id, $payment_id, $payment_status, $payment_amount);
        $stmt->execute();
    }

    if (!$is_buy_now) {
        $clear_cart = "DELETE FROM cart WHERE ip_address = '$get_ip_add'";
        mysqli_query($con, $clear_cart);
    }

    echo "<script>alert('Order placed successfully! Order ID: $order_id'); window.location.href='../index.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout - Ganesh General Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .order-summary {
            background-color: #f3f3e8;
            padding: 20px;
            border-radius: 8px;
        }
        label { font-weight: 500; }
    </style>
</head>
<body>
<div class="container mt-5 mb-5">
    <h2 class="mb-4 text-center">Check Out</h2>
    <form action="" method="POST">
        <div class="row">
            <!-- Billing Form -->
            <div class="col-md-7">
                <h5>Billing Details</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label>First Name*</label>
                        <input type="text" name="first_name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label>Last Name*</label>
                        <input type="text" name="last_name" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label>Address*</label>
                        <input type="text" name="address1" class="form-control" required placeholder="Street address">
                    </div>
                    <div class="col-12">
                        <input type="text" name="address2" class="form-control" placeholder="Apartment, suite, etc.">
                    </div>
                    <div class="col-md-6">
                        <label>Town/City*</label>
                        <input type="text" name="city" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label>State*</label>
                        <input type="text" name="state" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label>Postcode / ZIP*</label>
                        <input type="text" name="postcode" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label>Phone*</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label>Email*</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <!-- Payment Mode -->
                    <div class="col-12 mt-3">
                        <label>Payment Method*</label><br>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_mode" id="cod" value="COD" checked>
                            <label class="form-check-label" for="cod">Cash on Delivery</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_mode" id="online" value="Online">
                            <label class="form-check-label" for="online">Online Payment (Razorpay)</label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-md-5">
                <div class="order-summary">
                    <h5>Your Order</h5>
                    <ul class="list-group mb-3">
                        <?php foreach ($buy_now_data as $item): ?>
                            <li class="list-group-item d-flex justify-content-between">
                                <?= $item['name'] ?> (x<?= $item['quantity'] ?>)
                                <span>₹<?= number_format($item['total'], 2) ?></span>
                            </li>
                        <?php endforeach; ?>
                        <li class="list-group-item d-flex justify-content-between">
                            Subtotal <span>₹<?= number_format($subtotal, 2); ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            Discount <span>-₹<?= number_format($discount, 2); ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            GST (1%) <span>₹<?= number_format($gst, 2); ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            Delivery Charges <span>₹0.00</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between fw-bold">
                            Total <span>₹<?= number_format($grand_total, 2); ?></span>
                        </li>
                    </ul>

                    <button type="button" id="bookAndPayButton" class="btn btn-primary w-100">Place Order</button>
                </div>
            </div>
        </div>

        <input type="hidden" id="payment_id" name="payment_id">
        <input type="hidden" id="payment_status" name="payment_status">
        <input type="hidden" id="payment_amount" name="payment_amount">
    </form>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.getElementById('bookAndPayButton').onclick = function (e) {
    e.preventDefault();
    const form = document.querySelector('form');

    if (!form.checkValidity()) {
        alert("Please fill out all required fields.");
        return;
    }

    const paymentMode = document.querySelector('input[name="payment_mode"]:checked').value;

    if (paymentMode === 'COD') {
        let placeOrderField = document.createElement("input");
        placeOrderField.type = "hidden";
        placeOrderField.name = "place_order";
        placeOrderField.value = "1";
        form.appendChild(placeOrderField);
        form.submit();
    } else {
        var options = {
            "key": "rzp_test_0UMsjYgsVFPp5e",
            "amount": <?= $grand_total * 100 ?>,
            "currency": "INR",
            "name": "Ganesh General Store",
            "description": "Transaction",
            "handler": function (response) {
                document.getElementById('payment_id').value = response.razorpay_payment_id;
                document.getElementById('payment_status').value = "Successful";
                document.getElementById('payment_amount').value = <?= $grand_total ?>;

                let placeOrderField = document.createElement("input");
                placeOrderField.type = "hidden";
                placeOrderField.name = "place_order";
                placeOrderField.value = "1";
                form.appendChild(placeOrderField);
                form.submit();
            },
            "theme": {
                "color": "#3399cc"
            }
        };
        var rzp1 = new Razorpay(options);
        rzp1.open();
    }
};
</script>
</body>
</html>
