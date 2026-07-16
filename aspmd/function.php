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

function registrasi($data)
{
    global $koneksi;

    // Data siswa

    $username       = mysqli_real_escape_string($koneksi, $data['username']);
    $nama_depan     = mysqli_real_escape_string($koneksi, $data['namaDepan']);
    $nama_belakang  = mysqli_real_escape_string($koneksi, $data['namaBelakang']);
    $tempat_lahir   = mysqli_real_escape_string($koneksi, $data['tempatLahir']);
    $tgl_lahir      = mysqli_real_escape_string($koneksi, $data['tglLahir']);
    $jenis_kelamin  = mysqli_real_escape_string($koneksi, $data['jenisKelamin']);
    $nisn           = mysqli_real_escape_string($koneksi, $data['nisn']);
    $agama          = mysqli_real_escape_string($koneksi, $data['agama']);
    $sekolah_asal   = mysqli_real_escape_string($koneksi, $data['sekolahAsal']);
    $alamat         = mysqli_real_escape_string($koneksi, $data['alamat']);
    $telpon         = mysqli_real_escape_string($koneksi, $data['telpon']);

    // Data orang tua

    $nama_ayah       = mysqli_real_escape_string($koneksi, $data['namaAyah']);
    $pekerjaan_ayah  = mysqli_real_escape_string($koneksi, $data['pekerjaanAyah']);
    $nama_ibu        = mysqli_real_escape_string($koneksi, $data['namaIbu']);
    $pekerjaan_ibu   = mysqli_real_escape_string($koneksi, $data['pekerjaanIbu']);
    $penghasilan_ibu = mysqli_real_escape_string($koneksi, $data['penghasilanIbu']);

    // Cek apakah sudah registrasi

    $cek = mysqli_query(
        $koneksi,
        "SELECT username FROM tbl_registrasi WHERE username='$username'"
    );

    if (mysqli_num_rows($cek) > 0) {
        return -1;
    }

    // Simpan data siswa

    $query = "INSERT INTO tbl_registrasi
    (
        username,
        nama_depan,
        nama_belakang,
        tempat_lahir,
        tgl_lahir,
        jenis_kelamin,
        NISN,
        agama,
        sekolah_asal,
        alamat,
        telpon
    )
    VALUES
    (
        '$username',
        '$nama_depan',
        '$nama_belakang',
        '$tempat_lahir',
        '$tgl_lahir',
        '$jenis_kelamin',
        '$nisn',
        '$agama',
        '$sekolah_asal',
        '$alamat',
        '$telpon'
    )";

    mysqli_query($koneksi, $query);

    // Ambil id registrasi

    $id_registrasi = mysqli_insert_id($koneksi);

    // Simpan data orang tua

    $queryOrangtua = "INSERT INTO tbl_orangtua
    (
        id_registrasi,
        Nama_Ayah,
        Pekerjaan_ayah,
        nama_ibu,
        pekerjaan_ibu,
        penghasilan_ibu
    )
    VALUES
    (
        '$id_registrasi',
        '$nama_ayah',
        '$pekerjaan_ayah',
        '$nama_ibu',
        '$pekerjaan_ibu',
        '$penghasilan_ibu'
    )";

    mysqli_query($koneksi, $queryOrangtua);

    return mysqli_affected_rows($koneksi);
}

if (mysqli_affected_rows($koneksi) > 0) {
    return 1;
} else {
    return 0;
}





// edit registrasi
// Fungsi untuk mendapatkan data registrasi
function ambilDataRegistrasi($username) {
    global $koneksi;
    
    $username = mysqli_real_escape_string($koneksi, $username);
    
    // Cek apakah kolom id_registrasi ada di tbl_registrasi
    $queryCekKolom = "SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS 
                      WHERE TABLE_NAME = 'tbl_registrasi' AND COLUMN_NAME = 'id_registrasi' 
                      AND TABLE_SCHEMA = DATABASE()";
    $hasilCekKolom = @mysqli_query($koneksi, $queryCekKolom);
    
    $kolom_ada = false;
    if ($hasilCekKolom && mysqli_num_rows($hasilCekKolom) > 0) {
        $kolom_ada = true;
    }
    
    // Jika kolom ada, gunakan JOIN
    if ($kolom_ada) {
        $query = "SELECT r.*, o.* FROM tbl_registrasi r 
                  LEFT JOIN tbl_orangtua o ON r.id_registrasi = o.id_registrasi
                  WHERE r.username = '$username'";
        $hasil = @mysqli_query($koneksi, $query);
        
        if ($hasil && mysqli_num_rows($hasil) > 0) {
            return mysqli_fetch_assoc($hasil);
        }
    }
    
    // Jika kolom tidak ada atau query gagal, ambil dari tbl_registrasi saja
    $query = "SELECT * FROM tbl_registrasi WHERE username = '$username'";
    $hasil = @mysqli_query($koneksi, $query);
    
    if (!$hasil) {
        return null;
    }
    
    if (mysqli_num_rows($hasil) > 0) {
        $data = mysqli_fetch_assoc($hasil);
        
        // Cek apakah ada data orang tua
        if ($kolom_ada && isset($data['id_registrasi'])) {
            $id_registrasi = $data['id_registrasi'];
            $queryOT = "SELECT * FROM tbl_orangtua WHERE id_registrasi = '$id_registrasi' LIMIT 1";
            $hasilOT = @mysqli_query($koneksi, $queryOT);
            
            if ($hasilOT && mysqli_num_rows($hasilOT) > 0) {
                $dataOT = mysqli_fetch_assoc($hasilOT);
                // Merge data
                $data = array_merge($data, $dataOT);
            }
        }
        
        return $data;
    } else {
        return null;
    }
}

// Fungsi untuk menghapus registrasi
function hapusRegistrasi($username) {
    global $koneksi;

    $username = mysqli_real_escape_string($koneksi, $username);

    $cekData = mysqli_query($koneksi, "SELECT username FROM tbl_registrasi WHERE username = '$username' LIMIT 1");
    if (!$cekData || mysqli_num_rows($cekData) === 0) {
        return 0;
    }

    mysqli_begin_transaction($koneksi);

    try {
        $queryGetId = "SELECT id_regist FROM tbl_registrasi WHERE username = '$username' LIMIT 1";
        $resultId = mysqli_query($koneksi, $queryGetId);

        if ($resultId && mysqli_num_rows($resultId) > 0) {
            $rowId = mysqli_fetch_assoc($resultId);
            $id_registrasi = $rowId['id_regist'] ?? null;

            if ($id_registrasi !== null && $id_registrasi !== '') {
                $hapusOrangtua = mysqli_query($koneksi, "DELETE FROM tbl_orangtua WHERE id_registrasi = '$id_registrasi'");
                if (!$hapusOrangtua) {
                    throw new Exception('Gagal menghapus data orang tua');
                }
            }
        }

        $hapusRegistrasi = mysqli_query($koneksi, "DELETE FROM tbl_registrasi WHERE username = '$username'");
        if (!$hapusRegistrasi) {
            throw new Exception('berhasil menghapus data registrasi');
        }

        mysqli_commit($koneksi);
        return mysqli_affected_rows($koneksi);
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        return 0;
    }
}

// Fungsi untuk mengedit registrasi
function editRegistrasi($data) {
    global $koneksi;
    
    $username = mysqli_real_escape_string($koneksi, $data['username']);
    
    // Data siswa
    $nama_depan     = mysqli_real_escape_string($koneksi, $data['namaDepan']);
    $nama_belakang  = mysqli_real_escape_string($koneksi, $data['namaBelakang']);
    $tempat_lahir   = mysqli_real_escape_string($koneksi, $data['tempatLahir']);
    $tgl_lahir      = mysqli_real_escape_string($koneksi, $data['tglLahir']);
    $jenis_kelamin  = mysqli_real_escape_string($koneksi, $data['jenisKelamin']);
    $nisn           = mysqli_real_escape_string($koneksi, $data['nisn']);
    $agama          = mysqli_real_escape_string($koneksi, $data['agama']);
    $sekolah_asal   = mysqli_real_escape_string($koneksi, $data['sekolahAsal']);
    $alamat         = mysqli_real_escape_string($koneksi, $data['alamat']);
    $telpon         = mysqli_real_escape_string($koneksi, $data['telpon']);
    
    // Data orang tua
    $nama_ayah       = mysqli_real_escape_string($koneksi, $data['namaAyah'] ?? '');
    $pekerjaan_ayah  = mysqli_real_escape_string($koneksi, $data['pekerjaanAyah'] ?? '');
    $nama_ibu        = mysqli_real_escape_string($koneksi, $data['namaIbu'] ?? '');
    $pekerjaan_ibu   = mysqli_real_escape_string($koneksi, $data['pekerjaanIbu'] ?? '');
    $penghasilan_ibu = mysqli_real_escape_string($koneksi, $data['penghasilanIbu'] ?? '');
    
    // Update data siswa
    $queryUpdate = "UPDATE tbl_registrasi SET
                    nama_depan = '$nama_depan',
                    nama_belakang = '$nama_belakang',
                    tempat_lahir = '$tempat_lahir',
                    tgl_lahir = '$tgl_lahir',
                    jenis_kelamin = '$jenis_kelamin',
                    NISN = '$nisn',
                    agama = '$agama',
                    sekolah_asal = '$sekolah_asal',
                    alamat = '$alamat',
                    telpon = '$telpon'
                    WHERE username = '$username'";
    
    $hasil = mysqli_query($koneksi, $queryUpdate);
    
    if (!$hasil) {
        return -1; // Error saat update data siswa
    }
    
    // Cek apakah tabel tbl_orangtua ada dan bisa digunakan
    $queryCekTable = "SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS 
                      WHERE TABLE_NAME = 'tbl_orangtua' AND TABLE_SCHEMA = DATABASE()
                      LIMIT 1";
    $hasilCekTable = mysqli_query($koneksi, $queryCekTable);
    
    // Jika tabel orangtua ada, lakukan update
    if (mysqli_num_rows($hasilCekTable) > 0) {
        // Cek apakah ada kolom id_registrasi
        $queryCekKolom = "SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS 
                          WHERE TABLE_NAME = 'tbl_registrasi' AND COLUMN_NAME = 'id_registrasi' 
                          AND TABLE_SCHEMA = DATABASE()";
        $hasilCekKolom = mysqli_query($koneksi, $queryCekKolom);
        
        if (mysqli_num_rows($hasilCekKolom) > 0) {
            // Ambil id_registrasi
            $queryGetId = "SELECT id_registrasi FROM tbl_registrasi WHERE username = '$username'";
            $resultId = mysqli_query($koneksi, $queryGetId);
            $rowId = mysqli_fetch_assoc($resultId);
            $id_registrasi = $rowId['id_registrasi'] ?? null;
            
            if ($id_registrasi) {
                // Cek apakah data orang tua sudah ada
                $queryCekOrangtua = "SELECT id_orangtua FROM tbl_orangtua WHERE id_registrasi = '$id_registrasi'";
                $hasilCekOrangtua = mysqli_query($koneksi, $queryCekOrangtua);
                
                if (mysqli_num_rows($hasilCekOrangtua) > 0) {
                    // Update data orang tua
                    $queryUpdateOrangtua = "UPDATE tbl_orangtua SET
                                            Nama_Ayah = '$nama_ayah',
                                            Pekerjaan_ayah = '$pekerjaan_ayah',
                                            nama_ibu = '$nama_ibu',
                                            pekerjaan_ibu = '$pekerjaan_ibu',
                                            penghasilan_ibu = '$penghasilan_ibu'
                                            WHERE id_registrasi = '$id_registrasi'";
                    
                    mysqli_query($koneksi, $queryUpdateOrangtua);
                } else {
                    // Insert data orang tua jika belum ada
                    $queryInsertOrangtua = "INSERT INTO tbl_orangtua
                                            (id_registrasi, Nama_Ayah, Pekerjaan_ayah, nama_ibu, pekerjaan_ibu, penghasilan_ibu)
                                            VALUES ('$id_registrasi', '$nama_ayah', '$pekerjaan_ayah', '$nama_ibu', '$pekerjaan_ibu', '$penghasilan_ibu')";
                    
                    mysqli_query($koneksi, $queryInsertOrangtua);
                }
            }
        }
    }
    
    return 1; // Berhasil
}

?>


