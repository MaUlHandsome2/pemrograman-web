<?php 
//set session
session_start();

if(!isset($_SESSION['login'])){
    header("location: ../login.php");
}else if($_SESSION['login'] && $_SESSION['peran'] != 'panitia'){
    echo "<script>
        alert('Anda tidak diijinkan mengakses halaman ini');
        document.location.href = '../pelamar/index.php';
        </script>";
    }
        
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Panitia</title>
</head>
<body>
    <h1>Dashboard Panitia</h1>
    <div>
        <ul>
            <li><a href="index.php">Beranda</a></li>
            <li><a href="verifikasi.php">Verifikasi</a></li>
            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </div>
</body>
</html>