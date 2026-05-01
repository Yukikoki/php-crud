<?php
// === KONEKSI DATABASE (PHP Native) ===

// 1. Definisikan informasi database kamu
$host = "localhost"; // Biasanya localhost kalau pakai XAMPP
$user = "root";      // Username default phpMyAdmin
$pass = "";          // Password default phpMyAdmin (biasanya kosong)
$db   = "db_tiket_kereta"; // NAMA DATABASE YANG KITA BIKIN TADI!

// 2. Buat koneksi ke MySQL menggunakan fungsi mysqli_connect
$conn = mysqli_connect($host, $user, $pass, $db);

// 3. CEK KONEKSI (Ini wajib buat pemula!)
// Jangan sampai kita ngerjain CRUD tapi ternyata koneksinya gagal.
if (!$conn) {
    // Kalau gagal, tampilkan pesan error yang jelas dan stop script.
    die("<div style='color:red; font-weight:bold; padding:20px; border:1px solid red; background:#fff3f3; margin:20px;'>
            Koneksi database gagal! <br>
            Pesan Error: " . mysqli_connect_error() . "
          </div>");
} else {
    // Kalau sukses, kita kasih tanda sukses tipis-tipis dulu (nanti dihapus).
    // echo "Koneksi database sukses!"; 
}
?>