<?php 
session_start();

if(isset($_SESSION['username'])){
  header('location:http://localhost/news/admin/index.php');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Spica Admin</title>
  <!-- base:css -->
  <link rel="stylesheet" href="../../vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="../../vendors/css/vendor.bundle.base.css">
  <!-- endinject -->
  <!-- plugin css for this page -->
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="./../css/style.css">
  <!-- endinject -->
  <link rel="shortcut icon" href="../../images/favicon.png" />
</head>

<body>
  <div class="container-scroller d-flex">
    <div class="container-fluid page-body-wrapper full-page-wrapper d-flex">
      <div class="content-wrapper d-flex align-items-center auth px-0">
        <div class="row w-100 mx-0">
          <div class="col-lg-4 mx-auto">
            <div class="auth-form-light text-left py-5 px-4 px-sm-5">
              <div class="brand-logo">
                <h1 class="text-center text-decoration-underline">NewsE-Press</h1>
              </div>
              <h4 class="text-center">Hello! Admin</h4>

              <h6 class="font-weight-light text-center">LOgin in to continue.</h6>
              <form class="pt-3" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                <div class="form-group">
                  <input type="username" name="username" class="form-control form-control-lg" id="exampleInputEmail1"
                    placeholder="Username">
                </div>
                <div class="form-group">
                  <input type="password" name="password" class="form-control form-control-lg" id="exampleInputPassword1"
                    placeholder="Password">
                </div>
                <div class="mt-3">
                  <button type="submit" name="login"
                    class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn">LOGIN IN</button>
                </div>
                <div class="my-2 d-flex justify-content-between align-items-center">
                </div>
              </form>
              <?php
               include 'connection.php';
               if(isset($_POST['login'])){
                $username = mysqli_escape_string($conn,$_POST['username']);
                $pass = md5($_POST['password']);
                $sql = "SELECT `user_id`, `username`,`role` FROM `user` WHERE `username`='$username' AND  `password` ='$pass'" ;
              
                $query =mysqli_query($conn,$sql);
                if(mysqli_num_rows($query) > 0){
                  while($row = mysqli_fetch_assoc($query)){
                        session_start();
                        $_SESSION['username'] = $row['username'];
                        $_SESSION['user_id'] = $row['user_id'];
                        $_SESSION['user_role'] = $row['role'];
                       header('location: http://localhost/news/admin/index.php');
                  }
                }else{
                  echo "<div class='alert alert-danger'>user name and password not match </div>";
                }

               }
              ?>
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