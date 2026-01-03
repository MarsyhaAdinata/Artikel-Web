<?php
include "db/config.php";

// Proses tambah kategori
if (isset($_POST['save'])) {
    $cat = mysqli_real_escape_string($conn, $_POST['cat']);
    
    // Cek apakah kategori sudah ada
    $check_sql = "SELECT * FROM `category` WHERE LOWER(category_name) = LOWER('$cat')";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (mysqli_num_rows($check_result) > 0) {
        $error = '<div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> Kategori sudah ada.</div>';
    } else {
        $sql1 = "INSERT INTO `category`(`category_name`) VALUES ('$cat')"; 
        
        if (mysqli_query($conn, $sql1)) {
            header("Location: category.php?success=1");
            exit();
        } else {
            $error = '<div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> Gagal menambahkan.</div>';
        }
    }
}
include "header.php";
?>

<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-md-offset-3">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title text-center">
                            <i class="fa fa-folder-plus"></i> Tambahkan Kategori Baru
                        </h3>
                    </div>
                    
                    <div class="panel-body">
                        <?php if (isset($error)) echo $error; ?>
                        
                        <form action="" method="POST" autocomplete="off">
                            <div class="form-group">
                                <label for="category_name">Nama Kategori</label>
                                <input type="text" name="cat" id="category_name" class="form-control" 
                                       placeholder="Masukkan nama kategori" 
                                       required>
                            </div>
                            
                            <div class="form-group text-center mt-4">
                                <a href="category.php" class="btn btn-default">
                                    <i class="fa fa-times"></i> Batal
                                </a>
                                <button type="submit" name="save" class="btn btn-primary">
                                    <i class="fa fa-save"></i> Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>