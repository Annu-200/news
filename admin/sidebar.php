<body>
    <div class="container-scroller d-flex">
      <!-- partial:./partials/_sidebar.html -->
      <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
          <li class="nav-item sidebar-category">
            <p>Navigation</p>
            <span></span>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="index.html">
              <i class="mdi mdi-view-quilt menu-icon"></i>
              <span class="menu-title">Dashboard</span>
              <div class="badge badge-info badge-pill">2</div>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#post" aria-expanded="false" aria-controls="auth">
              <i class="mdi mdi-account menu-icon"></i>
              <span class="menu-title">Post</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="post">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="../post/index.php">Add post</a></li>
                <li class="nav-item"> <a class="nav-link" href="../post/post.php">View post </a></li>
              </ul>
            </div>
          </li>

         <?php 
         
        if($_SESSION['user_role'] == 1){
         
         ?>
       
          <li class="nav-item sidebar-category">
            <p>Pages</p>
            <span></span>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#auth" aria-expanded="false" aria-controls="auth">
              <i class="mdi mdi-account menu-icon"></i>
              <span class="menu-title">User Pages</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="auth">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="index.php">user Login </a></li>
                <li class="nav-item"> <a class="nav-link" href="../post/index.php"> Add Post </a></li>
                <li class="nav-item"> <a class="nav-link" href="../post/post.php"> view Post </a></li>
                <li class="nav-item"> <a class="nav-link" href="pages/samples/register-2.html"> userRegister  </a></li>
                <!-- <li class="nav-item"> <a class="nav-link" href="pages/samples/lock-screen.html"> Lockscreen </a></li> -->
              </ul>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#cat" aria-expanded="false" aria-controls="auth">
              <i class="mdi mdi-account menu-icon"></i>
              <span class="menu-title">Category</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="cat">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="add_category.php">Add category</a></li>
                <li class="nav-item"> <a class="nav-link" href="category.php">View category </a></li>
              </ul>
            </div>
          </li>
          <?php }?>
        
          <li class="nav-item sidebar-category">
            <p>Apps</p>
            <span></span>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="docs/documentation.html">
              <i class="mdi mdi-file-document-box-outline menu-icon"></i>
              <span class="menu-title">Documentation</span>
            </a>
          </li>
         
        </ul>
      </nav>