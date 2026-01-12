<?php
$currentModule = $_GET['module'] ?? 'dashboard';
$userRole = $_SESSION['user_role'] ?? 'customer';
?>

<li class="nav-item">
    <a href="?module=dashboard" class="nav-link <?= ($currentModule == 'dashboard') ? 'active' : '' ?>">
        <i class="nav-icon fas fa-chart-line"></i>
        <p>Dashboard</p>
    </a>
</li>

<?php if ($userRole === 'admin'): ?>
<!-- Menu Admin -->
<li class="nav-item">
    <a href="?module=item" class="nav-link <?= 
        in_array($currentModule, ['item', 'tampil_detail_item', 'form_entri_item', 'form_ubah_item', 'tampil_pencarian_item']) ? 'active' : '' 
    ?>">
        <i class="nav-icon fas fa-paw"></i>
        <p>Kelola Pets & Coins</p>
    </a>
</li>

<li class="nav-item">
    <a href="?module=laporan" class="nav-link <?= $currentModule === 'laporan' ? 'active' : '' ?>">
        <i class="nav-icon fas fa-chart-bar"></i>
        <p>Laporan & Analitik</p>
    </a>
</li>

<li class="nav-item">
    <a href="?module=pengguna" class="nav-link <?= in_array($currentModule, ['pengguna', 'ubah_role']) ? 'active' : '' ?>">
        <i class="nav-icon fas fa-users"></i>
        <p>Kelola Pengguna</p>
    </a>
</li>


<?php else: ?>
<!-- Menu Customer -->
<li class="nav-item">
    <a href="?module=item" class="nav-link <?= 
        in_array($currentModule, ['item', 'tampil_detail_item']) ? 'active' : '' 
    ?>">
        <i class="nav-icon fas fa-store"></i>
        <p>Marketplace</p>
    </a>
</li>

<li class="nav-item">
    <a href="?module=riwayat" class="nav-link <?= $currentModule === 'riwayat' ? 'active' : '' ?>">
        <i class="nav-icon fas fa-history"></i>
        <p>Riwayat Pembelian</p>
    </a>
</li>


<?php endif; ?>
<li class="nav-item">
    <a href="?module=cart" class="nav-link <?= $currentModule === 'cart' ? 'active' : '' ?>">
        <i class="nav-icon fas fa-shopping-cart"></i>
        <p>Keranjang</p>
    </a>
</li>

<li class="nav-item">
    <a href="logout.php" class="nav-link">
        <i class="nav-icon fas fa-sign-out-alt"></i>
        <p>Logout</p>
    </a>
</li>

<li class="nav-item">
    <a href="?module=purchase" class="nav-link <?= $currentModule === 'purchase' ? 'active' : '' ?>">
        <i class="nav-icon fas fa-history"></i>
        <p>Riwayat Purchase</p>
    </a>
</li>
