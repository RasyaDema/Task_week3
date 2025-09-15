<?php
include 'config.php';

if (isset($_POST['submit'])) {
    $nama         = $_POST['nama'];
    $no_mahasiswa = $_POST['No_mahasiswa'];
    $jurusan      = $_POST['jurusan'];
    $email        = $_POST['email'];

    // ambil data file
    $foto_name = $_FILES['foto']['name'];       // nama file
    $foto_tmp  = $_FILES['foto']['tmp_name'];   // lokasi sementara
    $targetDir = "img/";                        // folder tujuan
    $targetFile = $targetDir . basename($foto_name);

    // pindahkan file dari tmp ke folder img
    if (move_uploaded_file($foto_tmp, $targetFile)) {
        // simpan ke database (foto = nama file)
        $sql = "INSERT INTO mahasiswa (nama, No_mahasiswa, jurusan, email, foto) 
                VALUES ('$nama', '$no_mahasiswa', '$jurusan', '$email', '$foto_name')";

        if ($conn->query($sql) === TRUE) {
            echo "Data berhasil disimpan. <a href='index.php'>Lihat Data</a>";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        echo "Upload foto gagal!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Tambah Data Mahasiswa</h2>

    <form method="post" enctype="multipart/form-data">
        Nama: <input type="text" name="nama" required><br><br>
        No Mahasiswa: <input type="text" name="No_mahasiswa" required><br><br>
        Jurusan: <input type="text" name="jurusan" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        Foto: <input type="file" name="foto" accept="image/*" required><br><br>
        <button type="submit" name="submit">Simpan</button>
    </form>
</body>
</html>
<?php