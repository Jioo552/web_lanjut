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

$userId = $_SESSION['user_id'];

// Validasi input
$requiredFields = ['game_id'];
foreach ($requiredFields as $field) {
    if (empty($_POST[$field])) {
        echo json_encode([
            'status' => 'error',
            'message' => ucfirst(str_replace('_', ' ', $field)) . ' harus diisi'
        ]);
        exit;
    }
}

$gameId = trim($_POST['game_id']);
$email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
$paymentMethod = 'transfer'; // Default method

// Handle file upload
$paymentProof = null;
if (isset($_FILES['payment_proof']) && $_FILES['payment_proof']['error'] === UPLOAD_ERR_OK) {
    $allowedTypes = ['image/jpeg', 'image/png'];
    $maxSize = 2 * 1024 * 1024; // 2MB
    
    if (in_array($_FILES['payment_proof']['type'], $allowedTypes)) {
        if ($_FILES['payment_proof']['size'] <= $maxSize) {
            $targetDir = "../../dist/img/payments/";
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }
            
            $extension = pathinfo($_FILES['payment_proof']['name'], PATHINFO_EXTENSION);
            $fileName = 'payment_' . $userId . '_' . time() . '.' . $extension;
            $targetFile = $targetDir . $fileName;
            
            if (move_uploaded_file($_FILES['payment_proof']['tmp_name'], $targetFile)) {
                $paymentProof = $fileName;
            }
        }
    }
}

// Mulai transaksi
mysqli_begin_transaction($conn);

try {
    // 1. Ambil item keranjang
    $cartQuery = "SELECT c.pet_id, p.price, c.quantity 
                 FROM cart c 
                 JOIN pets p ON c.pet_id = p.id 
                 WHERE c.user_id = ?";
    $stmt = mysqli_prepare($conn, $cartQuery);
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    $cartItems = mysqli_stmt_get_result($stmt)->fetch_all(MYSQLI_ASSOC);
    
    if (empty($cartItems)) {
        throw new Exception("Keranjang belanja kosong");
    }
    
    // 2. Hitung total
    $total = array_reduce($cartItems, function($carry, $item) {
        return $carry + ($item['price'] * $item['quantity']);
    }, 0);
    
    // 3. Buat order
    $orderQuery = "INSERT INTO orders 
                  (user_id, total, status, game_id, payment_method, payment_proof, email, created_at) 
                  VALUES (?, ?, 'pending', ?, ?, ?, ?, NOW())";
    $stmt = mysqli_prepare($conn, $orderQuery);
    mysqli_stmt_bind_param($stmt, "idssss", $userId, $total, $gameId, $paymentMethod, $paymentProof, $email);
    
    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Gagal membuat order: " . mysqli_error($conn));
    }
    
    $orderId = mysqli_insert_id($conn);
    
    // 4. Simpan order items dan update stok
    foreach ($cartItems as $item) {
        // Insert order item
        $itemQuery = "INSERT INTO order_items 
                     (order_id, pet_id, quantity, price) 
                     VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $itemQuery);
        mysqli_stmt_bind_param($stmt, "iiid", $orderId, $item['pet_id'], $item['quantity'], $item['price']);
        
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception("Gagal menyimpan item order");
        }
        
        // Update sold count
        $updateQuery = "UPDATE pets SET sold = sold + ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $updateQuery);
        mysqli_stmt_bind_param($stmt, "ii", $item['quantity'], $item['pet_id']);
        
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception("Gagal update jumlah terjual");
        }
    }
    
    // 5. Kosongkan keranjang
    $deleteQuery = "DELETE FROM cart WHERE user_id = ?";
    $stmt = mysqli_prepare($conn, $deleteQuery);
    mysqli_stmt_bind_param($stmt, "i", $userId);
    
    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Gagal mengosongkan keranjang");
    }
    
    // Commit transaksi
    mysqli_commit($conn);
    
    // Response sukses
    echo json_encode([
        'status' => 'success',
        'order_id' => $orderId,
        'redirect' => "main.php?module=order_success&order_id=$orderId"
    ]);
    exit;
    
} catch (Exception $e) {
    // Rollback jika ada error
    mysqli_rollback($conn);
    error_log("Checkout Error: " . $e->getMessage());
    
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
    exit;
}
?>