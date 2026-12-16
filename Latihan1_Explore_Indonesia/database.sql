CREATE DATABASE IF NOT EXISTS wisata_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE wisata_db;

CREATE TABLE IF NOT EXISTS articles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(220) NOT NULL UNIQUE,
    category VARCHAR(100) NOT NULL DEFAULT 'Wisata Alam',
    excerpt VARCHAR(300) NOT NULL,
    content LONGTEXT NOT NULL,
    image_url VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Data contoh awal (opsional, biar pas GET langsung ada isinya)
INSERT INTO articles (title, slug, category, excerpt, content, image_url) VALUES
('Sunrise di Gunung Bromo', 'sunrise-di-gunung-bromo', 'Pegunungan', 'Tips melihat matahari terbit dan lautan pasir di Bromo.', 'Gunung Bromo di Jawa Timur selalu jadi favorit untuk menikmati sunrise dengan latar Gunung Semeru.', 'images/bromo.jpg'),
('Menjelajah Kepulauan Raja Ampat', 'menjelajah-kepulauan-raja-ampat', 'Wisata Alam', 'Panduan singkat menikmati wisata bahari di Papua Barat Daya.', 'Raja Ampat terkenal dengan terumbu karang dan gugusan pulau karst yang memukau.', 'images/raja-ampat.jpg');