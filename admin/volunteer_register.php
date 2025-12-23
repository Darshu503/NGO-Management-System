<?php

session_start();

if(isset($_POST['v_register'])){

  $name = $_POST['name'];
  $email = $_POST['email'];
  $moblie = $_POST["moblie"];
  $bod = $_POST["bod"];
  $gender = $_POST["gender"];
  $address = $_POST["address"];

    $conn = mysqli_connect('localhost','root','','admin');

    $insert = "INSERT INTO volunteer_mst(vname, email, mobile, bod, gender, address) VALUES('$name','$email','$moblie','$bod','$gender','$address')";
    $res = mysqli_query($conn, $insert);

    if ($res) {
        $_SESSION['success'] = "New volunteer is Registered";
        header('Location: ../admin/volunteer.php');
    }
    else {
        $_SESSION['status'] = "New volunteer is Not Registered";
        header('Location: ../admin/volunteer.php');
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
   <link rel="stylesheet" href="../login/css/style.css">

</head>
<body>
   
<div class="form-container">

   <form action="" method="post">
      <h3>Volunteer Register</h3>
      <?php
      if(isset($error)){
         foreach($error as $error){
            echo '<span class="error-msg">'.$error.'</span>';
         };
      };
      ?>
        <input type="text" name="name" placeholder="Enter Your Name" required>
        <input type="email" name="email" placeholder="Enter Your Email Address" required>
        <input type="number" name="moblie" placeholder="Enter Your Phone Number" required>
        <input type="date" name="bod" id="">
        <select id="gender" name="gender" required>
            <option value="">Select your gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select>
        <textarea rows="8" name="address" placeholder="Enter Your Address" required></textarea>
        <input type="submit" name="v_register" value="Register now" class="form-btn">
   </form>

</div>

</body>
</html>