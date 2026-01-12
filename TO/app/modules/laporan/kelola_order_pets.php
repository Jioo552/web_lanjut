<?php
//session_start();
require_once "conf/config.php";

if ($_SESSION['user_role'] !== 'admin') {
    header('Location: ../../index.php');
    exit;
}

// Fungsi untuk mengubah status order
if (isset($_GET['ubah_status'])) {
    $orderId = $_GET['id'];
    $newStatus = $_GET['status'];
    
    $query = "UPDATE orders SET status = ? WHERE id = ?";
    $stmt = db_prepare($query);
    mysqli_stmt_bind_param($stmt, "si", $newStatus, $orderId);
    mysqli_stmt_execute($stmt);
    
    header("Location: kelola_order_pets.php?status=updated");
    exit;
}

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Filter
$status = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';

$query = "SELECT o.id, o.user_id, u.username, o.total, o.status, o.created_at 
          FROM orders o
          JOIN tb_users u ON o.user_id = u.id
          WHERE 1=1";

$countQuery = "SELECT COUNT(*) as total FROM orders o WHERE 1=1";

if ($status) {
    $query .= " AND o.status = '$status'";
    $countQuery .= " AND o.status = '$status'";
}

if ($search) {
    $query .= " AND (u.username LIKE '%$search%' OR o.id = '$search')";
    $countQuery .= " AND (u.username LIKE '%$search%' OR o.id = '$search')";
}

$query .= " ORDER BY o.created_at DESC LIMIT $limit OFFSET $offset";

// Eksekusi query
$orders = mysqli_query($conn, $query);
$countResult = mysqli_query($conn, $countQuery);
$totalOrders = mysqli_fetch_assoc($countResult)['total'];
$totalPages = ceil($totalOrders / $limit);
?>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h3 class="card-title">Kelola Order Pets</h3>
    </div>
    <div class="card-body">
        <!-- Filter Form -->
        <form method="GET" class="mb-4">
            <input type="hidden" name="module" value="laporan">
            <input type="hidden" name="tab" value="pets">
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
                        <a href="?module=laporan&tab=pets" class="btn btn-secondary">Reset</a>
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
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = mysqli_fetch_assoc($orders)): ?>
                    <tr>
                        <td>#<?= $order['id'] ?></td>
                        <td><?= htmlspecialchars($order['username']) ?></td>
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
                            <a href="?module=tampil_detail_order&id=<?= $order['id'] ?>" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                            
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <nav>
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                    <a class="page-link" href="?module=laporan&tab=pets&page=<?= $i ?>&status=<?= $status ?>&search=<?= $search ?>">
                        <?= $i ?>
                    </a>
                </li>
                <?php endfor; ?>
            </ul>
        </nav>
    </div>
</div>