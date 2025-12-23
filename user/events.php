<?php
session_start(); // Start session at the top
include '../login/config.php';

// Fetch all events ordered by date
$query = "SELECT * FROM event_mst ORDER BY event_date ASC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Nature NGO - Events</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" />
</head>
<body>

    <section class="sub-header">
        <nav>
            <a href="index.php"><img src="img/logo.png" alt="Logo"></a>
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
        <h1>Upcoming Events</h1>
        <h2>Home <span>/</span> Events</h2>
    </section>

    <div class="event">
        <div class="container">
            <div class="header-text">
                <p>Upcoming Events</p>
                <h2>Be ready for our upcoming <br> charity events</h2>
            </div>
            <div class="row">
                <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                    <div class="col-lg-6">
                        <div class="event-item">
                            <?php
                            $image_name = $row['event_image']; // event1.jpg etc.
                            $image_path = "./img/" . $image_name;

                            // Check if image exists, else fallback
                            if (!file_exists($image_path) || empty($image_name)) {
                                $event_image = "./img/blog-2.jpg";
                            } else {
                                $event_image = $image_path;
                            }
                            ?>
                            <img src="<?php echo $event_image; ?>" alt="Event Image">
                            <div class="event-content">
                                <div class="event-meta">
                                    <p><i class="fa fa-calendar-alt"></i> <?php echo date("d-M-y", strtotime($row['event_date'])); ?></p>
                                    <p><i class="far fa-clock"></i> <?php echo date("h:i A", strtotime($row['event_time'])); ?></p>
                                    <p><i class="fa fa-map-marker-alt"></i> <?php echo htmlspecialchars($row['event_location']); ?></p>
                                </div>
                                <div class="event-text">
                                    <h3><?php echo htmlspecialchars($row['event_title']); ?></h3>
                                    <p><?php echo htmlspecialchars($row['event_description']); ?></p>
                                    <a class="btn btn-custom" href="events_registration.php?event_id=<?php echo $row['event_id']; ?>">Register Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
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
            <li><a href="./login/login.php">Login</a></li>
        </ul>

        <div class="credit"> Created by <span>Darshan</span> </div>
    </footer>

    <script src="main.js"></script>
</body>
</html>
