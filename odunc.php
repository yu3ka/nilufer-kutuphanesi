<?php
require 'includes/baslat.php';
giris_gerekli();

$hata = '';
$uyeNo = uye_no_duzelt(gelen($_GET, 'uye'));
$kitapNo = kitap_no_duzelt(gelen($_GET, 'kitap'));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    anahtari_denetle();
    $uyeNo = uye_no_duzelt(gelen($_POST, 'uye_no'));
    $kitapNo = kitap_no_duzelt(gelen($_POST, 'kitap_no'));

    if ($uyeNo === '' || $kitapNo === '') {
        $hata = 'Üye numarasını ve kitap numarasını yazın.';
    } else {
        $sonuc = odunc_ver($db, $uyeNo, $kitapNo);
        $hata = $sonuc['hata'];
        if ($hata === '') {
            // Kayıttan sonra yönlendiriyoruz ki sayfa yenilenince kitap ikinci kez verilmesin.
            yonlendir('odunc.php?fis=' . $sonuc['id']);
        }
    }
}

// Az önce verilen kitabın kartı. Kitap bu arada iade edildiyse kart gösterilmez.
$kart = isset($_GET['fis']) ? odunc_getir($db, (int) gelen($_GET, 'fis')) : null;
if ($kart && $kart['iade_tarihi'] !== null) {
    $kart = null;
}
if ($kart) {
    $kart = gecikmeleri_hesapla([$kart])[0];
    $uyeNo = $kart['uye_no']; // Aynı üye ikinci kitabı alacaksa numarayı yeniden yazmasın
    $kalanHak = EN_FAZLA_KITAP - uyedeki_kitap_sayisi($db, $kart['uye_id']);
}

$kurallar = kurallar();
$baslik = 'Ödünç ver';
$aktif = 'odunc.php';
require 'includes/ust.php';
?>
<header class="kap sayfa-basi">
    <div>
        <h1 class="tek-satir">Ödünç <em>ver.</em></h1>
        <p>Kitap <?= $kurallar['odunc_suresi'] ?> gün üyede kalır. Bir üyede aynı anda en fazla <?= EN_FAZLA_KITAP ?> kitap olabilir.</p>
        <?php if ($hata !== ''): ?>
            <div class="alert alert-danger" role="alert"><?= e($hata) ?></div>
        <?php endif; ?>
        <?php require 'includes/odunc_formu.php'; ?>
    </div>
    <?php if ($kart): ?>
        <div class="yeni-kart" role="status">
            <p><strong>Kitap verildi.</strong>
                <?= $kalanHak > 0
                    ? e($kart['ad_soyad']) . ' ' . $kalanHak . ' kitap daha alabilir.'
                    : e($kart['ad_soyad']) . ' için kitap sınırı doldu.' ?></p>
            <?php require 'includes/kart.php'; ?>
        </div>
    <?php else: ?>
        <img class="kolaj" src="assets/gorseller/odunc.webp" width="900" height="600" alt="">
    <?php endif; ?>
</header>
<?php require 'includes/alt.php'; ?>
