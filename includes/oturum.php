<?php
// Görevli girişi ve form güvenliği.

function giris_gerekli(): void
{
    if (!isset($_SESSION['gorevli'])) {
        yonlendir('giris.php');
    }
}

// Her oturum için gizli bir anahtar üretilir ve formlara gizli alan olarak
// eklenir. Başka bir site bizim adımıza form gönderirse anahtarı bilemez (CSRF).
function form_anahtari(): string
{
    if (!isset($_SESSION['form_anahtari'])) {
        $_SESSION['form_anahtari'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['form_anahtari'];
}

function anahtar_alani(): string
{
    return '<input type="hidden" name="anahtar" value="' . form_anahtari() . '">';
}

function anahtari_denetle(): void
{
    $gelen = $_POST['anahtar'] ?? '';
    if (!is_string($gelen) || !hash_equals(form_anahtari(), $gelen)) {
        http_response_code(400);
        exit('Formun süresi dolmuş. Önceki sayfaya dönüp sayfayı yenileyin ve tekrar deneyin.');
    }
}

// Formdan ya da adresten gelen değeri düz metin olarak alır.
function gelen(array $kaynak, string $ad): string
{
    $deger = $kaynak[$ad] ?? '';

    return is_string($deger) ? trim($deger) : '';
}
