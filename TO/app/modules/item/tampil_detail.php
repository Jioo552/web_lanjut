<?php
//session_start();
$role = $_SESSION['user_role'] ?? 'customer';
require_once "conf/config.php";

// Periksa koneksi database
if (!$conn) {
    die("Koneksi database gagal.");
}

// Ambil ID dari parameter GET
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$type = isset($_GET['type']) ? $_GET['type'] : 'pet'; // 'pet' atau 'coin'

if ($id <= 0) {
    echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'ID tidak valid!'
        }).then(() => {
            window.location.href = '?module=item';
        });
    </script>";
    exit;
}

// Fungsi untuk mengambil pet berdasarkan ID
function getPetById($id) {
    global $conn;
    
    if (!$conn) {
        die("Koneksi database tidak tersedia");
    }
    
    $query = "SELECT * FROM pets WHERE id = ?";
    $stmt = db_prepare($query);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

// Fungsi untuk mengambil coin berdasarkan ID
function getCoinById($id) {
    global $conn;
    
    if (!$conn) {
        die("Koneksi database tidak tersedia");
    }
    
    $query = "SELECT * FROM coins WHERE id = ?";
    $stmt = db_prepare($query);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

// Tampilkan notifikasi
if (isset($_GET['status'])) {
    $status = $_GET['status'];
    if ($status == 'success') {
        echo '<script>
            Swal.fire({
                icon: "success",
                title: "Berhasil!",
                text: "Data berhasil disimpan.",
            });
        </script>';
    } elseif ($status == 'deleted') {
        echo '<script>
            Swal.fire({
                icon: "success",
                title: "Berhasil!",
                text: "Data berhasil dihapus.",
            });
        </script>';
    }
}

if ($type === 'pet') {
    // Tampilkan detail pet
    $pet = getPetById($id);
    if (!$pet) {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Pet tidak ditemukan!'
            }).then(() => {
                window.location.href = '?module=item';
            });
        </script>";
        exit;
    }
    ?>
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h3 class="card-title">Detail Pet: <?= htmlspecialchars($pet['name']) ?></h3>
                    <div class="card-tools">
                        <a href="?module=item" class="btn btn-light">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-5 text-center">
                            <img src="dist/img/pets/<?= htmlspecialchars($pet['image']) ?>" 
                                alt="<?= htmlspecialchars($pet['name']) ?>" class="img-fluid rounded mb-4" style="max-height: 300px;">
                        </div>
                        <div class="col-md-7">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="30%">Nama</th>
                                    <td><?= htmlspecialchars($pet['name']) ?></td>
                                </tr>
                                <tr>
                                    <th>Rarity</th>
                                    <td><span class="badge bg-primary"><?= htmlspecialchars($pet['rarity']) ?></span></td>
                                </tr>
                                <tr>
                                    <th>Harga</th>
                                    <td class="text-success fw-bold">Rp<?= number_format($pet['price'], 0, ',', '.') ?></td>
                                </tr>
                                <tr>
                                    <th>Terjual</th>
                                    <td><?= $pet['sold'] ?></td>
                                </tr>
                                <tr>
                                    <th>Deskripsi</th>
                                    <td><?= nl2br(htmlspecialchars($pet['description'])) ?></td>
                                </tr>
                            </table>
                            
                            <?php if ($role === 'admin'): ?>
                                <div class="mt-4 d-flex justify-content-center gap-2">
                                    <a href="?module=form_entri_item&id=<?= $pet['id'] ?>" class="btn btn-warning btn-lg">
                                        <i class="fas fa-edit"></i> Edit Pet
                                    </a>
                                    <a href="#" onclick="handleDeletePet(<?= $pet['id'] ?>)" class="btn btn-danger btn-lg">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Fungsi untuk handle delete pet
        function handleDeletePet(petId) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Anda tidak akan dapat mengembalikan pet ini!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'modules/item/hapus.php?id=' + petId;
                }
            });
        }
    </script>
    <?php
} elseif ($type === 'coin') {
    // Tampilkan detail coin
    $coin = getCoinById($id);
    if (!$coin) {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Paket coin tidak ditemukan!'
            }).then(() => {
                window.location.href = '?module=item';
            });
        </script>";
        exit;
    }
    ?>
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header bg-warning">
                    <h3 class="card-title">Detail Paket Coin: <?= htmlspecialchars($coin['name']) ?></h3>
                    <div class="card-tools">
                        <a href="?module=item" class="btn btn-light">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-5 text-center">
                            <h1 class="display-1 text-warning">
                                <i class="fas fa-coins"></i>
                            </h1>
                            <h2 class="text-warning mt-3"><?= number_format($coin['coin_amount'], 0, ',', '.') ?> Coins</h2>
                        </div>
                        <div class="col-md-7">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="30%">Nama Paket</th>
                                    <td><?= htmlspecialchars($coin['name']) ?></td>
                                </tr>
                                <tr>
                                    <th>Jumlah Coin</th>
                                    <td><?= number_format($coin['coin_amount'], 0, ',', '.') ?></td>
                                </tr>
                                <?php if ($coin['bonus'] > 0): ?>
                                <tr>
                                    <th>Bonus</th>
                                    <td class="text-success">+ <?= number_format($coin['bonus'], 0, ',', '.') ?> coins</td>
                                </tr>
                                <?php endif; ?>
                                <tr>
                                    <th>Harga</th>
                                    <td class="text-primary fw-bold">Rp<?= number_format($coin['price'], 0, ',', '.') ?></td>
                                </tr>
                                <tr>
                                    <th>Deskripsi</th>
                                    <td><?= nl2br(htmlspecialchars($coin['description'])) ?></td>
                                </tr>
                            </table>
                            
                            <?php if ($role === 'admin'): ?>
                                <div class="mt-4 d-flex justify-content-center gap-2">
                                    <a href="?module=form_entri_item&coin_id=<?= $coin['id'] ?>" class="btn btn-warning btn-lg">
                                        <i class="fas fa-edit"></i> Edit Coin
                                    </a>
                                    <a href="#" onclick="handleDeleteCoin(<?= $coin['id'] ?>)" class="btn btn-danger btn-lg">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Fungsi untuk handle delete coin
        function handleDeleteCoin(coinId) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Anda tidak akan dapat mengembalikan paket coin ini!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'modules/item/hapus_coin.php?id=' + coinId;
                }
            });
        }
    </script>
    <?php
} else {
    echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Tipe tidak valid!'
        }).then(() => {
            window.location.href = '?module=item';
        });
    </script>";
}
?>