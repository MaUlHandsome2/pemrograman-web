<?php
//setel session
session_start();
if(isset($_SESSION['login'])){
    if($_SESSION['peran'] == 'panitia'){
        header("location: panitia/index.php");
    }else{
        header("location: pelamar/index.php");
    }
}

?>
<?php 
    //apakah tombol login diklik atau tidak
    require "function.php";

    if(isset($_POST['login'])){
        if(login($_POST) == 1){
            $_SESSION['login'] = true;
            $_SESSION['username'] = $_POST['username'];
            $_SESSION['peran'] = 'pelamar';
            echo "<script>
                alert('Login Berhasil!!!');
                document.location.href='pelamar/index.php';
                </script>";
        }else if(login($_POST) == 2){
            $_SESSION['login'] = true;
            $_SESSION['username'] = $_POST['username'];
            $_SESSION['peran'] = 'panitia';
            echo "<script>
                alert('Login Berhasil!!!');
                document.location.href='panitia/index.php';
                </script>";
        }else if(login($_POST) == -1){
            echo "<script>
                alert('username tidak terdaftar');
                </script>";
        }else{
            echo "<script>
                alert('Password anda salah!!!');
                </script>";
        }
    }
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SISTEM ASPMB</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            background-color: #0a192f; /* Warna dasar Biru Navy Gelap */
            color: #e6f1ff; /* Warna teks utama agar kontras dan nyaman dibaca */
        }

        /* Mengubah background navbar menjadi navy yang sedikit lebih terang agar berdimensi */
        .navbar-custom {
            background-color: #172a45 !important;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        /* Memastikan warna link menu navbar terlihat jelas */
        .navbar-custom .nav-link {
            color: #ebedf4 !important;
            transition: color 0.3s ease;
        }
        
        .navbar-custom .nav-link:hover {
            color: #0e0e78 !important; 
        }
    </style>
</head>
<body>
    
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
    <div class="container">

        <a class="navbar-brand fw-bold text-white" href="#">
            ASPMB
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse"
             id="navbarNav">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="index.php">
                        HOME
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="buatakun.php">
                        REGISTRASI
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="login.php">
                        LOGIN
                    </a>
                </li>

            </ul>

        </div>

    </div>
</nav>
<div class="container" style="display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 80vh; font-family: Arial, sans-serif;">
    <h2>LOGIN</h2>
    <p>silahkan masukkan username dan password!</p>

    <form action="" method="POST" style="display: flex; flex-direction: column; width: 100%; max-width: 400px; gap: 10px;">
        
        <label for="username">Username:</label>
        <input type="text" name="username" id="username" style="padding: 10px; border-radius: 5px; border: 1px solid #ccc;">

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" style="padding: 10px; border-radius: 5px; border: 1px solid #ccc;">

        <input type="submit" name="login" value="Login" style="margin-top: 15px; padding: 10px; background-color: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer;">
    </form>
</div>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>