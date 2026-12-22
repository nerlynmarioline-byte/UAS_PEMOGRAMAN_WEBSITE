CREATE DATABASE IF NOT EXISTS db_pengaduan_mahasiswa
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE db_pengaduan_mahasiswa;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    nim VARCHAR(30) DEFAULT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('mahasiswa', 'admin') NOT NULL DEFAULT 'mahasiswa',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_nim (nim)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    deskripsi TEXT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    judul VARCHAR(150) NOT NULL,
    deskripsi TEXT NOT NULL,
    foto_bukti VARCHAR(255) DEFAULT NULL,
    status ENUM('Pending', 'Diproses', 'Selesai') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_complaint_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_complaint_category FOREIGN KEY (category_id)
        REFERENCES categories(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS responses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    complaint_id INT NOT NULL,
    admin_id INT NOT NULL,
    tanggapan TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_response_complaint FOREIGN KEY (complaint_id)
        REFERENCES complaints(id) ON DELETE CASCADE,
    CONSTRAINT fk_response_admin FOREIGN KEY (admin_id)
        REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO categories (nama_kategori, deskripsi)
SELECT * FROM (
    SELECT 'Fasilitas Kampus', 'Pengaduan mengenai fasilitas kampus'
    UNION ALL SELECT 'Pelayanan Akademik', 'Pengaduan mengenai pelayanan akademik'
    UNION ALL SELECT 'Kebersihan', 'Pengaduan mengenai kebersihan lingkungan'
    UNION ALL SELECT 'Keamanan', 'Pengaduan mengenai keamanan kampus'
    UNION ALL SELECT 'Teknologi dan Jaringan', 'Pengaduan mengenai jaringan dan teknologi'
) AS initial_categories
WHERE NOT EXISTS (SELECT 1 FROM categories);
