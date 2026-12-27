<?php
// Üye ekleme ve düzenleme aynı formdadır. Adreste id varsa düzenleme yapılır.
require 'includes/baslat.php';
giris_gerekli();

const GRUPLAR = ['Öğrenci', 'Emekli', 'Diğer'];

$id = (int) gelen($_GET, 'id');
$hatalar = [];

if ($id > 0) {
    $uye = sorgu($db, 'SELECT * FROM uyeler WHERE id = ?', [$id])->fetch();
    if (!$uye) {
        mesaj_birak('Bu üye kayıtlarda yok.', 'danger');
        yonlendir('uyeler.php');
    }
} else {
    $uye = ['uye_no' => '', 'ad_soyad' => '', 'grup' => 'Öğrenci', 'telefon' => ''];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    anahtari_denetle();
    $uye['uye_no'] = uye_no_duzelt(gelen($_POST, 'uye_no'));
    $uye['ad_soyad'] = gelen($_POST, 'ad_soyad');
    $uye['grup'] = gelen($_POST, 'grup');
    $uye['telefon'] = gelen($_POST, 'telefon');

    if (!preg_match('/^\d{3}$/', $uye['uye_no'])) {
        $hatalar['uye_no'] = 'Üye numarası en fazla 3 rakam olmalı, örnek: 145.';
    } elseif (sorgu($db, 'SELECT id FROM uyeler WHERE uye_no = ? AND id <> ?', [$uye['uye_no'], $id])->fetch()) {
        $hatalar['uye_no'] = $uye['uye_no'] . ' numarası başka bir üyede kullanılıyor.';
    }
    if ($uye['ad_soyad'] === '' || mb_strlen($uye['ad_soyad']) > 100) {
        $hatalar['ad_soyad'] = 'Üyenin adını ve soyadını yazın (en fazla 100 karakter).';
    }
    if (!in_array($uye['grup'], GRUPLAR, true)) {
        $hatalar['grup'] = 'Listeden bir grup seçin.';
    }
    if (!preg_match('/^[0-9 +()]{0,20}$/', $uye['telefon'])) {
        $hatalar['telefon'] = 'Telefonda yalnız rakam ve boşluk kullanın.';
    }

    if (!$hatalar) {
        $degerler = [$uye['uye_no'], $uye['ad_soyad'], $uye['grup'], $uye['telefon']];
        if ($id > 0) {
            sorgu($db, 'UPDATE uyeler SET uye_no = ?, ad_soyad = ?, grup = ?, telefon = ? WHERE id = ?', [...$degerler, $id]);
            mesaj_birak('Üye bilgileri kaydedildi.');
        } else {
            sorgu($db, 'INSERT INTO uyeler (uye_no, ad_soyad, grup, telefon) VALUES (?, ?, ?, ?)', $degerler);
            $id = (int) $db->lastInsertId();
            mesaj_birak('Üye eklendi.');
        }
        yonlendir('uye.php?id=' . $id);
    }
}

$alanlar = ['uye_no' => 'Üye no', 'ad_soyad' => 'Ad soyad', 'telefon' => 'Telefon (isteğe bağlı)'];
$baslik = $id > 0 ? 'Üyeyi düzenle' : 'Üye ekle';
$aktif = 'uyeler.php';
require 'includes/ust.php';
?>
<div class="kap sayfa-basi">
    <div>
        <h1><?= $id > 0 ? 'Üyeyi <em>düzenle.</em>' : 'Yeni <em>üye.</em>' ?></h1>
        <form class="kayit-formu" method="post">
            <?= anahtar_alani() ?>
            <?php foreach ($alanlar as $alan => $etiket): ?>
                <?php $hatali = isset($hatalar[$alan]); ?>
                <div class="alan">
                    <label for="<?= $alan ?>"><?= $etiket ?></label>
                    <input class="form-control <?= $hatali ? 'is-invalid' : '' ?>" id="<?= $alan ?>" name="<?= $alan ?>"
                           value="<?= e($uye[$alan]) ?>" autocomplete="off" <?= $alan !== 'telefon' ? 'required' : 'inputmode="tel"' ?>
                        <?= $hatali ? 'aria-invalid="true" aria-describedby="' . $alan . '_hata"' : '' ?>>
                    <?php if ($hatali): ?><p class="invalid-feedback" id="<?= $alan ?>_hata"><?= e($hatalar[$alan]) ?></p><?php endif; ?>
                </div>
            <?php endforeach; ?>
            <div class="alan">
                <label for="grup">Grup</label>
                <select class="form-select <?= isset($hatalar['grup']) ? 'is-invalid' : '' ?>" id="grup" name="grup">
                    <?php foreach (GRUPLAR as $grup): ?>
                        <option <?= $uye['grup'] === $grup ? 'selected' : '' ?>><?= $grup ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($hatalar['grup'])): ?><p class="invalid-feedback"><?= e($hatalar['grup']) ?></p><?php endif; ?>
            </div>
            <div class="dugmeler">
                <button class="btn btn-koyu" type="submit">Kaydet</button>
                <a class="btn btn-link" href="<?= $id > 0 ? 'uye.php?id=' . $id : 'uyeler.php' ?>">Vazgeç</a>
            </div>
        </form>
        <?php if ($id > 0): ?>
            <form class="silme-formu" method="post" action="uye_sil.php" data-onay="Bu üye kayıtlardan silinsin mi?">
                <?= anahtar_alani() ?>
                <input type="hidden" name="id" value="<?= $id ?>">
                <button class="btn btn-sil" type="submit">Üyeyi sil</button>
            </form>
        <?php endif; ?>
    </div>
    <img class="kolaj" src="assets/gorseller/kayit.webp" width="900" height="600" alt="">
</div>
<?php require 'includes/alt.php'; ?>
