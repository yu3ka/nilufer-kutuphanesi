# Nilüfer Kütüphanesi

Mahalle kütüphanesi için ödünç verme, iade alma ve gecikme cezası takibi. Ders için hazırlanmış takım projesidir. Site PHP, PDO, MySQL ve Bootstrap 5 ile, tarih ve ceza hesabı Python ile yazılmıştır.

**Canlı site:** [niluferkutuphanesi.asyaglryzz.com.tr](https://niluferkutuphanesi.asyaglryzz.com.tr)

Kütüphanede 2.000 kitap ve 400 üye var. Ödünç kayıtları kâğıt kartlara yazıldığı için geciken kitaplar ancak raf sayımında ortaya çıkıyor. Bu program kartların yerini alır.

![Masa ekranı](docs/masa.png)

**Bu sayfada:** [Gerekenler](#gerekenler) · [Bilgisayarda çalıştırma](#bilgisayarda-çalıştırma) · [Kullanım](#kullanım) · [Kurallar](#kurallar) · [Klasör ağacı](#klasör-ağacı) · [Bağımlılık ağacı](#bağımlılık-ağacı) · [Veritabanı](#veritabanı) · [Test](#test)

## Gerekenler

| Program | En düşük sürüm | Ne işe yarıyor |
| --- | --- | --- |
| PHP | 7.4 | Site |
| MySQL ya da MariaDB | XAMPP ile gelen yeterli | Kayıtlar |
| Python | 3.7 | Tarih ve ceza hesabı |

XAMPP; PHP, MySQL (MariaDB) ve Apache'yi birlikte kurar. Python ayrıca kurulur. Başka paket kurmaya gerek yoktur: `composer install`, `pip install` ve `npm install` adımları yok, internet bağlantısı da gerekmez.

## Bilgisayarda çalıştırma

İki yol var. Windows'ta XAMPP yolunu kullanın.

### 1. yol: XAMPP (Windows ve Mac)

1. [XAMPP](https://www.apachefriends.org)'ı ve [Python 3](https://www.python.org/downloads/)'ü kurun. Windows'ta Python kurulumunun ilk ekranındaki **Add python.exe to PATH** kutusunu işaretleyin.
2. Bu sayfanın üstündeki yeşil **Code** düğmesinden **Download ZIP** ile projeyi indirip açın.
3. Çıkan klasörün adını `nilufer-kutuphanesi` yapın ve XAMPP'in `htdocs` klasörüne taşıyın. `index.php` dosyası `htdocs/nilufer-kutuphanesi/index.php` konumunda olmalı.
4. XAMPP panelinde **Apache** ve **MySQL**'i başlatın. Python'u panel açıkken kurduysanız paneli önce kapatıp yeniden açın.
5. `http://localhost/phpmyadmin` adresinde `nilufer_kutuphanesi` adlı bir veritabanı oluşturun. Karşılaştırma: `utf8mb4_turkish_ci`.
6. Veritabanını seçin, **İçe Aktar** sekmesinden `veritabani/kutuphane.sql` dosyasını yükleyin.
7. `http://localhost/nilufer-kutuphanesi` adresini açın.

### 2. yol: Terminal (Mac ve Linux)

PHP, MySQL ya da MariaDB ve Python 3 kuruluysa, veritabanı da çalışıyorsa:

```bash
git clone <depo-adresi> nilufer-kutuphanesi
cd nilufer-kutuphanesi
mysql -u root -e "CREATE DATABASE nilufer_kutuphanesi CHARACTER SET utf8mb4 COLLATE utf8mb4_turkish_ci"
mysql -u root nilufer_kutuphanesi < veritabani/kutuphane.sql
php -S localhost:8000
```

Sonra `http://localhost:8000` adresini açın. `<depo-adresi>` yerine **Code** düğmesinde yazan adresi koyun. `php -S` yalnız denemek içindir, yayında Apache kullanılır.

### Giriş bilgisi

Kullanıcı adı `ayse`, şifre `nilufer123`. Bu şifre yalnız kendi bilgisayarınızda geçerlidir, canlı sitenin şifresi farklıdır.

### Bir sorun çıkarsa

| Görünen | Yapılacak |
| --- | --- |
| "Veritabanına bağlanılamadı" | MySQL çalışıyor mu, `nilufer_kutuphanesi` veritabanı oluşturuldu mu bakın. MySQL şifreniz varsa `includes/ayarlar.php` içine yazın. |
| "Tarih ve ceza hesabı yapılamadı" | Site Python'u bulamamıştır. `where python` (Windows) ya da `which python3` (Mac, Linux) komutunun gösterdiği yolu `includes/ayarlar.php` içindeki `PYTHON_KOMUTLARI` listesinin başına yazın. |
| Kapak yüklerken "yazma izni yok" | `assets/kapaklar/yuklenen` klasörüne yazma izni verin. |

Python çalışmadan ödünç ve iade kaydedilmez, böylece kayda yanlış ceza yazılmaz.

## Kullanım

Örnek veritabanında 40 kitap ve 20 üye var. Aşağıdaki numaralarla hemen deneyebilirsiniz. Numaranın başındaki `K-` ve sıfırları yazmak gerekmez.

### Kitap ödünç vermek

![Ödünç ver ekranı](docs/odunc.png)

1. Menüden **Ödünç ver**'i açın.
2. Üye no kutusuna `145`, Kitap no kutusuna `401` yazın. Kutuların altında üyenin ve kitabın adı görünür.
3. Enter'a basın. Son iade tarihi 15 gün sonrası olarak yazılır, ekranda ödünç kartı çıkar.

Kitap başka bir üyedeyse ya da üyede zaten 3 kitap varsa program nedenini söyler ve kayıt yapmaz.

### Kitap iade almak

![İade al ekranı](docs/iade.png)

1. Menüden **İade al**'ı açın.
2. Kitap no kutusuna `1021` yazıp **Kaydı bul**'a basın. Kart, kitabın kimde olduğunu, kaç gün geciktiğini ve cezasını gösterir.
3. **İade al** düğmesine basın. Ceza kayda yazılır, kitap rafa döner.

### Geciken kitapları görmek

![Gecikenler ekranı](docs/gecikenler.png)

**Gecikenler** sayfası geciken her kitabı, üyeyi, gecikme gününü ve bugünkü cezayı listeler. Satırdaki **İade al** düğmesi o kitabın iade ekranını açar.

### Kitap ve üye kayıtları

**Kitaplar** ve **Üyeler** sayfalarında arama, ekleme, düzenleme ve silme yapılır. Kitap formunda kapak görseli yüklenebilir; yüklenmeyen kitaba program kendisi bir kapak çizer. Ödünç geçmişi olan kitap ve üye silinemez.

### Örnek kayıtlara dönmek

`veritabani/kutuphane.sql` dosyasını yeniden yükleyin. Dosya tabloları silip baştan kurar, örnek tarihleri o güne göre ayarlar. Gerçek kayıt girilmiş bir veritabanına yüklemeyin.

## Kurallar

- Ödünç süresi 15 gündür. Bir üyede aynı anda en fazla 3 kitap olabilir.
- Gecikmenin ilk 3 günü ücretsizdir. Sonraki her gün 5 TL, en çok 100 TL ceza yazılır.
- Örnek: 4 gün gecikme 5 TL, 12 gün gecikme 45 TL, 23 gün ve üstü 100 TL.

Tarihleri Python'un `datetime` modülü hesaplar. Cezayı yalnız `includes/kurallar.py` içindeki `gecikme_cezasi()` fonksiyonu hesaplar. Süre ve ceza sayıları da o dosyanın başındadır. Kural değişirse yalnız orası değişir, sayfalardaki yazılar da yeni kurala uyar.

PHP hesap yapmaz: `includes/kurallar.php` tarihleri Python'a gönderir, sonucu sayfaya verir. 3 kitap sınırı tarih hesabı olmadığı için bu dosyadadır.

## Klasör ağacı

```text
nilufer-kutuphanesi/
├── index.php                 Masa: hızlı ödünç ve iade, gecikenler, yaklaşan iadeler
├── odunc.php                 Ödünç ver
├── iade.php                  İade al
├── gecikenler.php            Geciken kitaplar
├── kitaplar.php              Kitap listesi ve arama
├── kitap.php                 Kitap ayrıntısı ve ödünç geçmişi
├── kitap_form.php            Kitap ekleme ve düzenleme
├── kitap_sil.php
├── uyeler.php                Üye listesi ve arama
├── uye.php                   Üye ayrıntısı ve ödünç geçmişi
├── uye_form.php              Üye ekleme ve düzenleme
├── uye_sil.php
├── sorgu.php                 Numara yazılırken adı getiren JSON yanıtı
├── giris.php, cikis.php      Görevli oturumu
├── includes/                 Tarayıcıdan açılmayan ortak dosyalar
│   ├── ayarlar.php           Veritabanı bağlantısı ve Python komutu
│   ├── kurallar.py           Tarih ve ceza hesabı (Python datetime)
│   ├── kurallar.php          Tarihleri Python'a gönderir, sonucu sayfalara verir
│   ├── islemler.php          Ödünç verme ve iade alma
│   ├── kapak.php             Kitap kapağının çizimi ve yüklenen görselin denetimi
│   └── ...                   Bağlantı, oturum, ortak sayfa parçaları
├── veritabani/
│   └── kutuphane.sql         Tablolar ve örnek kayıtlar
├── testler/
│   └── ceza_testi.py         Tarih ve ceza kuralının testi
├── assets/
│   ├── stil.css, masa.js     Sitenin kendi stili ve betiği
│   ├── bootstrap.*           Bootstrap 5.3.8
│   ├── yazi/                 Yazı tipleri ve lisans metinleri
│   ├── gorseller/            Sayfa görselleri
│   └── kapaklar/             40 kitabın kapak çizimi
│       └── yuklenen/         Görevlilerin yüklediği kapaklar (depoya girmez)
├── docs/                     Bu sayfadaki ekran görüntüleri
├── composer.json             PHP sürümü ve gereken eklentiler
├── composer.lock
└── requirements.txt          Python sürümü
```

## Bağımlılık ağacı

```text
nilufer-kutuphanesi
├── PHP >= 7.4                      composer.json, composer.lock
│   ├── ext-pdo, ext-pdo_mysql      Veritabanı bağlantısı
│   ├── ext-mbstring                Türkçe harfli metinlerin uzunluğu
│   ├── ext-json                    PHP ile Python arasındaki veri
│   └── ext-session                 Görevli oturumu
├── Python >= 3.7                   requirements.txt
│   └── datetime, json, sys         Python'un içinde gelir
├── MySQL ya da MariaDB
└── Projenin içinde hazır gelenler
    ├── Bootstrap 5.3.8             MIT
    ├── Fraunces                    SIL Open Font License
    └── DM Sans                     SIL Open Font License
```

PHP eklentileri XAMPP'te açık gelir. Composer kuruluysa `composer check-platform-reqs` komutu eksik olanı gösterir. Sitenin Python'u çalıştırabilmesi için PHP'nin `proc_open` fonksiyonu da açık olmalıdır.

## Veritabanı

```text
uyeler 1 ───< oduncler >─── 1 kitaplar        gorevliler
```

| Tablo | İçeriği |
| --- | --- |
| `uyeler` | Üye numarası, ad soyad, grup, telefon |
| `kitaplar` | Kitap numarası, ad, yazar, raf, yüklenen kapağın dosya adı |
| `oduncler` | Hangi üye hangi kitabı ne zaman aldı, son iade tarihi, iade tarihi, ceza |
| `gorevliler` | Giriş yapan görevliler (şifre özet olarak saklanır) |

`oduncler.iade_tarihi` boşsa kitap hâlâ üyededir.

## Test

Proje klasöründe:

```bash
python testler/ceza_testi.py
```

Mac ve Linux'ta komut `python3` ile başlar. Test, kuraldaki sınır günlerini (3, 4, 23 gün gibi), ay ve yıl geçişlerini dener. Veritabanı ve site kapalıyken de çalışır.

## İnternette yayınlama

`includes/ayarlar.php` içindeki bağlantı bilgilerini değiştirin. Hostingin PHP'den Python çalıştırmaya (`proc_open`) izin vermesi gerekir, bunu önceden sorun. `.git` klasörünü yüklemeyin ve örnek şifreyi kullanmayın.

## Kaynaklar

[Bootstrap](https://getbootstrap.com) (MIT). Yazı tiplerinin lisans metinleri `assets/yazi/` içindedir. Logo ve simgeler bu proje için hazırlanmış SVG dosyalarıdır. Kolajlar, kitap kapaklarındaki çizimler ve salon görseli yapay zekâ ile üretilmiştir.

Kütüphane, görevli ve üyeler hayalidir. Kapaklar gerçek baskıların kapağı değildir.
