<?php
session_start();
require_once "../../conf/config.php";

if (!isset($_SESSION['user_id']) || !$conn) {
    echo "0";
    exit;
}

$userId = $_SESSION['user_id'];

$query = "SELECT SUM(quantity) as total FROM cart WHERE user_id = ?";
$stmt = db_prepare($query);
mysqli_stmt_bind_param($stmt, "i", $userId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

echo $row['total'] ?? 0;
?>