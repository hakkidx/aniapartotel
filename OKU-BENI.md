# Anı Apart Otel – statik web sitesi

PHP ve WordPress gerekmez. `index.html` dosyasını tarayıcıda açmanız yeterli; yayınlamak için tüm klasörü herhangi bir statik barındırmaya (hosting, Netlify, GitHub Pages vb.) yükleyin.

## Fotoğraflar (önemli)
Fotoğraflar bu pakete **dahil değil**: paketi hazırlarken internet erişimim yoktu ve diğer ZIP yalnızca fotoğraf adreslerini içeriyordu. Bu yüzden:
- Site şu an fotoğrafları **eski sitenin adreslerinden** gösterir (`assets/js/fallback.js` bunu otomatik yapar). Eski site yayında olduğu sürece görünürler.
- Kalıcı çözüm için fotoğrafları kendi klasörünüze indirin (103 dosya, internetli bilgisayarda bir kez):
  - Windows / macOS / Linux: `python3 gorselleri-indir.py` (Windows’ta `py gorselleri-indir.py`)
  - macOS / Linux: `sh gorselleri-indir.sh`
- İndirilemeyen dosyalar ekranda listelenir; `images.txt` içindeki ada göre `assets/images/` içine elle koyabilirsiniz.
- İndirme bittikten sonra site tamamen kendi dosyalarınızdan çalışır.

## Yapı
- Sayfalar: `index.html`, `hakkimizda.html`, `odalar.html`, `oda-<ad>.html` (12 oda), `plaj-olanaklar.html`, `galeri.html`, `konum.html`, `iletisim.html`
- Tasarım: `assets/css/main.css`, `assets/js/main.js` (WordPress temasındakiyle aynı dosyalar)
- Metin değiştirmek için ilgili `.html` dosyasını bir metin düzenleyicide açın. Telefon, e-posta, adres vb. birkaç sayfada (başlık, alt bilgi, iletişim, oda sayfaları) tekrar eder; hepsini değiştirmeyi unutmayın.
