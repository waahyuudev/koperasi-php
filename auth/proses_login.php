<?php
// Selalu mulai session di awal
session_start();

// Hubungkan ke database
require_once '../db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Gunakan prepared statement untuk keamanan dari SQL Injection
    $stmt = $conn->prepare("SELECT * FROM tbl_kasir WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verifikasi password dengan perbandingan langsung (TIDAK AMAN)
        if ($password === $user['password']) {
            // Jika login berhasil, simpan data ke session
            $_SESSION['loggedin'] = true;
            $_SESSION['kodeksr'] = $user['kodeksr'];
            $_SESSION['username'] = $user['username'];

            // Arahkan ke halaman utama
            header("location: ../index.php");
            exit;
        } else {
            // Jika password salah
            $_SESSION['error_message'] = "Username atau password salah.";
            header("Location: login.php");
            exit;
        }
    } else {
        // Jika username tidak ditemukan
        $_SESSION['error_message'] = "Username atau password salah.";
        header("Location: login.php");
        exit;
    }

    $stmt->close();
    $conn->close();
}
