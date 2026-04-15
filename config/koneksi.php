<?php
$koneksi = mysqli_connect("localhost", "root", "", "todo_non");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

/* Membuat koneksi ke database */
$koneksi = mysqli_connect("localhost", "root", "", "todo_non");


/* Mengecek apakah koneksi berhasil */
if (!$koneksi) {

    die("Koneksi gagal: " . mysqli_connect_error());

}


/* Memulai session */
session_start();

?>