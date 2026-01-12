<?php

require_once "init/database.php";

if($_GET['module'] == 'dashboard'){
  include "modules/dashboard/tes.php";
}

elseif($_GET['module'] == 'member'){
  include "modules/member/tes.php";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_member'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $joined = date('Y-m-d');

    // Koneksi ke database
    $conn = new mysqli("localhost", "root", "", "your_database_name");

    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("INSERT INTO members (name, email, joined) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $joined);

    if ($stmt->execute()) {
        echo "<div class='alert alert-success'>Member berhasil ditambahkan!</div>";
    } else {
        echo "<div class='alert alert-danger'>Gagal menambahkan member.</div>";
    }

    $stmt->close();
    $conn->close();
}
?>


?>