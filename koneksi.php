<?php
session_start();
$host = "localhost";
$user = "root";
$pass = "";
$name = "sig";

$koneksi = mysqli_connect($host, $user, $pass, $name) or die("Koneksi ke database gagal!");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>