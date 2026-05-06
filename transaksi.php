<?php 
include 'koneksi.php';

// Logika Pinjam Buku
if (isset($_POST['pinjam'])) {
    $id_anggota = $_POST['id_anggota'];
    $id_buku = $_POST['id_buku'];
    $tgl = date('Y-m-d');

    // Tambah ke tabel transaksi
    mysqli_query($conn, "INSERT INTO transaksi (id_anggota, id_buku, tgl_pinjam, status_transaksi) VALUES ('$id_anggota', '$id_buku', '$tgl', 'Pinjam')");
    // Update status buku jadi Dipinjam
    mysqli_query($conn, "UPDATE buku SET status='Dipinjam' WHERE id=$id_buku");
    header("Location: transaksi.php");
}

// Logika Kembalikan Buku
if (isset($_GET['kembali'])) {
    $id_transaksi = $_GET['kembali'];
    $id_buku = $_GET['id_buku'];
    $tgl_sekarang = date('dd-mm-yyyy');

    mysqli_query($conn, "UPDATE transaksi SET tgl_kembali='$tgl_sekarang', status_transaksi='Kembali' WHERE id_transaksi=$id_transaksi");
    mysqli_query($conn, "UPDATE buku SET status='Tersedia' WHERE id=$id_buku");
    header("Location: transaksi.php");
}

$transaksi = mysqli_query($conn, "SELECT transaksi.*, anggota.nama, buku.judul 
                                  FROM transaksi 
                                  JOIN anggota ON transaksi.id_anggota = anggota.id_anggota 
                                  JOIN buku ON transaksi.id_buku = buku.id 
                                  ORDER BY id_transaksi DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Transaksi Perpustakaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 p-6">
    <div class="max-w-6xl mx-auto">
        <a href="index.php" class="text-indigo-600 font-semibold mb-4 inline-block">← Kembali ke Menu</a>
        <div class="grid grid-cols-3 gap-6">
            
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 h-fit">
                <h2 class="text-xl font-bold mb-4">Form Pinjam Buku</h2>
                <form method="POST" class="space-y-4">
                    <label class="block text-sm font-medium">Pilih Anggota</label>
                    <select name="id_anggota" class="w-full p-2 border rounded-lg">
                        <?php 
                        $ags = mysqli_query($conn, "SELECT * FROM anggota");
                        while($a = mysqli_fetch_assoc($ags)) echo "<option value='".$a['id_anggota']."'>".$a['nama']."</option>";
                        ?>
                    </select>
                    
                    <label class="block text-sm font-medium">Pilih Buku (Hanya yang Tersedia)</label>
                    <select name="id_buku" class="w-full p-2 border rounded-lg">
                        <?php 
                        $bks = mysqli_query($conn, "SELECT * FROM buku WHERE status='Tersedia'");
                        while($b = mysqli_fetch_assoc($bks)) echo "<option value='".$b['id']."'>".$b['judul']."</option>";
                        ?>
                    </select>
                    
                    <button type="submit" name="pinjam" class="w-full bg-amber-500 text-white py-2 rounded-lg font-bold">Proses Pinjam</button>
                </form>
            </div>

            <div class="col-span-2 bg-white rounded-xl shadow-sm border overflow-hidden">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-100 border-b">
                        <tr>
                            <th class="px-4 py-3">Peminjam</th>
                            <th class="px-4 py-3">Buku</th>
                            <th class="px-4 py-3">Tgl Pinjam</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($transaksi)): ?>
                        <tr class="border-b">
                            <td class="px-4 py-3"><?= $row['nama']; ?></td>
                            <td class="px-4 py-3"><?= $row['judul']; ?></td>
                            <td class="px-4 py-3"><?= $row['tgl_pinjam']; ?></td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded text-xs font-bold <?= $row['status_transaksi'] == 'Pinjam' ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600' ?>">
                                    <?= $row['status_transaksi']; ?>
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <?php if($row['status_transaksi'] == 'Pinjam'): ?>
                                    <a href="transaksi.php?kembali=<?= $row['id_transaksi']; ?>&id_buku=<?= $row['id_buku']; ?>" class="text-indigo-600 font-bold hover:underline">Kembalikan</a>
                                <?php else: ?>
                                    <span class="text-slate-400">Selesai (<?= $row['tgl_kembali']; ?>)</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>