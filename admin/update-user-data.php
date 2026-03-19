<?php
include 'connection.php';
session_start();
if($_SESSION['user_role'] == 0){
    
    header('location:http://localhost/allannuproject/news/post/index.php');
  }
$user_id = mysqli_real_escape_string($conn, $_POST['user_id']);
$fname = mysqli_real_escape_string($conn, $_POST['fname']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$username = mysqli_real_escape_string($conn, $_POST['username']);
$role = mysqli_real_escape_string($conn, $_POST['role']);
$pass = mysqli_real_escape_string($conn, md5($_POST['pass']));
    $sql = "UPDATE `user` SET `fname`='$fname',`username`='$username',`email`='$email',`password`='$pass',`role`='$role' WHERE `user_id`='$user_id'";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        echo "user update successfully";
        header("location: http://localhost/allannuproject/news/admin/index.php");
    } else {
        echo "user update failed";
    }


?>