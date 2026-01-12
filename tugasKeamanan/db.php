<?php
$conn = new mysqli("localhost", "root", "", "db_chat");
if ($conn->connect_error) {
    die("Koneksi ke database gagal: " . $conn->connect_error);
}
?>