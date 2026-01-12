<?php
session_start();
require_once "../../conf/config.php";

header('Content-Type: application/json');

// Periksa apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'status' => 'error', 
        'message' => 'Anda harus login terlebih dahulu!',
        'redirect' => '../../index.php'
    ]);
    exit;
}

// Periksa koneksi database
if (!$conn) {
    echo json_encode([
        'status' => 'error', 
        'message' => 'Koneksi database gagal'
    ]);
    exit;
}

$userId = $_SESSION['user_id'];
$petId = isset($_POST['pet_id']) ? intval($_POST['pet_id']) : 0;

if ($petId <= 0) {
    echo json_encode([
        'status' => 'error', 
        'message' => 'ID pet tidak valid'
    ]);
    exit;
}

// Cek apakah pet tersedia
$query = "SELECT * FROM pets WHERE id = ?";
$stmt = db_prepare($query);
mysqli_stmt_bind_param($stmt, "i", $petId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    echo json_encode([
        'status' => 'error', 
        'message' => 'Pet tidak ditemukan'
    ]);
    exit;
}

// Cek apakah item sudah ada di cart user ini
$query = "SELECT * FROM cart WHERE user_id = ? AND pet_id = ?";
$stmt = db_prepare($query);
mysqli_stmt_bind_param($stmt, "ii", $userId, $petId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {
    // Jika sudah ada, tambah quantity
    $query = "UPDATE cart SET quantity = quantity + 1 WHERE user_id = ? AND pet_id = ?";
    $stmt = db_prepare($query);
    mysqli_stmt_bind_param($stmt, "ii", $userId, $petId);
} else {
    // Jika belum ada, tambahkan baru
    $query = "INSERT INTO cart (user_id, pet_id, quantity) VALUES (?, ?, 1)";
    $stmt = db_prepare($query);
    mysqli_stmt_bind_param($stmt, "ii", $userId, $petId);
}

if (mysqli_stmt_execute($stmt)) {
    // Hitung total item di cart
    $query = "SELECT SUM(quantity) as total FROM cart WHERE user_id = ?";
    $stmt = db_prepare($query);
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    $cartCount = $row['total'] ?? 0;
    
    echo json_encode([
        'status' => 'success', 
        'cart_count' => $cartCount,
        'message' => 'Pet berhasil ditambahkan ke keranjang'
    ]);
} else {
    echo json_encode([
        'status' => 'error', 
        'message' => 'Gagal menambahkan ke keranjang: ' . mysqli_error($conn)
    ]);
}
?>