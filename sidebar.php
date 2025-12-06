<aside class="w-64 bg-white h-screen fixed left-0 top-0 border-r border-gray-200 flex flex-col z-50 transition-all">
    <div class="h-20 flex items-center px-8 border-b border-gray-100">
        <div class="flex items-center gap-3 text-blue-600">
            <i class="fa-solid fa-boxes-stacked text-3xl"></i>
            <div>
                <h1 class="font-bold text-xl tracking-tight text-slate-800">INVENTORY</h1>
                <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">System V.2.0</p>
            </div>
        </div>
    </div>

    <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-1">
        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2 px-4">Utama</p>
        <a href="index.php" class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'bg-blue-600 text-white shadow-md shadow-blue-200' : 'text-gray-600 hover:bg-blue-50' ?> flex items-center gap-3 px-4 py-3 rounded-xl transition font-medium text-sm">
            <i class="fa-solid fa-chart-pie w-5"></i> Dashboard
        </a>

        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2 mt-6 px-4">Transaksi</p>
        <a href="barang.php" class="<?= basename($_SERVER['PHP_SELF']) == 'barang.php' ? 'bg-blue-600 text-white shadow-md shadow-blue-200' : 'text-gray-600 hover:bg-blue-50' ?> flex items-center gap-3 px-4 py-3 rounded-xl transition font-medium text-sm">
            <i class="fa-solid fa-box w-5"></i> Data Barang
        </a>
        <a href="barang_masuk.php" class="<?= basename($_SERVER['PHP_SELF']) == 'barang_masuk.php' ? 'bg-blue-600 text-white shadow-md shadow-blue-200' : 'text-gray-600 hover:bg-blue-50' ?> flex items-center gap-3 px-4 py-3 rounded-xl transition font-medium text-sm">
            <i class="fa-solid fa-arrow-right-to-bracket w-5"></i> Barang Masuk
        </a>
        <a href="barang_keluar.php" class="<?= basename($_SERVER['PHP_SELF']) == 'barang_keluar.php' ? 'bg-blue-600 text-white shadow-md shadow-blue-200' : 'text-gray-600 hover:bg-blue-50' ?> flex items-center gap-3 px-4 py-3 rounded-xl transition font-medium text-sm">
            <i class="fa-solid fa-arrow-right-from-bracket w-5"></i> Barang Keluar
        </a>

        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2 mt-6 px-4">Laporan & Admin</p>
        <a href="laporan.php" class="<?= basename($_SERVER['PHP_SELF']) == 'laporan.php' ? 'bg-blue-600 text-white shadow-md shadow-blue-200' : 'text-gray-600 hover:bg-blue-50' ?> flex items-center gap-3 px-4 py-3 rounded-xl transition font-medium text-sm">
            <i class="fa-solid fa-print w-5"></i> Laporan
        </a>
        
        <?php if(isset($_SESSION['level']) && $_SESSION['level'] == 'admin'): ?>
        <a href="users.php" class="<?= basename($_SERVER['PHP_SELF']) == 'users.php' ? 'bg-blue-600 text-white shadow-md shadow-blue-200' : 'text-gray-600 hover:bg-blue-50' ?> flex items-center gap-3 px-4 py-3 rounded-xl transition font-medium text-sm">
            <i class="fa-solid fa-users w-5"></i> Manajemen User
        </a>
        <?php endif; ?>
    </nav>

    <div class="p-4 border-t border-gray-100">
        <a href="logout.php" onclick="return confirm('Keluar dari aplikasi?')" class="flex items-center justify-center gap-2 bg-red-50 text-red-600 hover:bg-red-600 hover:text-white py-3 rounded-xl font-bold transition text-sm">
            <i class="fa-solid fa-power-off"></i> Logout
        </a>
    </div>
</aside>