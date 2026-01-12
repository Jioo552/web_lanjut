<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../index.php');
    exit;
}

include "../conf/config.php";

// Fungsi untuk menangani form tambah coin
if (isset($_POST['add_coin'])) {
    $name = mysqli_real_escape_string($koneksi, $_POST['name']);
    $description = mysqli_real_escape_string($koneksi, $_POST['description']);
    $coin_amount = mysqli_real_escape_string($koneksi, $_POST['coin_amount']);
    $bonus = mysqli_real_escape_string($koneksi, $_POST['bonus']);
    $price = mysqli_real_escape_string($koneksi, $_POST['price']);
    
    $query = "INSERT INTO coins (name, description, coin_amount, bonus, price) 
              VALUES ('$name', '$description', '$coin_amount', '$bonus', '$price')";
    
    if (mysqli_query($koneksi, $query)) {
        $_SESSION['success'] = 'Coin package added successfully!';
    } else {
        $_SESSION['error'] = 'Error adding coin package: ' . mysqli_error($koneksi);
    }
    header('Location: coins.php');
    exit;
}

// Fungsi untuk menangani form edit coin
if (isset($_POST['edit_coin'])) {
    $id = mysqli_real_escape_string($koneksi, $_POST['id']);
    $name = mysqli_real_escape_string($koneksi, $_POST['name']);
    $description = mysqli_real_escape_string($koneksi, $_POST['description']);
    $coin_amount = mysqli_real_escape_string($koneksi, $_POST['coin_amount']);
    $bonus = mysqli_real_escape_string($koneksi, $_POST['bonus']);
    $price = mysqli_real_escape_string($koneksi, $_POST['price']);
    
    $query = "UPDATE coins SET 
              name = '$name', 
              description = '$description', 
              coin_amount = '$coin_amount', 
              bonus = '$bonus', 
              price = '$price'
              WHERE id = $id";
    
    if (mysqli_query($koneksi, $query)) {
        $_SESSION['success'] = 'Coin package updated successfully!';
    } else {
        $_SESSION['error'] = 'Error updating coin package: ' . mysqli_error($koneksi);
    }
    header('Location: coins.php');
    exit;
}

// Fungsi untuk menghapus coin
if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['delete']);
    
    $query = "DELETE FROM coins WHERE id = $id";
    if (mysqli_query($koneksi, $query)) {
        $_SESSION['success'] = 'Coin package deleted successfully!';
    } else {
        $_SESSION['error'] = 'Error deleting coin package: ' . mysqli_error($koneksi);
    }
    header('Location: coins.php');
    exit;
}

// Fungsi untuk menambahkan ke keranjang
if (isset($_POST['add_to_cart'])) {
    $user_id = $_SESSION['user']['id'];
    $coin_id = mysqli_real_escape_string($koneksi, $_POST['coin_id']);
    $quantity = mysqli_real_escape_string($koneksi, $_POST['quantity']);
    
    // Cek apakah item sudah ada di keranjang
    $check_query = "SELECT * FROM coin_cart WHERE user_id = $user_id AND coin_id = $coin_id";
    $check_result = mysqli_query($koneksi, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        // Update quantity jika sudah ada
        $update_query = "UPDATE coin_cart SET quantity = quantity + $quantity 
                         WHERE user_id = $user_id AND coin_id = $coin_id";
        mysqli_query($koneksi, $update_query);
    } else {
        // Tambahkan ke keranjang jika belum ada
        $insert_query = "INSERT INTO coin_cart (user_id, coin_id, quantity) 
                         VALUES ($user_id, $coin_id, $quantity)";
        mysqli_query($koneksi, $insert_query);
    }
    
    $_SESSION['success'] = 'Coin package added to cart!';
    header('Location: coins.php');
    exit;
}

// Fungsi untuk menghapus item dari keranjang
if (isset($_GET['remove_from_cart'])) {
    $cart_id = mysqli_real_escape_string($koneksi, $_GET['remove_from_cart']);
    $user_id = $_SESSION['user']['id'];
    
    $query = "DELETE FROM coin_cart WHERE id = $cart_id AND user_id = $user_id";
    mysqli_query($koneksi, $query);
    
    $_SESSION['success'] = 'Item removed from cart!';
    header('Location: coins.php');
    exit;
}

// Fungsi untuk checkout
if (isset($_POST['checkout'])) {
    $user_id = $_SESSION['user']['id'];
    
    // Hitung total
    $total = 0;
    $cart_query = "SELECT c.*, coins.price 
                   FROM coin_cart c 
                   JOIN coins ON c.coin_id = coins.id 
                   WHERE c.user_id = $user_id";
    $cart_result = mysqli_query($koneksi, $cart_query);
    
    while ($item = mysqli_fetch_assoc($cart_result)) {
        $total += $item['price'] * $item['quantity'];
    }
    
    // Simpan ke dalam log transaksi (bisa diperluas dengan tabel orders)
    $log_query = "INSERT INTO coin_orders (user_id, total) VALUES ($user_id, $total)";
    mysqli_query($koneksi, $log_query);
    
    // Kosongkan keranjang
    $clear_cart = "DELETE FROM coin_cart WHERE user_id = $user_id";
    mysqli_query($koneksi, $clear_cart);
    
    $_SESSION['success'] = 'Checkout successful! Coins have been added to your account.';
    header('Location: coins.php');
    exit;
}

// Buat tabel coin_orders jika belum ada
$create_orders_table = "
CREATE TABLE IF NOT EXISTS `coin_orders` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `total` DECIMAL(10,2) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";

mysqli_query($koneksi, $create_orders_table);

// Ambil data coins
$query = "SELECT * FROM coins ORDER BY created_at DESC";
$coins_result = mysqli_query($koneksi, $query);

// Ambil data keranjang
$user_id = $_SESSION['user']['id'];
$cart_query = "SELECT c.id AS cart_id, c.quantity, coins.* 
               FROM coin_cart c 
               JOIN coins ON c.coin_id = coins.id 
               WHERE c.user_id = $user_id";
$cart_result = mysqli_query($koneksi, $cart_query);

// Hitung total keranjang
$cart_total = 0;
$cart_items = [];
while ($item = mysqli_fetch_assoc($cart_result)) {
    $cart_items[] = $item;
    $cart_total += $item['price'] * $item['quantity'];
}

// Hitung jumlah item di keranjang
$cart_count = count($cart_items);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Grow a Garden Store | Coins</title>

  <!-- Favicon -->
  <link rel="shortcut icon" href="../assets/img/logo-blue.ico" type="image/x-icon">
  
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <style>
    :root {
      --primary-green: #4CAF50;
      --secondary-green: #8BC34A;
      --dark-green: #2E7D32;
      --light-green: #E8F5E9;
    }
    
    .bg-green {
      background-color: var(--primary-green) !important;
    }
    
    .bg-light-green {
      background-color: var(--light-green) !important;
    }
    
    .text-green {
      color: var(--primary-green) !important;
    }
    
    .brand-link {
      background-color: var(--dark-green) !important;
    }
    
    .brand-link .brand-text {
      font-weight: 600;
    }
    
    .main-sidebar {
      background-color: var(--dark-green) !important;
    }
    
    .nav-sidebar > .nav-item > .nav-link.active {
      background-color: var(--primary-green);
    }
    
    .nav-treeview > .nav-item > .nav-link.active {
      background-color: rgba(255,255,255,0.1);
    }
    
    .btn-green {
      background-color: var(--primary-green);
      border-color: var(--primary-green);
      color: white;
    }
    
    .btn-green:hover {
      background-color: var(--dark-green);
      border-color: var(--dark-green);
      color: white;
    }
    
    .coin-card {
      transition: transform 0.3s, box-shadow 0.3s;
      border: 1px solid #eaeaea;
      border-top: 4px solid #FFD700;
    }
    
    .coin-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    
    .coin-icon {
      font-size: 3rem;
      color: #FFD700;
      margin-bottom: 15px;
    }
    
    .cart-badge {
      position: absolute;
      top: -5px;
      right: -5px;
      border-radius: 50%;
      background: red;
      color: white;
      font-size: 12px;
      width: 20px;
      height: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    
    .cart-item-image {
      width: 60px;
      height: 60px;
      object-fit: cover;
      border-radius: 4px;
    }
    
    .modal-lg-custom {
      max-width: 800px;
    }
    
    .cart-summary {
      background-color: var(--light-green);
      border-radius: 8px;
      padding: 20px;
    }
    
    .bonus-badge {
      position: absolute;
      top: 10px;
      right: 10px;
      background-color: #17a2b8;
      color: white;
      padding: 3px 8px;
      border-radius: 15px;
      font-size: 12px;
      font-weight: bold;
    }
    
    .value-badge {
      background-color: #6c757d;
      color: white;
      padding: 3px 8px;
      border-radius: 15px;
      font-size: 12px;
      margin-left: 5px;
    }
  </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="index.php" class="nav-link">Dashboard</a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="coins.php" class="nav-link active">Coins</a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <!-- Cart dropdown -->
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="fas fa-shopping-cart"></i>
          <?php if ($cart_count > 0): ?>
            <span class="cart-badge"><?php echo $cart_count; ?></span>
          <?php endif; ?>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <span class="dropdown-item dropdown-header"><?php echo $cart_count; ?> Item(s) in Cart</span>
          <div class="dropdown-divider"></div>
          
          <?php if ($cart_count > 0): ?>
            <?php foreach ($cart_items as $item): ?>
              <div class="dropdown-item">
                <div class="media">
                  <div class="mr-3">
                    <i class="fas fa-coins fa-2x text-warning"></i>
                  </div>
                  <div class="media-body">
                    <h3 class="dropdown-item-title">
                      <?php echo $item['name']; ?>
                      <span class="float-right text-sm text-green">$<?php echo number_format($item['price'], 2); ?></span>
                    </h3>
                    <p class="text-sm">Quantity: <?php echo $item['quantity']; ?></p>
                  </div>
                </div>
              </div>
              <div class="dropdown-divider"></div>
            <?php endforeach; ?>
            <a href="#" class="dropdown-item dropdown-footer" data-toggle="modal" data-target="#cartModal">
              View Cart & Checkout
            </a>
          <?php else: ?>
            <div class="dropdown-item text-center">
              <p>Your cart is empty</p>
            </div>
          <?php endif; ?>
        </div>
      </li>
      
      <li class="nav-item">
        <a class="nav-link" href="logout.php" role="button">
          <i class="fas fa-sign-out-alt"></i> Logout
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index.php" class="brand-link text-center">
      <span class="brand-text font-weight-light">Grow a Garden Store</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block"><?php echo $_SESSION['user']['nama']; ?></a>
          <small><?php echo ucfirst($_SESSION['user']['role']); ?></small>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item">
            <a href="index.php" class="nav-link">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>
          
          <li class="nav-item">
            <a href="pets.php" class="nav-link">
              <i class="nav-icon fas fa-paw"></i>
              <p>Pets</p>
            </a>
          </li>
          
          <li class="nav-item">
            <a href="coins.php" class="nav-link active">
              <i class="nav-icon fas fa-coins"></i>
              <p>Coins</p>
            </a>
          </li>
          
          <li class="nav-item">
            <a href="items.php" class="nav-link">
              <i class="nav-icon fas fa-seedling"></i>
              <p>Other Items</p>
            </a>
          </li>
          
          <li class="nav-item">
            <a href="reports.php" class="nav-link">
              <i class="nav-icon fas fa-chart-bar"></i>
              <p>Reports</p>
            </a>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Coin Packages</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <li class="breadcrumb-item active">Coins</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Notifikasi -->
        <?php if (isset($_SESSION['success'])): ?>
          <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <h5><i class="icon fas fa-check"></i> Success!</h5>
            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
          </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
          <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <h5><i class="icon fas fa-ban"></i> Error!</h5>
            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
          </div>
        <?php endif; ?>
        
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Coin Packages</h3>
                
                <?php if ($_SESSION['user']['role'] == 'admin'): ?>
                  <div class="card-tools">
                    <button type="button" class="btn btn-green" data-toggle="modal" data-target="#addCoinModal">
                      <i class="fas fa-plus"></i> Add New Package
                    </button>
                  </div>
                <?php endif; ?>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <div class="row">
                  <?php while ($coin = mysqli_fetch_assoc($coins_result)): ?>
                    <div class="col-md-4 mb-4">
                      <div class="card coin-card h-100">
                        <div class="card-body text-center position-relative">
                          <?php if ($coin['bonus'] > 0): ?>
                            <span class="bonus-badge">+<?php echo $coin['bonus']; ?>% Bonus</span>
                          <?php endif; ?>
                          
                          <div class="coin-icon">
                            <i class="fas fa-coins"></i>
                          </div>
                          
                          <h3 class="card-title"><?php echo $coin['name']; ?></h3>
                          
                          <div class="d-flex justify-content-center align-items-center mb-3">
                            <h2 class="text-warning mb-0"><?php echo number_format($coin['coin_amount']); ?></h2>
                            <span class="value-badge">Coins</span>
                          </div>
                          
                          <?php if ($coin['bonus'] > 0): ?>
                            <div class="alert alert-success">
                              <i class="fas fa-gift mr-1"></i> 
                              Get <?php echo number_format($coin['coin_amount'] * $coin['bonus'] / 100); ?> bonus coins!
                            </div>
                          <?php endif; ?>
                          
                          <p class="card-text"><?php echo $coin['description']; ?></p>
                          
                          <div class="d-flex justify-content-between align-items-center mt-4">
                            <h4 class="text-green mb-0">$<?php echo number_format($coin['price'], 2); ?></h4>
                            <div>
                              <?php if ($_SESSION['user']['role'] == 'admin'): ?>
                                <button class="btn btn-sm btn-info" data-toggle="modal" 
                                        data-target="#editCoinModal<?php echo $coin['id']; ?>">
                                  <i class="fas fa-edit"></i>
                                </button>
                                <a href="coins.php?delete=<?php echo $coin['id']; ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Are you sure you want to delete this coin package?')">
                                  <i class="fas fa-trash"></i>
                                </a>
                              <?php else: ?>
                                <button class="btn btn-sm btn-green" data-toggle="modal" 
                                        data-target="#detailModal<?php echo $coin['id']; ?>">
                                  <i class="fas fa-shopping-cart"></i> Buy
                                </button>
                              <?php endif; ?>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    
                    <!-- Detail Modal -->
                    <div class="modal fade" id="detailModal<?php echo $coin['id']; ?>">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h4 class="modal-title"><?php echo $coin['name']; ?></h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body">
                            <div class="text-center">
                              <div class="coin-icon mb-3">
                                <i class="fas fa-coins fa-3x"></i>
                              </div>
                              
                              <h3 class="text-warning"><?php echo number_format($coin['coin_amount']); ?> Coins</h3>
                              
                              <?php if ($coin['bonus'] > 0): ?>
                                <div class="alert alert-success mt-3">
                                  <h4>
                                    <i class="fas fa-gift mr-1"></i> 
                                    Bonus: +<?php echo $coin['bonus']; ?>%
                                  </h4>
                                  <p class="mb-0">
                                    Get extra <?php echo number_format($coin['coin_amount'] * $coin['bonus'] / 100); ?> coins!
                                  </p>
                                </div>
                              <?php endif; ?>
                              
                              <p class="mt-3"><?php echo $coin['description']; ?></p>
                              
                              <h3 class="text-green mt-4">$<?php echo number_format($coin['price'], 2); ?></h3>
                              
                              <hr>
                              <form method="POST" action="coins.php">
                                <input type="hidden" name="coin_id" value="<?php echo $coin['id']; ?>">
                                <div class="form-group">
                                  <label>Quantity</label>
                                  <input type="number" name="quantity" class="form-control" value="1" min="1" required>
                                </div>
                                <button type="submit" name="add_to_cart" class="btn btn-green btn-block">
                                  <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                              </form>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    
                    <!-- Edit Modal (for admin) -->
                    <?php if ($_SESSION['user']['role'] == 'admin'): ?>
                      <div class="modal fade" id="editCoinModal<?php echo $coin['id']; ?>">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h4 class="modal-title">Edit Coin Package: <?php echo $coin['name']; ?></h4>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>
                            <form method="POST" action="coins.php">
                              <input type="hidden" name="id" value="<?php echo $coin['id']; ?>">
                              <div class="modal-body">
                                <div class="form-group">
                                  <label>Package Name</label>
                                  <input type="text" name="name" class="form-control" 
                                         value="<?php echo $coin['name']; ?>" required>
                                </div>
                                <div class="form-group">
                                  <label>Description</label>
                                  <textarea name="description" class="form-control" rows="2" required><?php echo $coin['description']; ?></textarea>
                                </div>
                                <div class="row">
                                  <div class="col-md-6">
                                    <div class="form-group">
                                      <label>Coin Amount</label>
                                      <input type="number" name="coin_amount" class="form-control" 
                                             value="<?php echo $coin['coin_amount']; ?>" min="1" required>
                                    </div>
                                  </div>
                                  <div class="col-md-6">
                                    <div class="form-group">
                                      <label>Bonus Percentage</label>
                                      <input type="number" name="bonus" class="form-control" 
                                             value="<?php echo $coin['bonus']; ?>" min="0" max="100">
                                      <small class="form-text text-muted">Extra coins percentage (0-100)</small>
                                    </div>
                                  </div>
                                </div>
                                <div class="form-group">
                                  <label>Price ($)</label>
                                  <input type="number" name="price" class="form-control" 
                                         value="<?php echo $coin['price']; ?>" step="0.01" min="0" required>
                                </div>
                              </div>
                              <div class="modal-footer justify-content-between">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                                <button type="submit" name="edit_coin" class="btn btn-primary">Save Changes</button>
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    <?php endif; ?>
                  <?php endwhile; ?>
                  
                  <?php if (mysqli_num_rows($coins_result) == 0): ?>
                    <div class="col-12 text-center py-5">
                      <i class="fas fa-coins fa-5x text-warning mb-3"></i>
                      <h4>No coin packages available</h4>
                      <p>Add your first coin package to start selling</p>
                      <?php if ($_SESSION['user']['role'] == 'admin'): ?>
                        <button class="btn btn-green" data-toggle="modal" data-target="#addCoinModal">
                          <i class="fas fa-plus"></i> Add New Package
                        </button>
                      <?php endif; ?>
                    </div>
                  <?php endif; ?>
                </div>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
        </div>
      </div><!--/. container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <!-- Main Footer -->
  <footer class="main-footer">
    <strong>Copyright &copy; <?php echo date('Y'); ?> Grow a Garden Store.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b>Version</b> 1.0.0
    </div>
  </footer>
</div>
<!-- ./wrapper -->

<!-- Add Coin Modal -->
<div class="modal fade" id="addCoinModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Add New Coin Package</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form method="POST" action="coins.php">
        <div class="modal-body">
          <div class="form-group">
            <label>Package Name</label>
            <input type="text" name="name" class="form-control" placeholder="e.g. Bronze Coin Pack" required>
          </div>
          <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="2" placeholder="Describe the package" required></textarea>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Coin Amount</label>
                <input type="number" name="coin_amount" class="form-control" placeholder="e.g. 1000" min="1" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Bonus Percentage</label>
                <input type="number" name="bonus" class="form-control" placeholder="e.g. 10" min="0" max="100">
                <small class="form-text text-muted">Extra coins percentage (0-100)</small>
              </div>
            </div>
          </div>
          <div class="form-group">
            <label>Price ($)</label>
            <input type="number" name="price" class="form-control" placeholder="e.g. 4.99" step="0.01" min="0" required>
          </div>
        </div>
        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
          <button type="submit" name="add_coin" class="btn btn-green">Add Package</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Cart Modal -->
<div class="modal fade" id="cartModal">
  <div class="modal-dialog modal-lg modal-lg-custom">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Shopping Cart</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-8">
            <?php if ($cart_count > 0): ?>
              <div class="table-responsive">
                <table class="table table-hover">
                  <thead>
                    <tr>
                      <th>Package</th>
                      <th>Coins</th>
                      <th>Price</th>
                      <th>Quantity</th>
                      <th>Total</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($cart_items as $item): ?>
                      <tr>
                        <td>
                          <div class="d-flex align-items-center">
                            <div class="mr-3">
                              <i class="fas fa-coins fa-2x text-warning"></i>
                            </div>
                            <div>
                              <h6 class="mb-0"><?php echo $item['name']; ?></h6>
                              <?php if ($item['bonus'] > 0): ?>
                                <small class="text-success">
                                  +<?php echo $item['bonus']; ?>% bonus
                                </small>
                              <?php endif; ?>
                            </div>
                          </div>
                        </td>
                        <td><?php echo number_format($item['coin_amount']); ?></td>
                        <td>$<?php echo number_format($item['price'], 2); ?></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                        <td>
                          <a href="coins.php?remove_from_cart=<?php echo $item['cart_id']; ?>" 
                             class="btn btn-sm btn-danger">
                            <i class="fas fa-trash"></i>
                          </a>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            <?php else: ?>
              <div class="text-center py-5">
                <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
                <h4>Your cart is empty</h4>
                <p>Add some coin packages to your cart first</p>
              </div>
            <?php endif; ?>
          </div>
          <div class="col-md-4">
            <div class="cart-summary">
              <h5>Order Summary</h5>
              <div class="d-flex justify-content-between mt-4">
                <span>Subtotal:</span>
                <span>$<?php echo number_format($cart_total, 2); ?></span>
              </div>
              <div class="d-flex justify-content-between">
                <span>Tax (10%):</span>
                <span>$<?php echo number_format($cart_total * 0.1, 2); ?></span>
              </div>
              <hr>
              <div class="d-flex justify-content-between font-weight-bold">
                <span>Total:</span>
                <span>$<?php echo number_format($cart_total * 1.1, 2); ?></span>
              </div>
              
              <?php if ($cart_count > 0): ?>
                <form method="POST" action="coins.php">
                  <button type="submit" name="checkout" class="btn btn-green btn-block mt-4">
                    <i class="fas fa-check"></i> Proceed to Checkout
                  </button>
                </form>
                <a href="coins.php" class="btn btn-outline-secondary btn-block mt-2">
                  <i class="fas fa-shopping-basket"></i> Continue Shopping
                </a>
              <?php else: ?>
                <button class="btn btn-green btn-block mt-4 disabled">Proceed to Checkout</button>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- REQUIRED SCRIPTS -->
<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- overlayScrollbars -->
<script src="plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.js"></script>

<script>
  $(function () {
    // Update bonus calculation when bonus percentage changes
    $('input[name="bonus"]').on('input', function() {
      const bonus = parseFloat($(this).val()) || 0;
      const coinAmount = parseFloat($(this).closest('.row').find('input[name="coin_amount"]').val()) || 0;
      
      if (bonus > 0 && coinAmount > 0) {
        const bonusAmount = Math.round(coinAmount * bonus / 100);
        $(this).closest('.form-group').next('.form-text').text(`Bonus: ${bonusAmount.toLocaleString()} coins`);
      }
    });
    
    // Update coin amount calculation
    $('input[name="coin_amount"]').on('input', function() {
      const coinAmount = parseFloat($(this).val()) || 0;
      const bonus = parseFloat($(this).closest('.row').find('input[name="bonus"]').val()) || 0;
      
      if (bonus > 0 && coinAmount > 0) {
        const bonusAmount = Math.round(coinAmount * bonus / 100);
        $(this).closest('.row').find('.form-text').text(`Bonus: ${bonusAmount.toLocaleString()} coins`);
      }
    });
  });
</script>
</body>
</html>
