<?php
ob_start();
include "db/config.php";
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>ADMIN Panel</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css" />
    <link rel="stylesheet" href="../css/font-awesome.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        /* HEADER STYLE - WARNA BIRU #1E90FF */
        #header-admin {
            background: #1E90FF;
            padding: 15px 0;
            border-bottom: 2px solid #187bcd;
        }
        
        .logo {
            height: 50px;
            width: auto;
            max-width: 200px;
        }
        
        .site-title {
            color: white;
            font-size: 24px;
            font-weight: 600;
            text-decoration: none;
            margin: 0;
        }
        
        .site-title:hover {
            color: white;
            text-decoration: none;
            opacity: 0.9;
        }
        
        /* USER INFO STYLE */
        .user-section {
            text-align: right;
        }
        
        .welcome-text {
            top
            color: white;
            font-size: 14px;
            margin-right: 10px;
        }
        
        .username {
            font-weight: 600;
        }
        
        .logout-link {
            color: white;
            text-decoration: none;
            padding: 5px 15px;
            border: 1px solid white;
            border-radius: 3px;
            font-size: 13px;
        }
        
        .logout-link:hover {
            background: white;
            color: #1E90FF;
            text-decoration: none;
        }
        
        /* MENU BAR STYLE */
        #admin-menubar {
            background: white;
            border-bottom: 1px solid #ddd;
            padding: 0;
        }
        
        .admin-menu {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        
        .admin-menu li {
            margin: 0;
        }
        
        .admin-menu a {
            color: #333;
            text-decoration: none;
            padding: 15px 25px;
            display: block;
            font-weight: 500;
        }
        
        .admin-menu a:hover {
            background: #f5f5f5;
            color: #1E90FF;
        }
        
        .admin-menu a.active {
            background: #f5f5f5;
            color: #1E90FF;
            border-bottom: 2px solid #1E90FF;
        }
        
        /* RESPONSIVE */
        @media (max-width: 768px) {
            .logo {
                height: 40px;
            }
            
            .site-title {
                font-size: 20px;
            }
            
            .user-section {
                text-align: left;
                margin-top: 10px;
            }
            
            .admin-menu {
                flex-direction: column;
            }
            
            .admin-menu a {
                padding: 12px 15px;
            }
        }
    </style>
</head>

<body>
    <!-- HEADER -->
    <div id="header-admin">
        <div class="container">
            <div class="row align-items-center">
                <!-- LOGO -->
                <div class="col-md-6 col-lg-4">
                    <?php
                    $sql = "SELECT * FROM `setting`";
                    $result = mysqli_query($conn, $sql) or die("Query failed.");
                    
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            if ($row['logo'] == "") {
                                echo '<a href="index.php" class="site-title">' . $row['websitename'] . '</a>';
                            } else {
                                echo '<a href="index.php" id="logo">
                                        <img src="images/' . $row['logo'] . '" class="logo" alt="' . $row['websitename'] . '">
                                      </a>';
                            }
                        }
                    }
                    ?>
                </div>
                <!-- /LOGO -->
                
                <!-- USER INFO & LOGOUT -->
                <div class="col-md-6 col-lg-8">
                    <div class="user-section" style="display: flex; align-items: center; justify-content: flex-end; gap: 15px; margin-top: 20px;">
                        <span class="welcome-text">
                            Welcome, <span class="username"><?php echo $_SESSION["username"]; ?></span>
                        </span>
                        <a href="logout.php" class="logout-link">
                            Logout
                        </a>
                    </div>
                </div>
                <!-- /USER INFO & LOGOUT -->
            </div>
        </div>
    </div>
    <!-- /HEADER -->
    
    <!-- Menu Bar -->
    <div id="admin-menubar">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <ul class="admin-menu">
                        <li>
                            <a href="post.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'post.php' ? 'active' : ''; ?>">
                                Posts
                            </a>
                        </li>
                        <li>
                            <a href="category.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'category.php' ? 'active' : ''; ?>">
                                Categories
                            </a>
                        </li>
                        <li>
                            <a href="users.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">
                                Users
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- /Menu Bar -->