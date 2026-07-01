CREATE DATABASE IF NOT EXISTS db_event_management;
USE db_event_management;

-- ===========================
-- TABEL USERS
-- ===========================

CREATE TABLE users(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ===========================
-- TABEL EVENT
-- ===========================

CREATE TABLE event_registration(

    id_pendaftaran BIGINT PRIMARY KEY,

    nama_peserta VARCHAR(100) NOT NULL,

    email VARCHAR(100) NOT NULL,

    no_hp VARCHAR(20) NOT NULL,

    nama_event VARCHAR(100) NOT NULL,

    kategori VARCHAR(100) NOT NULL,

    tanggal_event DATE NOT NULL,

    status ENUM('Pending','Lunas')
    DEFAULT 'Pending',

    bukti VARCHAR(255),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);