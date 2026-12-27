<?php
require 'includes/baslat.php';
giris_gerekli();

const SAYFA_BASINA = 15;

$aranan = gelen($_GET, 'ara');
$kosul = '';
$degerler = [];
if ($aranan !== '') {
    $kosul = ' WHERE u.uye_no LIKE ? OR u.ad_soyad LIKE ?';
    $degerler = array_fill(0, 2, arama_kalibi($aranan));
}

$toplam = (int) sorgu($db, 'SELECT COUNT(*) FROM uyeler u' . $kosul, $degerler)->fetchColumn();
$sayfaSayisi = max(1, (int) ceil($toplam / SAYFA_BASINA));
$sayfa = min(max(1, (int) gelen($_GET, 'sayfa')), $sayfaSayisi);
$atla = ($sayfa - 1) * SAYFA_BASINA;

// Her üyenin üzerindeki kitapları saymak için ödünç kayıtları gruplanır.
$uyeler = sorgu(
    $db,
    'SELECT u.id, u.uye_no, u.ad_soyad, u.grup, u.telefon, COUNT(o.id) AS kitap_sayisi
     FROM uyeler u
     LEFT JOIN oduncler o ON o.uye_id = u.id AND o.iade_tarihi IS NULL'
    . $kosul . ' GROUP BY u.id, u.uye_no, u.ad_soyad, u.grup, u.telefon
     ORDER BY u.ad_soyad LIMIT ' . SAYFA_BASINA . ' OFFSET ' . $atla,
    $degerler
)->fetchAll();

$baslik = 'Üyeler';
$aktif = 'uyeler.php';
require 'includes/ust.php';
?>
<header class="kap sayfa-basi">
    <div>
        <h1>Kütüphanenin <em>üyeleri.</em></h1>
        <form class="hap hap-arama" method="get" role="search">
            <div class="alan">
                <div class="kutu">
                    <label for="ara">Üye adı ya da numara</label>
                    <input id="ara" name="ara" type="search" value="<?= e($aranan) ?>">
                </div>
            </div>
            <button class="btn btn-turuncu btn-yuvarlak" type="submit" aria-label="Ara"><?= simge('ara') ?></button>
        </form>
        <p><a class="alti-cizili" href="uye_form.php">Üye ekle</a></p>
    </div>
    <img class="kolaj" src="assets/gorseller/uyeler.webp" width="900" height="600" alt="">
</header>

<div class="kap bolum">
<?php if (!$uyeler): ?>
    <p class="bos">“<?= e($aranan) ?>” için üye bulunamadı. <a href="uyeler.php">Bütün üyeleri göster</a></p>
<?php else: ?>
    <div class="bolum-basi"><h2><?= simge('yildiz') ?> <?= $toplam ?> üye</h2></div>
    <table class="table kart-tablo">
        <thead><tr><th>Üye no</th><th>Ad soyad</th><th>Grup</th><th>Telefon</th><th class="sayi">Üzerindeki kitap</th></tr></thead>
        <tbody>
        <?php foreach ($uyeler as $uye): ?>
            <tr>
                <td data-etiket="Üye no" class="uye-no"><?= e($uye['uye_no']) ?></td>
                <td data-etiket="Ad soyad"><a class="ad" href="uye.php?id=<?= $uye['id'] ?>"><?= e($uye['ad_soyad']) ?></a></td>
                <td data-etiket="Grup"><?= e($uye['grup']) ?></td>
                <td data-etiket="Telefon"><?= e($uye['telefon']) ?></td>
                <td data-etiket="Üzerindeki kitap" class="sayi"><?= $uye['kitap_sayisi'] ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php require 'includes/sayfalama.php'; ?>
<?php endif; ?>
</div>
<?php require 'includes/alt.php'; ?>
