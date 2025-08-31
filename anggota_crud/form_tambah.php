<?php
// File: /anggota_crud/form_tambah.php
require_once '../templates/header.php';
?>

<h1>Tambah Anggota Baru</h1>
<div class="form-container">
    <form action="proses.php" method="POST">
        <input type="hidden" name="aksi" value="tambah">

        <label for="no_anggota">No Anggota:</label>
        <input type="text" id="no_anggota" name="no_anggota" required>

        <label for="nama">Nama:</label>
        <input type="text" id="nama" name="nama" required>

        <label for="wajib">Simpanan Wajib:</label>
        <input type="number" id="wajib" name="wajib" value="0" required>

        <label for="pokok">Simpanan Pokok:</label>
        <input type="number" id="pokok" name="pokok" value="0" required>

        <label for="saldo">Saldo Awal:</label>
        <input type="number" id="saldo" name="saldo" value="0" required>

        <button type="submit" class="btn btn-add">Simpan</button>
        <a href="index.php" class="btn btn-cancel">Batal</a>
    </form>
</div>

<?php
require_once '../templates/footer.php';
?>