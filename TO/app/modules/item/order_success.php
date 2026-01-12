<?php
//session_start();
require_once "conf/config.php";

// Validasi parameter dan session
if (!isset($_GET['order_id']) || !isset($_SESSION['user_id'])) {
    header("Location: main.php?module=dashboard&status=invalid_order");
    exit;
}

$orderId = (int)$_GET['order_id'];
$userId = (int)$_SESSION['user_id'];
$orderType = isset($_GET['type']) && $_GET['type'] === 'coin' ? 'coin' : 'pet';

// Query data order dengan error handling
try {
    if ($orderType === 'pet') {
        // 1. Ambil data order pet
        $orderQuery = "SELECT o.*, u.nama, u.email as user_email 
                      FROM orders o
                      JOIN tb_users u ON o.user_id = u.id
                      WHERE o.id = ? AND o.user_id = ?
                      LIMIT 1";
        $stmt = mysqli_prepare($conn, $orderQuery);
        
        if (!$stmt) {
            throw new Exception("Database error: " . mysqli_error($conn));
        }
        
        mysqli_stmt_bind_param($stmt, "ii", $orderId, $userId);
        mysqli_stmt_execute($stmt);
        $order = mysqli_stmt_get_result($stmt)->fetch_assoc();
        
        if (!$order) {
            throw new Exception("Order tidak ditemukan atau tidak memiliki akses");
        }
        
        // 2. Ambil item order pet
        $itemsQuery = "SELECT oi.*, p.name, p.image, p.rarity 
                      FROM order_items oi
                      JOIN pets p ON oi.pet_id = p.id
                      WHERE oi.order_id = ?";
        $stmt = mysqli_prepare($conn, $itemsQuery);
        mysqli_stmt_bind_param($stmt, "i", $orderId);
        mysqli_stmt_execute($stmt);
        $orderItems = mysqli_stmt_get_result($stmt)->fetch_all(MYSQLI_ASSOC);
        
        // 3. Hitung total untuk verifikasi
        $calculatedTotal = array_reduce($orderItems, function($total, $item) {
            return $total + ($item['price'] * $item['quantity']);
        }, 0);
    } else {
        // 1. Ambil data order coin
        $orderQuery = "SELECT co.*, u.nama, u.email as user_email, 
                      c.name as coin_name, c.description as coin_description
                      FROM coin_orders co
                      JOIN tb_users u ON co.user_id = u.id
                      JOIN coins c ON co.coin_id = c.id
                      WHERE co.id = ? AND co.user_id = ?
                      LIMIT 1";
        $stmt = mysqli_prepare($conn, $orderQuery);
        
        if (!$stmt) {
            throw new Exception("Database error: " . mysqli_error($conn));
        }
        
        mysqli_stmt_bind_param($stmt, "ii", $orderId, $userId);
        mysqli_stmt_execute($stmt);
        $order = mysqli_stmt_get_result($stmt)->fetch_assoc();
        
        if (!$order) {
            throw new Exception("Order coin tidak ditemukan atau tidak memiliki akses");
        }
        
        $orderItems = []; // Tidak ada items untuk order coin
        $calculatedTotal = $order['price']; // Total langsung dari order
    }
    
    if ($orderType === 'pet' && $calculatedTotal != $order['total']) {
        error_log("Order total mismatch for order $orderId");
    }
    
} catch (Exception $e) {
    // Log error dan redirect
    error_log("Order success error: " . $e->getMessage());
    
    // Tampilkan error menggunakan JavaScript untuk UX yang lebih baik
    echo '<script>
        Swal.fire({
            icon: "error",
            title: "Error",
            text: "'.addslashes($e->getMessage()).'"
        }).then(() => {
            window.location.href = "main.php?module=dashboard";
        });
    </script>';
    exit;
}

// Proses upload bukti pembayaran jika ada
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['payment_proof'])) {
    try {
        $allowedTypes = ['image/jpeg', 'image/png'];
        $maxSize = 2 * 1024 * 1024; // 2MB
        
        if ($_FILES['payment_proof']['error'] !== UPLOAD_ERR_OK) {
            throw new Exception("Error upload file");
        }
        
        if (!in_array($_FILES['payment_proof']['type'], $allowedTypes)) {
            throw new Exception("Format file harus JPG atau PNG");
        }
        
        if ($_FILES['payment_proof']['size'] > $maxSize) {
            throw new Exception("Ukuran file maksimal 2MB");
        }
        
        $targetDir = "dist/img/payments/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }
        
        $extension = pathinfo($_FILES['payment_proof']['name'], PATHINFO_EXTENSION);
        $fileName = 'proof_' . $orderId . '_' . time() . '.' . $extension;
        $targetFile = $targetDir . $fileName;
        
        if (!move_uploaded_file($_FILES['payment_proof']['tmp_name'], $targetFile)) {
            throw new Exception("Gagal menyimpan file");
        }
        
        // Update database
        $updateQuery = $orderType === 'pet' 
            ? "UPDATE orders SET payment_proof = ? WHERE id = ?"
            : "UPDATE coin_orders SET payment_proof = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $updateQuery);
        mysqli_stmt_bind_param($stmt, "si", $fileName, $orderId);
        
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception("Gagal update bukti pembayaran");
        }
        
        $order['payment_proof'] = $fileName;
        
        $successMsg = "Bukti pembayaran berhasil diupload";
        
    } catch (Exception $e) {
        $errorMsg = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success - Roblox Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        .order-success-container {
            background-color: #f8f9fa;
            min-height: 100vh;
            padding: 2rem 0;
        }
        .success-card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            border: none;
        }
        .success-header {
            background: linear-gradient(135deg, #28a745 0%, #218838 100%);
            color: white;
            border-radius: 10px 10px 0 0 !important;
        }
        .payment-proof {
            max-width: 100%;
            height: auto;
            border-radius: 5px;
            border: 1px solid #dee2e6;
        }
        .item-card {
            border-left: 3px solid #28a745;
        }
        .status-badge {
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
        }
        .coin-icon {
            font-size: 3rem;
            color: #ffc107;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="order-success-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card success-card mb-4">
                        <div class="card-header success-header text-center">
                            <h3><i class="fas fa-check-circle me-2"></i>Pesanan Berhasil #<?= $orderId ?></h3>
                            <?php if ($orderType === 'coin'): ?>
                                <p class="mb-0">Paket Coin: <?= htmlspecialchars($order['coin_name']) ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                            <?php if (isset($successMsg)): ?>
                                <div class="alert alert-success">
                                    <i class="fas fa-check-circle me-2"></i><?= $successMsg ?>
                                </div>
                            <?php elseif (isset($errorMsg)): ?>
                                <div class="alert alert-danger">
                                    <i class="fas fa-exclamation-circle me-2"></i><?= $errorMsg ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="alert alert-success">
                                <h5><i class="fas fa-check me-2"></i>Terima kasih telah berbelanja!</h5>
                                <p class="mb-0">Pesanan Anda telah berhasil diproses. Silakan lakukan pembayaran untuk menyelesaikan transaksi.</p>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <div class="card h-100">
                                        <div class="card-header bg-light">
                                            <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Instruksi Pembayaran</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="alert alert-info">
                                                <h6><i class="fas fa-money-bill-wave me-2"></i>Transfer ke:</h6>
                                                <ul class="mb-0">
                                                    <li><strong>Bank:</strong> BCA</li>
                                                    <li><strong>No. Rekening:</strong> 1234567890</li>
                                                    <li><strong>Atas Nama:</strong> Roblox Store</li>
                                                    <li><strong>Jumlah:</strong> Rp<?= number_format($order['total'] ?? $order['price'], 0, ',', '.') ?></li>
                                                </ul>
                                                <hr>
                                                <p class="mb-0"><strong>Catatan:</strong> Harap sertakan ID Pesanan <strong>#<?= $orderId ?></strong> dalam keterangan transfer</p>
                                            </div>
                                            
                                            <?php if (empty($order['payment_proof'])): ?>
                                            <div class="mt-4">
                                                <h6><i class="fas fa-upload me-2"></i>Upload Bukti Pembayaran</h6>
                                                <form method="POST" enctype="multipart/form-data">
                                                    <div class="mb-3">
                                                        <input type="file" class="form-control" name="payment_proof" accept="image/*" required>
                                                    </div>
                                                    <button type="submit" class="btn btn-success w-100">
                                                        <i class="fas fa-upload me-2"></i>Upload
                                                    </button>
                                                </form>
                                            </div>
                                            <?php else: ?>
                                                <div class="alert alert-success mt-3">
                                                    <i class="fas fa-check-circle me-2"></i> 
                                                    Bukti pembayaran sudah diupload
                                                </div>
                                                <img src="dist/img/payments/<?= htmlspecialchars($order['payment_proof']) ?>" 
                                                     class="payment-proof img-fluid mt-2" alt="Bukti Pembayaran">
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="card h-100">
                                        <div class="card-header bg-light">
                                            <h5 class="mb-0"><i class="fas fa-receipt me-2"></i>Detail Pesanan</h5>
                                        </div>
                                        <div class="card-body">
                                            <table class="table table-sm">
                                                <tr>
                                                    <th width="40%">ID Pesanan</th>
                                                    <td>#<?= $orderId ?></td>
                                                </tr>
                                                <tr>
                                                    <th>Tanggal</th>
                                                    <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                                                </tr>
                                                <tr>
                                                    <th>Status</th>
                                                    <td>
                                                        <span class="badge status-badge bg-warning text-dark"><?= ucfirst($order['status']) ?></span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>Game ID</th>
                                                    <td><?= htmlspecialchars($order['game_id'] ?? '-') ?></td>
                                                </tr>
                                                <tr>
                                                    <th>Email</th>
                                                    <td><?= htmlspecialchars($order['email'] ?? $order['user_email'] ?? '-') ?></td>
                                                </tr>
                                                <tr>
                                                    <th>Total Pembayaran</th>
                                                    <td class="fw-bold text-success">Rp<?= number_format($order['total'] ?? $order['price'], 0, ',', '.') ?></td>
                                                </tr>
                                                <?php if ($orderType === 'coin'): ?>
                                                <tr>
                                                    <th>Total Coins</th>
                                                    <td class="fw-bold text-primary">
                                                        <?= number_format($order['total_coins'], 0, ',', '.') ?> coins
                                                        <?php if ($order['bonus'] > 0): ?>
                                                            <span class="text-success">(+<?= number_format($order['bonus'], 0, ',', '.') ?> bonus)</span>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                                <?php endif; ?>
                                            </table>
                                            
                                            <?php if ($orderType === 'pet'): ?>
                                                <h6 class="mt-4"><i class="fas fa-box-open me-2"></i>Item Pesanan</h6>
                                                <div class="list-group">
                                                    <?php foreach ($orderItems as $item): ?>
                                                    <div class="list-group-item item-card mb-2">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <div class="d-flex align-items-center">
                                                                <img src="dist/img/pets/<?= htmlspecialchars($item['image']) ?>" 
                                                                     class="rounded me-3" width="50" height="50">
                                                                <div>
                                                                    <h6 class="mb-0"><?= htmlspecialchars($item['name']) ?></h6>
                                                                    <small class="text-muted"><?= htmlspecialchars($item['rarity']) ?></small>
                                                                </div>
                                                            </div>
                                                            <div class="text-end">
                                                                <small><?= $item['quantity'] ?> x Rp<?= number_format($item['price'], 0, ',', '.') ?></small>
                                                                <div class="fw-bold">Rp<?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php elseif ($orderType === 'coin'): ?>
                                                <div class="text-center mt-4">
                                                    <div class="coin-icon">
                                                        <i class="fas fa-coins"></i>
                                                    </div>
                                                    <h2 class="text-warning"><?= number_format($order['total_coins'], 0, ',', '.') ?> Coins</h2>
                                                    <?php if ($order['bonus'] > 0): ?>
                                                        <p class="text-success">+ Bonus <?= number_format($order['bonus'], 0, ',', '.') ?> coins!</p>
                                                    <?php endif; ?>
                                                    <p><?= htmlspecialchars($order['coin_description']) ?></p>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="text-center mt-4">
                                <a href="main.php?module=item" class="btn btn-success btn-lg px-4 me-3">
                                    <i class="fas fa-shopping-cart me-2"></i> Lanjut Belanja
                                </a>
                                <a href="main.php?module=riwayat" class="btn btn-outline-success btn-lg px-4">
                                    <i class="fas fa-history me-2"></i> Lihat Riwayat
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <h5><i class="fas fa-info-circle me-2"></i>Informasi Penting</h5>
                        <ul class="mb-0">
                            <li>Pesanan akan diproses dalam 1-2 jam setelah pembayaran dikonfirmasi</li>
                            <li>Anda akan menerima email konfirmasi jika telah mengisi alamat email</li>
                            <li>Untuk pertanyaan lebih lanjut, hubungi kami melalui live chat atau email</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>