<?php
include('./includes/connection.php');
session_start();

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // If user is not logged in
    if (!isset($_SESSION['username'])) {
        echo "<script>
            alert('Please log in first to submit the form.');
            window.location.href = './user/user_login.php';
        </script>";
        exit();
    }

    // If logged in, process form
    $user_id = $_SESSION['user_id'];
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $message = mysqli_real_escape_string($con, $_POST['message']);

    $query = "INSERT INTO contact_us (user_id, name, email, message) VALUES ('$user_id', '$name', '$email', '$message')";
    if (mysqli_query($con, $query)) {
        echo "<script>
            alert('Thank you for contacting us!');
            window.location.href = 'index.php';
        </script>";
    } else {
        echo "<script>alert('Error submitting your message.');</script>";
    }
}
?>

<?php include('includes/header.php'); ?>

<!-- Contact Form -->
<div class="d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="contact-form bg-white p-4 rounded shadow" style="max-width: 500px; width: 100%;">
        <h2 class="text-center mb-4">Contact Us</h2>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Message <span class="text-danger">*</span></label>
                <textarea name="message" rows="4" class="form-control" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100">Submit</button>
        </form>
    </div>
</div>

<?php include('includes/footer.php'); ?>
