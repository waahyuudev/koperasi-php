<?php
// File: /anggota_crud/form_edit.php
require_once '../db_connect.php';
require_once '../templates/header.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}
$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM tbl_anggota WHERE no_anggota = ?");
$stmt->bind_param("s", $id);
$stmt->execute();
$result = $stmt->get_result();
$anggota = $result->fetch_assoc();
if (!$anggota) {
    header('Location: index.php');
    exit();
}
?>

<h1>Edit Data Anggota</h1>
<div class="form-container">
    <form action="proses.php" method="POST">
        <input type="hidden" name="aksi" value="edit">

        <label for="no_anggota">No Anggota (Tidak bisa diubah):</label>
        <input type="text" id="no_anggota" name="no_anggota" value="<?php echo htmlspecialchars($anggota['no_anggota']); ?>" readonly>

        <label for="nama">Nama:</label>
        <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($anggota['nama']); ?>" required>

        <label for="wajib">Simpanan Wajib:</label>
        <input type="number" id="wajib" name="wajib" value="<?php echo $anggota['wajib']; ?>" required>

        <label for="pokok">Simpanan Pokok:</label>
        <input type="number" id="pokok" name="pokok" value="<?php echo $anggota['pokok']; ?>" required>

        <label for="saldo">Saldo:</label>
        <input type="number" id="saldo" name="saldo" value="<?php echo $anggota['saldo']; ?>" required>

        <button type="submit" class="btn" style="background-color:#007bff;">Update</button>
        <a href="index.php" class="btn btn-cancel">Batal</a>
    </form>
</div>

<?php
$stmt->close();
require_once '../templates/footer.php';
?>