<?php
session_start();
include "config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $nama_petugas = mysqli_real_escape_string($koneksi, $_POST['nama_petugas']);
    
    // Default role petugas
    $role = "petugas";

    // Cek apakah username sudah ada
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Username sudah digunakan!'); window.location='../register_petugas.php';</script>";
        exit;
    }

    // Insert ke database
    $sql = "INSERT INTO users (username, password, nama, role) 
            VALUES ('$username', '$password', '$nama_petugas', '$role')";
    
    if (mysqli_query($koneksi, $sql)) {
        echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='../login.php';</script>";
    } else {
        echo "<script>alert('Terjadi kesalahan. Coba lagi.'); window.location='../register_petugas.php';</script>";
    }
}
?>
