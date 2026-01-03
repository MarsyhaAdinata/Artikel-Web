<?php
include "header.php";
include "db/config.php";

// Cek role, hanya admin yang bisa akses
if ($_SESSION["user_role"] == '0') {
    header("Location: post.php");
    exit();
}

// Proses tambah user
if (isset($_POST['save'])) {
    $fname = mysqli_real_escape_string($conn, $_POST['fname']);
    $lname = mysqli_real_escape_string($conn, $_POST['lname']);
    $user = mysqli_real_escape_string($conn, $_POST['user']);
    $password = mysqli_real_escape_string($conn, $_POST['password']); // TANPA md5()
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    // Cek username sudah ada atau belum
    $sql = "SELECT username FROM `user` WHERE username = '$user'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $error = "Username '$user' sudah digunakan. Silakan pilih username lain.";
    } else {
        $sql1 = "INSERT INTO `user`(`first_name`, `last_name`, `username`, `password`, `role`) 
                 VALUES ('$fname', '$lname', '$user', '$password', '$role')"; // Password tanpa hash

        if (mysqli_query($conn, $sql1)) {
            header("Location: users.php?success=User+berhasil+ditambahkan");
            exit();
        } else {
            $error = "Gagal menambahkan user: " . mysqli_error($conn);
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
                                    <i class="fa fa-user-plus"></i> Tambahkan User Baru
                                </h3>
                            </div>
                            <div class="col-md-6 text-right">
                                <a href="users.php" class="btn btn-default btn-xs">
                                    <i class="fa fa-arrow-left"></i> Kembali
                                </a>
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
                        <form action="" method="POST" autocomplete="off">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label">First Name <span class="text-danger">*</span></label>
                                        <input type="text" name="fname" class="form-control" 
                                               placeholder="Nama depan" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label">Last Name <span class="text-danger">*</span></label>
                                        <input type="text" name="lname" class="form-control" 
                                               placeholder="Nama belakang" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="control-label">Username <span class="text-danger">*</span></label>
                                        <input type="text" name="user" class="form-control" 
                                               placeholder="Username untuk login" required>
                                        <small class="form-text text-muted">Username harus unik</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label">Password <span class="text-danger">*</span></label>
                                        <input type="password" name="password" class="form-control" 
                                               placeholder="Password" required>
                                        <small class="form-text text-muted">Password akan disimpan apa adanya</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label">User Role <span class="text-danger">*</span></label>
                                        <select class="form-control" name="role" required>
                                            <option value="0">Author</option>
                                            <option value="1">Admin</option>
                                        </select>
                                        <small class="form-text text-muted">
                                            Admin: Akses penuh<br>
                                            Author: Hanya bisa membuat post
                                        </small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-12">
                                    <hr>
                                    <div class="form-group text-right">
                                        <button type="reset" class="btn btn-outline-secondary">
                                            <i class="fa fa-refresh"></i> Reset
                                        </button>
                                        <button type="submit" name="save" class="btn btn-primary">
                                            <i class="fa fa-save"></i> Simpan User
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <!-- Form End-->
                    </div>
                    
                    <div class="panel-footer">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="alert alert-info" style="margin-bottom: 0;">
                                    <i class="fa fa-info-circle"></i> 
                                    <strong>Informasi:</strong> Password disimpan tanpa enkripsi di database.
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