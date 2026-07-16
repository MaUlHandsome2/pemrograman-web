<?php
session_start();
require "function.php";

// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
$dataRegistrasi = ambilDataRegistrasi($username);

if (!$dataRegistrasi) {
    $_SESSION['pesan_error'] = "Data registrasi tidak ditemukan. Silahkan registrasi terlebih dahulu!";
    header("Location: pelamar/index.php");
    exit;
}

$pesan_sukses = '';
$pesan_error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['hapus_registrasi'])) {
    $hasilHapus = hapusRegistrasi($username);

    if ($hasilHapus > 0) {
        $pesan_sukses = "Data registrasi berhasil dihapus!";
        $dataRegistrasi = null;
    } else {
        $pesan_error = "Gagal menghapus data registrasi!";
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $dataEdit = [
        'username' => $username,
        'namaDepan' => $_POST['nama_depan'] ?? '',
        'namaBelakang' => $_POST['nama_belakang'] ?? '',
        'tempatLahir' => $_POST['tempat_lahir'] ?? '',
        'tglLahir' => $_POST['tgl_lahir'] ?? '',
        'jenisKelamin' => $_POST['jenis_kelamin'] ?? '',
        'nisn' => $_POST['nisn'] ?? '',
        'agama' => $_POST['agama'] ?? '',
        'sekolahAsal' => $_POST['sekolah_asal'] ?? '',
        'alamat' => $_POST['alamat'] ?? '',
        'telpon' => $_POST['telpon'] ?? '',
        'namaAyah' => $_POST['nama_ayah'] ?? '',
        'pekerjaanAyah' => $_POST['pekerjaan_ayah'] ?? '',
        'namaIbu' => $_POST['nama_ibu'] ?? '',
        'pekerjaanIbu' => $_POST['pekerjaan_ibu'] ?? '',
        'penghasilanIbu' => $_POST['penghasilan_ibu'] ?? ''
    ];
    
    $hasil = editRegistrasi($dataEdit);
    
    if ($hasil > 0) {
        $pesan_sukses = "Data registrasi berhasil diperbarui!";
        // Refresh data yang ditampilkan
        $dataRegistrasi = ambilDataRegistrasi($username);
    } else {
        $pesan_error = "Terjadi kesalahan saat memperbarui data!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Registrasi - SPMB</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }
        
        h1 {
            color: #333;
            margin-bottom: 10px;
            text-align: center;
        }
        
        .user-info {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
        }
        
        .pesan {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            display: none;
        }
        
        .pesan-sukses {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            display: block;
        }
        
        .pesan-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            display: block;
        }
        
        .form-section {
            margin-bottom: 30px;
        }
        
        .form-section h3 {
            color: #667eea;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
            margin-bottom: 20px;
            font-size: 18px;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 15px;
        }
        
        .form-row.full {
            grid-template-columns: 1fr;
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
        }
        
        label {
            color: #333;
            font-weight: 500;
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        input[type="text"],
        input[type="email"],
        input[type="date"],
        input[type="tel"],
        select,
        textarea {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            transition: border-color 0.3s;
        }
        
        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="date"]:focus,
        input[type="tel"]:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
        }
        
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .button-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }
        
        button, a.btn {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-submit {
            background-color: #667eea;
            color: white;
            font-weight: 600;
        }
        
        .btn-submit:hover {
            background-color: #5568d3;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-reset {
            background-color: #6c757d;
            color: white;
            font-weight: 600;
        }
        
        .btn-reset:hover {
            background-color: #5a6268;
        }
        
        .btn-back {
            background-color: #17a2b8;
            color: white;
            font-weight: 600;
        }
        
        .btn-back:hover {
            background-color: #138496;
        }

        .btn-delete {
            background-color: #dc3545;
            color: white;
            font-weight: 600;
        }

        .btn-delete:hover {
            background-color: #c82333;
        }
        
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .button-group {
                flex-direction: column;
            }
            
            button, a.btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Data Registrasi</h1>
        <div class="user-info">
            <strong>Username:</strong> <?php echo htmlspecialchars($username); ?>
        </div>
        
        <?php if (!empty($pesan_sukses)): ?>
            <div class="pesan pesan-sukses"><?php echo $pesan_sukses; ?></div>
        <?php endif; ?>
        
        <?php if (!empty($pesan_error)): ?>
            <div class="pesan pesan-error"><?php echo $pesan_error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <!-- Data Siswa -->
            <div class="form-section">
                <h3>Data Siswa</h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="nama_depan">Nama Depan*</label>
                        <input type="text" id="nama_depan" name="nama_depan" 
                               value="<?php echo htmlspecialchars($dataRegistrasi['nama_depan']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="nama_belakang">Nama Belakang*</label>
                        <input type="text" id="nama_belakang" name="nama_belakang" 
                               value="<?php echo htmlspecialchars($dataRegistrasi['nama_belakang']); ?>" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="tempat_lahir">Tempat Lahir*</label>
                        <input type="text" id="tempat_lahir" name="tempat_lahir" 
                               value="<?php echo htmlspecialchars($dataRegistrasi['tempat_lahir']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="tgl_lahir">Tanggal Lahir*</label>
                        <input type="date" id="tgl_lahir" name="tgl_lahir" 
                               value="<?php echo htmlspecialchars($dataRegistrasi['tgl_lahir']); ?>" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="jenis_kelamin">Jenis Kelamin*</label>
                        <select id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="Laki-laki" <?php echo ($dataRegistrasi['jenis_kelamin'] == 'Laki-laki') ? 'selected' : ''; ?>>Laki-laki</option>
                            <option value="Perempuan" <?php echo ($dataRegistrasi['jenis_kelamin'] == 'Perempuan') ? 'selected' : ''; ?>>Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="nisn">NISN*</label>
                        <input type="text" id="nisn" name="nisn" 
                               value="<?php echo htmlspecialchars($dataRegistrasi['NISN']); ?>" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="agama">Agama*</label>
                        <select id="agama" name="agama" required>
                            <option value="">-- Pilih Agama --</option>
                            <option value="Islam" <?php echo ($dataRegistrasi['agama'] == 'Islam') ? 'selected' : ''; ?>>Islam</option>
                            <option value="Kristen" <?php echo ($dataRegistrasi['agama'] == 'Kristen') ? 'selected' : ''; ?>>Kristen</option>
                            <option value="Katolik" <?php echo ($dataRegistrasi['agama'] == 'Katolik') ? 'selected' : ''; ?>>Katolik</option>
                            <option value="Hindu" <?php echo ($dataRegistrasi['agama'] == 'Hindu') ? 'selected' : ''; ?>>Hindu</option>
                            <option value="Buddha" <?php echo ($dataRegistrasi['agama'] == 'Buddha') ? 'selected' : ''; ?>>Buddha</option>
                            <option value="Konghucu" <?php echo ($dataRegistrasi['agama'] == 'Konghucu') ? 'selected' : ''; ?>>Konghucu</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="sekolah_asal">Sekolah Asal*</label>
                        <input type="text" id="sekolah_asal" name="sekolah_asal" 
                               value="<?php echo htmlspecialchars($dataRegistrasi['sekolah_asal']); ?>" required>
                    </div>
                </div>
                
                <div class="form-row full">
                    <div class="form-group">
                        <label for="alamat">Alamat*</label>
                        <textarea id="alamat" name="alamat" required><?php echo htmlspecialchars($dataRegistrasi['alamat']); ?></textarea>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="telpon">Nomor Telepon*</label>
                        <input type="tel" id="telpon" name="telpon" 
                               value="<?php echo htmlspecialchars($dataRegistrasi['telpon']); ?>" required>
                    </div>
                </div>
            </div>
            
            <!-- Data Orang Tua -->
            <div class="form-section">
                <h3>Data Orang Tua</h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="nama_ayah">Nama Ayah*</label>
                        <input type="text" id="nama_ayah" name="nama_ayah" 
                               value="<?php echo htmlspecialchars($dataRegistrasi['Nama_Ayah'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="pekerjaan_ayah">Pekerjaan Ayah*</label>
                        <input type="text" id="pekerjaan_ayah" name="pekerjaan_ayah" 
                               value="<?php echo htmlspecialchars($dataRegistrasi['Pekerjaan_ayah'] ?? ''); ?>" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="nama_ibu">Nama Ibu*</label>
                        <input type="text" id="nama_ibu" name="nama_ibu" 
                               value="<?php echo htmlspecialchars($dataRegistrasi['nama_ibu'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="pekerjaan_ibu">Pekerjaan Ibu*</label>
                        <input type="text" id="pekerjaan_ibu" name="pekerjaan_ibu" 
                               value="<?php echo htmlspecialchars($dataRegistrasi['pekerjaan_ibu'] ?? ''); ?>" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="penghasilan_ibu">Penghasilan Ibu*</label>
                        <select id="penghasilan_ibu" name="penghasilan_ibu" required>
                            <option value="">-- Pilih Penghasilan --</option>
                            <option value="Kurang dari 500.000" <?php echo ($dataRegistrasi['penghasilan_ibu'] == 'Kurang dari 500.000') ? 'selected' : ''; ?>>Kurang dari 500.000</option>
                            <option value="500.000 - 1.000.000" <?php echo ($dataRegistrasi['penghasilan_ibu'] == '500.000 - 1.000.000') ? 'selected' : ''; ?>>500.000 - 1.000.000</option>
                            <option value="1.000.000 - 2.000.000" <?php echo ($dataRegistrasi['penghasilan_ibu'] == '1.000.000 - 2.000.000') ? 'selected' : ''; ?>>1.000.000 - 2.000.000</option>
                            <option value="2.000.000 - 3.000.000" <?php echo ($dataRegistrasi['penghasilan_ibu'] == '2.000.000 - 3.000.000') ? 'selected' : ''; ?>>2.000.000 - 3.000.000</option>
                            <option value="Lebih dari 3.000.000" <?php echo ($dataRegistrasi['penghasilan_ibu'] == 'Lebih dari 3.000.000') ? 'selected' : ''; ?>>Lebih dari 3.000.000</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <!-- Tombol -->
            <div class="button-group">
                <button type="submit" class="btn-submit">Simpan Perubahan</button>
                <button type="reset" class="btn-reset">Reset</button>
                <a href="pelamar/index.php" class="btn btn-back">Kembali</a>
            </div>
        </form>

        <form method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data registrasi ini?');" style="margin-top: 20px; text-align: center;">
            <button type="submit" name="hapus_registrasi" class="btn-delete">Hapus Data Registrasi</button>
        </form>
    </div>
</body>
</html>
