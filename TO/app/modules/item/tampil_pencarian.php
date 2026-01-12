<?php
require_once "conf/config.php";

// Periksa koneksi database
if (!$conn) {
    die("Koneksi database gagal.");
}

$search = $_GET['search'] ?? '';

// Query untuk mencari pets berdasarkan nama atau deskripsi
$query = "SELECT * FROM pets WHERE name LIKE ? OR description LIKE ?";
$searchTerm = '%' . $search . '%';
$stmt = db_prepare($query);
mysqli_stmt_bind_param($stmt, "ss", $searchTerm, $searchTerm);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$pets = [];
while ($row = mysqli_fetch_assoc($result)) {
    $pets[] = $row;
}
?>

<div class="card">
    <div class="card-header bg-success text-white">
        <h3 class="card-title">Hasil Pencarian: <?= htmlspecialchars($search) ?></h3>
        <div class="card-tools">
            <a href="?module=item" class="btn btn-light">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
        <?php if (count($pets) > 0): ?>
            <div class="row">
                <?php foreach ($pets as $pet): ?>
                    <div class="col-md-3 mb-4">
                        <div class="card h-100 pet-card">
                            <img src="dist/img/pets/<?= htmlspecialchars($pet['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($pet['name']) ?>" style="height:200px; object-fit:cover;">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($pet['name']) ?></h5>
                                <p class="card-text"><span class="badge bg-primary"><?= htmlspecialchars($pet['rarity']) ?></span></p>
                                <p class="card-text"><?= htmlspecialchars(substr($pet['description'], 0, 100)) ?>...</p>
                                <p class="card-text text-success fw-bold">Rp<?= number_format($pet['price'], 0, ',', '.') ?></p>
                                <button class="btn btn-success btn-block add-to-cart" data-pet-id="<?= $pet['id'] ?>">
                                    <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                Tidak ditemukan pet dengan kata kunci: <strong><?= htmlspecialchars($search) ?></strong>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('.add-to-cart').click(function() {
            const petId = $(this).data('pet-id');
            $.ajax({
                url: 'modules/item/add_to_cart.php',
                type: 'POST',
                data: { pet_id: petId },
                success: function(response) {
                    const res = JSON.parse(response);
                    if (res.status === 'success') {
                        alert('Pet berhasil ditambahkan ke keranjang!');
                        // Update jumlah keranjang
                        $('#cart-count').text(res.cart_count);
                    } else {
                        alert('Gagal menambahkan ke keranjang: ' + res.message);
                    }
                },
                error: function() {
                    alert('Terjadi kesalahan saat menambahkan ke keranjang.');
                }
            });
        });
    });
</script>