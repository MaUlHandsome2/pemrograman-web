<?php
session_start();
require 'koneksi.php';

// Jika belum login, arahkan ke login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$message = '';

// Saat form dikirim untuk menambah pengalaman
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');
    $caption = trim($_POST['caption'] ?? '');

    $nama_file = '';

    // Kalau ada file yang diupload
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $folder = 'uploads/';

        // Pastikan folder uploads ada
        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $nama_file = time() . '_' . basename($_FILES['foto']['name']);
        $target = $folder . $nama_file;

        // Pindahkan file ke folder uploads
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $target)) {
            $message = 'Foto berhasil diupload';
        } else {
            $message = 'Gagal mengupload foto';
        }
    }

    // Simpan data ke database
    $stmt = $conn->prepare('INSERT INTO pengalaman (judul, keterangan, nama_file, caption) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('ssss', $judul, $keterangan, $nama_file, $caption);
    $stmt->execute();

    // Setelah berhasil, kembalikan ke halaman utama portfolio
    header('Location: index.php');
    exit;
}

// Ambil semua data pengalaman dari database
$result = $conn->query('SELECT * FROM pengalaman ORDER BY id DESC');
$pengalaman = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Halaman Admin</h2>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-body">
                <h4>Tambah Pengalaman</h4>
                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label>Judul</label>
                        <input type="text" name="judul" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="4" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Foto</label>
                        <input type="file" name="foto" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Caption Foto</label>
                        <input type="text" name="caption" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h4>Daftar Pengalaman</h4>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Keterangan</th>
                            <th>Foto</th>
                            <th>Caption</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pengalaman as $item): ?>
                            <tr>
                                <td><?= htmlspecialchars($item['judul']) ?></td>
                                <td><?= htmlspecialchars($item['keterangan']) ?></td>
                                <td>
                                    <?php if (!empty($item['nama_file'])): ?>
                                        <img src="uploads/<?= htmlspecialchars($item['nama_file']) ?>" alt="" style="width: 120px; height: auto;">
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($item['caption']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
