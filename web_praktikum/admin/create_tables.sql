-- create_tables.sql
-- 1) Buat database lalu gunakan:
--    CREATE DATABASE whiteglow_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
--    USE whiteglow_db;
-- 2) Jalankan perintah-perintah berikut:

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  fullname VARCHAR(255) DEFAULT 'Admin'
);

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  price INT NOT NULL,
  description TEXT,
  image VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Masukkan akun admin (username: whiteglow, password: 2025)
INSERT INTO users (username, password, fullname) VALUES
('whiteglow', '2025', 'WhiteGlow Admin');

-- Contoh data produk
INSERT INTO products (name, price, description, image) VALUES
('Radiant Glow Serum', 89000, 'Serum untuk mencerahkan kulit dan memberikan efek glowing natural.', 'assets/radiant_glow_serum.png'),
('Gentle Foaming Cleanser', 59000, 'Pembersih wajah lembut, cocok untuk semua jenis kulit.', 'assets/gentle_foaming_cleanser.png');
