<?php
session_start();
session_destroy();

echo "Anda berhasil logout";
?>
<html>
    <head>
        <title>Logout</title>
        <body>
            <br>
        silahkan <a href="sessionLoginForm.html">Login Kembali</a>
        </body>
    </head>
</html>