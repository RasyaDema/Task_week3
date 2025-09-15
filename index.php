<?php
// Panggil config.php
include 'config.php';

// Query data dari tabel mahasiswa
$sql    = "SELECT id, nama, No_mahasiswa, jurusan, email, foto FROM mahasiswa";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
</head>
<body>
    <h2>Daftar Mahasiswa</h2>

    <a href="form.php">+ Tambah Data Mahasiswa</a>
    <br><br>

    <table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>No Mahasiswa</th>
        <th>Jurusan</th>
        <th>Email</th>
        <th>Foto</th>
        <th>update/delete</th>
    </tr>
    <?php
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["id"] . "</td>";
            echo "<td>" . $row["nama"] . "</td>";
            echo "<td>" . $row["No_mahasiswa"] . "</td>";
            echo "<td>" . $row["jurusan"] . "</td>";
            echo "<td>" . $row["email"] . "</td>";
            echo "<td><img src='img/" . $row["foto"] . "' alt='Foto Mahasiswa' width='100'></td>";
            echo "<td>
                    <a href='edit.php?id=" . $row["id"] . "'>Edit</a> / 
                    <a href='hapus.php?id=" . $row["id"] . "' onclick=\"return confirm('Yakin hapus data?');\">Hapus</a>
                </td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='7'>Tidak ada data</td></tr>";
    }
    ?>
</table>

</body>
</html>
