<?php

/* Menghubungkan ke database */
include '../config/koneksi.php';


/* Mengambil data dari form register */
$username = $_POST['username'];
$password = $_POST['password'];
$role     = $_POST['role'];


/* Menyimpan data user ke database */
mysqli_query($koneksi, "
    INSERT INTO roles (username, password, role) 
    VALUES ('$username','$password','$role')
");


/* Mengarahkan ke halaman login setelah register */
header("Location: login.php");

?>