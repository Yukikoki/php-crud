<?php include 'auth.php'; ?>

<?php
// === 1. PANGGIL KONEKSI DATABASE ===
include 'koneksi.php';

// === 2. QUERY AMBIL DATA KERETA (READ) ===
$sql = "SELECT * FROM kereta ORDER BY id_kereta DESC"; // Urutkan dari yang terbaru
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query gagal: " . mysqli_error($conn));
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
                    <input type="text" placeholder="Cari data kereta..." class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-100 focus:border-kaiBlue outline-none transition">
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
                        <p class="text-gray-600 mt-1">Berikut adalah daftar semua unit kereta yang tersedia di sistem.</p>
                    </div>
                    <button onclick="bukaModal('tambah')" class="inline-block px-6 py-3 rounded-lg bg-kaiOrange text-white font-semibold hover:bg-orange-600 transition shadow-md shadow-orange-100">
                        + Tambah Kereta Baru
                    </button>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-lg shadow-gray-100 border border-gray-100 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left table-auto">
                            <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
                                <tr>
                                    <th class="px-4 py-3 text-center">No</th>
                                    <th class="px-4 py-3">Nama Kereta</th>
                                    <th class="px-4 py-3">Tipe / Kelas</th>
                                    <th class="px-4 py-3">Kapasitas</th>
                                    <th class="px-4 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php
                                $no = 1;
                                if (mysqli_num_rows($result) > 0) {
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        echo "<tr class='hover:bg-gray-50 transition-colors'>";
                                        echo "<td class='px-4 py-4 font-medium text-center text-gray-400'>" . $no++ . "</td>";
                                        echo "<td class='px-4 py-4 font-semibold text-kaiBlue'>" . htmlspecialchars($row['nama_kereta']) . "</td>";
                                        echo "<td class='px-4 py-4'>" . htmlspecialchars($row['tipe_kereta']) . "</td>";
                                        echo "<td class='px-4 py-4'>" . htmlspecialchars($row['kapasitas']) . " Kursi</td>";
                                        // Tombol aksi jadi fungsi JS untuk buka pop-up
                                        echo "<td class='px-4 py-4 text-center space-x-3'>
                                                <button onclick='bukaModal(\"edit\", " . json_encode($row) . ")' class='text-kaiBlue hover:text-blue-800 font-medium transition'>Edit</button>
                                                <button onclick='konfirmasiHapus(" . $row['id_kereta'] . ", \"" . htmlspecialchars($row['nama_kereta']) . "\")' class='text-red-600 hover:text-red-800 font-medium transition'>Hapus</button>
                                              </td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='5' class='px-4 py-16 text-center text-gray-500 bg-gray-50 rounded-xl'>Data kosong. Klik '+ Tambah Kereta Baru'</td></tr>";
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

    <div id="modalKereta" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg overflow-hidden transform scale-95 transition-transform duration-300">
            
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <h3 id="modalTitle" class="text-xl font-semibold text-kaiBlue">Tambah Kereta Baru</h3>
                <button onclick="tutupModal()" class="text-gray-400 hover:text-gray-600 transition">&times;</button>
            </div>
            
            <form id="formKereta" action="proses_crud.php" method="POST" class="p-6 space-y-5">
                
                <input type="hidden" name="id_kereta" id="id_kereta">
                <input type="hidden" name="aksi" id="aksi_form">

                <div class="space-y-1">
                    <label class="font-medium text-sm text-gray-600">Nama Kereta</label>
                    <input type="text" name="nama_kereta" id="nama_kereta" required placeholder="Contoh: Argo Bromo Anggrek" class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-100 focus:border-kaiBlue outline-none transition">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="font-medium text-sm text-gray-600">Tipe / Kelas</label>
                        <select name="tipe_kereta" id="tipe_kereta" required class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-100 focus:border-kaiBlue outline-none transition bg-white">
                            <option value="">Pilih Kelas</option>
                            <option value="Eksekutif">Eksekutif</option>
                            <option value="Bisnis">Bisnis</option>
                            <option value="Ekonomi">Ekonomi</option>
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label class="font-medium text-sm text-gray-600">Kapasitas (Kursi)</label>
                        <input type="number" name="kapasitas" id="kapasitas" required placeholder="Contoh: 400" class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-100 focus:border-kaiBlue outline-none transition">
                    </div>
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
                <p class="text-gray-600 text-sm">Yakin ingin menghapus kereta <span id="namaKeretaHapus" class="font-semibold text-red-600"></span>? Data yang dihapus tidak bisa dikembalikan.</p>
            </div>
            <div class="flex items-center justify-center gap-3">
                <button type="button" onclick="tutupModalHapus()" class="px-5 py-2.5 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 transition">Batal</button>
                <a id="btnHapusFix" href="#" class="px-6 py-2.5 rounded-lg bg-red-600 text-white font-semibold hover:bg-red-700 transition">Hapus</a>
            </div>
        </div>
    </div>

    <script>
        const modal = document.getElementById('modalKereta');
        const form = document.getElementById('formKereta');
        const modalTitle = document.getElementById('modalTitle');
        const btnSubmit = document.getElementById('btnSubmitModal');
        const modalH = document.getElementById('modalHapus');
        const namaH = document.getElementById('namaKeretaHapus');
        const btnH = document.getElementById('btnHapusFix');

        function bukaModal(mode, data = null) {
            form.reset();
            document.getElementById('id_kereta').value = '';

            if (mode === 'tambah') {
                modalTitle.innerText = 'Tambah Kereta Baru';
                btnSubmit.innerText = 'Simpan Data';
                document.getElementById('aksi_form').value = 'tambah';
            } else if (mode === 'edit' && data) {
                modalTitle.innerText = 'Edit Kereta: ' + data.nama_kereta;
                btnSubmit.innerText = 'Update Data';
                document.getElementById('aksi_form').value = 'edit';
                
                document.getElementById('id_kereta').value = data.id_kereta;
                document.getElementById('nama_kereta').value = data.nama_kereta;
                document.getElementById('tipe_kereta').value = data.tipe_kereta;
                document.getElementById('kapasitas').value = data.kapasitas;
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

        function konfirmasiHapus(id, nama) {
            namaH.innerText = nama;
            btnH.href = 'proses_crud.php?aksi=hapus&id=' + id;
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