<?php
// Kitap ekleme ve düzenleme aynı formdadır. Adreste id varsa düzenleme yapılır.
require 'includes/baslat.php';
giris_gerekli();

$id = (int) gelen($_GET, 'id');
$hatalar = [];

if ($id > 0) {
    $kitap = sorgu($db, 'SELECT * FROM kitaplar WHERE id = ?', [$id])->fetch();
    if (!$kitap) {
        mesaj_birak('Bu kitap kayıtlarda yok.', 'danger');
        yonlendir('kitaplar.php');
    }
} else {
    $kitap = ['kitap_no' => '', 'ad' => '', 'yazar' => '', 'raf' => '', 'kapak' => ''];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$_POST) {
    // Dosya sunucunun form sınırını (post_max_size) aşarsa PHP formu tümüyle boş verir
    $hatalar['kapak'] = 'Görsel çok büyük, kitap kaydedilmedi. Daha küçük bir görsel seçin.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    anahtari_denetle();
    $kitap['kitap_no'] = kitap_no_duzelt(gelen($_POST, 'kitap_no'));
    $kitap['ad'] = gelen($_POST, 'ad');
    $kitap['yazar'] = gelen($_POST, 'yazar');
    $kitap['raf'] = gelen($_POST, 'raf');

    if (!preg_match('/^K-\d{4}$/', $kitap['kitap_no'])) {
        $hatalar['kitap_no'] = 'Kitap numarası en fazla 4 rakam olmalı, örnek: K-1021.';
    } elseif (sorgu($db, 'SELECT id FROM kitaplar WHERE kitap_no = ? AND id <> ?', [$kitap['kitap_no'], $id])->fetch()) {
        $hatalar['kitap_no'] = $kitap['kitap_no'] . ' numarası başka bir kitapta kullanılıyor.';
    }
    if ($kitap['ad'] === '' || mb_strlen($kitap['ad']) > 150) {
        $hatalar['ad'] = 'Kitabın adını yazın (en fazla 150 karakter).';
    }
    if ($kitap['yazar'] === '' || mb_strlen($kitap['yazar']) > 100) {
        $hatalar['yazar'] = 'Yazarın adını yazın (en fazla 100 karakter).';
    }
    if (mb_strlen($kitap['raf']) > 10) {
        $hatalar['raf'] = 'Raf en fazla 10 karakter olabilir.';
    }

    $eskiKapak = $kitap['kapak'];
    $dosya = $_FILES['kapak'] ?? null;
    $kapakSecildi = $dosya && $dosya['error'] !== UPLOAD_ERR_NO_FILE;
    if ($kapakSecildi) {
        $kapakHatasi = kapak_hatasi($dosya);
        if ($kapakHatasi !== '') {
            $hatalar['kapak'] = $kapakHatasi;
        } elseif ($hatalar) {
            // Tarayıcı seçilen dosyayı ikinci kez kendiliğinden göndermez
            $hatalar['kapak'] = 'Kaydetmeden önce görseli yeniden seçin.';
        } else {
            $kitap['kapak'] = kapak_kaydet($dosya);
            if ($kitap['kapak'] === '') {
                $kitap['kapak'] = $eskiKapak;
                $hatalar['kapak'] = 'Görsel kaydedilemedi: assets/kapaklar/yuklenen klasörüne yazma izni yok.';
            }
        }
    } elseif (isset($_POST['kapak_kaldir'])) {
        $kitap['kapak'] = '';
    }

    if (!$hatalar) {
        $degerler = [$kitap['kitap_no'], $kitap['ad'], $kitap['yazar'], $kitap['raf'], $kitap['kapak']];
        if ($id > 0) {
            sorgu($db, 'UPDATE kitaplar SET kitap_no = ?, ad = ?, yazar = ?, raf = ?, kapak = ? WHERE id = ?', [...$degerler, $id]);
            if ($eskiKapak !== $kitap['kapak']) {
                kapak_sil($eskiKapak);
            }
            mesaj_birak('Kitap bilgileri kaydedildi.');
        } else {
            sorgu($db, 'INSERT INTO kitaplar (kitap_no, ad, yazar, raf, kapak) VALUES (?, ?, ?, ?, ?)', $degerler);
            $id = (int) $db->lastInsertId();
            mesaj_birak('Kitap eklendi.');
        }
        yonlendir('kitap.php?id=' . $id);
    }
}

$alanlar = ['kitap_no' => 'Kitap no', 'ad' => 'Kitap adı', 'yazar' => 'Yazar', 'raf' => 'Raf (isteğe bağlı)'];
$baslik = $id > 0 ? 'Kitabı düzenle' : 'Kitap ekle';
$aktif = 'kitaplar.php';
require 'includes/ust.php';
?>
<div class="kap sayfa-basi">
    <div>
        <h1><?= $id > 0 ? 'Kitabı <em>düzenle.</em>' : 'Yeni <em>kitap.</em>' ?></h1>
        <form class="kayit-formu" method="post" enctype="multipart/form-data">
            <?= anahtar_alani() ?>
            <?php foreach ($alanlar as $alan => $etiket): ?>
                <?php $hatali = isset($hatalar[$alan]); ?>
                <div class="alan">
                    <label for="<?= $alan ?>"><?= $etiket ?></label>
                    <input class="form-control <?= $hatali ? 'is-invalid' : '' ?>" id="<?= $alan ?>" name="<?= $alan ?>"
                           value="<?= e($kitap[$alan]) ?>" autocomplete="off" <?= $alan !== 'raf' ? 'required' : '' ?>
                        <?= $hatali ? 'aria-invalid="true" aria-describedby="' . $alan . '_hata"' : '' ?>>
                    <?php if ($hatali): ?><p class="invalid-feedback" id="<?= $alan ?>_hata"><?= e($hatalar[$alan]) ?></p><?php endif; ?>
                </div>
            <?php endforeach; ?>
            <?php $yuklenmis = kapak_var($kitap['kapak']); ?>
            <div class="alan kapak-alani">
                <div class="kapak-onizleme">
                    <?php kapak_yaz($kitap['ad'] !== '' ? $kitap['ad'] : 'Yeni kitap', $kitap['yazar'], $kitap['kitap_no']); ?>
                    <img id="kapak_onizleme" alt="Seçilen kapak görseli" <?= $yuklenmis ? 'src="' . kapak_adresi($kitap['kapak']) . '"' : 'hidden' ?>>
                </div>
                <div>
                    <label for="kapak"><?= $yuklenmis ? 'Kapak görselini değiştir' : 'Kapak görseli (isteğe bağlı)' ?></label>
                    <input class="form-control <?= isset($hatalar['kapak']) ? 'is-invalid' : '' ?>" id="kapak" name="kapak" type="file"
                           accept="image/jpeg,image/png,image/webp" aria-describedby="kapak_bilgi<?= isset($hatalar['kapak']) ? ' kapak_hata' : '' ?>">
                    <?php if (isset($hatalar['kapak'])): ?><p class="invalid-feedback" id="kapak_hata"><?= e($hatalar['kapak']) ?></p><?php endif; ?>
                    <p class="alan-bilgi" id="kapak_bilgi" aria-live="polite">JPG, PNG ya da WebP, en çok <?= EN_BUYUK_KAPAK ?> MB. Dik görsel en iyi sonucu verir.</p>
                    <?php if ($yuklenmis): ?>
                        <label class="kapak-kaldir"><input class="form-check-input" id="kapak_kaldir" name="kapak_kaldir" type="checkbox" value="1"> Yüklenen görseli kaldır</label>
                    <?php endif; ?>
                </div>
            </div>
            <div class="dugmeler">
                <button class="btn btn-koyu" type="submit">Kaydet</button>
                <a class="btn btn-link" href="<?= $id > 0 ? 'kitap.php?id=' . $id : 'kitaplar.php' ?>">Vazgeç</a>
            </div>
        </form>
        <?php if ($id > 0): ?>
            <form class="silme-formu" method="post" action="kitap_sil.php" data-onay="Bu kitap kayıtlardan silinsin mi?">
                <?= anahtar_alani() ?>
                <input type="hidden" name="id" value="<?= $id ?>">
                <button class="btn btn-sil" type="submit">Kitabı sil</button>
            </form>
        <?php endif; ?>
    </div>
    <img class="kolaj" src="assets/gorseller/kayit.webp" width="900" height="600" alt="">
</div>
<?php require 'includes/alt.php'; ?>
