<?php
require "koneksi.php";

if(isset($_POST['buatakun'])){

    $username = strtolower(trim($_POST['username']));
    $password = $_POST['password'];
    $email = $_POST['email'];

    // Cek apakah username sudah digunakan
    $cekuser = mysqli_query(
        $koneksi,
        "SELECT * FROM tbl_user WHERE username='$username'"
    );

    if(mysqli_num_rows($cekuser) > 0){

        echo "
        <script>
            alert('Username sudah digunakan!');
        </script>
        ";

    } else {

        // Enkripsi password
        $pasword = password_hash(
            $pasword,
            PASSWORD_DEFAULT
        );

        // Simpan ke database
        $query = "
        INSERT INTO tbl_user
        (username,pasword,email)
        VALUES
        (
            '$username',
            '$pasword',
            '$email'
        )
        ";

        if(mysqli_query($koneksi,$query)){

            echo "
            <script>
                alert('Akun berhasil dibuat');
                window.location='index.php';
            </script>
            ";

        }else{

            echo "
            <script>
                alert('Gagal membuat akun');
            </script>
            ";

        }

    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembuatan Akun</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container">
        <a class="navbar-brand" href="#">
            SPMB
        </a>

        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" href="index.php">
                    Login
                </a>
            </li>
        </ul>
    </div>
</nav>

<!-- FORM BUAT AKUN -->
<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow">

                <div class="card-header text-center">
                    <h3>Buat Akun Baru</h3>
                </div>

                <div class="card-body">

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">
                                Username
                            </label>

                            <input
                                type="text"
                                name="username"
                                class="form-control"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Password
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                required>
                        </div>

                        <button
                            type="submit"
                            name="buatakun"
                            class="btn btn-primary w-100">

                            Buat Akun

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>