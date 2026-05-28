<?php
require 'cek_session.php';
require 'koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: jemaat.php");
    exit;
}

$id = intval($_GET['id']);

$query_get = mysqli_query($koneksi, "SELECT * FROM jemaat WHERE id = $id");
if (mysqli_num_rows($query_get) == 0) {
    header("Location: jemaat.php");
    exit;
}
$data = mysqli_fetch_assoc($query_get);

if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tempat_lahir = mysqli_real_escape_string($koneksi, $_POST['tempat_lahir']);
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $status_pernikahan = $_POST['status_pernikahan'];
    
    if ($status_pernikahan == 'Menikah') {
        $nama_pasangan = mysqli_real_escape_string($koneksi, $_POST['nama_pasangan']);
        $gereja_pasangan = mysqli_real_escape_string($koneksi, $_POST['gereja_pasangan']);
        $tanggal_pernikahan = !empty($_POST['tanggal_pernikahan']) ? "'" . $_POST['tanggal_pernikahan'] . "'" : "NULL";
    } else {
        $nama_pasangan = '';
        $gereja_pasangan = '';
        $tanggal_pernikahan = "NULL";
    }
    
    $nama_anak = mysqli_real_escape_string($koneksi, $_POST['nama_anak']);
    $usia_anak = mysqli_real_escape_string($koneksi, $_POST['usia_anak']);
    $status_pendidikan = $_POST['status_pendidikan'];
    $status_pekerjaan = $_POST['status_pekerjaan'];
    $status_keanggotaan = $_POST['status_keanggotaan'];

    $query_update = "UPDATE jemaat SET 
        nama = '$nama', 
        jenis_kelamin = '$jenis_kelamin', 
        tempat_lahir = '$tempat_lahir', 
        tanggal_lahir = '$tanggal_lahir', 
        alamat = '$alamat', 
        no_hp = '$no_hp', 
        status_pernikahan = '$status_pernikahan', 
        nama_pasangan = '$nama_pasangan', 
        gereja_pasangan = '$gereja_pasangan', 
        tanggal_pernikahan = $tanggal_pernikahan, 
        nama_anak = '$nama_anak', 
        usia_anak = '$usia_anak', 
        status_pendidikan = '$status_pendidikan', 
        status_pekerjaan = '$status_pekerjaan', 
        status_keanggotaan = '$status_keanggotaan' 
        WHERE id = $id";

    if (mysqli_query($koneksi, $query_update)) {
        echo "<script>alert('Data jemaat berhasil diperbarui!'); window.location='jemaat.php';</script>";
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
    <title>Edit Data Jemaat</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary: #0f172a; --secondary: #1d4ed8; --light: #eff6ff; --white: #ffffff; --text: #334155; }
        body { font-family: 'Segoe UI', sans-serif; background-color: var(--light); margin: 0; padding: 40px; display: flex; justify-content: center; }
        .form-container { background: var(--white); max-width: 700px; width: 100%; padding: 30px; border-radius: 12px; box-shadow: 0 10px 15px rgba(0,0,0,0.05); }
        .header-form { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid var(--light); padding-bottom: 10px; margin-bottom: 20px;}
        h2 { color: var(--primary); margin: 0; }
        .btn-back { background: #64748b; color: white; padding: 8px 15px; border-radius: 6px; text-decoration: none; font-size: 14px; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; font-size: 14px; }
        .row-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        
        #form-menikah { max-height: 0; overflow: hidden; transition: max-height 0.4s ease-out, opacity 0.4s ease-out; opacity: 0; background: #f8fafc; padding: 0 15px; border-radius: 6px; }
        #form-menikah.show { max-height: 300px; opacity: 1; padding: 15px; margin-bottom: 18px; }
        
        .btn-submit { background: var(--secondary); color: white; border: none; padding: 12px 20px; border-radius: 6px; cursor: pointer; font-weight: bold; width: 100%; font-size: 16px; transition: 0.3s;}
        .btn-submit:hover { background: #1e40af; }
    </style>
</head>
<body onload="togglePernikahan()"> 

<div class="form-container">
    <div class="header-form">
        <h2><i class="fa-solid fa-pen-to-square"></i> Edit Data Jemaat</h2>
        <a href="jemaat.php" class="btn-back"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
    </div>

    <form action="" method="POST">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" required value="<?= htmlspecialchars($data['nama']); ?>">
        </div>

        <div class="row-grid">
            <div class="form-group">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-control" required>
                    <option value="Laki-Laki" <?= ($data['jenis_kelamin'] == 'Laki-Laki') ? 'selected' : ''; ?>>Laki-Laki</option>
                    <option value="Perempuan" <?= ($data['jenis_kelamin'] == 'Perempuan') ? 'selected' : ''; ?>>Perempuan</option>
                </select>
            </div>
            <div class="form-group">
                <label>No. HP</label>
                <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($data['no_hp']); ?>">
            </div>
        </div>

        <div class="row-grid">
            <div class="form-group">
                <label>Tempat Lahir</label>
                <input type="text" name="tempat_lahir" class="form-control" value="<?= htmlspecialchars($data['tempat_lahir']); ?>">
            </div>
            <div class="form-group">
                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" class="form-control" value="<?= htmlspecialchars($data['tanggal_lahir']); ?>">
            </div>
        </div>

        <div class="form-group">
            <label>Alamat tinggal di Yogyakarta</label>
            <textarea name="alamat" class="form-control" rows="2"><?= htmlspecialchars($data['alamat']); ?></textarea>
        </div>

        <div class="form-group">
            <label>Status Pernikahan</label>
            <select name="status_pernikahan" id="status_pernikahan" class="form-control" onchange="togglePernikahan()">
                <option value="Belum Menikah" <?= ($data['status_pernikahan'] == 'Belum Menikah') ? 'selected' : ''; ?>>Belum Menikah</option>
                <option value="Menikah" <?= ($data['status_pernikahan'] == 'Menikah') ? 'selected' : ''; ?>>Menikah</option>
                <option value="Janda/Duda" <?= ($data['status_pernikahan'] == 'Janda/Duda') ? 'selected' : ''; ?>>Janda/Duda</option>
            </select>
        </div>

        <div id="form-menikah">
            <div class="form-group">
                <label>Nama Istri / Suami</label>
                <input type="text" name="nama_pasangan" class="form-control" value="<?= htmlspecialchars($data['nama_pasangan']); ?>">
            </div>
            <div class="row-grid">
                <div class="form-group">
                    <label>Asal Gereja Pasangan</label>
                    <input type="text" name="gereja_pasangan" class="form-control" value="<?= htmlspecialchars($data['gereja_pasangan']); ?>">
                </div>
                <div class="form-group">
                    <label>Tanggal Pernikahan</label>
                    <input type="date" name="tanggal_pernikahan" class="form-control" value="<?= htmlspecialchars($data['tanggal_pernikahan']); ?>">
                </div>
            </div>
        </div>

        <div class="row-grid">
            <div class="form-group">
                <label>Nama Anak</label>
                <input type="text" name="nama_anak" class="form-control" value="<?= htmlspecialchars($data['nama_anak']); ?>">
            </div>
            <div class="form-group">
                <label>Usia Anak</label>
                <input type="text" name="usia_anak" class="form-control" value="<?= htmlspecialchars($data['usia_anak']); ?>">
            </div>
        </div>

        <div class="row-grid">
            <div class="form-group">
                <label>Status Pendidikan</label>
                <select name="status_pendidikan" class="form-control">
                    <option value="-" <?= ($data['status_pendidikan'] == '-' || empty($data['status_pendidikan'])) ? 'selected' : ''; ?>>-- Pilih Pendidikan (Opsional) --</option>
                    <option value="TK" <?= ($data['status_pendidikan'] == 'TK') ? 'selected' : ''; ?>>TK</option>
                    <option value="SD" <?= ($data['status_pendidikan'] == 'SD') ? 'selected' : ''; ?>>SD</option>
                    <option value="SMP" <?= ($data['status_pendidikan'] == 'SMP') ? 'selected' : ''; ?>>SMP</option>
                    <option value="SMA/SMK" <?= ($data['status_pendidikan'] == 'SMA/SMK') ? 'selected' : ''; ?>>SMA / SMK</option>
                    <option value="D1/D2/D3" <?= ($data['status_pendidikan'] == 'D1/D2/D3') ? 'selected' : ''; ?>>D1 / D2 / D3</option>
                    <option value="S1" <?= ($data['status_pendidikan'] == 'S1') ? 'selected' : ''; ?>>S1</option>
                    <option value="S2" <?= ($data['status_pendidikan'] == 'S2') ? 'selected' : ''; ?>>S2</option>
                    <option value="S3" <?= ($data['status_pendidikan'] == 'S3') ? 'selected' : ''; ?>>S3</option>
                </select>
            </div>
            <div class="form-group">
                <label>Status Pekerjaan</label>
                <select name="status_pekerjaan" class="form-control">
                    <option value="-" <?= ($data['status_pekerjaan'] == '-' || empty($data['status_pekerjaan'])) ? 'selected' : ''; ?>>-- Pilih Pekerjaan (Opsional) --</option>

                    <option value="PNS" <?= ($data['status_pekerjaan'] == 'Pegawai Negeri / PNS') ? 'selected' : ''; ?>>Pegawai Negeri / PNS</option>
                    <option value="Wiraswasta" <?= ($data['status_pekerjaan'] == 'Wiraswasta') ? 'selected' : ''; ?>>Wiraswasta</option>

                    <option value="Pegawai Swasta" <?= ($data['status_pekerjaan'] == 'Pegawai Swasta') ? 'selected' : ''; ?>>Pegawai Swasta</option>
                    <option value="Buruh Pabrik" <?= ($data['status_pekerjaan'] == 'Buruh Pabrik') ? 'selected' : ''; ?>>Buruh Pabrik</option>
                    <option value="Rohaniwan" <?= ($data['status_pekerjaan'] == 'Rohaniwan') ? 'selected' : ''; ?>>Rohaniwan</option>
                    <option value="Tidak Bekerja" <?= ($data['status_pekerjaan'] == 'Tidak Bekerja') ? 'selected' : ''; ?>>Tidak Bekerja</option>
                    <option value="Lainnya" <?= ($data['status_pekerjaan'] == 'Lainnya') ? 'selected' : ''; ?>>Lainnya...</option>

                </select>
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 25px;">
            <label>Status Keanggotaan</label>
            <select name="status_keanggotaan" class="form-control">
                <option value="Anggota Persiapan" <?= ($data['status_keanggotaan'] == 'Anggota Persiapan') ? 'selected' : ''; ?>>Anggota Persiapan</option>
                <option value="Anggota Penuh" <?= ($data['status_keanggotaan'] == 'Anggota Penuh') ? 'selected' : ''; ?>>Anggota Penuh</option>
                <option value="Anggota Rangkap" <?= ($data['status_keanggotaan'] == 'Anggota Rangkap') ? 'selected' : ''; ?>>Anggota Rangkap</option>
            </select>
        </div>

        <button type="submit" name="update" class="btn-submit"><i class="fa-solid fa-save"></i> Simpan Perubahan</button>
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