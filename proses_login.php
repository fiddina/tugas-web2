<?php
// Mulai session
session_start();

// Include koneksi database
include "koneksi.php";

// Ambil data dari form
$username = $koneksi->real_escape_string($_POST['username']);
$password = md5($_POST['password']); // Hash password dengan MD5

// Query untuk cek user di database
$sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
$result = $koneksi->query($sql);

// Cek apakah user ditemukan
if ($result->num_rows > 0) {
    // Login berhasil
    $user = $result->fetch_assoc();
    
    // Update last_login
    $update_sql = "UPDATE users SET last_login = NOW() WHERE id = " . $user['id'];
    $koneksi->query($update_sql);
    
    // Set session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['last_login'] = $user['last_login'];
    
    // Redirect ke dashboard
    header("Location: admin/dashboard.php");
    exit();
    
} else {
    // Login gagal
    echo "<script>
            alert('Username atau password salah!');
            window.location.href = 'login.php';
          </script>";
}

// Tutup koneksi
$koneksi->close();
?>