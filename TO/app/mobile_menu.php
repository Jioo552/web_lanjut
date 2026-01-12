<?php
$currentModule = $_GET['module'] ?? 'dashboard';
$userRole = $_SESSION['user_role'] ?? 'customer';
?>

<div class="row no-gutters text-center">
    <!-- Dashboard -->
    <div class="col-3 item-menu <?= ($currentModule == 'dashboard') ? 'active' : '' ?>">
        <a href="?module=dashboard" class="nav-link">
            <i class="fas fa-chart-line"></i>
            <small>Dashboard</small>
        </a>
    </div>

    <?php if ($userRole === 'admin'): ?>
        <!-- Kelola Pets & Coins -->
        <div class="col-3 item-menu <?= 
            in_array($currentModule, ['item', 'tampil_detail_item', 'form_entri_item', 'form_ubah_item', 'tampil_pencarian_item']) ? 'active' : '' 
        ?>">
            <a href="?module=item" class="nav-link">
                <i class="fas fa-paw"></i>
                <small>Kelola Item</small>
            </a>
        </div>
        
        <!-- Laporan -->
        <div class="col-3 item-menu <?= $currentModule === 'laporan' ? 'active' : '' ?>">
            <a href="?module=laporan" class="nav-link">
                <i class="fas fa-chart-bar"></i>
                <small>Laporan</small>
            </a>
        </div>
    <?php else: ?>
        <!-- Marketplace -->
        <div class="col-3 item-menu <?= 
            in_array($currentModule, ['item', 'tampil_detail_item']) ? 'active' : '' 
        ?>">
            <a href="?module=item" class="nav-link">
                <i class="fas fa-store"></i>
                <small>Marketplace</small>
            </a>
        </div>
        
        <!-- Riwayat -->
        <div class="col-3 item-menu <?= $currentModule === 'riwayat' ? 'active' : '' ?>">
            <a href="?module=riwayat" class="nav-link">
                <i class="fas fa-history"></i>
                <small>Riwayat</small>
            </a>
        </div>
    <?php endif; ?>
    <div class="col-3 item-menu <?= $currentModule === 'cart' ? 'active' : '' ?>">
    <a href="?module=cart" class="nav-link">
        <i class="fas fa-shopping-cart"></i>
        <small>Keranjang</small>
    </a>
</div>

    <!-- Keluar -->
    <div class="col-3 item-menu">
        <a href="logout.php" class="nav-link">
            <i class="fas fa-sign-out-alt"></i>
            <small>Keluar</small>
        </a>
    </div>
</div>

