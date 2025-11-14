<?php
$host = "localhost";  // Nama server database (biasanya localhost)
$user = "root";       // Username untuk login ke database
$pass = "";           // Password database (kosong jika default XAMPP)
$db = "data_alumni";  // Nama database yang akan digunakan

// Membuat koneksi ke database MySQL
$conn = mysqli_connect($host, $user, $pass, $db);

// Mengecek apakah koneksi gagal
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());  // Pesan error jika koneksi gagal
}
?>
