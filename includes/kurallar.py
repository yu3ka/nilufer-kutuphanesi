# Kütüphanenin tarih ve ceza hesabı. Tarihler Python'un datetime modülüyle hesaplanır.
# Kural değişirse yalnız bu dosya değişir; sayfalardaki yazılar da buradan gelir.
# PHP sayfaları bu dosyayı includes/kurallar.php üzerinden çalıştırır.
import json
import sys
from datetime import date, timedelta

ODUNC_SURESI = 15     # Kitap kaç gün üyede kalabilir
UCRETSIZ_GUN = 3      # Gecikmenin ilk kaç günü ücretsiz
GUNLUK_CEZA = 5       # Sonraki her gün için TL
EN_FAZLA_CEZA = 100   # Ceza bu tutarı geçemez (TL)


# Kitap bu tarihte verilirse en geç hangi gün geri gelmeli?
def son_iade_tarihi(odunc_tarihi):
    return odunc_tarihi + timedelta(days=ODUNC_SURESI)


# Son iade tarihinden sonra kaç gün geçmiş? Süre dolmadıysa 0 döner.
def gecikme_gunu(son_tarih, iade_tarihi):
    return max((iade_tarihi - son_tarih).days, 0)


# Son iade tarihine kaç gün var? Süre dolduysa 0 döner.
def kalan_gun(son_tarih, bugun):
    return max((son_tarih - bugun).days, 0)


# Ceza kuralı: ilk 3 gün ücretsiz, sonra günde 5 TL, en çok 100 TL.
# Cezayı hesaplayan tek yer burasıdır.
def gecikme_cezasi(son_tarih, iade_tarihi):
    ucretli_gun = max(gecikme_gunu(son_tarih, iade_tarihi) - UCRETSIZ_GUN, 0)
    return min(ucretli_gun * GUNLUK_CEZA, EN_FAZLA_CEZA)


# PHP'den gelen isteği okur, sonucu JSON olarak geri yazar.
def main():
    istek = json.load(sys.stdin)
    yanit = {
        "kurallar": {
            "odunc_suresi": ODUNC_SURESI,
            "ucretsiz_gun": UCRETSIZ_GUN,
            "gunluk_ceza": GUNLUK_CEZA,
            "en_fazla_ceza": EN_FAZLA_CEZA,
        },
        "kayitlar": [],
    }

    if "odunc_tarihi" in istek:
        odunc_tarihi = date.fromisoformat(istek["odunc_tarihi"])
        yanit["son_tarih"] = son_iade_tarihi(odunc_tarihi).isoformat()

    for son, iade in istek.get("kayitlar", []):
        son_tarih = date.fromisoformat(son)
        iade_tarihi = date.fromisoformat(iade)
        yanit["kayitlar"].append({
            "gecikme": gecikme_gunu(son_tarih, iade_tarihi),
            "kalan": kalan_gun(son_tarih, iade_tarihi),
            "ceza": gecikme_cezasi(son_tarih, iade_tarihi),
        })

    print(json.dumps(yanit))


if __name__ == "__main__":
    main()
