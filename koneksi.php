<?php
session_start(); // Wajib ada untuk fitur Login
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_gudang";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi Error: " . mysqli_connect_error());
}

// Fungsi cek login (Pasang di setiap halaman admin)
function cek_login(){
    if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
        header("Location: login.php?pesan=belum_login");
        exit;
    }
}
?>