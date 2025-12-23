<?php 
@include '../login/config.php';
session_start();

$conn = mysqli_connect('localhost', 'root', '', 'admin');
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Event Update
if (isset($_POST['update_event'])) {
    $id = mysqli_real_escape_string($conn, $_POST['edit_id']);
    $title = mysqli_real_escape_string($conn, $_POST['edit_title']);
    $name = mysqli_real_escape_string($conn, $_POST['edit_name']);
    $date = mysqli_real_escape_string($conn, $_POST['edit_date']);
    $location = mysqli_real_escape_string($conn, $_POST['edit_location']);
    $description = mysqli_real_escape_string($conn, $_POST['edit_description']);

    $update = "UPDATE event_mst 
               SET event_title='$title', event_name='$name', event_date='$date', 
                   event_location='$location', event_description='$description' 
               WHERE event_id='$id'";
    $res = mysqli_query($conn, $update);

    if ($res) {
        $_SESSION['success'] = "Event '$title' Updated Successfully!";
    } else {
        $_SESSION['status'] = "Event Update Failed: " . mysqli_error($conn);
    }
    header("location: event.php");
    exit();
}

// Delete Event
if (isset($_POST['delete_event'])) {
    $id = mysqli_real_escape_string($conn, $_POST['del_id']);

    // Fetch event title safely
    $query = "SELECT event_title FROM event_mst WHERE event_id='$id'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $event = mysqli_fetch_assoc($result);
        $event_title = $event['event_title'];

        // Delete the event
        $deleteQuery = "DELETE FROM event_mst WHERE event_id='$id'";
        $res = mysqli_query($conn, $deleteQuery);

        if ($res) {
            $_SESSION['success'] = "Event '$event_title' Deleted Successfully!";
        } else {
            $_SESSION['status'] = "Event Deletion Failed: " . mysqli_error($conn);
        }
    } else {
        $_SESSION['status'] = "Event Not Found!";
    }

    header('Location: event.php');
    exit();
}

?>

<!-- Cancel Button (Redirects to event.php) -->
<button class="form-btn cancel" type="button" onclick="window.location.href='event.php';">Cancel</button>
