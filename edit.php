<?php
require_once __DIR__ . '/validasi.php'; 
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
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage()); 
    exit('Data belum dapat dibaca.'); 
}
if ($data === null) {
    http_response_code(404);
    exit('Mahasiswa tidak ditemukan.'); 
}
$pesan = []; 
if ($isPost) {
    foreach (['nim', 'nama', 'prodi'] as $kolom) { 
        $data[$kolom] = teksInput($_POST, $kolom); 
    }
    $pesan = validasiMahasiswa($data); 
    if ($pesan === []) {
        try {
            $jumlah = ubahMahasiswa($koneksi, $id, $data); 
            $status = $jumlah > 0 ? 'diubah' : 'tetap';
            header('Location: index.php?status=' . $status, true, 303); 
            exit;
        } catch (mysqli_sql_exception $e) { 
            error_log($e->getMessage()); 
            $pesan[] = $e->getCode() === 1062 
                ? 'NIM sudah terdaftar.'
                : 'Perubahan belum dapat disimpan.'; 
        }
    } 
}
$judul = 'Ubah Mahasiswa'; 
include __DIR__ . '/header.php'; 
include __DIR__ . '/menu.php'; 
?>

<main>
<?php foreach ($pesan as $teks) { ?>
<p><?= htmlspecialchars($teks, ENT_QUOTES, 'UTF-8') ?></p> 
<?php } ?>
<form action="edit.php" method="post">
    <input type="hidden" name="id" value="<?= $id ?>"> 
    <p>NIM <input name="nim" pattern="[0-9]{8}" required
        value="<?= htmlspecialchars($data['nim'], ENT_QUOTES, 'UTF-8') ?>"></p> 
    <p>Nama <input name="nama" maxlength="100" required
        value="<?= htmlspecialchars($data['nama'], ENT_QUOTES, 'UTF-8') ?>"></p>
    <p>Prodi <select name="prodi" required>
        <?php foreach (['Informatika', 'Sistem Informasi'] as $prodi) { ?>
        <option value="<?= $prodi ?>"
            <?= $data['prodi'] === $prodi ? 'selected' : '' ?>>
            <?= $prodi ?>
        </option>
        <?php } ?>
    </select></p>
    <button type="submit">Simpan perubahan</button>
    <a href="index.php">Batal</a>
</form>
</main>
<?php include __DIR__ . '/footer.php'; ?>