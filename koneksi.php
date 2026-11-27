<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "bengkel_db"; // <-- Pastikan nama database ini sesuai dengan nama database bengkel Anda di phpMyAdmin

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>