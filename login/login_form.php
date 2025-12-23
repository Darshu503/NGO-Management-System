<?php

@include 'config.php';

session_start();

if(isset($_POST['login'])){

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
       $query = "SELECT * FROM admin_mst WHERE email = ? AND pwd = ?";
       $stmt = mysqli_prepare($conn, $query);
       mysqli_stmt_bind_param($stmt, "ss", $email, $pass);
       mysqli_stmt_execute($stmt);
       $result = mysqli_stmt_get_result($stmt);

       if(mysqli_num_rows($result) > 0){
           $row = mysqli_fetch_array($result);
           $_SESSION['admin_name'] = $row['name'];
           header('location: ../admin/index.php');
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
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login form</title>

    <!-- custom css file link  -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="form-container">
        <form action="" method="post">
            <h3>login now</h3>
            <?php
            if(isset($error)){
                foreach($error as $error){
                    echo '<span class="error-msg">'.$error.'</span>';
                };
            };
            ?>
            <input type="email" name="email" placeholder="enter your email" required>
            <input type="password" name="password" placeholder="enter your password" required>
            <input type="submit" name="login" value="login now" class="form-btn">
            <p>forget password? <a href="forget.php">reset now</a></p>
            <p>don't have an account? <a href="register_form.php">register now</a></p>
        </form>
    </div>
</body>
</html>