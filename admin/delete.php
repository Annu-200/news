<?php 
include 'connection.php';

session_start();
if($_SESSION['user_role'] == 0){
    
    header('location:http://localhost/allannuproject/news/post/index.php');
  }
$id = $_GET['id'];
$sql = "delete from user where user_id = $id ";
$query = mysqli_query($conn, $sql);
if($query){
    echo "Deleted successfully";
}else{
    echo " not deleted";
}
?>