<?php
require_once __DIR__ . '/koneksi.php';
$sql = 'SELECT id, nim, nama, prodi FROM mahasiswa ORDER BY nim'; 
try {
    $hasil = mysqli_query($koneksi, $sql); 
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage()); 
    http_response_code(500);
    exit('Data belum dapat dibaca. Periksa tabel dan query.'); 
}
$judul = 'Daftar Mahasiswa'; 
include __DIR__ . '/header.php'; 
include __DIR__ . '/menu.php'; 
?>
<main> 
<?php
$notifikasi = [
    'ditambahkan' => 'Data berhasil ditambahkan.', 
    'diubah' => 'Data berhasil diubah.',
    'tetap' => 'Tidak ada perubahan yang tersimpan.', 
    'dihapus' => 'Data berhasil dihapus.',
    'tidak_ada' => 'Data sudah tidak tersedia.', 
];
$status = $_GET['status'] ?? '';
if (is_string($status) && isset($notifikasi[$status])) { 
    echo '<p>' . $notifikasi[$status] . '</p>';
} 
?>
<p>Jumlah mahasiswa: <?= mysqli_num_rows($hasil) ?></p>

<table border="1" cellpadding="6">
<tr><th>NIM</th><th>Nama</th><th>Program Studi</th><th>Aksi</th></tr>
<?php if (mysqli_num_rows($hasil) === 0) { ?>
<tr><td colspan="4">Belum ada data mahasiswa.</td></tr>
<?php } ?>
<?php while ($mhs = mysqli_fetch_assoc($hasil)) { ?>
<tr>
    <td><?= htmlspecialchars($mhs['nim'], ENT_QUOTES, 'UTF-8') ?></td>
    <td><?= htmlspecialchars($mhs['nama'], ENT_QUOTES, 'UTF-8') ?></td>
    <td><?= htmlspecialchars($mhs['prodi'], ENT_QUOTES, 'UTF-8') ?></td>
    <td>
        <a href="edit.php?id=<?= (int) $mhs['id'] ?>">Ubah</a> |
        <a href="hapus.php?id=<?= (int) $mhs['id'] ?>">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>
</main>
<?php
mysqli_free_result($hasil); 
mysqli_close($koneksi);
include __DIR__ . '/footer.php';