<?php
require_once "conf/config.php";

if ($_SESSION['user_role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

// Default periode: bulan ini
$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-t');

// Query untuk statistik pets - Diperbaiki: Menghitung total dari price * quantity
$queryPets = "SELECT SUM(oi.quantity) AS total_pets, SUM(oi.price * oi.quantity) AS total_revenue 
              FROM order_items oi
              JOIN orders o ON oi.order_id = o.id
              WHERE o.status = 'selesai' 
              AND o.created_at BETWEEN ? AND ?";
              
// Query untuk statistik coins - Diperbaiki: Menghitung total dari price * coin_amount
$queryCoins = "SELECT SUM(co.coin_amount) AS total_coins, SUM(c.price * co.coin_amount) AS total_revenue 
               FROM coin_orders co
               JOIN coins c ON co.coin_id = c.id
               WHERE co.status = 'selesai'
               AND co.created_at BETWEEN ? AND ?";
               
// Query untuk pets terlaris
$queryTopPets = "SELECT p.name, SUM(oi.quantity) AS total_sold 
                 FROM order_items oi
                 JOIN pets p ON oi.pet_id = p.id
                 JOIN orders o ON oi.order_id = o.id
                 WHERE o.status = 'selesai'
                 AND o.created_at BETWEEN ? AND ?
                 GROUP BY p.id
                 ORDER BY total_sold DESC
                 LIMIT 5";

// Eksekusi query pets
$stmt = db_prepare($queryPets);
mysqli_stmt_bind_param($stmt, "ss", $start_date, $end_date);
mysqli_stmt_execute($stmt);
$petsStats = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// Eksekusi query coins
$stmt = db_prepare($queryCoins);
mysqli_stmt_bind_param($stmt, "ss", $start_date, $end_date);
mysqli_stmt_execute($stmt);
$coinsStats = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// Eksekusi query top pets
$stmt = db_prepare($queryTopPets);
mysqli_stmt_bind_param($stmt, "ss", $start_date, $end_date);
mysqli_stmt_execute($stmt);
$topPets = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

// Total pendapatan
$totalRevenue = ($petsStats['total_revenue'] ?? 0) + ($coinsStats['total_revenue'] ?? 0);
?>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h3 class="card-title">Laporan Penjualan</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
            </button>
        </div>
    </div>
    <div class="card-body">
        <!-- Filter Form -->
        <form method="GET" class="mb-4">
            <input type="hidden" name="module" value="laporan">
            <input type="hidden" name="tab" value="penjualan">
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Tanggal Mulai</label>
                        <input type="date" name="start_date" class="form-control" value="<?= $start_date ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Tanggal Akhir</label>
                        <input type="date" name="end_date" class="form-control" value="<?= $end_date ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group" style="margin-top: 30px;">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="?module=laporan&tab=penjualan" class="btn btn-secondary">Reset</a>
                    </div>
                </div>
            </div>
        </form>

        <!-- Statistik -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-white bg-info">
                    <div class="card-body">
                        <h5 class="card-title">Total Pendapatan</h5>
                        <p class="card-text display-4">Rp<?= number_format($totalRevenue, 0, ',', '.') ?></p>
                        <div class="d-flex justify-content-between">
                            <small>Pets: Rp<?= number_format($petsStats['total_revenue'] ?? 0, 0, ',', '.') ?></small>
                            <small>Coins: Rp<?= number_format($coinsStats['total_revenue'] ?? 0, 0, ',', '.') ?></small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-success">
                    <div class="card-body">
                        <h5 class="card-title">Pets Terjual</h5>
                        <p class="card-text display-4"><?= $petsStats['total_pets'] ?? 0 ?></p>
                        <small>Periode: <?= date('d M Y', strtotime($start_date)) ?> - <?= date('d M Y', strtotime($end_date)) ?></small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-warning">
                    <div class="card-body">
                        <h5 class="card-title">Coins Terjual</h5>
                        <p class="card-text display-4"><?= number_format($coinsStats['total_coins'] ?? 0, 0, ',', '.') ?></p>
                        <small>Periode: <?= date('d M Y', strtotime($start_date)) ?> - <?= date('d M Y', strtotime($end_date)) ?></small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grafik Penjualan -->
        <div class="card mb-4">
            <div class="card-header">
                <h4>Trend Penjualan</h4>
            </div>
            <div class="card-body">
                <canvas id="salesChart" height="150"></canvas>
            </div>
        </div>

        <!-- Top Pets -->
        <div class="card">
            <div class="card-header">
                <h4>5 Pets Terlaris</h4>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nama Pet</th>
                            <th>Jumlah Terjual</th>
                            <th>Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($topPets as $pet): ?>
                        <tr>
                            <td><?= htmlspecialchars($pet['name']) ?></td>
                            <td><?= $pet['total_sold'] ?></td>
                            <td>
                                <?php 
                                $petRevenue = getPetRevenue($pet['name'], $start_date, $end_date);
                                echo 'Rp' . number_format($petRevenue, 0, ',', '.');
                                ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Data untuk grafik
    var salesData = {
        labels: ['Pets', 'Coins'],
        datasets: [{
            data: [
                <?= $petsStats['total_revenue'] ?? 0 ?>,
                <?= $coinsStats['total_revenue'] ?? 0 ?>
            ],
            backgroundColor: [
                '#28a745',
                '#ffc107'
            ]
        }]
    };

    // Buat grafik pie
    var ctx = document.getElementById('salesChart').getContext('2d');
    var salesChart = new Chart(ctx, {
        type: 'pie',
        data: salesData,
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            var label = context.label || '';
                            var value = context.raw || 0;
                            var total = context.dataset.data.reduce((a, b) => a + b, 0);
                            var percentage = Math.round((value / total) * 100);
                            return label + ': Rp' + value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") + ' (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });
});
</script>

<?php
// Fungsi untuk mendapatkan pendapatan per pet
function getPetRevenue($petName, $start_date, $end_date) {
    global $conn;
    
    $query = "SELECT SUM(oi.price * oi.quantity) AS revenue
              FROM order_items oi
              JOIN pets p ON oi.pet_id = p.id
              JOIN orders o ON oi.order_id = o.id
              WHERE p.name = ?
              AND o.status = 'selesai'
              AND o.created_at BETWEEN ? AND ?";
              
    $stmt = db_prepare($query);
    mysqli_stmt_bind_param($stmt, "sss", $petName, $start_date, $end_date);
    mysqli_stmt_execute($stmt);
    $result = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    
    return $result['revenue'] ?? 0;
}
?>