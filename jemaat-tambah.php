<?php
require 'cek_session.php';
require 'koneksi.php';

if (isset($_POST['submit'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tempat_lahir = mysqli_real_escape_string($koneksi, $_POST['tempat_lahir']);
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $status_pernikahan = $_POST['status_pernikahan'];
    
    $nama_pasangan = mysqli_real_escape_string($koneksi, $_POST['nama_pasangan'] ?? '');
    $gereja_pasangan = mysqli_real_escape_string($koneksi, $_POST['gereja_pasangan'] ?? '');
    $tanggal_pernikahan = !empty($_POST['tanggal_pernikahan']) ? $_POST['tanggal_pernikahan'] : NULL;
    
    $nama_anak = mysqli_real_escape_string($koneksi, $_POST['nama_anak']);
    $usia_anak = mysqli_real_escape_string($koneksi, $_POST['usia_anak']);
    $status_pendidikan = $_POST['status_pendidikan'];
    $status_pekerjaan = $_POST['status_pekerjaan'];
    $status_keanggotaan = $_POST['status_keanggotaan'];

    $query = "INSERT INTO jemaat (nama, jenis_kelamin, tempat_lahir, tanggal_lahir, alamat, no_hp, status_pernikahan, nama_pasangan, gereja_pasangan, tanggal_pernikahan, nama_anak, usia_anak, status_pendidikan, status_pekerjaan, status_keanggotaan) 
              VALUES ('$nama', '$jenis_kelamin', '$tempat_lahir', '$tanggal_lahir', '$alamat', '$no_hp', '$status_pernikahan', '$nama_pasangan', '$gereja_pasangan', " . ($tanggal_pernikahan ? "'$tanggal_pernikahan'" : "NULL") . ", '$nama_anak', '$usia_anak', '$status_pendidikan', '$status_pekerjaan', '$status_keanggotaan')";

    if (mysqli_query($koneksi, $query)) {
        header("Location: jemaat.php?pesan=berhasil");
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Jemaat</title>
    <style>
        :root {
            --primary: #0f172a;
            --secondary: #1d4ed8;
            --light: #eff6ff;
            --white: #ffffff;
            --text: #334155;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: var(--light);
            margin: 0;
            padding: 40px;
            display: flex;
            justify-content: center;
        }

        .form-container {
            background: var(--white);
            max-width: 700px;
            width: 100%;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 15px rgba(0,0,0,0.05);
        }

        h2 {
            color: var(--primary);
            margin-top: 0;
            border-bottom: 2px solid var(--light);
            padding-bottom: 10px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            font-size: 14px;
        }

        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14px;
        }

        .row-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        #form-menikah {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s ease-out, opacity 0.4s ease-out;
            opacity: 0;
            background: #f8fafc;
            padding: 0 15px;
            border-radius: 6px;
        }

        #form-menikah.show {
            max-height: 300px;
            opacity: 1;
            padding: 15px;
            margin-bottom: 18px;
        }

        .btn-submit {
            background: var(--secondary);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            width: 100%;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Tambah Data Jemaat Baru</h2>
    <form action="" method="POST">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="row-grid">
            <div class="form-group">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-control" required>
                    <option value="Laki-Laki">Laki-Laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
            <div class="form-group">
                <label>No. HP</label>
                <input type="text" name="no_hp" class="form-control">
            </div>
        </div>

        <div class="row-grid">
            <div class="form-group">
                <label>Tempat Lahir</label>
                <input type="text" name="tempat_lahir" class="form-control">
            </div>
            <div class="form-group">
                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" class="form-control">
            </div>
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control" rows="2"></textarea>
        </div>

        <div class="form-group">
            <label>Status Pernikahan</label>
            <select name="status_pernikahan" id="status_pernikahan" class="form-control" onchange="togglePernikahan()">
                <option value="Belum Menikah">Belum Menikah</option>
                <option value="Menikah">Menikah</option>
                <option value="Janda/Duda">Janda/Duda</option>
            </select>
        </div>

        <div id="form-menikah">
            <div class="form-group">
                <label>Nama Istri / Suami</label>
                <input type="text" name="nama_pasangan" class="form-control">
            </div>
            <div class="row-grid">
                <div class="form-group">
                    <label>Asal Gereja Pasangan</label>
                    <input type="text" name="gereja_pasangan" class="form-control">
                </div>
                <div class="form-group">
                    <label>Tanggal Pernikahan</label>
                    <input type="date" name="tanggal_pernikahan" class="form-control">
                </div>
            </div>
        </div>

        <div class="row-grid">
            <div class="form-group">
                <label>Nama Anak</label>
                <input type="text" name="nama_anak" class="form-control">
            </div>
            <div class="form-group">
                <label>Usia Anak</label>
                <input type="text" name="usia_anak" class="form-control">
            </div>
        </div>

        <div class="row-grid">
            <div class="form-group">
                <label>Status Pendidikan</label>
                <select name="status_pendidikan" class="form-control">
                    <option value="-">-- Pilih Pendidikan (Opsional) --</option>
                    <option value="TK">TK</option>
                    <option value="SD">SD</option>
                    <option value="SMP">SMP</option>
                    <option value="SMA/SMK">SMA / SMK</option>
                    <option value="D1/D2/D3">D1 / D2 / D3</option>
                    <option value="S1">S1</option>
                    <option value="S2">S2</option>
                    <option value="S3">S3</option>
                </select>
            </div>
            <div class="form-group">
                <label>Status Pekerjaan</label>
                <select name="status_pekerjaan" class="form-control">
                    <option value="-">-- Pilih Pekerjaan (Opsional) --</option>

                    <option value="PNS">Pegawai Negeri / PNS</option>
                    <option value="Wiraswasta">Wiraswasta</option>

                    <option value="Pegawai Swasta">Pegawai Swasta</option>
                    <option value="Buruh Pabrik">Buruh Pabrik</option>
                    <option value="Rohaniwan">Rohaniwan</option>
                    <option value="Tidak Bekerja">Tidak Bekerja</option>

                    <option value="Lainnya">Lainnya...</option>
                </select>
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 25px;">
            <label>Status Keanggotaan</label>
            <select name="status_keanggotaan" class="form-control">
                <option value="Anggota Persiapan">Anggota Persiapan</option>
                <option value="Anggota Penuh">Anggota Penuh</option>
                <option value="Anggota Rangkap">Anggota Rangkap</option>
            </select>
        </div>

        <button type="submit" name="submit" class="btn-submit">Simpan Data Jemaat</button>
    </form>
</div>

<script>
function togglePernikahan() {
    const status = document.getElementById('status_pernikahan').value;
    const formMenikah = document.getElementById('form-menikah');
    
    if (status === 'Menikah') {
        formMenikah.classList.add('show');
    } else {
        formMenikah.classList.remove('show');
    }
}
</script>
</body>
</html>