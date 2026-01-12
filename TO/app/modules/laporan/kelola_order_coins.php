<?php
require_once "conf/config.php";

if ($_SESSION['user_role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

// Fungsi untuk mengubah status order coins
if (isset($_GET['ubah_status'])) {
    $orderId = (int)$_GET['id'];
    $newStatus = $_GET['status'];
    
    $allowedStatuses = ['pending', 'diproses', 'selesai', 'dibatalkan'];
    
    if (in_array($newStatus, $allowedStatuses)) {
        $query = "UPDATE coin_orders SET status = ? WHERE id = ?";
        $stmt = db_prepare($query);
        mysqli_stmt_bind_param($stmt, "si", $newStatus, $orderId);
        
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['alert'] = [
                'type' => 'success',
                'message' => 'Status order berhasil diubah'
            ];
        } else {
            $_SESSION['alert'] = [
                'type' => 'danger',
                'message' => 'Gagal mengubah status order'
            ];
        }
    }
    
    header("Location: ?module=laporan&tab=coins");
    exit;
}

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max($page, 1);
$offset = ($page - 1) * $limit;

// Filter
$status = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';

// Query utama - Diperbaiki: Menghapus co.total dan menggunakan c.price * co.coin_amount sebagai total
$query = "SELECT co.id, co.user_id, u.username, c.name AS coin_name, 
                 co.coin_amount, (c.price * co.coin_amount) AS total, co.status, co.created_at 
          FROM coin_orders co
          JOIN tb_users u ON co.user_id = u.id
          JOIN coins c ON co.coin_id = c.id
          WHERE 1=1";

$countQuery = "SELECT COUNT(*) as total FROM coin_orders co WHERE 1=1";

// Tambahkan filter status
if ($status && in_array($status, ['pending', 'diproses', 'selesai', 'dibatalkan'])) {
    $query .= " AND co.status = '$status'";
    $countQuery .= " AND co.status = '$status'";
}

// Tambahkan filter pencarian
if ($search) {
    $safeSearch = mysqli_real_escape_string($conn, $search);
    $query .= " AND (u.username LIKE '%$safeSearch%' OR co.id = '$safeSearch')";
    $countQuery .= " AND (u.username LIKE '%$safeSearch%' OR co.id = '$safeSearch')";
}

// Query untuk total data
$countResult = mysqli_query($conn, $countQuery);
$totalOrders = mysqli_fetch_assoc($countResult)['total'];
$totalPages = ceil($totalOrders / $limit);

// Tambahkan sorting dan limit
$query .= " ORDER BY co.created_at DESC LIMIT $limit OFFSET $offset";

// Eksekusi query utama
$orders = mysqli_query($conn, $query);

// Tampilkan alert jika ada
if (isset($_SESSION['alert'])) {
    echo '<div class="alert alert-' . $_SESSION['alert']['type'] . '">' . $_SESSION['alert']['message'] . '</div>';
    unset($_SESSION['alert']);
}
?>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h3 class="card-title">Kelola Order Coins</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
            </button>
        </div>
    </div>
    <div class="card-body">
        <!-- Filter Form -->
        <form method="GET" class="mb-4">
            <input type="hidden" name="module" value="laporan">
            <input type="hidden" name="tab" value="coins">
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="">Semua Status</option>
                            <option value="pending" <?= $status == 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="diproses" <?= $status == 'diproses' ? 'selected' : '' ?>>Diproses</option>
                            <option value="selesai" <?= $status == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                            <option value="dibatalkan" <?= $status == 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="form-group">
                        <label>Cari (ID Order atau Username)</label>
                        <input type="text" name="search" class="form-control" value="<?= htmlspecialchars($search) ?>">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group" style="margin-top: 30px;">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="?module=laporan&tab=coins" class="btn btn-secondary">Reset</a>
                    </div>
                </div>
            </div>
        </form>

        <!-- Tabel Order -->
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead class="thead-dark">
                    <tr>
                        <th>ID Order</th>
                        <th>User</th>
                        <th>Paket Coin</th>
                        <th>Jumlah Coins</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($orders) > 0): ?>
                        <?php while ($order = mysqli_fetch_assoc($orders)): ?>
                        <tr>
                            <td>#<?= $order['id'] ?></td>
                            <td><?= htmlspecialchars($order['username']) ?></td>
                            <td><?= htmlspecialchars($order['coin_name']) ?></td>
                            <td><?= number_format($order['coin_amount'], 0, ',', '.') ?></td>
                            <td>Rp<?= number_format($order['total'], 0, ',', '.') ?></td>
                            <td>
                                <span class="badge 
                                    <?= $order['status'] == 'selesai' ? 'bg-success' : 
                                       ($order['status'] == 'dibatalkan' ? 'bg-danger' : 
                                       ($order['status'] == 'diproses' ? 'bg-warning' : 'bg-secondary')) ?>">
                                    <?= ucfirst($order['status']) ?>
                                </span>
                            </td>
                            <td><?= date('d M Y H:i', strtotime($order['created_at'])) ?></td>
                            <td>
                               
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center">Tidak ada data order</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <nav>
            <ul class="pagination justify-content-center">
                <?php if ($page > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="?module=laporan&tab=coins&page=<?= $page-1 ?>&status=<?= $status ?>&search=<?= urlencode($search) ?>">
                        &laquo;
                    </a>
                </li>
                <?php endif; ?>
                
                <?php 
                $startPage = max(1, $page - 2);
                $endPage = min($totalPages, $page + 2);
                
                for ($i = $startPage; $i <= $endPage; $i++): ?>
                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                    <a class="page-link" href="?module=laporan&tab=coins&page=<?= $i ?>&status=<?= $status ?>&search=<?= urlencode($search) ?>">
                        <?= $i ?>
                    </a>
                </li>
                <?php endfor; ?>
                
                <?php if ($page < $totalPages): ?>
                <li class="page-item">
                    <a class="page-link" href="?module=laporan&tab=coins&page=<?= $page+1 ?>&status=<?= $status ?>&search=<?= urlencode($search) ?>">
                        &raquo;
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
    <div class="card-footer">
        <div class="float-right">
            Total Data: <strong><?= number_format($totalOrders, 0, ',', '.') ?></strong>
        </div>
    </div>
</div>