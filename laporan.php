<?php include 'koneksi.php'; cek_login(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Inventory</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @media print {
            .no-print { display: none; }
            .sidebar { display: none; }
            .content { margin-left: 0 !important; width: 100% !important; }
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="no-print sidebar">
        <?php include 'sidebar.php'; ?>
    </div>

    <div class="content ml-64 p-8">
        <div class="flex justify-between items-center mb-6 no-print">
            <h2 class="text-2xl font-bold text-gray-800">Laporan Transaksi</h2>
            <button onclick="window.print()" class="bg-slate-800 text-white px-4 py-2 rounded-lg hover:bg-slate-900 transition">
                <i class="fa-solid fa-print mr-2"></i> Cetak Laporan
            </button>
        </div>

        <div class="bg-white p-4 rounded-xl shadow-sm mb-6 no-print border border-blue-100">
            <form method="GET" class="flex gap-4 items-end">
                <div>
                    <label class="block text-sm font-bold text-gray-600">Dari Tanggal</label>
                    <input type="date" name="mulai" value="<?= isset($_GET['mulai']) ? $_GET['mulai'] : date('Y-m-01') ?>" class="border p-2 rounded">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-600">Sampai Tanggal</label>
                    <input type="date" name="selesai" value="<?= isset($_GET['selesai']) ? $_GET['selesai'] : date('Y-m-d') ?>" class="border p-2 rounded">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-600">Jenis</label>
                    <select name="jenis" class="border p-2 rounded w-32">
                        <option value="masuk">Barang Masuk</option>
                        <option value="keluar">Barang Keluar</option>
                    </select>
                </div>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded font-bold hover:bg-blue-700">Filter</button>
            </form>
        </div>

        <div class="hidden print:block text-center mb-8">
            <h1 class="text-2xl font-bold">LAPORAN INVENTORY GUDANG</h1>
            <p>Periode: <?= isset($_GET['mulai']) ? $_GET['mulai'] : '-' ?> s/d <?= isset($_GET['selesai']) ? $_GET['selesai'] : '-' ?></p>
            <hr class="my-4 border-black">
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm min-h-[400px]">
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="bg-gray-100 border-b-2 border-gray-300">
                        <th class="p-3 border">No</th>
                        <th class="p-3 border">Tanggal</th>
                        <th class="p-3 border">Nama Barang</th>
                        <th class="p-3 border">Jumlah</th>
                        <th class="p-3 border">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $mulai = isset($_GET['mulai']) ? $_GET['mulai'] : date('Y-m-01');
                    $selesai = isset($_GET['selesai']) ? $_GET['selesai'] : date('Y-m-d');
                    $jenis = isset($_GET['jenis']) ? $_GET['jenis'] : 'masuk';

                    if($jenis == 'masuk'){
                        $q = "SELECT t.*, b.nama_barang FROM transaksi_masuk t JOIN barang b ON t.id_barang=b.id WHERE t.tanggal BETWEEN '$mulai' AND '$selesai'";
                    } else {
                        $q = "SELECT t.*, b.nama_barang FROM transaksi_keluar t JOIN barang b ON t.id_barang=b.id WHERE t.tanggal BETWEEN '$mulai' AND '$selesai'";
                    }
                    
                    $run = mysqli_query($koneksi, $q);
                    $no = 1;
                    if(mysqli_num_rows($run) > 0){
                        while($row = mysqli_fetch_array($run)){
                    ?>
                    <tr class="border-b">
                        <td class="p-3 border text-center"><?= $no++ ?></td>
                        <td class="p-3 border"><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                        <td class="p-3 border font-bold"><?= $row['nama_barang'] ?></td>
                        <td class="p-3 border text-center font-bold"><?= $row['jumlah'] ?></td>
                        <td class="p-3 border"><?= $row['keterangan'] ?? $row['penerima'] ?></td>
                    </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='5' class='text-center p-8'>Tidak ada data pada tanggal terpilih.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>