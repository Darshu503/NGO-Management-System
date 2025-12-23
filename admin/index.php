<?php

@include '../login/config.php';
// header('location:../login/login_form.php');

session_start();

if(!isset($_SESSION['admin_name'])){
   header('location:../login/login_form.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <!-- css link -->
    <link rel="stylesheet" href="style.css">
    <!-- font awesome link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css"/>
</head>
<body>
    <div class="container">
    <nav>
            <ul>
                <div class="logo">
                    <li><a href="index.php" class="logo">
                        <img src="./img/logo.jpeg" alt="">
                        <h3>Green Wave</h3>
                    </a></li>
                </div>
                <div class="nav-link">
                    <li><a href="index.php">
                        <i class="fas fa-home"></i>
                        <span class="nav-item">Home</span>
                    </a></li>
                    <li><a href="profile.php">
                        <i class="fas fa-user"></i>
                        <span class="nav-item">Admin</span>
                    </a></li>
                    <li><a href="volunteer.php">
                        <i class="fas fa-users"></i>
                        <span class="nav-item">Volunteer</span>
                    </a></li>
                    <li><a href="event.php">
                        <i class="fas fa-calendar-alt"></i>
                        <span class="nav-item">Events</span>
                    </a></li>
                    <li><a href="contact.php">
                        <i class="fa fa-comments"></i>
                        <span class="nav-item">Messages</span>
                    </a></li>
                    <li><a href="donation.php">
                        <i class="fa fa-inr"></i>
                        <span class="nav-item">Donation</span>
                    </a></li>
                    <li><a href="feedback.php">
                        <i class="fa fa-comment-dots"></i>
                        <span class="nav-item">Feedback</span>
                    </a></li>
                    <li><a href="../login/logout.php" class="logout">
                        <i class="fas fa-sign-out-alt"></i>
                        <span class="nav-item">Logout</span>
                    </a></li>
                </div>
            </ul>
        </nav>


        <main class="main">
            <div class="main-top">
                <h1>Welcome <span><?php echo $_SESSION['admin_name'] ?></span></h1>
                <i class="fas fa-user-cog"></i>
            </div>
            <h2>Dashboard</h2>
            <div class="main-skills">
                <div class="card">
                    <i class="fas fa-user"></i>
                    <h3>Total Registered Admin</h3>
                    <?php
                        $query = "SELECT * FROM admin_mst ORDER BY id";
                        $result = mysqli_query($conn,$query);
                        $row = mysqli_num_rows($result);

                        echo '<h3>' .$row . '</h3>';
                    ?>
                </div>
            
                <div class="card">
                    <i class="fas fa-users"></i>
                    <h3>Total Registered Volunteer</h3>
                    <?php
                        $query = "SELECT * FROM volunteer_mst ORDER BY v_id";
                        $result = mysqli_query($conn,$query);
                        $row = mysqli_num_rows($result);

                        echo '<h3>' .$row. '</h3>'
                    ?>
                    
                </div>
            
                <div class="card">
                    <i class="fa fa-comments"></i>
                    <h3>Total Users Replied</h3>
                    <?php
                        $query = "SELECT * FROM contact_mst ORDER BY c_id";
                        $result = mysqli_query($conn,$query);
                        $row = mysqli_num_rows($result);

                        echo '<h3>' .$row. '</h3>'
                    ?>
                    
                </div>
            
                <div class="card">
                    <i class="fa fa-inr"></i>
                    <h3>Total Donation Raised</h3>
                    <?php
                        $query = "SELECT SUM(amt) as total_donation FROM donation_mst";
                        $result = mysqli_query($conn,$query);
                        $row = mysqli_fetch_array($result);
                        $total_donation = $row['total_donation'];

                        echo '<h3>₹ ' .$total_donation. '</h3>'
                    ?>
                    
                </div>
                <div class="card">
                    <i class="fas fa-calendar-alt"></i>
                    <h3>Total Events Arrainged</h3>
                    <?php
                        $query = "SELECT * FROM event_mst ORDER BY event_id";
                        $result = mysqli_query($conn,$query);
                        $row = mysqli_num_rows($result);

                        echo '<h3>' .$row. '</h3>'
                    ?>
                    
                </div>
                <div class="card">
                    <i class="fa fa-comment-dots"></i>
                    <h3>Total Feedback Given</h3>
                    <?php
                        $query = "SELECT * FROM feedback_mst ORDER BY id";
                        $result = mysqli_query($conn,$query);
                        $row = mysqli_num_rows($result);

                        echo '<h3>' .$row. '</h3>'
                    ?>
                    
                </div>
            </div>
        </main>
    </div>

    <!-- footer -->
    <footer class="footer">
        <div class="footer-content">
            <p>&copy; Copyright <span>GREEN WAVE</span> All Rights Reserved.</p>
            <p>Created by <i class="fa fa-heart"></i><span> Darshan </span></p>
        </div>
    </footer>

    <!-- java script link -->
    <script src="main.js"></script>

    
</body> 
</html>