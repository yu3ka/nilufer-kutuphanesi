<?php
// Her sayfa ilk satırında bu dosyayı çağırır.

date_default_timezone_set('Europe/Istanbul');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

require_once __DIR__ . '/ayarlar.php';
require_once __DIR__ . '/kurallar.php';
require_once __DIR__ . '/fonksiyonlar.php';
require_once __DIR__ . '/kapak.php';
require_once __DIR__ . '/oturum.php';
require_once __DIR__ . '/baglanti.php';
require_once __DIR__ . '/islemler.php';
