<?php
session_start();
require_once "../../conf/config.php";

if (!isset($_SESSION['user_id']) || !isset($_POST['pet_id'])) {
    header("Location: ../../index.php");
    exit;
}

$userId = $_SESSION['user_id'];
$petId = $_POST['pet_id'];
$username = $_POST['username'];
$email = $_POST['email'];
$gameId = $_POST['game_id'];
$paymentMethod = $_POST['payment_method'];

// Validate inputs
if (empty($username) || empty($email) || empty($gameId) || empty($paymentMethod)) {
    header("Location: ../../main.php?module=checkout_form&type=pet&id=$petId&status=empty_fields");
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

// Get pet data
$query = "SELECT * FROM pets WHERE id = ?";
$stmt = db_prepare($query);
mysqli_stmt_bind_param($stmt, "i", $petId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$pet = mysqli_fetch_assoc($result);

if (!$pet) {
    header("Location: ../../main.php?module=item&status=pet_not_found");
    exit;
}

// Start transaction
mysqli_begin_transaction($conn);

try {
    // Create order
    $query = "INSERT INTO orders (user_id, total, status, game_id, username, email, payment_method, payment_proof) 
              VALUES (?, ?, 'pending', ?, ?, ?, ?, ?)";
    $stmt = db_prepare($query);
    $total = $pet['price'];
    mysqli_stmt_bind_param($stmt, "idsssss", $userId, $total, $gameId, $username, $email, $paymentMethod, $paymentProof);
    mysqli_stmt_execute($stmt);
    $orderId = mysqli_insert_id($conn);

    // Save order item
    $query = "INSERT INTO order_items (order_id, pet_id, quantity, price) 
              VALUES (?, ?, 1, ?)";
    $stmt = db_prepare($query);
    mysqli_stmt_bind_param($stmt, "iid", $orderId, $petId, $pet['price']);
    mysqli_stmt_execute($stmt);

    // Update sold count
    $query = "UPDATE pets SET sold = sold + 1 WHERE id = ?";
    $stmt = db_prepare($query);
    mysqli_stmt_bind_param($stmt, "i", $petId);
    mysqli_stmt_execute($stmt);

    // Commit transaction
    mysqli_commit($conn);

    // Redirect to success page
    header("Location: ../../main.php?module=order_success&order_id=$orderId");
} catch (Exception $e) {
    mysqli_rollback($conn);
    error_log("Checkout error: " . $e->getMessage());
    header("Location: ../../main.php?module=checkout_form&type=pet&id=$petId&status=error");
}
exit;
?>