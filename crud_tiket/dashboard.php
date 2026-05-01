<?php include 'auth.php'; ?>

<?php
// === 1. PANGGIL KONEKSI DATABASE ===
include 'koneksi.php';

// === 2. QUERY HITUNG TOTAL DATA (READ/COUNT SAKTI) ===
// Kita suruh MySQL buat ngitung total baris data di masing-masing tabel.

// A. Hitung Total Kereta
$sql_kereta = "SELECT COUNT(*) AS total_kereta FROM kereta";
$result_kereta = mysqli_query($conn, $sql_kereta);
$row_kereta = mysqli_fetch_assoc($result_kereta);
$total_kereta = $row_kereta['total_kereta'];

// B. Hitung Total Stasiun
$sql_stasiun = "SELECT COUNT(*) AS total_stasiun FROM stasiun";
$result_stasiun = mysqli_query($conn, $sql_stasiun);
$row_stasiun = mysqli_fetch_assoc($result_stasiun);
$total_stasiun = $row_stasiun['total_stasiun'];

// C. Hitung Total Rute
$sql_rute = "SELECT COUNT(*) AS total_rute FROM rute";
$result_rute = mysqli_query($conn, $sql_rute);
$row_rute = mysqli_fetch_assoc($result_rute);
$total_rute = $row_rute['total_rute'];

// D. Hitung Total Jadwal
$sql_jadwal = "SELECT COUNT(*) AS total_jadwal FROM jadwal";
$result_jadwal = mysqli_query($conn, $sql_jadwal);
$row_jadwal = mysqli_fetch_assoc($result_jadwal);
$total_jadwal = $row_jadwal['total_jadwal'];

// E. Hitung Total Pemesanan
$sql_pemesanan = "SELECT COUNT(*) AS total_pemesanan FROM pemesanan";
$result_pemesanan = mysqli_query($conn, $sql_pemesanan);
$row_pemesanan = mysqli_fetch_assoc($result_pemesanan);
$total_pemesanan = $row_pemesanan['total_pemesanan'];

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RailTix - Dashboard</title>
    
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
                    <input type="text" placeholder="Cari data dashboard..." class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-100 focus:border-kaiBlue outline-none transition">
                </div>
                
                <a href="logout.php" class="flex items-center gap-2 px-5 py-2 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Sign Out
                </a>
            </header>
            
            <div class="flex-1 overflow-y-auto p-8 space-y-8 no-scrollbar">
                
                <div>
                    <h1 class="text-3xl font-bold text-kaiDark">RailTix <span class="text-kaiBlue">Dashboard</span></h1>
                    <p class="text-gray-600 mt-1">Hore! Selamat datang kembali, <span class="font-semibold text-kaiBlue">Admin Kekaisaran RailTix</span>. Berikut adalah ringkasan sakti operasional hari ini.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    
                    <div class="bg-white p-6 rounded-2xl shadow-lg shadow-gray-100 border border-gray-100 flex items-center gap-5 group hover:border-kaiBlue transition-all duration-300">
                        <div class="w-16 h-16 bg-blue-100 text-kaiBlue rounded-full flex items-center justify-center text-3xl group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2a10 10 0 100 20 10 10 0 000-20z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6l4 2"/></svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wider font-medium">Total Kereta</p>
                            <h2 class="text-4xl font-bold text-kaiBlue"><?php echo $total_kereta; ?> <span class="text-lg text-gray-400 font-medium">Unit</span></h2>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-lg shadow-gray-100 border border-gray-100 flex items-center gap-5 group hover:border-kaiBlue transition-all duration-300">
                        <div class="w-16 h-16 bg-blue-100 text-kaiBlue rounded-full flex items-center justify-center text-3xl group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1 1 0 01-1.414 0l-4.243-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wider font-medium">Total Stasiun</p>
                            <h2 class="text-4xl font-bold text-kaiBlue"><?php echo $total_stasiun; ?> <span class="text-lg text-gray-400 font-medium">Halte</span></h2>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-lg shadow-gray-100 border border-gray-100 flex items-center gap-5 group hover:border-red-500 transition-all duration-300">
                        <div class="w-16 h-16 bg-red-100 text-red-500 rounded-full flex items-center justify-center text-3xl group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wider font-medium">Total Rute</p>
                            <h2 class="text-4xl font-bold text-red-500"><?php echo $total_rute; ?> <span class="text-lg text-gray-400 font-medium">Pilar</span></h2>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-lg shadow-gray-100 border border-gray-100 flex items-center gap-5 group hover:border-kaiOrange transition-all duration-300">
                        <div class="w-16 h-16 bg-orange-100 text-kaiOrange rounded-full flex items-center justify-center text-3xl group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wider font-medium">Total Jadwal</p>
                            <h2 class="text-4xl font-bold text-kaiOrange"><?php echo $total_jadwal; ?> <span class="text-lg text-gray-400 font-medium">Otak</span></h2>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-lg shadow-gray-100 border border-gray-100 flex items-center gap-5 group hover:border-red-500 transition-all duration-300">
                        <div class="w-16 h-16 bg-red-100 text-red-500 rounded-full flex items-center justify-center text-3xl group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 002 2 2 2 0 00-2 2v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 00-2-2 2 2 0 002-2V7a2 2 0 00-2-2H5z"></path></svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wider font-medium">Total Pesanan</p>
                            <h2 class="text-4xl font-bold text-red-500"><?php echo $total_pemesanan; ?> <span class="text-lg text-gray-400 font-medium">Tiket</span></h2>
                        </div>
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