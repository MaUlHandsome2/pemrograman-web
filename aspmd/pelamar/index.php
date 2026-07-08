<?php 
//set session
session_start();

if(!isset($_SESSION['login'])){
    header("location: ../login.php");
}else if($_SESSION['login'] && $_SESSION['peran'] != 'pelamar'){
    echo "<script>
        alert('Anda tidak diijinkan mengakses halaman ini');
        document.location.href = '../panitia/index.php';
        </script>";
    }

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelamar</title>
</head>
<body>
    <h1>Dashboard Pelamar</h1>
    <?php 
    echo "Selamat Datang <strong>" . $_SESSION['username'] . "</strong>";
    ?>
    <div>
        <ul>
            <li><a href="index.php">Beranda</a></li>
            <li><a href="registrasi.php">Registrasi</a></li>
            <li><a href="dokumen.php">Dokumen</a></li>
            <li><a href="kelulusan.php">Kelulusan</a></li>
            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </div>
</body>
</html>