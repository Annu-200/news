<?php 
include './common/header.php';
include './common/connection.php';

?>
     
   <!--================News Area =================-->
   <section class="blog_area single-post-area section-padding">
      <div class="container">
         <div class="row">
            
                     <?php
                       $id = $_GET["id"];
                       $sql = "SELECT * FROM post LEFT JOIN category ON post.category = category.cat_id LEFT JOIN user ON post.author = user.user_id where post.post_id = $id";
                      $query = mysqli_query($conn, $sql);
                      if(mysqli_num_rows($query)> 0){
                   while($row = mysqli_fetch_array($query)){

         
                     ?>
                 
                  <div class="col-lg-8 posts-list">
                  <h2 class="pb-3"><?php echo $row['cat_name']?></h2>
 
             
               <div class="single-post">
                  <div class="feature-img">
                     <img class="img-fluid" src="./post/upload/<?php echo $row['image']?>" alt="">
                  </div>
                  <div class="blog_details">
                     <h2><?php echo $row['post_name']?>
                     </h2>
                     <ul class="blog-info-link mt-3 mb-4">
                        <li><a href="author.php?aid=<?php?>"><i class="fa fa-user"></i> <?php echo $row['username']?></a></li>
                        <li><a href="category.php?cid=<?php echo $row['cat_id']?>"><i class="fa fa-save"></i> <?php echo $row['cat_name']?></a></li>
                        <li><a href="#"><i class="fa fa-calendar"></i><?php echo $row['date']?></a></li>
                     </ul>
                     <p class="excert">
                     <?php echo $row['description']?>
                     </p>
                     <!-- <p>
                        MCSE boot camps have its supporters and its detractors. Some people do not understand why you
                        should have to spend money on boot camp when you can get the MCSE study materials yourself at a
                        fraction of the camp price. However, who has the willpower to actually sit through a
                        self-imposed MCSE training. who has the willpower to actually
                     </p>
                     <div class="quote-wrapper">
                        <div class="quotes">
                           MCSE boot camps have its supporters and its detractors. Some people do not understand why you
                           should have to spend money on boot camp when you can get the MCSE study materials yourself at
                           a fraction of the camp price. However, who has the willpower to actually sit through a
                           self-imposed MCSE training.
                        </div>
                     </div>
                     <p>
                        MCSE boot camps have its supporters and its detractors. Some people do not understand why you
                        should have to spend money on boot camp when you can get the MCSE study materials yourself at a
                        fraction of the camp price. However, who has the willpower
                     </p>
                     <p>
                        MCSE boot camps have its supporters and its detractors. Some people do not understand why you
                        should have to spend money on boot camp when you can get the MCSE study materials yourself at a
                        fraction of the camp price. However, who has the willpower to actually sit through a
                        self-imposed MCSE training. who has the willpower to actually
                     </p> -->
                  </div>
               </div>
               <?php
                   }}
               ?>
             
         
            </div>
            <div class="col-lg-4">
               <div class="blog_right_sidebar">
                 
                  <aside class="single_sidebar_widget search_widget">
                     <form action="search.php" method="get">
                        <div class="form-group">
                           <div class="input-group mb-3">
                              <input type="text" name="search" class="form-control" placeholder='Search Keyword'
                                 onfocus="this.placeholder = ''" onblur="this.placeholder = 'Search Keyword'">
                              <div class="input-group-append">
                                 <button class="btns" name="submit" type="button"><i class="ti-search"></i></button>
                              </div>
                           </div>
                        </div>
                        <button class="button rounded-0 primary-bg text-white w-100 btn_1 boxed-btn"
                           type="submit">Search</button>
                     </form>
                  </aside>
                  <aside class="single_sidebar_widget post_category_widget">
                     <h4 class="widget_title">Category</h4>
                     <ul class="list cat-list">
                     <?php
                                $sql2 = "SELECT * FROM category";
                                $query2 = mysqli_query($conn,$sql2);
                                if(mysqli_num_rows($query2) > 0){
                                    while($row3 = mysqli_fetch_array($query2)){

                                ?>
                                <li>
                                    <a href="#" class="d-flex">
                                        <p><?php echo $row3['cat_name']?></p>
                                        <p><?php echo $row3['post']?></p>
                                    </a>
                                </li>
                          <?php  }
                                }
                                
                                ?>
                          
                     </ul>
                  </aside>
                 
                  <aside class="single_sidebar_widget tag_cloud_widget">
                     <h4 class="widget_title">Tag Clouds</h4>
                     <ul class="list">
                        <li>
                           <a href="#">project</a>
                        </li>
                        <li>
                           <a href="#">love</a>
                        </li>
                        <li>
                           <a href="#">technology</a>
                        </li>
                        <li>
                           <a href="#">travel</a>
                        </li>
                        <li>
                           <a href="#">restaurant</a>
                        </li>
                        <li>
                           <a href="#">life style</a>
                        </li>
                        <li>
                           <a href="#">design</a>
                        </li>
                        <li>
                           <a href="#">illustration</a>
                        </li>
                     </ul>
                  </aside>
                
               </div>
            </div>
         </div>
      </div>
   </section>
   <!--================ Blog Area end =================-->

   
   <?php 
include './common/footer.php';


?>

</html>