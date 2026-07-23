<?php
include('../includes/connection.php'); 
include('../functions/common_function.php'); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css"> 
    <style>
        .form-container {
            border: 2px solid #17a2b8; 
            border-radius: 10px;
            padding: 20px;
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>  <!-- Navbar -->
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
                            <a class="nav-link " href="../display_all.php">Products</a>
                        </li>
                        <li class="nav-item">
                         <a class="nav-link" href="../contact_us.php">Contact us</a>
                        </li>
                          </li>
                        <li class="nav-item">
                         <a class="nav-link" href="../about.php">about</a>
                        </li>
                                
                        </li>
                        <li class="nav-item">
                         <a class="nav-link" href="../feedback_form.php">Feedback</a>
                        </li>
                        
                    </ul>
                    <form class="d-flex" action="index.php" method="get">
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
       
      <!-- Third  Child -->
      <div class="bg-dark text-light p-3 text-center">
            <h3 class="text-center">Grocery Store Management System</h3>
        </div>

    

    <div class="container-fluid my-3">
        <h2 class="text-center">New User Registration</h2>
    </div>   
    <div class="row justify-content-center">
        <div class="col-lg-4 col-xl-4">
            <form action="" method="post" enctype="multipart/form-data" class="form-container">
                <!-- Username -->
                <div class="form-outline mb-3">
                    <label for="user_username" class="form-label">Username</label>
                    <input type="text" id="user_username" class="form-control" placeholder="Enter your username" required="required" name="user_username" />
                </div>
                
                <!-- Email -->
               <div class="form-outline mb-3">
                    <label for="user_email" class="form-label">Email</label>
                    <input type="email" id="user_email" class="form-control" placeholder="Enter your email" required="required" name="user_email" />
                </div>
                <!-- Image -->
                <div class="form-outline mb-3">
                    <label for="user_image" class="form-label">User Image</label>
                    <input type="file" id="user_image" class="form-control" required="required" name="user_image" />
                </div>
                <!-- Password -->
                <div class="form-outline mb-3">
                    <label for="user_password" class="form-label">Password</label>
                    <input type="password" id="user_password" class="form-control" placeholder="Enter your password" required="required" name="user_password" />
                </div>
                <!-- Confirm Password -->
                <div class="form-outline mb-3">
                    <label for="user_confirm_password" class="form-label">Confirm Password</label>
                    <input type="password" id="user_confirm_password" class="form-control" placeholder="Confirm your password" required="required" name="user_confirm_password" />
                </div>
                <!-- Address -->
                <div class="form-outline mb-3">
                    <label for="user_address" class="form-label">Address</label>
                    <input type="text" id="user_address" class="form-control" placeholder="Enter your Address" required="required" name="user_address" />
                </div>
                <!-- Contact -->
                <div class="form-outline mb-3">
                    <label for="user_contact" class="form-label">Contact</label>
                    <input type="text" id="user_contact" class="form-control" placeholder="Enter your Mobile number" required="required" name="user_contact" />
                </div>
                <!-- Submit Button -->
                <div class="mt-4 pt-2">
                    <input type="submit" value="Register" class="bg-info py-2 px-2 border-0" name="user_register">
                    <p class="small fw-bold mt-2 pt-2 mb-0">Already have an account? <a href="user_login.php" class="text-danger">Login here</a></p>
                </div>
            </form>
        </div>
           
<!-- Include footer link -->
<?php include('../includes/footer.php'); ?>
</div>

<script>
document.querySelector("form").addEventListener("submit", function(e) {
    const username = document.getElementById("user_username").value;
    const email = document.getElementById("user_email").value;
    const contact = document.getElementById("user_contact") ? document.getElementById("user_contact").value : "";

    var nameRegex = /^[A-Za-z]+ [A-Za-z]+$/; 
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const numberRegex = /^[0-9]+$/;

if (!nameRegex.test(username)) {
    alert("Username must contain only letters and a single space between first and last name.");
    e.preventDefault();
    return;
}




    if (!emailRegex.test(email)) {
        alert("Please enter a valid email address.");
        e.preventDefault();
        return;
    }

    if (contact && !numberRegex.test(contact)) {
        alert("Phone number must contain only digits.");
        e.preventDefault();
        return;
    }
});
</script>

</body>
</html>

<?php
if (isset($_POST['user_register'])) {
    $user_username = $_POST['user_username'];
    $user_email = $_POST['user_email'];
    $user_password = $_POST['user_password'];
    $user_confirm_password = $_POST['user_confirm_password'];
    $user_address = $_POST['user_address'];
    $user_contact = $_POST['user_contact'];
    $user_image = $_FILES['user_image']['name'];
    $user_image_tmp = $_FILES['user_image']['tmp_name'];
    $user_ip = getIPAddress();

    // Check if passwords match
    if ($user_password !== $user_confirm_password) {
        echo "<script>alert('Passwords do not match. Please try again.')</script>";
    } else {
        // Move uploaded file
        move_uploaded_file($user_image_tmp, "./user_images/$user_image");

        // Insert query
        $insert_query = "INSERT INTO `user` (username, email, password, image, user_ip, mobile_number, address) 
                         VALUES ('$user_username', '$user_email', '$user_password', '$user_image', '$user_ip', '$user_contact', '$user_address')";
        $sql_execute = mysqli_query($con, $insert_query);

        if ($sql_execute) {
            echo "<script>alert('Registration successful!')</script>";

        } else {
            echo "<script>alert('Error: " . mysqli_error($con) . "')</script>";

        }
    }

    // Selecting cart items
    $select_cart_items = "SELECT * FROM `cart` WHERE ip_address ='$user_ip'";
    $result_cart = mysqli_query($con, $select_cart_items);
    $rows_count = mysqli_num_rows($result_cart);



}
?>