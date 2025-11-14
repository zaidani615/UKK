<?php include 'koneksi.php'; ?> <!-- Menghubungkan ke database -->

<!DOCTYPE html>
<html>

<head>
    <title>Data Alumni</title>
    <link rel="stylesheet" href="style.css"> <!-- Memanggil file CSS -->
</head>

<body>
    <h2>Data Alumni sekolah</h2>
    <a href="tambah.php">+ Tambah Data</a> <!-- Tombol menuju halaman tambah data -->

    <table>
        <tr>
            <!-- Judul kolom pada tabel -->
            <th>Nama</th>
            <th>NIK</th>
            <th>NISN</th>
            <th>Tempat Lahir</th>
            <th>Tanggal Lahir</th>
            <th>Alamat</th>
            <th>Tahun Lulus</th>
            <th>Jurusan</th>
            <th>ubah</th>
        </tr>

        <?php
        // Mengambil semua data dari tabel alumni
        $result = mysqli_query($conn, "SELECT * FROM alumni");

        // Menampilkan setiap baris data ke dalam tabel HTML
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
        <td>{$row['nama']}</td> <!-- Menampilkan nama -->
        <td>{$row['nik']}</td> <!-- Menampilkan NIK -->
        <td>{$row['nisn']}</td> <!-- Menampilkan NISN -->
        <td>{$row['tempat_lahir']}</td> <!-- Menampilkan tempat lahir -->
        <td>{$row['tanggal_lahir']}</td> <!-- Menampilkan tanggal lahir -->
        <td>{$row['alamat']}</td> <!-- Menampilkan alamat -->
        <td>{$row['tahun_lulus']}</td> <!-- Menampilkan tahun lulus -->
        <td>{$row['jurusan']}</td> <!-- Menampilkan jurusan -->

        <td>
          <!-- Tombol edit yang mengirim id ke edit.php -->
          <a href='edit.php?id={$row['id']}'>Edit</a> |

          <!-- Tombol hapus dengan konfirmasi sebelum menghapus -->
          <a href='hapus.php?id={$row['id']}' onclick=\"return confirm('Yakin ingin hapus?')\">Hapus</a>
        </td>
      </tr>";
        }
        ?>
    </table>
</body>

</html>
