<?php
require 'includes/baslat.php';

if (isset($_SESSION['gorevli'])) {
    yonlendir('index.php');
}

$hata = '';
$kullaniciAdi = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    anahtari_denetle();
    $kullaniciAdi = gelen($_POST, 'kullanici_adi');
    $sifre = is_string($_POST['sifre'] ?? null) ? $_POST['sifre'] : '';

    $gorevli = sorgu($db, 'SELECT * FROM gorevliler WHERE kullanici_adi = ?', [$kullaniciAdi])->fetch();

    // Veritabanında şifrenin özeti durur; password_verify ikisini karşılaştırır.
    if ($gorevli && password_verify($sifre, $gorevli['sifre'])) {
        session_regenerate_id(true); // Girişten sonra oturum numarası yenilenir
        $_SESSION['gorevli'] = ['id' => $gorevli['id'], 'ad_soyad' => $gorevli['ad_soyad']];
        yonlendir('index.php');
    }

    $hata = 'Kullanıcı adı ya da şifre yanlış.';
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Giriş | Nilüfer Kütüphanesi</title>
    <link rel="icon" href="assets/logo.svg" type="image/svg+xml">
    <link rel="stylesheet" href="assets/bootstrap.min.css">
    <link rel="stylesheet" href="assets/stil.css">
</head>
<body class="giris-sayfasi">
<img class="giris-resmi" src="assets/gorseller/salon.webp" width="1200" height="800" alt="">
<main>
    <p class="marka">
        <img src="assets/logo.svg" alt="" width="50" height="44">
        <span><strong>Nilüfer</strong> Kütüphanesi</span>
    </p>
    <h1>Kolay <em>gelsin.</em></h1>
    <p>Ödünç ve iade takibi için görevli girişi</p>
    <?php if ($hata !== ''): ?>
        <div class="alert alert-danger" role="alert"><?= e($hata) ?></div>
    <?php endif; ?>
    <form method="post">
        <?= anahtar_alani() ?>
        <label for="kullanici_adi">Kullanıcı adı</label>
        <input class="form-control" id="kullanici_adi" name="kullanici_adi" value="<?= e($kullaniciAdi) ?>"
               autocomplete="username" autocapitalize="none" required autofocus>
        <label for="sifre">Şifre</label>
        <input class="form-control" id="sifre" name="sifre" type="password" autocomplete="current-password" required>
        <button class="btn btn-koyu" type="submit">Giriş yap</button>
    </form>
</main>
</body>
</html>
