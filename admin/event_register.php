<?php
session_start();
$conn = mysqli_connect('localhost', 'root', '', 'admin');

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

if (isset($_POST['e_register'])) {
    $event_title = mysqli_real_escape_string($conn, $_POST['event_title']);
    $event_name = mysqli_real_escape_string($conn, $_POST['event_name']);
    $event_date = $_POST['event_date'];
    $event_time = $_POST['event_time'];
    $event_location = mysqli_real_escape_string($conn, $_POST['event_location']);
    $event_description = mysqli_real_escape_string($conn, $_POST['event_description']);
    $event_code = substr(md5(time()), 0, 10); // Unique event code
    $error = [];

    // Image Upload
    if (isset($_FILES['event_image']) && $_FILES['event_image']['error'] == 0) {
        $image_name = $_FILES['event_image']['name'];
        $image_tmp = $_FILES['event_image']['tmp_name'];
        $image_size = $_FILES['event_image']['size'];
        $image_ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png'];

        if (!in_array($image_ext, $allowed_extensions)) {
            $error[] = "Only JPG, JPEG, and PNG formats are allowed.";
        }

        if ($image_size > 2 * 1024 * 1024) {
            $error[] = "Image size should not exceed 2MB.";
        }

        if (empty($error)) {
            $new_image_name = uniqid("event_", true) . '.' . $image_ext;
            $target_directory = "../user/img/";
            $image_path = $target_directory . $new_image_name;

            if (move_uploaded_file($image_tmp, $image_path)) {
                $event_image = "img/" . $new_image_name; // Path stored in DB (relative to /user/)
            } else {
                $error[] = "Failed to upload image.";
                $event_image = "";
            }
        } else {
            $event_image = "";
        }
    } else {
        $event_image = "";
    }

    // Insert into DB if no errors
    if (empty($error)) {
        $insert = "INSERT INTO event_mst (event_title, event_name, event_date, event_time, event_location, event_description, event_image, event_code)
                   VALUES ('$event_title', '$event_name', '$event_date', '$event_time', '$event_location', '$event_description', '$event_image', '$event_code')";

        if (mysqli_query($conn, $insert)) {
            $_SESSION['success'] = "Event '$event_title' registered successfully!";
            header('Location: event.php');
            exit();
        } else {
            $_SESSION['status'] = "Event registration failed: " . mysqli_error($conn);
            header('Location: event_register.php');
            exit();
        }
    } else {
        $_SESSION['status'] = implode("<br>", $error);
        header('Location: event_register.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Register Event</title>
   <link rel="stylesheet" href="../login/css/style.css">
</head>
<body>

<div class="form-container">
   <form action="" method="post" enctype="multipart/form-data">
      <h3>Register Event</h3>

      <?php
      if (isset($_SESSION['status'])) {
          echo '<span class="error-msg">' . $_SESSION['status'] . '</span>';
          unset($_SESSION['status']);
      } elseif (isset($_SESSION['success'])) {
          echo '<span class="success-msg">' . $_SESSION['success'] . '</span>';
          unset($_SESSION['success']);
      }
      ?>

      <input type="text" name="event_title" placeholder="Enter Event Title" required>
      <input type="text" name="event_name" placeholder="Enter Event Name" required>
      <input type="date" name="event_date" required>
      <input type="time" name="event_time" required>
      <input type="text" name="event_location" placeholder="Enter Event Location" required>
      <textarea rows="5" name="event_description" placeholder="Enter Event Description" required></textarea>
      <input type="file" name="event_image" accept=".jpg, .jpeg, .png" required>
      <input type="submit" name="e_register" value="Register Event" class="form-btn">
   </form>
</div>

</body>
</html>
