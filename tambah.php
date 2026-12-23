<?php
require_once __DIR__ . '/validasi.php';
$data = ['nim' => '', 'nama' => '', 'prodi' => '']; 
$pesan = [];
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') { 
    foreach (array_keys($data) as $kolom) { 
        $data[$kolom] = teksInput($_POST, $kolom); 
    }
    $pesan = validasiMahasiswa($data); 
    if ($pesan === []) {
        require __DIR__ . '/koneksi.php'; 
        try {
            $sql = 'INSERT INTO mahasiswa (nim, nama, prodi) VALUES (?, ?, ?)'; 
            $stmt = mysqli_prepare($koneksi, $sql);
            mysqli_stmt_bind_param($stmt, 'sss',
                $data['nim'], $data['nama'], $data['prodi']);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            mysqli_close($koneksi);
            header('Location: index.php?status=ditambahkan', true, 303); 
            exit;
        } catch (mysqli_sql_exception $e) { 
            error_log($e->getMessage()); 
            $pesan[] = $e->getCode() === 1062 
                ? 'NIM sudah terdaftar.'
                : 'Data belum dapat disimpan. Periksa log lokal.'; 
        }
    } 
}
$judul = 'Tambah Mahasiswa'; 
include __DIR__ . '/header.php'; 
include __DIR__ . '/menu.php'; 
?>

<main>
<?php if ($pesan !== []) { ?>
<ul>
<?php foreach ($pesan as $teks) { ?>
    <li><?= htmlspecialchars($teks, ENT_QUOTES, 'UTF-8') ?></li>
<?php } ?>
</ul>
<?php } ?>
<form action="tambah.php" method="post">
    <p><label>NIM
    <input name="nim" type="text" pattern="[0-9]{8}" required
        value="<?= htmlspecialchars($data['nim'], ENT_QUOTES, 'UTF-8') ?>"> 
    </label></p>
    <p><label>Nama
    <input name="nama" type="text" maxlength="100" required
        value="<?= htmlspecialchars($data['nama'], ENT_QUOTES, 'UTF-8') ?>">
    </label></p>
    <p><label>Program studi
    <select name="prodi" required>
        <option value="">Pilih prodi</option>
        <?php foreach (['Informatika', 'Sistem Informasi'] as $prodi) { ?>
        <option value="<?= $prodi ?>"
            <?= $data['prodi'] === $prodi ? 'selected' : '' ?>>
            <?= $prodi ?>
        </option>
        <?php } ?>
    </select></label></p>
    <button type="submit">Simpan</button>
</form>
</main>
<?php include __DIR__ . '/footer.php'; ?>