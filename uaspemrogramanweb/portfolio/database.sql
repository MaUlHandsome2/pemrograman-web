CREATE DATABASE IF NOT EXISTS db_porfolio;

USE db_porfolio;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL
);

CREATE TABLE pengalaman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(100) NOT NULL,
    keterangan TEXT NOT NULL,
    nama_file VARCHAR(255) DEFAULT NULL,
    caption VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (username, password, nama) VALUES
('admin', '$2y$10$8Qq0pD6m8QvPp8bM5z5YIeY4FQeKQf17M6t7rQq8Y3l8T7N1mJ1Q2', 'Admin');
