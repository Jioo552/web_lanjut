<?php
session_start();
require_once "../../conf/config.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cart_id'], $_POST['quantity'])) {
    $cartId = intval($_POST['cart_id']);
    $quantity = intval($_POST['quantity']);
    $userId = $_SESSION['user_id'];

    // Update quantity
    $query = "UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?";
    $stmt = db_prepare($query);
    mysqli_stmt_bind_param($stmt, "iii", $quantity, $cartId, $userId);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: ../../main.php?module=cart&status=updated");
    } else {
        header("Location: ../../main.php?module=cart&status=error");
    }
} else {
    header("Location: ../../main.php?module=cart&status=error");
}
exit;
?>