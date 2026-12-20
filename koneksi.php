<!DOCTYPE html>
<html lang="en">
<head>
    <title>Koneksi database MySQL</title>
</head>
<body>
    <?php
        $conn=mysqli_connect ("localhost", "root", "", "drumhub");
        if  ($conn) {
            echo "OK";
        } else {
            echo "Server not connected";
        }
    ?>
</body>
</html>