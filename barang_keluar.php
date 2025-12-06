<?php include 'koneksi.php'; cek_login(); 

// LOGIC BARANG KELUAR
if(isset($_POST['keluar'])){
    $id_barang = $_POST['id_barang'];
    $jumlah    = $_POST['jumlah'];
    $tanggal   = $_POST['tanggal'];
    $penerima  = $_POST['penerima'];
    $ket       = $_POST['keterangan'];

    // Cek Stok Dulu Cukup Gak?
    $cek_stok = mysqli_query($koneksi, "SELECT stok FROM barang WHERE id='$id_barang'");
    $data_stok = mysqli_fetch_assoc($cek_stok);

    if($data_stok['stok'] < $jumlah) {
        echo "<script>alert('Stok tidak cukup! Stok saat ini: " . $data_stok['stok'] . "');</script>";
    } else {
        // 1. Simpan Transaksi Keluar
        $q1 = mysqli_query($koneksi, "INSERT INTO transaksi_keluar VALUES (NULL, '$id_barang', '$tanggal', '$jumlah', '$penerima', '$ket')");
        // 2. Kurangi Stok
        $q2 = mysqli_query($koneksi, "UPDATE barang SET stok = stok - $jumlah WHERE id = '$id_barang'");
        
        if($q1 && $q2){
             echo "<script>alert('Transaksi Berhasil!'); window.location='barang_keluar.php';</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Barang Keluar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
</head>
<body class="bg-gray-100 font-sans">
    <?php include 'sidebar.php'; ?>
    <div class="ml-64 p-8">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-3xl font-extrabold text-gray-800">Barang Keluar</h2>
                <p class="text-gray-500 text-sm mt-1">Catat pengambilan barang dari gudang.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="bg-white p-6 rounded-2xl shadow-lg h-fit border border-gray-100">
                <h3 class="text-lg font-bold text-gray-700 mb-4 border-b pb-2"><i class="fa-solid fa-minus-circle text-red-500 mr-2"></i> Input Pengambilan</h3>
                <form method="POST">
                    <div class="mb-4">
                        <label class="block text-gray-600 text-sm font-bold mb-2">Tanggal</label>
                        <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-red-500">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-600 text-sm font-bold mb-2">Pilih Barang</label>
                        <select name="id_barang" class="w-full select2 px-3 py-2 border rounded-lg" required>
                            <option value="">-- Cari Barang --</option>
                            <?php
                            $brg = mysqli_query($koneksi, "SELECT * FROM barang WHERE stok > 0 ORDER BY nama_barang ASC");
                            while($b = mysqli_fetch_array($brg)){
                                echo "<option value='$b[id]'>$b[kode_barang] - $b[nama_barang] (Sisa: $b[stok])</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-600 text-sm font-bold mb-2">Jumlah Keluar</label>
                        <input type="number" name="jumlah" min="1" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-red-500" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-600 text-sm font-bold mb-2">Penerima / Customer</label>
                        <input type="text" name="penerima" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-red-500" placeholder="Nama pengambil barang" required>
                    </div>
                    <div class="mb-6">
                        <label class="block text-gray-600 text-sm font-bold mb-2">Keperluan</label>
                        <textarea name="keterangan" rows="2" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-red-500"></textarea>
                    </div>
                    <button type="submit" name="keluar" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-xl transition">
                        <i class="fa-solid fa-paper-plane mr-2"></i> Proses Keluar
                    </button>
                </form>
            </div>

            <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-lg border border-gray-100">
                <h3 class="text-lg font-bold text-gray-700 mb-4 border-b pb-2"><i class="fa-solid fa-clock-rotate-left text-red-500 mr-2"></i> Riwayat Pengambilan Terakhir</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-red-50">
                            <tr>
                                <th class="px-4 py-3">Tanggal</th>
                                <th class="px-4 py-3">Barang</th>
                                <th class="px-4 py-3">Jumlah</th>
                                <th class="px-4 py-3">Penerima</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $query = mysqli_query($koneksi, "SELECT transaksi_keluar.*, barang.nama_barang 
                                                             FROM transaksi_keluar 
                                                             JOIN barang ON transaksi_keluar.id_barang = barang.id 
                                                             ORDER BY transaksi_keluar.id DESC LIMIT 10");
                            while($row = mysqli_fetch_array($query)){
                            ?>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-4 py-3"><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                                <td class="px-4 py-3 font-medium text-gray-900"><?= $row['nama_barang'] ?></td>
                                <td class="px-4 py-3"><span class="bg-red-100 text-red-700 px-2 py-1 rounded-lg font-bold text-xs">- <?= $row['jumlah'] ?></span></td>
                                <td class="px-4 py-3 text-xs italic"><?= $row['penerima'] ?> (<?= $row['keterangan'] ?>)</td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script> $(document).ready(function() { $('.select2').select2(); }); </script>
</body>
</html>