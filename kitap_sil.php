<?php
require 'includes/baslat.php';
giris_gerekli();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    yonlendir('kitaplar.php');
}
anahtari_denetle();
$id = (int) gelen($_POST, 'id');

// Ödünç geçmişi olan kitap silinirse eski kayıtlar sahipsiz kalır, bu yüzden silinmez.
if (sorgu($db, 'SELECT id FROM oduncler WHERE kitap_id = ? LIMIT 1', [$id])->fetch()) {
    mesaj_birak('Bu kitabın ödünç geçmişi var, bu yüzden silinemez.', 'danger');
    yonlendir('kitap.php?id=' . $id);
}

$kapak = sorgu($db, 'SELECT kapak FROM kitaplar WHERE id = ?', [$id])->fetchColumn();
sorgu($db, 'DELETE FROM kitaplar WHERE id = ?', [$id]);
kapak_sil((string) $kapak);
mesaj_birak('Kitap silindi.');
yonlendir('kitaplar.php');
