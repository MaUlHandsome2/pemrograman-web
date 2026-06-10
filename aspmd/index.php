<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Penerimaan Siswa Baru</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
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
      </ul>
    </div>
  </div>
</nav>
 </div>
 
 <!-- NAVBAR END -->
<p>Silahkan masukan username jika anda sudah memiliki akun <br> dan harap buat akun jika anda belum memiliki akun</p>

 <div>
  <table>
  <form action="" method="POST">
     <tr>
    <td> <label for="username">Masukan Nama Anda</label></td> <br>
    <td><input type="text" id="username" name="username"> </td>
  </tr>
  <tr>
    <td><label for="pasword">Masukan kata sandi</label></td> 
    <td><input type="pasword" id="pasword" name="pasword"></td>
  </tr>
  <tr>
    <td><label for="email">Masukan Email Anda</label></td>
    <td> <input type="email" id="email" name="email"></td>
  </tr>
  <tr>
    <td>
    <input type="Submit" value="Buat Akun" name="buatakun">
    </td>
  </tr>
</table> 
  </form>
 </div>

 <!-- Script Php nyimpan ke data base -->
  <?php
  //lakukan koneksi ke database
  require "koneksi.php";
  if(isset($_POST['buatakun'])){
    $username = $_POST["username"];
    $pasword = $_POST["pasword"];
    var_dump ($_POST);

    $cek_user = "SELECT * FROM tbl_user WHERE username = '$username'";
    $query_Cekuser = mysqli_query($koneksi, $cek_user);
    $hasil_Cek_User = mysqli_num_rows($query_Cekuser);
// cek apakah user ada atau tidak
    if($hasil_Cek_User===1){
      $cekpas = mysqli_fetch_assoc($query_Cekuser);
      if(password_verify($pasword, $cekpas["pasword"])){
        header("location: index.php");
      }
    }
    $error = true;

    if(isset($error)){
      echo "<script>
        alert('Maaf.... username/password yang anda masukkan salah');
        </script>";
    }

    $username = strtolower(stripcslashes($_POST['username']));
    $pasword = mysqli_real_escape_string($koneksi,$_POST['pasword']);
    $email = $_POST['email'];
    
  }
  ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>