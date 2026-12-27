<?php
require 'includes/baslat.php';
giris_gerekli();

$hata = '';
$kitapNo = kitap_no_duzelt(gelen($_GET, 'kitap'));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    anahtari_denetle();
    $kitapNo = kitap_no_duzelt(gelen($_POST, 'kitap_no'));
    $sonuc = iade_al($db, $kitapNo);
    $hata = $sonuc['hata'];
    if ($hata === '') {
        yonlendir('iade.php?fis=' . $sonuc['id']);
    }
}

$kart = null;
$onayBekliyor = false;

if (isset($_GET['fis'])) {
    // İade tamamlandı, kartı göster
    $kart = odunc_getir($db, (int) gelen($_GET, 'fis'));
    if ($kart && $kart['iade_tarihi'] === null) {
        $kart = null; // Kitap hâlâ üyede, iade kartı yok
    }
} elseif ($kitapNo !== '' && $hata === '') {
    // Kitap numarası yazıldı: kaydı bul, onay iste
    $kart = kitabin_acik_odunc_kaydi($db, $kitapNo);
    $onayBekliyor = $kart !== null;
    if (!$kart) {
        $kitap = sorgu($db, 'SELECT ad FROM kitaplar WHERE kitap_no = ?', [$kitapNo])->fetch();
        $hata = $kitap
            ? $kitap['ad'] . ' (' . $kitapNo . ') zaten rafta görünüyor, iade edilecek kayıt yok.'
            : $kitapNo . ' numaralı kitap bulunamadı. Numarayı kontrol edin.';
    }
}

if ($kart) {
    $kart = gecikmeleri_hesapla([$kart])[0];
}
$kurallar = kurallar();
$baslik = 'İade al';
$aktif = 'iade.php';
require 'includes/ust.php';
?>
<header class="kap sayfa-basi">
    <div>
        <h1 class="tek-satir">İade <em>al.</em></h1>
        <p>İlk <?= $kurallar['ucretsiz_gun'] ?> gün gecikme ücretsiz, sonraki her gün <?= $kurallar['gunluk_ceza'] ?> TL, en çok <?= $kurallar['en_fazla_ceza'] ?> TL.</p>
        <?php if ($hata !== ''): ?>
            <div class="alert alert-danger" role="alert"><?= e($hata) ?></div>
        <?php endif; ?>
        <form class="hap hap-iade" method="get" aria-label="İade formu">
            <div class="alan">
                <div class="kutu">
                    <label for="kitap">Kitap no</label>
                    <input id="kitap" name="kitap" maxlength="10" autocomplete="off" required
                           value="<?= $kart && !$onayBekliyor ? '' : e($kitapNo) ?>" aria-describedby="kitap_ipucu"
                        <?= $onayBekliyor ? '' : 'autofocus' ?>>
                </div>
                <p class="alan-bilgi" id="kitap_ipucu">Örnek: 1021</p>
            </div>
            <button class="btn <?= $onayBekliyor ? 'btn-cizgi' : 'btn-turuncu' ?>" type="submit">Kaydı bul</button>
        </form>
    </div>
    <?php if ($kart): ?>
        <div class="<?= $onayBekliyor ? 'bekleyen-kart' : 'yeni-kart' ?>" role="status">
            <?php if (!$onayBekliyor): ?>
                <p><strong>İade alındı.</strong>
                    <?= $kart['ceza'] > 0
                        ? e($kart['ad_soyad']) . ' ' . (int) $kart['ceza'] . ' TL gecikme cezası ödeyecek.'
                        : 'Ceza yok.' ?></p>
            <?php endif; ?>
            <?php require 'includes/kart.php'; ?>
            <?php if ($onayBekliyor): ?>
                <form method="post" class="kart-onayi">
                    <?= anahtar_alani() ?>
                    <input type="hidden" name="kitap_no" value="<?= e($kart['kitap_no']) ?>">
                    <button class="btn btn-turuncu" type="submit" autofocus>İade al<?= $ceza > 0 ? ' (' . $ceza . ' TL ceza)' : '' ?></button>
                </form>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <img class="kolaj" src="assets/gorseller/iade.webp" width="900" height="600" alt="">
    <?php endif; ?>
</header>
<?php require 'includes/alt.php'; ?>
