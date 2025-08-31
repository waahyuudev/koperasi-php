<?php
// File: /simpanan_crud/proses.php
require_once '../db_connect.php';

$aksi = $_REQUEST['aksi'] ?? '';

switch ($aksi) {
    case 'tambah':
        $stmt = $conn->prepare("INSERT INTO tbl_simpan (no_simpan, tanggal, no_anggota, jml_simpan, kodeksr) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssis", $_POST['no_simpan'], $_POST['tanggal'], $_POST['no_anggota'], $_POST['jml_simpan'], $_POST['kodeksr']);
        $stmt->execute();
        $stmt->close();
        break;

    case 'edit':
        $stmt = $conn->prepare("UPDATE tbl_simpan SET tanggal = ?, no_anggota = ?, jml_simpan = ?, kodeksr = ? WHERE no_simpan = ?");
        $stmt->bind_param("ssiss", $_POST['tanggal'], $_POST['no_anggota'], $_POST['jml_simpan'], $_POST['kodeksr'], $_POST['no_simpan']);
        $stmt->execute();
        $stmt->close();
        break;

    case 'hapus':
        $stmt = $conn->prepare("DELETE FROM tbl_simpan WHERE no_simpan = ?");
        $stmt->bind_param("s", $_GET['id']);
        $stmt->execute();
        $stmt->close();
        break;
}

$conn->close();
header('Location: index.php'); // Arahkan kembali ke halaman utama simpanan
exit();
