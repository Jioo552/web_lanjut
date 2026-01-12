<?php
session_start();
require_once "conf/config.php";

$user_id = $_SESSION['user_id'];

// Ambil riwayat pets
$pets_query = "SELECT o.*, p.name, p.image 
               FROM orders o
               JOIN order_items oi ON o.id = oi.order_id
               JOIN pets p ON oi.pet_id = p.id
               WHERE o.user_id = ?
               ORDER BY o.created_at DESC";
$pets_stmt = db_prepare($pets_query);
mysqli_stmt_bind_param($pets_stmt, "i", $user_id);
mysqli_stmt_execute($pets_stmt);
$pets_history = mysqli_stmt_get_result($pets_stmt);

// Ambil riwayat coins
$coins_query = "SELECT co.*, c.name 
                FROM coin_orders co
                JOIN coins c ON co.coin_id = c.id
                WHERE co.user_id = ?
                ORDER BY co.created_at DESC";
$coins_stmt = db_prepare($coins_query);
mysqli_stmt_bind_param($coins_stmt, "i", $user_id);
mysqli_stmt_execute($coins_stmt);
$coins_history = mysqli_stmt_get_result($coins_stmt);
?>

<div class="card">
    <div class="card-header bg-info text-white">
        <h3 class="card-title">Dashboard Saya</h3>
    </div>
    <div class="card-body">
        <!-- Saldo Coins -->
        <div class="alert alert-warning">
            <h4><i class="fas fa-coins"></i> Saldo Coins Anda</h4>
            <h2><?= number_format($_SESSION['coin_balance'], 0, ',', '.') ?> Coins</h2>
        </div>
        
        <!-- Riwayat Pembelian Pets -->
        <div class="card mb-4">
            <div class="card-header">
                <h4><i class="fas fa-paw"></i> Riwayat Pembelian Pets</h4>
            </div>
            <div class="card-body">
                <?php if (mysqli_num_rows($pets_history) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Pet</th>
                                    <th>Harga</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($order = mysqli_fetch_assoc($pets_history)): ?>
                                <tr>
                                    <td><?= date('d M Y H:i', strtotime($order['created_at'])) ?></td>
                                    <td>
                                        <img src="dist/img/pets/<?= $order['image'] ?>" width="50" class="mr-2">
                                        <?= $order['name'] ?>
                                    </td>
                                    <td>Rp<?= number_format($order['total'], 0, ',', '.') ?></td>
                                    <td>
                                        <span class="badge 
                                            <?= $order['status'] == 'pending' ? 'bg-warning' : '' ?>
                                            <?= $order['status'] == 'diproses' ? 'bg-info' : '' ?>
                                            <?= $order['status'] == 'selesai' ? 'bg-success' : '' ?>
                                            <?= $order['status'] == 'batal' ? 'bg-danger' : '' ?>
                                        ">
                                            <?= ucfirst($order['status']) ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">Belum ada riwayat pembelian pets</div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Riwayat Pembelian Coins -->
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-coins"></i> Riwayat Pembelian Coins</h4>
            </div>
            <div class="card-body">
                <?php if (mysqli_num_rows($coins_history) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Paket</th>
                                    <th>Jumlah</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($order = mysqli_fetch_assoc($coins_history)): ?>
                                <tr>
                                    <td><?= date('d M Y H:i', strtotime($order['created_at'])) ?></td>
                                    <td><?= $order['name'] ?></td>
                                    <td><?= number_format($order['coin_amount'], 0, ',', '.') ?> coins</td>
                                    <td>Rp<?= number_format($order['total'], 0, ',', '.') ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">Belum ada riwayat pembelian coins</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>