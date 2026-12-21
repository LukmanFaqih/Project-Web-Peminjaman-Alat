<?php
    require('koneksi.php');
    $email=$_POST['loginEmail'];
    $password=$_POST['loginPassword'];

    $hasil=mysqli_query($conn, "SELECT `nama_lengkap`, `email`, `password` FROM `tb_user` WHERE `email` = '$email' AND `password` = '$password'");
    if ($row=mysqli_fetch_assoc($hasil)) {
        session_start();
        $_SESSION['nama'] = $row['nama_lengkap'];
        $_SESSION['email'] = $row['email'];
        $_SESSION['role'] = 'user';
        echo "
        <script>
            window.alert('Berhasil');
        </script>
        ";
        header ('Location: dashboard.php');
    } else {
        // Bukan user biasa: cek tabel admin (password tersimpan ter-hash)
        $stmt=mysqli_prepare($conn, "SELECT `USERNAME`, `PASSWORD` FROM `tb_admin` WHERE `USERNAME` = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $hasilAdmin=mysqli_stmt_get_result($stmt);
        $admin=mysqli_fetch_assoc($hasilAdmin);
        mysqli_stmt_close($stmt);

        if ($admin && password_verify($password, $admin['PASSWORD'])) {
            session_start();
            $_SESSION['nama'] = 'Administrator';
            $_SESSION['email'] = $admin['USERNAME'];
            $_SESSION['role'] = 'admin';
            header ('Location: dashboard.php');
            exit;
        }

        echo "
        <script>
            window.alert('Gagal');
        </script>
        ";
        header ('Location: index.php');
    }
?>