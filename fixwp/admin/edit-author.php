<?php
include "db/config.php";
include "header-author.php";

$post_id = $_GET['id'];

$sql = "SELECT post.post_id, post.title, post.description, post.post_img, 
               post.post_date, category.category_name, post.category 
        FROM post 
        LEFT JOIN category ON post.category = category.category_id 
        LEFT JOIN user ON post.author = user.user_id 
        WHERE post.post_id = $post_id";

$result = mysqli_query($conn, $sql) or die("Query failed.");

if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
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
                                    <i class="fa fa-edit"></i> Edit Artikel
                                </h3>
                            </div>
                            <div class="col-md-6 text-right">
                                <small class="text-light">
                                    ID: #<?php echo $row['post_id']; ?> | 
                                    <?php echo date('d M Y', strtotime($row['post_date'])); ?>
                                </small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="panel-body">
                        <!-- Form dalam 1 box -->
                        <form action="save-update-post-author.php" method="POST" enctype="multipart/form-data" autocomplete="off">
                            <input type="hidden" name="post_id" value="<?php echo $row['post_id']; ?>">
                            
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="post_title" class="control-label">Judul Artikel <span class="text-danger">*</span></label>
                                        <input type="text" name="post_title" class="form-control" 
                                               id="exampleInputUsername" 
                                               value="<?php echo htmlspecialchars($row['title']); ?>" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label for="category" class="control-label">Kategori <span class="text-danger">*</span></label>
                                        <select class="form-control" name="category" required>
                                            <option value="">-- Pilih Kategori --</option>
                                            <?php
                                            $sql1 = "SELECT * FROM `category` ORDER BY category_name";
                                            $result1 = mysqli_query($conn, $sql1) or die("Query failed.");

                                            if (mysqli_num_rows($result1) > 0) {
                                                while ($row1 = mysqli_fetch_assoc($result1)) {
                                                    $selected = ($row['category'] == $row1['category_id']) ? "selected" : "";
                                                    echo "<option {$selected} value='{$row1['category_id']}'>{$row1['category_name']}</option>";
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label">Gambar Saat Ini</label>
                                        <?php if (!empty($row['post_img'])): ?>
                                            <div class="text-center">
                                                <img src="upload/<?php echo $row['post_img']; ?>" 
                                                     class="img-thumbnail" 
                                                     style="max-height: 100px;">
                                                <p class="text-muted small mt-1"><?php echo $row['post_img']; ?></p>
                                            </div>
                                        <?php else: ?>
                                            <p class="text-muted">Tidak ada gambar</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="new-image" class="control-label">Ubah Gambar</label>
                                        <div class="input-group">
                                            <div class="custom-file">
                                                <input type="file" name="new-image" class="custom-file-input" id="new-image">
                                                <label class="custom-file-label" for="new-image">
                                                    <?php echo empty($row['post_img']) ? 'Pilih file gambar' : 'Ganti gambar'; ?>
                                                </label>
                                            </div>
                                        </div>
                                        <input type="hidden" name="old-image" value="<?php echo $row['post_img']; ?>">
                                        <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengganti gambar</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="postdesc" class="control-label">Isi Konten <span class="text-danger">*</span></label>
                                        <textarea name="postdesc" class="form-control" rows="8" required><?php echo htmlspecialchars($row['description']); ?></textarea>
                                        <small class="form-text text-muted">Anda dapat menggunakan format HTML untuk styling teks</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-12">
                                    <hr>
                                    <div class="form-group text-right">
                                        <a href="author.php" class="btn btn-default">
                                            <i class="fa fa-times"></i> Batal
                                        </a>
                                        <button type="submit" name="submit" class="btn btn-warning">
                                            <i class="fa fa-save"></i> Update Artikel
                                        </button>
                                        <a href="author.php?delete=<?php echo $row['post_id']; ?>" 
                                           class="btn btn-danger"
                                           onclick="return confirm('Yakin ingin menghapus artikel ini?')">
                                            <i class="fa fa-trash"></i> Hapus
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <!--/Form -->
                    </div>
                    
                    <div class="panel-footer">
                        <div class="row">
                            <div class="col-md-6">
                                <small class="text-muted">
                                    <i class="fa fa-info-circle"></i> 
                                    Artikel terakhir diupdate: <?php echo date('d F Y H:i'); ?>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Untuk custom file input
document.getElementById('new-image').addEventListener('change', function(e) {
    var fileName = e.target.files[0] ? e.target.files[0].name : 'Pilih file gambar';
    var label = e.target.nextElementSibling;
    label.innerText = fileName;
});
</script>

<?php
} else {
    echo '<div class="container mt-5">';
    echo '<div class="alert alert-danger text-center">';
    echo '<h4><i class="fa fa-exclamation-triangle"></i> Artikel Tidak Ditemukan</h4>';
    echo '<p>Artikel yang Anda cari tidak ditemukan atau telah dihapus.</p>';
    echo '<a href="author.php" class="btn btn-primary">Kembali ke Daftar Artikel</a>';
    echo '</div>';
    echo '</div>';
}

include "footer.php"; 
?>