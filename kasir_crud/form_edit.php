<?php
// File: /kasir_crud/form_edit.php
require_once '../db_connect.php';
require_once '../templates/header.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}
$id = $_GET['id'];
$stmt = $conn->prepare("SELECT kodeksr, username FROM tbl_kasir WHERE kodeksr = ?");
$stmt->bind_param("s", $id);
$stmt->execute();
$result = $stmt->get_result();
$kasir = $result->fetch_assoc();
if (!$kasir) {
    header('Location: index.php');
    exit();
}
?>

<h1>Edit Data Kasir</h1>
<div class="form-container">
    <form action="proses.php" method="POST">
        <input type="hidden" name="aksi" value="edit">

        <label for="kodeksr">Kode Kasir (Tidak bisa diubah):</label>
        <input type="text" id="kodeksr" name="kodeksr" value="<?php echo htmlspecialchars($kasir['kodeksr']); ?>" readonly>

        <label for="username">Username:</label>
        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($kasir['username']); ?>" required>

        <label for="password">Password Baru (Opsional):</label>
        <input type="password" id="password" name="password">
        <small style="display:block; margin-bottom:15px;">Kosongkan jika tidak ingin mengubah password.</small>

        <button type="submit" class="btn" style="background-color:#007bff;">Update</button>
        <a href="index.php" class="btn btn-cancel">Batal</a>
    </form>
</div>

<?php
$stmt->close();
require_once '../templates/footer.php';
?>