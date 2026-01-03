<?php
include "header.php";
include "db/config.php";
?>
<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-10">
                <h1 class="admin-heading">All Users</h1>
            </div>
            <div class="col-md-2">
                <a class="add-new" href="add-user.php">add user</a>
            </div>
            <div class="col-md-12">
                <?php
                // for pagination
                $limit = 10;

                if (isset($_GET['page'])) {
                    $page = $_GET['page'];
                } else {
                    $page = 1;
                }

                $offset = ($page - 1) * $limit;

                $sql = "SELECT * FROM `user` ORDER BY user_id DESC LIMIT $offset, $limit";
                $result = mysqli_query($conn, $sql) or die("Query failed.");

                if (mysqli_num_rows($result) > 0) {
                ?>
                    <table class="content-table">
                        <thead>
                            <th>ID User</th>
                            <th>Full Name</th>
                            <th>User Name</th>
                            <th>Role</th>
                            <th>Edit</th>
                            <th>Delete</th>
                        </thead>
                        <tbody>
                            <?php
                            while ($row = mysqli_fetch_assoc($result)) {
                            ?>
                                <tr>
                                    <td class='id'><?php echo $row['user_id']; ?></td>
                                    <td><?php echo $row['first_name'] . " " . $row['last_name']; ?></td>
                                    <td><?php echo $row['username']; ?></td>
                                    <td>
                                        <?php
                                        if ($row['role'] == 1) {
                                            echo "<span class='label label-danger'>Admin</span>";
                                        } else {
                                            echo "<span class='label label-success'>Author</span>";
                                        }
                                        ?>
                                    </td>
                                    <td class='edit'>
                                        <a href='update-user.php?id=<?php echo $row["user_id"] ?>'>
                                            <i class='fa fa-edit'></i>
                                        </a>
                                    </td>
                                    <td class='delete'>
                                        <a href='delete-user.php?id=<?php echo $row["user_id"] ?>' 
                                           onclick="return confirmDeleteUser('<?php echo addslashes($row['first_name'] . ' ' . $row['last_name']); ?>', '<?php echo $row['role'] == 1 ? 'Admin' : 'User'; ?>')">
                                            <i class='fa fa-trash-o'></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                <?php
                } else {
                    echo "<h3>No Users Found</h3>";
                }
                
                $sql = "SELECT * FROM `user`";
                $result = mysqli_query($conn, $sql) or die("Query failed");

                if (mysqli_num_rows($result) > 0) {
                    $total_records = mysqli_num_rows($result);
                    $total_page = ceil($total_records / $limit);

                    echo "<ul class='pagination admin-pagination'>";
                    if ($page > 1) {
                        echo '<li><a href="users.php?page=' . ($page - 1) . '">Prev</a></li>';
                    }

                    for ($i = 1; $i <= $total_page; $i++) {
                        $active = ($i == $page) ? "active" : "";
                        echo '<li class="' . $active . '"><a href ="users.php?page=' . $i . '">' . $i . '</a></li>';
                    }
                    
                    if ($total_page > $page) {
                        echo '<li><a href="users.php?page=' . ($page + 1) . '">Next</a></li>';
                    }
                    echo '</ul>';
                }
                ?>
            </div>
        </div>
    </div>
</div>

<script>
// Fungsi konfirmasi delete untuk user
function confirmDeleteUser(fullName, role) {
    var message = "Apakah Anda yakin ingin menghapus user:\n\n";
    message += "Nama: " + fullName + "\n";
    message += "Role: " + role + "\n\n";
    message += "PERINGATAN: Semua post yang dibuat user ini juga akan terhapus!\n";
    message += "Tindakan ini tidak dapat dibatalkan!";
    
    return confirm(message);
}

// Versi lebih simple
function confirmDeleteSimple() {
    return confirm("Yakin ingin menghapus user ini?\n\nSemua post user ini juga akan terhapus!");
}
</script>

<?php include "footer.php"; ?>