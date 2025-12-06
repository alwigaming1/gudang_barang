<?php 
include 'koneksi.php'; 
cek_login(); 

// --- PERBAIKAN LOGIC TAMBAH USER ---
if(isset($_POST['simpan_user'])){
    $nama = $_POST['nama']; // Ambil dari input name="nama"
    $user = $_POST['username'];
    $pass = md5($_POST['password']);
    $level = $_POST['level'];

    // Pastikan urutan kolom sesuai database: NULL, nama_lengkap, username, password, level
    $simpan = mysqli_query($koneksi, "INSERT INTO users VALUES(NULL, '$nama', '$user', '$pass', '$level')");
    
    if($simpan){
        echo "<script>alert('User berhasil ditambahkan'); window.location='users.php';</script>";
    } else {
        echo "<script>alert('Gagal menambah user!');</script>";
    }
}

// Proses Hapus
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM users WHERE id='$id'");
    echo "<script>window.location='users.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen User</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <?php include 'sidebar.php'; ?>
    <div class="ml-64 p-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Manajemen Pengguna</h2>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="bg-white p-6 rounded-xl shadow-sm h-fit">
                <h3 class="font-bold border-b pb-2 mb-4">Tambah User Baru</h3>
                <form method="POST">
                    <div class="mb-3">
                        <label class="block text-sm font-bold mb-1">Nama Lengkap</label>
                        <input type="text" name="nama" class="w-full border p-2 rounded" required>
                    </div>
                    <div class="mb-3">
                        <label class="block text-sm font-bold mb-1">Username</label>
                        <input type="text" name="username" class="w-full border p-2 rounded" required>
                    </div>
                    <div class="mb-3">
                        <label class="block text-sm font-bold mb-1">Password</label>
                        <input type="password" name="password" class="w-full border p-2 rounded" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-bold mb-1">Level Akses</label>
                        <select name="level" class="w-full border p-2 rounded">
                            <option value="staff">Staff Gudang</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>
                    <button type="submit" name="simpan_user" class="w-full bg-blue-600 text-white py-2 rounded font-bold hover:bg-blue-700">Simpan User</button>
                </form>
            </div>

            <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-sm">
                <table class="w-full text-sm text-left text-gray-500">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                        <tr>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Username</th>
                            <th class="px-4 py-3">Level</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $q = mysqli_query($koneksi, "SELECT * FROM users");
                        while($u = mysqli_fetch_array($q)){
                        ?>
                        <tr class="border-b">
                            <td class="px-4 py-3 font-bold"><?= $u['nama_lengkap'] ?></td>
                            <td class="px-4 py-3"><?= $u['username'] ?></td>
                            <td class="px-4 py-3">
                                <span class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded border border-gray-500">
                                    <?= strtoupper($u['level']) ?>
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <a href="users.php?hapus=<?= $u['id'] ?>" onclick="return confirm('Hapus user ini?')" class="text-red-600 hover:underline">Hapus</a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>