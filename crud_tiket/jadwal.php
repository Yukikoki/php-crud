<?php include 'auth.php'; ?>

<?php
// === 1. PANGGIL KONEKSI DATABASE ===
include 'koneksi.php';

// === 2. AMBIL DATA INDUK BUAT DROPDOWN (PENTING!) ===
// A. Ambil data Kereta buat dropdown
$sql_dropdown_kereta = "SELECT * FROM kereta ORDER BY nama_kereta ASC";
$result_kereta = mysqli_query($conn, $sql_dropdown_kereta);

if (!$result_kereta) { die("Query kereta gagal: " . mysqli_error($conn)); }

// B. Ambil data Rute buat dropdown (JOIN biar keliatan Asal - Tujuan)
$sql_dropdown_rute = "SELECT rute.id_rute, 
                              s1.nama_stasiun AS asal, 
                              s2.nama_stasiun AS tujuan 
                       FROM rute 
                       JOIN stasiun s1 ON rute.id_stasiun_asal = s1.id_stasiun 
                       JOIN stasiun s2 ON rute.id_stasiun_tujuan = s2.id_stasiun 
                       ORDER BY s1.nama_stasiun ASC";
$result_rute = mysqli_query($conn, $sql_dropdown_rute);

if (!$result_rute) { die("Query rute gagal: " . mysqli_error($conn)); }


// === 3. QUERY AMBIL DATA JADWAL (READ DENGAN TRIPLE JOIN) ===
// Kita JOIN ke tabel 'kereta' buat dapet Nama Kereta.
// Kita JOIN ke tabel 'stasiun' (s1 & s2) buat dapet Nama Stasiun Asal & Tujuan.
$sql_jadwal = "SELECT jadwal.*, 
                      kereta.nama_kereta,
                      s1.nama_stasiun AS asal, 
                      s2.nama_stasiun AS tujuan 
               FROM jadwal 
               JOIN kereta ON jadwal.id_kereta = kereta.id_kereta
               JOIN rute ON jadwal.id_rute = rute.id_rute
               JOIN stasiun s1 ON rute.id_stasiun_asal = s1.id_stasiun 
               JOIN stasiun s2 ON rute.id_stasiun_tujuan = s2.id_stasiun 
               ORDER BY jadwal.id_jadwal DESC"; // Urutkan terbaru
$result_jadwal = mysqli_query($conn, $sql_jadwal);

if (!$result_jadwal) {
    die("Query jadwal gagal: " . mysqli_error($conn));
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
                    <input type="text" placeholder="Cari data jadwal..." class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-100 focus:border-kaiBlue outline-none transition">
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
                        <p class="text-gray-600 mt-1">Berikut adalah daftar jadwal operasional kereta api terlengkap.</p>
                    </div>
                    <button onclick="bukaModal('tambah')" class="inline-block px-6 py-3 rounded-lg bg-kaiOrange text-white font-semibold hover:bg-orange-600 transition shadow-md shadow-orange-100">
                        + Tambah Jadwal Baru
                    </button>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-lg shadow-gray-100 border border-gray-100 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left table-auto">
                            <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
                                <tr>
                                    <th class="px-4 py-3 text-center">No</th>
                                    <th class="px-4 py-3">Nama Kereta</th>
                                    <th class="px-4 py-3">Rute (Asal - Tujuan)</th>
                                    <th class="px-4 py-3">Jam Berangkat</th>
                                    <th class="px-4 py-3">Jam Tiba</th>
                                    <th class="px-4 py-3">Harga Tiket</th>
                                    <th class="px-4 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php
                                $no = 1;
                                if (mysqli_num_rows($result_jadwal) > 0) {
                                    while ($row = mysqli_fetch_assoc($result_jadwal)) {
                                        echo "<tr class='hover:bg-gray-50 transition-colors'>";
                                        echo "<td class='px-4 py-4 font-medium text-center text-gray-400'>" . $no++ . "</td>";
                                        
                                        // Tampilkan Nama Kereta & Rute (Hasil JOIN SQL)
                                        echo "<td class='px-4 py-4 font-semibold text-kaiBlue'>" . htmlspecialchars($row['nama_kereta']) . "</td>";
                                        echo "<td class='px-4 py-4'>" . htmlspecialchars($row['asal']) . " - " . htmlspecialchars($row['tujuan']) . "</td>";
                                        
                                        // Format Jam (TIME) agar lebih enak dibaca (H:i)
                                        echo "<td class='px-4 py-4 font-medium text-green-700'>" . date('H:i', strtotime($row['jam_berangkat'])) . "</td>";
                                        echo "<td class='px-4 py-4 font-medium text-red-700'>" . date('H:i', strtotime($row['jam_tiba'])) . "</td>";
                                        
                                        // Format Harga (DECIMAL) ke Rupiah
                                        echo "<td class='px-4 py-4 font-semibold text-kaiOrange'>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>";
                                        
                                        // Tombol aksi jadi fungsi JS untuk buka pop-up
                                        echo "<td class='px-4 py-4 text-center space-x-3'>
                                                <button onclick='bukaModal(\"edit\", " . json_encode($row) . ")' class='text-kaiBlue hover:text-blue-800 font-medium transition'>Edit</button>
                                                <button onclick='konfirmasiHapus(" . $row['id_jadwal'] . ", \"" . htmlspecialchars($row['nama_kereta']) . " - " . htmlspecialchars($row['asal']) . "\")' class='text-red-600 hover:text-red-800 font-medium transition'>Hapus</button>
                                              </td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='7' class='px-4 py-16 text-center text-gray-500 bg-gray-50 rounded-xl'>Data jadwal kosong. Klik '+ Tambah Jadwal Baru'</td></tr>";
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

    <div id="modalForm" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md max-h-[500px] overflow-y-auto transform scale-95 transition-transform duration-300 no-scrollbar">
            
            <div class="p-6 border-b border-gray-100 flex items-center justify-between sticky top-0 bg-white z-10">
                <h3 id="modalTitle" class="text-xl font-semibold text-kaiBlue">Tambah Jadwal Baru</h3>
                <button onclick="tutupModal()" class="text-gray-400 hover:text-gray-600 transition">&times;</button>
            </div>
            
            <form id="formJadwal" action="proses_jadwal.php" method="POST" class="p-6 space-y-5">
                
                <input type="hidden" name="id_jadwal" id="id_jadwal">
                <input type="hidden" name="aksi" id="aksi_form">

                <div class="space-y-1">
                    <label class="font-medium text-sm text-gray-600">Pilih Kereta</label>
                    <select name="id_kereta" id="id_kereta" required class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-100 focus:border-kaiBlue outline-none transition bg-white">
                        <option value="">Pilih Kereta</option>
                        <?php 
                        // Looping data Kereta untuk dropdown
                        mysqli_data_seek($result_kereta, 0); 
                        while($kereta = mysqli_fetch_assoc($result_kereta)): ?>
                            <option value="<?php echo $kereta['id_kereta']; ?>"><?php echo htmlspecialchars($kereta['nama_kereta']); ?> (<?php echo htmlspecialchars($kereta['tipe_kereta']); ?>)</option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="space-y-1">
                    <label class="font-medium text-sm text-gray-600">Pilih Rute perjalanan</label>
                    <select name="id_rute" id="id_rute" required class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-100 focus:border-kaiBlue outline-none transition bg-white">
                        <option value="">Pilih Rute</option>
                        <?php 
                        // Looping data Rute untuk dropdown
                        mysqli_data_seek($result_rute, 0); 
                        while($rute = mysqli_fetch_assoc($result_rute)): ?>
                            <option value="<?php echo $rute['id_rute']; ?>"><?php echo htmlspecialchars($rute['asal']); ?> - <?php echo htmlspecialchars($rute['tujuan']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="font-medium text-sm text-gray-600">Jam Berangkat</label>
                        <input type="time" name="jam_berangkat" id="jam_berangkat" required class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-100 focus:border-kaiBlue outline-none transition">
                    </div>
                    <div class="space-y-1">
                        <label class="font-medium text-sm text-gray-600">Jam Tiba</label>
                        <input type="time" name="jam_tiba" id="jam_tiba" required class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-100 focus:border-kaiBlue outline-none transition">
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="font-medium text-sm text-gray-600">Harga Tiket (Rupiah)</label>
                    <input type="number" name="harga" id="harga" required placeholder="Contoh: 500000" class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-100 focus:border-kaiBlue outline-none transition">
                </div>

                <div class="pt-4 flex items-center justify-end gap-3 border-t border-gray-100 sticky bottom-0 bg-white py-4 mt-4"> <button type="button" onclick="tutupModal()" class="px-5 py-2.5 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 transition">Batal</button>
                    <button type="submit" id="btnSubmitModal" class="px-6 py-2.5 rounded-lg bg-kaiOrange text-white font-semibold hover:bg-orange-600 transition shadow-md shadow-orange-100">
                        Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalHapus" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm overflow-hidden p-6 text-center transform scale-95 transition-transform duration-300 space-y-6">
            <svg class="w-16 h-16 mx-auto text-red-500 bg-red-100 p-3 rounded-full" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            <div class="space-y-2">
                <h3 class="text-xl font-semibold text-kaiDark">Konfirmasi Hapus</h3>
                <p class="text-gray-600 text-sm">Yakin ingin menghapus jadwal <span id="namaJadwalHapus" class="font-semibold text-red-600"></span>? Data yang dihapus tidak bisa dikembalikan.</p>
            </div>
            <div class="flex items-center justify-center gap-3">
                <button type="button" onclick="tutupModalHapus()" class="px-5 py-2.5 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 transition">Batal</button>
                <a id="btnHapusFix" href="#" class="px-6 py-2.5 rounded-lg bg-red-600 text-white font-semibold hover:bg-red-700 transition">Hapus</a>
            </div>
        </div>
    </div>

    <script>
        // Ambil elemen DOM
        const modalForm = document.getElementById('modalForm');
        const form = document.getElementById('formJadwal');
        const modalTitle = document.getElementById('modalTitle');
        const btnSubmit = document.getElementById('btnSubmitModal');
        const modalHapus = document.getElementById('modalHapus');
        const namaJadwalHapus = document.getElementById('namaJadwalHapus');
        const btnHapusFix = document.getElementById('btnHapusFix');

        // Fungsi membuka modal Tambah/Edit
        function bukaModal(mode, data = null) {
            form.reset(); // Reset form
            document.getElementById('id_jadwal').value = ''; // Reset ID Hidden

            if (mode === 'tambah') {
                modalTitle.innerText = 'Tambah Jadwal Baru';
                btnSubmit.innerText = 'Simpan Data';
                document.getElementById('aksi_form').value = 'tambah';
            } else if (mode === 'edit' && data) {
                modalTitle.innerText = 'Edit Jadwal: ' + data.nama_kereta;
                btnSubmit.innerText = 'Update Data';
                document.getElementById('aksi_form').value = 'edit';
                
                // ISI DATA FORM SESUAI KOLOM JADWAL
                document.getElementById('id_jadwal').value = data.id_jadwal;
                document.getElementById('id_kereta').value = data.id_kereta;
                document.getElementById('id_rute').value = data.id_rute;
                document.getElementById('jam_berangkat').value = data.jam_berangkat;
                document.getElementById('jam_tiba').value = data.jam_tiba;
                document.getElementById('harga').value = data.harga;
            }

            modalForm.classList.remove('hidden');
            setTimeout(() => {
                modalForm.classList.remove('opacity-0');
                modalForm.querySelector('div').classList.remove('scale-95');
            }, 10);
        }

        function tutupModal() {
            modalForm.classList.add('opacity-0');
            modalForm.querySelector('div').classList.add('scale-95');
            setTimeout(() => { modalForm.classList.add('hidden'); }, 300);
        }

        // Fungsi membuka modal Hapus
        function konfirmasiHapus(id, namaJadwal) {
            namaJadwalHapus.innerText = namaJadwal;
            // Arahkan aksi hapus ke file proses khusus Jadwal
            btnHapusFix.href = 'proses_jadwal.php?aksi=hapus&id=' + id;
            
            modalHapus.classList.remove('hidden');
            setTimeout(() => {
                modalHapus.classList.remove('opacity-0');
                modalHapus.querySelector('div').classList.remove('scale-95');
            }, 10);
        }

        function tutupModalHapus() {
            modalHapus.classList.add('opacity-0');
            modalHapus.querySelector('div').classList.add('scale-95');
            setTimeout(() => { modalHapus.classList.add('hidden'); }, 300);
        }

        // Menutup modal jika klik di luar
        window.onclick = function(event) {
            if (event.target == modalForm) { tutupModal(); }
            if (event.target == modalHapus) { tutupModalHapus(); }
        }
    </script>
</body>
</html>