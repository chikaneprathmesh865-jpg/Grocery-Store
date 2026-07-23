<?php
include('includes/connection.php'); 
include('functions/common_function.php');
?>

<!DOCTYPE html>
<html lang="en">
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganesh General Store</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">

    <style>
        .cart_img {
            width: 60px;
            height: 60px;
            object-fit: contain;
        }

        .custom-table thead {
            background-color: black; 
            color: white;
        }

        .custom-table tbody {
            background-color: #efeff0;
        }

        .custom-table th,
        .custom-table td {
            font-weight: bold; 
            padding: 5px;
        }
    </style>
</head>
<body>
<div class="container-fluid p-0">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-info">
        <div class="container-fluid">
            <img src="./images/ganesh_store_logo__1_-removebg-preview.png" alt="" class="logo">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="display_all.php">Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Register</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
                    <li class="nav-item">
                        <a class="nav-link" href="cart.php">
                            <i class="fa-solid fa-cart-shopping"></i>
                            <sup><?php cart_item(); ?></sup>
                        </a>
                    </li>
                </ul>
                <form class="d-flex" action="index.php" method="get">
                    <input class="form-control me-2" type="search" name="search_data" placeholder="Search">
                    <input type="submit" value="Search" class="btn btn-outline-light btn-sm" name="search_data_product">
                </form>
            </div>
        </div>
    </nav>

    <!-- Call Cart Function -->
    <?php cart(); ?>

       <!-- Cart Header -->
           <!-- Third Child -->
      <div class="bg-dark text-light p-3 text-center">
            <h3 class="text-center">Grocery Store Management System</h3>
        </div>

    <div class="bg-light">
        <h3 class="text-center">View your Cart</h3>
    </div>

    <!-- Cart Body -->
    <div class="container">
        <div class="row">
            <form action="" method="post">
                <table class="table table-bordered text-center w-100 custom-table">
                    <?php
                    $get_ip_add = getIPAddress(); 
                    $total_price = 0; 
                    $cart_query = "SELECT * FROM `cart` WHERE ip_address = '$get_ip_add'";
                    $result = mysqli_query($con, $cart_query);
                    $result_count = mysqli_num_rows($result);

                    if ($result_count > 0) {
                        echo "
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Product Images</th>
                                <th>Quantity</th>
                                <th>Unit Price</th>
                                <th>Subtotal</th>
                                <th>Remove</th>
                                <th>Operations</th>
                            </tr>
                        </thead>
                        <tbody>";
                        
                        while ($row = mysqli_fetch_array($result)) {
                            $product_id = $row['product_id'];
                            $quantity = $row['quantity'];

                            $select_product = "SELECT * FROM `products` WHERE product_id = '$product_id'";
                            $result_products = mysqli_query($con, $select_product);
                            $row_product = mysqli_fetch_array($result_products);

                            $product_name = $row_product['product_name'];
                            $product_image = $row_product['product_image'];
                            $product_price = floatval($row_product['Product_price']);
                            $subtotal = $product_price * $quantity;
                            $total_price += $subtotal;

                            echo "
                            <tr>
                                <td>$product_name</td>
                                <td><img src='./Admin/product_images/$product_image' class='cart_img' alt=''></td>
                                <td><input type='number' name='qty[$product_id]' value='$quantity' min='1' class='w-50'></td>
                                <td>" . number_format($product_price, 2) . "/-</td>
                                <td>" . number_format($subtotal, 2) . "/-</td>
                                <td><input type='checkbox' name='remove[]' value='$product_id'></td>
                                <td>
                                    <input type='submit' value='Update' name='update_cart' class='btn btn-info btn-sm mb-1'>
                                    <input type='submit' value='Remove' name='remove_cart' class='btn btn-danger btn-sm'>
                                </td>
                            </tr>";
                        }
                        echo "</tbody>";
                    } else {
                        echo "<h1 class='text-center text-danger'>Cart is empty!</h1>";
                    }
                    ?>
                </table>

                <!-- Total Section -->
                <?php if ($result_count > 0): ?>
                    <div class="d-flex mb-5 mt-1">
                        <h4 class="px-3 mx-3">Total: <strong class="text-info mt-1"><?php echo number_format($total_price, 2); ?>/-</strong></h4>
                        <a href="index.php"><button type="button" class="btn btn-success mx-2 mt-1">Continue Shopping</button></a>
                        <a href="./user/checkout2.php"><button type="button" class="btn btn-secondary mt-2">Checkout</button></a>
                    </div>
              
                <?php endif; ?>
            </form>

            <!-- Update and Remove Logic -->
            <?php
            if (isset($_POST['update_cart'])) {
                foreach ($_POST['qty'] as $product_id => $qty) {
                    $update_query = "UPDATE `cart` SET quantity = $qty WHERE ip_address = '$get_ip_add' AND product_id = $product_id";
                    mysqli_query($con, $update_query);
                }
                echo "<script>window.location.href='cart.php';</script>";
            }

            if (isset($_POST['remove_cart'])) {
                if (!empty($_POST['remove'])) {

                    foreach ($_POST['remove'] as $remove_id) {
                        $delete_query = "DELETE FROM `cart` WHERE product_id = $remove_id AND ip_address = '$get_ip_add'";
                        mysqli_query($con, $delete_query);
                    }
                    echo "<script>window.location.href='cart.php';</script>";
                }
            }
            ?>
        </div>
    </div>

   
<!-- Include footer link -->
<?php include('./includes/footer.php'); ?>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
