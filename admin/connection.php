<?php 

$conn = mysqli_connect('localhost','root','','news', 3306);
if($conn){
    // echo "connection established";
}else{
    echo "connection failed";
}

?>