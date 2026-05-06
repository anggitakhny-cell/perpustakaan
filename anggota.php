<?php 
include 'koneksi.php';

// Tambah Anggota
if (isset($_POST['tambah_anggota'])) {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $telepon = $_POST['telepon'];
    mysqli_query($conn, "INSERT INTO anggota (nama, alamat, telepon) VALUES ('$nama', '$alamat', '$telepon')");
    header("Location: anggota.php");
}

// Hapus Anggota
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM anggota WHERE id_anggota=$id");
    header("Location: anggota.php");
}

$result = mysqli_query($conn, "SELECT * FROM anggota ORDER BY id_anggota DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Manajemen Anggota</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-slate-50 p-6">
    <div class="max-w-5xl mx-auto">
        <a href="index.php" class="text-indigo-600 font-semibold mb-4 inline-block">← Kembali ke Menu</a>
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-slate-800">Daftar Anggota</h1>
            <button onclick="document.getElementById('modalAnggota').classList.toggle('hidden')" class="bg-indigo-600 text-white px-4 py-2 rounded-lg">+ Anggota Baru</button>
        </div>

        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-slate-100 border-b">
                    <tr>
                        <th class="px-6 py-4">Nama</th>
                        <th class="px-6 py-4">Alamat</th>
                        <th class="px-6 py-4">Telepon</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4 font-semibold"><?= $row['nama']; ?></td>
                        <td class="px-6 py-4 text-slate-500"><?= $row['alamat']; ?></td>
                        <td class="px-6 py-4 text-slate-500"><?= $row['telepon']; ?></td>
                        <td class="px-6 py-4 text-right">
                            <a href="anggota.php?hapus=<?= $row['id_anggota']; ?>" onclick="return confirm('Hapus anggota?')" class="text-red-400 hover:text-red-600">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="modalAnggota" class="fixed inset-0 bg-black/50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl w-full max-w-md p-8">
            <h2 class="text-2xl font-bold mb-4">Tambah Anggota</h2>
            <form method="POST" class="space-y-4">
                <input type="text" name="nama" placeholder="Nama Lengkap" required class="w-full p-3 border rounded-lg">
                <input type="text" name="alamat" placeholder="Alamat" required class="w-full p-3 border rounded-lg">
                <input type="text" name="telepon" placeholder="No. Telepon" required class="w-full p-3 border rounded-lg">
                <div class="flex gap-2">
                    <button type="button" onclick="document.getElementById('modalAnggota').classList.add('hidden')" class="flex-1 py-3">Batal</button>
                    <button type="submit" name="tambah_anggota" class="flex-1 py-3 bg-indigo-600 text-white rounded-lg font-bold">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>