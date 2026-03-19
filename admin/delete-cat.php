<?php 
session_start();
if($_SESSION['user_role'] == 0){
    
    header('location:http://localhost/allannuproject/news/post/index.php');
  }
$id = $_GET['id'];
$sql = "Delete from category where cat_id = '$id'";
$query = mysqli_query($conn, $sql);
if($query){
    echo "category deleted successfully";
}else{
    echo "not delete";
}
?>