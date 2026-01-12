<?php
//session_start();
require_once "conf/config.php";

// Periksa koneksi database
if (!$conn) {
    die("Koneksi database gagal.");
}

$role = $_SESSION['user_role'] ?? 'customer';

// Fungsi untuk mengambil data pets dari database
function getPetsFromDatabase($search = null, $rarity = null) {
    global $conn;
    $pets = [];
    
    $query = "SELECT * FROM pets";
    
    $conditions = [];
    $params = [];
    $types = '';
    
    if (!empty($search)) {
        $conditions[] = "(name LIKE ? OR description LIKE ?)";
        $params[] = '%' . $search . '%';
        $params[] = '%' . $search . '%';
        $types .= 'ss';
    }
    
    if (!empty($rarity)) {
        $conditions[] = "rarity = ?";
        $params[] = $rarity;
        $types .= 's';
    }
    
    if (!empty($conditions)) {
        $query .= " WHERE " . implode(" AND ", $conditions);
    }
    
    $stmt = db_prepare($query);
    
    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $pets[] = $row;
        }
    }
    
    return $pets;
}

// Fungsi untuk mengambil data coins dari database
function getCoinsFromDatabase() {
    global $conn;
    $coins = [];
    
    $query = "SELECT * FROM coins";
    $result = db_query($query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $coins[] = $row;
        }
    }
    
    return $coins;
}

// Fungsi untuk mendapatkan nilai rarity unik dari database
function getUniqueRarities() {
    global $conn;
    $rarities = [];
    
    $query = "SELECT DISTINCT rarity FROM pets";
    $result = db_query($query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $rarities[] = $row['rarity'];
        }
    }
    
    return $rarities;
}

// Mendapatkan parameter pencarian dan filter
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$rarityFilter = isset($_GET['rarity']) ? $_GET['rarity'] : '';

// Mengambil data dari database
$pets = getPetsFromDatabase($search, $rarityFilter);
$coins = getCoinsFromDatabase();
$uniqueRarities = getUniqueRarities();

// Mengambil jumlah item di keranjang
$cartCount = 0;
if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    $query = "SELECT SUM(quantity) as total FROM cart WHERE user_id = ?";
    $stmt = db_prepare($query);
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    $cartCount = $row['total'] ?? 0;
}

// Tampilkan notifikasi SweetAlert
if (isset($_GET['status'])) {
    $status = $_GET['status'];
    echo '<script>';
    if ($status == 'success') {
        echo 'Swal.fire("Berhasil!", "Data berhasil disimpan.", "success");';
    } elseif ($status == 'deleted') {
        echo 'Swal.fire("Berhasil!", "Data berhasil dihapus.", "success");';
    } elseif ($status == 'error') {
        echo 'Swal.fire("Gagal!", "Terjadi kesalahan saat memproses data.", "error");';
    }
    echo '</script>';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marketplace - Roblox Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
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
        
        .header {
            background: linear-gradient(135deg, #28a745 0%, #218838 100%);
            color: white;
            padding: 20px 0;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .card {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
            margin-bottom: 25px;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }
        
        .card-header {
            background-color: var(--primary);
            color: white;
            font-weight: 600;
            padding: 15px 20px;
        }
        
        .pet-card .card-body {
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        
        .pet-img {
            height: 200px;
            object-fit: cover;
            width: 100%;
            border-radius: 10px 10px 0 0;
        }
        
        .badge-legendary {
            background: linear-gradient(135deg, #ffd700 0%, #d4af37 100%);
            color: #000;
        }
        
        .badge-rare {
            background: linear-gradient(135deg, #6f42c1 0%, #563d7c 100%);
            color: white;
        }
        
        .badge-uncommon {
            background: linear-gradient(135deg, #20c997 0%, #13855c 100%);
            color: white;
        }
        
        .badge-common {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            color: white;
        }
        
        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #dc3545;
            color: white;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
        }
        
        .nav-pills .nav-link.active {
            background-color: var(--primary);
        }
        
        .coin-card .card-header {
            background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
        }
        
        .coin-icon {
            font-size: 3rem;
            color: #ffc107;
            margin-bottom: 15px;
        }
        
        .search-container {
            position: relative;
            margin-bottom: 20px;
        }
        
        .search-container input {
            border-radius: 50px;
            padding-left: 45px;
            height: 50px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        
        .search-container i {
            position: absolute;
            left: 20px;
            top: 15px;
            color: #6c757d;
            z-index: 10;
        }
        
        .navbar {
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .section-title {
            position: relative;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e9ecef;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100px;
            height: 2px;
            background: var(--primary);
        }
        
        .btn-cart {
            background: var(--primary);
            color: white;
            border: none;
            transition: all 0.3s;
        }
        
        .btn-cart:hover {
            background: #218838;
            transform: scale(1.03);
        }
        
        .btn-buy {
            background: #ffc107;
            color: #343a40;
            border: none;
            transition: all 0.3s;
        }
        
        .btn-buy:hover {
            background: #e0a800;
            transform: scale(1.03);
        }
        
        .filter-buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .filter-btn {
            border: 1px solid #dee2e6;
            background: white;
            border-radius: 50px;
            padding: 5px 15px;
            transition: all 0.3s;
        }
        
        .filter-btn:hover, .filter-btn.active {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }
        
        .price-tag {
            font-weight: bold;
            font-size: 1.2rem;
            color: var(--primary);
        }
        
        .coin-price {
            font-weight: bold;
            font-size: 1.4rem;
            color: #0d6efd;
        }
        
        .sold-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(220, 53, 69, 0.85);
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-weight: bold;
            z-index: 1;
        }
        
        .stats-box {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            text-align: center;
            margin-bottom: 20px;
        }
        
        .stats-number {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary);
        }
        
        .stats-label {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .pet-image-container {
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa;
            overflow: hidden;
        }
        
        .search-form {
            display: flex;
            gap: 10px;
        }
        
        .search-input {
            flex: 1;
            position: relative;
        }
        
        .search-btn {
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 0 20px;
        }
        
        /* Admin-specific styles */
        .admin-nav {
            background: #343a40;
            color: white;
            padding: 15px 0;
            margin-bottom: 30px;
        }
        
        .admin-nav .nav-link {
            color: rgba(255,255,255,0.8);
            font-weight: 500;
            padding: 10px 20px;
            border-radius: 5px;
            transition: all 0.3s;
        }
        
        .admin-nav .nav-link:hover, .admin-nav .nav-link.active {
            background: var(--primary);
            color: white;
        }
        
        .admin-section-title {
            border-left: 4px solid var(--primary);
            padding-left: 15px;
            margin-bottom: 25px;
        }
        
        .admin-form .form-label {
            font-weight: 600;
            color: #495057;
        }
        
        .admin-form .form-control, .admin-form .form-select {
            border-radius: 8px;
            padding: 10px 15px;
        }
        
        .admin-form .btn-submit {
            background: var(--primary);
            color: white;
            padding: 10px 25px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .admin-form .btn-submit:hover {
            background: #218838;
            transform: translateY(-2px);
        }
        
        .admin-table {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .admin-table th {
            background: var(--primary);
            color: white;
            font-weight: 600;
        }
        
        .admin-table td {
            vertical-align: middle;
        }
        
        .admin-action-btn {
            width: 35px;
            height: 35px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin: 0 3px;
        }
        
        /* Simplified card style */
        .simple-card .card-body {
            padding: 15px;
        }
        
        .simple-card .card-title {
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
        }
        
        .simple-card .card-text {
            margin-bottom: 0.5rem;
        }
        
        .simple-card .price-tag {
            font-size: 1rem;
            margin-bottom: 0.5rem;
        }
        
        .simple-card .btn {
            padding: 5px 10px;
            font-size: 0.9rem;
        }
        
        .simple-card .pet-image-container {
            height: 150px;
        }
    </style>
</head>
<body>
    <?php if ($role === 'admin'): ?>
        <!-- Admin Navigation -->
        <div class="admin-nav">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">Admin Panel</h3>
                    <ul class="nav">
                        <li class="nav-item">
                            <a class="nav-link active" href="?module=item">
                                <i class="fas fa-box me-1"></i> Kelola Item
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="?module=order_pets">
                                <i class="fas fa-shopping-cart me-1"></i> Order Pets
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="?module=order_coins">
                                <i class="fas fa-coins me-1"></i> Order Coins
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="?module=pengguna">
                                <i class="fas fa-users me-1"></i> Pengguna
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Header untuk Customer -->
        <div class="header text-center mb-4">
            <div class="container">
                <h1 class="display-4 fw-bold"><i class="fas fa-paw me-2"></i>Roblox Store</h1>
                <p class="lead">Temukan pets dan coins terbaik untuk pengalaman Roblox Anda</p>
            </div>
        </div>
    <?php endif; ?>

    <div class="container mb-5">
        <?php if ($role === 'admin'): ?>
            <!-- Admin Dashboard -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="stats-box">
                        <div class="stats-number"><?= count($pets) ?></div>
                        <div class="stats-label">Jenis Pets</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-box">
                        <div class="stats-number"><?= count($coins) ?></div>
                        <div class="stats-label">Paket Coins</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-box">
                        <div class="stats-number">
                            <?php 
                            $query = "SELECT SUM(sold) as total FROM pets";
                            $result = db_query($query);
                            $row = mysqli_fetch_assoc($result);
                            echo $row['total'] ?? 0;
                            ?>
                        </div>
                        <div class="stats-label">Pets Terjual</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-box">
                        <div class="stats-number">
                            <?php 
                            $query = "SELECT COUNT(*) as total FROM orders";
                            $result = db_query($query);
                            $row = mysqli_fetch_assoc($result);
                            echo $row['total'] ?? 0;
                            ?>
                        </div>
                        <div class="stats-label">Transaksi</div>
                    </div>
                </div>
            </div>
            
            <h3 class="admin-section-title">Kelola Pets dan Coins</h3>
            <div class="d-flex justify-content-between mb-4">
                <div class="filter-buttons">
                    <a href="?module=item" class="filter-btn <?= empty($rarityFilter) ? 'active' : '' ?>">
                        Semua Pets
                    </a>
                    <?php foreach ($uniqueRarities as $rarity): ?>
                        <a href="?module=item&rarity=<?= urlencode($rarity) ?>" 
                           class="filter-btn <?= $rarityFilter === $rarity ? 'active' : '' ?>">
                            <?= htmlspecialchars($rarity) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
                <a href="?module=form_entri_item" class="btn btn-success">
                    <i class="fas fa-plus me-1"></i> Tambah Item Baru
                </a>
            </div>
        <?php else: ?>
            <!-- Navigasi untuk Customer -->
            <nav class="navbar navbar-expand-lg navbar-light bg-white rounded mb-4">
                <div class="container-fluid">
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav me-auto">
                            <li class="nav-item">
                                <a class="nav-link active" href="#pets-section"><i class="fas fa-paw me-1"></i> Pets</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#coins-section"><i class="fas fa-coins me-1"></i> Coins</a>
                            </li>
                        </ul>
                        <div class="d-flex">
                            <form method="GET" class="search-form me-3" action="?module=item">
                                <input type="hidden" name="module" value="item">
                                <div class="search-input">
                                    <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3"></i>
                                    <input type="text" class="form-control ps-5" name="search" 
                                           placeholder="Cari pets..." value="<?= htmlspecialchars($search) ?>">
                                </div>
                                <button type="submit" class="search-btn">
                                    <i class="fas fa-search me-1"></i> Cari
                                </button>
                            </form>
                            <a href="?module=cart" class="btn btn-outline-success position-relative me-2">
                                <i class="fas fa-shopping-cart"></i>
                                <span class="cart-count" id="cart-count"><?= $cartCount ?></span>
                            </a>
                            <a href="?module=dashboard" class="btn btn-success">
                                <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </nav>
        <?php endif; ?>

        <!-- Pets Section -->
        <section id="pets-section" class="mb-5">
            <?php if ($role === 'customer'): ?>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="section-title">Pets Populer</h2>
                    <div class="filter-buttons">
                        <a href="?module=item<?= !empty($search) ? '&search='.urlencode($search) : '' ?>" 
                           class="filter-btn <?= empty($rarityFilter) ? 'active' : '' ?>">
                            Semua
                        </a>
                        <?php foreach ($uniqueRarities as $rarity): ?>
                            <a href="?module=item<?= !empty($search) ? '&search='.urlencode($search) : '' ?>&rarity=<?= urlencode($rarity) ?>" 
                               class="filter-btn <?= $rarityFilter === $rarity ? 'active' : '' ?>">
                                <?= htmlspecialchars($rarity) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($search) || !empty($rarityFilter)): ?>
                <div class="alert alert-info mb-4">
                    <i class="fas fa-info-circle me-2"></i> 
                    <?php if (!empty($search)): ?>
                        Menampilkan hasil pencarian untuk: <strong><?= htmlspecialchars($search) ?></strong>
                    <?php endif; ?>
                    <?php if (!empty($rarityFilter)): ?>
                        dengan filter rarity: <strong><?= htmlspecialchars($rarityFilter) ?></strong>
                    <?php endif; ?>
                    <a href="?module=item" class="float-end">Hapus filter</a>
                </div>
            <?php endif; ?>
            
            <div class="row">
                <?php if (count($pets) > 0): ?>
                    <?php foreach ($pets as $pet): ?>
                        <div class="col-md-3 mb-4">
                            <div class="card h-100 simple-card">
                                <div class="position-relative">
                                    <div class="pet-image-container">
                                        <?php if ($pet['image']): ?>
                                            <img src="dist/img/pets/<?= htmlspecialchars($pet['image']) ?>" 
                                                 class="pet-img" alt="<?= htmlspecialchars($pet['name']) ?>">
                                        <?php else: ?>
                                            <i class="fas fa-paw fa-4x text-secondary"></i>
                                        <?php endif; ?>
                                    </div>
                                    <span class="sold-badge">
                                        <i class="fas fa-fire me-1"></i> <?= $pet['sold'] ?>
                                    </span>
                                </div>
                                <div class="card-body">
                                    <h5 class="card-title"><?= htmlspecialchars($pet['name']) ?></h5>
                                    <p class="card-text">
                                        <span class="badge badge-<?= strtolower($pet['rarity']) ?>">
                                            <?= htmlspecialchars($pet['rarity']) ?>
                                        </span>
                                    </p>
                                    <div class="mt-auto">
                                        <p class="price-tag">Rp<?= number_format($pet['price'], 0, ',', '.') ?></p>
                                        <div class="d-grid gap-2">
                                            <a href="?module=tampil_detail_item&id=<?= $pet['id'] ?>&type=pet" 
                                               class="btn btn-outline-primary mb-2">
                                                <i class="fas fa-eye me-1"></i> Detail
                                            </a>
                                            <?php if ($role === 'customer'): ?>
                                                <button class="btn btn-cart add-to-cart" 
                                                        data-pet-id="<?= $pet['id'] ?>">
                                                    <i class="fas fa-cart-plus me-1"></i> Tambah
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            <i class="fas fa-info-circle me-2"></i> 
                            <?php if (!empty($search) || !empty($rarityFilter)): ?>
                                Tidak ditemukan pets dengan filter yang dipilih
                            <?php else: ?>
                                Belum ada pets yang tersedia
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- Coins Section -->
        <section id="coins-section">
            <h2 class="section-title mb-4">Paket Coins</h2>
            
            <div class="row">
                <?php if (count($coins) > 0): ?>
                    <?php foreach ($coins as $coin): ?>
                        <div class="col-md-3 mb-4">
                            <div class="card h-100 simple-card">
                                <div class="card-header text-center">
                                    <h5 class="card-title mb-0"><?= htmlspecialchars($coin['name']) ?></h5>
                                </div>
                                <div class="card-body text-center">
                                    <div class="coin-icon">
                                        <i class="fas fa-coins"></i>
                                    </div>
                                    <h2 class="text-warning fw-bold">
                                        <?= number_format($coin['coin_amount'], 0, ',', '.') ?>
                                    </h2>
                                    
                                    <?php if ($coin['bonus'] > 0): ?>
                                        <p class="text-success fw-bold">
                                            <i class="fas fa-gift me-1"></i> 
                                            +<?= number_format($coin['bonus'], 0, ',', '.') ?>
                                        </p>
                                    <?php endif; ?>
                                    
                                    <p class="coin-price">Rp<?= number_format($coin['price'], 0, ',', '.') ?></p>
                                    <div class="d-grid gap-2">
                                        <a href="?module=tampil_detail_item&id=<?= $coin['id'] ?>&type=coin" 
                                           class="btn btn-outline-info mb-2">
                                            <i class="fas fa-eye me-1"></i> Detail
                                        </a>
                                        <?php if ($role === 'customer'): ?>
                                            <button class="btn btn-buy btn-buy-coin" data-coin-id="<?= $coin['id'] ?>">
                                                <i class="fas fa-shopping-cart me-1"></i> Beli
                                            </button>
                                        <?php else: ?>
                                            <a href="?module=form_entri_item&coin_id=<?= $coin['id'] ?>" 
                                               class="btn btn-warning">
                                                <i class="fas fa-edit me-1"></i> Edit
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            <i class="fas fa-info-circle me-2"></i> Belum ada paket coins yang tersedia
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h5>Roblox Store</h5>
                    <p>Tempat terbaik untuk membeli pets dan coins Roblox dengan harga terjangkau dan transaksi aman.</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Kontak Kami</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-envelope me-2"></i> support@robloxstore.com</li>
                        <li><i class="fas fa-phone me-2"></i> +62 21 1234 5678</li>
                        <li><i class="fas fa-map-marker-alt me-2"></i> Jakarta, Indonesia</li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Ikuti Kami</h5>
                    <div class="d-flex gap-3 fs-4">
                        <a href="#" class="text-white"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            <hr class="my-4 bg-light">
            <div class="text-center">
                <p class="mb-0">&copy; <?= date('Y') ?> Roblox Store. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            // Handle tombol tambah ke keranjang
            $('.add-to-cart').click(function() {
                const petId = $(this).data('pet-id');
                addToCart(petId);
            });
            
            // Fungsi untuk menambah item ke keranjang
            function addToCart(petId) {
                $.ajax({
                    url: 'modules/item/add_to_cart.php',
                    type: 'POST',
                    data: { 
                        pet_id: petId 
                    },
                    success: function(response) {
                        try {
                            const res = JSON.parse(response);
                            if (res.status === 'success') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    text: res.message,
                                    showConfirmButton: false,
                                    timer: 1500
                                });
                                // Update jumlah keranjang
                                $('#cart-count').text(res.cart_count);
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal!',
                                    text: res.message
                                });
                            }
                        } catch (e) {
                            console.error('Error parsing JSON:', response);
                            Swal.fire({
                                icon: 'success',
                                title: 'Sukses',
                                text: 'Sukses menambahkan ke keranjang'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', status, error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Terjadi kesalahan saat menambahkan ke keranjang'
                        });
                    }
                });
            }
            
            // Handle tombol beli coin
            $(document).on('click', '.btn-buy-coin', function() {
                const coinId = $(this).data('coin-id');
                
                Swal.fire({
                    title: 'Beli Paket Coin',
                    html: `
                        <form id="buyCoinForm">
                            <div class="mb-3">
                                <label for="game_id" class="form-label">Game ID *</label>
                                <input type="text" class="form-control" id="game_id" name="game_id" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email (Opsional)</label>
                                <input type="email" class="form-control" id="email" name="email">
                            </div>
                            <input type="hidden" name="coin_id" value="${coinId}">
                        </form>
                    `,
                    showCancelButton: true,
                    confirmButtonText: 'Beli Sekarang',
                    cancelButtonText: 'Batal',
                    preConfirm: () => {
                        const form = document.getElementById('buyCoinForm');
                        const formData = new FormData(form);
                        
                        return fetch('modules/item/buy_coin.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => {
                            if (!response.ok) {
                                throw new Error('Network response was not ok');
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.status !== 'success') {
                                throw new Error(data.message || 'Terjadi kesalahan');
                            }
                            return data;
                        })
                        .catch(error => {
                            Swal.showValidationMessage(error.message);
                        });
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = result.value.redirect;
                    }
                });
            });
            
            // Animasi scroll untuk navigasi
            $('a[href^="#"]').on('click', function(e) {
                e.preventDefault();
                const target = $($(this).attr('href'));
                if (target.length) {
                    $('html, body').animate({
                        scrollTop: target.offset().top - 80
                    }, 1000);
                }
            });
        });
    </script>
</body>
</html>