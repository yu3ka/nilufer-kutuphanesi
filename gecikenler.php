<?php
require 'includes/baslat.php';
giris_gerekli();

// En eski son iade tarihi başta, yani en çok geciken en üstte
$satirlar = gecikmeleri_hesapla(sorgu(
    $db,
    ODUNC_SORGUSU . ' WHERE o.iade_tarihi IS NULL AND o.son_tarih < ? ORDER BY o.son_tarih, u.ad_soyad',
    [bugun()]
)->fetchAll());
$toplamCeza = array_sum(array_column($satirlar, 'ceza'));

$baslik = 'Gecikenler';
$aktif = 'gecikenler.php';
require 'includes/ust.php';
?>
<header class="kap sayfa-basi">
    <div>
        <h1>Geciken <em>kitaplar.</em></h1>
        <?php if ($satirlar): ?>
            <p><?= count($satirlar) ?> kitap gecikmiş. Hepsi bugün iade edilse toplam ceza <?= $toplamCeza ?> TL olur.</p>
        <?php else: ?>
            <p class="bos">Geciken kitap yok. Süresi dolan kitaplar burada kendiliğinden listelenir.</p>
        <?php endif; ?>
    </div>
    <img class="kolaj" src="assets/gorseller/gecikenler.webp" width="900" height="600" alt="">
</header>
<?php if ($satirlar): ?>
    <div class="kap bolum">
        <?php require 'includes/geciken_tablosu.php'; ?>
    </div>
<?php endif; ?>
<?php require 'includes/alt.php'; ?>
