<?php
$host = 'localhost';
$dbname = 'roblox';
$username = 'root';
$password = '';

// Buat koneksi
$koneksi = mysqli_connect($host, $username, $password, $dbname);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($koneksi, "utf8mb4");

// Fungsi helper untuk query
function db_query($query) {
    global $koneksi;
    $result = mysqli_query($koneksi, $query);
    if (!$result) {
        die("Query error: " . mysqli_error($koneksi));
    }
    return $result;
}

// Fungsi helper untuk prepared statement
function db_prepare($query) {
    global $koneksi;
    $stmt = mysqli_prepare($koneksi, $query);
    if (!$stmt) {
        die("Prepare failed: " . mysqli_error($koneksi));
    }
    return $stmt;
}
?>