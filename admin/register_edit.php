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
                        <img src="../admin/Images/logo.jpeg" alt="">
                        <h3>GREEN WAVE</h3>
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
                        <span class="nav-item">volunteer</span>
                    </a></li>
                    <li><a href="contact.php">
                    <i class="fa fa-comments"></i>
                        <span class="nav-item">Messages</span>
                    </a></li>
                    <li><a href="donation.php">
                        <i class="fa fa-inr"></i>
                        <span class="nav-item">Donation</span>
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
                    <h2 class="pro-title">Edit Admin Profile</h2>
                </div>
                <div class="form-container">
                    <?php
                        if ($_POST['edit_id']) {
                            $id = $_POST['edit_id'];
                            
                            $query = "SELECT * FROM admin_mst WHERE id='$id' ";
                            $run = mysqli_query($conn, $query);

                            foreach($run as $row)
                            {
                                ?>
                                    <form action="code.php" method="post">  
                                        <div class="form-group">
                                            <input type="hidden" name="edit_id" value="<?php echo $row['id'] ?>" required placeholder="your id">
                                        </div>
                                        <div class="form-group">
                                            <label>Name:</label>
                                            <input type="text" name="edit_name" value="<?php echo $row['name'] ?>" required placeholder="your name">
                                        </div>
                                        <div class="form-group">
                                            <label>Email:</label>
                                            <input type="email" name="edit_email" value="<?php echo $row['email'] ?>" required placeholder="your email">
                                        </div>
                                        <div class="form-group">
                                            <label>Mobile No:</label>
                                            <input type="number" name="edit_mobile" value="<?php echo $row['mobile'] ?>" required placeholder="your phone number">
                                        </div>
                                        <div class="form-group">
                                            <label>Password:</label>
                                            <input type="text" name="edit_password" value="<?php echo $row['pwd'] ?>" required placeholder="your password">
                                        </div>
                                            <button class="form-btn update" name="a_update">Update</button>
                                            <button class="form-btn cancel" name="cancel">Cancel</button>
                                     </form>
                                <?php
                            }
                        }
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