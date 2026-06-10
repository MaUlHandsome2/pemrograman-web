<?php
// Menyimpan server, username, pasword,dan Database pada variable.
$host ="localhost";
$username = "root";
$pasword = "";
$database ="db_spmb";

// Membuat konneksi ke taba base
$koneksi = mysqli_connect($host, $username, $pasword, $database);

// informasi terkait koneksi
If(!$koneksi){
    die("koneksi gagal : mysqli_connect_error()");
}

echo "p"
?>