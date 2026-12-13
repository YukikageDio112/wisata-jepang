DROP DATABASE IF EXISTS wisata_jepang;
CREATE DATABASE wisata_jepang CHARACTER SET utf8mb4;
USE wisata_jepang;
CREATE TABLE admin (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) UNIQUE NOT NULL, password VARCHAR(255) NOT NULL);
CREATE TABLE destinasi (id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL, kota VARCHAR(60) NOT NULL, kategori VARCHAR(40) NOT NULL, deskripsi TEXT NOT NULL, harga INT UNSIGNED NOT NULL DEFAULT 0, agensi VARCHAR(100) NOT NULL, gambar VARCHAR(100) NOT NULL DEFAULT 'sakura.svg');
INSERT INTO admin (username, password) VALUES ('admin', '$2y$10$Kq7vN2xLm9PtR4sWc8YbHeYbQ/UaI8E3l/qQvh13CtvQ9b8aE57lW');
INSERT INTO destinasi (nama, kota, kategori, deskripsi, harga, agensi) VALUES
('Fushimi Inari Taisha','Kyoto','Kuil','Kuil Shinto yang terkenal dengan ribuan gerbang torii merah di lereng gunung.',0,'Sakura Tour (contoh)'),
('Senso-ji','Tokyo','Kuil','Kuil Buddha tertua di Tokyo, berada di kawasan Asakusa.',0,'Hanami Travel (contoh)'),
('Kastil Osaka','Osaka','Sejarah','Kastil bersejarah yang dikelilingi parit dan taman luas.',1200,'Fuji Trip (contoh)'),
('Gunung Fuji','Yamanashi','Alam','Gunung tertinggi di Jepang (3.776 m). Musim pendakian resmi sekitar Juli sampai awal September. Harga yang tertera untuk pendakian.',4000,'Fuji Trip (contoh)'),
('Taman Nara','Nara','Alam','Taman luas tempat rusa berkeliaran bebas, dekat kuil Todai-ji.',0,'Sakura Tour (contoh)');
UPDATE destinasi SET gambar='torii.svg' WHERE nama='Fushimi Inari Taisha';
UPDATE destinasi SET gambar='kuil.svg' WHERE nama='Senso-ji';
UPDATE destinasi SET gambar='kastil.svg' WHERE nama='Kastil Osaka';
UPDATE destinasi SET gambar='fuji.svg' WHERE nama='Gunung Fuji';
UPDATE destinasi SET gambar='nara.svg' WHERE nama='Taman Nara';
