<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

$user_id = $_SESSION['id'];
$jurusan = $_POST['jurusan'];
$wa = $_POST['wa'];

mysqli_query($conn, "
    INSERT INTO ospek(user_id, jurusan, wa)
    VALUES('$user_id','$jurusan','$wa')
");

header("Location: ospek.php");
exit;
?>