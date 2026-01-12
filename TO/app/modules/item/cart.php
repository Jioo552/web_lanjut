<?php
//session_start();
require_once "conf/config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../index.php");
    exit;
}

$userId = $_SESSION['user_id'];

// Ambil data keranjang
$query = "SELECT c.id, c.pet_id, p.name, p.description, p.price, p.image, c.quantity 
          FROM cart c 
          JOIN pets p ON c.pet_id = p.id 
          WHERE c.user_id = ?";
$stmt = db_prepare($query);
mysqli_stmt_bind_param($stmt, "i", $userId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$cartItems = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Hitung total
$total = 0;
foreach ($cartItems as $item) {
    $total += $item['price'] * $item['quantity'];
}

// Tampilkan status
$statusMessage = '';
if (isset($_GET['status'])) {
    switch ($_GET['status']) {
        case 'updated':
            $statusMessage = '<div class="alert alert-success">Jumlah item berhasil diperbarui!</div>';
            break;
        case 'deleted':
            $statusMessage = '<div class="alert alert-success">Item berhasil dihapus dari keranjang!</div>';
            break;
        case 'error':
            $statusMessage = '<div class="alert alert-danger">Terjadi kesalahan saat memproses permintaan.</div>';
            break;
        case 'empty':
            $statusMessage = '<div class="alert alert-info">Keranjang belanja kosong.</div>';
            break;
    }
}
?>

<div class="card">
    <div class="card-header bg-success text-white">
        <h3 class="card-title">Keranjang Belanja</h3>
    </div>
    <div class="card-body">
        <?= $statusMessage ?>
        
        <?php if (count($cartItems) > 0): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Gambar</th>
                            <th>Nama Pet</th>
                            <th>Harga Satuan</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cartItems as $item): ?>
                            <tr>
                                <td>
                                    <img src="dist/img/pets/<?= htmlspecialchars($item['image']) ?>" 
                                         alt="<?= htmlspecialchars($item['name']) ?>" 
                                         class="img-thumbnail" style="max-width: 80px;">
                                </td>
                                <td><?= htmlspecialchars($item['name']) ?></td>
                                <td class="text-end">Rp<?= number_format($item['price'], 0, ',', '.') ?></td>
                                <td>
                                    <form action="modules/item/update_cart.php" method="post" class="d-flex">
                                        <input type="hidden" name="cart_id" value="<?= $item['id'] ?>">
                                        <input type="number" name="quantity" value="<?= $item['quantity'] ?>" 
                                               min="1" class="form-control form-control-sm" style="width: 70px;">
                                        <button type="submit" class="btn btn-sm btn-success ms-2">
                                            <i class="fas fa-sync"></i>
                                        </button>
                                    </form>
                                </td>
                                <td class="text-end">Rp<?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?></td>
                                <td class="text-center">
                                    <a href="modules/item/remove_from_cart.php?id=<?= $item['id'] ?>" 
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Yakin ingin menghapus item ini dari keranjang?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="table-group-divider">
                        <tr>
                            <th colspan="4" class="text-end">Total</th>
                            <th class="text-end text-success fw-bold">Rp<?= number_format($total, 0, ',', '.') ?></th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
            <div class="d-flex justify-content-between align-items-center mt-4">
                <a href="?module=item" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Lanjut Belanja
                </a>
                
                <a href="?module=checkout_form" class="btn btn-success btn-lg">
                    <i class="fas fa-check-circle me-1"></i> Checkout Sekarang
                </a>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <div class="mb-4">
                    <i class="fas fa-shopping-cart fa-4x text-muted"></i>
                </div>
                <h4 class="text-muted mb-3">Keranjang belanja kosong</h4>
                <p class="text-muted mb-4">Tambahkan pets favorit Anda ke keranjang untuk memulai pembelian</p>
                <a href="?module=item" class="btn btn-success btn-lg">
                    <i class="fas fa-store me-1"></i> Belanja Sekarang
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>