<?php
@include 'config.php';
session_start();

if (isset($_POST['submit'])) {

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
    $message = $_POST['message'];
    $rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 5;

    $errors = [];

    if (empty($name) || !preg_match("/^[a-zA-Z ]*$/", $name)) {
        $errors[] = "Valid name is required";
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required";
    }

    if (empty($message)) {
        $errors[] = "Feedback message is required";
    }

    if ($rating < 1 || $rating > 5) {
        $errors[] = "Rating must be between 1 and 5";
    }

    if (!empty($errors)) {
        echo "<script>alert('Error: " . implode(", ", $errors) . "');</script>";
    } else {
        $conn = mysqli_connect('localhost', 'root', '', 'admin');

        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        $insert = "INSERT INTO feedback_mst(name, email, message, rating) VALUES('$name','$email','$message', '$rating')";
        $res = mysqli_query($conn, $insert);

        if ($res) {
            echo "<script>alert('Thank you for your valuable feedback!'); window.location.href='index.php';</script>";
        } else {
            echo "<script>alert('Error submitting feedback.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>NGO Feedback</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" />
</head>
<body>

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

    <h1>Feedback</h1>
    <h2>Home <span>/</span> Feedback</h2>
</section>

<div class="form-container">
    <div class="form-content">
        <div class="title">Feedback Form</div>
        <div class="content">
            <div class="contact-cal">
                <form action="feedback.php" method="POST">
                    <input type="text" name="name" placeholder="Enter Your Name" required>
                    <input type="email" name="email" placeholder="Enter Your Email Address" required>

                    <!-- Rating Input -->
                    <input type="number" name="rating" min="1" max="5" placeholder="Enter rating (1 to 5)" required>

                    <textarea rows="8" name="message" placeholder="Enter Your Feedback" required></textarea>
                    <button type="submit" name="submit" class="btn">Submit Feedback</button>
                </form>
            </div>
        </div>
    </div>
</div>

<footer class="footer">
    <h1>Green Wave</h1>
    <div class="social">
        <a href="https://www.instagram.com/darshan_6884/"><i class="fa-brands fa-instagram"></i></a>
        <a href="https://wa.me/+918905112286"><i class="fa-brands fa-whatsapp"></i></a>
        <a href="#"><i class="fa-brands fa-twitter"></i></a>
        <a href="#"><i class="fa fa-envelope"></i></a>
        <a href="#"><i class="fa-brands fa-facebook"></i></a>
    </div>

    <ul class="list">
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About Us</a></li>
        <li><a href="causes.php">Causes</a></li>
        <li><a href="events.php">Events</a></li>
        <li><a href="blog.php">Blogs</a></li>
        <li><a href="contact.php">Contact Us</a></li>
        <li><a href="donate.php">Donate Us</a></li>
    </ul>

    <div class="credit">Created by <span>Darshan</span></div>
</footer>


<script src="main.js"></script>
</body>
</html>
