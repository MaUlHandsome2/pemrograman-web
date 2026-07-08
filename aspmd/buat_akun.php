<?php 
//panggil file fungsi.php
require "function.php";

if(isset($_POST['buatakun'])){


    if(buatAkun($_POST) > 0){
        echo "<script>
                alert('Berhasil!!! username didaftarkan')
                document.location.href='login.php';
            </script>";
    }else if(buatAkun($_POST) == -1){
        echo "<script>
                alert('Gagal!!! username sudah terdaftar')
            </script>";
    }else{
        echo "<script>
                alert('Pembuatan Akun Gagal')
            </script>";
    }

}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Penerimaan Siswa Baru</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<!-- css awal -->
<style>
body{
    background: linear-gradient(135deg,#0f172a,#1e3a8a);
    min-height:100vh;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.navbar{
    box-shadow:0 5px 15px rgba(0,0,0,.2);
}

.card-register{
    width:100%;
    max-width:480px;
    margin:70px auto;
    border:none;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 15px 35px rgba(0,0,0,.3);
}

.card-header{
    background:#0d6efd;
    color:white;
    text-align:center;
    padding:25px;
}

.card-body{
    padding:35px;
    background:white;
}

.form-control{
    height:48px;
    border-radius:10px;
}

.btn-register{
    width:100%;
    height:48px;
    border-radius:10px;
    font-weight:bold;
}

.logo{
    font-size:50px;
    margin-bottom:10px;
}

small{
    color:#6c757d;
}
</style>
<!-- css end -->



</head>
<body>
    <nav class="navbar navbar-expand-lg bg-primary" data-bs-theme="dark">
        <div class="container-fluid">
        <a class="navbar-brand" href="#">ASPMB</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
                <a class="nav-link" aria-current="page" href="index.php">Beranda</a>
            </li>
            <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="buat_akun.php">Buat Akun</a>
            </li>
                       
            
        </ul>
        
        </div>
    </div>
</nav>

<h2>Formulir Pembuatan Akun</h2>

<div class="container">

    <div class="card card-register">

        <div class="card-header">

            <div class="logo">
                🎓
            </div>

            <h3>ASPMB</h3>

            <p class="mb-0">
                Formulir Pembuatan Akun
            </p>

        </div>

        <div class="card-body">

            <form action="" method="POST">

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input
                        type="text"
                        class="form-control"
                        id="username"
                        name="username"
                        placeholder="Masukkan username">
                </div>

                <div class="mb-3">
                    <label class="form-label">Kata Sandi</label>
                    <input
                        type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        placeholder="Masukkan password">
                </div>

                <div class="mb-4">
                    <label class="form-label">Email</label>
                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        placeholder="Masukkan email">
                </div>

                <button
                    class="btn btn-primary btn-register"
                    name="buatakun">

                    Buat Akun

                </button>

            </form>

            <div class="text-center mt-4">

                <small>
                    Sudah mempunyai akun?
                </small>

                <br>

                <a href="login.php" class="text-decoration-none fw-bold">
                    Login di sini
                </a>

            </div>

        </div>

    </div>

</div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>