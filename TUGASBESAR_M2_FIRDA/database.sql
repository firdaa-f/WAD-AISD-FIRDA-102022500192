CREATE DATABASE IF NOT EXISTS db_tugas_akhir;
USE db_tugas_akhir;

CREATE TABLE IF NOT EXISTS topik (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nama_topik  VARCHAR(150) NOT NULL,
    bidang_ilmu VARCHAR(100) NOT NULL,
    kata_kunci  VARCHAR(200) NOT NULL,
    deskripsi   TEXT NOT NULL,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO topik (nama_topik, bidang_ilmu, kata_kunci, deskripsi) VALUES
('Artificial Intelligence', 'Teknologi Informasi', 'AI, Machine Learning', 'Penerapan AI dalam penelitian.'),
('Database', 'Sistem Informasi', 'SQL, Database', 'Pengelolaan data menggunakan database.');
