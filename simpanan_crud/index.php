<?php
// File: /simpanan_crud/index.php
require_once '../db_connect.php';
require_once '../templates/header.php';

$search_keyword = '';
if (isset($_GET['search'])) {
    $search_keyword = $conn->real_escape_string($_GET['search']);
}
?>

<h1>💰 Manajemen Simpanan</h1>
<a href="form_tambah.php" class="btn btn-add">➕ Tambah Transaksi Simpanan</a>

<div class="search-form">
    <form action="" method="GET">
        <input type="text" name="search" placeholder="Cari No. Simpan atau No. Anggota..." value="<?php echo htmlspecialchars($search_keyword); ?>">
        <button type="submit" class="btn btn-cari">Cari</button>
        <a href="index.php" class="btn btn-reset">Reset</a>
    </form>
</div>

<table>
    <thead>
        <tr>
            <th>No. Simpan</th>
            <th>Tanggal</th>
            <th>No. Anggota</th>
            <th>Nama Anggota</th>
            <th>Jumlah Simpanan</th>
            <th>Kasir</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT s.*, a.nama, k.username 
                FROM tbl_simpan s
                LEFT JOIN tbl_anggota a ON s.no_anggota = a.no_anggota
                LEFT JOIN tbl_kasir k ON s.kodeksr = k.kodeksr";

        if (!empty($search_keyword)) {
            $sql .= " WHERE s.no_simpan LIKE ? OR s.no_anggota LIKE ?";
        }
        $sql .= " ORDER BY s.tanggal DESC, s.no_simpan DESC";
        
        $stmt = $conn->prepare($sql);
        if (!empty($search_keyword)) {
            $search_param = "%" . $search_keyword . "%";
            $stmt->bind_param("ss", $search_param, $search_param);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['no_simpan']) . "</td>";
                echo "<td>" . date("d M Y", strtotime($row['tanggal'])) . "</td>";
                echo "<td>" . htmlspecialchars($row['no_anggota']) . "</td>";
                echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                echo "<td>Rp " . number_format($row['jml_simpan']) . "</td>";
                echo "<td>" . htmlspecialchars($row['username']) . "</td>";
                echo "<td>
                        <a href='form_edit.php?id=" . $row['no_simpan'] . "' class='btn btn-edit'>Edit</a>
                        <a href='proses.php?aksi=hapus&id=" . $row['no_simpan'] . "' class='btn btn-delete' onclick='return confirm(\"Yakin hapus transaksi ini?\")'>Hapus</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='7' style='text-align:center;'>Data tidak ditemukan.</td></tr>";
        }
        $stmt->close();
        ?>
    </tbody>
</table>

<?php
require_once '../templates/footer.php';
?>