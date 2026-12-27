# Tarih ve ceza kuralının testi. Proje klasöründe şu komutla çalışır:
#   python testler/ceza_testi.py      (Mac ve Linux'ta: python3)
import sys
from datetime import date
from pathlib import Path

sys.dont_write_bytecode = True
sys.path.insert(0, str(Path(__file__).resolve().parent.parent / "includes"))

from kurallar import gecikme_cezasi, gecikme_gunu, kalan_gun, son_iade_tarihi

hata_sayisi = 0


def kontrol(aciklama, beklenen, bulunan):
    global hata_sayisi
    if beklenen == bulunan:
        print("GEÇTİ ", aciklama)
    else:
        hata_sayisi += 1
        print(f"KALDI  {aciklama}: beklenen {beklenen}, bulunan {bulunan}")


son = date(2026, 10, 28)

kontrol("Erken iade cezasız", 0, gecikme_cezasi(son, date(2026, 10, 20)))
kontrol("Son gün iade cezasız", 0, gecikme_cezasi(son, date(2026, 10, 28)))
kontrol("1 gün gecikme ücretsiz", 0, gecikme_cezasi(son, date(2026, 10, 29)))
kontrol("3 gün gecikme ücretsiz", 0, gecikme_cezasi(son, date(2026, 10, 31)))
kontrol("4 gün gecikme 5 TL", 5, gecikme_cezasi(son, date(2026, 11, 1)))
kontrol("5 gün gecikme 10 TL", 10, gecikme_cezasi(son, date(2026, 11, 2)))
kontrol("22 gün gecikme 95 TL", 95, gecikme_cezasi(son, date(2026, 11, 19)))
kontrol("23 gün gecikme 100 TL", 100, gecikme_cezasi(son, date(2026, 11, 20)))
kontrol("24 gün gecikme yine 100 TL", 100, gecikme_cezasi(son, date(2026, 11, 21)))
kontrol("Erken iadede gecikme 0 gün", 0, gecikme_gunu(son, date(2026, 10, 20)))
kontrol("Yıl değişince gün sayısı doğru", 65, gecikme_gunu(son, date(2027, 1, 1)))
kontrol("29 Şubat hesaba katılıyor", 2, gecikme_gunu(date(2028, 2, 28), date(2028, 3, 1)))
kontrol("Son güne 6 gün kaldı", 6, kalan_gun(son, date(2026, 10, 22)))
kontrol("Süresi dolan kitapta kalan gün 0", 0, kalan_gun(son, date(2026, 11, 5)))
kontrol("Ödünç süresi 15 gün", date(2026, 10, 28), son_iade_tarihi(date(2026, 10, 13)))

print("\nBütün testler geçti." if hata_sayisi == 0 else f"\n{hata_sayisi} test kaldı.")
sys.exit(0 if hata_sayisi == 0 else 1)
