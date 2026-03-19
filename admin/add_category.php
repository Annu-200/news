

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
<?php include 'header.php';   ?>
    <?php include 'sidebar.php'; ?>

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
                                include 'connection.php';
                                if (isset($_POST['submit'])) {

                                    $cat = $_POST['cat_name'];
                                    $sql1 = "select * from category where cat_name = '{$cat}'";
                                    $query1 = mysqli_query($conn, $sql1);

                                    if (mysqli_num_rows($query1) > 0) {
                                        echo "category already exists";
                                    }else{

                                        $sql = "insert into category (cat_name) values('$cat')";        
                                        $query = mysqli_query($conn, $sql);
                                        if ($query) {
                                            echo "Category add successfully";
                                        } else {
                                            echo "Category add failed";
                                        }
                                    }


                                }
                                ?>
                                <form class="forms-sample" action="<?php echo $_SERVER['PHP_SELF'] ?>" method='post'>
                                    <div class="form-group">
                                        <label for="exampleInputUsername1">Add Category</label>
                                        <input type="text" name="cat_name" class="form-control"
                                            id="exampleInputUsername1" placeholder="category">
                                    </div>
                                    <button type="submit" name="submit" class="btn btn-primary mr-2">Submit</button>
                                    <button class="btn btn-light">Cancel</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <?php include 'footer.php'; ?>