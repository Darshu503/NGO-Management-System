<?php
session_start();
include '../login/config.php'; // Database connection

// Check if event ID is provided
if (!isset($_GET['event_id']) || empty($_GET['event_id'])) {
    die("Invalid event. Please go back and try again.");
}

$event_id = mysqli_real_escape_string($conn, $_GET['event_id']);

// Fetch event details (event_code)
$query = "SELECT event_code FROM event_mst WHERE event_id = '$event_id'";
$result = mysqli_query($conn, $query);
$event = mysqli_fetch_assoc($result);

if (!$event) {
    die("Event not found.");
}

$event_code = $event['event_code']; // Fetching event code

if (isset($_POST['register'])) {

     // If user is NOT logged in
    if (!isset($_SESSION['user_name'])) {
        echo "<script>
        alert('Please login first');
        window.location.href = './login/login.php';
        </script>";
        exit(); // Stop further processing
    }

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $bod = $_POST['bod'];
    $gender = $_POST['gender'];
    $address = trim($_POST['address']);

    // Form validation
    $errors = array();

    if (empty($name) || !preg_match("/^[a-zA-Z ]*$/", $name)) {
        $errors[] = "Invalid name format";
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }

    if (empty($mobile) || !preg_match("/^[0-9]{10}$/", $mobile)) {
        $errors[] = "Invalid mobile number format";
    }

    if (empty($bod)) {
        $errors[] = "Date of birth is required";
    }

    if (empty($gender)) {
        $errors[] = "Gender is required";
    }

    if (empty($address)) {
        $errors[] = "Address is required";
    }

    if (!empty($errors)) {
        echo "<script>alert('Error: " . implode(", ", $errors) . "');</script>";
    } else {
        // Store registration with event_code
        $insert = "INSERT INTO event_registrations(event_code, name, email, mobile, bod, gender, address) 
                   VALUES('$event_code','$name','$email','$mobile','$bod','$gender','$address')";
        $res = mysqli_query($conn, $insert);

        if ($res) {
            ?>
            <script>alert("Request Send Successfully");</script>
            <?php
        } else {
            ?>
            <script>alert("Request Not Send Successfully");</script>
            <?php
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
    <title>Event Registration - Nature NGO</title>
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

        <h1>Event Registration</h1>
        <h2>Home <span>/</span> Events <span>/</span> Register</h2>
    </section>

    <div class="form-container">
        <div class="form-content">
            <div class="title">Event Registration Form</div>
            <div class="content">
                <div class="contact-cal">
                    <form action="<?php echo $_SERVER['PHP_SELF']; ?>?event_id=<?php echo $event_id; ?>" method="POST">
                        <input type="text" name="name" placeholder="Enter Your Name" required>
                        <input type="email" name="email" placeholder="Enter Your Email Address" required>
                        <input type="number" name="mobile" placeholder="Enter Your Phone Number" required>
                        <input type="date" name="bod" required>
                        <select id="gender" name="gender" required>
                            <option value="">Select your gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                        <textarea rows="6" name="address" placeholder="Enter Your Address" required></textarea>
                        <p><strong>Event Code:</strong> <?php echo $event_code; ?></p>
                        <button type="submit" name="register" class="btn">Register Now</button>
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

        <div class="credit"> Created by <span>Darshan</span> </div>
    </footer>

    <script src="main.js"></script>
</body>
</html>