<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    
  </head>
  <body>
  <?php 
    include 'connection.php';
    
    include 'header.php';
  ?>
  <body>

  <?php 
  // include 'connection.php';
   session_start();
    if(isset($_SESSION['username'])){
       header('location:http://localhost/news/admin/login.php');
    }

  ?>
  <div class="container-scroller d-flex">
    <div class="container-fluid page-body-wrapper full-page-wrapper d-flex">
      <div class="content-wrapper d-flex align-items-center auth px-0">
        <div class="row w-100 mx-0">
          <div class="col-lg-4 mx-auto">
            <div class="auth-form-light text-left py-5 px-4 px-sm-5">
              
              <h4>NewsE-Press</h4>
              <h6 class="font-weight-light">Signing up is easy. It only takes a few steps</h6>
              <form class="pt-3" action="<?php echo $_SERVER['PHP_SELF']?>" method="post">
                <div class="form-group">
                  <input type="text" class="form-control form-control-lg" name="fname" id="exampleInputUsername1" placeholder="fname">
                </div>
                <div class="form-group">
                  <input type="email" class="form-control form-control-lg" name="email" id="exampleInputEmail1" placeholder="Email">
                </div>
                <div class="form-group">
                  <input type="text" class="form-control form-control-lg" name="username" id="exampleInputEmail1" placeholder="username">
                </div>
                <div class="form-group">
                  <select class="form-control form-control-lg" name="role" id="exampleFormControlSelect2">
                    <option value="1">Admin</option>
                    <option value="0">normal user</option>
                  </select>
                </div>
                <div class="form-group">
                  <input type="password" name="pass" class="form-control form-control-lg" id="exampleInputPassword1" placeholder="Password">
                </div>       
                <div class="mt-3">
                  <button class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn" type="submit" name="savedata">SIGN UP</button>
                </div>
                <div class="text-center mt-4 font-weight-light">
                  Already have an account? <a href="login.html" class="text-primary">Login</a>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
      <?php 
      if(isset($_POST['savedata'])){
        $fname = mysqli_real_escape_string($conn,$_POST['fname']);
        $email = mysqli_real_escape_string($conn,$_POST['email']);
        $username = mysqli_real_escape_string($conn,$_POST['username']);
        $role = mysqli_real_escape_string($conn,$_POST['role']);
        $pass =  mysqli_real_escape_string($conn,md5($_POST['pass']));
   
        $sql =  "SELECT * FROM user WHERE username ='{$username}' ";
        $query = mysqli_query($conn,$sql);
   
        if(mysqli_num_rows($query) > 0){
           echo "<p style='color=red;text-align:center;margin:0 10px;'>user already exist</p>";
        }else{
            $sql1 = "INSERT INTO  user (fname, username, password,email, role) values('{$fname}','{$username}','{$pass}','{$email}','{$role}')";
            $result = mysqli_query($conn, $sql1);
            if($result){
               echo "user add successfully";
            }else{
               echo "user add failed";
            }
        }
     }
      
      ?>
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
 

 