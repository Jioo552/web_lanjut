<?php
session_start();
require_once "../../conf/config.php";

header('Content-Type: application/json');

// Validasi session
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Anda harus login terlebih dahulu',
        'redirect' => '../../index.php'
    ]);
    exit;
}

// Validasi koneksi database
if (!$conn) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Koneksi database gagal'
    ]);
    exit;
}

// Validasi input
if (!isset($_POST['coin_id']) || !isset($_POST['game_id'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Data yang diperlukan tidak lengkap'
    ]);
    exit;
}

$userId = $_SESSION['user_id'];
$coinId = intval($_POST['coin_id']);
$gameId = trim($_POST['game_id']);
$email = isset($_POST['email']) ? filter_var($_POST['email'], FILTER_SANITIZE_EMAIL) : '';
$paymentMethod = isset($_POST['payment_method']) ? $_POST['payment_method'] : 'transfer';

// Mulai transaksi
mysqli_begin_transaction($conn);

try {
    // 1. Ambil data coin
    $coinQuery = "SELECT * FROM coins WHERE id = ?";
    $stmt = mysqli_prepare($conn, $coinQuery);
    mysqli_stmt_bind_param($stmt, "i", $coinId);
    mysqli_stmt_execute($stmt);
    $coin = mysqli_stmt_get_result($stmt)->fetch_assoc();
    
    if (!$coin) {
        throw new Exception("Paket coin tidak ditemukan");
    }

    // 2. Hitung total coin (termasuk bonus)
    $totalCoins = $coin['coin_amount'] + $coin['bonus'];
    $price = $coin['price'];

    // 3. Buat order coin
    $orderQuery = "INSERT INTO coin_orders 
                  (user_id, coin_id, coin_amount, bonus, total_coins, price, game_id, email, payment_method, status) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')";
    $stmt = mysqli_prepare($conn, $orderQuery);
    mysqli_stmt_bind_param($stmt, "iiiidssss", 
        $userId, 
        $coinId, 
        $coin['coin_amount'],
        $coin['bonus'],
        $totalCoins,
        $price,
        $gameId,
        $email,
        $paymentMethod
    );

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Gagal membuat order coin: " . mysqli_error($conn));
    }

    $orderId = mysqli_insert_id($conn);

    // 4. Handle bukti pembayaran jika ada
    if (isset($_FILES['payment_proof']) && $_FILES['payment_proof']['error'] === UPLOAD_ERR_OK) {
        $uploadResult = uploadPaymentProof($orderId, $_FILES['payment_proof']);
        if (!$uploadResult['success']) {
            throw new Exception($uploadResult['message']);
        }
    }

    // Commit transaksi
    mysqli_commit($conn);

    // Response sukses
    echo json_encode([
        'status' => 'success',
        'order_id' => $orderId,
        'total_coins' => $totalCoins,
        'redirect' => "main.php?module=order_success&type=coin&order_id=$orderId"
    ]);
    
} catch (Exception $e) {
    // Rollback jika ada error
    mysqli_rollback($conn);
    
    error_log("Buy Coin Error: " . $e->getMessage());
    
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}

// Fungsi untuk upload bukti pembayaran
function uploadPaymentProof($orderId, $file) {
    $allowedTypes = ['image/jpeg', 'image/png'];
    $maxSize = 2 * 1024 * 1024; // 2MB
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Error upload file'];
    }
    
    if (!in_array($file['type'], $allowedTypes)) {
        return ['success' => false, 'message' => 'Format file harus JPG atau PNG'];
    }
    
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'message' => 'Ukuran file maksimal 2MB'];
    }
    
    $targetDir = "../../dist/img/payments/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }
    
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $fileName = 'coin_' . $orderId . '_' . time() . '.' . $extension;
    $targetFile = $targetDir . $fileName;
    
    if (move_uploaded_file($file['tmp_name'], $targetFile)) {
        global $conn;
        $query = "UPDATE coin_orders SET payment_proof = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "si", $fileName, $orderId);
        
        if (mysqli_stmt_execute($stmt)) {
            return ['success' => true, 'file_name' => $fileName];
        }
    }
    
    return ['success' => false, 'message' => 'Gagal menyimpan file'];
}
?>