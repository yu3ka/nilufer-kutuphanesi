-- Nilüfer Kütüphanesi veritabanı
--
-- Kurulum: phpMyAdmin'de önce boş bir "nilufer_kutuphanesi" veritabanı oluşturun
-- (karşılaştırma: utf8mb4_turkish_ci), sonra bu dosyayı o veritabanına içe aktarın.
--
-- DİKKAT: Dosya tabloları silip örnek kayıtlarla yeniden kurar.
-- Gerçek kayıt girilmiş bir veritabanına içe aktarmayın.

SET NAMES utf8mb4 COLLATE utf8mb4_turkish_ci;

DROP TABLE IF EXISTS oduncler;
DROP TABLE IF EXISTS kitaplar;
DROP TABLE IF EXISTS uyeler;
DROP TABLE IF EXISTS gorevliler;

-- Programa giriş yapan kütüphane görevlileri
CREATE TABLE gorevliler (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kullanici_adi VARCHAR(50) NOT NULL UNIQUE,
    ad_soyad VARCHAR(100) NOT NULL,
    sifre VARCHAR(255) NOT NULL              -- şifrenin kendisi değil, özeti (hash)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

CREATE TABLE uyeler (
    id INT AUTO_INCREMENT PRIMARY KEY,
    uye_no VARCHAR(10) NOT NULL UNIQUE,      -- 033 gibi, baştaki sıfır kaybolmasın diye metin
    ad_soyad VARCHAR(100) NOT NULL,
    grup VARCHAR(20) NOT NULL,               -- Öğrenci, Emekli, Diğer
    telefon VARCHAR(20) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

CREATE TABLE kitaplar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kitap_no VARCHAR(10) NOT NULL UNIQUE,    -- K-1021 gibi, her numara raftaki tek bir kitaptır
    ad VARCHAR(150) NOT NULL,
    yazar VARCHAR(100) NOT NULL,
    raf VARCHAR(10) NOT NULL DEFAULT '',
    kapak VARCHAR(60) NOT NULL DEFAULT ''    -- yüklenen kapak görselinin dosya adı, yüklenmediyse boş
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- Üye ile kitabı birbirine bağlayan tablo. iade_tarihi boşsa kitap hâlâ üyededir.
CREATE TABLE oduncler (
    id INT AUTO_INCREMENT PRIMARY KEY,
    uye_id INT NOT NULL,
    kitap_id INT NOT NULL,
    odunc_tarihi DATE NOT NULL,
    son_tarih DATE NOT NULL,
    iade_tarihi DATE NULL,
    ceza INT NULL,                           -- TL, iade anında yazılır
    INDEX (iade_tarihi, son_tarih),
    FOREIGN KEY (uye_id) REFERENCES uyeler (id),
    FOREIGN KEY (kitap_id) REFERENCES kitaplar (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- Kullanıcı adı: ayse   Şifre: nilufer123
INSERT INTO gorevliler (kullanici_adi, ad_soyad, sifre) VALUES
('ayse', 'Ayşe Demir', '$2y$10$Jlqs3NbURpZ8zqXhUp.mbu9aiuiuunCE9DzPP8kNp6zlE2sIsV4Bu');

-- Üyelerin adları ve telefonları hayalidir.
INSERT INTO uyeler (id, uye_no, ad_soyad, grup, telefon) VALUES
(1, '033', 'Halil Aksoy', 'Emekli', '0500 000 00 33'),
(2, '145', 'Elif Yıldız', 'Öğrenci', '0500 000 01 45'),
(3, '012', 'Nermin Çetin', 'Emekli', '0500 000 00 12'),
(4, '027', 'İsmail Koç', 'Emekli', '0500 000 00 27'),
(5, '048', 'Şükran Öztürk', 'Emekli', '0500 000 00 48'),
(6, '056', 'Mert Arslan', 'Öğrenci', '0500 000 00 56'),
(7, '071', 'Zeynep Kurt', 'Öğrenci', '0500 000 00 71'),
(8, '089', 'Hüseyin Güneş', 'Emekli', '0500 000 00 89'),
(9, '102', 'Defne Şahin', 'Öğrenci', '0500 000 01 02'),
(10, '118', 'Emre Polat', 'Öğrenci', '0500 000 01 18'),
(11, '133', 'Gülsüm Yavuz', 'Emekli', '0500 000 01 33'),
(12, '167', 'Çağla Erdem', 'Öğrenci', '0500 000 01 67'),
(13, '189', 'Osman Tekin', 'Emekli', '0500 000 01 89'),
(14, '208', 'Ece Aydın', 'Öğrenci', '0500 000 02 08'),
(15, '221', 'Kerem Doğan', 'Öğrenci', '0500 000 02 21'),
(16, '246', 'Sevim Kaplan', 'Emekli', '0500 000 02 46'),
(17, '275', 'Irmak Bulut', 'Öğrenci', '0500 000 02 75'),
(18, '290', 'Rıza Özdemir', 'Diğer', '0500 000 02 90'),
(19, '314', 'Ümran Ateş', 'Diğer', '0500 000 03 14'),
(20, '356', 'Yusuf Kara', 'Öğrenci', '0500 000 03 56');

INSERT INTO kitaplar (id, kitap_no, ad, yazar, raf) VALUES
(1, 'K-1021', 'Kürk Mantolu Madonna', 'Sabahattin Ali', 'A-2'),
(2, 'K-0877', 'Suç ve Ceza', 'Fyodor Dostoyevski', 'B-1'),
(3, 'K-0012', 'İnce Memed 1', 'Yaşar Kemal', 'A-4'),
(4, 'K-0013', 'İnce Memed 2', 'Yaşar Kemal', 'A-4'),
(5, 'K-0045', 'Tutunamayanlar', 'Oğuz Atay', 'A-1'),
(6, 'K-0046', 'Tehlikeli Oyunlar', 'Oğuz Atay', 'A-1'),
(7, 'K-0102', 'Saatleri Ayarlama Enstitüsü', 'Ahmet Hamdi Tanpınar', 'A-3'),
(8, 'K-0103', 'Huzur', 'Ahmet Hamdi Tanpınar', 'A-3'),
(9, 'K-0104', 'Beş Şehir', 'Ahmet Hamdi Tanpınar', 'D-1'),
(10, 'K-0150', 'Çalıkuşu', 'Reşat Nuri Güntekin', 'A-2'),
(11, 'K-0151', 'Yaprak Dökümü', 'Reşat Nuri Güntekin', 'A-2'),
(12, 'K-0178', 'Aşk-ı Memnu', 'Halit Ziya Uşaklıgil', 'A-3'),
(13, 'K-0190', 'Sinekli Bakkal', 'Halide Edib Adıvar', 'A-1'),
(14, 'K-0204', 'Kuyucaklı Yusuf', 'Sabahattin Ali', 'A-2'),
(15, 'K-0205', 'İçimizdeki Şeytan', 'Sabahattin Ali', 'A-2'),
(16, 'K-0230', 'Dokuzuncu Hariciye Koğuşu', 'Peyami Safa', 'A-3'),
(17, 'K-0231', 'Fatih-Harbiye', 'Peyami Safa', 'A-3'),
(18, 'K-0260', 'Kara Kitap', 'Orhan Pamuk', 'A-4'),
(19, 'K-0261', 'Benim Adım Kırmızı', 'Orhan Pamuk', 'A-4'),
(20, 'K-0300', 'Memleketimden İnsan Manzaraları', 'Nâzım Hikmet', 'C-1'),
(21, 'K-0310', 'Otuz Beş Yaş', 'Cahit Sıtkı Tarancı', 'C-1'),
(22, 'K-0325', 'Bütün Şiirleri', 'Orhan Veli Kanık', 'C-1'),
(23, 'K-0400', 'Küçük Prens', 'Antoine de Saint-Exupéry', 'E-1'),
(24, 'K-0401', 'Şeker Portakalı', 'José Mauro de Vasconcelos', 'E-1'),
(25, 'K-0402', 'Momo', 'Michael Ende', 'E-1'),
(26, 'K-0403', 'Charlie''nin Çikolata Fabrikası', 'Roald Dahl', 'E-2'),
(27, 'K-0404', 'Pinokyo', 'Carlo Collodi', 'E-2'),
(28, 'K-0510', 'Nutuk', 'Mustafa Kemal Atatürk', 'D-2'),
(29, 'K-0512', 'İmparatorluğun En Uzun Yüzyılı', 'İlber Ortaylı', 'D-2'),
(30, 'K-0600', 'Kozmos', 'Carl Sagan', 'D-3'),
(31, 'K-0601', 'Zamanın Kısa Tarihi', 'Stephen Hawking', 'D-3'),
(32, 'K-0700', 'Sefiller', 'Victor Hugo', 'B-2'),
(33, 'K-0701', 'Savaş ve Barış', 'Lev Tolstoy', 'B-2'),
(34, 'K-0702', 'Anna Karenina', 'Lev Tolstoy', 'B-2'),
(35, 'K-0703', 'Dönüşüm', 'Franz Kafka', 'B-3'),
(36, 'K-0704', 'Yabancı', 'Albert Camus', 'B-3'),
(37, 'K-0705', '1984', 'George Orwell', 'B-3'),
(38, 'K-0706', 'Hayvan Çiftliği', 'George Orwell', 'B-3'),
(39, 'K-0707', 'Satranç', 'Stefan Zweig', 'B-4'),
(40, 'K-0708', 'Simyacı', 'Paulo Coelho', 'B-4');

-- Müşteri dosyasındaki iki örnek kayıt. Ödünç günü, son iade tarihinden 15 gün öncesidir.
INSERT INTO oduncler (uye_id, kitap_id, odunc_tarihi, son_tarih) VALUES
(2, 1, '2026-10-13', '2026-10-28'),
(1, 2, '2026-10-18', '2026-11-02');

-- Şu an üyelerde olan diğer kitaplar. Tarihler, dosyanın içe aktarıldığı güne göre hesaplanır:
-- son iade tarihi 12 gün önce, 5 gün önce, 2 gün önce, bugün, yarın ...
INSERT INTO oduncler (uye_id, kitap_id, odunc_tarihi, son_tarih) VALUES
(8, 5, CURDATE() - INTERVAL 27 DAY, CURDATE() - INTERVAL 12 DAY),
(6, 37, CURDATE() - INTERVAL 20 DAY, CURDATE() - INTERVAL 5 DAY),
(9, 23, CURDATE() - INTERVAL 17 DAY, CURDATE() - INTERVAL 2 DAY),
(3, 10, CURDATE() - INTERVAL 15 DAY, CURDATE()),
(15, 30, CURDATE() - INTERVAL 14 DAY, CURDATE() + INTERVAL 1 DAY),
(16, 13, CURDATE() - INTERVAL 13 DAY, CURDATE() + INTERVAL 2 DAY),
(14, 35, CURDATE() - INTERVAL 9 DAY, CURDATE() + INTERVAL 6 DAY),
(14, 36, CURDATE() - INTERVAL 9 DAY, CURDATE() + INTERVAL 6 DAY),
(14, 39, CURDATE() - INTERVAL 4 DAY, CURDATE() + INTERVAL 11 DAY),
(13, 28, CURDATE() - INTERVAL 2 DAY, CURDATE() + INTERVAL 13 DAY);

-- İade edilmiş eski kayıtlar (üye ve kitap geçmişinde görünür)
INSERT INTO oduncler (uye_id, kitap_id, odunc_tarihi, son_tarih, iade_tarihi, ceza) VALUES
(2, 14, CURDATE() - INTERVAL 120 DAY, CURDATE() - INTERVAL 105 DAY, CURDATE() - INTERVAL 108 DAY, 0),
(1, 32, CURDATE() - INTERVAL 110 DAY, CURDATE() - INTERVAL 95 DAY, CURDATE() - INTERVAL 88 DAY, 20),
(6, 38, CURDATE() - INTERVAL 90 DAY, CURDATE() - INTERVAL 75 DAY, CURDATE() - INTERVAL 73 DAY, 0),
(14, 1, '2026-07-10', '2026-07-25', '2026-07-24', 0),
(8, 2, '2026-06-20', '2026-07-05', '2026-08-04', 100),
(12, 40, CURDATE() - INTERVAL 40 DAY, CURDATE() - INTERVAL 25 DAY, CURDATE() - INTERVAL 21 DAY, 5);
