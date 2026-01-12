<?php
session_start();
require_once "../../conf/config.php";

// Periksa session dan koneksi database
if (!isset($_SESSION['user_id']) || !$conn) {
    header("Location: ../../main.php?module=cart&status=error&message=not_logged_in");
    exit;
}

// Validasi input
if (!isset($_GET['id'])) {
    header("Location: ../../main.php?module=cart&status=error&message=invalid_id");
    exit;
}

$cartId = intval($_GET['id']);
$userId = $_SESSION['user_id'];

// Hapus item dari keranjang dengan prepared statement
$query = "DELETE FROM cart WHERE id = ? AND user_id = ?";
$stmt = mysqli_prepare($conn, $query);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ii", $cartId, $userId);
    
    if (mysqli_stmt_execute($stmt)) {
        // Jika berhasil, hitung ulang jumlah item di cart
        $countQuery = "SELECT COUNT(*) as count FROM cart WHERE user_id = ?";
        $countStmt = mysqli_prepare($conn, $countQuery);
        mysqli_stmt_bind_param($countStmt, "i", $userId);
        mysqli_stmt_execute($countStmt);
        $result = mysqli_stmt_get_result($countStmt);
        $row = mysqli_fetch_assoc($result);
        $remainingItems = $row['count'] ?? 0;
        
        if ($remainingItems > 0) {
            header("Location: ../../main.php?module=cart&status=deleted");
        } else {
            header("Location: ../../main.php?module=cart&status=empty");
        }
        exit;
    }
}

// Jika gagal
header("Location: ../../main.php?module=cart&status=error&message=delete_failed");
exit;
?>