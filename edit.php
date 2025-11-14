<?php
// sertakan file koneksi (membuat variabel $conn untuk koneksi database)
include 'koneksi.php';

// ambil nilai id dari URL, contoh: edit.php?id=5
$id = $_GET['id'];

// ambil satu baris data alumni yang id-nya sesuai
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM alumni WHERE id=$id"));
?>
<!DOCTYPE html>
<html>

<head>
    <title>Edit Alumni</title>
    <!-- panggil file CSS untuk styling -->
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h2>Edit Data Alumni</h2>

    <!-- form untuk mengirim data perubahan, metode POST -->
    <form method="POST">
        <!-- setiap input menampilkan nilai lama dari database (value=...) -->
        <input type="text" name="nama" value="<?= $data['nama'] ?>" required>
        <input type="text" name="nik" value="<?= $data['nik'] ?>" required>
        <input type="text" name="nisn" value="<?= $data['nisn'] ?>" required>
        <input type="text" name="tempat_lahir" value="<?= $data['tempat_lahir'] ?>" required>
        <input type="date" name="tanggal_lahir" value="<?= $data['tanggal_lahir'] ?>" required>
        <textarea name="alamat" required><?= $data['alamat'] ?></textarea>
        <input type="number" name="tahun_lulus" value="<?= $data['tahun_lulus'] ?>" required>
        <input type="text" name="jurusan" value="<?= $data['jurusan'] ?>" required>
        <button type="submit" name="update">Update</button>
    </form>

    <?php
    // jika tombol Update ditekan (ada POST dengan name 'update')
    if (isset($_POST['update'])) {
        // susun query UPDATE dengan nilai-nilai dari form
        $sql = "UPDATE alumni SET
            nama='$_POST[nama]', nik='$_POST[nik]', nisn='$_POST[nisn]',
            tempat_lahir='$_POST[tempat_lahir]', tanggal_lahir='$_POST[tanggal_lahir]',
            alamat='$_POST[alamat]', tahun_lulus='$_POST[tahun_lulus]', jurusan='$_POST[jurusan]'
            WHERE id=$id";

        // jalankan query ke database
        mysqli_query($conn, $sql);

        // tampilkan pesan sukses dan tautan kembali
        echo "<p>Data berhasil diupdate! <a href='index.php'>Kembali</a></p>";
    }
    ?>
</body>

</html>
