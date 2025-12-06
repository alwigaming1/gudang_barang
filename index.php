<?php 
include 'koneksi.php'; 
cek_login(); 

// --- 1. LOGIC RINGKASAN DATA ---
// Hitung Total Jenis Barang
$q1 = mysqli_query($koneksi, "SELECT id FROM barang");
$total_barang = mysqli_num_rows($q1);

// Hitung Stok Menipis (Kurang dari 5)
$q2 = mysqli_query($koneksi, "SELECT id FROM barang WHERE stok < 5");
$stok_menipis = mysqli_num_rows($q2);

// Hitung Total Aset (Stok * Harga)
$q3 = mysqli_query($koneksi, "SELECT SUM(stok * harga) as total FROM barang");
$aset = mysqli_fetch_assoc($q3);
$total_aset = $aset['total'] ?? 0;

// --- 2. LOGIC DATA UNTUK GRAFIK (CHART.JS) ---
// Bagian ini yang sebelumnya HILANG, sehingga bikin error.

// A. Grafik Bar (5 Barang Stok Terbanyak)
$label_barang = [];
$data_stok    = [];
$q_chart_bar  = mysqli_query($koneksi, "SELECT nama_barang, stok FROM barang ORDER BY stok DESC LIMIT 5");

while($row = mysqli_fetch_assoc($q_chart_bar)){
    $label_barang[] = $row['nama_barang'];
    $data_stok[]    = $row['stok'];
}

// B. Grafik Donat (Persebaran Kategori)
$label_kategori = [];
$data_kategori  = [];
// Query Group By Kategori
$q_chart_pie = mysqli_query($koneksi, "SELECT kategori, COUNT(*) as jumlah FROM barang GROUP BY kategori");

while($row = mysqli_fetch_assoc($q_chart_pie)){
    $label_kategori[] = $row['kategori']; // Misal: Elektronik, Makanan, dll
    $data_kategori[]  = $row['jumlah'];
}

// Jika data kosong (biar chart tidak error saat array kosong)
if(empty($label_barang)){
    $label_barang = ['Data Kosong'];
    $data_stok = [0];
}
if(empty($label_kategori)){
    $label_kategori = ['Belum ada Kategori'];
    $data_kategori = [1];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Inventory</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style> body { font-family: 'Poppins', sans-serif; } </style>
</head>
<body class="bg-[#F3F4F6] text-slate-800">

    <?php include 'sidebar.php'; ?>

    <div class="ml-64 p-8 min-h-screen">
        
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-slate-800">Dashboard Utama</h1>
            <p class="text-gray-500 text-sm mt-1">Selamat datang, <span class="font-bold text-blue-600"><?= $_SESSION['nama'] ?? 'Admin' ?></span>! Berikut adalah ringkasan stok gudang.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-blue-600 rounded-2xl p-6 text-white shadow-lg shadow-blue-200 flex items-center justify-between">
                <div>
                    <h3 class="text-4xl font-bold mb-1"><?= $total_barang ?></h3>
                    <p class="text-blue-100 text-sm font-medium">Total Jenis Barang</p>
                </div>
                <div class="bg-blue-500/30 p-3 rounded-xl">
                    <i class="fa-solid fa-boxes-stacked text-3xl"></i>
                </div>
            </div>

            <div class="bg-emerald-500 rounded-2xl p-6 text-white shadow-lg shadow-emerald-200 flex items-center justify-between">
                <div>
                    <h3 class="text-2xl font-bold mb-1">Rp <?= number_format($total_aset/1000000, 1, ',', '.') ?> Jt</h3>
                    <p class="text-emerald-100 text-sm font-medium">Total Nilai Aset</p>
                </div>
                <div class="bg-emerald-400/30 p-3 rounded-xl">
                    <i class="fa-solid fa-sack-dollar text-3xl"></i>
                </div>
            </div>

            <div class="bg-slate-800 rounded-2xl p-6 text-white shadow-lg shadow-slate-300 flex items-center justify-between">
                <div>
                    <h3 class="text-4xl font-bold mb-1"><?= $stok_menipis ?></h3>
                    <p class="text-slate-300 text-sm font-medium">Stok Menipis (< 5)</p>
                </div>
                <div class="bg-slate-700/50 p-3 rounded-xl">
                    <i class="fa-solid fa-triangle-exclamation text-3xl text-yellow-400"></i>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <div class="flex items-center gap-2 mb-6">
                    <i class="fa-solid fa-chart-simple text-blue-600"></i>
                    <h3 class="font-bold text-gray-700">Top 5 Stok Terbanyak</h3>
                </div>
                <div class="relative h-64">
                    <canvas id="barChart"></canvas>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <div class="flex items-center gap-2 mb-6">
                    <i class="fa-solid fa-chart-pie text-blue-600"></i>
                    <h3 class="font-bold text-gray-700">Kategori Barang</h3>
                </div>
                <div class="relative h-48 flex justify-center">
                    <canvas id="donutChart"></canvas>
                </div>
                <div class="mt-4 text-center">
                    <p class="text-xs text-gray-400">Sebaran jenis barang di gudang</p>
                </div>
            </div>

        </div>
    </div>

    <script>
        // 1. Config Bar Chart
        const ctxBar = document.getElementById('barChart').getContext('2d');
        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: <?= json_encode($label_barang) ?>,
                datasets: [{
                    label: 'Jumlah Stok',
                    data: <?= json_encode($data_stok) ?>,
                    backgroundColor: '#3B82F6', 
                    borderRadius: 5,
                    barThickness: 30
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, grid: { borderDash: [2, 2] } } }
            }
        });

        // 2. Config Doughnut Chart
        const ctxDonut = document.getElementById('donutChart').getContext('2d');
        new Chart(ctxDonut, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode($label_kategori) ?>,
                datasets: [{
                    data: <?= json_encode($data_kategori) ?>,
                    backgroundColor: [
                        '#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6'
                    ],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '60%', 
                plugins: {
                    legend: { position: 'bottom', labels: { usePointStyle: true, font: { size: 10 } } }
                }
            }
        });
    </script>
</body>
</html>