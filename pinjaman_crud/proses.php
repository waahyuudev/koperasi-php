<?php
// File: /pinjaman_crud/proses.php
require_once '../db_connect.php';

$aksi = $_REQUEST['aksi'] ?? '';

switch ($aksi) {
    case 'tambah':
        $stmt = $conn->prepare("INSERT INTO tbl_pinjam (no_pinjam, tanggal, no_anggota, jml_pinjam, kodeksr) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssis", $_POST['no_pinjam'], $_POST['tanggal'], $_POST['no_anggota'], $_POST['jml_pinjam'], $_POST['kodeksr']);
        $stmt->execute();
        $stmt->close();
        break;

    case 'edit':
        $stmt = $conn->prepare("UPDATE tbl_pinjam SET tanggal = ?, no_anggota = ?, jml_pinjam = ?, kodeksr = ? WHERE no_pinjam = ?");
        $stmt->bind_param("ssiss", $_POST['tanggal'], $_POST['no_anggota'], $_POST['jml_pinjam'], $_POST['kodeksr'], $_POST['no_pinjam']);
        $stmt->execute();
        $stmt->close();
        break;

    case 'hapus':
        $stmt = $conn->prepare("DELETE FROM tbl_pinjam WHERE no_pinjam = ?");
        $stmt->bind_param("s", $_GET['id']);
        $stmt->execute();
        $stmt->close();
        break;
}

$conn->close();
header('Location: index.php');
exit();
