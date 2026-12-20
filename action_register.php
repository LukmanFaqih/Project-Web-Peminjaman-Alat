<?php
    require('koneksi.php');
    $nama=$_POST['registerNamaLengkap'];
    $email=$_POST['registerEmail'];
    $password=$_POST['registerPassword'];
    $organisasi=$_POST['registerOrganisasi'];
    $nomorhp=$_POST['registerNomorHP'];
    $alamat=$_POST['registerAlamat'];

    $hasil=mysqli_query($conn, "INSERT INTO `tb_user`(`nama_lengkap`, `email`, `password`, `organisasi`, `nomor_hp`, `alamat`) VALUES ('$nama','$email','$password','$organisasi','$nomorhp','$alamat')");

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