<?php
    require('koneksi.php');
    $email=$_POST['loginEmail'];
    $password=$_POST['loginPassword'];

    $hasil=mysqli_query($conn, "SELECT `nama_lengkap`, `email`, `password` FROM `tb_user` WHERE `email` = '$email' AND `password` = '$password'");
    if ($row=mysqli_fetch_assoc($hasil)) {
        session_start();
        $_SESSION['nama'] = $row['nama_lengkap'];
        $_SESSION['email'] = $row['email'];
        echo "
        <script>
            window.alert('Berhasil');
        </script>
        ";
        header ('Location: dashboard.php');
    } else {        
        echo "
        <script>
            window.alert('Gagal');
        </script>
        ";
        header ('Location: index.php');
    }
?>