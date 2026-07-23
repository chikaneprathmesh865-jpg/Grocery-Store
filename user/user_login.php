<?php
require_once __DIR__ . '/../includes/connection.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

function getIPAddress() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) return $_SERVER['HTTP_CLIENT_IP'];
    elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) return $_SERVER['HTTP_X_FORWARDED_FOR'];
    return $_SERVER['REMOTE_ADDR'];
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_login'])) {
    $input_username = trim($_POST['user_username'] ?? '');
    $input_password = $_POST['user_password'] ?? '';

    if ($input_username === '' || $input_password === '') {
        $error = 'Please enter username and password.';
    } else {
        // Admin Login
        $stmt = mysqli_prepare($con, "SELECT admin_id, username, password FROM admin WHERE username = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, 's', $input_username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            mysqli_stmt_bind_result($stmt, $admin_id, $admin_username, $admin_password);
            mysqli_stmt_fetch($stmt);
            if (password_verify($input_password, $admin_password) || $input_password === $admin_password) {
                $_SESSION['admin_id'] = $admin_id;
                $_SESSION['admin_username'] = $admin_username;
                header('Location: ../Admin/index.php');
                exit();
            }
        }

        // User Login
        $stmt2 = mysqli_prepare($con, "SELECT user_id, username, password FROM user WHERE username = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt2, 's', $input_username);
        mysqli_stmt_execute($stmt2);
        mysqli_stmt_store_result($stmt2);

        if (mysqli_stmt_num_rows($stmt2) > 0) {
            mysqli_stmt_bind_result($stmt2, $user_id, $user_username, $user_password);
            mysqli_stmt_fetch($stmt2);
            if (password_verify($input_password, $user_password) || $input_password === $user_password) {
                $_SESSION['username'] = $user_username;
                $_SESSION['user_id'] = $user_id;

                $ip = getIPAddress();
                mysqli_query($con, "INSERT INTO user_login (user_id, username) VALUES ('$user_id', '$user_username')");

                header('Location: ../index.php');
                exit();
            }
        }

        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="bg-dark text-light p-3 text-center"><h3>Grocery Store Management System</h3></div>
    <div class="container my-3">
        <h2 class="text-center">User Login</h2>
        <?php if ($error): ?>
            <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <div class="row justify-content-center">
            <div class="col-lg-6 col-xl-4">
                <form method="post" class="border p-4 bg-light rounded">
                    <div class="mb-3">
                        <label for="user_username" class="form-label">Username</label>
                        <input type="text" name="user_username" id="user_username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="user_password" class="form-label">Password</label>
                        <input type="password" name="user_password" id="user_password" class="form-control" required>
                    </div>
                    <input type="submit" name="user_login" value="Login" class="btn btn-info w-100 text-white fw-bold">
                    <p class="small mt-2 mb-0 text-center">Don't have an account? <a href="user_registration.php">Register here</a></p>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
