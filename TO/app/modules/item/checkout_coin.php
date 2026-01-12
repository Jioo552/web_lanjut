<?php
session_start();
require_once "../../conf/config.php";

if (!isset($_SESSION['user_id']) || !isset($_POST['coin_id'])) {
    header("Location: ../../index.php");
    exit;
}

$userId = $_SESSION['user_id'];
$coinId = $_POST['coin_id'];
$username = $_POST['username'];
$email = $_POST['email'];
$gameId = $_POST['game_id'];
$paymentMethod = $_POST['payment_method'];

// Validate inputs
if (empty($username) || empty($email) || empty($gameId) || empty($paymentMethod)) {
    header("Location: ../../main.php?module=checkout_form&type=coin&id=$coinId&status=empty_fields");
    exit;
}

// Handle file upload
$paymentProof = null;
if (isset($_FILES['payment_proof']) && $_FILES['payment_proof']['error'] === UPLOAD_ERR_OK) {
    $allowedTypes = ['image/jpeg', 'image/png'];
    $maxSize = 2 * 1024 * 1024; // 2MB
    
    if (in_array($_FILES['payment_proof']['type'], $allowedTypes) && 
        $_FILES['payment_proof']['size'] <= $maxSize) {
        $targetDir = "../../dist/img/payments/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }
        
        $extension = pathinfo($_FILES['payment_proof']['name'], PATHINFO_EXTENSION);
        $fileName = 'proof_' . $userId . '_' . time() . '.' . $extension;
        $targetFile = $targetDir . $fileName;
        
        if (move_uploaded_file($_FILES['payment_proof']['tmp_name'], $targetFile)) {
            $paymentProof = $fileName;
        }
    }
}

// Get coin data
$query = "SELECT * FROM coins WHERE id = ?";
$stmt = db_prepare($query);
mysqli_stmt_bind_param($stmt, "i", $coinId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$coin = mysqli_fetch_assoc($result);

if (!$coin) {
    header("Location: ../../main.php?module=item&status=coin_not_found");
    exit;
}

// Start transaction
mysqli_begin_transaction($conn);

try {
    // Create coin order
    $query = "INSERT INTO coin_orders (user_id, coin_id, coin_amount, total, status, game_id, username, email, payment_method, payment_proof) 
              VALUES (?, ?, ?, ?, 'pending', ?, ?, ?, ?, ?)";
    $stmt = db_prepare($query);
    $total = $coin['price'];
    $coinAmount = $coin['coin_amount'] + $coin['bonus'];
    mysqli_stmt_bind_param($stmt, "iiidsssss", $userId, $coinId, $coinAmount, $total, $gameId, $username, $email, $paymentMethod, $paymentProof);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_commit($conn);
        header("Location: ../../main.php?module=order_success&type=coin&order_id=".mysqli_insert_id($conn));
    } else {
        throw new Exception("Failed to create coin order");
    }
} catch (Exception $e) {
    mysqli_rollback($conn);
    error_log("Coin checkout error: " . $e->getMessage());
    header("Location: ../../main.php?module=checkout_form&type=coin&id=$coinId&status=error");
}
exit;
?>