<?php

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); 
    $host = '127.0.0.1';
    $user = 'root';     // Contoh akun lokal; sesuaikan. 
    $password = '';     // Contoh XAMPP lokal; sesuaikan. 
    $database = 'latihan_web2_p09';
    $port = 3309;

    try {
        $koneksi = mysqli_connect($host, $user, $password, $database, $port); 
        mysqli_set_charset($koneksi, 'utf8mb4');        
    } catch (mysqli_sql_exception $e) { 
        error_log($e->getMessage()); 
        http_response_code(500);
        exit('Koneksi database gagal. Periksa konfigurasi lokal.'); 
}