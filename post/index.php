<?php
include '../admin/header.php';
include '../admin/sidebar.php';
include '../admin/topbar.php';

 $_SESSION['user_id'];
?>

<div class="col-12 grid-margin stretch-card pt-3">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">ADD POST</h4>

      <form class="forms-sample" action="save.php" method="post" enctype="multipart/form-data">
        <div class="form-group">
          <label for="exampleInputName1">Title</label>
          <input type="text" class="form-control" name="title" id="exampleInputName1" placeholder="title">
        </div>
        <div class="form-group">
          <label for="exampleTextarea1">Discription</label>
          <textarea class="form-control" name="disc" id="exampleTextarea1" rows="4"></textarea>
        </div>
        <div class="form-group">
          <label for="exampleSelectGender">Category</label>
          <select  name="category" class="form-control" id="exampleSelectGender">
            <option disable >select category</option>
            <?php
            include "../admin/connection.php";
            $sql = " SELECT * FROM  category";
            $query = mysqli_query($conn, $sql);
            if (mysqli_num_rows($query) > 0) {
              while ($row = mysqli_fetch_array($query)) {
                echo "<option value={$row['cat_id']}>{$row['cat_name']}</option>";
              }
            }
            ?>
          </select>

        </div>
        <div class="form-group">
          <label>Image Upload</label>
          <div class="input-group col-xs-12">
            <input type="file" name="fileupload" class="form-control file-upload-info"  placeholder="Upload Image">
          </div>
        </div>
        <button type="submit"  class="btn btn-primary mr-2">Update</button>
        <button class="btn btn-light">Cancel</button>
      </form>
    </div>

  </div>
</div>
<?php include '../admin/footer.php'; ?>