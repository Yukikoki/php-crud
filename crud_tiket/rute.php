<?php include 'auth.php'; ?>

<?php
// === 1. PANGGIL KONEKSI DATABASE ===
include 'koneksi.php';

// === 2. AMBIL DATA STASIUN BUAT DROPDOWN (PENTING!) ===
$sql_dropdown_stasiun = "SELECT * FROM stasiun ORDER BY kota ASC, nama_stasiun ASC";
$result_stasiun = mysqli_query($conn, $sql_dropdown_stasiun);

if (!$result_stasiun) {
    die("Query stasiun gagal: " . mysqli_error($conn));
}

// === 3. QUERY AMBIL DATA RUTE (READ DENGAN JOIN) ===
$sql_rute = "SELECT rute.*, 
                    s1.nama_stasiun AS asal, 
                    s2.nama_stasiun AS tujuan 
             FROM rute 
             JOIN stasiun s1 ON rute.id_stasiun_asal = s1.id_stasiun 
             JOIN stasiun s2 ON rute.id_stasiun_tujuan = s2.id_stasiun 
             ORDER BY rute.id_rute DESC";
$result_rute = mysqli_query($conn, $sql_rute);

if (!$result_rute) {
    die("Query rute gagal: " . mysqli_error($conn));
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
                    <input type="text" placeholder="Cari data rute..." class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-100 focus:border-kaiBlue outline-none transition">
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
                        <p class="text-gray-600 mt-1">Berikut adalah daftar semua jaringan rute perjalanan kereta api.</p>
                    </div>
                    <button onclick="bukaModal('tambah')" class="inline-block px-6 py-3 rounded-lg bg-kaiOrange text-white font-semibold hover:bg-orange-600 transition shadow-md shadow-orange-100">
                        + Tambah Rute Baru
                    </button>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-lg shadow-gray-100 border border-gray-100 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left table-auto">
                            <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
                                <tr>
                                    <th class="px-4 py-3 text-center">No</th>
                                    <th class="px-4 py-3">Stasiun Asal</th>
                                    <th class="px-4 py-3">Stasiun Tujuan</th>
                                    <th class="px-4 py-3">Jarak (KM)</th>
                                    <th class="px-4 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php
                                $no = 1;
                                if (mysqli_num_rows($result_rute) > 0) {
                                    while ($row = mysqli_fetch_assoc($result_rute)) {
                                        echo "<tr class='hover:bg-gray-50 transition-colors'>";
                                        echo "<td class='px-4 py-4 font-medium text-center text-gray-400'>" . $no++ . "</td>";
                                        echo "<td class='px-4 py-4 font-semibold text-kaiBlue'>" . htmlspecialchars($row['asal']) . "</td>";
                                        echo "<td class='px-4 py-4 font-semibold text-kaiBlue'>" . htmlspecialchars($row['tujuan']) . "</td>";
                                        echo "<td class='px-4 py-4'>" . htmlspecialchars($row['jarak_km']) . " KM</td>";
                                        echo "<td class='px-4 py-4 text-center space-x-3'>
                                                <button onclick='bukaModal(\"edit\", " . json_encode($row) . ")' class='text-kaiBlue hover:text-blue-800 font-medium transition'>Edit</button>
                                                <button onclick='konfirmasiHapus(" . $row['id_rute'] . ", \"" . htmlspecialchars($row['asal']) . " ke " . htmlspecialchars($row['tujuan']) . "\")' class='text-red-600 hover:text-red-800 font-medium transition'>Hapus</button>
                                              </td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='5' class='px-4 py-16 text-center text-gray-500 bg-gray-50 rounded-xl'>Data rute kosong. Klik '+ Tambah Rute Baru'</td></tr>";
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

    <div id="modalRute" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg overflow-hidden transform scale-95 transition-transform duration-300">
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <h3 id="modalTitle" class="text-xl font-semibold text-kaiBlue">Tambah Rute Baru</h3>
                <button onclick="tutupModal()" class="text-gray-400 hover:text-gray-600 transition">&times;</button>
            </div>
            <form id="formRute" action="proses_rute.php" method="POST" class="p-6 space-y-5">
                <input type="hidden" name="id_rute" id="id_rute">
                <input type="hidden" name="aksi" id="aksi_form">
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="font-medium text-sm text-gray-600">Stasiun Asal</label>
                        <select name="id_stasiun_asal" id="id_stasiun_asal" required class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-100 focus:border-kaiBlue outline-none transition bg-white">
                            <option value="">Pilih Asal</option>
                            <?php mysqli_data_seek($result_stasiun, 0); while($stasiun = mysqli_fetch_assoc($result_stasiun)): ?>
                                <option value="<?php echo $stasiun['id_stasiun']; ?>"><?php echo htmlspecialchars($stasiun['nama_stasiun']); ?> (<?php echo htmlspecialchars($stasiun['kota']); ?>)</option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label class="font-medium text-sm text-gray-600">Stasiun Tujuan</label>
                        <select name="id_stasiun_tujuan" id="id_stasiun_tujuan" required class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-100 focus:border-kaiBlue outline-none transition bg-white">
                            <option value="">Pilih Tujuan</option>
                            <?php mysqli_data_seek($result_stasiun, 0); while($stasiun = mysqli_fetch_assoc($result_stasiun)): ?>
                                <option value="<?php echo $stasiun['id_stasiun']; ?>"><?php echo htmlspecialchars($stasiun['nama_stasiun']); ?> (<?php echo htmlspecialchars($stasiun['kota']); ?>)</option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="space-y-1">
                    <label class="font-medium text-sm text-gray-600">Jarak Perjalanan (KM)</label>
                    <input type="number" name="jarak_km" id="jarak_km" required placeholder="Contoh: 500" class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-100 focus:border-kaiBlue outline-none transition">
                </div>
                <div class="pt-4 flex items-center justify-end gap-3 border-t border-gray-100">
                    <button type="button" onclick="tutupModal()" class="px-5 py-2.5 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 transition">Batal</button>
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
                <p class="text-gray-600 text-sm">Yakin ingin menghapus rute <span id="namaRuteHapus" class="font-semibold text-red-600"></span>? Data yang dihapus tidak bisa dikembalikan.</p>
            </div>
            <div class="flex items-center justify-center gap-3">
                <button type="button" onclick="tutupModalHapus()" class="px-5 py-2.5 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 transition">Batal</button>
                <a id="btnHapusFix" href="#" class="px-6 py-2.5 rounded-lg bg-red-600 text-white font-semibold hover:bg-red-700 transition">Hapus</a>
            </div>
        </div>
    </div>

    <script>
        const modal = document.getElementById('modalRute');
        const form = document.getElementById('formRute');
        const modalTitle = document.getElementById('modalTitle');
        const btnSubmit = document.getElementById('btnSubmitModal');
        const modalH = document.getElementById('modalHapus');
        const namaH = document.getElementById('namaRuteHapus');
        const btnH = document.getElementById('btnHapusFix');

        function bukaModal(mode, data = null) {
            form.reset();
            document.getElementById('id_rute').value = '';
            if (mode === 'tambah') {
                modalTitle.innerText = 'Tambah Rute Baru';
                btnSubmit.innerText = 'Simpan Data';
                document.getElementById('aksi_form').value = 'tambah';
            } else if (mode === 'edit' && data) {
                modalTitle.innerText = 'Edit Rute';
                btnSubmit.innerText = 'Update Data';
                document.getElementById('aksi_form').value = 'edit';
                document.getElementById('id_rute').value = data.id_rute;
                document.getElementById('id_stasiun_asal').value = data.id_stasiun_asal;
                document.getElementById('id_stasiun_tujuan').value = data.id_stasiun_tujuan;
                document.getElementById('jarak_km').value = data.jarak_km;
            }
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                modal.querySelector('div').classList.remove('scale-95');
            }, 10);
        }

        function tutupModal() {
            modal.classList.add('opacity-0');
            modal.querySelector('div').classList.add('scale-95');
            setTimeout(() => { modal.classList.add('hidden'); }, 300);
        }

        function konfirmasiHapus(id, namaRute) {
            namaH.innerText = namaRute;
            btnH.href = 'proses_rute.php?aksi=hapus&id=' + id;
            modalH.classList.remove('hidden');
            setTimeout(() => {
                modalH.classList.remove('opacity-0');
                modalH.querySelector('div').classList.remove('scale-95');
            }, 10);
        }

        function tutupModalHapus() {
            modalH.classList.add('opacity-0');
            modalH.querySelector('div').classList.add('scale-95');
            setTimeout(() => { modalH.classList.add('hidden'); }, 300);
        }

        window.onclick = function(event) {
            if (event.target == modal) { tutupModal(); }
            if (event.target == modalH) { tutupModalHapus(); }
        }
    </script>
</body>
</html>