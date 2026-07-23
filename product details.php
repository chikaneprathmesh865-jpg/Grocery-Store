<?php
include('includes/connection.php'); 
include('functions/common_function.php');
session_start();


if (isset($_GET['product_id'])) {
    $product_id = intval($_GET['product_id']); 

    // Fetch product details
    $select_query = "SELECT * FROM `products` WHERE product_id = $product_id";
    $result_query = mysqli_query($con, $select_query);

    if (!$result_query) {
        die("Error in query: " . mysqli_error($con));
    }

    if (mysqli_num_rows($result_query) > 0) {
        $row = mysqli_fetch_assoc($result_query);
    $product_name = $row['product_name'];
    $description = $row['description'];
    $product_image = $row['product_image'];
    $product_price = $row['Product_price'];
    $category_id = $row['category_id'];
    $stock_qty = isset($row['stock_quantity']) ? intval($row['stock_quantity']) : 0;
    } else {
        die("Product not found.");
    }
} else {
    die("Product ID not provided.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navbar -->
    <div class="container-fluid p-0">
        <!-- First Child -->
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
                        <li class="nav-item"><a class="nav-link" href="./user/user_registration">Register</a></li>
                        <li class="nav-item">
                         <a class="nav-link" href="contact_us.php">Contact us</a>
                        </li>
                          </li>
                        <li class="nav-item">
                         <a class="nav-link" href="about.php">about</a>
                        </li>
                                
                        </li>
                        <li class="nav-item">
                         <a class="nav-link" href="feedback_form.php">Feedback</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Second Child -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#">Welcome Guest</a>
                </li>
                <?php
                  if(!isset($_SESSION['username'])){
                   echo "   <li class='nav-item'>
                    <a class='nav-link' href='./user/user_login.php'>Login</a>
                </li> ";
                  }else{
                    echo "   <li class='nav-item'>
                    <a class='nav-link' href='logout.php'>Logout</a>
                </li> ";

                  }
             ?>
              
            </ul>
        </nav>


        <!-- Third Child -->
        <div class="bg-light">
            <h3 class="text-center">Product Details</h3>
        </div>

        <!-- Fourth Child -->
        <div class="row px-3">
            <!-- Sidebar -->
            <div class="col-md-2 bg-secondary p-0">
                <ul class="navbar-nav me-auto text-center">
                    <li class="nav-item bg-primary">
                        <a href="#" class="nav-link text-light fs-3">Categories</a>
                    </li>
                    <?php getcategories(); ?>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="col-md-10">
                <div class="row">
                    <!-- Product Details -->
                    <div class="col-md-6">
                    <img src="./Admin/product_images/<?php echo $product_image; ?>" class="img-fluid" alt="<?php echo $product_name; ?>">

                    </div>
                    <div class="col-md-6">
                        <h3><?php echo $product_name; ?></h3>
                        <p><?php echo $description; ?></p>
                        <p><strong>Price:</strong> <span class="text-success fw-bold"><?php echo $product_price; ?></span></p>
                        <a href="index.php" class="btn btn-primary">Back to Home</a>
                        <?php if ($stock_qty > 0): ?>
                            <a href="index.php?add_to_cart=<?php echo $product_id; ?>" class="btn btn-success">Add to Cart</a>
                        <?php else: ?>
                            <span class="badge bg-danger">Out of stock</span>
                        <?php endif; ?>

        
        </div>
                </div>

             <!-- Related Products
<div class="row mt-5">
    <h4 class="text-center text-info mb-4">Related Products</h4>
    <?php
    // Fetch related products from the same category
    $related_query = "SELECT * FROM `products` WHERE category_id = $category_id AND product_id != $product_id LIMIT 4";
    $related_result = mysqli_query($con, $related_query);

    if (mysqli_num_rows($related_result) > 0) {
        while ($related_row = mysqli_fetch_assoc($related_result)) {
            $related_id = $related_row['product_id'];
            $related_name = $related_row['product_name'];
            $related_image = $related_row['product_image'];
            $related_price = $related_row['Product_price'];

            echo "
            <div class='col-md-3 mb-3'>
                <div class='card'>
                    <img src='./Admin/product_images/$related_image' class='card-img-top' alt='$related_name'>
                    <div class='card-body'>
                        <h5 class='card-title'>$related_name</h5>
                        <p class='card-text'><strong>Price:</strong> <span class='text-success fw-bold'>$related_price</span></p>
                        <a href='/user/checkout2.php?buy_now = 1&product_id=<?php echo $product_id; ?>&quantity=1' class='btn btn-secondary'>Buy Now</a>
                    <a href='index.php?add_to_cart=$related_id' class='btn btn-success'>add to cart</a>
                    </div>
                </div>
            </div>";
        }
    } else {
        echo "<p class='text-center'>No related products found.</p>";
    }
    ?>
</div>
 -->

     <!-- Include footer link -->
<?php include('./includes/footer.php'); ?>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>