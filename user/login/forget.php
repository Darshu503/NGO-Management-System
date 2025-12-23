<?php
@include 'config.php';
session_start();

if(isset($_POST['reset'])){

   $email = trim($_POST['email']);
   $pass = trim($_POST['password']);
   $cpass = trim($_POST['cpassword']);
   $error = [];

   // Validate email
   if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
       $error[] = 'Invalid email address!';
   }

   // Validate password length
   if (strlen($pass) < 8) {
       $error[] = 'Password must be at least 8 characters!';
   }

   // Check if passwords match
   if ($pass !== $cpass) {
       $error[] = 'Passwords do not match!';
   }

   if (empty($error)) {
       // Check if email exists
       $query = "SELECT * FROM user_mst WHERE uemail = ?";
       $stmt = mysqli_prepare($conn, $query);
       mysqli_stmt_bind_param($stmt, "s", $email);
       mysqli_stmt_execute($stmt);
       $result = mysqli_stmt_get_result($stmt);

       if (mysqli_num_rows($result) > 0) {
           // Hash new password
           $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

           // Update password
           $update_query = "UPDATE user_mst SET upassword = ? WHERE uemail = ?";
           $update_stmt = mysqli_prepare($conn, $update_query);
           mysqli_stmt_bind_param($update_stmt, "ss", $hashed_pass, $email);
           $update_res = mysqli_stmt_execute($update_stmt);

           if ($update_res) {
               $_SESSION['success'] = "Password reset successfully! You can now login.";
               header('Location: login_form.php');
               exit();
           } else {
               $error[] = "Something went wrong. Try again!";
           }
       } else {
           $error[] = 'No account found with this email!';
       }
   }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Forgot Password</title>
   <link rel="stylesheet" href="css/style.css">
</head>
<body>
   
<div class="form-container">
   <form action="" method="post">
      <h3>Reset Password</h3>
      <?php
      if (!empty($error)) {
         foreach ($error as $msg) {
            echo '<span class="error-msg">'.$msg.'</span>';
         }
      }
      ?>
      <input type="email" name="email" placeholder="Enter your email" required>
      <input type="password" name="password" placeholder="Enter your new password" required>
      <input type="password" name="cpassword" placeholder="Confirm your password" required>
      <input type="submit" name="reset" value="Reset Now" class="form-btn">
   </form>
</div>

</body>
</html>
