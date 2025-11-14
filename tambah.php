<?php include 'koneksi.php'; ?>  <!-- Menghubungkan file ini dengan database melalui koneksi.php -->

<!DOCTYPE html>
<html>

<head>
    <title>Tambah Alumni</title> <!-- Judul halaman -->
    <link rel="stylesheet" href="style.css"> <!-- Memanggil file CSS -->
</head>

<body>
    <h2>Tambah Data Alumni</h2> <!-- Judul besar di halaman -->

    <form method="POST"> <!-- Form untuk mengirim data ke server menggunakan metode POST -->

        <input type="text" name="nama" placeholder="Nama" required> <!-- Input nama (wajib diisi) -->
        <input type="text" name="nik" placeholder="NIK" required> <!-- Input NIK -->
        <input type="text" name="nisn" placeholder="NISN" required> <!-- Input NISN -->
        <input type="text" name="tempat_lahir" placeholder="Tempat Lahir" required> <!-- Input tempat lahir -->
        <input type="date" name="tanggal_lahir" required> <!-- Input tanggal lahir -->
        <textarea name="alamat" placeholder="Alamat" required></textarea> <!-- Input alamat -->
        <input type="number" name="tahun_lulus" placeholder="Tahun Lulus" required> <!-- Input tahun lulus -->
        <input type="text" name="jurusan" placeholder="Jurusan" required> <!-- Input jurusan -->

        <button type="submit" name="submit">Simpan</button> <!-- Tombol untuk menyimpan data -->
    </form>

    <?php
    // Mengecek apakah tombol submit ditekan
    if (isset($_POST['submit'])) {

        // Query untuk memasukkan data form ke tabel 'alumni'
        $sql = "INSERT INTO alumni (nama, nik, nisn, tempat_lahir, tanggal_lahir, alamat, tahun_lulus, jurusan)
            VALUES ('$_POST[nama]', '$_POST[nik]', '$_POST[nisn]', '$_POST[tempat_lahir]', '$_POST[tanggal_lahir]', '$_POST[alamat]', '$_POST[tahun_lulus]', '$_POST[jurusan]')";

        mysqli_query($conn, $sql); // Menjalankan query ke database

        // Menampilkan pesan berhasil + link kembali
        echo "<p>Data berhasil disimpan! <a href='index.php'>Kembali</a></p>";
    }
    ?>
</body>

</html>
