
<?php
include '../admin/header.php';


ob_start();
if($_SESSION['user_role'] == 0){
  include '../admin/connection.php';
  $id = $_GET['id'];
  $sql1 = "SELECT author FROM post WHERE post_id = '$id'";
  $query1 = mysqli_query($conn,$sql1); 
  $row3  = mysqli_fetch_assoc($query1);
   
  if($row3['author'] != $_SESSION['user_id']){
 echo "success";
    header("Location:  http://localhost/news/post/post.php");
    exit();
  }else{
    echo "error";
  }
}
ob_end_flush();



?>


<?php
include '../admin/sidebar.php';
include '../admin/topbar.php';
?>


<div class="col-12 grid-margin stretch-card pt-3">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">ADD POST</h4>
 <?php 
 include '../admin/connection.php';
    $id = $_GET['id'];
    $sql = "SELECT * FROM post LEFT JOIN category ON post.category = category.cat_id LEFT JOIN user ON post.author = user.user_id where post.post_id = {$id}";
   $query = mysqli_query($conn, $sql);
   if(mysqli_num_rows($query) > 0) {
     while($row = mysqli_fetch_array($query)){


 
 ?>
      <form class="forms-sample" action="save-update.php" method="post" enctype="multipart/form-data">
        <div class="form-group">
          <label for="exampleInputName1">Title</label>
          <input type="text" class="form-control" name="title" value="<?php echo $row['post_name'];?>" id="exampleInputName1" placeholder="title">
          <input type="text" class="form-control" name="post_id" value="<?php echo $row['post_id'];?>" id="exampleInputName1" placeholder="title" hidden>

        </div>
        <div class="form-group">
          <label for="exampleTextarea1">Discription</label>
          <textarea class="form-control" name="disc"   id="exampleTextarea1" rows="4"><?php echo $row['description']?></textarea>
        </div>
        
        <div class="form-group">

          <label for="exampleSelectGender">Category</label>
          <select  name="category"  class="form-control" id="exampleSelectGender">
            <option value="<?php echo $row['cat_id'];?>" ><?php echo $row['cat_name'];?></option>
            <?php
            include "../admin/connection.php";
            $sql2 = " SELECT * FROM  category";
            $query1 = mysqli_query($conn, $sql2);
            if (mysqli_num_rows($query1) > 0) {
              while ($row2 = mysqli_fetch_array($query1)) {
                if($row['category'] == $row2['cat_id'] ){
                  $selected = "selected";
                }else{
                  $selected = " ";
                }
                echo "<option {$selected} value={$row2['cat_id']}>{$row2['cat_name']}</option>";
              }
            }
            ?>
          </select>
        <input type="hidden" name="old_cat" value="<?php echo $row['category']?>">
        </div>
        <div class="form-group">
          <label>Image Upload</label>
          <div class="input-group col-xs-12">
            <input type="file" name="newImage" class="form-control file-upload-info"  placeholder="Upload Image">
          </div>
          <img style="border-radius:10px" height="150" width="200" src="upload/<?php echo $row['image'];?>">
         <input type="hidden" name="oldImage" value="<?php echo $row['image'];?>">
        </div>
        <button type="submit" class="btn btn-primary mr-2">Update</button>
        <button class="btn btn-light">Cancel</button>
  <?php  }
   }
   ?>
      </form>
    </div>

  </div>
</div>
<?php include '../admin/footer.php'; ?>