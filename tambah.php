<?php 
include 'koneksi.php';

// Logic Simpan Data saat Tombol ditekan
if(isset($_POST['simpan'])){
    $kode   = $_POST['kode'];
    $nama   = $_POST['nama'];
    $kat    = $_POST['kategori'];
    $stok   = $_POST['stok'];
    $harga  = $_POST['harga'];
    $tgl    = date('Y-m-d'); // Tanggal hari ini

    $simpan = mysqli_query($koneksi, "INSERT INTO barang VALUES (NULL, '$kode', '$nama', '$kat', '$stok', '$harga', '$tgl')");

    if($simpan){
        header("Location: barang.php"); // Balik ke halaman utama
    } else {
        echo "<script>alert('Gagal menyimpan!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Tambah Barang Baru</h2>
        
        <form method="POST">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Kode Barang</label>
                <input type="text" name="kode" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Cth: BRG004" required>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Barang</label>
                <input type="text" name="nama" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Cth: Kursi Gaming" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Kategori</label>
                <select name="kategori" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option>Elektronik</option>
                    <option>Furniture</option>
                    <option>ATK</option>
                    <option>Lainnya</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Stok</label>
                    <input type="number" name="stok" class="w-full px-3 py-2 border rounded-lg" required>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Harga (Rp)</label>
                    <input type="number" name="harga" class="w-full px-3 py-2 border rounded-lg" required>
                </div>
            </div>

            <div class="flex gap-2 mt-6">
                <a href="index.php" class="w-1/2 bg-gray-500 text-white py-2 rounded-lg font-bold text-center hover:bg-gray-600">Batal</a>
                <button type="submit" name="simpan" class="w-1/2 bg-blue-600 text-white py-2 rounded-lg font-bold hover:bg-blue-700">Simpan</button>
            </div>
        </form>
    </div>

</body>
</html>