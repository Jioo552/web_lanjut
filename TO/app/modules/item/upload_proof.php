<?php
require_once "../../conf/config.php";

if (!isset($_POST['order_id']) || !isset($_SESSION['user_id'])) {
    header("Location: ../../index.php");
    exit();
}

$orderId = intval($_POST['order_id']);
$userId = $_SESSION['user_id'];

// Verifikasi pemilik order
$query = "SELECT id FROM orders WHERE id = ? AND user_id = ?";
$stmt = db_prepare($query);
mysqli_stmt_bind_param($stmt, "ii", $orderId, $userId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    header("Location: ../../main.php?module=riwayat&status=invalid_order");
    exit();
}

// Handle file upload
if (isset($_FILES['payment_proof']) && $_FILES['payment_proof']['error'] == UPLOAD_ERR_OK) {
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    $maxSize = 2 * 1024 * 1024; // 2MB
    
    if (in_array($_FILES['payment_proof']['type'], $allowedTypes) && 
        $_FILES['payment_proof']['size'] <= $maxSize) {
        $targetDir = "../../dist/img/payments/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }
        
        $fileName = uniqid() . '_' . basename($_FILES['payment_proof']['name']);
        $targetFile = $targetDir . $fileName;
        
        if (move_uploaded_file($_FILES['payment_proof']['tmp_name'], $targetFile)) {
            // Update payment proof di database
            $query = "UPDATE orders SET payment_proof = ? WHERE id = ?";
            $stmt = db_prepare($query);
            mysqli_stmt_bind_param($stmt, "si", $fileName, $orderId);
            mysqli_stmt_execute($stmt);
            
            header("Location: ../../main.php?module=item&order_id=$orderId&status=proof_uploaded");
            exit();
        }
    }
}

header("Location: ../../main.php?module=item&order_id=$orderId&status=upload_error");
exit();