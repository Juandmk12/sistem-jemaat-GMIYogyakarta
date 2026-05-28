<?php
require 'cek_session.php';
require 'koneksi.php';

$query = "SELECT * FROM jemaat ORDER BY id DESC";
$result = mysqli_query($koneksi, $query);

$total_jemaat = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Jemaat</title>
    <style>
        :root {
            --primary-blue: #1A5F7A;
            --secondary-blue: #22A699;
            --light-blue: #E8F6EF;
            --dark-bg: #F8F9FA;
            --text-dark: #333333;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--dark-bg);
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background-color: var(--primary-blue);
            color: white;
            padding: 20px 0;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 24px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding-bottom: 15px;
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 15px 25px;
            text-decoration: none;
            transition: 0.3s;
        }

        .sidebar a:hover, .sidebar a.active {
            background-color: rgba(255,255,255,0.1);
            border-left: 4px solid var(--secondary-blue);
        }

        .main-content {
            flex: 1;
            padding: 30px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: var(--primary-blue);
            margin: 0;
        }

        .card-container {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            border-left: 5px solid var(--primary-blue);
            flex: 1;
        }

        .card h3 {
            margin: 0 0 10px 0;
            color: #666;
            font-size: 16px;
        }

        .card .angka {
            font-size: 28px;
            font-weight: bold;
            color: var(--primary-blue);
            margin: 0;
        }

        .table-container {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: var(--light-blue);
            color: var(--primary-blue);
            font-weight: 600;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .btn {
            background-color: var(--primary-blue);
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn:hover {
            background-color: var(--secondary-blue);
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            background-color: var(--light-blue);
            color: var(--primary-blue);
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>Sistem Jemaat</h2>
        <a href="index.php" class="active">Dashboard</a>
        <a href="#">Data Jemaat</a>
        <a href="#">Pengaturan</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Dashboard</h1>
            <a href="#" class="btn">+ Tambah Jemaat</a>
        </div>

        <div class="card-container">
            <div class="card">
                <h3>Total Jemaat</h3>
                <p class="angka"><?= $total_jemaat; ?></p>
            </div>
        </div>

        <div class="table-container">
            <h2 style="margin-top: 0; color: #333;">Daftar Jemaat Terbaru</h2>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Lengkap</th>
                        <th>Jenis Kelamin</th>
                        <th>No. Telepon</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if(mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) { 
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                        <td><?= htmlspecialchars($row['jenis_kelamin']); ?></td>
                        <td><?= htmlspecialchars($row['no_telepon']); ?></td>
                        <td><span class="status-badge"><?= htmlspecialchars($row['status_jemaat']); ?></span></td>
                        <td>
                            <a href="#" style="color: #28a745; text-decoration: none; margin-right: 10px;">Edit</a>
                            <a href="#" style="color: #dc3545; text-decoration: none;">Hapus</a>
                        </td>
                    </tr>
                    <?php 
                        } 
                    } else {
                        echo "<tr><td colspan='6' style='text-align:center;'>Belum ada data jemaat.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>