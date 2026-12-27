<?php
require 'includes/baslat.php';
giris_gerekli();

$kitap = sorgu($db, 'SELECT * FROM kitaplar WHERE id = ?', [(int) gelen($_GET, 'id')])->fetch();
if (!$kitap) {
    mesaj_birak('Bu kitap kayıtlarda yok.', 'danger');
    yonlendir('kitaplar.php');
}

$gecmis = gecikmeleri_hesapla(sorgu(
    $db,
    ODUNC_SORGUSU . ' WHERE o.kitap_id = ? ORDER BY o.iade_tarihi IS NOT NULL, o.odunc_tarihi DESC, o.id DESC',
    [$kitap['id']]
)->fetchAll());

// Kitap şu an bir üyedeyse o kayıt en üsttedir
$acikKayit = $gecmis && $gecmis[0]['iade_tarihi'] === null ? $gecmis[0] : null;
$gecikme = $acikKayit ? $acikKayit['gecikme'] : 0;

$gecmisTuru = 'kitap';
$baslik = $kitap['ad'];
$aktif = 'kitaplar.php';
require 'includes/ust.php';
?>
<header class="kap kitap-basi">
    <div class="kapak-yeri">
        <?php kapak_yaz($kitap['ad'], $kitap['yazar'], $kitap['kitap_no'], $kitap['kapak']); ?>
        <?php if ($gecikme > 0): ?>
            <span class="ayrac"><strong><?= $gecikme ?></strong> gün <span class="visually-hidden">gecikti</span></span>
        <?php endif; ?>
    </div>
    <div>
        <h1><?= e($kitap['ad']) ?></h1>
        <p class="yazar"><?= e($kitap['yazar']) ?></p>
        <dl class="satirli bilgi">
            <div><dt>Kitap no</dt><dd><?= e($kitap['kitap_no']) ?></dd></div>
            <div><dt>Raf</dt><dd><?= $kitap['raf'] !== '' ? e($kitap['raf']) : 'Yazılmamış' ?></dd></div>
            <div><dt>Durum</dt><dd><?= $acikKayit ? e($acikKayit['ad_soyad']) . ' adlı üyede' : 'Rafta' ?></dd></div>
            <?php if ($acikKayit): ?>
                <div><dt>Son iade tarihi</dt><dd><?= tarih_yaz($acikKayit['son_tarih']) ?></dd></div>
            <?php endif; ?>
        </dl>
        <div class="dugmeler">
            <?php if ($acikKayit): ?>
                <a class="btn btn-koyu" href="iade.php?kitap=<?= e($kitap['kitap_no']) ?>">İade al</a>
            <?php else: ?>
                <a class="btn btn-koyu" href="odunc.php?kitap=<?= e($kitap['kitap_no']) ?>">Ödünç ver</a>
            <?php endif; ?>
            <a class="btn btn-cizgi" href="kitap_form.php?id=<?= $kitap['id'] ?>">Düzenle</a>
        </div>
    </div>
</header>
<section class="kap bolum" aria-labelledby="gecmis-baslik">
    <div class="bolum-basi"><h2 id="gecmis-baslik"><?= simge('yildiz') ?> Ödünç geçmişi</h2></div>
    <?php if ($gecmis): ?>
        <?php require 'includes/gecmis_tablosu.php'; ?>
    <?php else: ?>
        <p class="bos">Bu kitap henüz ödünç verilmedi.</p>
    <?php endif; ?>
</section>
<?php require 'includes/alt.php'; ?>
