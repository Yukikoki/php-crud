<?php
// === 1. PANGGIL KONEKSI DATABASE ===
include 'koneksi.php';

// === 2. MENANGKAP AKSI ===
$aksi_get = isset($_GET['aksi']) ? $_GET['aksi'] : ''; // Untuk Hapus (DELETE)
$aksi_post = isset($_POST['aksi']) ? $_POST['aksi'] : ''; // Untuk Tambah (CREATE) & Edit (UPDATE)

// ==========================================
// === 3. PROSES TAMBAH DATA (CREATE) ===
// === (Ini kode dari Step 5.1, biarin aja) ===
// ==========================================
if ($aksi_post == 'tambah') {
    // Tangkap data dari form pop-up di jadwal.php
    $id_kereta = mysqli_real_escape_string($conn, $_POST['id_kereta']);
    $id_rute = mysqli_real_escape_string($conn, $_POST['id_rute']);
    $jam_berangkat = mysqli_real_escape_string($conn, $_POST['jam_berangkat']);
    $jam_tiba = mysqli_real_escape_string($conn, $_POST['jam_tiba']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga']);

    // Validasi dasar: Data lengkap
    if (!empty($id_kereta) && !empty($id_rute) && !empty($jam_berangkat) && !empty($jam_tiba) && !empty($harga)) {
        // QUERY TAMBAH SESUAIKAN KOLOM JADWAL
        $sql = "INSERT INTO jadwal (id_kereta, id_rute, jam_berangkat, jam_tiba, harga) VALUES ('$id_kereta', '$id_rute', '$jam_berangkat', '$jam_tiba', '$harga')";
        $query = mysqli_query($conn, $sql);

        if ($query) {
            // Redirect kembali ke halaman jadwal
            header("Location: jadwal.php?tambah=sukses");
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
// === (INI TANGAN BARUNYA!) ===
// ==========================================
if ($aksi_post == 'edit') {
    // Tangkap ID Jadwal yang mau diedit (dari hidden input)
    $id_jadwal = mysqli_real_escape_string($conn, $_POST['id_jadwal']);
    
    // Tangkap data-data BARU dari form
    $id_kereta = mysqli_real_escape_string($conn, $_POST['id_kereta']);
    $id_rute = mysqli_real_escape_string($conn, $_POST['id_rute']);
    $jam_berangkat = mysqli_real_escape_string($conn, $_POST['jam_berangkat']);
    $jam_tiba = mysqli_real_escape_string($conn, $_POST['jam_tiba']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga']);

    // Validasi dasar
    if (!empty($id_jadwal) && !empty($id_kereta) && !empty($id_rute) && !empty($jam_berangkat) && !empty($jam_tiba) && !empty($harga)) {
        // QUERY UPDATE SESUAIKAN KOLOM JADWAL
        $sql = "UPDATE jadwal SET id_kereta = '$id_kereta', id_rute = '$id_rute', jam_berangkat = '$jam_berangkat', jam_tiba = '$jam_tiba', harga = '$harga' WHERE id_jadwal = '$id_jadwal'";
        $query = mysqli_query($conn, $sql);

        if ($query) {
            header("Location: jadwal.php?edit=sukses");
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
// === (INI TANGAN BARUNYA JUGA!) ===
// ==========================================
if ($aksi_get == 'hapus') {
    // Tangkap ID dari URL (GET)
    $id_jadwal = isset($_GET['id']) ? $_GET['id'] : '';

    if (!empty($id_jadwal)) {
        // QUERY HAPUS SESUAIKAN ID JADWAL
        $sql = "DELETE FROM jadwal WHERE id_jadwal = '$id_jadwal'";
        $query = mysqli_query($conn, $sql);

        if ($query) {
            header("Location: jadwal.php?hapus=sukses");
            exit();
        } else {
            die("Error SQL: " . mysqli_error($conn));
        }
    } else {
        die("ID tidak ditemukan!");
    }
}
?>