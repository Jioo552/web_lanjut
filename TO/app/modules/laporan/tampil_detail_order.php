<?php
require_once "conf/config.php";

// Validasi parameter order_id
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Parameter order tidak valid'
        }).then(() => {
            window.location.href = 'main.php?module=" . ($_SESSION['user_role'] == 'admin' ? 'laporan&tab=pets' : 'riwayat') . "';
        });
    </script>";
    exit();
}

$orderId = (int)$_GET['id'];
$userId = $_SESSION['user_id'];
$isAdmin = ($_SESSION['user_role'] == 'admin');

// Ambil data order
$query = "SELECT o.*, u.username as customer_name, u.email as customer_email 
          FROM orders o
          JOIN tb_users u ON o.user_id = u.id
          WHERE o.id = ?" . ($isAdmin ? "" : " AND o.user_id = ?");
          
$stmt = db_prepare($query);

if ($isAdmin) {
    mysqli_stmt_bind_param($stmt, "i", $orderId);
} else {
    mysqli_stmt_bind_param($stmt, "ii", $orderId, $userId);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$order = mysqli_fetch_assoc($result);

if (!$order) {
    echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Order tidak ditemukan atau Anda tidak memiliki akses'
        }).then(() => {
            window.location.href = 'main.php?module=" . ($isAdmin ? 'laporan&tab=pets' : 'riwayat') . "';
        });
    </script>";
    exit();
}

// Ambil item order
$query = "SELECT oi.*, p.name, p.image, p.rarity 
          FROM order_items oi
          JOIN pets p ON oi.pet_id = p.id
          WHERE oi.order_id = ?";
$stmt = db_prepare($query);
mysqli_stmt_bind_param($stmt, "i", $orderId);
mysqli_stmt_execute($stmt);
$orderItems = mysqli_stmt_get_result($stmt)->fetch_all(MYSQLI_ASSOC);

// Hitung total untuk verifikasi
$calculatedTotal = array_reduce($orderItems, function($total, $item) {
    return $total + ($item['price'] * $item['quantity']);
}, 0);

// Proses update status jika admin
if ($isAdmin && $_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $newStatus = $_POST['status'];
    $allowedStatuses = ['pending', 'diproses', 'selesai', 'dibatalkan'];
    
    if (in_array($newStatus, $allowedStatuses)) {
        $updateQuery = "UPDATE orders SET status = ? WHERE id = ?";
        $stmt = db_prepare($updateQuery);
        mysqli_stmt_bind_param($stmt, "si", $newStatus, $orderId);
        
        if (mysqli_stmt_execute($stmt)) {
            $order['status'] = $newStatus;
            $successMsg = "Status order berhasil diupdate ke " . ucfirst($newStatus);
        } else {
            $errorMsg = "Gagal mengupdate status order";
        }
    } else {
        $errorMsg = "Status tidak valid";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Order #<?= $orderId ?> - <?= $isAdmin ? 'Admin Panel' : 'Pesanan Saya' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        .order-detail-container {
            background-color: #f8f9fa;
            min-height: 100vh;
            padding: 2rem 0;
        }
        .detail-card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            border: none;
        }
        .card-header-custom {
            background: linear-gradient(135deg, <?= $isAdmin ? '#343a40' : '#28a745' ?> 0%, <?= $isAdmin ? '#212529' : '#218838' ?> 100%);
            color: white;
            border-radius: 10px 10px 0 0 !important;
        }
        .item-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
        }
        .badge-pending {
            background-color: #6c757d;
            color: white;
        }
        .badge-diproses {
            background-color: #17a2b8;
            color: white;
        }
        .badge-selesai {
            background-color: #28a745;
            color: white;
        }
        .badge-dibatalkan {
            background-color: #dc3545;
            color: white;
        }
        .payment-proof {
            max-width: 100%;
            max-height: 300px;
            border-radius: 5px;
            border: 1px solid #dee2e6;
        }
        .status-form {
            max-width: 300px;
        }
        .instruction-box {
            border-left: 4px solid #28a745;
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 0 5px 5px 0;
        }
    </style>
</head>
<body>
    <div class="order-detail-container">
        <div class="container">
            <div class="row mb-4">
                <div class="col-12">
                    <a href="main.php?module=<?= $isAdmin ? 'laporan&tab=pets' : 'riwayat' ?>" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i> Kembali ke <?= $isAdmin ? 'Daftar Order' : 'Riwayat Pesanan' ?>
                    </a>
                </div>
            </div>
            
            <div class="row">
                <div class="col-lg-8">
                    <div class="card detail-card mb-4">
                        <div class="card-header card-header-custom">
                            <h4 class="mb-0">
                                <i class="fas fa-receipt me-2"></i>Detail Order #<?= $orderId ?>
                            </h4>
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
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <h5>Informasi Order</h5>
                                    <table class="table table-sm">
                                        <tr>
                                            <th width="40%">ID Order</th>
                                            <td>#<?= $orderId ?></td>
                                        </tr>
                                        <tr>
                                            <th>Tanggal</th>
                                            <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Status</th>
                                            <td>
                                                <?php $statusClass = 'badge-' . $order['status']; ?>
                                                <span class="badge <?= $statusClass ?>">
                                                    <?= ucfirst($order['status']) ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Total</th>
                                            <td class="fw-bold">Rp<?= number_format($order['total'], 0, ',', '.') ?></td>
                                        </tr>
                                        <?php if ($isAdmin && $calculatedTotal != $order['total']): ?>
                                        <tr class="table-warning">
                                            <th>Total Hitung</th>
                                            <td>Rp<?= number_format($calculatedTotal, 0, ',', '.') ?></td>
                                        </tr>
                                        <?php endif; ?>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <h5>Informasi <?= $isAdmin ? 'Customer' : 'Penerima' ?></h5>
                                    <table class="table table-sm">
                                        <tr>
                                            <th width="40%">Nama</th>
                                            <td><?= htmlspecialchars($order['customer_name']) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Email</th>
                                            <td><?= htmlspecialchars($order['customer_email']) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Game ID</th>
                                            <td><?= htmlspecialchars($order['game_id']) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Metode Bayar</th>
                                            <td><?= ucfirst($order['payment_method'] ?? 'transfer') ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            
                            <h5 class="mb-3">Item Pesanan</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Item</th>
                                            <?php if ($isAdmin): ?>
                                            <th>Rarity</th>
                                            <?php endif; ?>
                                            <th>Harga</th>
                                            <th>Qty</th>
                                            <th>Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($orderItems as $item): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="dist/img/pets/<?= htmlspecialchars($item['image']) ?>" 
                                                         class="item-img me-3">
                                                    <div>
                                                        <h6 class="mb-0"><?= htmlspecialchars($item['name']) ?></h6>
                                                        <?php if ($isAdmin): ?>
                                                        <small class="text-muted">ID: <?= $item['pet_id'] ?></small>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </td>
                                            <?php if ($isAdmin): ?>
                                            <td><?= htmlspecialchars($item['rarity']) ?></td>
                                            <?php endif; ?>
                                            <td>Rp<?= number_format($item['price'], 0, ',', '.') ?></td>
                                            <td><?= $item['quantity'] ?></td>
                                            <td>Rp<?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <?php if ($isAdmin): ?>
                    <div class="card detail-card mb-4">
                        <div class="card-header card-header-custom">
                            <h5 class="mb-0"><i class="fas fa-cog me-2"></i>Admin Actions</h5>
                        </div>
                        <div class="card-body">
                            <h6 class="mb-3">Update Status Order</h6>
                            <form method="POST" class="status-form">
                                <div class="mb-3">
                                    <select name="status" class="form-select" required>
                                        <option value="pending" <?= $order['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="diproses" <?= $order['status'] == 'diproses' ? 'selected' : '' ?>>Diproses</option>
                                        <option value="selesai" <?= $order['status'] == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                                        <option value="dibatalkan" <?= $order['status'] == 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
                                    </select>
                                </div>
                                <button type="submit" name="update_status" class="btn btn-primary w-100">
                                    <i class="fas fa-save me-2"></i>Update Status
                                </button>
                            </form>
                            
                            <hr class="my-4">
                            
                            <h6 class="mb-3">Bukti Pembayaran</h6>
                            <?php if (!empty($order['payment_proof'])): ?>
                            <div class="text-center mb-3">
                                <img src="dist/img/payments/<?= htmlspecialchars($order['payment_proof']) ?>" 
                                     class="payment-proof img-fluid mb-2">
                                <a href="dist/img/payments/<?= htmlspecialchars($order['payment_proof']) ?>" 
                                   target="_blank" class="btn btn-sm btn-outline-secondary">
                                    <i class="fas fa-expand me-1"></i> Lihat Full Size
                                </a>
                            </div>
                            <?php else: ?>
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i> Belum ada bukti pembayaran
                            </div>
                            <?php endif; ?>
                            
                            <hr class="my-4">
                            
                            <h6 class="mb-3">Actions</h6>
                            <div class="d-grid gap-2">
                                <a href="#" class="btn btn-outline-danger" id="deleteOrderBtn">
                                    <i class="fas fa-trash-alt me-2"></i> Hapus Order
                                </a>
                                <a href="#" class="btn btn-outline-secondary">
                                    <i class="fas fa-print me-2"></i> Cetak Invoice
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card detail-card">
                        <div class="card-header card-header-custom">
                            <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi Tambahan</h5>
                        </div>
                        <div class="card-body">
                            <h6>Catatan Admin</h6>
                            <textarea class="form-control mb-3" rows="3" placeholder="Tambah catatan..."></textarea>
                            <button class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-save me-1"></i> Simpan Catatan
                            </button>
                            
                            <hr class="my-3">
                            
                            <h6>Timeline Order</h6>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="fas fa-circle text-success me-2"></i>
                                    <span>Order dibuat - <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></span>
                                </li>
                                <?php if ($order['status'] != 'pending'): ?>
                                <li class="mb-2">
                                    <i class="fas fa-circle text-primary me-2"></i>
                                    <span>Status diupdate ke <?= $order['status'] ?> - <?= date('d/m/Y H:i') ?></span>
                                </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="card detail-card mb-4">
                        <div class="card-header card-header-custom">
                            <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Status Pesanan</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <?php $statusClass = 'badge-' . $order['status']; ?>
                                <span class="badge <?= $statusClass ?> me-2" style="font-size: 1rem;">
                                    <?= ucfirst($order['status']) ?>
                                </span>
                                <span><?= $order['status'] == 'selesai' ? 'Pesanan selesai' : 'Pesanan dalam proses' ?></span>
                            </div>
                            
                            <?php if ($order['status'] == 'pending'): ?>
                            <div class="alert alert-info">
                                <h6><i class="fas fa-clock me-2"></i>Menunggu Pembayaran</h6>
                                <p class="mb-0">Silakan selesaikan pembayaran untuk memproses pesanan Anda</p>
                            </div>
                            <?php elseif ($order['status'] == 'diproses'): ?>
                            <div class="alert alert-primary">
                                <h6><i class="fas fa-cog me-2"></i>Pesanan Diproses</h6>
                                <p class="mb-0">Pesanan Anda sedang kami proses, harap tunggu konfirmasi selanjutnya</p>
                            </div>
                            <?php elseif ($order['status'] == 'selesai'): ?>
                            <div class="alert alert-success">
                                <h6><i class="fas fa-check-circle me-2"></i>Pesanan Selesai</h6>
                                <p class="mb-0">Pesanan Anda telah selesai diproses. Terima kasih telah berbelanja!</p>
                            </div>
                            <?php elseif ($order['status'] == 'dibatalkan'): ?>
                            <div class="alert alert-danger">
                                <h6><i class="fas fa-times-circle me-2"></i>Pesanan Dibatalkan</h6>
                                <p class="mb-0">Pesanan ini telah dibatalkan. Hubungi admin untuk informasi lebih lanjut</p>
                            </div>
                            <?php endif; ?>
                            
                            <hr class="my-3">
                            
                            <?php if (!empty($order['payment_proof'])): ?>
                            <h6 class="mb-3">Bukti Pembayaran Anda</h6>
                            <div class="text-center mb-3">
                                <img src="dist/img/payments/<?= htmlspecialchars($order['payment_proof']) ?>" 
                                     class="payment-proof img-fluid mb-2">
                                <a href="dist/img/payments/<?= htmlspecialchars($order['payment_proof']) ?>" 
                                   target="_blank" class="btn btn-sm btn-outline-secondary">
                                    <i class="fas fa-expand me-1"></i> Lihat Full Size
                                </a>
                            </div>
                            <?php elseif ($order['status'] == 'pending'): ?>
                            <div class="instruction-box">
                                <h6><i class="fas fa-money-bill-wave me-2"></i>Instruksi Pembayaran</h6>
                                <ul class="mb-0 ps-3">
                                    <li>Transfer ke Bank BCA</li>
                                    <li>No. Rekening: 1234567890</li>
                                    <li>Atas Nama: Roblox Store</li>
                                    <li>Jumlah: Rp<?= number_format($order['total'], 0, ',', '.') ?></li>
                                    <li>Sertakan ID Order: #<?= $orderId ?></li>
                                </ul>
                                
                                <hr>
                                
                                <form method="POST" action="upload_proof.php" enctype="multipart/form-data" class="mt-3">
                                    <input type="hidden" name="order_id" value="<?= $orderId ?>">
                                    <div class="mb-3">
                                        <label class="form-label">Upload Bukti Pembayaran</label>
                                        <input type="file" class="form-control" name="payment_proof" accept="image/*" required>
                                    </div>
                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="fas fa-upload me-2"></i>Upload Bukti
                                    </button>
                                </form>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="card detail-card">
                        <div class="card-header card-header-custom">
                            <h5 class="mb-0"><i class="fas fa-question-circle me-2"></i>Butuh Bantuan?</h5>
                        </div>
                        <div class="card-body">
                            <p>Jika Anda memiliki pertanyaan tentang pesanan ini, silakan hubungi kami:</p>
                            <ul class="mb-3">
                                <li><i class="fas fa-envelope me-2"></i> support@robloxstore.com</li>
                                <li><i class="fas fa-phone me-2"></i> +62 21 1234 5678</li>
                                <li><i class="fas fa-comment me-2"></i> Live Chat</li>
                            </ul>
                            <a href="#" class="btn btn-outline-primary w-100">
                                <i class="fas fa-headset me-2"></i> Hubungi Customer Service
                            </a>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    // Konfirmasi sebelum hapus order (hanya untuk admin)
    <?php if ($isAdmin): ?>
    document.getElementById('deleteOrderBtn')?.addEventListener('click', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Hapus Order?',
            text: "Anda yakin ingin menghapus order ini? Tindakan ini tidak dapat dibatalkan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // AJAX untuk hapus order
                fetch('delete_order.php?order_id=<?= $orderId ?>', {
                    method: 'DELETE'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire(
                            'Deleted!',
                            'Order telah dihapus.',
                            'success'
                        ).then(() => {
                            window.location.href = 'main.php?module=laporan&tab=pets';
                        });
                    } else {
                        Swal.fire(
                            'Error!',
                            data.message || 'Gagal menghapus order',
                            'error'
                        );
                    }
                })
                .catch(error => {
                    Swal.fire(
                        'Error!',
                        'Terjadi kesalahan saat menghapus order',
                        'error'
                    );
                });
            }
        });
    });
    <?php endif; ?>
    </script>
</body>
</html>