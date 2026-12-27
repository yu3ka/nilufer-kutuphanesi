<?php
require 'includes/baslat.php';
giris_gerekli();

$uye = sorgu($db, 'SELECT * FROM uyeler WHERE id = ?', [(int) gelen($_GET, 'id')])->fetch();
if (!$uye) {
    mesaj_birak('Bu üye kayıtlarda yok.', 'danger');
    yonlendir('uyeler.php');
}

// iade_tarihi boş olanlar (hâlâ üyede) en üstte
$gecmis = gecikmeleri_hesapla(sorgu(
    $db,
    ODUNC_SORGUSU . ' WHERE o.uye_id = ? ORDER BY o.iade_tarihi IS NOT NULL, o.son_tarih DESC',
    [$uye['id']]
)->fetchAll());
$sayi = uyedeki_kitap_sayisi($db, $uye['id']);

// Üyenin üzerindeki kitaplar ve kalan hakkı kadar boş yer
$uzerindekiler = array_filter($gecmis, function ($satir) {
    return $satir['iade_tarihi'] === null;
});
$bosYer = max(0, EN_FAZLA_KITAP - $sayi);

$gecmisTuru = 'uye';
$baslik = $uye['ad_soyad'];
$aktif = 'uyeler.php';
require 'includes/ust.php';
?>
<header class="kap uye-basi">
    <div>
        <h1><?= e($uye['ad_soyad']) ?></h1>
        <p>Üzerinde <?= $sayi ?> kitap var<?= $sayi >= EN_FAZLA_KITAP ? ', sınır doldu' : ', ' . $bosYer . ' kitap daha alabilir' ?>.</p>
        <dl class="satirli bilgi">
            <div><dt>Üye no</dt><dd><?= e($uye['uye_no']) ?></dd></div>
            <div><dt>Grup</dt><dd><?= e($uye['grup']) ?></dd></div>
            <div><dt>Telefon</dt><dd><?= $uye['telefon'] !== '' ? e($uye['telefon']) : 'Yazılmamış' ?></dd></div>
        </dl>
        <div class="dugmeler">
            <?php if ($sayi < EN_FAZLA_KITAP): ?>
                <a class="btn btn-koyu" href="odunc.php?uye=<?= e($uye['uye_no']) ?>">Ödünç ver</a>
            <?php endif; ?>
            <a class="btn btn-cizgi" href="uye_form.php?id=<?= $uye['id'] ?>">Düzenle</a>
        </div>
    </div>
    <ul class="uye-rafi" aria-label="Üzerindeki kitaplar">
        <?php foreach ($uzerindekiler as $satir): ?>
            <?php $gecikme = $satir['gecikme']; ?>
            <li>
                <div class="kapak-yeri">
                    <?php kapak_yaz($satir['kitap_adi'], $satir['yazar'], $satir['kitap_no'], $satir['kapak']); ?>
                    <?php if ($gecikme > 0): ?><span class="ayrac" aria-hidden="true"><strong><?= $gecikme ?></strong> gün</span><?php endif; ?>
                </div>
                <h2><a href="kitap.php?id=<?= $satir['kitap_id'] ?>"><?= e($satir['kitap_adi']) ?></a></h2>
                <p class="<?= $gecikme > 0 ? 'gecikme' : '' ?>"><?= $gecikme > 0 ? $gecikme . ' gün gecikti' : kalan_yaz($satir['kalan']) ?></p>
            </li>
        <?php endforeach; ?>
        <?php for ($i = 0; $i < $bosYer; $i++): ?>
            <li><div class="bos-kapak">Boş yer</div></li>
        <?php endfor; ?>
    </ul>
</header>
<section class="kap bolum" aria-labelledby="gecmis-baslik">
    <div class="bolum-basi"><h2 id="gecmis-baslik"><?= simge('yildiz') ?> Aldığı kitaplar</h2></div>
    <?php if ($gecmis): ?>
        <?php require 'includes/gecmis_tablosu.php'; ?>
    <?php else: ?>
        <p class="bos">Bu üye henüz kitap almadı.</p>
    <?php endif; ?>
</section>
<?php require 'includes/alt.php'; ?>
