<?php 
    @include '../login/config.php';

    session_start();
    // update admin
    
    if (isset($_POST["a_update"])) {

        // create variable
        $id = $_POST['edit_id'];
        $name = $_POST['edit_name'];
        $email = $_POST['edit_email'];
        $mobile = $_POST['edit_mobile'];
        $password = $_POST['edit_password'];

        // create a query
        $query = "UPDATE admin_mst SET name='$name', email='$email', mobile='$mobile', pwd='$password' WHERE id='$id'";

        // run a query 
        $run = mysqli_query($conn,$query);

        // check data inserted or not
        if ($run) {
            $_SESSION['success'] = "Your Data is Updated Succesfully";
            header("location: profile.php");
        }
        else {
            $_SESSION['status'] = "Your Data is Not Updated Succesfully";
            header('Location: profile.php');
        }
    }
    else{
        header("Location: profile.php");
    }

    // Delete profile

    if (isset($_POST['a_delete'])) {
        
        $id = $_POST['del_id'];

        $query = "DELETE FROM admin_mst WHERE id='$id'";
        $res = mysqli_query($conn,$query);  

        if ($res) {
            $_SESSION['success'] = "Your Data is Deleted Succesfully";
            header('Location: profile.php');
        }
        else {
            $_SESSION['status'] = "Your Data is Not Deleted Succesfully";
            header('Location: profile.php');
        }
    }



    // Delete contact

    if (isset($_POST['c_delete'])) {
        
        $id = $_POST['del_id'];

        $query = "DELETE FROM contact_mst WHERE c_id='$id'";
        $res = mysqli_query($conn,$query);  

        if ($res) {
            $_SESSION['success'] = "Your Data is Deleted Succesfully";
            header('location: contact.php');
        }
        else {
            $_SESSION['status'] = "Your Data is Not Deleted Succesfully";
            header('location: contact.php');
        }
    }
    
?>