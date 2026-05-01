<?php
// === 1. PANGGIL KONEKSI DATABASE ===
include 'koneksi.php';

// === 2. MENANGKAP AKSI ===
$aksi_get = isset($_GET['aksi']) ? $_GET['aksi'] : ''; // Untuk Hapus (DELETE)
$aksi_post = isset($_POST['aksi']) ? $_POST['aksi'] : ''; // Untuk Tambah (CREATE) & Edit (UPDATE)

// ==========================================
// === 3. PROSES TAMBAH DATA (CREATE) ===
// ==========================================
if ($aksi_post == 'tambah') {
    // Tangkap data dari form pop-up di rute.php (Data ID Stasiun)
    $id_asal = mysqli_real_escape_string($conn, $_POST['id_stasiun_asal']);
    $id_tujuan = mysqli_real_escape_string($conn, $_POST['id_stasiun_tujuan']);
    $jarak = mysqli_real_escape_string($conn, $_POST['jarak_km']);

    // Validasi dasar: Cek data lengkap & Stasiun Asal != Tujuan
    if (!empty($id_asal) && !empty($id_tujuan) && !empty($jarak)) {
        if ($id_asal == $id_tujuan) {
            die("Stasiun Asal dan Tujuan tidak boleh sama!");
        }

        // QUERY TAMBAH SESUAIKAN KOLOM RUTE
        $sql = "INSERT INTO rute (id_stasiun_asal, id_stasiun_tujuan, jarak_km) VALUES ('$id_asal', '$id_tujuan', '$jarak')";
        $query = mysqli_query($conn, $sql);

        if ($query) {
            // Redirect kembali ke halaman rute
            header("Location: rute.php?tambah=sukses");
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
    // Tangkap ID Rute yang mau diedit (dari hidden input)
    $id_rute = mysqli_real_escape_string($conn, $_POST['id_rute']);
    
    // Tangkap data-data BARU dari form
    $id_asal = mysqli_real_escape_string($conn, $_POST['id_stasiun_asal']);
    $id_tujuan = mysqli_real_escape_string($conn, $_POST['id_stasiun_tujuan']);
    $jarak = mysqli_real_escape_string($conn, $_POST['jarak_km']);

    // Validasi dasar
    if (!empty($id_rute) && !empty($id_asal) && !empty($id_tujuan) && !empty($jarak)) {
        if ($id_asal == $id_tujuan) {
            die("Stasiun Asal dan Tujuan tidak boleh sama!");
        }

        // QUERY UPDATE SESUAIKAN KOLOM RUTE
        $sql = "UPDATE rute SET id_stasiun_asal = '$id_asal', id_stasiun_tujuan = '$id_tujuan', jarak_km = '$jarak' WHERE id_rute = '$id_rute'";
        $query = mysqli_query($conn, $sql);

        if ($query) {
            header("Location: rute.php?edit=sukses");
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
    // Tangkap ID dari URL (GET)
    $id_rute = isset($_GET['id']) ? $_GET['id'] : '';

    if (!empty($id_rute)) {
        // QUERY HAPUS SESUAIKAN ID RUTE
        $sql = "DELETE FROM rute WHERE id_rute = '$id_rute'";
        $query = mysqli_query($conn, $sql);

        if ($query) {
            header("Location: rute.php?hapus=sukses");
            exit();
        } else {
            die("Error SQL: " . mysqli_error($conn));
        }
    } else {
        die("ID tidak ditemukan!");
    }
}
?>