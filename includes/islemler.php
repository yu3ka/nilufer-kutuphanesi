<?php
// Ödünç verme ve iade alma işlemleri.

// Ödünç kaydını kitap ve üye bilgisiyle birlikte getiren ortak sorgu.
// oduncler tablosunda yalnız kimlikler durur; adlar JOIN ile gelir.
const ODUNC_SORGUSU = '
    SELECT o.id, o.odunc_tarihi, o.son_tarih, o.iade_tarihi, o.ceza,
           k.id AS kitap_id, k.kitap_no, k.ad AS kitap_adi, k.yazar, k.raf, k.kapak,
           u.id AS uye_id, u.uye_no, u.ad_soyad, u.telefon
    FROM oduncler o
    INNER JOIN kitaplar k ON k.id = o.kitap_id
    INNER JOIN uyeler u ON u.id = o.uye_id
';

function odunc_getir(PDO $db, int $id): ?array
{
    return sorgu($db, ODUNC_SORGUSU . ' WHERE o.id = ?', [$id])->fetch() ?: null;
}

// Kitap şu an bir üyedeyse o ödünç kaydını getirir, raftaysa null döner.
function kitabin_acik_odunc_kaydi(PDO $db, string $kitapNo): ?array
{
    return sorgu(
        $db,
        ODUNC_SORGUSU . ' WHERE k.kitap_no = ? AND o.iade_tarihi IS NULL',
        [$kitapNo]
    )->fetch() ?: null;
}

function uyedeki_kitap_sayisi(PDO $db, int $uyeId): int
{
    return (int) sorgu(
        $db,
        'SELECT COUNT(*) FROM oduncler WHERE uye_id = ? AND iade_tarihi IS NULL',
        [$uyeId]
    )->fetchColumn();
}

// Kitabı üyeye verir. Sonuç: ['hata' => '', 'id' => 12] ya da ['hata' => 'neden', 'id' => 0]
function odunc_ver(PDO $db, string $uyeNo, string $kitapNo): array
{
    // Kontroller ve kayıt tek işlem (transaction) içindedir. FOR UPDATE satırları
    // kilitler; iki bilgisayar aynı kitabı aynı anda vermeye kalkarsa ikincisi bekler.
    $db->beginTransaction();

    $uye = sorgu($db, 'SELECT * FROM uyeler WHERE uye_no = ? FOR UPDATE', [$uyeNo])->fetch();
    $kitap = sorgu($db, 'SELECT * FROM kitaplar WHERE kitap_no = ? FOR UPDATE', [$kitapNo])->fetch();
    $acikKayit = $kitap ? kitabin_acik_odunc_kaydi($db, $kitapNo) : null;

    $hata = '';
    if (!$uye) {
        $hata = $uyeNo . ' numaralı üye bulunamadı. Numarayı kontrol edin.';
    } elseif (!$kitap) {
        $hata = $kitapNo . ' numaralı kitap bulunamadı. Numarayı kontrol edin.';
    } elseif ($acikKayit) {
        $hata = $kitap['ad'] . ' rafta değil. ' . $acikKayit['uye_no'] . ' numaralı üyede, son iade tarihi '
            . tarih_yaz($acikKayit['son_tarih']) . '.';
    } elseif (uyedeki_kitap_sayisi($db, $uye['id']) >= EN_FAZLA_KITAP) {
        $hata = $uye['ad_soyad'] . ' adlı üyede zaten ' . EN_FAZLA_KITAP
            . ' kitap var. Yeni kitap için önce birini iade etmeli.';
    }

    if ($hata !== '') {
        $db->rollBack();

        return ['hata' => $hata, 'id' => 0];
    }

    sorgu(
        $db,
        'INSERT INTO oduncler (uye_id, kitap_id, odunc_tarihi, son_tarih) VALUES (?, ?, ?, ?)',
        [$uye['id'], $kitap['id'], bugun(), son_iade_tarihi(bugun())]
    );
    $id = (int) $db->lastInsertId();
    $db->commit();

    return ['hata' => '', 'id' => $id];
}

// Kitabı geri alır, cezayı hesaplayıp kayda yazar.
// Ceza kayıtta saklanır: kural ileride değişse bile eski iadelerin cezası değişmez.
function iade_al(PDO $db, string $kitapNo): array
{
    $db->beginTransaction();

    $kayit = sorgu(
        $db,
        ODUNC_SORGUSU . ' WHERE k.kitap_no = ? AND o.iade_tarihi IS NULL FOR UPDATE',
        [$kitapNo]
    )->fetch();

    if (!$kayit) {
        $db->rollBack();

        return ['hata' => $kitapNo . ' numaralı kitap şu an kimsede görünmüyor.', 'id' => 0];
    }

    sorgu(
        $db,
        'UPDATE oduncler SET iade_tarihi = ?, ceza = ? WHERE id = ?',
        [bugun(), gecikmeleri_hesapla([$kayit])[0]['ceza'], $kayit['id']]
    );
    $db->commit();

    return ['hata' => '', 'id' => (int) $kayit['id']];
}
