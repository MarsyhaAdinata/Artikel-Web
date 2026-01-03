<?php
include "db/config.php";
session_start();

// Jika sudah login, redirect sesuai role
if (isset($_SESSION["username"])) {
    if ($_SESSION["user_role"] == 1) {
        header("Location: post.php");
        exit;
    } elseif ($_SESSION["user_role"] == 2) {
        header("Location: author.php");
        exit;
    }
}
?>

<!doctype html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css" />
    <link rel="stylesheet" href="font/font-awesome-4.7.0/css/font-awesome.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .form-center-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 90vh;
        }
        .form-center-card {
            width: 100%;
            max-width: 420px;
        }
        .form-center-card:hover {
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: box-shadow 0.3s ease;
        }
    </style>
</head>

<body style="background-color:#f4f6f9;">
<div class="container-fluid">
    <div class="form-center-container">
        <div class="form-center-card">
            <div class="card p-4 shadow-sm" style="border-radius:12px;">
                <img src="images/atasan.jpeg" alt="Logo" style="width:100%; height:auto; display:block; margin-bottom:20px; border-radius:8px;">

                <h3 class="text-center mb-2" style="font-weight:600;">Login</h3>
                <p class="text-center text-muted mb-4">Masuk ke akun Anda untuk melanjutkan</p>

                <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
                    <div class="form-group mb-3">
                        <label for="username">Nama Pengguna</label>
                        <input type="text" id="username" name="username" class="form-control" placeholder="Masukkan username" required>
                    </div>

                    <div class="form-group mb-4">
                        <label for="password">Kata Sandi</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan kata sandi" required>
                    </div>

                    <button type="submit" name="login" class="btn btn-success btn-block" style="border-radius:8px; padding:10px;">
                        <i class="fa fa-sign-in mr-2"></i> Login
                    </button>
                </form>

                <div class="text-center mt-3" style="font-size:14px; color:#555;">
                    Belum punya akun? <a href="register.php" style="font-weight:600; color:#007bff; text-decoration:none;">Daftar Sekarang</a>
                </div>

                <?php
                if (isset($_POST['login'])) {
                    $username = mysqli_real_escape_string($conn, $_POST['username']);
                    $password = mysqli_real_escape_string($conn, $_POST['password']);

                    $sql = "SELECT user_id, username, role 
                            FROM `user` 
                            WHERE username='$username' AND password='$password'";
                    $result = mysqli_query($conn, $sql) or die("Query Failed: " . mysqli_error($conn));

                    if (mysqli_num_rows($result) > 0) {
                        $row = mysqli_fetch_assoc($result);

                        // role check
                        if ($row['role'] == 1) {
                            $_SESSION["username"]  = $row['username'];
                            $_SESSION["user_id"]   = $row['user_id'];
                            $_SESSION["user_role"] = $row['role'];
                            header("Location: post.php");
                            exit;

                        } elseif ($row['role'] == 2) {
                            $_SESSION["username"]  = $row['username'];
                            $_SESSION["user_id"]   = $row['user_id'];
                            $_SESSION["user_role"] = $row['role'];
                            header("Location: author.php");
                            exit;

                        } else {
                            echo '<div class="alert alert-warning mt-3 text-center">
                                    <i class="fa fa-ban mr-2"></i>
                                    Tidak ada akses untuk akun ini.
                                  </div>';
                        }

                    } else {
                        echo '<div class="alert alert-danger mt-3 text-center">
                                <i class="fa fa-exclamation-circle mr-2"></i>
                                Akun tidak ditemukan.
                              </div>';
                    }
                }
                ?>
            </div>
        </div>
    </div>
</div>
</body>
</html>
