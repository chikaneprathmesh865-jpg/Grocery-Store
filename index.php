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
                        <li class="nav-item fw-bold">
                            <a class="nav-link active" aria-current="page" href="index.php">Home</a>
                        </li>
                        <li class="nav-item fw-">
                            <a class="nav-link " href="display_all.php">Products</a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link" href="./user/user_registration.php">Register</a>
                        </li>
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

                        <li class="nav-item">
                            <a class="nav-link " href="cart.php" title="View your cart">
                                <i class="fa-solid fa-cart-shopping"></i>
                                <sup><?php 
                                 cart_item();
                                ?></sup>
                            </a>
                        </li>
                        
                    </ul>
                    <form class="d-flex" action="index.php" method="get">
                        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" name="search_data">
                        <input type="submit" value="Search" class="btn btn-outline-light btn-sm" name="search_data_product">
                    </form>
                </div>
            </div>
        
        </nav>
    
        <!-- calling cart function -->
    <?php
    cart();
    ?>

      <!-- Second Child -->
      <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
       <ul class="navbar-nav me-auto">
       <a class='nav-link' href='#'>Welcome Guest</a>
   </li>
  <?php
     if(!isset($_SESSION['username'])){
     echo "  <li class='nav-item'>
    <a class='nav-link' href='./user/user_login.php'>Login</a>
    </li> ";
   }else{
    echo "  <li class='nav-item'>
     <a class='nav-link' href='./user/logout.php'>Logout</a>
    </li> ";
}
 ?>
 </ul>
 </nav>



        <!-- Third Child -->
        <div class="bg-light">
            <h3 class="text-center">grocery Store management system</h3>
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
                    //ip address function call
                    // $ip = getIPAddress();  
                    // echo 'User Real IP Address - '.$ip;

                    // Handle search results
                    if (isset($_GET['search_data_product'])) {
                        search_product(); // Call the search_product() function
                    } elseif (isset($_GET['category'])) {
                        get_unique_categories(); // Display products by category
                    } else {
                        getproducts(); // Display all products
                    }
                    ?>
                </div>
            </div>
        </div>

     <!-- Include footer link -->
<?php include('./includes/footer.php'); ?>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
</body>
</html>