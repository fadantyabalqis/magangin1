CREATE DATABASE IF NOT EXISTS monitoring_pkl;
USE monitoring_pkl;

CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50),
    password VARCHAR(255),
    role ENUM('admin', 'siswa'),
    nama_lengkap VARCHAR(100)
);

CREATE TABLE IF NOT EXISTS kegiatan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    tanggal DATE,
    deskripsi TEXT,
    status ENUM('pending', 'approved'),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Masukkan data dummy untuk testing
INSERT IGNORE INTO users (id, username, password, role, nama_lengkap) VALUES 
(1, 'admin', MD5('admin'), 'admin', 'Bapak Guru'),
(2, 'siswa1', MD5('siswa'), 'siswa', 'Budi Santoso');
