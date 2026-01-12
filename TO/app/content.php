<?php
// panggil file "database.php" untuk koneksi ke database
require_once "conf/config.php";
// panggil file "fungsi_tanggal_indo.php" untuk membuat format tanggal indonesia
require_once "helper/fungsi_tanggal_indo.php";

// pemanggilan file halaman konten sesuai "module" yang dipilih
$module = $_GET['module'] ?? 'dashboard';

// Daftar modul yang diizinkan
$allowedModules = [
    'dashboard' => 'modules/dashboard/tampil_data.php',
    'item' => 'modules/item/tampil_data.php',
    'form_entri_item' => 'modules/item/form_entri.php',
    'form_ubah_item' => 'modules/item/form_ubah.php',
    'tampil_detail_item' => 'modules/item/tampil_detail.php',
    'tampil_pencarian_item' => 'modules/item/tampil_pencarian.php',
    'laporan' => 'modules/laporan/tampil_laporan.php',
    'tentang' => 'modules/tentang/tampil_data.php',
    'keluar' => 'logout.php',
    'order_pets' => 'modules/laporan/kelola_order_pets.php',
    'order_coins' => 'modules/laporan/kelola_order_coins.php',
    'ubah_status' => 'modules/order/ubah_status.php',
    'pengguna' => 'modules/pengguna/tampil_pengguna.php',
    'ubah_role' => 'modules/pengguna/ubah_role.php',
    'tampil_detail_order' => 'modules/laporan/tampil_detail_order.php',
    'cart' => 'modules/item/cart.php',
    'checkout' => 'modules/item/checkout.php',
    'checkout_form' => 'modules/item/checkout_form.php',
    'order_success' => 'modules/item/order_success.php',
    'riwayat' => 'modules/riwayat/tampil_riwayat.php',
    'profile' => 'modules/pengguna/tampil_profile.php',
    'form_entri_coin' => 'modules/item/form_entri_coin.php',
    'form_ubah_coin' => 'modules/item/form_ubah_coin.php',
    'hapus_pet' => 'modules/item/hapus.php',
    'hapus_coin' => 'modules/item/hapus_coin.php',
    'process_checkout' => 'modules/item/process_checkout.php'
];

// Validasi modul
if (!array_key_exists($module, $allowedModules)) {
    echo '<div class="alert alert-danger">Modul tidak ditemukan</div>';
    error_log("Attempt to access invalid module: $module");
    exit;
}

// Dapatkan path file
$filePath = $allowedModules[$module];

// Verifikasi file exists dan aman
if (file_exists($filePath) && is_file($filePath)) {
    // Periksa role untuk modul tertentu
    $restrictedAdminModules = ['order_pets', 'order_coins', 'ubah_status', 'pengguna', 'ubah_role'];
    $restrictedCustomerModules = ['checkout_form', 'order_success', 'riwayat'];
    
    $userRole = $_SESSION['user_role'] ?? 'guest';
    
    if (in_array($module, $restrictedAdminModules) && $userRole !== 'admin') {
        echo '<script>
            Swal.fire({
                icon: "error",
                title: "Akses Ditolak",
                text: "Anda tidak memiliki izin untuk mengakses halaman ini"
            }).then(() => {
                window.location.href = "?module=dashboard";
            });
        </script>';
        exit;
    }
    
    if (in_array($module, $restrictedCustomerModules) && $userRole !== 'customer') {
        echo '<script>
            Swal.fire({
                icon: "error",
                title: "Akses Ditolak",
                text: "Anda harus login sebagai customer untuk mengakses halaman ini"
            }).then(() => {
                window.location.href = "?module=item";
            });
        </script>';
        exit;
    }
    
    include $filePath;
} else {
    echo '<div class="alert alert-danger">File modul tidak ditemukan</div>';
    error_log("Module file not found: $filePath");
}
?>