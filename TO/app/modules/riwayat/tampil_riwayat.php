<?php
require_once "conf/config.php";

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Ambil riwayat order untuk user yang login
$userId = $_SESSION['user_id'];
$query = "SELECT o.id, o.total, o.status, o.created_at 
          FROM orders o
          WHERE o.user_id = ?
          ORDER BY o.created_at DESC
          LIMIT ? OFFSET ?";
          
$stmt = db_prepare($query);
mysqli_stmt_bind_param($stmt, "iii", $userId, $limit, $offset);
mysqli_stmt_execute($stmt);
$orders = mysqli_stmt_get_result($stmt);

// Hitung total order untuk pagination
$countQuery = "SELECT COUNT(*) as total FROM orders WHERE user_id = ?";
$stmt = db_prepare($countQuery);
mysqli_stmt_bind_param($stmt, "i", $userId);
mysqli_stmt_execute($stmt);
$totalOrders = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total'];
$totalPages = ceil($totalOrders / $limit);
?>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h3 class="card-title">Riwayat Pembelian</h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead class="thead-dark">
                    <tr>
                        <th>ID Order</th>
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
                    <a class="page-link" href="?module=riwayat&page=<?= $i ?>">
                        <?= $i ?>
                    </a>
                </li>
                <?php endfor; ?>
            </ul>
        </nav>
    </div>
</div>