<?php
// === sidebar.php (MASTER TEMPLATE NAVIGASI - SMART MENU AKTIF) ===

// 1. Logika Sakti PHP: Dapatkan nama file yang sedang dibuka (misal: index.php)
$current_page = basename($_SERVER['PHP_SELF']);
?>

<aside class="w-64 bg-white shadow-lg flex flex-col border-r border-gray-100 z-10">
    
    <div class="p-6 flex items-center gap-3 border-b border-gray-100">
        <div class="w-10 h-10 bg-kaiBlue rounded-full flex items-center justify-center text-white font-bold text-xl">K</div>
        <span class="text-xl font-bold text-kaiBlue">Rail <span class="text-kaiOrange">Tix</span> <span class="text-gray-400 font-medium text-xs">Admin</span></span>
    </div>
    
    <nav class="flex-grow p-4 space-y-2 overflow-y-auto no-scrollbar">
        
        <?php
        // A. Definisikan Class untuk Menu AKTIF (Biru RailTix)
        $class_aktif = "flex items-center gap-3 px-4 py-3 rounded-lg bg-kaiBlue text-white font-medium group transition-colors shadow-md shadow-blue-100";
        
        // B. Definisikan Class untuk Menu NON-AKTIF (Abu-abu Clean)
        $class_non_aktif = "flex items-center gap-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-kaiBg hover:text-kaiBlue transition-all group";
        ?>

        <a href="dashboard.php" class="<?php echo ($current_page == 'dashboard.php') ? $class_aktif : $class_non_aktif; ?>">
            <svg class="w-5 h-5 <?php echo ($current_page == 'dashboard.php') ? '' : 'text-gray-400 group-hover:text-kaiBlue'; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            Dashboard
        </a>

        <a href="index.php" class="<?php echo ($current_page == 'index.php') ? $class_aktif : $class_non_aktif; ?>">
            <svg class="w-5 h-5 <?php echo ($current_page == 'index.php') ? '' : 'text-gray-400 group-hover:text-kaiBlue'; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2a10 10 0 100 20 10 10 0 000-20z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6l4 2"/></svg>
            Daftar Kereta
        </a>

        <a href="jadwal.php" class="<?php echo ($current_page == 'jadwal.php') ? $class_aktif : $class_non_aktif; ?>">
            <svg class="w-5 h-5 <?php echo ($current_page == 'jadwal.php') ? '' : 'text-gray-400 group-hover:text-kaiBlue'; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            Jadwal
        </a>

        <a href="rute.php" class="<?php echo ($current_page == 'rute.php') ? $class_aktif : $class_non_aktif; ?>">
            <svg class="w-5 h-5 <?php echo ($current_page == 'rute.php') ? '' : 'text-gray-400 group-hover:text-kaiBlue'; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
            Daftar Rute
        </a>

        <a href="stasiun.php" class="<?php echo ($current_page == 'stasiun.php') ? $class_aktif : $class_non_aktif; ?>">
            <svg class="w-5 h-5 <?php echo ($current_page == 'stasiun.php') ? '' : 'text-gray-400 group-hover:text-kaiBlue'; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1 1 0 01-1.414 0l-4.243-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            Daftar Stasiun
        </a>

        <a href="pemesanan.php" class="<?php echo ($current_page == 'pemesanan.php') ? $class_aktif : $class_non_aktif; ?>">
            <svg class="w-5 h-5 <?php echo ($current_page == 'pemesanan.php') ? '' : 'text-gray-400 group-hover:text-kaiBlue'; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 002 2 2 2 0 00-2 2v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 00-2-2 2 2 0 002-2V7a2 2 0 00-2-2H5z"></path></svg>
            Pemesanan
        </a>
    </nav>
    
    <div class="p-4 border-t border-gray-100 bg-gray-50">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-kaiOrange text-white flex items-center justify-center font-bold text-lg">A</div>
            <div>
                <p class="font-semibold text-sm">Admin RailTix</p>
                <p class="text-xs text-gray-500">admin@railtix.id</p>
            </div>
        </div>
    </div>
</aside>