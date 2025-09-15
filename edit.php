<?php
include 'config.php';

// Ambil data berdasarkan ID
$id = $_GET['id'];
$sql = "SELECT * FROM mahasiswa WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

// Update data jika form disubmit
if (isset($_POST['update'])) {
    $nama         = $_POST['nama'];
    $no_mahasiswa = $_POST['No_mahasiswa'];
    $jurusan      = $_POST['jurusan'];
    $email        = $_POST['email'];

    // Cek apakah ganti foto
    if ($_FILES['foto']['name'] != "") {
        $foto_name = $_FILES['foto']['name'];
        $foto_tmp  = $_FILES['foto']['tmp_name'];
        $targetDir = "img/";
        move_uploaded_file($foto_tmp, $targetDir.$foto_name);

        $sql = "UPDATE mahasiswa SET 
                nama='$nama', 
                No_mahasiswa='$no_mahasiswa', 
                jurusan='$jurusan', 
                email='$email',
                foto='$foto_name'
                WHERE id=$id";
    } else {
        $sql = "UPDATE mahasiswa SET 
                nama='$nama', 
                No_mahasiswa='$no_mahasiswa', 
                jurusan='$jurusan', 
                email='$email'
                WHERE id=$id";
    }

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
</head>
<body>
    <h2>Edit Data Mahasiswa</h2>
    <form method="post" enctype="multipart/form-data">
        Nama: <input type="text" name="nama" value="<?php echo $row['nama']; ?>" required><br><br>
        No Mahasiswa: <input type="text" name="No_mahasiswa" value="<?php echo $row['No_mahasiswa']; ?>" required><br><br>
        Jurusan: <input type="text" name="jurusan" value="<?php echo $row['jurusan']; ?>" required><br><br>
        Email: <input type="email" name="email" value="<?php echo $row['email']; ?>" required><br><br>
        Foto: <input type="file" name="foto"><br><br>
        <img src="img/<?php echo $row['foto']; ?>" width="100"><br><br>
        <button type="submit" name="update">Update</button>
    </form>
</body>
</html>
