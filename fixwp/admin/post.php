<?php
include "../db/config.php";
include "header.php";
?>
<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-10">
                <h1 class="admin-heading">All Posts</h1>
            </div>
            <div class="col-md-2">
                <a class="add-new" href="add-post.php">add post</a>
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

                $sql = "SELECT post.post_id, post.title, post.description, post.post_date, category.category_name, user.username 
                        FROM post 
                        LEFT JOIN category ON post.category = category.category_id 
                        LEFT JOIN user ON post.author = user.user_id 
                        ORDER BY post.post_id DESC 
                        LIMIT {$offset},{$limit}";

                $result = mysqli_query($conn, $sql) or die("Query failed.");

                if (mysqli_num_rows($result) > 0) {
                ?>

                    <table class="content-table">
                        <thead>
                            <th>ID</th>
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
                                        // Potong judul jika terlalu panjang
                                        $title = htmlspecialchars($row['title']);
                                        if (strlen($title) > 40) {
                                            echo substr($title, 0, 40) . '...';
                                        } else {
                                            echo $title;
                                        }
                                        ?>
                                    </td>
                                    <td><?php echo $row['category_name']; ?></td>
                                    <td><?php echo date('d M Y', strtotime($row['post_date'])); ?></td>
                                    <td><?php echo $row['username']; ?></td>
                                    <td class='edit'>
                                        <a href='update-post.php?id=<?php echo $row['post_id']; ?>'>
                                            <i class='fa fa-edit'></i>
                                        </a>
                                    </td>
                                    <td class='delete'>
                                        <a href='delete-post.php?id=<?php echo $row['post_id']; ?>' 
                                           onclick="return confirmDelete('<?php echo addslashes($row['title']); ?>')">
                                            <i class='fa fa-trash-o'></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                <?php
                } else {
                    echo "<h3>No Result Found.</h3>";
                }

                $sql = "SELECT * FROM `post`";
                $result = mysqli_query($conn, $sql) or die("Query failed");

                if (mysqli_num_rows($result) > 0) {

                    $total_records = mysqli_num_rows($result);
                    $total_page = ceil($total_records / $limit);

                    echo "<ul class='pagination admin-pagination'>";
                    if ($page > 1) {
                        echo '<li><a href="post.php?page=' . ($page - 1) . '">Prev</a></li>';
                    }

                    for ($i = 1; $i <= $total_page; $i++) {
                        if ($i == $page) {
                            $active = "active";
                        } else {
                            $active = "";
                        }
                        echo '<li class="' . $active . '"><a href ="post.php?page=' . $i . '">' . $i . '</a></li>';
                    }
                    if ($total_page > $page) {
                        echo '<li><a href="post.php?page=' . ($page + 1) . '">Next</a></li>';
                    }
                    echo '</ul>';
                }
                ?>
            </div>
        </div>
    </div>
</div>

<script>
// Fungsi konfirmasi delete untuk post
function confirmDelete(postTitle) {
    return confirm("Apakah Anda yakin ingin menghapus post:\n\"" + postTitle + "\"\n\nTindakan ini tidak dapat dibatalkan!");
}

// Atau versi lebih simple:
function confirmDeleteSimple() {
    return confirm("Yakin ingin menghapus post ini?");
}
</script>

<?php include "footer.php"; ?>