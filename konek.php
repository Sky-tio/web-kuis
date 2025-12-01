<?php
$host	='db.fr-pari1.bengt.wasmernet.com';
$namadb	='quiz1';
$dbuser	='cf00cd777832800061454f27465c';
$dbpass	='0692cf00-cd77-79e7-8000-e3b4805f8059';
$konek = new PDO("mysql:host=$host; dbname=$namadb", $dbuser, $dbpass);

if (!$konek) {
    // Lebih aman menggunakan die() untuk file koneksi
    die("Koneksi Database Gagal: " . mysqli_connect_error()); 
}