<?php 
session_start();
if($_SESSION['user_role'] == 0){
    
    header('location:http://localhost/allannuproject/news/post/index.php');
  }

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .container {
            width: 100%;
            height: 100%;
        }
    </style>
</head>

<body>
    <?php include 'sidebar.php'; ?>

    <?php include 'header.php'; ?>
    <?php include 'topbar.php'; ?>
    <div class="container w-100">
        <h1 class="text-center pt-3">Add category</h1>
        <div class="main-panel">
            <div class="content-wrapper">
                <div class="row">
                    <div class="col-md-12 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Category form</h4>
                                <?php
                                  $id = $_GET['id'];
                                include 'connection.php';
                                ?>
                                <?php 
                                $sql = "select * from category where cat_id= $id ";
                                $query = mysqli_query($conn,$sql);
                                if(mysqli_num_rows($query) > 0){
                                    while($row = mysqli_fetch_array($query)){
                                ?>
                                <form class="forms-sample" action="update-cat-data.php" method='post'>
                                    <div class="form-group">
                                        <label for="exampleInputUsername1">Add Category</label>
                                        <input type="text" name="cat_name" class="form-control"
                                            value="<?php echo $row['cat_name'] ?>" id="exampleInputUsername1"
                                            placeholder="category">
                                            <input type="hidden" name="cat_id" class="form-control"
                                            id="exampleInputUsername1" placeholder="category"  value="<?php echo $row['cat_id'] ?>">
                                    </div>
                                    <button type="submit" name="update" class="btn btn-primary mr-2">Update</button>
                                    <button class="btn btn-light">Cancel</button>
                                </form>
                                <?php 
                                      }
                                    }?>
                            </div>
                           
                        </div>
                    </div>
                </div>
                <?php include 'footer.php'; ?>