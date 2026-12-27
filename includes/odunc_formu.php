<?php
// Ödünç verme formu. Masa ve Ödünç ver sayfaları birlikte kullanır.
// $uyeNo ve $kitapNo önceden doluysa kutulara yazılır.
?>
<form class="hap hap-odunc" action="odunc.php" method="post" data-odunc-formu>
    <?= anahtar_alani() ?>
    <div class="alan">
        <div class="kutu">
            <label for="uye_no">Üye no</label>
            <input id="uye_no" name="uye_no" value="<?= e($uyeNo) ?>" inputmode="numeric" maxlength="10"
                   autocomplete="off" required aria-describedby="uye_bilgi" data-sorgu="uye">
        </div>
        <p class="alan-bilgi" id="uye_bilgi" aria-live="polite">Örnek: 145</p>
    </div>
    <div class="alan">
        <div class="kutu">
            <label for="kitap_no">Kitap no</label>
            <input id="kitap_no" name="kitap_no" value="<?= e($kitapNo) ?>" maxlength="10"
                   autocomplete="off" required aria-describedby="kitap_bilgi" data-sorgu="kitap">
        </div>
        <p class="alan-bilgi" id="kitap_bilgi" aria-live="polite">Örnek: 1021</p>
    </div>
    <button class="btn btn-turuncu" type="submit">Ödünç ver</button>
</form>
