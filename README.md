# Araba Galerisi — Hafta 10: Kayıt Formu ve Şifre Gücü

## Yapılan Geliştirmeler (`kayit.php`)
- **Kullanıcı Adı Temizleme (`kadi_temizle`):** Girilen kullanıcı adındaki boşlukları temizler, küçük harfe dönüştürür ve geçersiz özel karakterleri ayıklar.
- **Şifre Gücü Ölçer (`sifre_puani($s)`):** Uzunluk ($\ge 8$), büyük harf, küçük harf, rakam ve özel karakter kriterlerinin her biri için 1 puan vererek 0–5 arası puan hesaplar ve formun altında **Zayıf / Orta / Güçlü** durumunu gösterir.
- **Maskeli E-postayla Karşılama (`eposta_maskele`):** Başarılı kayıt sonrası kullanıcıyı maskelenmiş e-posta adresiyle (`er*******@gmail.com`) karşılar.

## 4 Farklı Deneme Ekran Görüntüleri

| 1. Zayıf Şifre ve Hatalı Giriş | 2. Orta Şifre Denemesi |
| :---: | :---: |
| ![Zayıf Şifre Denemesi](deneme1_zayif.png) | ![Orta Şifre Denemesi](deneme2_orta.png) |

| 3. Güçlü Şifre ve Maskeli Karşılama | 4. Tekrarlanan Kullanıcı Adı Kontrolü |
| :---: | :---: |
| ![Güçlü Şifre ve Karşılama](deneme3_guclu_karsilama.png) | ![Aynı Kullanıcı Adı Kontrolü](deneme4_ayni_kadi.png) |
---

## Hafta 11 — Arama ve Sıralama

- **Vitrin Arama ve Sıralama (`index.php`):** Marka/model arama kutusu ile 3 farklı sıralama seçeneği (Fiyat Artan, Fiyat Azalan, Model Yılı Yeni) eklendi.
- **Kabarcık Sıralama (`kabarcik_sirala`):** Araba dizilerini fiyata göre sıralayan Bubble Sort fonksiyonu `fonksiyonlar.php` içinde yazıldı ve PHP'nin yerleşik `usort()` fonksiyonu ile karşılaştırılarak sonuçların birebir eşleştiği doğrulandı.
- **Kayıt Kontrolü:** `kayit.php` üzerinde mükerrer kullanıcı adı denetimi aktif olarak çalışmaktadır.
---

## Hafta 12 — Giriş, Koruma ve Birim Testler

- **Oturum Yönetimi ve Korumalı Sayfa:** `giris.php`, `cikis.php` ve oturum kontrolü yapan `araba_ekle.php` eklendi; üst menü (`ust.php`) kullanıcının giriş durumuna göre dinamik olarak güncellenmektedir.
- **Birim Testler (`testler.php`):** Projede yazılan her fonksiyon (`kadi_temizle`, `sifre_puani`, `eposta_maskele`, `kabarcik_sirala`) için en az ikişer test senaryosu yazıldı ve tüm testlerin başarıyla geçtiği doğrulandı.

### Birim Test Sonuçları (`testler.php`)
![Birim Test Sonuçları](testler.png)

## Hafta 13 - Kalıcı Galeri ve Satış Kaydı
- Vitrin `arabalar.json` dosyasından okur, `araba_ekle.php` dosyaya yazar.
- Üyeler `uyeler.json` dosyasında `password_hash` özetiyle saklanır.
- Satışlar `satislar.txt` dosyasına `tarih;marka;model;fiyat` formatında kaydedilir ve toplam tutar vitrinin altında gösterilir.

![arabalar.json ekran görüntüsü](json_ekran.png)

## Hafta 14 - Dönem Projesi Kontrol Listesi
- [x] Vitrin (`index.php`) arabaları `arabalar.json` dosyasından okuyor.
- [x] `araba_ekle.php` yeni arabaları `arabalar.json` dosyasına kalıcı olarak yazıyor.
- [x] Ayrıntı sayfası (`arac.php`) verileri doğrudan `arabalar.json` dosyasından çekiyor.
- [x] Üyeler `uyeler.json` dosyasında `password_hash` özetiyle saklanıyor, `giris.php` `password_verify` ile doğruluyor.
- [x] Satış işlemleri `satislar.txt` dosyasına `tarih;marka;model;fiyat` formatında kaydediliyor ve satılan araba vitrinden kaldırılıyor.
- [x] Vitrinin altında toplam satış tutarı ve adedi gösteriliyor.
- [x] Arama ve sıralama (`kabarcik_sirala` ve `usort`) çalışıyor.
- [x] Yönetim paneli (`yonetim.php`) oturum korumalı ve `arabalar.json` ile senkron çalışıyor.
- [x] Depoda düz metin (gerçek) şifre ve eski MySQL bağımlılıkları bulunmuyor.
