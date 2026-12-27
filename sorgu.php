<?php
// Görevli numarayı yazarken üyenin ya da kitabın adını gösteren küçük yanıt.
// assets/masa.js bu sayfayı çağırır, cevap JSON olarak döner.
require 'includes/baslat.php';

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['gorevli'])) {
    http_response_code(401);
    exit(json_encode(['durum' => 'hata', 'metin' => 'Oturum kapanmış, yeniden giriş yapın.'], JSON_UNESCAPED_UNICODE));
}

$durum = 'hata';
$metin = '';

if (isset($_GET['uye'])) {
    $no = uye_no_duzelt(gelen($_GET, 'uye'));
    $uye = sorgu($db, 'SELECT * FROM uyeler WHERE uye_no = ?', [$no])->fetch();

    if (!$uye) {
        $metin = $no . ' numaralı üye yok.';
    } else {
        $sayi = uyedeki_kitap_sayisi($db, $uye['id']);
        $geciken = (int) sorgu(
            $db,
            'SELECT COUNT(*) FROM oduncler WHERE uye_id = ? AND iade_tarihi IS NULL AND son_tarih < ?',
            [$uye['id'], bugun()]
        )->fetchColumn();

        $durum = $sayi >= EN_FAZLA_KITAP ? 'hata' : ($geciken > 0 ? 'uyari' : 'tamam');
        $metin = $uye['ad_soyad'] . ', üzerinde ' . $sayi . ' kitap var';
        $metin .= $sayi >= EN_FAZLA_KITAP ? ', sınır doldu.' : ($geciken > 0 ? ', ' . $geciken . ' tanesi gecikmiş.' : '.');
    }
} elseif (isset($_GET['kitap'])) {
    $no = kitap_no_duzelt(gelen($_GET, 'kitap'));
    $kitap = sorgu($db, 'SELECT * FROM kitaplar WHERE kitap_no = ?', [$no])->fetch();

    if (!$kitap) {
        $metin = $no . ' numaralı kitap yok.';
    } elseif ($kayit = kitabin_acik_odunc_kaydi($db, $no)) {
        $metin = $kitap['ad'] . ', ' . $kayit['uye_no'] . ' numaralı üyede.';
    } else {
        $durum = 'tamam';
        $metin = $kitap['ad'] . ', ' . $kitap['yazar'] . '. Rafta.';
    }
}

echo json_encode(['durum' => $durum, 'metin' => $metin], JSON_UNESCAPED_UNICODE);
