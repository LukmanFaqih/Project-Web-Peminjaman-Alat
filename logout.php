<?php
    session_start();
    if($_SESSION['nama'] != "") {

    }
    else {
        header ('Location: index.php');
    }

    session_unset();
    session_destroy();

    header ('Location: index.php');
?>