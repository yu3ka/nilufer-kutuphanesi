<?php
// Sayfanın üst kısmı. Çağıran sayfa önce $baslik ve $aktif değişkenlerini verir.

$gecikenSayisi = (int) sorgu(
    $db,
    'SELECT COUNT(*) FROM oduncler WHERE iade_tarihi IS NULL AND son_tarih < ?',
    [bugun()]
)->fetchColumn();

$menu = [
    'index.php' => 'Masa',
    'odunc.php' => 'Ödünç ver',
    'iade.php' => 'İade al',
    'gecikenler.php' => 'Gecikenler',
    'kitaplar.php' => 'Kitaplar',
    'uyeler.php' => 'Üyeler',
];
$mesaj = mesaj_al();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($baslik) ?> | Nilüfer Kütüphanesi</title>
    <link rel="icon" href="assets/logo.svg" type="image/svg+xml">
    <link rel="stylesheet" href="assets/bootstrap.min.css">
    <link rel="stylesheet" href="assets/stil.css">
</head>
<body>
<a class="visually-hidden-focusable atla" href="#icerik">İçeriğe geç</a>
<nav class="navbar navbar-expand-xl ust-menu" aria-label="Ana menü">
    <div class="kap">
        <a class="marka" href="index.php">
            <img src="assets/logo.svg" alt="" width="50" height="44">
            <span><strong>Nilüfer</strong> Kütüphanesi</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                aria-controls="menu" aria-expanded="false" aria-label="Menüyü aç veya kapat">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav">
                <?php foreach ($menu as $adres => $ad): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $aktif === $adres ? 'active' : '' ?>" href="<?= $adres ?>"
                            <?= $aktif === $adres ? 'aria-current="page"' : '' ?>><?= $ad ?><?php
                            if ($adres === 'gecikenler.php' && $gecikenSayisi > 0): ?>
                                <span class="sayac"><?= $gecikenSayisi ?></span><?php
                            endif; ?><?= simge('cizgi') ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <span class="bugun-yazisi"><?= simge('takvim') ?> <?= gun_ay(bugun()) ?>, <?= gun_adi(bugun()) ?></span>
            <a class="btn btn-koyu" href="cikis.php"><?= simge('cikis') ?> Çıkış yap</a>
        </div>
    </div>
</nav>
<main id="icerik">
    <?php if ($mesaj): ?>
        <div class="kap mesaj">
            <div class="alert alert-<?= e($mesaj['tur']) ?>" role="status"><?= e($mesaj['metin']) ?></div>
        </div>
    <?php endif; ?>
