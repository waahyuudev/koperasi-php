<?php
// File: /anggota_crud/index.php
require_once '../db_connect.php';
require_once '../templates/header.php';

$search_keyword = '';
if (isset($_GET['search'])) {
    $search_keyword = $conn->real_escape_string($_GET['search']);
}
?>

<h1>Data Anggota Koperasi</h1>
<a href="form_tambah.php" class="btn btn-add">➕ Tambah Anggota Baru</a>

<div class="search-form">
    <form action="" method="GET">
        <input type="text" name="search" placeholder="Cari No. Anggota atau Nama..." value="<?php echo htmlspecialchars($search_keyword); ?>">
        <button type="submit" class="btn btn-cari">Cari</button>
        <a href="index.php" class="btn btn-reset">Reset</a>
    </form>
</div>

<table>
    <thead>
        <tr>
            <th>No Anggota</th>
            <th>Nama</th>
            <th>Simpanan Wajib</th>
            <th>Simpanan Pokok</th>
            <th>Saldo</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT * FROM tbl_anggota";
        if (!empty($search_keyword)) {
            $sql .= " WHERE no_anggota LIKE ? OR nama LIKE ?";
        }
        $sql .= " ORDER BY no_anggota ASC";

        $stmt = $conn->prepare($sql);
        if (!empty($search_keyword)) {
            $search_param = "%" . $search_keyword . "%";
            $stmt->bind_param("ss", $search_param, $search_param);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['no_anggota']) . "</td>";
                echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                echo "<td>" . number_format($row['wajib']) . "</td>";
                echo "<td>" . number_format($row['pokok']) . "</td>";
                echo "<td>" . number_format($row['saldo']) . "</td>";
                echo "<td>
                        <a href='form_edit.php?id=" . $row['no_anggota'] . "' class='btn btn-edit'>Edit</a>
                        <a href='proses.php?aksi=hapus&id=" . $row['no_anggota'] . "' class='btn btn-delete' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6' style='text-align:center;'>Data tidak ditemukan.</td></tr>";
        }
        $stmt->close();
        ?>
    </tbody>
</table>

<?php
require_once '../templates/footer.php';
?>