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
        <h3 class="card-title">Halaman Kosong</h3>
    </div>
    