<?php
session_start();
unset($_SESSION['user_id']);
unset($_SESSION['username']);
unset($_SESSION['verified']);
session_destroy();
header("Location: login.php");
exit();
?>