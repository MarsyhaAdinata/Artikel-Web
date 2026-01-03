<?php
ob_start(); // TAMBAHKAN INI untuk handle header error
include "header.php";
include "db/config.php";

// Ambil user_id dari URL
$user_id = $_GET['id'];

// Ambil data user
$sql = "SELECT * FROM `user` WHERE user_id = '$user_id'";
$result = mysqli_query($conn, $sql) or die("Query failed.");

if (mysqli_num_rows($result) == 0) {
    header("Location: users.php");
    exit();
}

$row = mysqli_fetch_assoc($result);

// Proses update
if (isset($_POST['submit'])) {
    $userid = mysqli_real_escape_string($conn, $_POST['user_id']);
    $fname = mysqli_real_escape_string($conn, $_POST['f_name']);
    $lname = mysqli_real_escape_string($conn, $_POST['l_name']);
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $password = $_POST['password']; // Password baru (bisa kosong)

    // Cek jika username sudah digunakan oleh user lain
    $check_sql = "SELECT * FROM `user` WHERE username = '$user' AND user_id != '$userid'";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (mysqli_num_rows($check_result) > 0) {
        $error = "Username '$user' sudah digunakan oleh user lain.";
    } else {
        // Jika password diisi, update password juga
        if (!empty($password)) {
            $password_hashed = mysqli_real_escape_string($conn, md5($password));
            $sql = "UPDATE `user` SET `first_name` = '$fname', `last_name` = '$lname', 
                    `username` = '$user', `role` = '$role', `password` = '$password_hashed'
                    WHERE user_id = '$userid'";
        } else {
            // Jika password tidak diisi, jangan update password
            $sql = "UPDATE `user` SET `first_name` = '$fname', `last_name` = '$lname', 
                    `username` = '$user', `role` = '$role'
                    WHERE user_id = '$userid'";
        }

        if (mysqli_query($conn, $sql)) {
            ob_end_clean(); // Bersihkan output sebelum redirect
            header("Location: users.php?success=User+berhasil+diupdate");
            exit();
        } else {
            $error = "Gagal mengupdate user: " . mysqli_error($conn);
        }
    }
}
?>

<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <div class="row">
                            <div class="col-md-6">
                                <h3 class="panel-title">
                                    <i class="fa fa-user-edit"></i> Edit User
                                </h3>
                            </div>
                            <div class="col-md-6 text-right">
                                <small class="text-light">
                                    ID: #<?php echo $row['user_id']; ?>
                                </small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="panel-body">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fa fa-exclamation-circle"></i> <?php echo $error; ?>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Form Start -->
                        <form action="" method="POST">
                            <input type="hidden" name="user_id" value="<?php echo $row['user_id']; ?>">
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label">First Name <span class="text-danger">*</span></label>
                                        <input type="text" name="f_name" class="form-control" 
                                               value="<?php echo htmlspecialchars($row['first_name']); ?>" 
                                               required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label">Last Name <span class="text-danger">*</span></label>
                                        <input type="text" name="l_name" class="form-control" 
                                               value="<?php echo htmlspecialchars($row['last_name']); ?>" 
                                               required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="control-label">Username <span class="text-danger">*</span></label>
                                        <input type="text" name="username" class="form-control" 
                                               value="<?php echo htmlspecialchars($row['username']); ?>" 
                                               required>
                                        <small class="form-text text-muted">Username untuk login</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label">Password Baru</label>
                                        <input type="password" name="password" class="form-control" 
                                               placeholder="Kosongkan jika tidak ingin mengganti password">
                                        <small class="form-text text-muted">Minimal 6 karakter</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label">User Role <span class="text-danger">*</span></label>
                                        <select class="form-control" name="role" required>
                                            <option value="0" <?php echo ($row['role'] == 0) ? 'selected' : ''; ?>>Normal User</option>
                                            <option value="1" <?php echo ($row['role'] == 1) ? 'selected' : ''; ?>>Admin</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card mb-3">
                                        <div class="card-header bg-light">
                                            <i class="fa fa-info-circle"></i> Informasi User
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <p class="mb-1"><strong>Nama Lengkap:</strong></p>
                                                    <h5><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></h5>
                                                </div>
                                                <div class="col-md-6">
                                                    <p class="mb-1"><strong>Status:</strong></p>
                                                    <span class="badge <?php echo ($row['role'] == 1) ? 'badge-danger' : 'badge-success'; ?> p-2">
                                                        <?php echo ($row['role'] == 1) ? 'ADMIN' : 'USER'; ?>
                                                    </span>
                                                </div>
                                            </div>
                                            <hr>
                                            <p class="mb-1">
                                                <i class="fa fa-key"></i> 
                                                <strong>Password:</strong> 
                                                <span class="text-muted">••••••••</span>
                                                <small class="d-block text-muted">Ketik password baru di atas untuk mengganti</small>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-12">
                                    <hr>
                                    <div class="form-group text-right">
                                        <a href="users.php" class="btn btn-outline-secondary">
                                            <i class="fa fa-times"></i> Batal
                                        </a>
                                        <button type="submit" name="submit" class="btn btn-primary">
                                            <i class="fa fa-save"></i> Update User
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <!-- /Form -->
                    </div>
                    
                    <div class="panel-footer">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="alert alert-warning" style="margin-bottom: 0;">
                                    <i class="fa fa-exclamation-triangle"></i> 
                                    <strong>Catatan:</strong> 
                                    <ul class="mb-0" style="padding-left: 20px;">
                                        <li>Password hanya diganti jika diisi</li>
                                        <li>Username harus unik</li>
                                        <li>Hati-hati saat mengubah role user</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>