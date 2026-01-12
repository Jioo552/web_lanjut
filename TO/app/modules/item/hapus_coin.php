<?php
require_once "../../conf/config.php";

// Periksa koneksi database
if (!$conn) {
    header("Location: ../../main.php?module=item&status=db_error");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: ../../main.php?module=item&status=error");
    exit;
}

$id = intval($_GET['id']);

// Hapus data coin dari database
$query = "DELETE FROM coins WHERE id = ?";
$stmt = db_prepare($query);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: ../../main.php?module=item&status=deleted");
} else {
    header("Location: ../../main.php?module=item&status=error");
}
exit;
?>