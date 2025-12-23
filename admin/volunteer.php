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
            <div class="profile">
                <div class="pro-top">
                    <h2 class="pro-title">Volunteer Profile</h2>
                    <a href="volunteer_register.php" class="btn">Add New Volunteer</a>
                </div>

                <?php 
                    if (isset($_SESSION['success']) && $_SESSION['success'] !="") {
                        echo '<h3 class"info">'. $_SESSION['success'] .'</h3>';
                        unset($_SESSION['success']);
                    }
                    if (isset($_SESSION['status']) && $_SESSION['status'] !="") {
                        echo '<h3 class"info">'. $_SESSION['status'] .'</h3>';
                        unset($_SESSION['status']);
                    }
                ?>

                <div class="pro-table">
                    <?php
                        @include 'config.php';

                        $query = "SELECT * FROM Volunteer_mst";
                        $run = mysqli_query($conn, $query);
                    ?>
                    <table>
                        <tr>
                            <th>Id</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Mobile No.</th>
                            <th>Birth Date</th>
                            <th>Gender</th>
                            <th>Address</th>
                        </tr>
                        <?php
                            if (mysqli_num_rows($run) >0) {
                                while ($row = mysqli_fetch_assoc($run)) 
                                {
                                    ?>
                                    <tr>
                                        <td><?php echo $row['v_id']; ?></td>
                                        <td><?php echo $row['vname']; ?></td>
                                        <td><?php echo $row['email']; ?></td>
                                        <td><?php echo $row['mobile']; ?></td>
                                        <td><?php echo $row['bod']; ?></td>
                                        <td><?php echo $row['gender']; ?></td>
                                        <td><?php echo $row['address']; ?></td>
                                        <td>
                                            <form action="volunteer_edit.php" method="post">
                                                <input type="hidden" name="edit_id" value="<?php echo $row['v_id']; ?>">
                                                <input type="submit" name="edit_btn" value="Edit" class="btn btn-edit">
                                            </form>
                                        </td>
                                        <td>
                                        <form action="vcode.php" method="post">
                                            <input type="hidden" name="del_id" value=" <?php echo $row['v_id']; ?>">
                                            <input type="submit" name="vdelete" value="Delete" class=" btn btn-delete">
                                        </form>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            }
                            else {
                                echo "No Records Found";
                            }
                        ?>
                        
                    </table>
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