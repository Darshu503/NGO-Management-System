<?php 
    @include '../login/config.php';

    session_start();

    // volunteer update

    if(isset($_POST['request'])){

        $id = $_POST['edit_id'];
        $name = $_POST['edit_name'];
        $email = $_POST['edit_email'];
        $mobile = $_POST['edit_mobile'];
        $bod = $_POST['edit_bod'];
        $gender = $_POST['edit_gender'];
        $address = $_POST['edit_address'];
      
          $conn = mysqli_connect('localhost','root','','admin');
      
          $update = "UPDATE volunteer_mst SET vname='$name', email='$email', mobile='$mobile', bod='$bod', gender='$gender', address='$address' WHERE v_id='$id'";
          $res = mysqli_query($conn, $update);
      
         if ($res) {
            $_SESSION['success'] = "Your Data is Updated Succesfully";
            header("location: volunteer.php");
          }
          else {
            $_SESSION['success'] = "Your Data is Not Updated Succesfully";
            header("location: volunteer.php");
          }
      
      }
      else {
        header("location: volunteer.php");
      }


    // delet volunteer

    if (isset($_POST['vdelete'])) {
        
        $id = $_POST['del_id'];

        $query = "DELETE FROM volunteer_mst WHERE v_id='$id'";
        $res = mysqli_query($conn,$query);  

        if ($res) {
            $_SESSION['success'] = "Your Data is Deleted Succesfully";
            header('Location: volunteer.php');
        }
        else {
            $_SESSION['status'] = "Your Data is Not Deleted Succesfully";
            header('Location: volunteer.php');
        }
    }
    
?>