<?php

@include 'config.php';

session_start();

// Capture the previous page before login
if (!isset($_SESSION['previous_page']) && isset($_SERVER['HTTP_REFERER'])) {
    $_SESSION['previous_page'] = $_SERVER['HTTP_REFERER'];
}

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $pass = $_POST['password'];

    // Validate user input
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error[] = 'Invalid email address!';
    }

    if (strlen($pass) < 8) {
        $error[] = 'Password must be at least 8 characters!';
    }

    if (!isset($error)) {
        // Only select the hashed password for this email
        $query = "SELECT * FROM user_mst WHERE uemail = ?";
        $stmt = mysqli_prepare($conn, $query);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_array($result);

                // Check if entered password matches the hashed password
                if (password_verify($pass, $row['upassword'])) {
                    $_SESSION['user_name'] = $row['uname'];

                    // Redirect to the previous page or default dashboard
                    $redirect_url = $_SESSION['previous_page'] ?? 'user_dashboard.php';
                    unset($_SESSION['previous_page']);
                    header("Location: $redirect_url");
                    exit();
                } else {
                    $error[] = 'Incorrect email or password!';
                }
            } else {
                $error[] = 'No user found with this email!';
            }
        } else {
            $error[] = 'Database query failed!';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>

    <!-- Custom CSS File -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="form-container">
        <form action="" method="post">
            <h3>Login Now</h3>
            <?php
            if (isset($error)) {
                foreach ($error as $err) {
                    echo '<span class="error-msg">' . $err . '</span>';
                }
            }
            ?>
            <input type="email" name="email" placeholder="Enter Your Email" required>
            <input type="password" name="password" placeholder="Enter Your Password" required>
            <input type="submit" name="login" value="Login Now" class="form-btn">
            <p>Forgot Password? <a href="forget.php">Reset Now</a></p>
            <p>Don't have an account? <a href="sign_up.php">Register Now</a></p>
        </form>
    </div>
</body>
</html>
