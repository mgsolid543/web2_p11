<?php
function bacaId($sumber) {
    $id = $sumber['id'] ?? '';
    if (!is_string($id)) return false;
    return filter_var($id, FILTER_VALIDATE_INT, 
        ['options' => ['min_range' => 1]]);
}
function ambilMahasiswa($koneksi, $id) {
    $sql = 'SELECT id, nim, nama, prodi FROM mahasiswa WHERE id = ?'; 
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id); 
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt); 
    $data = mysqli_fetch_assoc($hasil); 
    mysqli_stmt_close($stmt);
    return $data; 
}
function ubahMahasiswa($koneksi, $id, $data) {
    $sql = 'UPDATE mahasiswa SET nim = ?, nama = ?, prodi = ? WHERE id = ?'; 
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, 'sssi',
        $data['nim'], $data['nama'], $data['prodi'], $id); 
    mysqli_stmt_execute($stmt);
    $jumlah = mysqli_stmt_affected_rows($stmt); 
    mysqli_stmt_close($stmt);
    return $jumlah; 
}
function hapusMahasiswa($koneksi, $id) {
    $stmt = mysqli_prepare($koneksi, 'DELETE FROM mahasiswa WHERE id = ?'); 
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $jumlah = mysqli_stmt_affected_rows($stmt); 
    mysqli_stmt_close($stmt);
    return $jumlah; 
}