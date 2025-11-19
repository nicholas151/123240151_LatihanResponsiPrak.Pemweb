<?php
$host = 'localhost';
$username = 'root';
$password = '';  
$database = 'toko_roti';

$koneksi = new mysqli($host, $username, $password, $database);

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

$koneksi->set_charset("utf8mb4");
?>