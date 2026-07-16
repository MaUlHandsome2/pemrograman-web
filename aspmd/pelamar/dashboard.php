<?php
session_start();
require "../function.php";

// Cek apakah user sudah login sebagai pelamar
if (!isset($_SESSION['username']) || $_SESSION['peran'] != 'pelamar') {
    header("Location: ../login.php");
    exit;
}

$username = $_SESSION['username'];
$dataRegistrasi = ambilDataRegistrasi($username);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelamar - SPMB</title>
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
        
        .navbar {
            background: white;
            padding: 15px 30px;
            margin-bottom: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .navbar h2 {
            color: #667eea;
            font-size: 24px;
        }
        
        .navbar a {
            color: white;
            background: #667eea;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s;
        }
        
        .navbar a:hover {
            background: #5568d3;
        }
        
        .container {
            max-width: 900px;
            margin: 0 auto;
        }
        
        .welcome-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            margin-bottom: 30px;
            text-align: center;
        }
        
        .welcome-card h1 {
            color: #333;
            margin-bottom: 10px;
        }
        
        .welcome-card p {
            color: #666;
            font-size: 16px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .info-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }
        
        .info-card h3 {
            color: #667eea;
            margin-bottom: 20px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        
        .info-item {
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .info-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .info-label {
            color: #666;
            font-weight: 500;
            font-size: 13px;
            text-transform: uppercase;
        }
        
        .info-value {
            color: #333;
            font-size: 16px;
            margin-top: 5px;
            font-weight: 600;
        }
        
        .actions {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }
        
        .actions h3 {
            color: #333;
            margin-bottom: 20px;
        }
        
        .button-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .btn {
            padding: 15px 20px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            display: block;
            text-align: center;
            transition: all 0.3s;
            font-weight: 600;
        }
        
        .btn-edit {
            background: #28a745;
            color: white;
        }
        
        .btn-edit:hover {
            background: #218838;
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
        }
        
        .btn-logout {
            background: #dc3545;
            color: white;
        }
        
        .btn-logout:hover {
            background: #c82333;
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
        }
        
        .btn:disabled {
            background: #ccc;
            cursor: not-allowed;
            opacity: 0.6;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 10px;
        }
        
        .status-registered {
            background: #d4edda;
            color: #155724;
        }
        
        .status-not-registered {
            background: #f8d7da;
            color: #721c24;
        }
        
        .no-data {
            text-align: center;
            padding: 40px 20px;
            color: #666;
        }
        
        @media (max-width: 768px) {
            .info-grid,
            .button-group {
                grid-template-columns: 1fr;
            }
            
            .navbar {
                flex-direction: column;
                gap: 15px;
            }
            
            .navbar h2 {
                order: 2;
            }
            
            .navbar a {
                order: 1;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>SPMB System</h2>
        <a href="../logout.php">Logout</a>
    </div>
    
    <div class="container">
        <div class="welcome-card">
            <h1>Selamat Datang, <?php echo htmlspecialchars($username); ?>!</h1>
            <p>Dashboard Pelamar - Sistem Penerimaan Mahasiswa Baru</p>
        </div>
        
        <?php if ($dataRegistrasi): ?>
            <div class="info-grid">
                <!-- Info Pribadi -->
                <div class="info-card">
                    <h3>Informasi Pribadi</h3>
                    <div class="info-item">
                        <div class="info-label">Nama Lengkap</div>
                        <div class="info-value">
                            <?php echo htmlspecialchars($dataRegistrasi['nama_depan'] . ' ' . $dataRegistrasi['nama_belakang']); ?>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Tempat, Tanggal Lahir</div>
                        <div class="info-value">
                            <?php echo htmlspecialchars($dataRegistrasi['tempat_lahir'] . ', ' . date('d-m-Y', strtotime($dataRegistrasi['tgl_lahir']))); ?>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Jenis Kelamin</div>
                        <div class="info-value">
                            <?php echo htmlspecialchars($dataRegistrasi['jenis_kelamin']); ?>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">NISN</div>
                        <div class="info-value">
                            <?php echo htmlspecialchars($dataRegistrasi['NISN']); ?>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Agama</div>
                        <div class="info-value">
                            <?php echo htmlspecialchars($dataRegistrasi['agama']); ?>
                        </div>
                    </div>
                </div>
                
                <!-- Info Sekolah & Kontak -->
                <div class="info-card">
                    <h3>Sekolah & Kontak</h3>
                    <div class="info-item">
                        <div class="info-label">Sekolah Asal</div>
                        <div class="info-value">
                            <?php echo htmlspecialchars($dataRegistrasi['sekolah_asal']); ?>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Alamat</div>
                        <div class="info-value">
                            <?php echo htmlspecialchars($dataRegistrasi['alamat']); ?>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Nomor Telepon</div>
                        <div class="info-value">
                            <?php echo htmlspecialchars($dataRegistrasi['telpon']); ?>
                        </div>
                    </div>
                    <div>
                        <span class="status-badge status-registered">✓ Registrasi Lengkap</span>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="info-card no-data">
                <p>Anda belum melengkapi data registrasi.</p>
                <p>Silahkan isi formulir registrasi terlebih dahulu.</p>
            </div>
        <?php endif; ?>
        
        <div class="actions">
            <h3>Aksi</h3>
            <div class="button-group">
                <?php if ($dataRegistrasi): ?>
                    <a href="../edit_registrasi.php" class="btn btn-edit">Edit Data Registrasi</a>
                    <a href="../logout.php" class="btn btn-logout">Logout</a>
                <?php else: ?>
                    <a href="../registrasi.php" class="btn btn-edit">Lengkapi Registrasi</a>
                    <a href="../logout.php" class="btn btn-logout">Logout</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
