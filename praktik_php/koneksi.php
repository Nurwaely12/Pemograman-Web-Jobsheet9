<?php
$server   = "localhost";
$user     = "root";
$password = "";
$database = "prakwebdb";

$connect = mysqli_connect($server, $user, $password, $database);

if (!$connect) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

$sql = "CREATE TABLE IF NOT EXISTS user (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
)";

if (!mysqli_query($connect, $sql)) {
    die("Gagal membuat tabel user: " . mysqli_error($connect));
}
?>
