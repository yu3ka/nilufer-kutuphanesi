<?php
// Tarih ve ceza hesabı Python'dadır: includes/kurallar.py
// Bu dosya hesap yapmaz; tarihleri Python'a gönderir, sonucu sayfalara verir.

const EN_FAZLA_KITAP = 3;    // Bir üyede aynı anda en çok kaç kitap olabilir

// Python'u çalıştırır. İstek de yanıt da JSON biçimindedir.
function python_hesapla(array $istek): array
{
    foreach (PYTHON_KOMUTLARI as $komut) {
        $islem = @proc_open([$komut, __DIR__ . '/kurallar.py'], [['pipe', 'r'], ['pipe', 'w']], $borular);
        if (!$islem) {
            continue; // Bu adla Python yok, sıradakini dene
        }
        @fwrite($borular[0], json_encode((object) $istek));
        fclose($borular[0]);
        $yanit = json_decode(stream_get_contents($borular[1]), true);
        fclose($borular[1]);

        if (proc_close($islem) === 0 && is_array($yanit)) {
            return $yanit;
        }
    }

    // Ceza hesaplanamıyorsa işlem durur. 0 TL deyip devam etseydik kayda yanlış ceza yazılırdı.
    http_response_code(500);
    exit('Tarih ve ceza hesabı yapılamadı. Python 3 kurulu mu ve includes/ayarlar.php içindeki '
        . 'PYTHON_KOMUTLARI doğru mu, kontrol edin.');
}

// Sayfalarda yazan kural sayıları: odunc_suresi, ucretsiz_gun, gunluk_ceza, en_fazla_ceza
function kurallar(): array
{
    return python_hesapla([])['kurallar'];
}

function son_iade_tarihi(string $oduncTarihi): string
{
    return python_hesapla(['odunc_tarihi' => $oduncTarihi])['son_tarih'];
}

// Her ödünç kaydına Python'un hesapladığı gecikme, kalan ve ceza değerlerini ekler.
// Kayıtların hepsi tek seferde gönderilir, her satır için Python yeniden açılmaz.
function gecikmeleri_hesapla(array $kayitlar): array
{
    if (!$kayitlar) {
        return [];
    }

    $tarihler = [];
    foreach ($kayitlar as $kayit) {
        $tarihler[] = [$kayit['son_tarih'], $kayit['iade_tarihi'] ?? bugun()];
    }
    $sonuclar = python_hesapla(['kayitlar' => $tarihler])['kayitlar'];

    foreach ($kayitlar as $sira => $kayit) {
        $kayitlar[$sira]['gecikme'] = $sonuclar[$sira]['gecikme'];
        $kayitlar[$sira]['kalan'] = $sonuclar[$sira]['kalan'];
        // İade edilmiş kitabın cezası veritabanında yazılıdır, yeniden hesaplanmaz.
        if ($kayit['iade_tarihi'] === null) {
            $kayitlar[$sira]['ceza'] = $sonuclar[$sira]['ceza'];
        }
    }

    return $kayitlar;
}
