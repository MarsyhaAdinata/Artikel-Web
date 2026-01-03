<?php
// PASTIKAN TIDAK ADA OUTPUT SEBELUM INI
// Tidak boleh ada spasi, HTML, atau echo apapun

ob_start(); // Mulai output buffering - SOLUSI CEPAT

include "db/config.php";
include "header.php";

$category_id = $_GET['id'];

// Ambil data kategori
$sql = "SELECT * FROM `category` WHERE category_id = '$category_id'";
$result = mysqli_query($conn, $sql) or die("Query failed.");

if (mysqli_num_rows($result) == 0) {
    header("Location: category.php");
    exit();
}

$row = mysqli_fetch_assoc($result);

// Proses update
if (isset($_POST['submit'])) {
    $cat_name = mysqli_real_escape_string($conn, $_POST['cat_name']);
    
    // Cek apakah nama sudah ada (selain kategori ini)
    $check_sql = "SELECT * FROM `category` WHERE LOWER(category_name) = LOWER('$cat_name') AND category_id != '$category_id'";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (mysqli_num_rows($check_result) > 0) {
        $error = "Kategori '$cat_name' sudah ada.";
    } else {
        $update_sql = "UPDATE `category` SET `category_name` = '$cat_name' WHERE category_id = '$category_id'";
        
        if (mysqli_query($conn, $update_sql)) {
            ob_end_clean(); // Bersihkan semua output sebelum header
            header("Location: category.php");
            exit();
        }
    }
}
?>

<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-md-offset-3">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title text-center">
                            <i class="fa fa-edit"></i> Edit Kategori
                        </h3>
                    </div>
                    
                    <div class="panel-body">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger">
                                <i class="fa fa-exclamation-circle"></i> <?php echo $error; ?>
                            </div>
                        <?php endif; ?>
                        
                        <form action="" method="POST">
                            <div class="form-group">
                                <label>Nama Kategori</label>
                                <input type="text" name="cat_name" class="form-control" 
                                       value="<?php echo htmlspecialchars($row['category_name']); ?>" 
                                       required>
                            </div>
                            
                            <div class="form-group text-center mt-4">
                                <a href="category.php" class="btn btn-default">
                                    <i class="fa fa-times"></i> Batal
                                </a>
                                <button type="submit" name="submit" class="btn btn-primary">
                                    <i class="fa fa-save"></i> Update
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