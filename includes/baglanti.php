<?php
// PDO ile veritabanına bağlanır. Diğer dosyalar $db değişkenini kullanır.

try {
    $db = new PDO(
        'mysql:host=' . DB_SUNUCU . ';dbname=' . DB_ADI . ';charset=utf8mb4',
        DB_KULLANICI,
        DB_SIFRE,
        [
            // Hatalı sorgu sessizce geçmesin, hata versin
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            // Satırlar sütun adıyla gelsin: $kitap['ad']
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            // ? işaretlerini veritabanının kendisi doldursun
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $hata) {
    http_response_code(500);
    exit('Veritabanına bağlanılamadı. XAMPP panelinde MySQL çalışıyor mu, '
        . DB_ADI . ' veritabanı kuruldu mu ve includes/ayarlar.php doğru mu, kontrol edin.');
}
