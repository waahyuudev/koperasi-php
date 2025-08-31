<?php
// File: /kasir_crud/form_tambah.php
require_once '../templates/header.php';
?>

<h1>Tambah Kasir Baru</h1>
<div class="form-container">
    <form action="proses.php" method="POST">
        <input type="hidden" name="aksi" value="tambah">

        <label for="kodeksr">Kode Kasir:</label>
        <input type="text" id="kodeksr" name="kodeksr" required>

        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>

        <button type="submit" class="btn btn-add">Simpan</button>
        <a href="index.php" class="btn btn-cancel">Batal</a>
    </form>
</div>

<?php
require_once '../templates/footer.php';
?>