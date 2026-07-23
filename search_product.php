<?php
include('includes/connection.php'); 
include('functions/common_function.php');
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganesh General Store</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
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
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="index.php">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="display_all.php">Products</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Register</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Contact</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="cart.php" title="View your cart">
                                <i class="fa-solid fa-cart-shopping"></i>
                                <sup>1</sup>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Total Price: 100/-</a>
                        </li>
                    </ul>
                    <form class="d-flex" action="search_product.php" method="get">
                        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" name="search_data">
                        <input type="submit" value="Search" class="btn btn-outline-light btn-sm" name="search_data_product">
                    </form>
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
            <h3 class="text-center">General Store</h3>
        </div>

        <!-- Fourth Child -->
        <div class="row px-3">
            <!-- Sidebar -->
            <div class="col-md-2 bg-secondary p-0">
                <ul class="navbar-nav me-auto text-center">
                    <li class="nav-item bg-primary">
                        <a href="#" class="nav-link text-light fs-3">Categories</a>
                    </li>
                    <?php
                    // Display categories in the sidebar
                    getcategories();
                    ?>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="col-md-10">
                <div class="row">
                    <?php
                    // Handle search results
                    if (isset($_GET['search_data_product'])) {
                        $search_value = $_GET['search_data'];

                        // Fetch products matching the search query
                        $search_query = "SELECT * FROM `products` WHERE product_keywords LIKE '%$search_value%'";
                        $result_query = mysqli_query($con, $search_query);

                        // Check if any products are found
                        $num_rows = mysqli_num_rows($result_query);
                        if ($num_rows == 0) {
                            echo "<h2 class='text-center text-danger'>No products found for '$search_value'</h2>";
                        } else {
                            // Display matching products
                            while ($row = mysqli_fetch_assoc($result_query)) {
                                $product_id = $row['product_id'];
                                $product_name = $row['product_name'];
                                $description = $row['description'];
                                $product_image = $row['product_image'];
                                $product_price = $row['Product_price'];

                                echo "
                                <div class='col-md-3 mb-3'>
                                    <div class='card'>
                                        <img src='./Admin/product_images/$product_image' class='card-img-top' alt='$product_name'>
                                        <div class='card-body'>
                                            <h5 class='card-title'>$product_name</h5>
                                            <p class='card-text'>$description</p>
                                            <p class='card-text'><strong>Price:</strong> $product_price</p>
                                            <a href='#' class='btn btn-primary'>Add to Cart</a>
                                            <a href='#' class='btn btn-secondary'>View More</a>
                                        </div>
                                    </div>
                                </div>";
                            }
                        }
                    }
                    ?>
                </div>
            </div>
        </div>

        <!-- Last Child -->
        <div class="bg-info p-3 text-center">
            <p>All rights reserved Ganesh General Store 2025</p>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
</body>
</html>