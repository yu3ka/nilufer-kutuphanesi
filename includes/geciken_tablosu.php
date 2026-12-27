<?php
// Geciken kitapların tablosu. Çağıran sayfa kayıtları $satirlar değişkenine koyar.
// Gün sayısı ve ceza veritabanında tutulmaz, her açılışta kurallar.py hesaplar.
?>
<table class="table kart-tablo">
    <thead>
    <tr><th>Kitap</th><th>Üye</th><th>Son iade</th><th>Gecikme</th><th class="sayi">Bugünkü ceza</th><th><span class="visually-hidden">İşlem</span></th></tr>
    </thead>
    <tbody>
    <?php foreach ($satirlar as $satir): ?>
        <tr>
            <td data-etiket="Kitap"><div class="kitap-hucresi">
                <?php kapak_yaz($satir['kitap_adi'], $satir['yazar'], $satir['kitap_no'], $satir['kapak']); ?>
                <div><a class="ad" href="kitap.php?id=<?= $satir['kitap_id'] ?>"><?= e($satir['kitap_adi']) ?></a>
                    <span class="ek"><?= e($satir['kitap_no']) ?></span></div>
            </div></td>
            <td data-etiket="Üye"><div><a href="uye.php?id=<?= $satir['uye_id'] ?>"><?= e($satir['ad_soyad']) ?></a>
                <span class="ek"><?= e($satir['uye_no']) ?><?= $satir['telefon'] !== '' ? ', ' . e($satir['telefon']) : '' ?></span></div></td>
            <td data-etiket="Son iade"><?= tarih_yaz($satir['son_tarih']) ?></td>
            <td data-etiket="Gecikme"><span class="gecikme-gunu"><strong><?= $satir['gecikme'] ?></strong> gün</span></td>
            <td data-etiket="Bugünkü ceza" class="sayi"><?= $satir['ceza'] > 0 ? $satir['ceza'] . ' TL' : 'Ücretsiz süre' ?></td>
            <td class="islem-hucresi"><a class="btn btn-cizgi" href="iade.php?kitap=<?= e($satir['kitap_no']) ?>">İade al<span class="visually-hidden">: <?= e($satir['kitap_adi']) ?></span></a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
