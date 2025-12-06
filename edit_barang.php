<?php 
include 'koneksi.php'; 
cek_login(); 

// 1. Ambil ID dari URL
if(!isset($_GET['id'])){
    header("Location: barang.php");
    exit;
}
$id = $_GET['id'];

// 2. Ambil Data Lama dari Database untuk ditampilkan di form
$query = mysqli_query($koneksi, "SELECT * FROM barang WHERE id='$id'");
$data  = mysqli_fetch_assoc($query);

// Jika data tidak ditemukan
if(mysqli_num_rows($query) < 1){
    echo "<script>alert('Data tidak ditemukan!'); window.location='barang.php';</script>";
}

// 3. PROSES UPDATE DATA (Saat tombol Simpan ditekan)
if(isset($_POST['update'])){
    $kode   = $_POST['kode'];
    $nama   = $_POST['nama'];
    $kat    = $_POST['kategori'];
    $stok   = $_POST['stok'];
    $harga  = $_POST['harga'];

    // Query Update
    $update = mysqli_query($koneksi, "UPDATE barang SET 
                kode_barang = '$kode',
                nama_barang = '$nama',
                kategori    = '$kat',
                stok        = '$stok',
                harga       = '$harga'
                WHERE id    = '$id'");

    if($update){
        echo "<script>alert('Data Berhasil Diubah!'); window.location='barang.php';</script>";
    } else {
        echo "<script>alert('Gagal Mengubah Data!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Edit Data Barang</h2>
        
        <form method="POST">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Kode Barang</label>
                <input type="text" name="kode" value="<?= $data['kode_barang'] ?>" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Barang</label>
                <input type="text" name="nama" value="<?= $data['nama_barang'] ?>" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Kategori</label>
                <select name="kategori" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option <?= ($data['kategori'] == 'Elektronik') ? 'selected' : '' ?>>Elektronik</option>
                    <option <?= ($data['kategori'] == 'Furniture') ? 'selected' : '' ?>>Furniture</option>
                    <option <?= ($data['kategori'] == 'ATK') ? 'selected' : '' ?>>ATK</option>
                    <option <?= ($data['kategori'] == 'Lainnya') ? 'selected' : '' ?>>Lainnya</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Stok</label>
                    <input type="number" name="stok" value="<?= $data['stok'] ?>" class="w-full px-3 py-2 border rounded-lg" required>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Harga (Rp)</label>
                    <input type="number" name="harga" value="<?= $data['harga'] ?>" class="w-full px-3 py-2 border rounded-lg" required>
                </div>
            </div>

            <div class="flex gap-2 mt-6">
                <a href="barang.php" class="w-1/2 bg-gray-500 text-white py-2 rounded-lg font-bold text-center hover:bg-gray-600">Batal</a>
                <button type="submit" name="update" class="w-1/2 bg-blue-600 text-white py-2 rounded-lg font-bold hover:bg-blue-700">Simpan Perubahan</button>
            </div>
        </form>
    </div>

</body>
</html>