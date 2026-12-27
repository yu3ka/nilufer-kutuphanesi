<?php
require 'includes/baslat.php';
giris_gerekli();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    yonlendir('uyeler.php');
}
anahtari_denetle();
$id = (int) gelen($_POST, 'id');

// Ödünç geçmişi olan üye silinirse eski kayıtlar sahipsiz kalır, bu yüzden silinmez.
if (sorgu($db, 'SELECT id FROM oduncler WHERE uye_id = ? LIMIT 1', [$id])->fetch()) {
    mesaj_birak('Bu üyenin ödünç geçmişi var, bu yüzden silinemez.', 'danger');
    yonlendir('uye.php?id=' . $id);
}

sorgu($db, 'DELETE FROM uyeler WHERE id = ?', [$id]);
mesaj_birak('Üye silindi.');
yonlendir('uyeler.php');
