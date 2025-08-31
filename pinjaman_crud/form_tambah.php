<?php
// File: /pinjaman_crud/form_tambah.php
require_once '../db_connect.php';
require_once '../templates/header.php';

// Ambil data untuk dropdown (sama seperti modul simpanan)
$anggota = $conn->query("SELECT no_anggota, nama FROM tbl_anggota ORDER BY nama ASC");
$kasir = $conn->query("SELECT kodeksr, username FROM tbl_kasir ORDER BY username ASC");
?>

<h1>Tambah Transaksi Pinjaman</h1>
<div class="form-container">
    <form action="proses.php" method="POST">
        <input type="hidden" name="aksi" value="tambah">

        <label for="no_pinjam">No. Transaksi Pinjaman:</label>
        <input type="text" id="no_pinjam" name="no_pinjam" required>

        <label for="tanggal">Tanggal:</label>
        <input type="date" id="tanggal" name="tanggal" value="<?php echo date('Y-m-d'); ?>" required style="padding: 8px; width: 100%; box-sizing: border-box; margin-bottom: 15px;">

        <label for="no_anggota">Anggota:</label>
        <select id="no_anggota" name="no_anggota" required style="width: 100%; padding: 10px; margin-bottom: 15px;">
            <option value="">-- Pilih Anggota --</option>
            <?php while ($row = $anggota->fetch_assoc()): ?>
                <option value="<?php echo $row['no_anggota']; ?>"><?php echo htmlspecialchars($row['no_anggota'] . ' - ' . $row['nama']); ?></option>
            <?php endwhile; ?>
        </select>

        <label for="jml_pinjam">Jumlah Pinjaman (Rp):</label>
        <input type="number" id="jml_pinjam" name="jml_pinjam" required>

        <label for="kodeksr">Kasir:</label>
        <select id="kodeksr" name="kodeksr" required style="width: 100%; padding: 10px; margin-bottom: 15px;">
            <option value="">-- Pilih Kasir --</option>
            <?php while ($row = $kasir->fetch_assoc()): ?>
                <option value="<?php echo $row['kodeksr']; ?>"><?php echo htmlspecialchars($row['username']); ?></option>
            <?php endwhile; ?>
        </select>

        <button type="submit" class="btn btn-add">Simpan</button>
        <a href="index.php" class="btn btn-cancel">Batal</a>
    </form>
</div>

<?php
require_once '../templates/footer.php';
?>