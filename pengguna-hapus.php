<?php
require 'cek_session.php';
require 'koneksi.php';

if ($_SESSION['role'] != 'Master' || !isset($_GET['id'])) {
    header("Location: pengguna.php");
    exit;
}

$id = intval($_GET['id']);

if($id == $_SESSION['id_user']) {
    echo "<script>alert('Anda tidak bisa menghapus akun Anda sendiri yang sedang aktif!'); window.location='pengguna.php';</script>";
    exit;
}

$query = "DELETE FROM users WHERE id = $id";

if (mysqli_query($koneksi, $query)) {
    header("Location: pengguna.php");
} else {
    echo "<script>alert('Gagal menghapus pengguna'); window.location='pengguna.php';</script>";
}
?>