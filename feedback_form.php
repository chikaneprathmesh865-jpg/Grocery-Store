<?php
include('includes/connection.php');
include('functions/common_function.php');
session_start();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Database connection
    $conn = new mysqli("localhost", "root", "", "mystore");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Get and sanitize inputs
    $username = htmlspecialchars($_POST['username']);
    $message = htmlspecialchars($_POST['message']);

    // Insert into feedback table
    $stmt = $conn->prepare("INSERT INTO feedback (username, message) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $message);

    if ($stmt->execute()) {
        $success = "Feedback submitted successfully!";
    } else {
        $error = "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Form</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<style> 
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    .logo {
        width: 7%;
        height: 7%;
    }
    .card-img-top {
        width: 100%;
        height: 200px;
        object-fit: contain;
    }
    .admin-image {
        width: 100px;
        object-fit: contain;
    }
    .custom-form-width {
        max-width: 1000px;
        margin: auto;
    }
    .feedback-card {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 30px;
        max-width: 500px;
        margin: 50px auto;
        color: #000;
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
    }

    .feedback-card h2 {
        text-align: center;
        font-weight: bold;
        margin-bottom: 20px;
        color: #000;
    }

    .feedback-card input,
    .feedback-card textarea {
        border-radius: 10px;
        border: 1px solid #ccc;
        padding: 10px;
    }

    .feedback-card button {
        background-color: #007bff;
        border: none;
        border-radius: 10px;
        padding: 10px 20px;
        width: 100%;
        color: #fff;
        font-weight: bold;
    }

    .feedback-card label::after {
        content: " *";
        color: red;
    }
    

</style>
</head>
<body>
    <!-- Navbar -->
    <div class="container-fluid p-0">
        <nav class="navbar navbar-expand-lg navbar-light bg-info">
            <div class="container-fluid">
                <img src="./images/ganesh_store_logo__1_-removebg-preview.png" alt="" class="logo">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="display_all.php">Products</a></li>
                        <li class="nav-item"><a class="nav-link" href="./user/user_registration.php">Register</a></li>
                        <li class="nav-item"><a class="nav-link" href="contact_us.php">Contact us</a></li>
                        <li class="nav-item">  <a class="nav-link" href="about.php">about</a> </li>
                        <li class="nav-item"> <a class="nav-link" href="feedback_form.php">Feedback</a> </li>
                        <li class="nav-item"><a class="nav-link" href="cart.php"><i class="fa-solid fa-cart-shopping"></i><sup><?php cart_item(); ?></sup></a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </div>


<!-- Feedback Form -->
<div class="feedback-card mt-4">
    <h2>Feedback Form</h2>

    <?php if (!empty($success)) echo "<p style='color: green;'>$success</p>"; ?>
    <?php if (!empty($error)) echo "<p style='color: red;'>$error</p>"; ?>

    <form method="POST" action="">
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" name="username" id="username" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="message" class="form-label">Message</label>
            <textarea name="message" id="message" class="form-control" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Submit Feedback</button>
    </form>
    
</div>

<!-- Include footer link -->
<?php include('./includes/footer.php'); ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>


</body>
</html> 
