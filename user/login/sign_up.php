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
        $query = "SELECT * FROM user_mst WHERE uemail = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);

            if (password_verify($pass, $row['upassword'])) {
                $_SESSION['user_name'] = $row['uname'];

                // Redirect to the previous page or default to dashboard
                $redirect_url = $_SESSION['previous_page'] ?? 'user_dashboard.php';
                unset($_SESSION['previous_page']); // Clear session
                header("Location: $redirect_url");
                exit();
            } else {
                $error[] = 'Incorrect email or password!';
            }
        } else {
            $error[] = 'Incorrect email or password!';
        }
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="form-container">
    <form action="" method="post">
        <h3>Register Now</h3>
        <?php
        if (isset($error)) {
            foreach ($error as $err) {
                echo '<span class="error-msg">' . $err . '</span>';
            }
        }
        ?>
        <input type="text" name="uname" required placeholder="Enter your name">
        <input type="email" name="uemail" required placeholder="Enter your email">
        <input type="number" name="umobile" required placeholder="Enter your phone number">
        <input type="text" name="uaddress" required placeholder="Enter your address">
        <input type="date" name="udob" required>
        <select name="ugender" required>
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select>
        <input type="password" name="upassword" required placeholder="Enter your password">
        <input type="password" name="cpassword" required placeholder="Confirm your password">
        <input type="submit" name="submit" value="Register Now" class="form-btn">
        <p>Already have an account? <a href="login_form.php">Login now</a></p>
    </form>
</div>

</body>
</html>
