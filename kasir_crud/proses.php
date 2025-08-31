<?php
// File: /kasir_crud/proses.php
require_once '../db_connect.php';

$aksi = $_REQUEST['aksi'] ?? '';

switch ($aksi) {
    case 'tambah':
        // Di aplikasi nyata, selalu hash password sebelum disimpan!
        // $hashed_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO tbl_kasir (kodeksr, username, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $_POST['kodeksr'], $_POST['username'], $_POST['password']); // Ganti $_POST['password'] dengan $hashed_password
        $stmt->execute();
        $stmt->close();
        break;

    case 'edit':
        $password = $_POST['password'];
        if (empty($password)) {
            // Jika password kosong, hanya update username
            $stmt = $conn->prepare("UPDATE tbl_kasir SET username = ? WHERE kodeksr = ?");
            $stmt->bind_param("ss", $_POST['username'], $_POST['kodeksr']);
        } else {
            // Jika password diisi, update username dan password
            // $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE tbl_kasir SET username = ?, password = ? WHERE kodeksr = ?");
            $stmt->bind_param("sss", $_POST['username'], $password, $_POST['kodeksr']); // Ganti $password dengan $hashed_password
        }
        $stmt->execute();
        $stmt->close();
        break;

    case 'hapus':
        $stmt = $conn->prepare("DELETE FROM tbl_kasir WHERE kodeksr = ?");
        $stmt->bind_param("s", $_GET['id']);
        $stmt->execute();
        $stmt->close();
        break;
}

$conn->close();
header('Location: index.php');
exit();
