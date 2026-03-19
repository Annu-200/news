<?php 
include './common/header.php';
include './common/connection.php';
?>
  <body>
    <!-- Preloader Start -->
   
    <!-- Preloader Start -->


    <main>
      <!-- Trending Area Start -->
      <div class="trending-area fix">
        <div class="container">
          <div class="trending-main">
            <!-- Trending Tittle -->
            <div class="row">
              <div class="col-lg-12">
                <div class="trending-tittle">
                  <strong>Recent news</strong>
                  <!-- <p>Rem ipsum dolor sit amet, consectetur adipisicing elit.</p> -->
                  <div class="trending-animated">
                    <ul id="js-news" class="js-hidden">
                      <?php  $sql3 ="Select * from post";
                             $q = mysqli_query($conn ,$sql3);
                             if(mysqli_num_rows($q) > 0) {
                                while($row = mysqli_fetch_assoc($q)) {
                             
                      ?>
                      <li class="news-item">
                       <a href="single.php?id=<?php echo $row['post_id']?>"></a> <?php echo $row['post_name']?>
                      </li>
                      <?php }} ?>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-8">
                <!-- Trending Top -->
                <div class="trending-top mb-30">
                  <div class="trend-top-img">
                    <?php 
                    $sqlp = "SELECT * FROM post orders limit 1";
                    $qr = mysqli_query($conn, $sqlp);
                    if(mysqli_num_rows($qr) > 0){
                      while($row = mysqli_fetch_assoc($qr)){

                    ?>
                    <img src="./post/upload/<?php echo $row['image']?>" alt="" />
                    <div class="trend-top-cap">
                      
                      <h2>
                        <a href="single.php?id=<?php echo $row['post_id']?>"
                          ><br />
                          <?php echo $row['post_name']?></a
                        >
                      </h2>
                    </div>
                  </div>
                </div>
            <?php   }
                    }?>
                    
                <!-- Trending Bottom -->
                <div class="trending-bottom">
                  <div class="row">
                 <?php 
                 $limit = 3;

                 $sql = "SELECT * FROM post LEFT JOIN category ON post.category = category.cat_id LEFT JOIN user ON post.author = user.user_id ORDER BY post.post_id DESC LIMIT {$limit}";
                     $query = mysqli_query($conn, $sql);
                 if(mysqli_num_rows($query)> 0){
                     while($row = mysqli_fetch_array($query)){
             
                 ?>
                    <div class="col-lg-4">
                      <div class="single-bottom mb-35">
                        <div class="trend-bottom-img mb-30">
                          <img
                            src="./post/upload/<?php echo $row['image']?>"
                            alt=""
                          />
                        </div>
                        
                        <div class="trend-bottom-cap">
                          <span class="color1"><?php echo $row['cat_name']?></span>
                          <h4>
                            <a href="single.php?id=<?php echo $row['post_id']?>s"
                              ><?php echo substr($row['post_name'], 0 , 20) . '..'?></a
                            >
                          </h4>
                        </div>
                      </div>
                    </div>
                    <?php } } ?>
                    
                  </div>
                </div>
                <!-- Trending Bottom End -->

              </div>
              <!-- Riht content -->
             
              <div class="col-lg-4">
              <?php 
                 $limit = 5;

                 $sql = "SELECT * FROM post LEFT JOIN category ON post.category = category.cat_id LEFT JOIN user ON post.author = user.user_id ORDER BY post.post_id DESC LIMIT {$limit}";
                     $query = mysqli_query($conn, $sql);
                 if(mysqli_num_rows($query)> 0){
                     while($row = mysqli_fetch_array($query)){
             
                 ?>
                <div class="trand-right-single d-flex">
                  <div class="trand-right-img">
                    <img width="200"  src="./post/upload/<?php echo $row['image']?>" alt="" />
                  </div>
                  <div class="trand-right-cap">
                    <span class="color1"><?php echo $row['cat_name']?></span>
                    <h4>
                      <a href="single.php?id=<?php echo $row['post_id']?>"
                        ><?php echo substr($row['post_name'],0,20) . '...' ?></a
                      >
                    </h4>
                  </div>
                </div>
               <?php } }?>
                
              </div>
              <!-- Riht content End -->

            </div>
          </div>
        </div>
      </div>
      <!-- Trending Area End -->
      <!--   Weekly-News start -->
      <div class="weekly-news-area pt-50">
        <div class="container">
          <div class="weekly-wrapper">
            <!-- section Tittle -->
            <div class="row">
              <div class="col-lg-12">
                <div class="section-tittle mb-30">
                  <h3>Weekly Top News</h3>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-12">
                <div class="weekly-news-active dot-style d-flex dot-style">
                  <?php 
                  $sql_query = "SELECT * FROM post LEFT JOIN category ON post.category = category.cat_id LEFT JOIN user ON post.author = user.user_id ORDER BY post.post_id";
                  $sql_q = mysqli_query($conn,$sql_query);
                  if(mysqli_num_rows($sql_q) > 0) {
                    while($row = mysqli_fetch_assoc($sql_q)){  
                  
                  ?>
                  <div class="weekly-single">
                    <div class="weekly-img">
                      <img min-height="300px" max-width="300px" src="./post/upload/<?php echo $row['image']?>" alt="" />
                    </div>
               

                    <div class="weekly-caption">
                      <span class="color1"><?php echo $row['cat_name']?></span>
                      <h4>
                        <a href="single.php?id=<?php echo $row['post_id']?>"><?php echo $row['post_name']?></a>
                      </h4>
                    </div>
                  </div>
                  <?php     }
                  }?>
 
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- End Weekly-News -->
      <!-- Whats New Start -->
      <section class="whats-news-area pt-50 pb-20">
        <div class="container">
          <div class="row">
            <div class="col-lg-8">
              <div class="row d-flex justify-content-between">
                <div class="col-lg-3 col-md-3">
                  <div class="section-tittle mb-30">
                    <h3>Whats New</h3>
                  </div>
                </div>
                <div class="col-lg-9 col-md-9">
                  <div class="properties__button">
                    <!--Nav Button  -->
                    <nav>
                      <div class="nav nav-tabs" id="nav-tab" role="tablist">
                      <?php  
                      $sql2="select * from category orders  limit  6";
                      $query1 = mysqli_query($conn, $sql2);
                      if(mysqli_num_rows($query1) > 0 ){
                        while($row = mysqli_fetch_array($query1)){
          
                      ?>
                        <a
                          class="nav-item nav-link active"
                          id="nav-home-tab"
                          data-toggle="tab"
                          href="#nav-home"
                          role="tab"
                          aria-controls="nav-home"
                          aria-selected="true"
                          ><?php echo $row['cat_name']?></a
                        >
                     <?php }
                      }
                      ?>
                        
                      </div>
                    </nav>
                    <!--End Nav Button  -->
                  </div>
                </div>
                
              </div>
              <div class="row">
                <div class="col-12">
                  <!-- Nav Card -->
                  <div class="tab-content" id="nav-tabContent">
                    <!-- card one -->
                    <div
                      class="tab-pane fade show active"
                      id="nav-home"
                      role="tabpanel"
                      aria-labelledby="nav-home-tab"
                    >

                      <div class="whats-news-caption">
                        <div class="row">
                          <?php
                          $A = "SELECT * from post join category where post.category = category.cat_id  ORDER BY post.post_id DESC limit 4";
                          $B = mysqli_query($conn, $A);
                          if(mysqli_num_rows($B) > 0){
                          while($row4 = mysqli_fetch_assoc($B)){
                  
                          ?>
                          <div class="col-lg-6 col-md-6">
                            <div class="single-what-news mb-100">
                              <div class="what-img">
                                <img
                                  src="./post/upload/<?php echo $row4['image']?>"
                                  alt=""
                                />
                              </div>
                              <div class="what-cap">
                                <span class="color1"><?php echo $row4['cat_name']?></span>
                                <h4>
                                  <a href="single.php?id=<?php echo $row4['post_id']?>"
                                    ><?php echo $row4['post_name']?></a
                                  >
                                </h4>
                              </div>
                            </div>
                          </div>
                          <?php   }  }?>
                         
                        </div>
                      </div>
                    </div>
                    <!-- Card two -->
                    <div
                      class="tab-pane fade"
                      id="nav-profile"
                      role="tabpanel"
                      aria-labelledby="nav-profile-tab"
                    >
                      <div class="whats-news-caption">
                        <div class="row">
                          <div class="col-lg-6 col-md-6">
                            <div class="single-what-news mb-100">
                              <div class="what-img">
                                <img
                                  src="assets/img/news/whatNews1.jpg"
                                  alt=""
                                />
                              </div>
                              <div class="what-cap">
                                <span class="color1">Night party</span>
                                <h4>
                                  <a href="#"
                                    >Welcome To The Best Model Winner Contest</a
                                  >
                                </h4>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6">
                            <div class="single-what-news mb-100">
                              <div class="what-img">
                                <img
                                  src="assets/img/news/whatNews2.jpg"
                                  alt=""
                                />
                              </div>
                              <div class="what-cap">
                                <span class="color1">Night party</span>
                                <h4>
                                  <a href="#"
                                    >Welcome To The Best Model Winner Contest</a
                                  >
                                </h4>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6">
                            <div class="single-what-news mb-100">
                              <div class="what-img">
                                <img
                                  src="assets/img/news/whatNews3.jpg"
                                  alt=""
                                />
                              </div>
                              <div class="what-cap">
                                <span class="color1">Night party</span>
                                <h4>
                                  <a href="#"
                                    >Welcome To The Best Model Winner Contest</a
                                  >
                                </h4>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6">
                            <div class="single-what-news mb-100">
                              <div class="what-img">
                                <img
                                  src="assets/img/news/whatNews4.jpg"
                                  alt=""
                                />
                              </div>
                              <div class="what-cap">
                                <span class="color1">Night party</span>
                                <h4>
                                  <a href="#"
                                    >Welcome To The Best Model Winner Contest</a
                                  >
                                </h4>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- Card three -->
                    <div
                      class="tab-pane fade"
                      id="nav-contact"
                      role="tabpanel"
                      aria-labelledby="nav-contact-tab"
                    >
                      <div class="whats-news-caption">
                        <div class="row">
                          <div class="col-lg-6 col-md-6">
                            <div class="single-what-news mb-100">
                              <div class="what-img">
                                <img
                                  src="assets/img/news/whatNews1.jpg"
                                  alt=""
                                />
                              </div>
                              <div class="what-cap">
                                <span class="color1">Night party</span>
                                <h4>
                                  <a href="#"
                                    >Welcome To The Best Model Winner Contest</a
                                  >
                                </h4>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6">
                            <div class="single-what-news mb-100">
                              <div class="what-img">
                                <img
                                  src="assets/img/news/whatNews2.jpg"
                                  alt=""
                                />
                              </div>
                              <div class="what-cap">
                                <span class="color1">Night party</span>
                                <h4>
                                  <a href="#"
                                    >Welcome To The Best Model Winner Contest</a
                                  >
                                </h4>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6">
                            <div class="single-what-news mb-100">
                              <div class="what-img">
                                <img
                                  src="assets/img/news/whatNews3.jpg"
                                  alt=""
                                />
                              </div>
                              <div class="what-cap">
                                <span class="color1">Night party</span>
                                <h4>
                                  <a href="#"
                                    >Welcome To The Best Model Winner Contest</a
                                  >
                                </h4>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6">
                            <div class="single-what-news mb-100">
                              <div class="what-img">
                                <img
                                  src="assets/img/news/whatNews4.jpg"
                                  alt=""
                                />
                              </div>
                              <div class="what-cap">
                                <span class="color1">Night party</span>
                                <h4>
                                  <a href="#"
                                    >Welcome To The Best Model Winner Contest</a
                                  >
                                </h4>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- card fure -->
                    <div
                      class="tab-pane fade"
                      id="nav-last"
                      role="tabpanel"
                      aria-labelledby="nav-last-tab"
                    >
                      <div class="whats-news-caption">
                        <div class="row">
                          <div class="col-lg-6 col-md-6">
                            <div class="single-what-news mb-100">
                              <div class="what-img">
                                <img
                                  src="assets/img/news/whatNews1.jpg"
                                  alt=""
                                />
                              </div>
                              <div class="what-cap">
                                <span class="color1">Night party</span>
                                <h4>
                                  <a href="#"
                                    >Welcome To The Best Model Winner Contest</a
                                  >
                                </h4>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6">
                            <div class="single-what-news mb-100">
                              <div class="what-img">
                                <img
                                  src="assets/img/news/whatNews2.jpg"
                                  alt=""
                                />
                              </div>
                              <div class="what-cap">
                                <span class="color1">Night party</span>
                                <h4>
                                  <a href="#"
                                    >Welcome To The Best Model Winner Contest</a
                                  >
                                </h4>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6">
                            <div class="single-what-news mb-100">
                              <div class="what-img">
                                <img
                                  src="assets/img/news/whatNews3.jpg"
                                  alt=""
                                />
                              </div>
                              <div class="what-cap">
                                <span class="color1">Night party</span>
                                <h4>
                                  <a href="#"
                                    >Welcome To The Best Model Winner Contest</a
                                  >
                                </h4>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6">
                            <div class="single-what-news mb-100">
                              <div class="what-img">
                                <img
                                  src="assets/img/news/whatNews4.jpg"
                                  alt=""
                                />
                              </div>
                              <div class="what-cap">
                                <span class="color1">Night party</span>
                                <h4>
                                  <a href="#"
                                    >Welcome To The Best Model Winner Contest</a
                                  >
                                </h4>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- card Five -->
                    <div
                      class="tab-pane fade"
                      id="nav-nav-Sport"
                      role="tabpanel"
                      aria-labelledby="nav-Sports"
                    >
                      <div class="whats-news-caption">
                        <div class="row">
                          <div class="col-lg-6 col-md-6">
                            <div class="single-what-news mb-100">
                              <div class="what-img">
                                <img
                                  src="assets/img/news/whatNews1.jpg"
                                  alt=""
                                />
                              </div>
                              <div class="what-cap">
                                <span class="color1">Night party</span>
                                <h4>
                                  <a href="#"
                                    >Welcome To The Best Model Winner Contest</a
                                  >
                                </h4>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6">
                            <div class="single-what-news mb-100">
                              <div class="what-img">
                                <img
                                  src="assets/img/news/whatNews2.jpg"
                                  alt=""
                                />
                              </div>
                              <div class="what-cap">
                                <span class="color1">Night party</span>
                                <h4>
                                  <a href="#"
                                    >Welcome To The Best Model Winner Contest</a
                                  >
                                </h4>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6">
                            <div class="single-what-news mb-100">
                              <div class="what-img">
                                <img
                                  src="assets/img/news/whatNews3.jpg"
                                  alt=""
                                />
                              </div>
                              <div class="what-cap">
                                <span class="color1">Night party</span>
                                <h4>
                                  <a href="#"
                                    >Welcome To The Best Model Winner Contest</a
                                  >
                                </h4>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6">
                            <div class="single-what-news mb-100">
                              <div class="what-img">
                                <img
                                  src="assets/img/news/whatNews4.jpg"
                                  alt=""
                                />
                              </div>
                              <div class="what-cap">
                                <span class="color1">Night party</span>
                                <h4>
                                  <a href="#"
                                    >Welcome To The Best Model Winner Contest</a
                                  >
                                </h4>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- card Six -->
                    <div
                      class="tab-pane fade"
                      id="nav-techno"
                      role="tabpanel"
                      aria-labelledby="nav-technology"
                    >
                      <div class="whats-news-caption">
                        <div class="row">
                          <div class="col-lg-6 col-md-6">
                            <div class="single-what-news mb-100">
                              <div class="what-img">
                                <img
                                  src="assets/img/news/whatNews1.jpg"
                                  alt=""
                                />
                              </div>
                              <div class="what-cap">
                                <span class="color1">Night party</span>
                                <h4>
                                  <a href="#"
                                    >Welcome To The Best Model Winner Contest</a
                                  >
                                </h4>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6">
                            <div class="single-what-news mb-100">
                              <div class="what-img">
                                <img
                                  src="assets/img/news/whatNews2.jpg"
                                  alt=""
                                />
                              </div>
                              <div class="what-cap">
                                <span class="color1">Night party</span>
                                <h4>
                                  <a href="#"
                                    >Welcome To The Best Model Winner Contest</a
                                  >
                                </h4>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6">
                            <div class="single-what-news mb-100">
                              <div class="what-img">
                                <img
                                  src="assets/img/news/whatNews3.jpg"
                                  alt=""
                                />
                              </div>
                              <div class="what-cap">
                                <span class="color1">Night party</span>
                                <h4>
                                  <a href="#"
                                    >Welcome To The Best Model Winner Contest</a
                                  >
                                </h4>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-6">
                            <div class="single-what-news mb-100">
                              <div class="what-img">
                                <img
                                  src="assets/img/news/whatNews4.jpg"
                                  alt=""
                                />
                              </div>
                              <div class="what-cap">
                                <span class="color1">Night party</span>
                                <h4>
                                  <a href="#"
                                    >Welcome To The Best Model Winner Contest</a
                                  >
                                </h4>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!-- End Nav Card -->
                </div>
              </div>
            </div>
            <div class="col-lg-4">
              <!-- Section Tittle -->
              <div class="section-tittle mb-40">
                <h3>Follow Us</h3>
              </div>
              <!-- Flow Socail -->
              <div class="single-follow mb-45">
                <div class="single-box">
                  <div class="follow-us d-flex align-items-center">
                    <div class="follow-social">
                      <a href="#"
                        ><img src="assets/img/news/icon-fb.png" alt=""
                      /></a>
                    </div>
                    <div class="follow-count">
                      <span>8,045</span>
                      <p>Fans</p>
                    </div>
                  </div>
                  <div class="follow-us d-flex align-items-center">
                    <div class="follow-social">
                      <a href="#"
                        ><img src="assets/img/news/icon-tw.png" alt=""
                      /></a>
                    </div>
                    <div class="follow-count">
                      <span>8,045</span>
                      <p>Fans</p>
                    </div>
                  </div>
                  <div class="follow-us d-flex align-items-center">
                    <div class="follow-social">
                      <a href="#"
                        ><img src="assets/img/news/icon-ins.png" alt=""
                      /></a>
                    </div>
                    <div class="follow-count">
                      <span>8,045</span>
                      <p>Fans</p>
                    </div>
                  </div>
                  <div class="follow-us d-flex align-items-center">
                    <div class="follow-social">
                      <a href="#"
                        ><img src="assets/img/news/icon-yo.png" alt=""
                      /></a>
                    </div>
                    <div class="follow-count">
                      <span>8,045</span>
                      <p>Fans</p>
                    </div>
                  </div>
                </div>
              </div>
              <!-- New Poster -->
              <div class="news-poster d-none d-lg-block">
                <img src="assets/img/news/news_card.jpg" alt="" />
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- Whats New End -->
      <!--   Weekly2-News start -->
    
      <!-- End Start youtube -->
   
  

    </main>
<?php  include './common/footer.php'?>
  </body>
</html>
