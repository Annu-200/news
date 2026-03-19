<?php 
include './common/header.php';
include './common/connection.php';

?>
    
<div class="container">
    <div class="row">
        <div class="col-md-12 pt-5">
            <h2>Latest News</h2>
            <div class="trending-animated pt-5">
                    <ul id="js-news" class="js-hidden">
                      <?php  $sql3 ="Select * from post";
                             $q = mysqli_query($conn ,$sql3);
                             if(mysqli_num_rows($q) > 0) {
                                while($row = mysqli_fetch_assoc($q)) {
                             
                      ?>
                      <li class="news-item">
                        <?php echo $row['post_name']?>
                      </li>
                      <?php }} ?>
                    </ul>
                  </div>
        </div>
    </div>
</div>

    <!--================News Area =================-->

    <section class="blog_area section-padding">
        <div class="container">
            <div class="row">
             
                <div class="col-lg-8 mb-5 mb-lg-0">
                    <div class="blog_left_sidebar">
                        <?php
                         if (isset($_GET['page'])) {
                            $page = $_GET['page'];
                        } else {
                            $page = 1;
                        }
                        $limit = 3;
                        $offset = ($page - 1) * $limit; 
                        $sql = "SELECT * FROM post LEFT JOIN category ON post.category = category.cat_id LEFT JOIN user ON post.author = user.user_id ORDER BY post.post_id DESC LIMIT {$offset},{$limit}";
                            $query = mysqli_query($conn, $sql);
                            if(mysqli_num_rows($query)> 0){
                                while($row = mysqli_fetch_array($query)){
                        
                            
                            ?>
                        <article class="blog_item">
                            <div class="blog_item_img">
                                <img class="card-img rounded-0" src="./post/upload/<?php echo $row['image']?>" alt="">
                                <a href="single.php?id=<?php echo $row['post_id']?>" class="blog_item_date">
                                    <h3><?php echo $row['cat_name']?></h3>
                                   
                                </a>
                            </div>

                            <div class="blog_details">
                                <a class="d-inline-block" href="single.php?id=<?php echo $row['post_id']?>">
                                    <h2><?php echo $row['post_name']?></h2>
                                </a>
                                <p><?php echo substr($row['description'], 0,120). "...";?></p>
                                <ul class="blog-info-link">
                                    <li><a href="single.php?id=<?php echo $row['post_id']?>"><i class="fa fa-user"></i> <?php echo $row['username']?></a></li>
                                    <li><a href="single.php?id=<?php echo $row['post_id']?>"><i class="fa fa-calendar"></i> <?php echo $row['date']?></a></li>
                                </ul>
                            </div>
                        </article>
                        <?php 
                        }  }?>


                                <?php
                                $sql1 = "select * from post";
                                $result = mysqli_query($conn, $sql1);
                                    
                                // $limit = 3;
                                
                                if (mysqli_num_rows($result) > 0) {
                                    $total = mysqli_num_rows($result);
                                    $totalpages = ceil($total / $limit);
                       
                                echo ' <nav class="blog-pagination justify-content-center d-flex">
                                        <ul class="pagination">';
                                    if ($page > 1) {
                                    echo '<li class="page-item"><a class="page-link" aria-label="Previous" href="news.php?page=' . ($page - 1) . '"> <i class="ti-angle-left"></a></i></li>';
                                }
                                for ($i = 1; $i <= $totalpages; $i++) {
                                    echo '<li class="page-item"><a class="page-link" href="news.php?page=' . $i . '">' . $i . '</a></li>';
                                }
                                if ($total > $page) {
                                    echo '<li class="page-item"><a class="page-link" aria-label="Next" href="news.php?page=' . ($page + 1) . '"> <i class="ti-angle-right"></i></a></li>';
                                }
                                echo '</ul>';
                            }
                            echo '</nav>';
                 ?>
                       
                

                        <!-- <nav class="blog-pagination justify-content-center d-flex">
                            <ul class="pagination">
                                <li class="page-item">
                                    <a href="#" class="page-link" aria-label="Previous">
                                        <i class="ti-angle-left"></i>
                                    </a>
                                </li>
                                <li class="page-item">
                                    <a href="#" class="page-link">1</a>
                                </li>
                                <li class="page-item active">
                                    <a href="#" class="page-link">2</a>
                                </li>
                                <li class="page-item">
                                    <a href="#" class="page-link" aria-label="Next">
                                        <i class="ti-angle-right"></i>
                                    </a>
                                </li>
                            </ul>
                        </nav> -->

                    </div>
                </div>
                <!-- sidebar -->
                <div class="col-lg-4">
                    <div class="blog_right_sidebar">
                        <aside class="single_sidebar_widget search_widget">
                           
                            <form action="search.php" method="get">
                                <div class="form-group">
                                    <div class="input-group mb-3">
                                        <input type="text" name="search"  class="form-control" placeholder='Search Keyword'
                                            onfocus="this.placeholder = ''"
                                            onblur="this.placeholder = 'Search Keyword'">
                                        <div class="input-group-append">
                                            <button class="btns" type="button"><i class="ti-search"></i></button>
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

                        <!-- RECENT-POST -->
                      <?php include 'recent-post.php'; ?>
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


                        <aside class="single_sidebar_widget instagram_feeds">
                            <h4 class="widget_title">Instagram Feeds</h4>
                            <ul class="instagram_row flex-wrap">
                                <li>
                                    <a href="#">
                                        <img class="img-fluid" src="assets/img/post/post_5.png" alt="">
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <img class="img-fluid" src="assets/img/post/post_6.png" alt="">
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <img class="img-fluid" src="assets/img/post/post_7.png" alt="">
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <img class="img-fluid" src="assets/img/post/post_8.png" alt="">
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <img class="img-fluid" src="assets/img/post/post_9.png" alt="">
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <img class="img-fluid" src="assets/img/post/post_10.png" alt="">
                                    </a>
                                </li>
                            </ul>
                        </aside>


                        <aside class="single_sidebar_widget newsletter_widget">
                            <h4 class="widget_title">Newsletter</h4>

                            <!-- <form action="#">
                                <div class="form-group">
                                    <input type="email" class="form-control" onfocus="this.placeholder = ''"
                                        onblur="this.placeholder = 'Enter email'" placeholder='Enter email' required>
                                </div>
                                <button class="button rounded-0 primary-bg text-white w-100 btn_1 boxed-btn"
                                    type="submit">Subscribe</button>
                            </form> -->
                        </aside>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--================Blog Area =================-->
    <?php 
    include './common/footer.php';


?>

</body>
</html>