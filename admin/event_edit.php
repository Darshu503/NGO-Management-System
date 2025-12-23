<?php
@include '../login/config.php';
session_start();

if (!isset($_SESSION['admin_name'])) {
    header('location:../login/login_form.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Event</title>

    <!-- CSS link -->
    <link rel="stylesheet" href="style.css">
    <!-- Font Awesome -->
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
                        <i class="fas fa-users"></i>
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

            <div class="profile">
                <div class="pro-top">
                    <h2 class="pro-title">Edit Event</h2>
                </div>

                <div class="form-container">
                    <?php
                    if (isset($_POST['edit_btn'])) {
                        $id = mysqli_real_escape_string($conn, $_POST['edit_id']);
                        $query = "SELECT * FROM event_mst WHERE event_id='$id'";
                        $run = mysqli_query($conn, $query);

                        foreach ($run as $row) {
                            ?>
                            <form action="ecode.php" method="post">  
                                <input type="hidden" name="edit_id" value="<?php echo $row['event_id'] ?>" required>

                                <div class="form-group">
                                    <label>Event Title:</label>
                                    <input type="text" name="edit_title" value="<?php echo $row['event_title'] ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Event Name:</label>
                                    <input type="text" name="edit_name" value="<?php echo $row['event_name'] ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Date:</label>
                                    <input type="date" name="edit_date" value="<?php echo $row['event_date'] ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Location:</label>
                                    <input type="text" name="edit_location" value="<?php echo $row['event_location'] ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Description:</label>
                                    <textarea name="edit_description" required><?php echo $row['event_description'] ?></textarea>
                                </div>

                                <button class="form-btn update" name="update_event">Update</button>
                                <a href="event.php" class="form-btn cancel">Cancel</a>
                            </form>
                            <?php
                        }
                    }
                    ?>
                </div>
            </div>
        </main>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <p>&copy; Copyright <span>GREEN WAVE</span> All Rights Reserved.</p>
            <p>Created by <i class="fa fa-heart"></i><span> Darshan </span></p>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="main.js"></script>
</body>
</html>
