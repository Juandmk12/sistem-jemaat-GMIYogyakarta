<?php
require 'cek_session.php';
require 'koneksi.php';

if ($_SESSION['role'] != 'Master') {
    echo "<script>alert('Akses Ditolak! Anda bukan Admin Master.'); window.location='dashboard.php';</script>";
    exit;
}

$query = mysqli_query($koneksi, "SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengguna - Sistem Jemaat</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary: #0f172a; --secondary: #1d4ed8; --light: #eff6ff; --white: #ffffff; --text: #334155; }
        body { margin: 0; font-family: 'Segoe UI', sans-serif; background-color: var(--light); display: flex; color: var(--text); }
        
        .sidebar { width: 260px; background: linear-gradient(180deg, var(--primary) 0%, var(--secondary) 100%); color: var(--white); min-height: 100vh; padding-top: 20px; }
        .sidebar a { display: flex; align-items: center; padding: 15px 25px; color: rgba(255,255,255,0.8); text-decoration: none; gap: 15px; }
        .sidebar a:hover, .sidebar a.active { background-color: rgba(255,255,255,0.15); color: var(--white); border-left: 5px solid #3b82f6; }
        
        .main-content { flex: 1; padding: 30px 40px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .header h1 { margin: 0; color: var(--primary); }
        
        .table-card { background: var(--white); border-radius: 12px; padding: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th, td { padding: 14px 16px; border-bottom: 1px solid #f1f5f9; }
        th { background-color: #f8fafc; color: var(--primary); }
        
        .btn { padding: 10px 20px; border-radius: 6px; text-decoration: none; color: white; background: var(--secondary); font-size: 14px; display: inline-block; font-weight: bold;}
        .badge { padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; background: #dbeafe; color: #1e40af; }
        .badge-master { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div style="text-align: center; font-size: 24px; font-weight: bold; padding-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 20px;">
            <i class="fa-solid fa-church"></i> Sistem Jemaat
        </div>

        <div style="text-align: center; margin-bottom: 20px; padding: 0 20px;">
            <div style="width: 60px; height: 60px; background: rgba(255,255,255,0.2); border-radius: 50%; margin: 0 auto 10px; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                <i class="fa-solid fa-user"></i>
            </div>
            <div style="font-weight: bold;"><?= $_SESSION['nama']; ?></div>
            <div style="font-size: 12px; color: #93c5fd;">Role: <?= $_SESSION['role']; ?></div>
        </div>
        <a href="dashboard.php"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>
        <a href="jemaat.php"><i class="fa-solid fa-users"></i> Kelola Data Jemaat</a>
        <a href="export-excel.php"><i class="fa-solid fa-file-excel"></i> Rekap & Export</a>
        <a href="pengguna.php" class="active"><i class="fa-solid fa-user-shield"></i> Kelola Pengguna</a>
        <a href="logout.php" style="margin-top: 30px; color: #fca5a5;" onclick="return confirm('Yakin ingin keluar?')"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Manajemen Hak Akses Admin</h1>
            <a href="pengguna-tambah.php" class="btn"><i class="fa-solid fa-plus"></i> Tambah Pengguna</a>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Role Akses</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while($row = mysqli_fetch_assoc($query)): 
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><strong><?= htmlspecialchars($row['nama']); ?></strong></td>
                        <td><?= htmlspecialchars($row['username']); ?></td>
                        <td>
                            <span class="badge <?= ($row['role'] == 'Master') ? 'badge-master' : ''; ?>">
                                <?= $row['role']; ?>
                            </span>
                        </td>
                        <td>
                            <a href="pengguna-edit.php?id=<?= $row['id']; ?>" style="color: #3b82f6; margin-right: 15px; text-decoration: none;"><i class="fa-solid fa-edit"></i> Edit</a>
                            <?php if($row['username'] != $_SESSION['username']) { ?>
                                <a href="pengguna-hapus.php?id=<?= $row['id']; ?>" style="color: #ef4444; text-decoration: none;" onclick="return confirm('Yakin ingin menghapus pengguna ini?')"><i class="fa-solid fa-trash"></i> Hapus</a>
                            <?php } ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>