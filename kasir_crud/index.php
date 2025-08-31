<?php
// File: /kasir_crud/index.php
require_once '../db_connect.php';
require_once '../templates/header.php';

$search_keyword = '';
if (isset($_GET['search'])) {
    $search_keyword = $conn->real_escape_string($_GET['search']);
}
?>

<h1>👤 Manajemen Kasir</h1>
<a href="form_tambah.php" class="btn btn-add">➕ Tambah Kasir Baru</a>

<div class="search-form">
    <form action="" method="GET">
        <input type="text" name="search" placeholder="Cari Kode Kasir atau Username..." value="<?php echo htmlspecialchars($search_keyword); ?>">
        <button type="submit" class="btn btn-cari">Cari</button>
        <a href="index.php" class="btn btn-reset">Reset</a>
    </form>
</div>

<table>
    <thead>
        <tr>
            <th>Kode Kasir</th>
            <th>Username</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT kodeksr, username FROM tbl_kasir"; // Password tidak ditampilkan
        if (!empty($search_keyword)) {
            $sql .= " WHERE kodeksr LIKE ? OR username LIKE ?";
        }
        $sql .= " ORDER BY username ASC";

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
                echo "<td>" . htmlspecialchars($row['kodeksr']) . "</td>";
                echo "<td>" . htmlspecialchars($row['username']) . "</td>";
                echo "<td>
                        <a href='form_edit.php?id=" . $row['kodeksr'] . "' class='btn btn-edit'>Edit</a>
                        <a href='proses.php?aksi=hapus&id=" . $row['kodeksr'] . "' class='btn btn-delete' onclick='return confirm(\"Yakin hapus kasir ini?\")'>Hapus</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='3' style='text-align:center;'>Data tidak ditemukan.</td></tr>";
        }
        $stmt->close();
        ?>
    </tbody>
</table>

<?php
require_once '../templates/footer.php';
?>