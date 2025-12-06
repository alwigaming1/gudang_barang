<?php include 'koneksi.php'; cek_login(); 

// LOGIC SIMPAN BARANG MASUK & UPDATE STOK
if(isset($_POST['simpan'])){
    $id_barang = $_POST['id_barang'];
    $jumlah    = $_POST['jumlah'];
    $tanggal   = $_POST['tanggal'];
    $ket       = $_POST['keterangan'];

    // 1. Simpan ke tabel transaksi_masuk
    $query1 = mysqli_query($koneksi, "INSERT INTO transaksi_masuk VALUES (NULL, '$id_barang', '$tanggal', '$jumlah', '$ket')");
    
    // 2. Update stok di tabel barang (Stok Bertambah)
    $query2 = mysqli_query($koneksi, "UPDATE barang SET stok = stok + $jumlah WHERE id = '$id_barang'");

    if($query1 && $query2){
        echo "<script>alert('Berhasil! Stok otomatis bertambah.'); window.location='barang_masuk.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Barang Masuk</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
</head>
<body class="bg-gray-100 font-sans leading-normal tracking-normal">

    <?php include 'sidebar.php'; ?>

    <div class="ml-64 p-8">
        
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-3xl font-extrabold text-gray-800">Barang Masuk</h2>
                <p class="text-gray-500 text-sm mt-1">Kelola stok masuk dari suplier.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="bg-white p-6 rounded-2xl shadow-lg h-fit border border-gray-100">
                <h3 class="text-lg font-bold text-gray-700 mb-4 border-b pb-2"><i class="fa-solid fa-plus-circle text-green-500 mr-2"></i> Input Transaksi</h3>
                
                <form method="POST">
                    <div class="mb-4">
                        <label class="block text-gray-600 text-sm font-bold mb-2">Tanggal Masuk</label>
                        <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-600 text-sm font-bold mb-2">Pilih Barang</label>
                        <select name="id_barang" class="w-full select2 px-3 py-2 border rounded-lg" required>
                            <option value="">-- Cari Barang --</option>
                            <?php
                            $brg = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY nama_barang ASC");
                            while($b = mysqli_fetch_array($brg)){
                                echo "<option value='$b[id]'>$b[kode_barang] - $b[nama_barang] (Stok: $b[stok])</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-600 text-sm font-bold mb-2">Jumlah Masuk</label>
                        <input type="number" name="jumlah" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" required placeholder="Contoh: 10">
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-600 text-sm font-bold mb-2">Keterangan / Suplier</label>
                        <textarea name="keterangan" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="Contoh: Dari Suplier PT. Jaya Abadi"></textarea>
                    </div>

                    <button type="submit" name="simpan" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-xl transition shadow-lg hover:shadow-green-500/30">
                        <i class="fa-solid fa-save mr-2"></i> Simpan Transaksi
                    </button>
                </form>
            </div>

            <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-lg border border-gray-100">
                <h3 class="text-lg font-bold text-gray-700 mb-4 border-b pb-2"><i class="fa-solid fa-clock-rotate-left text-blue-500 mr-2"></i> Riwayat Barang Masuk Terakhir</h3>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-green-50">
                            <tr>
                                <th class="px-4 py-3">Tanggal</th>
                                <th class="px-4 py-3">Barang</th>
                                <th class="px-4 py-3">Jumlah</th>
                                <th class="px-4 py-3">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            // Join table agar nama barang muncul
                            $query = mysqli_query($koneksi, "SELECT transaksi_masuk.*, barang.nama_barang, barang.kode_barang 
                                                             FROM transaksi_masuk 
                                                             JOIN barang ON transaksi_masuk.id_barang = barang.id 
                                                             ORDER BY transaksi_masuk.id DESC LIMIT 10");
                            while($row = mysqli_fetch_array($query)){
                            ?>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-4 py-3"><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                                <td class="px-4 py-3 font-medium text-gray-900">
                                    <?= $row['nama_barang'] ?> <br>
                                    <span class="text-xs text-gray-400"><?= $row['kode_barang'] ?></span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded-lg font-bold text-xs">+ <?= $row['jumlah'] ?></span>
                                </td>
                                <td class="px-4 py-3 text-xs italic"><?= $row['keterangan'] ?></td>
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
    <script>
        $(document).ready(function() {
            $('.select2').select2();
        });
    </script>
</body>
</html>