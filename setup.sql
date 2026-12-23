CREATE DATABASE IF NOT EXISTS latihan_web2_p09 
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci; 

USE latihan_web2_p09;

CREATE TABLE mahasiswa (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, 
    nim VARCHAR(8) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL, 
    prodi VARCHAR(100) NOT NULL 
);

SHOW TABLES;

DESCRIBE mahasiswa;

SELECT COUNT(*) FROM mahasiswa m;

INSERT INTO mahasiswa (nim, nama, prodi) VALUES 
('00260123', 'Nadia', 'Informatika'), 
('00260124', 'Bima', 'Informatika'),
('00260125', 'Citra', 'Sistem Informasi');

SELECT id, nim, nama, prodi FROM mahasiswa ORDER BY nim;
SELECT nim, nama FROM mahasiswa ORDER BY nama; 

SELECT nim, nama, prodi
FROM mahasiswa
WHERE prodi = 'Informatika' 
ORDER BY nim;