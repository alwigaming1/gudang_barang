<?php include 'koneksi.php'; cek_login(); ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Barang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <style>
        /* Custom dikit biar pas sama Tailwind */
        .dataTables_wrapper .dataTables_length select { padding-right: 25px; }
        table.dataTable.no-footer { border-bottom: 1px solid #e2e8f0; }
    </style>
</head>
<body class="bg-gray-100">

    <?php include 'sidebar.php'; ?>

    <div class="ml-64 p-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Manajemen Data Barang</h2>
            <a href="tambah.php" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg font-bold shadow-lg transition transform hover:scale-105">
                <i class="fa-solid fa-plus mr-2"></i> Tambah Data
            </a>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-lg">
            <table id="tabelBarang" class="display w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th class="px-4 py-3">Kode</th>
                        <th class="px-4 py-3">Nama Barang</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Stok</th>
                        <th class="px-4 py-3">Harga Satuan</th>
                        <th class="px-4 py-3">Total Aset</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $query = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY id DESC");
                    while($data = mysqli_fetch_array($query)){
                        $total_aset = $data['stok'] * $data['harga'];
                    ?>
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="px-4 py-3 font-bold"><?= $data['kode_barang'] ?></td>
                        <td class="px-4 py-3 font-medium text-gray-900"><?= $data['nama_barang'] ?></td>
                        <td class="px-4 py-3">
                            <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded"><?= $data['kategori'] ?></span>
                        </td>
                        <td class="px-4 py-3">
                            <?php if($data['stok'] < 5): ?>
                                <span class="text-red-600 font-bold"><i class="fa-solid fa-triangle-exclamation"></i> <?= $data['stok'] ?></span>
                            <?php else: ?>
                                <span class="text-green-600 font-bold"><?= $data['stok'] ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3">Rp <?= number_format($data['harga'],0,',','.') ?></td>
                        <td class="px-4 py-3 font-bold text-gray-700">Rp <?= number_format($total_aset,0,',','.') ?></td>
                        <td class="px-4 py-3 text-center">
                           <a href="edit_barang.php?id=<?= $data['id'] ?>" class="text-blue-600 hover:underline mr-2"><i class="fa-solid fa-pen-to-square"></i> Edit</a>
                            <a href="hapus.php?id=<?= $data['id'] ?>" class="text-red-600 hover:underline" onclick="return confirm('Hapus data ini?')"><i class="fa-solid fa-trash"></i> Hapus</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#tabelBarang').DataTable({
                "language": {
                    "search": "Cari Barang:",
                    "lengthMenu": "Tampilkan _MENU_ data",
                    "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    "paginate": { "next": "Berikutnya", "previous": "Sebelumnya" }
                }
            });
        });
    </script>
</body>
</html>