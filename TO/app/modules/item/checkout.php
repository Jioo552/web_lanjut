<?php
session_start();
require_once "../../conf/config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../index.php");
    exit;
}

$userId = $_SESSION['user_id'];

// Ambil data keranjang
$query = "SELECT c.id, c.pet_id, p.price, p.name, p.image, c.quantity 
          FROM cart c 
          JOIN pets p ON c.pet_id = p.id 
          WHERE c.user_id = ?";
$stmt = db_prepare($query);
mysqli_stmt_bind_param($stmt, "i", $userId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$cartItems = mysqli_fetch_all($result, MYSQLI_ASSOC);

if (count($cartItems) === 0) {
    header("Location: ../../main.php?module=cart&status=empty");
    exit;
}

// Hitung total
$total = 0;
foreach ($cartItems as $item) {
    $total += $item['price'] * $item['quantity'];
}

// Mulai transaksi
mysqli_begin_transaction($conn);

try {
    // Buat order
    $query = "INSERT INTO orders (user_id, total, status) VALUES (?, ?, 'pending')";
    $stmt = db_prepare($query);
    mysqli_stmt_bind_param($stmt, "id", $userId, $total);
    mysqli_stmt_execute($stmt);
    $orderId = mysqli_insert_id($conn);

    // Simpan order items
    foreach ($cartItems as $item) {
        $query = "INSERT INTO order_items (order_id, pet_id, quantity, price) 
                  VALUES (?, ?, ?, ?)";
        $stmt = db_prepare($query);
        $price = $item['price'];
        $quantity = $item['quantity'];
        mysqli_stmt_bind_param($stmt, "iiid", $orderId, $item['pet_id'], $quantity, $price);
        mysqli_stmt_execute($stmt);

        // Update sold count in pets table
        $query = "UPDATE pets SET sold = sold + ? WHERE id = ?";
        $stmt = db_prepare($query);
        mysqli_stmt_bind_param($stmt, "ii", $quantity, $item['pet_id']);
        mysqli_stmt_execute($stmt);
    }

    // Kosongkan keranjang
    $query = "DELETE FROM cart WHERE user_id = ?";
    $stmt = db_prepare($query);
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);

    // Commit transaksi
    mysqli_commit($conn);

    // Redirect ke halaman sukses dengan detail order
    header("Location: ../../main.php?module=order_success&order_id=$orderId");
    exit;
} catch (Exception $e) {
    // Rollback transaksi jika ada error
    mysqli_rollback($conn);
    error_log("Checkout error: " . $e->getMessage());
    header("Location: ../../main.php?module=cart&status=error");
    exit;
}
?>