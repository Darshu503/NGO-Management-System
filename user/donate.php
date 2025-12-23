<?php

session_start();

if(isset($_POST['donate'])){
    // If user is NOT logged in
    if (!isset($_SESSION['user_name'])) {
      echo "<script>
        alert('Please login first');
        window.location.href = './login/login.php';
      </script>";
      exit(); // Stop further processing
    }
    $name = $_POST['name'];
    $email = $_POST['email'];
    $msg = $_POST['msg'];
    $amt = $_POST['amt'];

    $conn = mysqli_connect('localhost','root','','admin');

    $insert = "INSERT INTO donation_mst(dname, email, message, amt) VALUES('$name','$email','$msg','$amt')";
    $res = mysqli_query($conn, $insert);

    if ($res) {
      ?>
      <script>alert("Thank You For Donation");</script>
      <?php
    }
    else {
      ?>
      <script>alert("Do Not Donate Sucessfully");</script>
      <?php
    }

};
?>



<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Nature NGO</title>
        <!----------------------css link---------------------------->
        <link rel="stylesheet" href="style.css" />
        <!----------------------font awesome cdn---------------------------->
        <link
          rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css"
        />
        
      </head>
<body class="donate">
    <section class="sub-header">
        <nav>
          <a href="index.php"><img src="img/logo.png" alt=""></a>
          <div class="nav-links" id="navLinks">
            <i class="fa fa-times" onclick="hideMenu()"></i>
            <ul>
              <li><a href="index.php">home</a></li>
              <li><a href="about.php">about us</a></li>
              <li><a href="causes.php">causes</a></li>
              <li><a href="events.php">Events</a></li>
              <li><a href="blog.php">blogs</a></li>
              <li><a href="contact.php">contact us</a></li>
              <li><a href="donate.php">donate us</a></li>

              <?php if (isset($_SESSION['user_name'])): ?>
                <li><a href="./login/logout.php" class="form-btn">Logout</a></li>
              <?php else: ?>
                <li><a href="./login/login.php" class="form-btn">Login</a></li>
              <?php endif; ?>
            </ul>
          </div>
          <i class="fa fa-bars" onclick="showMenu()"></i>
        </nav>
        
        <h1>Donate Now</h1>
        <h2>Home <span>/</span> Donate</h2>
    </section>
    

    <!-- Donate Start -->
    

    <section class="donate-container">
        
        
    <div class="form-container">
      <div class="form-content">
        <div class="title">Donation Form</div>
        <div class="content">
          <div class="contact-cal">
            <form action="donate.php" method="POST">
              <input type="text" name="name" placeholder="Enter Donor Name" required>
              <input type="email" name="email" placeholder="Enter Email Address" required>
              <input type="number" name="amt" placeholder="Enter Amount (INR)" required>
              <textarea rows="8" name="msg" placeholder="Enter Message (Optional)"></textarea>
              
              <!-- Submit + Reset Buttons -->
              <button type="submit" name="donate" class="btn">Donate Now</button>
              <button type="reset" class="btn">Clear</button>
            </form>
          </div>
        </div>
      </div>
    </div>

    </section>
    <!-- Donate End -->



    <!-----------------------Footer-------------------------->

    <footer class="footer">
        <h1>Green Wave</h1>
        <div class="social">
          <a href="https://www.instagram.com/darshan_6884/?next=%2F"><i class="fa-brands fa-instagram"></i></a>
          <a href="https://wa.me/+918905112286"><i class="fa-brands fa-whatsapp"></i></a>
          <a href="#"><i class="fa-brands fa-twitter"></i></a>
          <a href="#"><i class="fa fa-envelope"></i></a>
          <a href="#"><i class="fa-brands fa-facebook"></i></a>
        </div>
      
        <ul class="list">
            <li><a href="index.php">home</a></li>
            <li><a href="about.php">about us</a></li>
            <li><a href="causes.php">causes</a></li>
            <li><a href="events.php">Events</a></li>
            <li><a href="blog.php">blogs</a></li>
            <li><a href="contact.php">contact us</a></li>
            <li><a href="donate.php">donate us</a></li>
        </ul>
        
        <div class="credit"> created by <span>Darshan</span> </div>
      </footer>
    
    <!-- java script -->
    <script src="main.js"></script>
</body>
</html>