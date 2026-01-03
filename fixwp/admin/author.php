<?php
include "../db/config.php";
include "header-author.php";

// Ambil user_id dari session (author yang sedang login)
$current_user_id = $_SESSION['user_id'];
$current_username = $_SESSION['username'];
?>

<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-10">
                <h1 class="admin-heading">My Posts</h1>
            </div>
            <div class="col-md-2">
                <a class="add-new" href="add-post-author.php">Add New Post</a>
            </div>
            <div class="col-md-12">
                <?php
                $limit = 10;

                if (isset($_GET['page'])) {
                    $page = $_GET['page'];
                } else {
                    $page = 1;
                }

                $offset = ($page - 1) * $limit;

                // MODIFIKASI PENTING: Tambahkan WHERE clause untuk filter berdasarkan author
                $sql = "SELECT post.post_id, post.title, post.description, 
                               post.post_date, category.category_name, user.username 
                        FROM post 
                        LEFT JOIN category ON post.category = category.category_id 
                        LEFT JOIN user ON post.author = user.user_id 
                        WHERE post.author = {$current_user_id}  -- HANYA POST MILIK AUTHOR INI
                        ORDER BY post.post_id DESC 
                        LIMIT {$offset},{$limit}";

                $result = mysqli_query($conn, $sql) or die("Query failed.");

                if (mysqli_num_rows($result) > 0) {
                ?>

                    <table class="content-table">
                        <thead>
                            <th>Post ID</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Date</th>
                            <th>Author</th>
                            <th>Edit</th>
                            <th>Delete</th>
                        </thead>
                        <tbody>
                            <?php
                            while ($row = mysqli_fetch_assoc($result)) {
                            ?>
                                <tr>
                                    <td class='id'><?php echo $row['post_id']; ?></td>
                                    <td>
                                        <?php 
                                        $title = $row['title'];
                                        if (strlen($title) > 50) {
                                            echo substr($title, 0, 50) . '...';
                                        } else {
                                            echo $title;
                                        }
                                        ?>
                                    </td>
                                    <td><?php echo $row['category_name'] ?: 'No Category'; ?></td>
                                    <td><?php echo date('d M Y', strtotime($row['post_date'])); ?></td>
                                    <td><?php echo $row['username']; ?></td>
                                    <td class='edit'>
                                        <a href='edit-author.php?id=<?php echo $row['post_id']; ?>'>
                                            <i class='fa fa-edit'></i>
                                        </a>
                                    </td>
                                    <td class='delete'>
                                        <a href='delete-author.php?id=<?php echo $row['post_id']; ?>' 
                                           onclick="return confirm('Are you sure you want to delete this post?')">
                                            <i class='fa fa-trash-o'></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                <?php
                } else {
                    echo '<div class="alert alert-info">';
                    echo '<h3>No Posts Found</h3>';
                    echo '<p>You have not created any posts yet. <a href="add-post.php">Create your first post</a></p>';
                    echo '</div>';
                }

                // MODIFIKASI PENTING: Count hanya post milik author ini
                $sql = "SELECT * FROM `post` WHERE author = {$current_user_id}";
                $result = mysqli_query($conn, $sql) or die("Query failed");

                if (mysqli_num_rows($result) > 0) {

                    $total_records = mysqli_num_rows($result);
                    $total_page = ceil($total_records / $limit);

                    // MODIFIKASI PENTING: Ubah semua link dari post.php ke author.php
                    echo "<ul class='pagination admin-pagination'>";
                    
                    // Previous button
                    if ($page > 1) {
                        echo '<li><a href="author.php?page=' . ($page - 1) . '">Prev</a></li>';
                    }

                    // Page numbers
                    for ($i = 1; $i <= $total_page; $i++) {
                        if ($i == $page) {
                            $active = "active";
                        } else {
                            $active = "";
                        }
                        echo '<li class="' . $active . '"><a href="author.php?page=' . $i . '">' . $i . '</a></li>';
                    }
                    
                    // Next button
                    if ($total_page > $page) {
                        echo '<li><a href="author.php?page=' . ($page + 1) . '">Next</a></li>';
                    }
                    
                    echo '</ul>';
                    
                    // Info pagination
                    echo '<p class="text-center text-muted">';
                    echo 'Showing ' . (($page - 1) * $limit + 1) . ' to ' . min($page * $limit, $total_records);
                    echo ' of ' . $total_records . ' posts';
                    echo '</p>';
                }

                ?>
            </div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>