<?php 

include "../admin/connection.php";
if(isset($_FILES['fileupload'])){
    $error = array();

    $file_name = $_FILES['fileupload']['name'];
    $file_size = $_FILES['fileupload']['size'];
    $file_type = $_FILES['fileupload']['type'];
    $file_tmp = $_FILES['fileupload']['tmp_name'];
    $file_explode = explode(".", $file_name);
    $file_ext = end( $file_explode);
    $extension = ["jpeg","jpg","png"];
}

if(in_array($file_ext,$extension) === false){
    $error[] = 'please enter valid extension like jpeg , jpg ,png';
}
if($file_size > 6172480 ){
    $error[] = "file size must be at least = 2MB";
}
if(empty($error) == true){
    move_uploaded_file($file_tmp, "upload/".$file_name);
}else{
    print_r($error);
    die();
}
session_start();
$title = mysqli_real_escape_string($conn,$_POST['title']);
$disc = mysqli_real_escape_string($conn,$_POST['disc']);
$date = date("Y/m/d");
$author = $_SESSION['user_id'];
$category = mysqli_real_escape_string($conn, $_POST['category']);

$sql = "INSERT INTO `post`(`post_name`, `description`, `date`, `author`, `category`, `image`) VALUES ('{$title}','{$disc}','{$date}','{$author}','{$category}','{$file_name}');";
$sql .= "UPDATE category set post = post + 1 where cat_id = {$category}";
$query= mysqli_multi_query($conn,$sql);
if($query){
    echo "Post created successfully";
    header("location: http://localhost/news/post/post.php");
}else{
    echo "<div class='alert alert-danger>POST not add succesfully </div>";
}

?>