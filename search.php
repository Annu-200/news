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
                      <?php
                      if(isset($_GET['search'])){
                        $search_tream = $_GET['search'];
                      }
                      
                      ?>
                      <h1 class="news-item">
                      Search : <?php echo $search_tream ;?>
                      </h1>
               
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
                          if(isset($_GET['search'])){
                            $search_tream = $_GET['search'];
                          }
                        //   else{
                        //     $search_tream = 'The+Future+of+Fashion';
                        //   }

                         if (isset($_GET['page'])) {
                            $page = $_GET['page'];
                        } else {
                            $page = 1;
                        }
                        $limit = 3;
                        $offset = ($page - 1) * $limit; 
                        $sql = "SELECT * FROM post LEFT JOIN category ON post.category = category.cat_id LEFT JOIN user ON post.author = user.user_id  WHERE post.post_name LIKE '%$search_tream%' ORDER BY post.post_id DESC LIMIT {$offset},{$limit}";
                            $query = mysqli_query($conn, $sql);
                            if(mysqli_num_rows($query) > 0){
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
                                $sql1 = "SELECT * FROM post LEFT JOIN category ON post.category = category.cat_id LEFT JOIN user ON post.author = user.user_id  WHERE post.post_name Like '%{$search_tream}%' ORDER BY post.post_id DESC LIMIT {$offset},{$limit}";

                                $result = mysqli_query($conn, $sql1);
                                    
                                // $limit = 3;
                                
                                if (mysqli_num_rows($result) > 0) {
                                    $total = mysqli_num_rows($result);
                                    $totalpages = ceil($total / $limit);
                       
                                echo ' <nav class="blog-pagination justify-content-center d-flex">
                                        <ul class="pagination">';
                                    if ($page > 1) {
                                    echo '<li class="page-item"><a class="page-link" aria-label="Previous" href="news.php?search='.$search_tream.'&page=' . ($page - 1) . '"> <i class="ti-angle-left"></a></i></li>';
                                }
                                for ($i = 1; $i <= $totalpages; $i++) {
                                    echo '<li class="page-item"><a class="page-link" href="news.php?search='.$search_tream.'page=' . $i . '">' . $i . '</a></li>';
                                }
                                if ($total > $page) {
                                    echo '<li class="page-item"><a class="page-link" aria-label="Next" href="news.php?search='.$search_tream.'page=' . ($page + 1) . '"> <i class="ti-angle-right"></i></a></li>';
                                }
                                echo '</ul>';
                            }else{
                                echo "NO RECORD FOUND";
                            }
                            echo '</nav>';
                 ?>
         
                    </div>
                </div>
                <!-- sidebar -->
                <div class="col-lg-4">
                    <div class="blog_right_sidebar">
                        <?php 
                        
                        ?>
                        <aside class="single_sidebar_widget search_widget">
                            <form action="<?php $_SERVER['PHP_SELF']?>" method="GET">
                                <div class="form-group">
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" placeholder='Search Keyword'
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
                                $sql2 = "SELECT * FROM post JOIN category ON post.category where post.post_name LIKE '%$search_tream%'";
                                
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