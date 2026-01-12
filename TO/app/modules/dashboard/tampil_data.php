<?php
require_once "conf/config.php";

// Periksa koneksi
if (!$conn) {
    die("Koneksi database gagal.");
}

// Ambil role user dari session
$role = $_SESSION['user_role'] ?? 'customer';
$username = $_SESSION['username'] ?? 'Pengguna';
$userId = $_SESSION['user_id'] ?? 0;

// Tampilan berbeda untuk admin dan customer
if ($role === 'admin') {
    // Dashboard Admin
    ?>
    <div class="row">
        <!-- Welcome Card -->
        <div class="col-md-12 mb-4">
            <div class="card bg-gradient-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="card-title mb-1">Selamat Datang, <?= htmlspecialchars($username) ?>!</h3>
                            <p class="mb-0">Hari ini: <?= date('l, d F Y') ?></p>
                        </div>
                        <div class="avatar-lg">
                            <i class="fas fa-user-shield fa-3x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistik Utama -->
        <div class="col-md-12 mb-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h3 class="card-title">Statistik Utama</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Total Pengguna -->
                        <div class="col-lg-3 col-6">
                            <div class="small-box bg-gradient-success">
                                <div class="inner">
                                    <h3><?= getTotalUsers() ?></h3>
                                    <p>Pengguna Terdaftar</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-user"></i>
                                </div>
                                <a href="?module=pengguna" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>

                        <!-- Total Pesanan -->
                        <div class="col-lg-3 col-6">
                            <div class="small-box bg-gradient-info">
                                <div class="inner">
                                    <h3><?= getTotalOrders() ?></h3>
                                    <p>Total Pesanan</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-shopping-cart"></i>
                                </div>
                                <a href="?module=laporan" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>

                        <!-- Pendapatan Total -->
                        <div class="col-lg-3 col-6">
                            <div class="small-box bg-gradient-warning">
                                <div class="inner">
                                    <h3>Rp<?= number_format(getTotalRevenue(), 0, ',', '.') ?></h3>
                                    <p>Total Pendapatan</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-money-bill-wave"></i>
                                </div>
                                <a href="?module=laporan" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>

                        <!-- Pesanan Hari Ini -->
                        <div class="col-lg-3 col-6">
                            <div class="small-box bg-gradient-danger">
                                <div class="inner">
                                    <h3><?= getTodayOrders() ?></h3>
                                    <p>Pesanan Hari Ini</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <a href="?module=laporan" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grafik Penjualan -->
        <div class="col-md-8 mb-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h3 class="card-title">Grafik Penjualan 7 Hari Terakhir</h3>
                </div>
                <div class="card-body">
                    <canvas id="salesChart" height="250"></canvas>
                </div>
            </div>
        </div>

       

        <!-- Pesanan Terbaru -->
        <div class="col-md-12 mb-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h3 class="card-title">Pesanan Terbaru</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID Pesanan</th>
                                    <th>Pengguna</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $recentOrders = getRecentOrders(5);
                                foreach ($recentOrders as $order) {
                                    echo '<tr>
                                        <td>#' . $order['id'] . '</td>
                                        <td>' . htmlspecialchars($order['username']) . '</td>
                                        <td>Rp' . number_format($order['total'], 0, ',', '.') . '</td>
                                        <td><span class="badge ' . getStatusBadge($order['status']) . '">' . ucfirst($order['status']) . '</span></td>
                                        <td>' . date('d M Y H:i', strtotime($order['created_at'])) . '</td>
                                        <td>
                                            <a href="?module=tampil_detail_order&id=' . $order['id'] . '" class="btn btn-sm btn-info">Detail</a>
                                        </td>
                                    </tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h3 class="card-title">Quick Actions</h3>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3 col-6 mb-3">
                            <a href="?module=laporan" class="btn btn-app bg-gradient-primary">
                                <i class="fas fa-chart-bar"></i> Laporan
                            </a>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <a href="?module=pengguna" class="btn btn-app bg-gradient-success">
                                <i class="fas fa-users"></i> Pengguna
                            </a>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <a href="?module=riwayat" class="btn btn-app bg-gradient-info">
                                <i class="fas fa-history"></i> Riwayat
                            </a>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <a href="?module=settings" class="btn btn-app bg-gradient-warning">
                                <i class="fas fa-cog"></i> Pengaturan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    $(document).ready(function() {
        // Sales Chart
        var ctx = document.getElementById('salesChart').getContext('2d');
        var salesData = <?= json_encode(getLast7DaysSales()) ?>;
        
        var chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: salesData.dates,
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: salesData.revenues,
                    backgroundColor: 'rgba(40, 167, 69, 0.2)',
                    borderColor: 'rgba(40, 167, 69, 1)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp' + value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                            }
                        }
                    }
                },
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Rp' + context.raw.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                            }
                        }
                    }
                }
            }
        });
    });
    </script>
    <?php
} else {
    // Dashboard Customer
    ?>
    <div class="row">
        <!-- Welcome Card -->
        <div class="col-md-12 mb-4">
            <div class="card bg-gradient-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="card-title mb-1">Selamat Datang, <?= htmlspecialchars($username) ?>!</h3>
                            <p class="mb-0">Hari ini: <?= date('l, d F Y') ?></p>
                        </div>
                        <div class="avatar-lg">
                            <i class="fas fa-user-circle fa-3x"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="row text-center">
                        <div class="col-4 border-right">
                            <div class="description-block">
                                <h5 class="description-header"><?= getTotalUserOrders($userId) ?></h5>
                                <span class="description-text">PESANAN</span>
                            </div>
                        </div>
                        <div class="col-4 border-right">
                            <div class="description-block">
                                <h5 class="description-header"><?= getCompletedUserOrders($userId) ?></h5>
                                <span class="description-text">SELESAI</span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="description-block">
                                <h5 class="description-header"><?= getPendingUserOrders($userId) ?></h5>
                                <span class="description-text">PENDING</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Promo Banner -->
        <div class="col-md-12 mb-4">
            <div class="card bg-gradient-success text-white">
                <div class="card-body text-center">
                    <h3><i class="fas fa-gift mr-2"></i> PROMO SPESIAL BULAN INI!</h3>
                    <p class="mb-0">Dapatkan bonus dan diskon eksklusif untuk semua pesanan Anda</p>
                </div>
            </div>
        </div>

        <!-- Fitur Utama -->
        <div class="col-md-12 mb-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h3 class="card-title">Fitur Utama</h3>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3 col-6 mb-4">
                            <div class="feature-card p-3 rounded bg-gradient-primary text-white">
                                <div class="feature-icon mb-3">
                                    <i class="fas fa-history fa-3x"></i>
                                </div>
                                <h5>Riwayat</h5>
                                <p>Lihat semua riwayat pembelian Anda</p>
                                <a href="?module=riwayat" class="btn btn-sm btn-light">Lihat</a>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-4">
                            <div class="feature-card p-3 rounded bg-gradient-success text-white">
                                <div class="feature-icon mb-3">
                                    <i class="fas fa-user-cog fa-3x"></i>
                                </div>
                                <h5>Profil</h5>
                                <p>Kelola informasi akun Anda</p>
                                <a href="?module=profile" class="btn btn-sm btn-light">Kelola</a>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-4">
                            <div class="feature-card p-3 rounded bg-gradient-warning text-white">
                                <div class="feature-icon mb-3">
                                    <i class="fas fa-question-circle fa-3x"></i>
                                </div>
                                <h5>Bantuan</h5>
                                <p>Temukan jawaban untuk pertanyaan Anda</p>
                                <a href="#" class="btn btn-sm btn-light">Bantuan</a>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-4">
                            <div class="feature-card p-3 rounded bg-gradient-danger text-white">
                                <div class="feature-icon mb-3">
                                    <i class="fas fa-headset fa-3x"></i>
                                </div>
                                <h5>Dukungan</h5>
                                <p>Hubungi tim dukungan kami</p>
                                <a href="#" class="btn btn-sm btn-light">Hubungi</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pesanan Terbaru -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title">Pesanan Terbaru Anda</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID Pesanan</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $userOrders = getUserOrders($userId, 3);
                                if (count($userOrders) > 0) {
                                    foreach ($userOrders as $order) {
                                        echo '<tr>
                                            <td>#' . $order['id'] . '</td>
                                            <td>Rp' . number_format($order['total'], 0, ',', '.') . '</td>
                                            <td><span class="badge ' . getStatusBadge($order['status']) . '">' . ucfirst($order['status']) . '</span></td>
                                            <td>
                                                <a href="?module=tampil_detail_order&id=' . $order['id'] . '" class="btn btn-sm btn-info">Detail</a>
                                            </td>
                                        </tr>';
                                    }
                                } else {
                                    echo '<tr><td colspan="4" class="text-center py-4">Belum ada pesanan</td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="?module=riwayat" class="btn btn-primary">Lihat Semua Pesanan</a>
                </div>
            </div>
        </div>

        <!-- Informasi Akun -->
       

        <!-- Panduan Cepat -->
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-warning">
                    <h3 class="card-title">Panduan Cepat</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-header">
                                    <h5 class="card-title">Cara Memesan</h5>
                                </div>
                                <div class="card-body">
                                    <ol>
                                        <li>Pilih item yang ingin dibeli</li>
                                        <li>Tambahkan ke keranjang</li>
                                        <li>Lakukan checkout</li>
                                        <li>Selesaikan pembayaran</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-header">
                                    <h5 class="card-title">Status Pesanan</h5>
                                </div>
                                <div class="card-body">
                                    <ul class="list-unstyled">
                                        <li><span class="badge bg-secondary">Pending</span> - Menunggu konfirmasi</li>
                                        <li><span class="badge bg-info">Diproses</span> - Pesanan sedang diproses</li>
                                        <li><span class="badge bg-success">Selesai</span> - Pesanan telah selesai</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-header">
                                    <h5 class="card-title">Butuh Bantuan?</h5>
                                </div>
                                <div class="card-body">
                                    <p>Hubungi kami melalui:</p>
                                    <ul>
                                        <li>Email: support@robloxstore.com</li>
                                        <li>WhatsApp: +62 812 3456 7890</li>
                                        <li>Live Chat: Tersedia 24/7</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
}

// Fungsi-fungsi database
function getTotalUsers() {
    global $conn;
    $query = "SELECT COUNT(*) as total FROM tb_users";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}

function getTotalOrders() {
    global $conn;
    $query = "SELECT COUNT(*) as total FROM orders";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}

function getTotalRevenue() {
    global $conn;
    $query = "SELECT SUM(total) as total FROM orders WHERE status = 'selesai'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return $row['total'] ?? 0;
}

function getTodayOrders() {
    global $conn;
    $today = date('Y-m-d');
    $query = "SELECT COUNT(*) as total FROM orders WHERE DATE(created_at) = '$today'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}

function getLast7DaysSales() {
    global $conn;
    $data = [
        'dates' => [],
        'revenues' => []
    ];
    
    for ($i = 6; $i >= 0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        $data['dates'][] = date('d M', strtotime($date));
        
        $query = "SELECT SUM(total) as revenue FROM orders WHERE DATE(created_at) = '$date' AND status = 'selesai'";
        $result = mysqli_query($conn, $query);
        $row = mysqli_fetch_assoc($result);
        $data['revenues'][] = $row['revenue'] ?? 0;
    }
    
    return $data;
}

function getRecentActivities() {
    global $conn;
    $activities = [];
    
    // Pesanan baru
    $query = "SELECT o.id, u.username, o.total, o.created_at 
              FROM orders o
              JOIN tb_users u ON o.user_id = u.id
              ORDER BY o.created_at DESC
              LIMIT 3";
    $result = mysqli_query($conn, $query);
    while ($row = mysqli_fetch_assoc($result)) {
        $activities[] = [
            'title' => 'Pesanan Baru #' . $row['id'],
            'description' => 'Rp' . number_format($row['total'], 0, ',', '.') . ' oleh ' . $row['username'],
            'time' => timeAgo($row['created_at'])
        ];
    }
    
    // User baru
    $query = "SELECT username, created_at FROM tb_users ORDER BY created_at DESC LIMIT 2";
    $result = mysqli_query($conn, $query);
    while ($row = mysqli_fetch_assoc($result)) {
        $activities[] = [
            'title' => 'User Baru',
            'description' => $row['username'] . ' bergabung',
            'time' => timeAgo($row['created_at'])
        ];
    }
    
    // Status pesanan berubah
    $query = "SELECT o.id, o.status, o.updated_at 
              FROM orders o
              WHERE o.updated_at != o.created_at
              ORDER BY o.updated_at DESC
              LIMIT 2";
    $result = mysqli_query($conn, $query);
    while ($row = mysqli_fetch_assoc($result)) {
        $activities[] = [
            'title' => 'Status Diubah #' . $row['id'],
            'description' => 'Menjadi ' . ucfirst($row['status']),
            'time' => timeAgo($row['updated_at'])
        ];
    }
    
    // Urutkan berdasarkan waktu terbaru
    usort($activities, function($a, $b) {
        return strtotime($b['time']) - strtotime($a['time']);
    });
    
    return array_slice($activities, 0, 5);
}

function getRecentOrders($limit = 5) {
    global $conn;
    $query = "SELECT o.id, u.username, o.total, o.status, o.created_at 
              FROM orders o
              JOIN tb_users u ON o.user_id = u.id
              ORDER BY o.created_at DESC
              LIMIT $limit";
    $result = mysqli_query($conn, $query);
    $orders = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $orders[] = $row;
    }
    return $orders;
}

function getStatusBadge($status) {
    switch ($status) {
        case 'selesai': return 'bg-success';
        case 'diproses': return 'bg-info';
        case 'dibatalkan': return 'bg-danger';
        default: return 'bg-secondary';
    }
}

// Fungsi untuk customer
function getTotalUserOrders($userId) {
    global $conn;
    $query = "SELECT COUNT(*) as total FROM orders WHERE user_id = $userId";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return $row['total'] ?? 0;
}

function getCompletedUserOrders($userId) {
    global $conn;
    $query = "SELECT COUNT(*) as total FROM orders WHERE user_id = $userId AND status = 'selesai'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return $row['total'] ?? 0;
}

function getPendingUserOrders($userId) {
    global $conn;
    $query = "SELECT COUNT(*) as total FROM orders WHERE user_id = $userId AND status = 'pending'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return $row['total'] ?? 0;
}

function getUserOrders($userId, $limit = 3) {
    global $conn;
    $query = "SELECT id, total, status, created_at 
              FROM orders 
              WHERE user_id = $userId
              ORDER BY created_at DESC
              LIMIT $limit";
    $result = mysqli_query($conn, $query);
    $orders = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $orders[] = $row;
    }
    return $orders;
}

function getJoinDate($userId) {
    global $conn;
    $query = "SELECT created_at FROM tb_users WHERE id = $userId";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return date('d M Y', strtotime($row['created_at']));
}

function timeAgo($datetime) {
    $time = strtotime($datetime);
    $diff = time() - $time;
    
    if ($diff < 60) {
        return 'Baru saja';
    } elseif ($diff < 3600) {
        $mins = floor($diff / 60);
        return $mins . ' menit lalu';
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return $hours . ' jam lalu';
    } elseif ($diff < 604800) {
        $days = floor($diff / 86400);
        return $days . ' hari lalu';
    } else {
        return date('d M Y', $time);
    }
}
?>