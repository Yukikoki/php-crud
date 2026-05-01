<?php
// === 1. PANGGIL KONEKSI DATABASE ===
include 'koneksi.php';

// === 2. MENANGKAP AKSI (tambah/edit/hapus) ===
$aksi_get = isset($_GET['aksi']) ? $_GET['aksi'] : ''; // Aksi dari URL (untuk Hapus)
$aksi_post = isset($_POST['aksi']) ? $_POST['aksi'] : ''; // Aksi dari Form POST (untuk Tambah & Edit)

// ==========================================
// === 3. PROSES TAMBAH DATA (CREATE) ===
// === (Masih Sama Kayak Tadi) ===
// ==========================================
if ($aksi_post == 'tambah') {
    // A. Menangkap data dari form pop-up di index.php
    $nama_kereta = mysqli_real_escape_string($conn, $_POST['nama_kereta']); // Keamanan dasar
    $tipe_kereta = mysqli_real_escape_string($conn, $_POST['tipe_kereta']);
    $kapasitas = mysqli_real_escape_string($conn, $_POST['kapasitas']);

    if (!empty($nama_kereta) && !empty($tipe_kereta) && !empty($kapasitas)) {
        $sql = "INSERT INTO kereta (nama_kereta, tipe_kereta, kapasitas) VALUES ('$nama_kereta', '$tipe_kereta', '$kapasitas')";
        $query = mysqli_query($conn, $sql);

        if ($query) {
            header("Location: index.php?tambah=sukses");
            exit();
        } else {
            die("Error SQL: " . mysqli_error($conn));
        }
    } else {
        die("Data tidak lengkap!");
    }
}

// ==========================================
// === 4. PROSES EDIT DATA (UPDATE) ===
// ==========================================
if ($aksi_post == 'edit') {
    // A. Menangkap ID Kereta dari input hidden di form pop-up
    $id_kereta = mysqli_real_escape_string($conn, $_POST['id_kereta']);
    
    // B. Menangkap data-data BARU dari form pop-up
    $nama_kereta = mysqli_real_escape_string($conn, $_POST['nama_kereta']);
    $tipe_kereta = mysqli_real_escape_string($conn, $_POST['tipe_kereta']);
    $kapasitas = mysqli_real_escape_string($conn, $_POST['kapasitas']);

    // C. Cek kalau ID dan datanya nggak kosong (validasi dasar)
    if (!empty($id_kereta) && !empty($nama_kereta) && !empty($tipe_kereta) && !empty($kapasitas)) {
        // D. QUERY UPDATE
        // Kita suruh MySQL buat update tabel 'kereta' SET data-data baru WHERE id_kereta-nya cocok.
        $sql = "UPDATE kereta SET nama_kereta = '$nama_kereta', tipe_kereta = '$tipe_kereta', kapasitas = '$kapasitas' WHERE id_kereta = '$id_kereta'";
        $query = mysqli_query($conn, $sql);

        // E. CEK JIKA UPDATE SUKSES
        if ($query) {
            // F. REDIRECT KEMBALI KE INDEX (Read)
            // Kasih pesan sukses lewat URL buat nanti ditampilkan di index.php
            header("Location: index.php?edit=sukses");
            exit(); // Hentikan script biar nggak lanjut ke bawah
        } else {
            // G. Jika update gagal
            die("Error SQL: " . mysqli_error($conn));
        }
    } else {
        // Jika data tidak lengkap
        die("ID atau Data tidak lengkap!");
    }
}

// ==========================================
// === 5. PROSES HAPUS DATA (DELETE) ===
// === (Masih Sama Kayak Tadi) ===
// ==========================================
if ($aksi_get == 'hapus') {
    $id_kereta = isset($_GET['id']) ? $_GET['id'] : '';

    if (!empty($id_kereta)) {
        $sql = "DELETE FROM kereta WHERE id_kereta = '$id_kereta'";
        $query = mysqli_query($conn, $sql);

        if ($query) {
            header("Location: index.php?hapus=sukses");
            exit();
        } else {
            die("Error SQL: " . mysqli_error($conn));
        }
    } else {
        die("ID tidak ditemukan!");
    }
}
?>