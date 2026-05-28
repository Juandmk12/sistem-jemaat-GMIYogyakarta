<?php
require 'cek_session.php';
require 'koneksi.php';

if ($_SESSION['role'] != 'Master') {
    header("Location: dashboard.php");
    exit;
}

if (isset($_POST['submit'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password']; 
    $role = $_POST['role'];

    $query = "INSERT INTO users (nama, username, password, role) VALUES ('$nama', '$username', '$password', '$role')";

    if (mysqli_query($koneksi, $query)) {
        header("Location: pengguna.php");
    } else {
        echo "<script>alert('Gagal menambah pengguna');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengguna</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary: #0f172a; --secondary: #1d4ed8; --light: #eff6ff; --white: #ffffff; }
        body { font-family: 'Segoe UI', sans-serif; background-color: var(--light); margin: 0; padding: 40px; display: flex; justify-content: center; }
        .form-container { background: var(--white); max-width: 500px; width: 100%; padding: 30px; border-radius: 12px; box-shadow: 0 10px 15px rgba(0,0,0,0.05); }
        .header-form { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid var(--light); padding-bottom: 10px; margin-bottom: 20px;}
        h2 { color: var(--primary); margin: 0; font-size: 20px;}
        .btn-back { background: #64748b; color: white; padding: 8px 15px; border-radius: 6px; text-decoration: none; font-size: 14px; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; font-size: 14px; }
        .btn-submit { background: var(--secondary); color: white; border: none; padding: 12px 20px; border-radius: 6px; cursor: pointer; font-weight: bold; width: 100%; font-size: 16px; transition: 0.3s;}
        .btn-submit:hover { background: #1e40af; }
    </style>
</head>
<body>

<div class="form-container">
    <div class="header-form">
        <h2><i class="fa-solid fa-user-plus"></i> Tambah Pengguna</h2>
        <a href="pengguna.php" class="btn-back">Kembali</a>
    </div>

    <form action="" method="POST">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="form-group" style="margin-bottom: 25px;">
            <label>Role / Hak Akses</label>
            <select name="role" class="form-control" required>
                <option value="Majelis">Admin Majelis</option>
                <option value="Master">Admin Master</option>
            </select>
        </div>
        <button type="submit" name="submit" class="btn-submit">Simpan Pengguna</button>
    </form>
</div>

</body>
</html>