-- Database dibuat ulang
DROP DATABASE IF EXISTS db_crud;
CREATE DATABASE db_crud;
USE db_crud;

-- Tabel siswa (data dikosongkan)
CREATE TABLE siswa (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nis VARCHAR(20) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    kelas VARCHAR(10) NOT NULL
);

-- Tabel admin untuk login
CREATE TABLE admin (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    level VARCHAR(10) NOT NULL DEFAULT 'user'
);

-- Akun admin default: admin / admin123
INSERT INTO admin (username, password, level)
VALUES ('admin', '$2y$10$Mu.q9Lslk04pAxuq6YH9u.0nIoKQjGN9BJRxlTtdfPKz7pzQmvJHC', 'admin');