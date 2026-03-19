<?php 
session_start();
if($_SESSION['user_role'] == 0){
    
    header('location:http://localhost/allannuproject/news/post/index.php');
  }
include 'connection.php';
    $cat_id = $_POST['cat_id'];
    $cat_name = $_POST['cat_name'];
    $sql = "UPDATE `category` SET `cat_name`='$cat_name' WHERE `cat_id` = $cat_id";
    $query = mysqli_query($conn, $sql);
    if ($query) {
        echo "category updated successfully";
    } else {
        echo "category not updated successfully";
    }
?>