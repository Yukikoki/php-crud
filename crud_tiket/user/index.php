<?php
// === user/index.php (REVISI LANDING PAGE PRO - CLEAN & PRO) ===

// === 1. PANGGIL KONEKSI DATABASE ===
// Path police check police check anti tersesat gila gilaan gila-gilaan Jilid 3.
$path_koneksi = $_SERVER['DOCUMENT_ROOT'] . '/crud_tiket/koneksi.php';
if (file_exists($path_koneksi)) { include $path_koneksi; } 
else { die("Error Sakti RailTix Jilid 3: Path polisi check gila anti tersesat"); }


// === 2. AMBIL DATA STASIUN BUAT DROPDOWN (PENTING!) ===
$sql_dropdown_stasiun = "SELECT * FROM stasiun ORDER BY kota ASC, nama_stasiun ASC";
$result_stasiun = mysqli_query($conn, $sql_dropdown_stasiun);

if (!$result_stasiun) { die("Query stasiun gagal: " . mysqli_error($conn)); }

// === 3. LOGIKA PENCARIAN JADWAL (READ DENGAN FILTER SAKTI) ===
$result_pencarian = null;

if (isset($_GET['cari'])) {
    $asal = mysqli_real_escape_string($conn, $_GET['asal']);
    $tujuan = mysqli_real_escape_string($conn, $_GET['tujuan']);
    $tanggal = mysqli_real_escape_string($conn, $_GET['tanggal']);

    if (!empty($asal) && !empty($tujuan) && !empty($tanggal)) {
        
        $sql_cari = "SELECT jadwal.*, 
                            kereta.nama_kereta, kereta.tipe_kereta,
                            rute.id_rute, 
                            s1.nama_stasiun AS asal, s1.kota AS kota_asal, 
                            s2.nama_stasiun AS tujuan, s2.kota AS kota_tujuan
                     FROM jadwal 
                     JOIN kereta ON jadwal.id_kereta = kereta.id_kereta
                     JOIN rute ON jadwal.id_rute = rute.id_rute
                     JOIN stasiun s1 ON rute.id_stasiun_asal = s1.id_stasiun 
                     JOIN stasiun s2 ON rute.id_stasiun_tujuan = s2.id_stasiun 
                     WHERE rute.id_stasiun_asal = '$asal' 
                       AND rute.id_stasiun_tujuan = '$tujuan'
                       AND DATE(jadwal.jam_berangkat) = '$tanggal'
                     ORDER BY jadwal.jam_berangkat ASC";
        $result_pencarian = mysqli_query($conn, $sql_cari);

        if (!$result_pencarian) { die("Query pencarian gagal: " . mysqli_error($conn)); }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RailTix - Temukan Jadwal Kereta Terbaik</title>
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
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-kaiBg text-kaiDark">

    <header class="bg-white border-b border-gray-100 shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto p-6 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-kaiBlue rounded-full flex items-center justify-center text-white font-bold text-xl">K</div>
                <span class="text-xl font-bold text-kaiBlue">Rail <span class="text-kaiOrange">Tix</span></span>
            </div>
            <a href="../index.php" class="inline-block px-5 py-2.5 rounded-full border-2 border-kaiBlue text-kaiBlue font-semibold hover:bg-kaiBlue hover:text-white transition group flex items-center gap-2">
                <svg class="w-4 h-4 group-hover:rotate-12 transition-transform" ...>...</svg>
                Masuk Admin
            </a>
        </div>
    </header>

    <main class="max-w-7xl mx-auto p-8 space-y-16 no-scrollbar">
        
        <section class="bg-white p-16 rounded-3xl shadow-xl shadow-gray-100 border border-gray-100 flex items-center gap-12 group hover:border-kaiBlue transition-all duration-300">
            <div class="w-20 h-20 bg-blue-100 text-kaiBlue rounded-full flex items-center justify-center text-4xl group-hover:scale-110 transition-transform duration-300 flex-shrink-0">
                <svg class="w-10 h-10" ...>...</svg> </div>
            <div class="space-y-3 flex-grow">
                <p class="text-xs text-kaiBlue uppercase tracking-widest font-semibold">Selamat Datang di Kekaisaran RailTix</p>
                <h1 class="text-5xl font-bold text-kaiDark">Jelajahi <span class="text-kaiBlue">Pulau Jawa</span> dengan Kereta Api</h1>
                <p class="text-gray-600 mt-2 max-w-2xl">Kami siap mengantarkan Anda dengan aman dan nyaman ke berbagai kota tujuan di Pulau Jawa. Temukan jadwal terbaik untuk perjalanan Anda hari ini.</p>
                <div class="pt-6">
                    <a href="#cari-jadwal" class="inline-block px-10 py-4 rounded-full bg-kaiOrange text-white font-semibold hover:bg-orange-600 transition shadow-md shadow-orange-100 group flex items-center gap-2">
                        + Cari Jadwal Sekarang
                    </a>
                </div>
            </div>
        </section>

        <form id="cari-jadwal" action="" method="GET" class="bg-white p-12 rounded-3xl shadow-xl shadow-blue-50 border border-gray-100 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 group hover:border-kaiBlue transition-all duration-300">
            
            <div class="space-y-1">
                <label class="font-medium text-sm text-gray-600 flex items-center gap-2">
                    <svg class="w-4 h-4 text-green-700" ...>...</svg> Stasiun Asal
                </label>
                <select name="asal" required class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-100 focus:border-kaiBlue outline-none transition bg-white">
                    <option value="">Pilih Asal</option>
                    <?php while($stasiun = mysqli_fetch_assoc($result_stasiun)): ?>
                        <option value="<?php echo $stasiun['id_stasiun']; ?>" <?php echo (isset($_GET['asal']) && $_GET['asal'] == $stasiun['id_stasiun']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($stasiun['nama_stasiun']); ?> (<?php echo htmlspecialchars($stasiun['kota']); ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="space-y-1">
                <label class="font-medium text-sm text-gray-600 flex items-center gap-2">
                    <svg class="w-4 h-4 text-red-700" ...>...</svg> Stasiun Tujuan
                </label>
                <select name="tujuan" required class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-100 focus:border-kaiBlue outline-none transition bg-white">
                    <option value="">Pilih Tujuan</option>
                    <?php mysqli_data_seek($result_stasiun, 0); while($stasiun = mysqli_fetch_assoc($result_stasiun)): ?>
                        <option value="<?php echo $stasiun['id_stasiun']; ?>" <?php echo (isset($_GET['tujuan']) && $_GET['tujuan'] == $stasiun['id_stasiun']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($stasiun['nama_stasiun']); ?> (<?php echo htmlspecialchars($stasiun['kota']); ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="space-y-1">
                <label class="font-medium text-sm text-gray-600 flex items-center gap-2">
                    <svg class="w-4 h-4 text-kaiDark" ...>...</svg> Tanggal Perjalanan
                </label>
                <input type="date" name="tanggal" required value="<?php echo isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d'); ?>" class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-100 focus:border-kaiBlue outline-none transition bg-white">
            </div>

            <div class="lg:pt-6 flex items-end">
                <button type="submit" name="cari" class="w-full px-6 py-3 rounded-lg bg-kaiOrange text-white font-semibold hover:bg-orange-600 transition shadow-md shadow-orange-100 group flex items-center justify-center gap-2">
                    <svg class="w-5 h-5 group-hover:scale-125 transition-transform" ...>...</svg> Cari Jadwal Kereta
                </button>
            </div>
        </form>

        <?php if ($result_pencarian != null): ?>
            <?php endif; ?>

        <footer class="p-8 border-t border-gray-100 text-center text-xs text-gray-500 bg-white rounded-t-3xl shadow-md">
            </footer>

    </main>
</body>
</html>