<!-- <?php
// function hello (){
//     // kode yang di jalan kan pada saat fungsi di panggil
//     echo "Hello, ini adalah fungsi....... <br>";
// }
// $hit = 0;
// while($shit < 10){
//     hello();
//     $shit++;
// }
// echo "<h2>parameter  Function</h2>";
// function sapa ($nama, $alamat){
//     echo "hai.... nama saya ". $nama. "saya berasal dari". $alamat. "<br>";
// }

// sapa ("maulidi","selong");
// sapa ("ali", "pancor");
?> -->

<?php
// hubungan php dengan database
require "koneksi.php";

function buatAkun($data){
    global $koneksi;
    $username=
    strtolower(mysqli_real_escape_string($koneksi,$data['username']));
    $password= mysqli_real_escape_string($koneksi,$data['password']);
    $email=
    strtolower(mysqli_real_escape_string($koneksi,$data['email']));
    $peran="pelamar";

    // cek apakah username sudah terdaftar atau tidak 
    $queryCekUser= "SELECT username FROM tbl_user WHERE username='$username'";
    $cekUser= mysqli_query($koneksi,$queryCekUser);
    
    if(mysqli_num_rows($cekUser)!=0){
        return-1;
    }else{
        // engkripsi pasword
        $password = password_hash($password,PASSWORD_DEFAULT);
        // Kirim ke database
        $queryBuatAkun="INSERT INTO tbl_user
        (username,password,email,peran)
        
        VALUES('$username','$password','$email','$peran')";
        mysqli_query($koneksi,$queryBuatAkun);
        $hasil=mysqli_affected_rows($koneksi);

        if($hasil>0){
            return 1;
        }
    }
}

//fungsi login
function login($akun){
    global $koneksi;
    $username = mysqli_real_escape_string($koneksi, $akun['username']);
    $password = mysqli_real_escape_string($koneksi, $akun['password']);

    //cek username 
    $cekLoginUser = "SELECT username, password, peran FROM tbl_user WHERE username = '$username'";
    $hasilCekLoginUser = mysqli_query($koneksi, $cekLoginUser);

    if(mysqli_num_rows($hasilCekLoginUser) != 1){ 
        return -1; //usernamenya salah
    }else{
        //cek password
        $cekPassword = mysqli_fetch_assoc($hasilCekLoginUser);  
        if(password_verify($password, $cekPassword['password'])){
            if($cekPassword['peran'] == 'pelamar'){
                return 1;
            }else{
                return 2;
            }
        }else{
            return 0; //username benar, password salah
        }
    }
}

//fungsi cek registasi 
function cekRegistrasi($username){
    global $koneksi;
    $username = $username;
    //cek username sudah isi form atau tidak
    $queryCekRegistrasi = "SELECT username FROM tbl_registrasi WHERE username = '$username'";
    $hasilCekRegistrasi = mysqli_query($koneksi, $queryCekRegistrasi);

    if(mysqli_num_rows($hasilCekRegistrasi) != 0){
        return 1;
    }else{
        return 0;
    }

}
?>


