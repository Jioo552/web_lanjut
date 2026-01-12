<?php
session_start();
include 'db.php';
include 'fungsi.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit();
}

$show_encrypted = isset($_GET['encrypted']) && $_GET['encrypted'] == '1';
$last_id = isset($_GET['last_id']) ? (int)$_GET['last_id'] : 0;

$query = "SELECT chat.*, users.username FROM chat JOIN users ON chat.user_id = users.id";
if ($last_id > 0) {
    $query .= " WHERE chat.id > $last_id";
}
$query .= " ORDER BY chat.id ASC";

$result = $conn->query($query);
$messages = [];

while ($row = $result->fetch_assoc()) {
    $messages[] = [
        'id' => $row['id'],
        'user_id' => $row['user_id'],
        'pengirim' => $row['pengirim'],
        'pesan' => $row['pesan'],
        'waktu' => date('H:i', strtotime($row['waktu']))
    ];
}

echo json_encode($messages);
?>