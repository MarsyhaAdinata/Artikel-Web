<?php 
include "db/config.php";
include "header-author.php";
?>

<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <div class="row">
                            <div class="col-md-6">
                                <h3 class="panel-title"><i class="fa fa-plus-circle"></i> Tambahkan Artikel Baru</h3>
                            </div>
                            <div class="col-md-6 text-right">
                                <a href="author.php" class="btn btn-default btn-xs">
                                    <i class="fa fa-arrow-left"></i> Kembali
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="panel-body">
                        <!-- Form dalam 1 box -->
                        <form action="save-author.php" method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="post_title" class="control-label">Judul Artikel <span class="text-danger">*</span></label>
                                        <input type="text" name="post_title" class="form-control" 
                                               autocomplete="off" required 
                                               placeholder="Masukkan judul artikel">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label for="exampleInputPassword1" class="control-label">Kategori <span class="text-danger">*</span></label>
                                        <select name="category" class="form-control" required>
                                            <option value="">-- Pilih Kategori --</option>
                                            <?php
                                            $sql = "SELECT * FROM `category` ORDER BY category_name";
                                            $result = mysqli_query($conn, $sql) or die("Query failed.");
                                        
                                            if (mysqli_num_rows($result) > 0) {
                                                while ($row = mysqli_fetch_assoc($result)) {
                                                    echo "<option value='{$row['category_id']}'>{$row['category_name']}</option>";
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="exampleInputPassword1" class="control-label">Gambar Utama <span class="text-danger">*</span></label>
                                        <input type="file" name="fileToUpload" class="form-control-file" required>
                                        <small class="text-muted">Format: JPG, PNG | Max: 2MB</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="postdesc" class="control-label">Isi Konten <span class="text-danger">*</span></label>
                                        <textarea name="postdesc" class="form-control" rows="8" 
                                                  placeholder="Tulis konten artikel Anda di sini..." required></textarea>
                                        <small class="text-muted">Gunakan format HTML untuk styling teks</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-12">
                                    <hr>
                                    <div class="form-group text-right">
                                        <button type="reset" class="btn btn-default">
                                            <i class="fa fa-refresh"></i> Reset Form
                                        </button>
                                        <button type="submit" name="submit" class="btn btn-primary">
                                            <i class="fa fa-save"></i> Simpan Artikel
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <!--/Form -->
                    </div>
                    
                    <div class="panel-footer">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="alert alert-info" style="margin-bottom: 0;">
                                    <i class="fa fa-info-circle"></i> 
                                    <strong>Tips:</strong> Pastikan data yang diisi sudah benar sebelum disimpan.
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