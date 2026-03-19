<?php
include '../admin/connection.php';

$id = $_GET['id'];
$cat_id = $_GET['cat_id'];
$sql1 = "SELECT * FROM post WHERE post_id = $id";
$result = mysqli_query($conn, $sql1);
$row = mysqli_fetch_assoc($result);

unlink("upload/".$row['image']);

$sql = "DELETE FROM post WHERE post_id = {$id};";
$sql .= "UPDATE category set post = post- 1 WHERE cat_id ={$cat_id}";
$query = mysqli_multi_query($conn, $sql);
if ($query) {
    echo "POST deleted successfully";
    header("location:http://localhost/news/post/post.php");
} else {
    echo "Failed to delete";
}



?>