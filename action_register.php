<?php
    require('koneksi.php');
    $nama=$_POST['registerNamaLengkap'];
    $email=$_POST['registerEmail'];
    $password=$_POST['registerPassword'];
    $tanggallahir=$_POST['registerTanggalLahir'];
    $nomorhp=$_POST['registerNomorHP'];
    $alamat=$_POST['registerAlamat'];

    $hasil=mysqli_query($conn, "INSERT INTO `tb_user`(`nama_lengkap`, `email`, `password`, `tanggal_lahir`, `nomor_hp`, `alamat`) VALUES ('$nama','$email','$password','$tanggallahir','$nomorhp','$alamat')");

    if ($hasil) {
        echo "
        <script>
            window.alert('Berhasil');
        </script>
        ";
        header ('Location: index.php');
    } else {
        echo "
        <script>
            window.alert('Gagal');
        </script>
        ";
        header ('Location: register.php');
    }
?>