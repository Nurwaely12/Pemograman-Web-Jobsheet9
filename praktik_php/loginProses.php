<?php
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = md5($_POST['password'] ?? '');

    $query = "SELECT * FROM user WHERE username='$username' AND password='$password'";
    $result = mysqli_query($connect, $query);
    $cek = mysqli_num_rows($result);

    if ($cek > 0) {
        echo "Anda berhasil login. Silahkan menuju <a href='homeAdmin.html'>Halaman HOME</a>";
    } else {
        echo "Anda gagal login. <a href='loginForm.html'>Login kembali</a>";
    }
}
?>
