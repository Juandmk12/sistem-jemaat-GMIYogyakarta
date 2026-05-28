<?php
require 'cek_session.php';
require 'koneksi.php';

// pencarian
$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($koneksi, $_GET['search']);
    $query = "SELECT * FROM jemaat WHERE nama LIKE '%$search%' OR alamat LIKE '%$search%' ORDER BY id DESC";
} else {
    $query = "SELECT * FROM jemaat ORDER BY id DESC";
}

$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Jemaat</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #0f172a;
            --secondary: #1d4ed8;
            --accent: #3b82f6;
            --light: #eff6ff;
            --white: #ffffff;
            --text: #334155;
            --danger: #ef4444;
            --success: #10b981;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: var(--light);
            display: flex;
            color: var(--text);
        }

        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, var(--primary) 0%, var(--secondary) 100%);
            color: var(--white);
            min-height: 100vh;
            padding-top: 20px;
        }

        .sidebar-brand {
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s;
            gap: 15px;
        }

        .sidebar a:hover, .sidebar a.active {
            background-color: rgba(255,255,255,0.15);
            color: var(--white);
            border-left: 5px solid var(--accent);
        }

        .main-content {
            flex: 1;
            padding: 30px 40px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header h1 { margin: 0; color: var(--primary); }

        .action-bar {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            gap: 15px;
        }

        .search-box {
            display: flex;
            background: var(--white);
            border-radius: 8px;
            padding: 5px 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            flex: 1;
            max-width: 400px;
        }

        .search-box input {
            border: none;
            outline: none;
            width: 100%;
            padding: 8px;
            font-size: 14px;
        }

        .search-box button {
            background: none;
            border: none;
            color: var(--secondary);
            cursor: pointer;
        }

        .btn-group {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            border: none;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .btn:active { transform: scale(0.95); }
        .btn-primary { background-color: var(--secondary); color: var(--white); }
        .btn-success { background-color: var(--success); color: var(--white); }
        .btn-danger { background-color: var(--danger); color: var(--white); }

        .table-card {
            background: var(--white);
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th, td {
            padding: 14px 16px;
            border-bottom: 1px solid #f1f5f9;
        }

        th {
            background-color: #f8fafc;
            color: var(--primary);
            font-weight: 600;
        }

        tr:hover { background-color: #f8fafc; }

        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-rangkap { background: #dbeafe; color: #1e40af; }
        .badge-penuh { background: #dcfce7; color: #166534; }
        .badge-persiapan { background: #fef9c3; color: #854d0e; }

        .action-links a {
            color: var(--text);
            margin-right: 15px;
            text-decoration: none;
            transition: color 0.2s;
        }
        .action-links a:hover { color: var(--secondary); }
        .action-links a.delete-btn:hover { color: var(--danger); }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-brand">
            <i class="fa-solid fa-church"></i> Sistem Jemaat
        </div>
        
        <div style="text-align: center; margin-bottom: 20px; padding: 0 20px;">
            <div style="width: 60px; height: 60px; background: rgba(255,255,255,0.2); border-radius: 50%; margin: 0 auto 10px; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                <i class="fa-solid fa-user"></i>
            </div>
            <div style="font-weight: bold;"><?= $_SESSION['nama']; ?></div>
            <div style="font-size: 12px; color: #93c5fd;">Role: <?= $_SESSION['role']; ?></div>
        </div>

        <a href="dashboard.php" ><i class="fa-solid fa-chart-pie"></i> Dashboard Statistik</a>
        <a href="jemaat.php" class="active"><i class="fa-solid fa-users"></i> Kelola Data Jemaat</a>
        <a href="export-excel.php"><i class="fa-solid fa-file-excel"></i> Rekap & Export</a>
        
        <?php if($_SESSION['role'] == 'Master') { ?>
            <a href="pengguna.php"><i class="fa-solid fa-user-shield"></i> Kelola Pengguna</a>
        <?php } ?>

        <a href="logout.php" style="margin-top: 30px; color: #fca5a5;" onclick="return confirm('Yakin ingin keluar?')">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Kelola Data Jemaat</h1>
        </div>

        <div class="action-bar">
            <form action="" method="GET" class="search-box">
                <input type="text" name="search" placeholder="Cari jemaat berdasarkan nama/alamat..." value="<?= htmlspecialchars($search); ?>">
                <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>

            <div class="btn-group">
                <a href="export-excel.php" class="btn btn-success"><i class="fa-solid fa-file-excel"></i> Export Excel</a>
                <a href="jemaat-tambah.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tambah Jemaat</a>
            </div>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Nama Jemaat</th>
                        <th>Jenis Kelamin</th>
                        <th>No. HP</th>
                        <th>Alamat (Jogja)</th>
                        <th>Status Keanggotaan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): 
                            $badge_class = 'badge-persiapan';
                            if($row['status_keanggotaan'] == 'Anggota Penuh') $badge_class = 'badge-penuh';
                            if($row['status_keanggotaan'] == 'Anggota Rangkap') $badge_class = 'badge-rangkap';
                        ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($row['nama']); ?></strong></td>
                            <td><?= htmlspecialchars($row['jenis_kelamin']); ?></td>
                            <td><?= htmlspecialchars($row['no_hp'] ?: '-'); ?></td>
                            <td><?= htmlspecialchars($row['alamat']); ?></td>
                            <td><span class="badge <?= $badge_class; ?>"><?= $row['status_keanggotaan']; ?></span></td>
                            <td class="action-links">
                                <a href="jemaat-edit.php?id=<?= $row['id']; ?>" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                                <a href="jemaat-hapus.php?id=<?= $row['id']; ?>" class="delete-btn" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center; color: #94a3b8;">Data jemaat tidak ditemukan atau masih kosong.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>