<?php

@include 'config.php';

session_start();

if(isset($_POST['login'])){

   $email = $_POST['email'];
   $pass = $_POST['password'];
   $cpass = $_POST['cpassword'];
   
   $query = " SELECT * FROM admin_mst WHERE email = '$email'";
   $result = mysqli_query($conn, $query);

   if(mysqli_num_rows($result) > 0){

        if($pass != $cpass){

            $error[] = 'password not matched!';
        }else{
 
             if (strlen($pass) >= 8) {
                $error[] = 'password must be less than 8 character';
            }
            else {
                $insert = "UPDATE admin_mst SET pwd='$pass' WHERE email='$email'";
                $res = mysqli_query($conn, $insert);
 
                if ($res) {
                    header('Location: login_form.php');
                }
                else {
                    header('Location: login_form.php');
                }
        }
 
     }

   }else{
      $error[] = 'incorrect email please try again.';
   }

};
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
      <h3>Reset Now</h3>
      <?php
      if(isset($error)){
         foreach($error as $error){
            echo '<span class="error-msg">'.$error.'</span>';
         };
      };
      ?>
      <input type="email" name="email" placeholder="enter your email" required>
      <input type="password" name="password" placeholder="enter your new password" required>
      <input type="password" name="cpassword" placeholder="enter your password" required>
      <input type="submit" name="login" value="login now" class="form-btn">
   </form>

</div>

</body>
</html>