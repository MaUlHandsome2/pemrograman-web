<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Penerimaan Siswa Baru</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:Arial, Helvetica, sans-serif;
}

.navbar{
    transition:.3s;
}

.nav-link{
    margin-left:15px;
    font-weight:500;
}

.nav-link:hover{
    color:#ffc107 !important;
}

.hero{

    height:100vh;

    background:
    linear-gradient(rgba(0,0,0,.55),rgba(0,0,0,.55)),
    url("https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1600&q=80");

    background-size:cover;
    background-position:center;

    display:flex;
    justify-content:center;
    align-items:center;

    text-align:center;

    color:white;

}

.hero-content{

    z-index:2;

}

.hero h1{

    font-size:60px;

    font-weight:bold;

    margin-bottom:20px;

}

.hero p{

    font-size:22px;

    margin-bottom:35px;

}

.btn{

    padding:12px 35px;

    border-radius:50px;

}

.btn-warning{

    font-weight:bold;

}

</style>



</head>
<body>

<!-- NAVBAR START -->
 <div>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="buat_akun.php">Buat akun</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="login.php">Login</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
 </div>
 
 <!-- NAVBAR END -->
<<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark shadow fixed-top" style="background:#0d1b2a;">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">ASPMB</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
      data-bs-target="#navbarSupportedContent">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">

      <ul class="navbar-nav ms-auto">

        <li class="nav-item">
          <a class="nav-link active" href="#">Beranda</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="buat_akun.php">Buat Akun</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="login.php">Login</a>
        </li>

      </ul>

    </div>
  </div>
</nav>

<!-- Hero -->
<section class="hero">
    <div class="overlay"></div>

    <div class="container hero-content">

        <h1>Sistem Penerimaan Siswa Baru</h1>

        <p>
            Pendaftaran online yang cepat, mudah, dan terpercaya.
        </p>

        <a href="buat_akun.php" class="btn btn-warning btn-lg me-3">
            Daftar Sekarang
        </a>

        <a href="login.php" class="btn btn-outline-light btn-lg">
            Login
        </a>

    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

 <!-- Script Php nyimpan ke data base -->
  <?php
  //lakukan koneksi ke database
  require "koneksi.php";
  if(isset($_POST['buatakun'])){
    $username = $_POST["username"];
    $password = $_POST["password"];
    var_dump ($_POST);

    $cek_user = "SELECT * FROM tbl_user WHERE username = '$username'";
    $query_Cekuser = mysqli_query($koneksi, $cek_user);
    $hasil_Cek_User = mysqli_num_rows($query_Cekuser);
// cek apakah user ada atau tidak
    if($hasil_Cek_User===1){
      $cekpas = mysqli_fetch_assoc($query_Cekuser);
      if(password_verify($password, $cekpas["pasword"])){
        header("location: index.php");
      }
    }
    $error = true;

    if(isset($error)){
      echo "<script>
        alert('Maaf.... username/password yang anda masukkan salah');
        </script>";
    }
  }
  ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>