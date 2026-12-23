<?php
require_once __DIR__ . '/crud.php';
$isPost = ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST'; 
$id = bacaId($isPost ? $_POST : $_GET);
if ($id === false) {
    http_response_code(400); 
    exit('ID tidak valid.'); 
}
require __DIR__ . '/koneksi.php'; 
try {
    $data = ambilMahasiswa($koneksi, $id); 
    if ($data === null) {
        http_response_code(404);
        exit('Mahasiswa tidak ditemukan.'); 
    }
    if ($isPost) {
        $jumlah = hapusMahasiswa($koneksi, $id);
        $status = $jumlah === 1 ? 'dihapus' : 'tidak_ada'; 
        header('Location: index.php?status=' . $status, true, 303); 
        exit;
    }
} catch (mysqli_sql_exception $e) { 
    error_log($e->getMessage());
    exit('Proses hapus belum dapat dijalankan.'); 
}
$judul = 'Konfirmasi Hapus'; 
include __DIR__ . '/header.php'; 
include __DIR__ . '/menu.php'; 
?>
<main>
<p>Hapus <?= htmlspecialchars($data['nama'], ENT_QUOTES, 'UTF-8') ?>, 
   NIM <?= htmlspecialchars($data['nim'], ENT_QUOTES, 'UTF-8') ?>?</p> 
<form action="hapus.php" method="post">
    <input type="hidden" name="id" value="<?= $id ?>"> 
    <button type="submit">Ya, hapus</button>
    <a href="index.php">Batal</a> 
</form>
</main>
<?php include __DIR__ . '/footer.php'; ?>