<?php
// === 1. PANGGIL KONEKSI DATABASE ===
include 'koneksi.php';

// === 2. MENANGKAP AKSI ===
$aksi_get = isset($_GET['aksi']) ? $_GET['aksi'] : ''; // Untuk Hapus
$aksi_post = isset($_POST['aksi']) ? $_POST['aksi'] : ''; // Untuk Tambah & Edit

// ==========================================
// === 3. PROSES TAMBAH DATA (CREATE) ===
// ==========================================
if ($aksi_post == 'tambah') {
    // Tangkap data stasiun
    $nama_stasiun = mysqli_real_escape_string($conn, $_POST['nama_stasiun']);
    $kota = mysqli_real_escape_string($conn, $_POST['kota']);

    if (!empty($nama_stasiun) && !empty($kota)) {
        // QUERY TAMBAH SESUAIKAN KOLOM STASIUN
        $sql = "INSERT INTO stasiun (nama_stasiun, kota) VALUES ('$nama_stasiun', '$kota')";
        $query = mysqli_query($conn, $sql);

        if ($query) {
            // Redirect kembali ke halaman stasiun
            header("Location: stasiun.php?tambah=sukses");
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
    // Tangkap ID & Data Baru stasiun
    $id_stasiun = mysqli_real_escape_string($conn, $_POST['id_stasiun']);
    $nama_stasiun = mysqli_real_escape_string($conn, $_POST['nama_stasiun']);
    $kota = mysqli_real_escape_string($conn, $_POST['kota']);

    if (!empty($id_stasiun) && !empty($nama_stasiun) && !empty($kota)) {
        // QUERY UPDATE SESUAIKAN KOLOM STASIUN
        $sql = "UPDATE stasiun SET nama_stasiun = '$nama_stasiun', kota = '$kota' WHERE id_stasiun = '$id_stasiun'";
        $query = mysqli_query($conn, $sql);

        if ($query) {
            header("Location: stasiun.php?edit=sukses");
            exit();
        } else {
            die("Error SQL: " . mysqli_error($conn));
        }
    } else {
        die("ID atau Data tidak lengkap!");
    }
}

// ==========================================
// === 5. PROSES HAPUS DATA (DELETE) ===
// ==========================================
if ($aksi_get == 'hapus') {
    // Tangkap ID
    $id_stasiun = isset($_GET['id']) ? $_GET['id'] : '';

    if (!empty($id_stasiun)) {
        // QUERY HAPUS SESUAIKAN ID STASIUN
        $sql = "DELETE FROM stasiun WHERE id_stasiun = '$id_stasiun'";
        $query = mysqli_query($conn, $sql);

        if ($query) {
            header("Location: stasiun.php?hapus=sukses");
            exit();
        } else {
            die("Error SQL: " . mysqli_error($conn));
        }
    } else {
        die("ID tidak ditemukan!");
    }
}
?>