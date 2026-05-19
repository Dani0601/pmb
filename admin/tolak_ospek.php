<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

require_once __DIR__ . '/../config/koneksi.php';

$id = $_GET['id'];

mysqli_query($conn, "
    UPDATE ospek
    SET status='Ditolak'
    WHERE id='$id'
");

header("Location: ospek.php");
exit;
?>