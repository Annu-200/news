<?php
include '../admin/header.php';
include '../admin/sidebar.php';
include '../admin/topbar.php';


?>
<div class="col-lg-12 pt-3 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">POST-DISPLAY Table</h4>

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>
                                #ID
                            </th>
                            <th>
                                Title
                            </th>
                            <th>
                                discription
                            </th>
                            <th>
                                Category
                            </th>
                            <th>
                                Author
                            </th>
                            <th>
                                Operation
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        include '../admin/connection.php';
                        if (isset($_GET['page'])) {
                            $page = $_GET['page'];
                        } else {
                            $page = 1;
                        }
                        $limit = 3;
                        $offset = ($page - 1) * $limit;
                       if($_SESSION['user_role'] == '1'){
                        $sql = "SELECT * FROM post LEFT JOIN category ON post.category = category.cat_id LEFT JOIN user ON post.author = user.user_id ORDER BY post.post_id DESC LIMIT {$offset},{$limit}";
                       }else if($_SESSION['user_role'] == '0'){
                        $sql = "SELECT * FROM post LEFT JOIN category ON post.category = category.cat_id LEFT JOIN user ON post.author = user.user_id WHERE post.author = {$_SESSION['user_id']} ORDER BY post.post_id DESC LIMIT {$offset},{$limit}";
                       }
                        $query = mysqli_query($conn, $sql);
                        if (mysqli_num_rows($query) > 0) {
                              $searial = $offset + 1;
                            while ($row = mysqli_fetch_assoc($query)) {


                                ?>
                                <tr>
                                    <td class="">
                                        <?php echo $searial ?>
                                    </td>
                                    <td>
                                        <?php echo $row['post_name'] ?>
                                    </td>
                                    <td>
                                        <?php echo substr($row['description'] ,0,35) ?>
                                    </td>

                                    <td>
                                        <?php echo $row['cat_name'] ?>
                                    </td>
                                    <td>
                                        <?php echo $row['username'] ?>
                                    </td>

                                    <td><label class="badge badge-danger"><a class="text-light"
                                                href="delete.php?id=<?php echo $row['post_id'] ?>&cat_id=<?php echo $row['category'] ?>">Delete</a></label>
                                        <label class="badge badge-success"><a class="text-light"
                                                href="update-post.php?id=<?php echo $row['post_id'] ?>">Edit</a></label>
                                </tr>

                            <?php 
                              $searial++;
                            }
                          
                        } ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php
$sql1 = "select * from post";
$result = mysqli_query($conn, $sql);

// $limit = 3;

if (mysqli_num_rows($result) > 0) {
    $total = mysqli_num_rows($result);
    $totalpages = ceil($total / $limit);

    echo '<nav aria-label="Page navigation example">
                <ul class="pagination pl-5">';
    if ($page > 1) {
        echo '<li class="page-item"><a class="page-link" href="post.php?page=' . ($page - 1) . '">prev</a></li>';
    }
    for ($i = 1; $i <= $totalpages; $i++) {
        echo '<li class="page-item"><a class="page-link" href="post.php?page=' . $i . '">' . $i . '</a></li>';
    }
    if ($total > $page) {
        echo '<li class="page-item"><a class="page-link" href="post.php?page=' . ($page + 1) . '">next</a></li>';
    }
    echo '</ul>';
}
echo '</nav>';
?>

<?php include '../common/footer.php'; ?>