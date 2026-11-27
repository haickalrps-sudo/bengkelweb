<?php
include 'koneksi.php';
session_destroy();
header("Location: admin_login.php");
exit();
?>