<?php
// Baris pertama harus session_start()
session_start();

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Roblox Store - Marketplace</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="dist/img/favicon.ico" type="image/x-icon">

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="dist/css/adminlte.min.css">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="dist/css/style.css">
    <style>
        :root {
            --primary: #28a745;
            --secondary: #6c757d;
            --light: #f8f9fa;
            --dark: #343a40;
        }
        
        body {
            background-color: #f5f7fb;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .main-header {
            background: linear-gradient(135deg, #28a745 0%, #218838 100%);
            color: white;
            padding: 15px 0;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .main-header .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .main-header .nav-link {
            color: rgba(255,255,255,0.85);
            font-weight: 500;
        }
        
        .main-header .nav-link:hover,
        .main-header .nav-link.active {
            color: white;
        }
        
        .main-sidebar {
            background-color: var(--dark);
        }
        
        .main-sidebar .brand-link {
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .content-header {
            padding: 15px 0;
        }
        
        .content {
            padding-bottom: 60px;
        }
        
        .main-footer {
            background: var(--dark);
            color: white;
            padding: 15px 0;
        }
        
        /* Mobile menu */
        .mobile-menu {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: white;
            z-index: 1000;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
            display: none;
        }
        
        @media (max-width: 767.98px) {
            .mobile-menu {
                display: block;
            }
        }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <div class="container">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
                
            </ul>

            <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <a href="?module=cart" class="nav-link position-relative">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="badge badge-danger badge-pill position-absolute top-0 start-100 translate-middle" id="cart-count">
                                <?php 
                                if (isset($_SESSION['user_id'])) {
                                    require_once "conf/config.php";
                                    $userId = $_SESSION['user_id'];
                                    $query = "SELECT SUM(quantity) as total FROM cart WHERE user_id = ?";
                                    $stmt = db_prepare($query);
                                    mysqli_stmt_bind_param($stmt, "i", $userId);
                                    mysqli_stmt_execute($stmt);
                                    $result = mysqli_stmt_get_result($stmt);
                                    $row = mysqli_fetch_assoc($result);
                                    echo $row['total'] ?? 0;
                                } else {
                                    echo '0';
                                }
                                ?>
                            </span>
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-user-circle"></i> <?= $_SESSION['username'] ?? 'User' ?>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                            <a class="dropdown-item" href="?module=profile"><i class="fas fa-user me-2"></i> Profil</a>
                            <a class="dropdown-item" href="?module=riwayat"><i class="fas fa-history me-2"></i> Riwayat</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
                        </div>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a href="login.php" class="nav-link">Login</a>
                    </li>
                    <li class="nav-item">
                        <a href="register.php" class="nav-link">Register</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <!-- Brand Logo -->
        <a href="index.php" class="brand-link text-center">
            <span class="brand-text font-weight-light">Roblox Store</span>
        </a>

        <!-- Sidebar -->
        <div class="sidebar">
            <!-- Sidebar Menu -->
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    <?php include "sidebar_menu.php"; ?>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">
                            <?php 
                            $module = $_GET['module'] ?? 'dashboard';
                            echo ucwords(str_replace('_', ' ', $module));
                            ?>
                        </h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="?module=dashboard">Home</a></li>
                            <li class="breadcrumb-item active"><?= ucwords(str_replace('_', ' ', $module)) ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <?php include "content.php"; ?>
            </div>
        </section>
    </div>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <strong>Copyright &copy; <?= date('Y') ?> <a href="#">Roblox Store</a>.</strong> All rights reserved.
                </div>
                <div class="col-md-6 text-right">
                    <div class="float-right d-none d-sm-inline-block">
                        <b>Version</b> 1.0.0
                    </div>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Mobile Menu -->
    <div class="mobile-menu">
        <?php include "mobile_menu.php"; ?>
    </div>
</div>

<!-- REQUIRED SCRIPTS -->
<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
<!-- Bootstrap 5 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Custom Scripts -->
<script>
    $(document).ready(function() {
        // Update cart count periodically
        function updateCartCount() {
            $.ajax({
                url: 'modules/item/get_cart_count.php',
                type: 'GET',
                success: function(count) {
                    $('#cart-count').text(count);
                }
            });
        }
        
        // Update every 30 seconds
        setInterval(updateCartCount, 30000);
        
        // Handle AJAX errors globally
        $(document).ajaxError(function(event, jqxhr, settings, thrownError) {
            console.error("AJAX Error:", settings.url, thrownError);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Terjadi kesalahan saat memproses permintaan'
            });
        });
    });
</script>
</body>
</html>