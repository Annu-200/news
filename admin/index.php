<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NewsE-Press</title>
    <style>
        .container {
            width: 100%;
            height: 100%;
        }
    </style>
</head>
<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>
<?php include 'topbar.php'; ?>


<div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Bordered table</h4>
            <p class="card-description">
                <button class="btn btn-primary"><a class="text-light"
                        href="<?php header('location: http://localhost/news/admin/user-form.php');?>">Add
                        User</a></button>
            </p>
            <?php
            
            include 'connection.php';

            
            if(isset($_GET['page'])){
                $page= $_GET['page'];
            }else{
                $page = 1;
            }
            $limit = 3;
            $offset = ($page - 1) * $limit;
            $sql = "SELECT * FROM user ORDER BY user_id LIMIT {$offset},{$limit}";
            $query = mysqli_query($conn, $sql);
            if (mysqli_num_rows($query) > 0) {
                ?>
                <div class="table-responsive pt-3">

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>
                                    #
                                </th>
                                <th>
                                    First name
                                </th>
                                <th>
                                    Username
                                </th>

                                <th>
                                    Email
                                </th>
                                <th>
                                    status
                                </th>
                                <th>
                                    operation
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($query)) { ?>
                                <tr>
                                    <td>
                                        <?php echo $row['user_id'] ?>
                                    </td>
                                    <td>
                                        <?php echo $row['fname'] ?>
                                    </td>
                                    <td>
                                        <?php echo $row['username'] ?>
                                    </td>

                                    <td>
                                        <?php echo $row['email'] ?>
                                    </td>
                                    <td>
                                        <?php
                                        if ($row['role'] == 1) {
                                            echo "<label class='badge badge-info'>Admin</label>";
                                        } else {
                                            echo "<label class='badge badge-warning'>Normal</label>";
                                        }
                                        ?>
                                    </td>
                                    <td><label class="badge badge-danger"><a class="text-light"
                                                href="delete.php?id=<?php echo $row['user_id'] ?>">Delete</a></label>
                                        <label class="badge badge-success"><a class="text-light"
                                                href="update-user.php?id=<?php echo $row['user_id'] ?>">Edit</a></label>
                                    </td>
                                    </td>
                                </tr>
                            </tbody>
                        <?php } ?>

                    </table>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<body>
    
            <?php
            $sql1 = "select * from user";
            $result = mysqli_query($conn, $sql);
          
            $limit = 3;
             
            if (mysqli_num_rows($result) > 0) {
                $total = mysqli_num_rows($result);
                $totalpages = ceil($total/$limit);

                echo '<nav aria-label="Page navigation example">
                <ul class="pagination pl-5">';
                if($page > 1){
                    echo '<li class="page-item"><a class="page-link" href="admin.php?page='.($page - 1).'">prev</a></li>';
                }
                for ($i = 1; $i <= $totalpages; $i++) {
                 echo '<li class="page-item"><a class="page-link" href="admin.php?page='.$i.'">'.$i.'</a></li>';
                }
                if($total > $page){
                    echo '<li class="page-item"><a class="page-link" href="admin.php?page='.($page +1).'">next</a></li>';  
                }
                echo '</ul>';
            }
            echo '</nav>';
            ?>
          

         
            
            
         
     

</body>
<?php include 'footer.php'; ?>

</html>