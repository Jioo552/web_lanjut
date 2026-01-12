<?php
//session_start();
require_once "conf/config.php";

// Validasi session dan koneksi database
if (!isset($_SESSION['user_id']) || !$conn) {
    header("Location: index.php");
    exit();
}

$userId = $_SESSION['user_id'];

// Query untuk mendapatkan item keranjang dengan error handling
try {
    $cartQuery = "SELECT c.id, c.pet_id, p.name, p.price, p.image, p.rarity, c.quantity 
                 FROM cart c 
                 JOIN pets p ON c.pet_id = p.id 
                 WHERE c.user_id = ?";
    $stmt = mysqli_prepare($conn, $cartQuery);
    
    if (!$stmt) {
        throw new Exception("Database error: " . mysqli_error($conn));
    }
    
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $cartItems = mysqli_fetch_all($result, MYSQLI_ASSOC);
    
    if (empty($cartItems)) {
        header("Location: main.php?module=cart&status=empty");
        exit();
    }

    // Hitung total
    $total = 0;
    foreach ($cartItems as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    
} catch (Exception $e) {
    error_log("Checkout form error: " . $e->getMessage());
    header("Location: main.php?module=cart&status=error");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Roblox Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        .checkout-container {
            background-color: #f8f9fa;
            min-height: 100vh;
            padding: 2rem 0;
        }
        .payment-card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            border: none;
        }
        .payment-header {
            background: linear-gradient(135deg, #28a745 0%, #218838 100%);
            color: white;
            border-radius: 10px 10px 0 0 !important;
        }
        .item-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
        }
        .btn-confirm {
            background-color: #28a745;
            color: white;
            transition: all 0.3s;
        }
        .btn-confirm:hover {
            background-color: #218838;
            transform: translateY(-2px);
        }
        .loading-spinner {
            display: none;
        }
    </style>
</head>
<body>
    <div class="checkout-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card payment-card mb-4">
                        <div class="card-header payment-header">
                            <h4 class="mb-0"><i class="fas fa-credit-card me-2"></i>Checkout Pembayaran</h4>
                        </div>
                        <div class="card-body">
                            <form id="checkoutForm" enctype="multipart/form-data">
                                <input type="hidden" name="module" value="process_checkout">
                                
                                <div class="mb-4">
                                    <h5 class="mb-3">Ringkasan Pesanan</h5>
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Item</th>
                                                    <th>Harga</th>
                                                    <th>Qty</th>
                                                    <th>Subtotal</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($cartItems as $item): ?>
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <img src="dist/img/pets/<?= htmlspecialchars($item['image']) ?>" 
                                                                 class="item-img me-3">
                                                            <div>
                                                                <h6 class="mb-0"><?= htmlspecialchars($item['name']) ?></h6>
                                                                <small class="text-muted"><?= htmlspecialchars($item['rarity']) ?></small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>Rp<?= number_format($item['price'], 0, ',', '.') ?></td>
                                                    <td><?= $item['quantity'] ?></td>
                                                    <td>Rp<?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?></td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                            <tfoot class="table-group-divider">
                                                <tr>
                                                    <th colspan="3" class="text-end">Total</th>
                                                    <th class="text-success">Rp<?= number_format($total, 0, ',', '.') ?></th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <h5 class="mb-3">Informasi Pembayaran</h5>
                                    
                                    <div class="alert alert-info">
                                        <h6><i class="fas fa-info-circle me-2"></i>Instruksi Pembayaran</h6>
                                        <ul class="mb-0">
                                            <li><strong>Bank:</strong> BCA</li>
                                            <li><strong>No. Rekening:</strong> 1234567890</li>
                                            <li><strong>Atas Nama:</strong> Roblox Store</li>
                                            <li><strong>Jumlah Transfer:</strong> Rp<?= number_format($total, 0, ',', '.') ?></li>
                                        </ul>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="game_id" class="form-label">Game ID *</label>
                                        <input type="text" class="form-control" id="game_id" name="game_id" required
                                               placeholder="Masukkan ID game Anda">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email Notifikasi</label>
                                        <input type="email" class="form-control" id="email" name="email"
                                               value="<?= $_SESSION['email'] ?? '' ?>"
                                               placeholder="Opsional, untuk menerima notifikasi">
                                    </div>
                                    
                                    <div class="mb-4">
                                        <label for="payment_proof" class="form-label">Upload Bukti Transfer</label>
                                        <input type="file" class="form-control" id="payment_proof" name="payment_proof" 
                                               accept="image/*">
                                        <small class="text-muted">Format: JPG/PNG (maks. 2MB)</small>
                                    </div>
                                </div>
                                
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-confirm btn-lg" id="submitBtn">
                                        <i class="fas fa-check-circle me-2"></i>Konfirmasi Pembayaran
                                    </button>
                                    <div class="text-center mt-2">
                                        <a href="main.php?module=cart" class="text-decoration-none">
                                            <i class="fas fa-arrow-left me-1"></i> Kembali ke Keranjang
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    $(document).ready(function() {
        $('#checkoutForm').on('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = $('#submitBtn');
            const originalText = submitBtn.html();
            
            // Tampilkan loading state
            submitBtn.prop('disabled', true);
            submitBtn.html(`
                <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                Memproses...
            `);
            
            // Kirim data form via AJAX
            const formData = new FormData(this);
            
            $.ajax({
                url: 'modules/item/process_checkout.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        // Redirect ke halaman sukses
                        window.location.href = response.redirect;
                    } else {
                        // Tampilkan error
                        Swal.fire({
                            icon: 'error',
                            title: 'Checkout Gagal',
                            text: response.message || 'Terjadi kesalahan saat memproses checkout',
                            confirmButtonColor: '#28a745'
                        });
                    }
                },
                error: function(xhr) {
                    let errorMessage = 'Terjadi kesalahan koneksi';
                    try {
                        const response = JSON.parse(xhr.responseText);
                        if (response.message) {
                            errorMessage = response.message;
                        }
                    } catch (e) {
                        console.error('Error parsing response:', e);
                    }
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: errorMessage,
                        confirmButtonColor: '#28a745'
                    });
                },
                complete: function() {
                    // Kembalikan tombol ke state semula
                    submitBtn.prop('disabled', false);
                    submitBtn.html(originalText);
                }
            });
        });
    });
    </script>
</body>
</html>