<?php
session_start();
include 'db.php';
include 'fungsi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$pengirim = $_POST['pengirim'];
$pesan = $_POST['pesan'];
$terenkripsi = caesar_encrypt($pesan);

$stmt = $conn->prepare("INSERT INTO chat (user_id, pengirim, pesan) VALUES (?, ?, ?)");
$stmt->bind_param("iss", $user_id, $pengirim, $terenkripsi);
$stmt->execute();

header("Location: index.php");
?>