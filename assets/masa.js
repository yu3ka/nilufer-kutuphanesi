// Sayfalar JavaScript olmadan da çalışır; bu dosya masadaki işi hızlandırır.

// Numara yazılırken üyenin ya da kitabın adını gösterir.
document.querySelectorAll('[data-sorgu]').forEach(function (kutu) {
    const bilgi = document.getElementById(kutu.getAttribute('aria-describedby'));
    const ipucu = bilgi.textContent;
    let bekleyen;
    let sonIstek = 0;

    function goster(metin, durum) {
        bilgi.textContent = metin;
        bilgi.dataset.durum = durum;
    }

    async function sor() {
        const no = kutu.value.trim();
        const istek = ++sonIstek;
        if (no === '') {
            goster(ipucu, '');
            return;
        }
        try {
            const cevap = await fetch('sorgu.php?' + kutu.dataset.sorgu + '=' + encodeURIComponent(no));
            const sonuc = await cevap.json();
            // Yavaş gelen eski cevap, yeni yazılan numaranın üstüne yazmasın
            if (istek === sonIstek) {
                goster(sonuc.metin, sonuc.durum);
            }
        } catch (hata) {
            if (istek === sonIstek) {
                goster(ipucu, '');
            }
        }
    }

    kutu.addEventListener('input', function () {
        clearTimeout(bekleyen);
        bekleyen = setTimeout(sor, 250);
    });

    if (kutu.value !== '') {
        sor();
    }
});

// Üye numarasından sonra Enter'a basınca form gönderilmez, kitap kutusuna geçilir.
const oduncFormu = document.querySelector('[data-odunc-formu]');
if (oduncFormu) {
    const uye = oduncFormu.elements.uye_no;
    const kitap = oduncFormu.elements.kitap_no;

    uye.addEventListener('keydown', function (olay) {
        if (olay.key === 'Enter' && kitap.value.trim() === '') {
            olay.preventDefault();
            kitap.focus();
        }
    });

    (uye.value === '' ? uye : kitap).focus();
}

// Silmeden önce sorar.
document.querySelectorAll('[data-onay]').forEach(function (form) {
    form.addEventListener('submit', function (olay) {
        if (!confirm(form.dataset.onay)) {
            olay.preventDefault();
        }
    });
});

// Kitap formu: seçilen kapağı kaydetmeden önce gösterir.
// Telefon fotoğrafları çok büyük olduğu için görsel gönderilmeden önce tarayıcıda küçültülür.
const kapakKutusu = document.querySelector('#kapak');
if (kapakKutusu) {
    const onizleme = document.querySelector('#kapak_onizleme');
    const kapakBilgisi = document.querySelector('#kapak_bilgi');
    const kaldir = document.querySelector('#kapak_kaldir');
    const kayitliKapak = onizleme.getAttribute('src');
    const kapakIpucu = kapakBilgisi.textContent;

    function kapagiGoster(adres) {
        onizleme.hidden = !adres;
        if (adres) {
            onizleme.src = adres;
        }
    }

    function kapakYaz(metin, durum) {
        kapakBilgisi.textContent = metin;
        kapakBilgisi.dataset.durum = durum;
    }

    kapakKutusu.addEventListener('change', function () {
        const dosya = kapakKutusu.files[0];
        kapakYaz(kapakIpucu, '');
        if (kaldir) {
            kaldir.checked = false;
        }
        if (!dosya) {
            kapagiGoster(kayitliKapak);
            return;
        }

        const resim = new Image();
        resim.onload = function () {
            const oran = Math.min(1, 1080 / resim.naturalHeight);
            const tuval = document.createElement('canvas');
            tuval.width = Math.round(resim.naturalWidth * oran);
            tuval.height = Math.round(resim.naturalHeight * oran);
            const cizim = tuval.getContext('2d');
            cizim.fillStyle = '#fff'; // saydam PNG'nin arkası siyah kalmasın
            cizim.fillRect(0, 0, tuval.width, tuval.height);
            cizim.drawImage(resim, 0, 0, tuval.width, tuval.height);
            tuval.toBlob(function (kucuk) {
                // Bu arada başka bir dosya seçildiyse onun üstüne yazma
                if (kucuk && kapakKutusu.files[0] === dosya) {
                    const tasiyici = new DataTransfer();
                    tasiyici.items.add(new File([kucuk], dosya.name.replace(/\.[^.]+$/, '') + '.jpg', {type: 'image/jpeg'}));
                    kapakKutusu.files = tasiyici.files;
                }
            }, 'image/jpeg', 0.85);
            kapagiGoster(resim.src);
        };
        resim.onerror = function () {
            kapakKutusu.value = '';
            kapagiGoster(kayitliKapak);
            kapakYaz('Bu dosya açılamadı. JPG, PNG ya da WebP bir görsel seçin.', 'hata');
        };
        resim.src = URL.createObjectURL(dosya);
    });

    if (kaldir) {
        kaldir.addEventListener('change', function () {
            kapakKutusu.value = '';
            kapagiGoster(kaldir.checked ? '' : kayitliKapak);
        });
    }
}

// Masadaki "Ödünç ver" / "İade al" seçimine tıklanınca imleç ilk numara kutusuna geçer.
document.querySelectorAll('.hizli-islem > label').forEach(function (secenek) {
    secenek.addEventListener('click', function () {
        setTimeout(function () {
            document.querySelector(secenek.htmlFor === 'islem_iade' ? '#iade_kitap' : '#uye_no').focus();
        });
    });
});

// Raf şeridini ok düğmeleriyle kaydırır. Kaydırılacak bir şey yoksa oklar gizli kalır,
// şeridin başında ve sonunda o yöndeki ok soluklaşır.
const raf = document.querySelector('.raf');
if (raf) {
    const oklar = document.querySelector('.oklar');
    const dugmeler = oklar.querySelectorAll('[data-kaydir]');

    function oklariAyarla() {
        const kaydirilabilir = raf.scrollWidth - raf.clientWidth;
        oklar.hidden = kaydirilabilir < 3;
        dugmeler.forEach(function (dugme) {
            const uctaMi = dugme.dataset.kaydir < 0
                ? raf.scrollLeft < 3
                : raf.scrollLeft > kaydirilabilir - 3;
            dugme.setAttribute('aria-disabled', uctaMi);
        });
    }

    dugmeler.forEach(function (dugme) {
        dugme.addEventListener('click', function () {
            raf.scrollBy({left: dugme.dataset.kaydir * raf.clientWidth * 0.8});
        });
    });
    raf.addEventListener('scroll', oklariAyarla, {passive: true});
    window.addEventListener('resize', oklariAyarla);
    oklariAyarla();
}

// Ekranın altında kalan bölümlerin hareketini, kaydırılıp görünene kadar bekletir.
// Hareketlerin kendisi stil.css dosyasındadır. Bu bölüm çalışmazsa her şey baştan görünür.
if ('IntersectionObserver' in window && matchMedia('(prefers-reduced-motion: no-preference)').matches) {
    const gozcu = new IntersectionObserver(function (gelenler) {
        gelenler.forEach(function (gelen) {
            if (gelen.isIntersecting) {
                gelen.target.classList.remove('bekliyor');
                gozcu.unobserve(gelen.target);
            }
        });
    }, {rootMargin: '0px 0px -60px 0px'});

    document.querySelectorAll('.bolum, .raf, .gun, .koyu, .kitaplik li, .kart-tablo tbody tr').forEach(function (parca) {
        if (parca.getBoundingClientRect().top > window.innerHeight) {
            parca.classList.add('bekliyor');
            gozcu.observe(parca);
        }
    });
}
