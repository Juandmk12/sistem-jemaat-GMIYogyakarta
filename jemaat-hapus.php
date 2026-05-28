<?php
require 'cek_session.php';
require 'koneksi.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "DELETE FROM jemaat WHERE id = $id";

    if (mysqli_query($koneksi, $query)) {
        header("Location: jemaat.php?hapus=berhasil");
    } else {
        echo "Gagal menghapus data: " . mysqli_error($koneksi);
    }
}
?>