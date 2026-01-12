<?php

$host     = "localhost";
$username = "root";
$password = "";
$database = "db_member";

$mysqli = mysqli_connect($host, $username, $password, $database);

if (!$mysqli) {
    die('Koneksi Database gagal : ' . mysqli_connect_error());
}