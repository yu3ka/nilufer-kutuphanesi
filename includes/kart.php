<?php
// Ödünç kartı: verilen ya da iade alınan kitabın özeti.
// Çağıran sayfa önce $kart değişkenine gecikmeleri_hesapla() işleminden geçmiş bir ödünç kaydı koyar.

$iadeEdildi = $kart['iade_tarihi'] !== null;
// İade edildiyse kayıttaki ceza, edilmediyse bugünkü ceza gelir.
['gecikme' => $gecikme, 'ceza' => $ceza] = $kart;
?>
<article class="odunc-karti" aria-label="Ödünç kartı">
    <div class="kapak-yeri">
        <?php kapak_yaz($kart['kitap_adi'], $kart['yazar'], $kart['kitap_no'], $kart['kapak']); ?>
        <?php if (!$iadeEdildi && $gecikme > 0): ?>
            <span class="ayrac" aria-hidden="true"><strong><?= $gecikme ?></strong> gün</span>
        <?php endif; ?>
    </div>
    <div>
        <h2><?= e($kart['kitap_adi']) ?></h2>
        <p class="yazar"><?= e($kart['yazar']) ?></p>
        <dl class="satirli">
            <div><dt>Kitap no</dt><dd><?= e($kart['kitap_no']) ?></dd></div>
            <div><dt>Üye</dt><dd><?= e($kart['uye_no']) ?> <?= e($kart['ad_soyad']) ?></dd></div>
            <div><dt>Ödünç tarihi</dt><dd><?= tarih_yaz($kart['odunc_tarihi']) ?></dd></div>
            <div><dt>Son iade tarihi</dt><dd><?= tarih_yaz($kart['son_tarih']) ?></dd></div>
            <?php if ($iadeEdildi): ?>
                <div><dt>İade edildi</dt><dd><?= tarih_yaz($kart['iade_tarihi']) ?></dd></div>
            <?php endif; ?>
            <?php if ($kart['raf'] !== ''): ?>
                <div><dt>Raf</dt><dd><?= e($kart['raf']) ?></dd></div>
            <?php endif; ?>
            <?php if ($iadeEdildi || $gecikme > 0): ?>
                <div><dt>Gecikme</dt><dd><?= $gecikme > 0 ? $gecikme . ' gün' : 'Yok' ?></dd></div>
                <div class="ceza-satiri"><dt>Gecikme cezası</dt><dd><?= (int) $ceza ?> TL</dd></div>
            <?php endif; ?>
        </dl>
    </div>
</article>
