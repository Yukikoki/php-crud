<?php include 'auth.php'; ?>

<?php
// === 1. PANGGIL KONEKSI DATABASE ===
include 'koneksi.php';

// === 2. QUERY AMBIL DATA PEMESANAN (READ DENGAN TRIPLE JOIN) ===
// Kita suruh MySQL buat ngambil semua data dari tabel 'pemesanan'.
// Kita JOIN ke tabel 'jadwal' buat dapet ID Kereta & Rute.
// Kita JOIN ke tabel 'kereta' buat dapet Nama Kereta.
// Kita JOIN ke tabel 'stasiun' (s1 & s2) buat dapet Nama Stasiun Asal & Tujuan.
$sql_pemesanan = "SELECT pemesanan.*, 
                         kereta.nama_kereta,
                         s1.nama_stasiun AS asal, 
                         s2.nama_stasiun AS tujuan 
                  FROM pemesanan 
                  JOIN jadwal ON pemesanan.id_jadwal = jadwal.id_jadwal
                  JOIN kereta ON jadwal.id_kereta = kereta.id_kereta
                  JOIN rute ON jadwal.id_rute = rute.id_rute
                  JOIN stasiun s1 ON rute.id_stasiun_asal = s1.id_stasiun 
                  JOIN stasiun s2 ON rute.id_stasiun_tujuan = s2.id_stasiun 
                  ORDER BY pemesanan.tanggal_pesan DESC"; // Urutkan terbaru
$result_pemesanan = mysqli_query($conn, $sql_pemesanan);

if (!$result_pemesanan) {
    die("Query pemesanan gagal: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RailTix</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        kaiBlue: '#0054A6', // Biru RailTix
                        kaiOrange: '#FF7900', // Oranye aksen
                        kaiDark: '#1F2937', // Abu-abu gelap teks
                        kaiBg: '#F3F4F6', // Abu-abu sangat terang background
                    }
                }
            }
        }
    </script>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        /* CSS untuk menyembunyikan scrollbar di sidebar */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-kaiBg text-kaiDark overflow-hidden">

    <div class="flex h-screen">
        
        <?php include 'sidebar.php'; ?>
        
        <main class="flex-1 flex flex-col overflow-hidden">
            
            <header class="bg-white shadow-sm border-b border-gray-100 p-4 flex items-center justify-between z-0">
                <div class="relative w-full max-w-md">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                    <input type="text" placeholder="Cari data pemesanan..." class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-100 focus:border-kaiBlue outline-none transition">
                </div>
                
                <a href="#" class="flex items-center gap-2 px-5 py-2 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Sign Out
                </a>
            </header>
            
            <div class="flex-1 overflow-y-auto p-8 space-y-8 no-scrollbar">
                
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h1 class="text-3xl font-bold text-kaiDark">RailTix</h1>
                        <p class="text-gray-600 mt-1">Berikut adalah riwayat data pemesanan tiket kereta api.</p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-lg shadow-gray-100 border border-gray-100 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left table-auto">
                            <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
                                <tr>
                                    <th class="px-4 py-3 text-center">No</th>
                                    <th class="px-4 py-3">Nama Pemesan</th>
                                    <th class="px-4 py-3">Email Pemesan</th>
                                    <th class="px-4 py-3">Kereta</th>
                                    <th class="px-4 py-3">Rute (Asal - Tujuan)</th>
                                    <th class="px-4 py-3">Tanggal Pesan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php
                                $no = 1;
                                if (mysqli_num_rows($result_pemesanan) > 0) {
                                    while ($row = mysqli_fetch_assoc($result_pemesanan)) {
                                        echo "<tr class='hover:bg-gray-50 transition-colors'>";
                                        echo "<td class='px-4 py-4 font-medium text-center text-gray-400'>" . $no++ . "</td>";
                                        
                                        // Tampilkan Data Pemesan
                                        echo "<td class='px-4 py-4 font-semibold text-kaiBlue'>" . htmlspecialchars($row['nama_pemesan']) . "</td>";
                                        echo "<td class='px-4 py-4 text-gray-600'>" . htmlspecialchars($row['email_pemesan']) . "</td>";
                                        
                                        // Tampilkan Nama Kereta & Rute (Hasil JOIN SQL)
                                        echo "<td class='px-4 py-4 font-semibold text-kaiBlue'>" . htmlspecialchars($row['nama_kereta']) . "</td>";
                                        echo "<td class='px-4 py-4'>" . htmlspecialchars($row['asal']) . " - " . htmlspecialchars($row['tujuan']) . "</td>";
                                        
                                        // Format Tanggal (TIMESTAMP) agar lebih enak dibaca (d M Y, H:i)
                                        echo "<td class='px-4 py-4 font-medium text-kaiOrange'>" . date('d M Y, H:i', strtotime($row['tanggal_pesan'])) . " WIB</td>";
                                        
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='6' class='px-4 py-16 text-center text-gray-500 bg-gray-50 rounded-xl'>Data pemesanan kosong.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
            
            <footer class="p-4 bg-white border-t border-gray-100 text-center text-xs text-gray-500">
                &copy; 2023 Kelompok Tugas CRUD Kamu (RailTix). All rights reserved.
            </footer>

        </main>
        
    </div>

    </body>
</html>