<?php
require 'cek_session.php';
require 'koneksi.php';

if (isset($_GET['action']) && $_GET['action'] == 'export') {
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=Laporan_Data_Jemaat.xls");
    header("Pragma: no-cache");
    header("Expires: 0");
    
    $query_excel = mysqli_query($koneksi, "SELECT * FROM jemaat ORDER BY id ASC");
    ?>
    <table border="1">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Jemaat</th>
                <th>No HP</th>
                <th>L/P</th>
                <th>Tempat Lahir</th>
                <th>Tanggal Lahir</th>
                <th>Alamat</th>
                <th>Status Menikah</th>
                <th>Pasangan</th>
                <th>Aktivitas</th>
                <th>Status Anggota</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            if(mysqli_num_rows($query_excel) > 0) {
                while($row = mysqli_fetch_assoc($query_excel)) {
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['nama']); ?></td>
                <td><?= htmlspecialchars($row['no_hp']); ?></td>
                <td><?= substr($row['jenis_kelamin'], 0, 1); ?></td>
                <td><?= htmlspecialchars($row['tempat_lahir']); ?></td>
                <td><?= htmlspecialchars($row['tanggal_lahir']); ?></td>
                <td><?= htmlspecialchars($row['alamat']); ?></td>
                <td><?= htmlspecialchars($row['status_pernikahan']); ?></td>
                <td><?= htmlspecialchars($row['nama_pasangan'] ?: '-'); ?></td>
                <td><?= htmlspecialchars($row['status_pekerjaan']); ?></td>
                <td><?= htmlspecialchars($row['status_keanggotaan']); ?></td>
            </tr>
            <?php 
                }
            } else {
                echo "<tr><td colspan='11' style='text-align:center;'>Belum ada data</td></tr>";
            }
            ?>
        </tbody>
    </table>
    <?php
    exit; // Wajib ada agar struktur HTML UI (sidebar, tombol) tidak ikut masuk ke dalam file Excel
}
// --- AKHIR LOGIKA EXCEL ---

$query = mysqli_query($koneksi, "SELECT * FROM jemaat ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview Laporan Jemaat</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary: #0f172a; --secondary: #1d4ed8; --light: #eff6ff; --white: #ffffff; --text: #334155; }
        body { margin: 0; font-family: 'Segoe UI', sans-serif; background-color: var(--light); display: flex; color: var(--text); }
        
        .sidebar { width: 260px; background: linear-gradient(180deg, var(--primary) 0%, var(--secondary) 100%); color: var(--white); min-height: 100vh; padding-top: 20px; }
        .sidebar a { display: flex; align-items: center; padding: 15px 25px; color: rgba(255,255,255,0.8); text-decoration: none; gap: 15px; }
        .sidebar a:hover, .sidebar a.active { background-color: rgba(255,255,255,0.15); color: var(--white); border-left: 5px solid #3b82f6; }
        
        .main-content { flex: 1; padding: 30px 40px; width: 100%; overflow-x: hidden; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        
        .btn-group { display: flex; gap: 10px; }
        .btn { padding: 10px 20px; border-radius: 6px; border: none; cursor: pointer; color: white; font-weight: bold; text-decoration: none; display: flex; align-items: center; gap: 8px; }
        .btn-excel { background-color: #10b981; }
        .btn-pdf { background-color: #ef4444; }
        
        .report-container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); overflow-x: auto;}
        
        .report-title { text-align: center; margin-bottom: 30px; }
        .report-title h2 { margin: 0; color: var(--primary); }
        
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { padding: 10px; border: 1px solid #cbd5e1; text-align: left; }
        th { background-color: var(--secondary); color: white; }

        @media print {
            body { background: white; }
            .sidebar, .btn-group, .no-print { display: none !important; }
            .main-content { padding: 0; margin: 0; }
            .report-container { box-shadow: none; padding: 0; }
            th { background-color: #f1f5f9 !important; color: black !important; -webkit-print-color-adjust: exact; }
            @page { size: landscape; margin: 10mm; }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div style="text-align: center; font-size: 24px; font-weight: bold; padding-bottom: 20px; margin-bottom: 20px;">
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
        <a href="export-excel.php" class="active"><i class="fa-solid fa-file-excel"></i> Rekap & Export</a>
        <?php if($_SESSION['role'] == 'Master') { ?>
            <a href="pengguna.php"><i class="fa-solid fa-user-shield"></i> Kelola Pengguna</a>
        <?php } ?>
        <a href="logout.php" style="margin-top: 30px; color: #fca5a5;"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="header no-print">
            <h1><i class="fa-solid fa-file-lines"></i> Preview Rekap Data</h1>
            
            <div class="btn-group">
                <a href="export-excel.php?action=export" class="btn btn-excel"><i class="fa-solid fa-file-excel"></i> Download Excel</a>
                <button onclick="window.print()" class="btn btn-pdf"><i class="fa-solid fa-file-pdf"></i> Cetak / Save PDF</button>
            </div>
        </div>

        <div class="report-container">
            <div class="report-title">
                <h2>Laporan Keseluruhan Data Jemaat</h2>
                <p>Dicetak pada: <?= date('d F Y H:i'); ?></p>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Jemaat</th>
                        <th>L/P</th>
                        <th>TTL</th>
                        <th>Alamat</th>
                        <th>Status Menikah</th>
                        <th>Pasangan</th>
                        <th>Aktivitas</th>
                        <th>Status Anggota</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if(mysqli_num_rows($query) > 0) {
                        while($row = mysqli_fetch_assoc($query)) {
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><strong><?= htmlspecialchars($row['nama']); ?></strong><br><small><?= $row['no_hp']; ?></small></td>
                        <td><?= substr($row['jenis_kelamin'], 0, 1); ?></td>
                        <td><?= htmlspecialchars($row['tempat_lahir'] . ', ' . $row['tanggal_lahir']); ?></td>
                        <td><?= htmlspecialchars($row['alamat']); ?></td>
                        <td><?= htmlspecialchars($row['status_pernikahan']); ?></td>
                        <td><?= htmlspecialchars($row['nama_pasangan'] ?: '-'); ?></td>
                        <td><?= htmlspecialchars($row['status_pekerjaan']); ?></td>
                        <td><?= htmlspecialchars($row['status_keanggotaan']); ?></td>
                    </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='9' style='text-align:center;'>Belum ada data</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>