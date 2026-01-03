<?php 
include "db/config.php";
include 'header.php'; 
?>

<div id="main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="post-container">
                    <?php
                    if (isset($_GET['cid'])) {
                        $cat_id = (int)$_GET['cid'];

                        // Ambil nama kategori
                        $sql_cat = "SELECT category_name FROM category WHERE category_id = $cat_id";
                        $result_cat = mysqli_query($conn, $sql_cat) or die("Query failed");
                        if (mysqli_num_rows($result_cat) > 0) {
                            $row_cat = mysqli_fetch_assoc($result_cat);
                            echo '<h2 class="page-heading">' . $row_cat['category_name'] . '</h2>';
                        } else {
                            echo '<h2>Kategori tidak ditemukan</h2>';
                            exit;
                        }

                        // Pagination
                        $limit = 3;
                        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                        if($page < 1) $page = 1;
                        $offset = ($page - 1) * $limit;

                        // Ambil post kategori
                        $sql_post = "SELECT post.post_id, post.title, post.description, post.post_img, post.post_date, 
                                            category.category_name, user.username, post.author, post.category
                                     FROM post 
                                     LEFT JOIN category ON post.category = category.category_id 
                                     LEFT JOIN user ON post.author = user.user_id 
                                     WHERE post.category = $cat_id 
                                     ORDER BY post.post_id DESC 
                                     LIMIT $offset, $limit";

                        $result_post = mysqli_query($conn, $sql_post) or die("Query failed.");

                        if(mysqli_num_rows($result_post) > 0){
                            while($row = mysqli_fetch_assoc($result_post)){
                    ?>
                                <div class="post-content">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <a class="post-img" href="single.php?id=<?php echo $row['post_id']; ?>">
                                                <img src="admin/upload/<?php echo $row['post_img']; ?>" alt=""/>
                                            </a>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="inner-content clearfix">
                                                <h3>
                                                    <a href='single.php?id=<?php echo $row['post_id']; ?>'>
                                                        <?php echo $row['title']; ?>
                                                    </a>
                                                </h3>
                                                <div class="post-information">
                                                    <span>
                                                        <i class="fa fa-tags" aria-hidden="true"></i>
                                                        <a href='category.php?cid=<?php echo $row['category']; ?>'>
                                                            <?php echo $row['category_name']; ?>
                                                        </a>
                                                    </span>
                                                    <span>
                                                        <i class="fa fa-user" aria-hidden="true"></i>
                                                        <a href='author.php?aid=<?php echo $row['author']; ?>'>
                                                            <?php echo $row['username']; ?>
                                                        </a>
                                                    </span>
                                                    <span>
                                                        <i class="fa fa-calendar" aria-hidden="true"></i>
                                                        <?php echo $row['post_date']; ?>
                                                    </span>
                                                </div>
                                                <p class="description"><?php echo substr($row['description'],0,100)."..."; ?></p>
                                                <a class='read-more pull-right' href='single.php?id=<?php echo $row['post_id']; ?>'>
                                                    read more
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                    <?php
                            }

                            // Hitung total post untuk pagination
                            $sql_total = "SELECT COUNT(*) AS total FROM post WHERE category = $cat_id";
                            $result_total = mysqli_query($conn, $sql_total) or die("Query failed");
                            $row_total = mysqli_fetch_assoc($result_total);
                            $total_records = $row_total['total'];
                            $total_pages = ceil($total_records / $limit);

                            // Pagination HTML
                            echo "<ul class='pagination admin-pagination'>";
                            if($page > 1){
                                echo '<li><a href="category.php?cid=' . $cat_id . '&page=' . ($page - 1) . '">Prev</a></li>';
                            }
                            for($i = 1; $i <= $total_pages; $i++){
                                $active = ($i == $page) ? "active" : "";
                                echo '<li class="' . $active . '"><a href="category.php?cid=' . $cat_id . '&page=' . $i . '">' . $i . '</a></li>';
                            }
                            if($page < $total_pages){
                                echo '<li><a href="category.php?cid=' . $cat_id . '&page=' . ($page + 1) . '">Next</a></li>';
                            }
                            echo "</ul>";
                        } else {
                            echo "<h2>No Record Found.</h2>";
                        }
                    } else {
                        echo "<h2>Kategori tidak dipilih.</h2>";
                    }
                    ?>
                </div><!-- /post-container -->
            </div>
            <?php include 'sidebar.php'; ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
