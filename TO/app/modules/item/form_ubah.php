<?php
require_once "conf/config.php";

// Periksa koneksi database
if (!$conn) {
    header("Location: ../main.php?module=item&status=db_error");
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    // Redirect ke form_entri dengan parameter id
    header("Location: ../main.php?module=form_entri_item&id=$id");
} else {
    header("Location: ../main.php?module=item&status=error");
}
exit;
?>