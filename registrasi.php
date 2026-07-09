<?php
// Set session
session_start();
require "../function.php";

// Cek login
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

// Cek hak akses
if ($_SESSION['peran'] != 'pelamar') {
    echo "<script>
            alert('Anda tidak diijinkan mengakses halaman ini');
            document.location.href='../panitia/index.php';
          </script>";
    exit;
}

// Proses registrasi
if (isset($_POST['tbl_registrasi'])) {
    $hasil = registrasi($_POST);

    if ($hasil > 0) {
        echo "<script>
                alert('Registrasi berhasil');
                document.location.href='registrasi.php';
              </script>";
    } else {
        echo "<script>
                alert('Registrasi gagal');
              </script>";
    }
}

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Siswa Baru</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f7fb;
        }

        .card{
            border:none;
            border-radius:15px;
            box-shadow:0 10px 25px rgba(0,0,0,.1);
        }

        .navbar{
            box-shadow:0 3px 10px rgba(0,0,0,.2);
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">ASPMB</a>

        <ul class="navbar-nav ms-auto">

            <li class="nav-item">
                <a class="nav-link" href="index.php">Beranda</a>
            </li>

            <li class="nav-item">
                <a class="nav-link active" href="#">Registrasi</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="dokumen.php">Dokumen</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="kelulusan.php">Kelulusan</a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="../logout.php">Logout</a>
            </li>

        </ul>
    </div>
</nav>

<div class="container mt-5">

    <div class="card">

        <div class="card-header bg-primary text-white">
            <h3>Formulir Pendaftaran Siswa Baru</h3>
            <p class="mb-0">
                Selamat Datang
                <strong><?= $_SESSION['username']; ?></strong>
            </p>
        </div>

        <div class="card-body">

            <?php if (cekRegistrasi($username) == 0): ?>

            <form action="" method="POST">

                <input type="hidden" name="username" value="<?= $username; ?>">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Depan</label>
                        <input type="text" name="namaDepan" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Belakang</label>
                        <input type="text" name="namaBelakang" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tempat Lahir</label>
                        <input type="text" name="tempatLahir" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tglLahir" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label d-block">Jenis Kelamin</label>

                        <input type="radio" name="jenisKelamin" value="Laki-laki">
                        Laki-laki

                        <input type="radio" name="jenisKelamin" value="Perempuan" class="ms-3">
                        Perempuan
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">NISN</label>
                        <input type="text" name="nisn" maxlength="10" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Agama</label>

                        <select name="agama" class="form-select">
                            <option value="">Pilih Agama</option>
                            <option>Islam</option>
                            <option>Hindu</option>
                            <option>Protestan</option>
                            <option>Katholik</option>
                            <option>Budha</option>
                        </select>

                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Asal Sekolah</label>
                        <input type="text" name="sekolahAsal" class="form-control">
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" rows="4" class="form-control"></textarea>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Telepon / WA</label>
                        <input type="text" name="telpon" class="form-control">
                    </div>

                </div>

                <button class="btn btn-primary" name="tbl_registrasi">
                    Registrasi
                </button>

            </form>

            <?php else: ?>

                <div class="alert alert-success">
                    Anda sudah mengisi formulir pendaftaran.
                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>