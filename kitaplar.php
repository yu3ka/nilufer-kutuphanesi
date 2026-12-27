<?php
require 'includes/baslat.php';
giris_gerekli();

const SAYFA_BASINA = 18;

$aranan = gelen($_GET, 'ara');
$kosul = '';
$degerler = [];
if ($aranan !== '') {
    $kosul = ' WHERE k.kitap_no LIKE ? OR k.ad LIKE ? OR k.yazar LIKE ?';
    $degerler = array_fill(0, 3, arama_kalibi($aranan));
}

$toplam = (int) sorgu($db, 'SELECT COUNT(*) FROM kitaplar k' . $kosul, $degerler)->fetchColumn();
$sayfaSayisi = max(1, (int) ceil($toplam / SAYFA_BASINA));
$sayfa = min(max(1, (int) gelen($_GET, 'sayfa')), $sayfaSayisi);
$atla = ($sayfa - 1) * SAYFA_BASINA;

// LEFT JOIN: kitap raftaysa ödünç kaydı yoktur ama kitap yine listede kalır.
// $atla bizim hesapladığımız bir tam sayıdır, bu yüzden sorguya doğrudan yazılabilir.
$kitaplar = sorgu(
    $db,
    'SELECT k.*, o.son_tarih
     FROM kitaplar k
     LEFT JOIN oduncler o ON o.kitap_id = k.id AND o.iade_tarihi IS NULL'
    . $kosul . ' ORDER BY k.ad, k.kitap_no LIMIT ' . SAYFA_BASINA . ' OFFSET ' . $atla,
    $degerler
)->fetchAll();

$baslik = 'Kitaplar';
$aktif = 'kitaplar.php';
require 'includes/ust.php';
?>
<header class="kap sayfa-basi">
    <div>
        <h1>Bütün <em>kitaplar.</em></h1>
        <form class="hap hap-arama" method="get" role="search">
            <div class="alan">
                <div class="kutu">
                    <label for="ara">Kitap adı, yazar ya da numara</label>
                    <input id="ara" name="ara" type="search" value="<?= e($aranan) ?>">
                </div>
            </div>
            <button class="btn btn-turuncu btn-yuvarlak" type="submit" aria-label="Ara"><?= simge('ara') ?></button>
        </form>
        <p><a class="alti-cizili" href="kitap_form.php">Kitap ekle</a></p>
    </div>
    <img class="kolaj" src="assets/gorseller/kitaplar.webp" width="900" height="600" alt="">
</header>

<div class="kap bolum">
<?php if (!$kitaplar): ?>
    <p class="bos">“<?= e($aranan) ?>” için kitap bulunamadı. <a href="kitaplar.php">Bütün kitapları göster</a></p>
<?php else: ?>
    <div class="bolum-basi"><h2><?= simge('yildiz') ?> <?= $toplam ?> kitap</h2></div>
    <ol class="kitaplik">
        <?php foreach ($kitaplar as $kitap): ?>
            <li>
                <?php kapak_yaz($kitap['ad'], $kitap['yazar'], $kitap['kitap_no'], $kitap['kapak']); ?>
                <h3><a href="kitap.php?id=<?= $kitap['id'] ?>"><?= e($kitap['ad']) ?></a></h3>
                <p><?= e($kitap['yazar']) ?></p>
                <p class="kunye"><?= e($kitap['kitap_no']) ?>
                    <?php if ($kitap['son_tarih'] === null): ?>
                        <span><?= $kitap['raf'] !== '' ? 'Raf ' . e($kitap['raf']) : 'Rafta' ?></span>
                    <?php elseif ($kitap['son_tarih'] < bugun()): ?>
                        <span class="gecikme">Gecikti</span>
                    <?php else: ?>
                        <span class="disarida">Üyede</span>
                    <?php endif; ?></p>
            </li>
        <?php endforeach; ?>
    </ol>
    <?php require 'includes/sayfalama.php'; ?>
<?php endif; ?>
</div>
<?php require 'includes/alt.php'; ?>
