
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

</head>

<body>
    <?php include 'header.php'; ?>

    <body>

        <?php
        include 'connection.php';


        ?>
        <div class="container-scroller d-flex">
            <div class="container-fluid page-body-wrapper full-page-wrapper d-flex">
                <div class="content-wrapper d-flex align-items-center auth px-0">
                    <div class="row w-100 mx-0">
                        <div class="col-lg-4 mx-auto">
                            <div class="auth-form-light text-left py-5 px-4 px-sm-5">
                                        <h4>NewsE-Press</h4>
                                        <h6 class="font-weight-light">Signing up is easy. It only takes a few steps</h6>
                                        <?php
                                        $user_id = $_GET['id']; 
                                        $sql1 = "SELECT * FROM `user` where user_id = $user_id ";
                                        $query1 = mysqli_query($conn,$sql1);
                                        if (mysqli_num_rows($query1) > 0) {
                                            while ($row = mysqli_fetch_assoc($query1)) {
                                                ?>
                                        <form class="pt-3" action="update-user-data.php" method="post">
                                            <div class="form-group">
                                                <input type="text" class="form-control form-control-lg"
                                                value="<?php echo $row['user_id'] ?>" name="user_id" id="exampleInputUsername1"
                                                placeholder="fname">
                                                
                                                <input type="text" class="form-control form-control-lg" name="fname"
                                                    value="<?php echo $row['fname'] ?>" id="exampleInputUsername1"
                                                    placeholder="fname">
                                            </div>
                                            <div class="form-group">
                                                <input type="email" class="form-control form-control-lg" name="email"
                                                    value="<?php echo $row['email'] ?>" id="exampleInputEmail1"
                                                    placeholder="Email">
                                            </div>
                                            <div class="form-group">
                                                <input type="text" class="form-control form-control-lg" name="username"
                                                    value="<?php echo $row['username'] ?>" id="exampleInputUsername"
                                                    placeholder="username">
                                            </div>
                                            <div class="form-group">
                                                <select class="form-control form-control-lg" name="role"
                                                    value="<?php echo $row['role']?>" id="exampleFormControlSelect2">
                                                    <?php
                                                    if ($row['role'] == 1) {
                                                        echo " <option value='1' selected>Admin</option>
                                                            <option value='0'>normal user</option>";
                                                    } else {
                                                        echo "<option value='1'>Admin</option>
                                                            <option value='0' selected >normal user</option>";
                                                    }
                                                   ?>

                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <input type="password" value="<?php echo $row['password'] ?>" name="pass"
                                                    class="form-control form-control-lg" id="exampleInputPassword1"
                                                    placeholder="Password">
                                            </div>
                                            <div class="mt-3">
                                                <button
                                                    class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn"
                                                    type="submit" name="savedata">Update</button>
                                            </div>
                                          
                                            <div class="text-center mt-4 font-weight-light">
                                                Already have an account? <a href="login.html" class="text-primary">Login</a>
                                            </div>
                                            <?php }   } ?>
                                        </form>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                     
              
                <!-- content-wrapper ends -->
            </div>
            <!-- page-body-wrapper ends -->
        </div>

        <!-- container-scroller -->
        <!-- base:js -->
        <script src="../../vendors/js/vendor.bundle.base.js"></script>
        <!-- endinject -->
        <!-- inject:js -->
        <script src="../../js/off-canvas.js"></script>
        <script src="../../js/hoverable-collapse.js"></script>
        <script src="../../js/template.js"></script>
        <!-- endinject -->
    </body>

</html>