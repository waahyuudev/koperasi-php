<?php
// File: /simpanan_crud/form_edit.php
require_once '../db_connect.php';
require_once '../templates/header.php';

if (!isset($_GET['id'])) { header('Location: index.php'); exit(); }
$id = $_GET['id'];

// Ambil data transaksi simpanan yang akan diedit
$stmt = $conn->prepare("SELECT * FROM tbl_simpan WHERE no_simpan = ?");
$stmt->bind_param("s", $id);
$stmt->execute();
$result = $stmt->get_result();
$simpanan = $result->fetch_assoc();
if (!$simpanan) { header('Location: index.php'); exit(); }

// Ambil data untuk dropdown
$anggota_list = $conn->query("SELECT no_anggota, nama FROM tbl_anggota ORDER BY nama ASC");
$kasir_list = $conn->query("SELECT kodeksr, username FROM tbl_kasir ORDER BY username ASC");
?>

<h1>Edit Transaksi Simpanan</h1>
<div class="form-container">
    <form action="proses.php" method="POST">
        <input type="hidden" name="aksi" value="edit">

        <label for="no_simpan">No. Transaksi Simpanan (Tidak bisa diubah):</label>
        <input type="text" id="no_simpan" name="no_simpan" value="<?php echo htmlspecialchars($simpanan['no_simpan']); ?>" readonly>

        <label for="tanggal">Tanggal:</label>
        <input type="date" id="tanggal" name="tanggal" value="<?php echo htmlspecialchars($simpanan['tanggal']); ?>" required style="padding: 8px; width: 100%; box-sizing: border-box; margin-bottom: 15px;">

        <label for="no_anggota">Anggota:</label>
        <select id="no_anggota" name="no_anggota" required style="width: 100%; padding: 10px; margin-bottom: 15px;">
            <?php while($anggota = $anggota_list->fetch_assoc()): ?>
                <option value="<?php echo $anggota['no_anggota']; ?>" <?php if($anggota['no_anggota'] == $simpanan['no_anggota']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($anggota['no_anggota'] . ' - ' . $anggota['nama']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label for="jml_simpan">Jumlah Simpanan (Rp):</label>
        <input type="number" id="jml_simpan" name="jml_simpan" value="<?php echo $simpanan['jml_simpan']; ?>" required>

        <label for="kodeksr">Kasir:</label>
        <select id="kodeksr" name="kodeksr" required style="width: 100%; padding: 10px; margin-bottom: 15px;">
            <?php while($kasir = $kasir_list->fetch_assoc()): ?>
                <option value="<?php echo $kasir['kodeksr']; ?>" <?php if($kasir['kodeksr'] == $simpanan['kodeksr']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($kasir['username']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button type="submit" class="btn" style="background-color:#007bff;">Update</button>
        <a href="index.php" class="btn btn-cancel">Batal</a>
    </form>
</div>

<?php
$stmt->close();
require_once '../templates/footer.php';
?>