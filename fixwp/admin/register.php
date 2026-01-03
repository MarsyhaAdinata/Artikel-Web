<?php
include "db/config.php";
session_start();

// Jika sudah login, redirect ke post.php
if (isset($_SESSION["username"])) {
    header("Location: post.php");
    exit;
}

// Proses registrasi
if (isset($_POST['register'])) {
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name  = mysqli_real_escape_string($conn, $_POST['last_name']);
    $username   = mysqli_real_escape_string($conn, $_POST['username']);
    $password   = mysqli_real_escape_string($conn, $_POST['password']);
    $role       = 3; // 

    // cek username sudah ada atau belum
    $check = "SELECT username FROM user WHERE username='$username'";
    $check_result = mysqli_query($conn, $check);

    if (mysqli_num_rows($check_result) > 0) {
        $message = '<div class="alert alert-danger mt-3">Username sudah digunakan.</div>';
    } else {
        $sql = "INSERT INTO user (first_name, last_name, username, password, role)
                VALUES ('$first_name', '$last_name', '$username', '$password', $role)";

        if (mysqli_query($conn, $sql)) {
            $message = '<div class="alert alert-success mt-3">
                            Registrasi berhasil. <a href="index.php">Login sekarang</a>
                        </div>';
        } else {
            $message = '<div class="alert alert-danger mt-3">Registrasi gagal.</div>';
        }
    }
}
?>

<!doctype html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Author</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css" />
    <link rel="stylesheet" href="font/font-awesome-4.7.0/css/font-awesome.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        /* STYLE UNTUK FORM DI TENGAH */
        .form-center-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 90vh; /* Tinggi minimal 90% viewport */
        }
        
        .form-center-card {
            width: 100%;
            max-width: 420px; /* Lebar maksimal form */
        }
        
        /* Efek hover untuk card */
        .form-center-card:hover {
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: box-shadow 0.3s ease;
        }
    </style>
</head>

<body style="background-color:#f4f6f9;">
<div class="container-fluid">
    <!-- KONTAINER UTAMA UNTUK PUSATKAN -->
    <div class="form-center-container">
        <div class="form-center-card">
            <div class="card p-4 shadow-sm" style="border-radius:12px;">

                <!-- Banner Logo Kotak Full-Width -->
                <img src="images/atasan.jpeg" alt="Logo" style="width:100%; height:auto; display:block; margin-bottom:20px; border-radius:8px;">

                <h3 class="text-center mb-2" style="font-weight:600;">Daftar Akun Penulis</h3>
                <p class="text-center text-muted mb-4">Buat akun baru untuk mengelola postingan</p>

                <!-- Form Start -->
                <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
                    <div class="form-group mb-3">
                        <label for="first_name">Nama Depan</label>
                        <input type="text" id="first_name" name="first_name" class="form-control" placeholder="Masukkan nama depan" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="last_name">Nama Belakang</label>
                        <input type="text" id="last_name" name="last_name" class="form-control" placeholder="Masukkan nama belakang" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="username">Nama Pengguna</label>
                        <input type="text" id="username" name="username" class="form-control" placeholder="Masukkan username" required>
                    </div>

                    <div class="form-group mb-4">
                        <label for="password">Kata Sandi</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan kata sandi" required>
                    </div>

                    <button type="submit" name="register" class="btn btn-success btn-block" style="border-radius:8px; padding:10px;">
                        <i class="fa fa-user-plus mr-2"></i> Daftar Sekarang
                    </button>
                </form>
                <!-- /Form End -->

                <div class="text-center mt-3" style="font-size:14px; color:#555;">
                    Sudah punya akun? <a href="index.php" style="font-weight:600; color:#007bff; text-decoration:none;">Masuk</a>
                </div>

                <?php
                if (isset($message)) {
                    echo '<div class="alert alert-info mt-3 text-center">' . $message . '</div>';
                }
                ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>