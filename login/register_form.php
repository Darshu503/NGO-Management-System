<?php

@include 'config.php';
session_start();

if(isset($_POST['submit'])){

   $name = mysqli_real_escape_string($conn, $_POST['name']);
   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $mobile = $_POST['mobile'];
   $pass = $_POST["password"];
   $cpass = $_POST['cpassword'];
   

   $select = " SELECT * FROM admin_mst WHERE email = '$email' or  pwd = '$pass' ";

   $result = mysqli_query($conn, $select);

   if(mysqli_num_rows($result) > 0){

      $error[] = 'user already exist!';

   }else{

      
         
      
      if($pass != $cpass){
         
         $error[] = 'password not matched!';
      }else{

         if (strlen($pass)>=8) {
            $error[] = 'password must be less than 8 character';
         }
         else {
            $insert = "INSERT INTO admin_mst(name, email, mobile, pwd) VALUES('$name','$email','$mobile','$pass')";
            $res = mysqli_query($conn, $insert);

            if ($res) {
               $_SESSION['success'] = "New admin is Registered";
               header('Location: ../admin/profile.php');
            }
        else {
            $_SESSION['status'] = "New admin is Not Registered";
            header('Location: ../admin/profile.php');
            }
         }
         
      }
   }

};


?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>register form</title>

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<div class="form-container">

   <form action="" method="post">
      <h3>register now</h3>
      <?php
      if(isset($error)){
         foreach($error as $error){
            echo '<span class="error-msg">'.$error.'</span>';
         };
      };
      ?>
      <input type="text" name="name" required placeholder="enter your name">
      <input type="email" name="email" required placeholder="enter your email">
      <input type="number" name="mobile" required placeholder="enter your phone number">
      <input type="password" name="password" required placeholder="enter your password">
      <input type="password" name="cpassword" required placeholder="confirm your password">
      <input type="submit" name="submit" value="register now" class="form-btn">
      <p>already have an account? <a href="login_form.php">login now</a></p>
   </form>

</div>

</body>
</html>