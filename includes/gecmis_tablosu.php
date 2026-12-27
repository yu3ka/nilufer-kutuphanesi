<?php
// Bir üyenin ya da kitabın ödünç geçmişi.
// Çağıran sayfa gecikmeleri_hesapla() işleminden geçmiş $gecmis kayıtlarını ve $gecmisTuru değerini ('uye' ya da 'kitap') verir.
?>
<table class="table kart-tablo">
    <thead>
    <tr>
        <th><?= $gecmisTuru === 'uye' ? 'Kitap' : 'Üye' ?></th>
        <th>Ödünç tarihi</th><th>Son iade</th><th>İade edildi</th><th class="sayi">Ceza</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($gecmis as $satir): ?>
        <tr>
            <?php if ($gecmisTuru === 'uye'): ?>
                <td data-etiket="Kitap"><div class="kitap-hucresi">
                    <?php kapak_yaz($satir['kitap_adi'], $satir['yazar'], $satir['kitap_no'], $satir['kapak']); ?>
                    <div><a class="ad" href="kitap.php?id=<?= $satir['kitap_id'] ?>"><?= e($satir['kitap_adi']) ?></a>
                        <span class="ek"><?= e($satir['kitap_no']) ?></span></div>
                </div></td>
            <?php else: ?>
                <td data-etiket="Üye"><div><a href="uye.php?id=<?= $satir['uye_id'] ?>"><?= e($satir['ad_soyad']) ?></a>
                    <span class="ek"><?= e($satir['uye_no']) ?></span></div></td>
            <?php endif; ?>
            <td data-etiket="Ödünç tarihi"><?= tarih_yaz($satir['odunc_tarihi']) ?></td>
            <td data-etiket="Son iade"><?= tarih_yaz($satir['son_tarih']) ?></td>
            <?php if ($satir['iade_tarihi'] !== null): ?>
                <td data-etiket="İade edildi"><?= tarih_yaz($satir['iade_tarihi']) ?></td>
                <td data-etiket="Ceza" class="sayi"><?= (int) $satir['ceza'] ?> TL</td>
            <?php else: ?>
                <td data-etiket="İade edildi" class="<?= $satir['gecikme'] > 0 ? 'gecikme' : '' ?>"><?= $satir['gecikme'] > 0 ? $satir['gecikme'] . ' gün gecikti' : 'Henüz üyede' ?></td>
                <td data-etiket="Ceza" class="sayi"><?= $satir['ceza'] ?> TL</td>
            <?php endif; ?>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
