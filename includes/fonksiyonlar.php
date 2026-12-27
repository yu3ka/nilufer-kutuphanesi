<?php
// Sayfaların ortak kullandığı küçük yardımcı fonksiyonlar.

// Ekrana yazılan her veri buradan geçer. Böylece biri kitap adına
// <script> yazsa bile kod olarak çalışmaz, düz yazı olarak görünür.
function e($metin): string
{
    return htmlspecialchars((string) $metin, ENT_QUOTES, 'UTF-8');
}

function yonlendir(string $adres): void
{
    header('Location: ' . $adres);
    exit;
}

function bugun(): string
{
    return date('Y-m-d');
}

// 2026-10-28 değerini "28 Ekim 2026" biçiminde yazar.
function tarih_yaz(string $tarih): string
{
    $aylar = [1 => 'Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran',
        'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'];
    $t = new DateTime($tarih);

    return $t->format('j') . ' ' . $aylar[(int) $t->format('n')] . ' ' . $t->format('Y');
}

function gun_adi(string $tarih): string
{
    $gunler = ['Pazar', 'Pazartesi', 'Salı', 'Çarşamba', 'Perşembe', 'Cuma', 'Cumartesi'];

    return $gunler[(int) (new DateTime($tarih))->format('w')];
}

// 2026-10-28 değerini "28 Ekim" biçiminde yazar.
function gun_ay(string $tarih): string
{
    return substr(tarih_yaz($tarih), 0, -5);
}

// Son iade gününe kalan süreyi söyler: "Bugün", "Yarın", "6 gün kaldı".
function kalan_yaz(int $gun): string
{
    return $gun === 0 ? 'Bugün' : ($gun === 1 ? 'Yarın' : $gun . ' gün kaldı');
}

// assets/simgeler.svg içindeki küçük simgelerden birini yazar.
// Simgeler süstür, yanlarında her zaman yazı ya da aria-label bulunur.
function simge(string $ad): string
{
    return '<svg class="simge simge-' . $ad . '" aria-hidden="true"><use href="assets/simgeler.svg#' . $ad . '"></use></svg>';
}

// Görevli hızlı yazabilsin diye 877, k877 ve K-0877 aynı kitap sayılır.
function kitap_no_duzelt(string $no): string
{
    $no = trim($no);
    if (preg_match('/^k?[\s-]*(\d{1,4})$/i', $no, $parca)) {
        return 'K-' . str_pad($parca[1], 4, '0', STR_PAD_LEFT);
    }

    return $no;
}

// 33 ile 033 aynı üyedir.
function uye_no_duzelt(string $no): string
{
    $no = trim($no);
    if (preg_match('/^\d{1,3}$/', $no)) {
        return str_pad($no, 3, '0', STR_PAD_LEFT);
    }

    return $no;
}

// Hazırlanmış sorguyu çalıştırır. Kullanıcıdan gelen değer SQL metnine
// eklenmez, ? yerine ayrı gönderilir (SQL enjeksiyonuna karşı).
function sorgu(PDO $db, string $sql, array $degerler = []): PDOStatement
{
    $sorgu = $db->prepare($sql);
    $sorgu->execute($degerler);

    return $sorgu;
}

// LIKE aramasında % ve _ özel işarettir; aranan metinde geçerse etkisizleştirilir.
function arama_kalibi(string $aranan): string
{
    return '%' . addcslashes($aranan, '%_\\') . '%';
}

// Yönlendirmeden sonra bir kez gösterilecek mesaj.
function mesaj_birak(string $metin, string $tur = 'success'): void
{
    $_SESSION['mesaj'] = ['metin' => $metin, 'tur' => $tur];
}

function mesaj_al(): ?array
{
    $mesaj = $_SESSION['mesaj'] ?? null;
    unset($_SESSION['mesaj']);

    return $mesaj;
}
