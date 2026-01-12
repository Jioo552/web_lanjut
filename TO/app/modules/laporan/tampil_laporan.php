<?php
//session_start();
require_once "conf/config.php";

if ($_SESSION['user_role'] !== 'admin') {
    header('Location: ../../index.php');
    exit;
}

// Tentukan tab aktif
$tab = $_GET['tab'] ?? 'penjualan';
?>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h3 class="card-title">Laporan & Manajemen</h3>
    </div>
    <div class="card-body">
        <!-- Tab Navigation -->
        <ul class="nav nav-tabs mb-4">
            <li class="nav-item">
                <a class="nav-link <?= $tab == 'penjualan' ? 'active' : '' ?>" 
                   href="?module=laporan&tab=penjualan">Laporan Penjualan</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $tab == 'pets' ? 'active' : '' ?>" 
                   href="?module=laporan&tab=pets">Kelola Order Pets</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $tab == 'coins' ? 'active' : '' ?>" 
                   href="?module=laporan&tab=coins">Kelola Order Coins</a>
            </li>
        </ul>

        <!-- Tab Content -->
        <?php
        switch ($tab) {
            case 'penjualan':
                include "laporan_penjualan.php";
                break;
            case 'pets':
                include "kelola_order_pets.php";
                break;
            case 'coins':
                include "kelola_order_coins.php";
                break;
            default:
                include "laporan_penjualan.php";
        }
        ?>
    </div>
</div>