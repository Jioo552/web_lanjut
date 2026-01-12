<?php
// Konfigurasi database
define('DB_HOST', 'localhost');
define('DB_NAME', 'db_quiz');
define('DB_USER', 'root');
define('DB_PASS', '');

// Konfigurasi aplikasi
define('APP_NAME', 'Quiz Islam & Kemuhammadiyahan');
define('BASE_URL', 'http://localhost/quiz-app');

// Konfigurasi XP
define('XP_EASY', 10);
define('XP_MEDIUM', 20);
define('XP_HARD', 30);

// Koneksi database
try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
?>