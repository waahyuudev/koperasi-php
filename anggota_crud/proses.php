<?php
// File: /anggota_crud/proses.php
require_once '../db_connect.php';

$aksi = '';
if (isset($_POST['aksi'])) {
    $aksi = $_POST['aksi'];
} elseif (isset($_GET['aksi'])) {
    $aksi = $_GET['aksi'];
}

switch ($aksi) {
    case 'tambah':
        $no_anggota = $_POST['no_anggota'];
        $nama = $_POST['nama'];
        $wajib = $_POST['wajib'];
        $pokok = $_POST['pokok'];
        $saldo = $_POST['saldo'];

        $stmt = $conn->prepare("INSERT INTO tbl_anggota (no_anggota, nama, wajib, pokok, saldo) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiii", $no_anggota, $nama, $wajib, $pokok, $saldo);
        $stmt->execute();
        $stmt->close();
        break;

    case 'edit':
        $no_anggota = $_POST['no_anggota'];
        $nama = $_POST['nama'];
        $wajib = $_POST['wajib'];
        $pokok = $_POST['pokok'];
        $saldo = $_POST['saldo'];

        $stmt = $conn->prepare("UPDATE tbl_anggota SET nama = ?, wajib = ?, pokok = ?, saldo = ? WHERE no_anggota = ?");
        $stmt->bind_param("siiis", $nama, $wajib, $pokok, $saldo, $no_anggota);
        $stmt->execute();
        $stmt->close();
        break;

    case 'hapus':
        $id = $_GET['id'];
        $stmt = $conn->prepare("DELETE FROM tbl_anggota WHERE no_anggota = ?");
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $stmt->close();
        break;
}

$conn->close();
header('Location: index.php');
exit();
