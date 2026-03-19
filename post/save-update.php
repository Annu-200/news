<?php

include '../admin/connection.php';

if (empty ($_FILES['newImage']['name'])) {
  $file_name = $_POST['oldImage'];

} else {
  $error = array();

  $file_name = $_FILES['newImage']['name'];
  $file_size = $_FILES['newImage']['size'];
  $file_type = $_FILES['newImage']['type'];
  $file_tmp = $_FILES['newImage']['tmp_name'];
  $file_explode = explode(".", $file_name);
  $file_ext = end($file_explode);
  $extension = ["jpeg", "jpg", "png"];
}

if (empty ($error) == true) {
  move_uploaded_file($file_tmp, "upload/" . $file_name);
} else {
  print_r($error);

}

$title = mysqli_real_escape_string($conn, $_POST["title"]);
$description = mysqli_real_escape_string($conn, $_POST["disc"]);
$category = mysqli_real_escape_string($conn, $_POST["category"]);
$post_id = mysqli_real_escape_string($conn, $_POST["post_id"]);
$old_cat = mysqli_real_escape_string($conn, $_POST["old_cat"]);

$sql = "UPDATE `post`
        SET `post_name` = '{$title}',
            `description` = '{$description}',
            `category` = '{$category}',
            `image` = '{$file_name}'
        WHERE `post_id` = '{$post_id}';";

if($old_cat != $category){
    $sql .= " UPDATE `category` SET `post` = `post` - 1 WHERE `cat_id` = '{$old_cat}';";
    $sql .= " UPDATE `category` SET `post` = `post` + 1 WHERE `cat_id` = '{$category}';";
}

$query = mysqli_multi_query($conn, $sql);

if ($query) {
  echo "post updated successfully";
} else {

  echo "updated failed";
}
//   if (mysqli_multi_query($conn, $sql)) {
//     echo "Queries executed successfully.";
//     // Process all results. Necessary to move to the next SQL query if more than one.
//     do {
//         if ($result = mysqli_store_result($conn)) {
//             mysqli_free_result($result);
//         }
//     } while (mysqli_next_result($conn));
// } else {
//     echo "Error: " . mysqli_error($conn);
// }

?>