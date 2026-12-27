<?php
// Kitap kapakları.
// assets/kapaklar/ içindeki çizimlerde yazı yoktur; kitabın adını ve yazarını program üstüne yazar.
// Çizimi olmayan (yeni eklenen) kitap, numarasına göre seçilen düz renkli bir kapak alır.
// Görevli kitap formundan bir görsel yüklediyse onların yerine o görsel gösterilir.

const KAPAK_KLASORU = __DIR__ . '/../assets/kapaklar/yuklenen/';
const KAPAK_TURLERI = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
const EN_BUYUK_KAPAK = 5; // MB

// Kitap adı => [resim dosyası, yazı biçimi, yazı rengi]
const KAPAKLAR = [
    'Kürk Mantolu Madonna' => ['kurk-mantolu-madonna', 'serif', '#fbeedd'],
    'Suç ve Ceza' => ['suc-ve-ceza', 'kalin', '#1d1d1b'],
    'İnce Memed 1' => ['ince-memed-1', 'kalin', '#1d1d1b'],
    'İnce Memed 2' => ['ince-memed-2', 'kalin', '#f6efe0'],
    'Tutunamayanlar' => ['tutunamayanlar', 'serif', '#1d1d1b'],
    'Tehlikeli Oyunlar' => ['tehlikeli-oyunlar', 'kalin orta', '#fbeedd'],
    'Saatleri Ayarlama Enstitüsü' => ['saatleri-ayarlama-enstitusu', 'serif', '#1d1d1b'],
    'Huzur' => ['huzur', 'italik', '#f0d6a0'],
    'Beş Şehir' => ['bes-sehir', 'serif', '#0f5148'],
    'Çalıkuşu' => ['calikusu', 'italik', '#3f1f14'],
    'Yaprak Dökümü' => ['yaprak-dokumu', 'serif', '#fbe3b4'],
    'Aşk-ı Memnu' => ['ask-i-memnu', 'italik', '#f4eada'],
    'Sinekli Bakkal' => ['sinekli-bakkal', 'serif', '#4b2110'],
    'Kuyucaklı Yusuf' => ['kuyucakli-yusuf', 'serif', '#f3ecd0'],
    'İçimizdeki Şeytan' => ['icimizdeki-seytan', 'kalin', '#f04a43'],
    'Dokuzuncu Hariciye Koğuşu' => ['dokuzuncu-hariciye-kogusu', 'serif', '#1f4a40'],
    'Fatih-Harbiye' => ['fatih-harbiye', 'kalin', '#fff6e6'],
    'Kara Kitap' => ['kara-kitap', 'serif', '#ffd34f'],
    'Benim Adım Kırmızı' => ['benim-adim-kirmizi', 'serif', '#f9dfa4'],
    'Memleketimden İnsan Manzaraları' => ['memleketimden-insan-manzaralari', 'kalin', '#b5170f'],
    'Otuz Beş Yaş' => ['otuz-bes-yas', 'serif', '#1d1d1b'],
    'Bütün Şiirleri' => ['butun-siirleri', 'kalin', '#ffffff'],
    'Küçük Prens' => ['kucuk-prens', 'italik', '#ffd15c'],
    'Şeker Portakalı' => ['seker-portakali', 'kalin', '#fff3d8'],
    'Momo' => ['momo', 'kalin', '#ffe08a'],
    'Charlie\'nin Çikolata Fabrikası' => ['charlienin-cikolata-fabrikasi', 'kalin', '#ffe08a'],
    'Pinokyo' => ['pinokyo', 'kalin', '#6b1d10'],
    'Nutuk' => ['nutuk', 'serif orta', '#fbe9cc'],
    'İmparatorluğun En Uzun Yüzyılı' => ['imparatorlugun-en-uzun-yuzyili', 'serif', '#6b1526'],
    'Kozmos' => ['kozmos', 'kalin orta', '#ffffff'],
    'Zamanın Kısa Tarihi' => ['zamanin-kisa-tarihi', 'serif orta', '#dccbff'],
    'Sefiller' => ['sefiller', 'serif', '#fbeedd'],
    'Savaş ve Barış' => ['savas-ve-baris', 'serif', '#13202e'],
    'Anna Karenina' => ['anna-karenina', 'italik', '#fbeedd'],
    'Dönüşüm' => ['donusum', 'kalin orta', '#1d1d1b'],
    'Yabancı' => ['yabanci', 'serif', '#1d1d1b'],
    '1984' => ['1984', 'kalin orta', '#ee2f2a'],
    'Hayvan Çiftliği' => ['hayvan-ciftligi', 'kalin', '#1d1d1b'],
    'Satranç' => ['satranc', 'serif', '#1d1d1b'],
    'Simyacı' => ['simyaci', 'italik', '#3c1c06'],
];

// Kapağı sayfaya yazar. Kitabın adı kapağın yanında ayrıca yazdığı için
// kapak süs sayılır ve ekran okuyucular onu atlar (aria-hidden).
function kapak_yaz(string $ad, string $yazar, string $kitapNo, string $yuklenen = ''): void
{
    if (kapak_var($yuklenen)) {
        ?>
        <div class="kapak" aria-hidden="true"><img src="<?= kapak_adresi($yuklenen) ?>" alt=""></div>
        <?php
        return;
    }

    [$resim, $bicim, $renk] = KAPAKLAR[$ad] ?? ['', 'serif', ''];

    // Uzun ad ve uzun kelime kapağa sığsın diye yazı küçülür (kapak genişliğinin yüzdesi)
    $enUzunKelime = max(array_map('mb_strlen', preg_split('/[\s-]+/u', $ad)));
    $enBuyuk = $enUzunKelime === mb_strlen($ad) ? 28 : 18; // tek kelimelik adlar daha büyük yazılır
    $punto = round(max(8, min($enBuyuk, 138 / $enUzunKelime, 270 / mb_strlen($ad))), 1);
    ?>
    <div class="kapak <?= $bicim ?> <?= $resim === '' ? 'renk-' . ((int) substr($kitapNo, 2) % 7) : '' ?>"
         style="--punto: <?= $punto ?><?= $renk !== '' ? '; --yazi: ' . $renk : '' ?>" aria-hidden="true">
        <?php if ($resim !== ''): ?>
            <img src="assets/kapaklar/<?= $resim ?>.webp" width="480" height="720" alt="">
        <?php else: ?>
            <svg viewBox="0 0 100 150"><use href="assets/simgeler.svg#kapak-susu"></use></svg>
        <?php endif; ?>
        <p class="kapak-adi"><?= e($ad) ?></p>
        <p class="kapak-yazari"><?= e($yazar) ?></p>
    </div>
    <?php
}

function kapak_var(string $dosyaAdi): bool
{
    return $dosyaAdi !== '' && is_file(KAPAK_KLASORU . $dosyaAdi);
}

function kapak_adresi(string $dosyaAdi): string
{
    return 'assets/kapaklar/yuklenen/' . e($dosyaAdi);
}

// Formdan gelen dosyanın türü. Dosyanın adına değil içine bakılır:
// adı resim.jpg olan ama resim olmayan bir dosya kabul edilmez.
function kapak_turu(array $dosya): string
{
    $bilgi = @getimagesize($dosya['tmp_name']);

    return KAPAK_TURLERI[$bilgi[2] ?? 0] ?? '';
}

// Yüklenen dosyada sorun varsa nedenini, yoksa boş metin döndürür.
function kapak_hatasi(array $dosya): string
{
    if (in_array($dosya['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
        return 'Görsel çok büyük. Sunucu en çok ' . ini_get('upload_max_filesize') . 'B kabul ediyor.';
    }
    if ($dosya['error'] !== UPLOAD_ERR_OK) {
        return 'Görsel yüklenemedi, yeniden deneyin.';
    }
    if ($dosya['size'] > EN_BUYUK_KAPAK * 1024 * 1024) {
        return 'Görsel çok büyük, en çok ' . EN_BUYUK_KAPAK . ' MB olabilir.';
    }
    if (kapak_turu($dosya) === '') {
        return 'Bu dosya bir görsel değil. JPG, PNG ya da WebP seçin.';
    }

    return '';
}

// Görseli klasöre taşır ve yeni adını döndürür. Klasöre yazılamıyorsa boş metin döner.
// Adı program verir; kullanıcının dosya adı kullanılmaz, böylece iki kapak birbirini ezmez.
function kapak_kaydet(array $dosya): string
{
    $yeniAd = bin2hex(random_bytes(8)) . '.' . kapak_turu($dosya);

    return @move_uploaded_file($dosya['tmp_name'], KAPAK_KLASORU . $yeniAd) ? $yeniAd : '';
}

function kapak_sil(string $dosyaAdi): void
{
    if (kapak_var($dosyaAdi)) {
        unlink(KAPAK_KLASORU . $dosyaAdi);
    }
}
