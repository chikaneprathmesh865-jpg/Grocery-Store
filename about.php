<?php
include('includes/connection.php'); 
include('functions/common_function.php');
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>About Us - Ganesh General Store</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome CSS -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      margin: 0;
      font-family: 'Helvetica Neue', sans-serif;
      background-color: #f4f4f4;
    }
    .about-section {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 50px;
      gap: 40px;
      background-color: #fff;
      flex-wrap: wrap;
    }
    .about-image img {
      width: 450px;
      border-radius: 10px;
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }
    .about-text {
      max-width: 600px;
    }
    .about-text h1 {
      font-size: 48px;
      margin-bottom: 20px;
      letter-spacing: 2px;
      font-weight: bold;
      color: #333;
    }
    .about-text p {
      font-size: 16px;
      line-height: 1.8;
      color: #555;
      margin-bottom: 15px;
    }
    @media (max-width: 768px) {
      .about-section {
        flex-direction: column;
        text-align: center;
      }
      .about-image img {
        width: 90%;
      }
    }
  </style>
</head>
<body>

<!-- Navbar -->
<div class="container-fluid p-0">
  <nav class="navbar navbar-expand-lg navbar-light bg-info">
    <div class="container-fluid">
      <img src="./images/ganesh_store_logo__1_-removebg-preview.png" alt="" class="logo">
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item fw-bold"><a class="nav-link active" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="display_all.php">Products</a></li>
          <li class="nav-item"><a class="nav-link" href="./user/user_registration.php">Register</a></li>
          <li class="nav-item"><a class="nav-link" href="contact_us.php">Contact us</a></li>
          <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
          <li class="nav-item"><a class="nav-link" href="feedback_form.php">Feedback</a></li>
          <li class="nav-item">
            <a class="nav-link" href="cart.php" title="View your cart">
              <i class="fa-solid fa-cart-shopping"></i>
              <sup>0</sup> <!-- Removed cart_item() call -->
            </a>
          </li>
        </ul>
        <form class="d-flex" action="index.php" method="get">
          <input class="form-control me-2" type="search" placeholder="Search" name="search_data">
          <input type="submit" value="Search" class="btn btn-outline-light btn-sm" name="search_data_product">
        </form>
      </div>
    </div>
  </nav>

  <!-- Optional cart() function (if needed) -->
  <?php // cart(); ?>

  <!-- Second Child -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
    <ul class="navbar-nav me-auto">
      <a class='nav-link' href='#'>Welcome Guest</a>
      <?php
        if(!isset($_SESSION['username'])){
          echo "<li class='nav-item'><a class='nav-link' href='./user/user_login.php'>Login</a></li>";
        } else {
          echo "<li class='nav-item'><a class='nav-link' href='./user/logout.php'>Logout</a></li>";
        }
      ?>
    </ul>
  </nav>

  <!-- Third Child -->
  <div class="bg-light">
    <h3 class="text-center">Ganesh Store Management System</h3>
  </div>

  <!-- About Content -->
  <section class="about-section">
    <div class="about-image">
      <img src="./images/kirana-new-bf88.jpg" alt="Grocery Store management system" />
    </div>
    <div class="about-text">
      <h1>ABOUT US</h1>
      <p>
        <h5> Grocery Store began as a small family-run business in the heart of Satara, Maharashtra, with a mission to bring everyday essentials closer to the local community. What started as a modest retail shop has grown into a trusted destination for quality groceries, household products, and daily essentials.
        </p></h5>
      </p>
      <p>
      <h5>  Our goal has always been to offer convenience, affordability, and trust. Whether you're shopping for your monthly ration or picking up quick daily needs, we aim to make every experience easy and enjoyable. At Ganesh Grocery Store, customers aren’t just buyers they're part of our extended family.</h5>
          </p>
      <p>
      <h5>  Currently, we're expanding our services online to make your shopping even simpler. Our digital platform allows you to browse, select, and order from the comfort of your home, with prompt delivery and personal service still at the heart of everything we do.</h5>
      </p>
    </div>
  </section>


<!-- Include footer link -->
<?php include('./includes/footer.php'); ?>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
