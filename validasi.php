<?php
function teksInput($sumber, $kunci) { 
    $nilai = $sumber[$kunci] ?? '';
    return is_string($nilai) ? trim($nilai) : ''; 
}
function validasiMahasiswa($data) { 
    $pesan = [];
    if (preg_match('/^[0-9]{8}$/D', $data['nim']) !== 1) { 
        $pesan[] = 'NIM harus tepat 8 digit angka.';
    }
    if ($data['nama'] === '' || mb_strlen($data['nama'], 'UTF-8') > 100) { 
        $pesan[] = 'Nama wajib diisi dan maksimal 100 karakter.';
    }
    if (!in_array($data['prodi'], ['Informatika', 'Sistem Informasi'], true)) { 
        $pesan[] = 'Pilih program studi yang tersedia.';
    }
    return $pesan; 
}