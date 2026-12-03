<?php
include "koneksi.php";

$nama = $_POST['nama'] ?? '';
$email = $_POST['email'] ?? '';
$pass = $_POST['password'] ?? '';

if(empty($nama) || empty($email) || empty($pass)){
    echo "<script>alert('Semua kolom wajib diisi!'); window.location='register.html';</script>";
    exit;
}

$cek = $koneksi->prepare("SELECT id FROM users WHERE email = ?");
$cek->bind_param("s", $email);
$cek->execute();
if($cek->get_result()->num_rows > 0){
    echo "<script>alert('Email sudah terdaftar! Langsung login aja.'); window.location='login.html';</script>";
    exit;
}
$cek->close();

$password = password_hash($pass, PASSWORD_DEFAULT);

$stmt = $koneksi->prepare("INSERT INTO users (nama, nama_lengkap, email, password) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $nama, $nama, $email, $password);

if($stmt->execute()){
    echo "<script>alert('Berhasil daftar! Silakan login.'); window.location='login.html';</script>";
    exit;
} else {
    echo "Gagal daftar: " . $koneksi->error;
}
?>