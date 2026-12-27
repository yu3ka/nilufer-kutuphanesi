<?php
require 'includes/baslat.php';
giris_gerekli();

// Üyelerdeki bütün kitaplar, son iade günü en eski olan başta
$uyelerdekiler = gecikmeleri_hesapla(sorgu(
    $db,
    ODUNC_SORGUSU . ' WHERE o.iade_tarihi IS NULL ORDER BY o.son_tarih, o.id'
)->fetchAll());
$disarida = count($uyelerdekiler);

// Süresi dolmamış kitapları son iade gününe göre grupla, en yakın üç günü göster
$gunler = [];
foreach ($uyelerdekiler as $satir) {
    if ($satir['gecikme'] === 0) {
        $gunler[$satir['son_tarih']][] = $satir;
    }
}
$gunler = array_slice($gunler, 0, 3, true);

$kurallar = kurallar();

$uyeNo = '';
$kitapNo = '';
$baslik = 'Masa';
$aktif = 'index.php';
require 'includes/ust.php';
?>
<header class="kap acilis">
    <div class="acilis-yazi">
        <h1><?= $disarida > 0 ? $disarida . ' kitap üyelerde,' : 'Bütün kitaplar' ?><?= simge('isin') ?>
            <em><?= $gecikenSayisi > 0 ? $gecikenSayisi . ' tanesi gecikti.' : ($disarida > 0 ? 'geciken yok.' : 'rafta.') ?></em></h1>

        <div class="hizli-islem" role="group" aria-label="Hızlı işlem">
            <input class="visually-hidden" type="radio" name="islem" id="islem_odunc" checked>
            <label for="islem_odunc">Ödünç ver<?= simge('cizgi') ?></label>
            <input class="visually-hidden" type="radio" name="islem" id="islem_iade">
            <label for="islem_iade">İade al<?= simge('cizgi') ?></label>

            <?php require 'includes/odunc_formu.php'; ?>
            <form class="hap hap-iade" action="iade.php" method="get">
                <div class="alan">
                    <div class="kutu">
                        <label for="iade_kitap">Kitap no</label>
                        <input id="iade_kitap" name="kitap" maxlength="10" autocomplete="off" required
                               aria-describedby="iade_bilgi">
                    </div>
                    <p class="alan-bilgi" id="iade_bilgi">Örnek: 1021. Ceza sonraki adımda görünür.</p>
                </div>
                <button class="btn btn-turuncu" type="submit">Kaydı bul</button>
            </form>
        </div>
    </div>
    <img class="acilis-kolaj" src="assets/gorseller/masa.webp" width="1200" height="800"
         alt="Kolaj: nilüferli gölette kırmızı bir kitap okuyan heykel, arkasında kitap yığını ve boş bir ödünç kartı">
</header>

<?php if ($uyelerdekiler): ?>
<section class="kap bolum" aria-labelledby="raf-baslik">
    <div class="bolum-basi">
        <h2 id="raf-baslik"><?= simge('yildiz') ?> Üyelerdeki kitaplar</h2>
        <?php if ($gecikenSayisi > 0): ?>
            <a class="alti-cizili" href="gecikenler.php">Gecikenlerin hepsini gör</a>
        <?php endif; ?>
        <div class="oklar" hidden>
            <button type="button" data-kaydir="-1" aria-label="Önceki kitaplar"><?= simge('sol') ?></button>
            <button type="button" data-kaydir="1" aria-label="Sonraki kitaplar"><?= simge('sag') ?></button>
        </div>
    </div>
    <ol class="raf">
        <?php foreach (array_slice($uyelerdekiler, 0, 12) as $satir): ?>
            <?php ['gecikme' => $gecikme, 'ceza' => $ceza] = $satir; ?>
            <li>
                <div class="kapak-yeri">
                    <?php kapak_yaz($satir['kitap_adi'], $satir['yazar'], $satir['kitap_no'], $satir['kapak']); ?>
                    <?php if ($gecikme > 0): ?><span class="ayrac" aria-hidden="true"><strong><?= $gecikme ?></strong> gün</span><?php endif; ?>
                </div>
                <h3><a href="kitap.php?id=<?= $satir['kitap_id'] ?>"><?= e($satir['kitap_adi']) ?></a></h3>
                <p><?= e($satir['ad_soyad']) ?></p>
                <?php if ($gecikme > 0): ?>
                    <p class="gecikme"><?= $gecikme ?> gün gecikti<?= $ceza > 0 ? ', ' . $ceza . ' TL' : '' ?></p>
                <?php else: ?>
                    <p><?= kalan_yaz($satir['kalan']) ?></p>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ol>
</section>
<?php endif; ?>

<?php if ($gunler): ?>
<section class="kap bolum" aria-labelledby="yaklasan-baslik">
    <div class="bolum-basi">
        <h2 id="yaklasan-baslik"><?= simge('yildiz') ?> Yaklaşan iadeler</h2>
    </div>
    <div class="gunler">
        <?php $sira = 0; ?>
        <?php foreach ($gunler as $gun => $kayitlar): ?>
            <?php [$gunNo, $ay] = explode(' ', gun_ay($gun)); ?>
            <article class="gun">
                <img src="assets/gorseller/iade-<?= ++$sira ?>.webp" width="750" height="376" alt="">
                <p class="gun-tarihi"><strong><?= $gunNo ?></strong> <?= $ay ?></p>
                <ul>
                    <?php foreach (array_slice($kayitlar, 0, 3) as $satir): ?>
                        <li><h3><a href="kitap.php?id=<?= $satir['kitap_id'] ?>"><?= e($satir['kitap_adi']) ?></a></h3>
                            <p><?= kalan_yaz($satir['kalan']) ?>, <?= e($satir['ad_soyad']) ?></p></li>
                    <?php endforeach; ?>
                    <?php if (count($kayitlar) > 3): ?>
                        <li><p>ve <?= count($kayitlar) - 3 ?> kitap daha</p></li>
                    <?php endif; ?>
                </ul>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<section class="koyu" aria-labelledby="kural-baslik">
    <div class="kap">
        <img src="assets/gorseller/salon.webp" width="1200" height="800" loading="lazy"
             alt="Kütüphanenin okuma salonu: kemerli taş duvarlar, uzun masa, yeşil lambalar ve nilüferli bahçeye bakan pencereler">
        <div>
            <h2 id="kural-baslik">Her kitaba <em><?= $kurallar['odunc_suresi'] ?> gün.</em></h2>
            <p>Süresi dolan kitap Gecikenler listesine kendiliğinden girer. Ceza iade alınırken hesaplanır.</p>
            <dl>
                <div><dt>Bir üyede aynı anda</dt><dd>en fazla <?= EN_FAZLA_KITAP ?> kitap</dd></div>
                <div><dt>Gecikmenin ilk <?= $kurallar['ucretsiz_gun'] ?> günü</dt><dd>ücretsiz</dd></div>
                <div><dt>Sonraki her gün</dt><dd><?= $kurallar['gunluk_ceza'] ?> TL</dd></div>
                <div><dt>En yüksek ceza</dt><dd><?= $kurallar['en_fazla_ceza'] ?> TL</dd></div>
            </dl>
            <a class="alti-cizili" href="gecikenler.php">Gecikenler listesini aç</a>
        </div>
    </div>
</section>
<?php require 'includes/alt.php'; ?>
