<aside class="single_sidebar_widget popular_post_widget">
                            <h3 class="widget_title">Recent Post</h3>
                            <?php 
                            include './common/connection.php';
                            $limit = 3;

                            $sql = "SELECT * FROM post LEFT JOIN category ON post.category = category.cat_id LEFT JOIN user ON post.author = user.user_id ORDER BY post.post_id DESC LIMIT {$limit}";
                                $query = mysqli_query($conn, $sql);
                            if(mysqli_num_rows($query)> 0){
                                while($row = mysqli_fetch_array($query)){
                        
                            
                            ?>
                            
                            <div class="media post_item">
                                <img width="80px" src="./post/upload/<?php echo $row['image']?>" alt="post">
                                <div class="media-body">
                                    <a href="single.php?id=<?php echo $row['post_id']?>">
                                        <h3><?php echo substr($row['post_name'] , 0, 20 ) . '...'?></h3>
                                    </a>
                                    <p><?php echo $row['date']?></p>
                                </div>
                            </div>
                             <?php   } }?>
                            
                        </aside>