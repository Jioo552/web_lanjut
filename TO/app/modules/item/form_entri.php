<?php
//session_start();
require_once "conf/config.php";

// Periksa koneksi
if (!$conn) {
    die("Koneksi database gagal.");
}

$role = $_SESSION['user_role'] ?? 'customer';

// Tampilkan notifikasi SweetAlert berdasarkan parameter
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
    } elseif ($status == 'error') {
        echo '<script>
            Swal.fire({
                icon: "error",
                title: "Gagal!",
                text: "Gagal menyimpan data.",
            });
        </script>';
    }
}

// Tampilan berbeda untuk admin dan customer
if ($role === 'admin') {
    // Form Entri Admin: Tambah/Ubah Pet atau Coin
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0; // Untuk pet
    $coin_id = isset($_GET['coin_id']) ? intval($_GET['coin_id']) : 0; // Untuk coin
    $pet = null;
    $coin = null;
    $title = "Tambah Baru";
    $buttonText = "Simpan";

    if ($id > 0) {
        $title = "Edit Pet";
        $buttonText = "Update Pet";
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
    } elseif ($coin_id > 0) {
        $title = "Edit Paket Coin";
        $buttonText = "Update Coin";
        $coin = getCoinById($coin_id);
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
    }
    ?>
    <div class="card">
        <div class="card-header bg-success text-white">
            <h3 class="card-title"><?= $title ?></h3>
        </div>
        <div class="card-body">
            <form action="modules/item/simpan.php" method="post" enctype="multipart/form-data">
                <?php if ($id > 0): ?>
                    <input type="hidden" name="id" value="<?= $id ?>">
                <?php elseif ($coin_id > 0): ?>
                    <input type="hidden" name="coin_id" value="<?= $coin_id ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label for="type">Tipe</label>
                    <select class="form-control" id="type" name="type" required>
                        <option value="pet" <?= ($id > 0) ? 'selected' : '' ?>>Pet</option>
                        <option value="coin" <?= ($coin_id > 0) ? 'selected' : '' ?>>Coin</option>
                    </select>
                </div>
                
                <div id="pet-form" style="display: <?= ($id > 0 || !$coin_id) ? 'block' : 'none' ?>;">
                    <div class="form-group">
                        <label for="name">Nama Pet</label>
                        <input type="text" class="form-control" id="name" name="name" 
                               value="<?= $pet ? htmlspecialchars($pet['name']) : '' ?>" <?= ($id > 0 || !$coin_id) ? 'required' : '' ?>>
                    </div>
                    <div class="form-group">
                        <label for="description">Deskripsi</label>
                        <textarea class="form-control" id="description" name="description" rows="3" <?= ($id > 0 || !$coin_id) ? 'required' : '' ?>><?= 
                            $pet ? htmlspecialchars($pet['description']) : '' 
                        ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="price">Harga (Rp)</label>
                        <input type="number" class="form-control" id="price" name="price" 
                               min="0" step="1000" value="<?= $pet ? $pet['price'] : '' ?>" <?= ($id > 0 || !$coin_id) ? 'required' : '' ?>>
                    </div>
                    <div class="form-group">
                        <label for="rarity">Rarity</label>
                        <select class="form-control" id="rarity" name="rarity" <?= ($id > 0 || !$coin_id) ? 'required' : '' ?>>
                            <option value="Common" <?= ($pet && $pet['rarity'] == 'Common') ? 'selected' : '' ?>>Common</option>
                            <option value="Uncommon" <?= ($pet && $pet['rarity'] == 'Uncommon') ? 'selected' : '' ?>>Uncommon</option>
                            <option value="Rare" <?= ($pet && $pet['rarity'] == 'Rare') ? 'selected' : '' ?>>Rare</option>
                            <option value="Legendary" <?= ($pet && $pet['rarity'] == 'Legendary') ? 'selected' : '' ?>>Legendary</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="image">Gambar</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="image" name="image" 
                                   accept="image/*" <?= ($id > 0) ? '' : 'required' ?>>
                            <label class="custom-file-label" for="image">Pilih file</label>
                        </div>
                        <?php if ($id > 0 && $pet['image']): ?>
                            <img src="assets/img/pets/<?= htmlspecialchars($pet['image']) ?>" 
                                 alt="Current Image" class="mt-2" style="max-width:200px;">
                        <?php endif; ?>
                    </div>
                </div>
                
                <div id="coin-form" style="display: <?= ($coin_id > 0) ? 'block' : 'none' ?>;">
                    <div class="form-group">
                        <label for="coin_name">Nama Paket Coin</label>
                        <input type="text" class="form-control" id="coin_name" name="coin_name" 
                               value="<?= $coin ? htmlspecialchars($coin['name']) : '' ?>" <?= ($coin_id > 0) ? 'required' : '' ?>>
                    </div>
                    <div class="form-group">
                        <label for="coin_description">Deskripsi</label>
                        <textarea class="form-control" id="coin_description" name="coin_description" rows="3" <?= ($coin_id > 0) ? 'required' : '' ?>><?= 
                            $coin ? htmlspecialchars($coin['description']) : '' 
                        ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="coin_amount">Jumlah Coin</label>
                        <input type="number" class="form-control" id="coin_amount" name="coin_amount" 
                               min="0" value="<?= $coin ? $coin['coin_amount'] : '' ?>" <?= ($coin_id > 0) ? 'required' : '' ?>>
                    </div>
                    <div class="form-group">
                        <label for="bonus">Bonus Coin (Opsional)</label>
                        <input type="number" class="form-control" id="bonus" name="bonus" 
                               min="0" value="<?= $coin ? $coin['bonus'] : '' ?>">
                    </div>
                    <div class="form-group">
                        <label for="coin_price">Harga (Rp)</label>
                        <input type="number" class="form-control" id="coin_price" name="coin_price" 
                               min="0" step="1000" value="<?= $coin ? $coin['price'] : '' ?>" <?= ($coin_id > 0) ? 'required' : '' ?>>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-success"><?= $buttonText ?></button>
                <a href="?module=item" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
    <script>
        // Menampilkan nama file di input file
        $('.custom-file-input').on('change', function() {
            let fileName = $(this).val().split('\\').pop();
            $(this).next('.custom-file-label').addClass("selected").html(fileName);
        });
        
        // Toggle form based on type
        $('#type').change(function() {
            const type = $(this).val();
            if (type === 'pet') {
                $('#pet-form').show();
                $('#coin-form').hide();
                // Set required fields for pet
                $('#name, #description, #price, #rarity, #image').prop('required', true);
                $('#coin_name, #coin_description, #coin_amount, #coin_price').prop('required', false);
            } else {
                $('#pet-form').hide();
                $('#coin-form').show();
                // Set required fields for coin
                $('#name, #description, #price, #rarity, #image').prop('required', false);
                $('#coin_name, #coin_description, #coin_amount, #coin_price').prop('required', true);
            }
        });
    </script>
    <?php
} else {
    // Form Entri Customer: Checkout
    $petId = isset($_GET['pet_id']) ? intval($_GET['pet_id']) : 0;
    $coinId = isset($_GET['coin_id']) ? intval($_GET['coin_id']) : 0;

    if ($petId > 0) {
        $pet = getPetById($petId);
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
            <div class="col-md-6 offset-md-3">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h3 class="card-title">Checkout Pet: <?= htmlspecialchars($pet['name']) ?></h3>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <img src="assets/img/pets/<?= htmlspecialchars($pet['image']) ?>" 
                                 alt="<?= htmlspecialchars($pet['name']) ?>" class="img-fluid" style="max-height:200px;">
                            <h4 class="mt-3"><?= htmlspecialchars($pet['name']) ?></h4>
                            <p><?= htmlspecialchars($pet['description']) ?></p>
                            <h5 class="text-success">Rp<?= number_format($pet['price'], 0, ',', '.') ?></h5>
                        </div>
                        <form action="modules/item/checkout_pet.php" method="post">
                            <input type="hidden" name="pet_id" value="<?= $petId ?>">
                            <div class="form-group">
                                <label for="username">Username Roblox</label>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <button type="submit" class="btn btn-success btn-block">Bayar Sekarang</button>
                            <a href="?module=item" class="btn btn-secondary btn-block mt-2">Batal</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php
    } elseif ($coinId > 0) {
        $coin = getCoinById($coinId);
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
            <div class="col-md-6 offset-md-3">
                <div class="card">
                    <div class="card-header bg-warning">
                        <h3 class="card-title">Checkout Paket Coin: <?= htmlspecialchars($coin['name']) ?></h3>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <h2 class="text-warning"><i class="fas fa-coins"></i> <?= number_format($coin['coin_amount'], 0, ',', '.') ?></h2>
                            <?php if ($coin['bonus'] > 0): ?>
                                <p class="text-success">+ Bonus <?= number_format($coin['bonus'], 0, ',', '.') ?> coins!</p>
                            <?php endif; ?>
                            <p><?= htmlspecialchars($coin['description']) ?></p>
                            <h4 class="text-primary">Rp<?= number_format($coin['price'], 0, ',', '.') ?></h4>
                        </div>
                        <form action="modules/item/checkout_coin.php" method="post">
                            <input type="hidden" name="coin_id" value="<?= $coinId ?>">
                            <div class="form-group">
                                <label for="username">Username Roblox</label>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <button type="submit" class="btn btn-warning btn-block">Bayar Sekarang</button>
                            <a href="?module=item" class="btn btn-secondary btn-block mt-2">Batal</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php
    } else {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Parameter tidak valid!'
            }).then(() => {
                window.location.href = '?module=dashboard';
            });
        </script>";
    }
}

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
?>