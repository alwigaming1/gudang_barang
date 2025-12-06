<?php
session_start();
include 'koneksi.php'; // Menggunakan $koneksi

$username = $_POST['username'];
$password = md5($_POST['password']); // Enkripsi MD5 sesuai database

// Gunakan variabel $koneksi (bukan $conn) & tabel 'users'
$login = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");
$cek = mysqli_num_rows($login);

if($cek > 0){
    $data = mysqli_fetch_assoc($login);

    // Set Session
    $_SESSION['username'] = $username;
    $_SESSION['nama']     = $data['nama_lengkap']; // Biar nama muncul di Dashboard
    $_SESSION['level']    = $data['level'];
    $_SESSION['status']   = "login";

    // Redirect SEMUA level ke index.php (karena dashboard Anda cuma satu)
    echo "<script>alert('Login Berhasil! Selamat datang.'); window.location='index.php';</script>";

} else {
    // Jika gagal
    header("location:login.php?pesan=gagal");
}
?>