<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../index.php');
    exit;
}

include '../conf/config.php';

// Fungsi untuk menangani form tambah pet
if (isset($_POST['add_pet'])) {
    $name = mysqli_real_escape_string($koneksi, $_POST['name']);
    $description = mysqli_real_escape_string($koneksi, $_POST['description']);
    $price = mysqli_real_escape_string($koneksi, $_POST['price']);
    $rarity = mysqli_real_escape_string($koneksi, $_POST['rarity']);
    
    // Handle image upload
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $upload_dir = 'dist/img/pets/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_name = basename($_FILES['image']['name']);
        $file_tmp = $_FILES['image']['tmp_name'];
        $file_type = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        // Generate unique file name
        $unique_name = uniqid() . '.' . $file_type;
        $target_path = $upload_dir . $unique_name;
        
        // Check if image file is actual image
        $check = getimagesize($file_tmp);
        if ($check !== false) {
            if (move_uploaded_file($file_tmp, $target_path)) {
                $image = $unique_name;
            }
        }
    }
    
    $query = "INSERT INTO pets (name, description, price, rarity, image) 
              VALUES ('$name', '$description', '$price', '$rarity', '$image')";
    
    if (mysqli_query($koneksi, $query)) {
        $_SESSION['success'] = 'Pet added successfully!';
    } else {
        $_SESSION['error'] = 'Error adding pet: ' . mysqli_error($koneksi);
    }
    header('Location: pets.php');
    exit;
}

// Fungsi untuk menangani form edit pet
if (isset($_POST['edit_pet'])) {
    $id = mysqli_real_escape_string($koneksi, $_POST['id']);
    $name = mysqli_real_escape_string($koneksi, $_POST['name']);
    $description = mysqli_real_escape_string($koneksi, $_POST['description']);
    $price = mysqli_real_escape_string($koneksi, $_POST['price']);
    $rarity = mysqli_real_escape_string($koneksi, $_POST['rarity']);
    
    $query = "UPDATE pets SET 
              name = '$name', 
              description = '$description', 
              price = '$price', 
              rarity = '$rarity'";
    
    // Handle image update
    if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $upload_dir = 'dist/img/pets/';
        $file_name = basename($_FILES['image']['name']);
        $file_tmp = $_FILES['image']['tmp_name'];
        $file_type = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        // Generate unique file name
        $unique_name = uniqid() . '.' . $file_type;
        $target_path = $upload_dir . $unique_name;
        
        // Check if image file is actual image
        $check = getimagesize($file_tmp);
        if ($check !== false && move_uploaded_file($file_tmp, $target_path)) {
            $query .= ", image = '$unique_name'";
            
            // Delete old image
            $result = mysqli_query($koneksi, "SELECT image FROM pets WHERE id = $id");
            if ($row = mysqli_fetch_assoc($result)) {
                if (!empty($row['image']) && file_exists($upload_dir . $row['image'])) {
                    unlink($upload_dir . $row['image']);
                }
            }
        }
    }
    
    $query .= " WHERE id = $id";
    
    if (mysqli_query($koneksi, $query)) {
        $_SESSION['success'] = 'Pet updated successfully!';
    } else {
        $_SESSION['error'] = 'Error updating pet: ' . mysqli_error($koneksi);
    }
    header('Location: pets.php');
    exit;
}

// Fungsi untuk menghapus pet
if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['delete']);
    
    // Delete image file first
    $result = mysqli_query($koneksi, "SELECT image FROM pets WHERE id = $id");
    if ($row = mysqli_fetch_assoc($result)) {
        if (!empty($row['image']) && file_exists('dist/img/pets/' . $row['image'])) {
            unlink('dist/img/pets/' . $row['image']);
        }
    }
    
    $query = "DELETE FROM pets WHERE id = $id";
    if (mysqli_query($koneksi, $query)) {
        $_SESSION['success'] = 'Pet deleted successfully!';
    } else {
        $_SESSION['error'] = 'Error deleting pet: ' . mysqli_error($koneksi);
    }
    header('Location: pets.php');
    exit;
}

// Fungsi untuk menambahkan ke keranjang
if (isset($_POST['add_to_cart'])) {
    $user_id = $_SESSION['user']['id'];
    $pet_id = mysqli_real_escape_string($koneksi, $_POST['pet_id']);
    $quantity = mysqli_real_escape_string($koneksi, $_POST['quantity']);
    
    // Cek apakah item sudah ada di keranjang
    $check_query = "SELECT * FROM cart WHERE user_id = $user_id AND pet_id = $pet_id";
    $check_result = mysqli_query($koneksi, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        // Update quantity jika sudah ada
        $update_query = "UPDATE cart SET quantity = quantity + $quantity 
                         WHERE user_id = $user_id AND pet_id = $pet_id";
        mysqli_query($koneksi, $update_query);
    } else {
        // Tambahkan ke keranjang jika belum ada
        $insert_query = "INSERT INTO cart (user_id, pet_id, quantity) 
                         VALUES ($user_id, $pet_id, $quantity)";
        mysqli_query($koneksi, $insert_query);
    }
    
    $_SESSION['success'] = 'Item added to cart!';
    header('Location: pets.php');
    exit;
}

// Fungsi untuk menghapus item dari keranjang
if (isset($_GET['remove_from_cart'])) {
    $cart_id = mysqli_real_escape_string($koneksi, $_GET['remove_from_cart']);
    $user_id = $_SESSION['user']['id'];
    
    $query = "DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id";
    mysqli_query($koneksi, $query);
    
    $_SESSION['success'] = 'Item removed from cart!';
    header('Location: pets.php');
    exit;
}

// Fungsi untuk checkout
if (isset($_POST['checkout'])) {
    $user_id = $_SESSION['user']['id'];
    
    // Hitung total
    $total = 0;
    $cart_query = "SELECT c.*, p.price 
                   FROM cart c 
                   JOIN pets p ON c.pet_id = p.id 
                   WHERE c.user_id = $user_id";
    $cart_result = mysqli_query($koneksi, $cart_query);
    
    while ($item = mysqli_fetch_assoc($cart_result)) {
        $total += $item['price'] * $item['quantity'];
    }
    
    // Buat order
    $order_query = "INSERT INTO orders (user_id, total) VALUES ($user_id, $total)";
    if (mysqli_query($koneksi, $order_query)) {
        $order_id = mysqli_insert_id($koneksi);
        
        // Tambahkan order items
        $cart_result = mysqli_query($koneksi, $cart_query);
        while ($item = mysqli_fetch_assoc($cart_result)) {
            $pet_id = $item['pet_id'];
            $quantity = $item['quantity'];
            $price = $item['price'];
            
            $item_query = "INSERT INTO order_items (order_id, pet_id, quantity, price) 
                           VALUES ($order_id, $pet_id, $quantity, $price)";
            mysqli_query($koneksi, $item_query);
        }
        
        // Kosongkan keranjang
        $clear_cart = "DELETE FROM cart WHERE user_id = $user_id";
        mysqli_query($koneksi, $clear_cart);
        
        $_SESSION['success'] = 'Checkout successful! Thank you for your purchase.';
    } else {
        $_SESSION['error'] = 'Error during checkout: ' . mysqli_error($koneksi);
    }
    header('Location: pets.php');
    exit;
}

// Ambil data pets
$query = "SELECT * FROM pets ORDER BY created_at DESC";
$pets_result = mysqli_query($koneksi, $query);

// Ambil data keranjang
$user_id = $_SESSION['user']['id'];
$cart_query = "SELECT c.id AS cart_id, c.quantity, p.* 
               FROM cart c 
               JOIN pets p ON c.pet_id = p.id 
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
  <title>Grow a Garden Store | Pets</title>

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
    
    .pet-card {
      transition: transform 0.3s, box-shadow 0.3s;
      border: 1px solid #eaeaea;
    }
    
    .pet-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    
    .pet-image {
      height: 200px;
      object-fit: cover;
      border-top-left-radius: 4px;
      border-top-right-radius: 4px;
    }
    
    .rarity-badge {
      position: absolute;
      top: 10px;
      right: 10px;
      padding: 5px 10px;
      border-radius: 20px;
      font-weight: bold;
    }
    
    .common {
      background-color: #6c757d;
      color: white;
    }
    
    .uncommon {
      background-color: #28a745;
      color: white;
    }
    
    .rare {
      background-color: #17a2b8;
      color: white;
    }
    
    .epic {
      background-color: #6f42c1;
      color: white;
    }
    
    .legendary {
      background-color: #fd7e14;
      color: white;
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
        <a href="pets.php" class="nav-link active">Pets</a>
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
                  <img src="dist/img/pets/<?php echo $item['image'] ?: 'default-pet.jpg'; ?>" 
                       alt="Pet Image" class="cart-item-image mr-3">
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
            <a href="pets.php" class="nav-link active">
              <i class="nav-icon fas fa-paw"></i>
              <p>Pets</p>
            </a>
          </li>
          
          <li class="nav-item">
            <a href="coins.php" class="nav-link">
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
            <h1 class="m-0">Manage Pets</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <li class="breadcrumb-item active">Pets</li>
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
                <h3 class="card-title">Pets Collection</h3>
                
                <div class="card-tools">
                  <button type="button" class="btn btn-green" data-toggle="modal" data-target="#addPetModal">
                    <i class="fas fa-plus"></i> Add New Pet
                  </button>
                </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <div class="row">
                  <?php while ($pet = mysqli_fetch_assoc($pets_result)): ?>
                    <div class="col-md-4 mb-4">
                      <div class="card pet-card h-100">
                        <div class="position-relative">
                          <img src="dist/img/pets/<?php echo $pet['image'] ?: 'default-pet.jpg'; ?>" 
                               class="card-img-top pet-image" alt="<?php echo $pet['name']; ?>">
                          <span class="rarity-badge <?php echo strtolower($pet['rarity']); ?>">
                            <?php echo $pet['rarity']; ?>
                          </span>
                        </div>
                        <div class="card-body">
                          <h5 class="card-title"><?php echo $pet['name']; ?></h5>
                          <p class="card-text"><?php echo substr($pet['description'], 0, 100); ?>...</p>
                          <div class="d-flex justify-content-between align-items-center">
                            <h4 class="text-green mb-0">$<?php echo number_format($pet['price'], 2); ?></h4>
                            <div>
                              <button class="btn btn-sm btn-green" data-toggle="modal" 
                                      data-target="#detailModal<?php echo $pet['id']; ?>">
                                <i class="fas fa-eye"></i> View
                              </button>
                              <?php if ($_SESSION['user']['role'] == 'admin'): ?>
                                <button class="btn btn-sm btn-info" data-toggle="modal" 
                                        data-target="#editPetModal<?php echo $pet['id']; ?>">
                                  <i class="fas fa-edit"></i>
                                </button>
                                <a href="pets.php?delete=<?php echo $pet['id']; ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Are you sure you want to delete this pet?')">
                                  <i class="fas fa-trash"></i>
                                </a>
                              <?php endif; ?>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    
                    <!-- Detail Modal -->
                    <div class="modal fade" id="detailModal<?php echo $pet['id']; ?>">
                      <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h4 class="modal-title"><?php echo $pet['name']; ?></h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body">
                            <div class="row">
                              <div class="col-md-6">
                                <img src="dist/img/pets/<?php echo $pet['image'] ?: 'default-pet.jpg'; ?>" 
                                     class="img-fluid" alt="<?php echo $pet['name']; ?>">
                              </div>
                              <div class="col-md-6">
                                <h5 class="text-green">$<?php echo number_format($pet['price'], 2); ?></h5>
                                <p><strong>Rarity:</strong> 
                                  <span class="badge <?php echo strtolower($pet['rarity']); ?>">
                                    <?php echo $pet['rarity']; ?>
                                  </span>
                                </p>
                                <p><?php echo $pet['description']; ?></p>
                                
                                <?php if ($_SESSION['user']['role'] != 'admin'): ?>
                                  <hr>
                                  <form method="POST" action="pets.php">
                                    <input type="hidden" name="pet_id" value="<?php echo $pet['id']; ?>">
                                    <div class="form-group">
                                      <label>Quantity</label>
                                      <input type="number" name="quantity" class="form-control" value="1" min="1" required>
                                    </div>
                                    <button type="submit" name="add_to_cart" class="btn btn-green btn-block">
                                      <i class="fas fa-cart-plus"></i> Add to Cart
                                    </button>
                                  </form>
                                <?php endif; ?>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    
                    <!-- Edit Modal (for admin) -->
                    <?php if ($_SESSION['user']['role'] == 'admin'): ?>
                      <div class="modal fade" id="editPetModal<?php echo $pet['id']; ?>">
                        <div class="modal-dialog modal-lg">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h4 class="modal-title">Edit Pet: <?php echo $pet['name']; ?></h4>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>
                            <form method="POST" action="pets.php" enctype="multipart/form-data">
                              <input type="hidden" name="id" value="<?php echo $pet['id']; ?>">
                              <div class="modal-body">
                                <div class="row">
                                  <div class="col-md-6">
                                    <div class="form-group">
                                      <label>Pet Name</label>
                                      <input type="text" name="name" class="form-control" 
                                             value="<?php echo $pet['name']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                      <label>Description</label>
                                      <textarea name="description" class="form-control" rows="3" required><?php echo $pet['description']; ?></textarea>
                                    </div>
                                    <div class="form-group">
                                      <label>Price ($)</label>
                                      <input type="number" name="price" class="form-control" 
                                             value="<?php echo $pet['price']; ?>" step="0.01" min="0" required>
                                    </div>
                                    <div class="form-group">
                                      <label>Rarity</label>
                                      <select name="rarity" class="form-control" required>
                                        <option value="Common" <?php if($pet['rarity'] == 'Common') echo 'selected'; ?>>Common</option>
                                        <option value="Uncommon" <?php if($pet['rarity'] == 'Uncommon') echo 'selected'; ?>>Uncommon</option>
                                        <option value="Rare" <?php if($pet['rarity'] == 'Rare') echo 'selected'; ?>>Rare</option>
                                        <option value="Epic" <?php if($pet['rarity'] == 'Epic') echo 'selected'; ?>>Epic</option>
                                        <option value="Legendary" <?php if($pet['rarity'] == 'Legendary') echo 'selected'; ?>>Legendary</option>
                                      </select>
                                    </div>
                                  </div>
                                  <div class="col-md-6">
                                    <div class="form-group">
                                      <label>Current Image</label>
                                      <div>
                                        <img src="dist/img/pets/<?php echo $pet['image'] ?: 'default-pet.jpg'; ?>" 
                                             class="img-fluid" alt="<?php echo $pet['name']; ?>">
                                      </div>
                                    </div>
                                    <div class="form-group">
                                      <label>Change Image</label>
                                      <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="image<?php echo $pet['id']; ?>" name="image">
                                        <label class="custom-file-label" for="image<?php echo $pet['id']; ?>">Choose file</label>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                              <div class="modal-footer justify-content-between">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                                <button type="submit" name="edit_pet" class="btn btn-primary">Save Changes</button>
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    <?php endif; ?>
                  <?php endwhile; ?>
                  
                  <?php if (mysqli_num_rows($pets_result) == 0): ?>
                    <div class="col-12 text-center py-5">
                      <i class="fas fa-paw fa-5x text-muted mb-3"></i>
                      <h4>No pets available</h4>
                      <p>Add your first pet to start selling</p>
                      <button class="btn btn-green" data-toggle="modal" data-target="#addPetModal">
                        <i class="fas fa-plus"></i> Add New Pet
                      </button>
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

<!-- Add Pet Modal -->
<div class="modal fade" id="addPetModal">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Add New Pet</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form method="POST" action="pets.php" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Pet Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter pet name" required>
              </div>
              <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Enter description" required></textarea>
              </div>
              <div class="form-group">
                <label>Price ($)</label>
                <input type="number" name="price" class="form-control" placeholder="Enter price" step="0.01" min="0" required>
              </div>
              <div class="form-group">
                <label>Rarity</label>
                <select name="rarity" class="form-control" required>
                  <option value="Common">Common</option>
                  <option value="Uncommon">Uncommon</option>
                  <option value="Rare">Rare</option>
                  <option value="Epic">Epic</option>
                  <option value="Legendary">Legendary</option>
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Image</label>
                <div class="custom-file">
                  <input type="file" class="custom-file-input" id="image" name="image" required>
                  <label class="custom-file-label" for="image">Choose file</label>
                </div>
                <small class="form-text text-muted">Recommended size: 400x400 pixels</small>
              </div>
              <div class="form-group mt-4">
                <img src="dist/img/default-pet.jpg" class="img-fluid" id="imagePreview" alt="Image preview">
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
          <button type="submit" name="add_pet" class="btn btn-green">Add Pet</button>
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
                      <th>Item</th>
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
                            <img src="dist/img/pets/<?php echo $item['image'] ?: 'default-pet.jpg'; ?>" 
                                 class="cart-item-image mr-3" alt="<?php echo $item['name']; ?>">
                            <div>
                              <h6 class="mb-0"><?php echo $item['name']; ?></h6>
                              <small class="text-muted"><?php echo $item['rarity']; ?></small>
                            </div>
                          </div>
                        </td>
                        <td>$<?php echo number_format($item['price'], 2); ?></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                        <td>
                          <a href="pets.php?remove_from_cart=<?php echo $item['cart_id']; ?>" 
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
                <p>Add some pets to your cart first</p>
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
                <form method="POST" action="pets.php">
                  <button type="submit" name="checkout" class="btn btn-green btn-block mt-4">
                    <i class="fas fa-check"></i> Proceed to Checkout
                  </button>
                </form>
                <a href="pets.php" class="btn btn-outline-secondary btn-block mt-2">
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
<!-- bs-custom-file-input -->
<script src="plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>

<script>
  $(function () {
    // Initialize custom file input
    bsCustomFileInput.init();
    
    // Image preview for add form
    $('#image').change(function() {
      const file = this.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
          $('#imagePreview').attr('src', e.target.result);
        }
        reader.readAsDataURL(file);
      }
    });
    
    // Image preview for edit forms
    $('input[id^="image"]').change(function() {
      const id = this.id.replace('image', '');
      const file = this.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
          $('#editPetModal' + id + ' .img-fluid').attr('src', e.target.result);
        }
        reader.readAsDataURL(file);
      }
    });
  });
</script>
</body>
</html>
