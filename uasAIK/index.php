<?php
require_once 'includes/auth.php';
require_once 'includes/function.php';

if (isLoggedIn()) {
    header("Location: level.php");
    exit;
} else {
    header("Location: login.php");
    exit;
}
?>