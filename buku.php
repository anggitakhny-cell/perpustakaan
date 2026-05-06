<?php 
include 'koneksi.php';

// Logika Tambah Buku
if (isset($_POST['tambah'])) {
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $tahun = $_POST['tahun'];
    mysqli_query($conn, "INSERT INTO buku (judul, penulis, tahun) VALUES ('$judul', '$penulis', '$tahun')");
    header("Location: index.php");
}

// Logika Hapus Buku
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM buku WHERE id=$id");
    header("Location: index.php");
}

// Logika Update Status
if (isset($_GET['toggle'])) {
    $id = $_GET['toggle'];
    $status_skrg = $_GET['status'];
    $status_baru = ($status_skrg == 'Tersedia') ? 'Dipinjam' : 'Tersedia';
    mysqli_query($conn, "UPDATE buku SET status='$status_baru' WHERE id=$id");
    header("Location: index.php");
}

// Ambil Data
$result = mysqli_query($conn, "SELECT * FROM buku ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>E-Library PHP Edition</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-slate-50 p-6">
    <div class="max-w-5xl mx-auto">
        
        <div class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-4xl font-extrabold text-slate-800 tracking-tight">Koleksi Buku</h1>
                <p class="text-slate-500">Sistem Manajemen Perpustakaan</p>
            </div>
            <button onclick="document.getElementById('modal').classList.toggle('hidden')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-lg font-medium transition shadow-md">
                + Tambah Buku
            </button>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-slate-100 border-b border-slate-200 text-slate-600 text-sm uppercase">
                    <tr>
                        <th class="px-6 py-4">Judul</th>
                        <th class="px-6 py-4">Penulis</th>
                        <th class="px-6 py-4">Tahun</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 font-semibold text-slate-700"><?= $row['judul']; ?></td>
                        <td class="px-6 py-4 text-slate-500"><?= $row['penulis']; ?></td>
                        <td class="px-6 py-4 text-slate-500"><?= $row['tahun']; ?></td>
                        <td class="px-6 py-4 text-center">
                            <a href="index.php?toggle=<?= $row['id']; ?>&status=<?= $row['status']; ?>" 
                               class="px-32 py-1 rounded-full text-xs font-bold <?= $row['status'] == 'Tersedia' ? 'bg-green-100 text-green-600' : 'bg-orange-100 text-orange-600' ?>">
                               <?= $row['status']; ?>
                            </a>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="index.php?hapus=<?= $row['id']; ?>" onclick="return confirm('Hapus buku ini?')" class="text-red-400 hover:text-red-600">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="modal" class="fixed inset-0 bg-black/50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-8">
            <h2 class="text-2xl font-bold mb-6 text-slate-800">Tambah Koleksi Baru</h2>
            <form action="" method="POST" class="space-y-4">
                <input type="text" name="judul" placeholder="Judul Buku" required class="w-full p-3 rounded-lg border border-slate-200 focus:ring-2 focus:ring-indigo-400 outline-none">
                <input type="text" name="penulis" placeholder="Nama Penulis" required class="w-full p-3 rounded-lg border border-slate-200 focus:ring-2 focus:ring-indigo-400 outline-none">
                <input type="number" name="tahun" placeholder="Tahun Terbit" required class="w-full p-3 rounded-lg border border-slate-200 focus:ring-2 focus:ring-indigo-400 outline-none">
                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="document.getElementById('modal').classList.add('hidden')" class="flex-1 py-3 text-slate-500 font-medium">Batal</button>
                    <button type="submit" name="tambah" class="flex-1 py-3 bg-indigo-600 text-white rounded-lg font-bold shadow-lg shadow-indigo-200">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>