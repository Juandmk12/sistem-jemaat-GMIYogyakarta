<?php
require 'cek_session.php';
require 'koneksi.php';

$q_total = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM jemaat");
$total_jemaat = mysqli_fetch_assoc($q_total)['total'];

$q_jk = mysqli_query($koneksi, "SELECT jenis_kelamin, COUNT(*) as jumlah FROM jemaat GROUP BY jenis_kelamin");
$data_jk = [];
while($row = mysqli_fetch_assoc($q_jk)) { $data_jk[$row['jenis_kelamin']] = $row['jumlah']; }

$q_anggota = mysqli_query($koneksi, "SELECT status_keanggotaan, COUNT(*) as jumlah FROM jemaat GROUP BY status_keanggotaan");
$label_anggota = []; $nilai_anggota = [];
while($row = mysqli_fetch_assoc($q_anggota)) { 
    $label_anggota[] = $row['status_keanggotaan'];
    $nilai_anggota[] = $row['jumlah'];
}

$q_pendidikan = mysqli_query($koneksi, "SELECT status_pendidikan, COUNT(*) as jumlah FROM jemaat WHERE status_pendidikan != '-' AND status_pendidikan != '' AND status_pendidikan IS NOT NULL GROUP BY status_pendidikan");
$label_pendidikan = []; $nilai_pendidikan = [];
while($row = mysqli_fetch_assoc($q_pendidikan)) {
    $label_pendidikan[] = $row['status_pendidikan'];
    $nilai_pendidikan[] = $row['jumlah'];
}

$q_kerja = mysqli_query($koneksi, "SELECT status_pekerjaan, COUNT(*) as jumlah FROM jemaat WHERE status_pekerjaan != '-' AND status_pekerjaan != '' AND status_pekerjaan IS NOT NULL GROUP BY status_pekerjaan");
$label_kerja = []; $nilai_kerja = [];
while($row = mysqli_fetch_assoc($q_kerja)) {
    $label_kerja[] = $row['status_pekerjaan'];
    $nilai_kerja[] = $row['jumlah'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Statistik Jemaat</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #0f172a;
            --secondary: #1d4ed8;
            --accent: #3b82f6;
            --light: #eff6ff;
            --white: #ffffff;
            --text: #334155;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--light);
            display: flex;
            color: var(--text);
            overflow-x: hidden;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, var(--primary) 0%, var(--secondary) 100%);
            color: var(--white);
            min-height: 100vh;
            padding-top: 20px;
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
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
            transition: all 0.3s ease;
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
            animation: fadeIn 0.8s ease-out;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: var(--primary);
            margin: 0;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .card-stat {
            background: var(--white);
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-bottom: 4px solid var(--secondary);
        }

        .card-stat:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0,0,0,0.1);
        }

        .card-info h3 {
            margin: 0 0 5px;
            font-size: 14px;
            color: #64748b;
            text-transform: uppercase;
        }

        .card-info h2 {
            margin: 0;
            font-size: 32px;
            color: var(--primary);
        }

        .card-icon {
            background: var(--light);
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: var(--secondary);
        }

        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
        }

        .chart-container {
            background: var(--white);
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        
        .chart-container h3 {
            margin-top: 0;
            color: var(--primary);
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 10px;
        }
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

        <a href="dashboard.php" class="active"><i class="fa-solid fa-chart-pie"></i> Dashboard Statistik</a>
        <a href="jemaat.php"><i class="fa-solid fa-users"></i> Kelola Data Jemaat</a>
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
            <h1>Dashboard Analisis Jemaat</h1>
            <div style="background: var(--white); padding: 10px 20px; border-radius: 30px; font-weight: bold; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                <i class="fa-solid fa-user-circle"></i> Selamat datang, <?= $_SESSION['nama']; ?>
            </div>
        </div>

        <div class="cards-grid">
            <div class="card-stat">
                <div class="card-info">
                    <h3>Total Jemaat</h3>
                    <h2><?= $total_jemaat; ?></h2>
                </div>
                <div class="card-icon"><i class="fa-solid fa-users"></i></div>
            </div>
            <div class="card-stat">
                <div class="card-info">
                    <h3>Laki-Laki</h3>
                    <h2><?= isset($data_jk['Laki-Laki']) ? $data_jk['Laki-Laki'] : 0; ?></h2>
                </div>
                <div class="card-icon" style="color: #3b82f6;"><i class="fa-solid fa-mars"></i></div>
            </div>
            <div class="card-stat">
                <div class="card-info">
                    <h3>Perempuan</h3>
                    <h2><?= isset($data_jk['Perempuan']) ? $data_jk['Perempuan'] : 0; ?></h2>
                </div>
                <div class="card-icon" style="color: #ec4899;"><i class="fa-solid fa-venus"></i></div>
            </div>
        </div>

        <div class="charts-grid">
            <div class="chart-container">
                <h3>Statistik Status Keanggotaan</h3>
                <canvas id="keanggotaanChart"></canvas>
            </div>
            
            <div class="chart-container">
                <h3>Statistik Pendidikan</h3>
                <canvas id="pendidikanChart"></canvas>
            </div>

            <div class="chart-container">
                <h3>Statistik Pekerjaan</h3>
                <canvas id="pekerjaanChart"></canvas>
            </div>
        </div>
    </div>

    <script>
        const labelAnggota = <?= json_encode($label_anggota); ?>;
        const dataAnggota = <?= json_encode($nilai_anggota); ?>;
        
        const labelPendidikan = <?= json_encode($label_pendidikan); ?>;
        const dataPendidikan = <?= json_encode($nilai_pendidikan); ?>;

        const labelKerja = <?= json_encode($label_kerja); ?>;
        const dataKerja = <?= json_encode($nilai_kerja); ?>;

        const ctx1 = document.getElementById('keanggotaanChart').getContext('2d');
        new Chart(ctx1, {
            type: 'doughnut',
            data: {
                labels: labelAnggota,
                datasets: [{
                    data: dataAnggota,
                    backgroundColor: ['#1d4ed8', '#3b82f6', '#93c5fd'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                animation: { animateScale: true, animateRotate: true },
                plugins: { legend: { position: 'bottom' } }
            }
        });

        const ctx2 = document.getElementById('pendidikanChart').getContext('2d');
        new Chart(ctx2, {
            type: 'bar',
            data: {
                labels: labelPendidikan,
                datasets: [{
                    label: 'Jumlah Jemaat',
                    data: dataPendidikan,
                    backgroundColor: '#22c55e',
                    borderRadius: 5,
                }]
            },
            options: {
                responsive: true,
                animation: { duration: 2000, easing: 'easeOutBounce' },
                scales: { y: { beginAtZero: true } },
                plugins: { legend: { display: false } }
            }
        });

        const ctx3 = document.getElementById('pekerjaanChart').getContext('2d');
        new Chart(ctx3, {
            type: 'bar',
            data: {
                labels: labelKerja,
                datasets: [{
                    label: 'Jumlah Jemaat',
                    data: dataKerja,
                    backgroundColor: '#f59e0b',
                    borderRadius: 5,
                }]
            },
            options: {
                responsive: true,
                animation: { duration: 2000, easing: 'easeOutBounce' },
                scales: { y: { beginAtZero: true } },
                plugins: { legend: { display: false } }
            }
        });
    </script>
</body>
</html>