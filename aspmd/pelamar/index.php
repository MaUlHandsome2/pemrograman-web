<?php
//set session
session_start();

if(!isset($_SESSION['login'])){
    header("location: ../login.php");
}else if($_SESSION['login'] && $_SESSION['peran'] != 'pelamar'){
    echo "<script>
        alert('Anda tidak diijinkan mengakses halaman ini');
        document.location.href='../panitia/index.php';
    </script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelamar</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f7fb;
            display: flex;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #1e293b;
            color: white;
            padding: 25px;
        }

        .logo h2 {
            font-size: 24px;
        }

        .logo span {
            color: #cbd5e1;
        }

        .sidebar ul {
            list-style: none;
            margin-top: 40px;
        }

        .sidebar ul li {
            margin-bottom: 10px;
        }

        .sidebar ul li a {
            display: block;
            padding: 14px;
            border-radius: 10px;
            text-decoration: none;
            color: white;
            transition: 0.3s;
        }

        .sidebar ul li a:hover,
        .sidebar ul li.active a {
            background: #3b82f6;
        }

        .main {
            flex: 1;
            padding: 30px;
        }

        .navbar {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .user {
            font-size: 15px;
        }

        .welcome {
            margin-top: 30px;
            background: linear-gradient(135deg, #2563eb, #60a5fa);
            color: white;
            padding: 35px;
            border-radius: 20px;
        }

        .welcome h1 {
            font-size: 32px;
            margin-bottom: 15px;
        }

        .welcome p {
            margin-top: 10px;
            line-height: 1.8;
        }

        .cards {
            margin-top: 30px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .card-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .icon {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .card h3 {
            font-size: 20px;
            color: #1e293b;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .card p {
            color: #64748b;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                min-height: auto;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .navbar {
                flex-direction: column;
                gap: 15px;
            }
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <div class="logo">
            <h2>SIS SEKOLAH</h2>
            <span>Pelamar</span>
        </div>

        <ul>
            <li class="active"><a href="index.php">🏠 Beranda</a></li>
            <li><a href="registrasi.php">📝 Registrasi</a></li>
            <li><a href="dokumen.php">📁 Dokumen</a></li>
            <li><a href="kelulusan.php">🎓 Kelulusan</a></li>
            <li><a href="../logout.php">🚪 Logout</a></li>
        </ul>
    </div>

    <div class="main">
        <div class="navbar">
            <h2>Dashboard Pelamar</h2>
            <div class="user">
                Halo,
                <strong><?php echo $_SESSION['username']; ?></strong>
            </div>
        </div>

        <div class="welcome">
            <h1>Selamat Datang 👋</h1>
            <p>
                Selamat datang di Sistem Informasi Penerimaan Peserta Didik Baru.
                Silakan lengkapi data registrasi, unggah dokumen persyaratan,
                dan pantau hasil seleksi melalui dashboard ini.
            </p>
        </div>

        <div class="cards">
            <a href="registrasi.php" class="card-link">
                <div class="card">
                    <div class="icon">📝</div>
                    <h3>Registrasi</h3>
                    <p>Lengkapi formulir pendaftaran.</p>
                </div>
            </a>

            <a href="dokumen.php" class="card-link">
                <div class="card">
                    <div class="icon">📁</div>
                    <h3>Upload Dokumen</h3>
                    <p>Unggah semua dokumen persyaratan.</p>
                </div>
            </a>

            <a href="kelulusan.php" class="card-link">
                <div class="card">
                    <div class="icon">🎓</div>
                    <h3>Kelulusan</h3>
                    <p>Lihat status hasil seleksi.</p>
                </div>
            </a>
        </div>
    </div>
</body>
</html>
