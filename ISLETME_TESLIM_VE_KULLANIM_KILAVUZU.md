# Deste Çiçekçilik — İşletme Teslim & Yönetim Paneli Kullanım Kılavuzu

Bu kılavuz, sitenin yönetimini devralan işletme yöneticisi ve atölye ekibi için hazırlanmıştır. Tüm temel işlemler teknik bilgi gerektirmeden Yönetim Paneli üzerinden yapılır.

---

## 1. Hızlı Giriş Adresleri

* **Canlı Mağaza:** `https://aksaraydestecicekcilik.com`
* **Yönetim Paneli:** `https://aksaraydestecicekcilik.com/admin`
* **Usta Atölye Ekranı (KDS):** `https://aksaraydestecicekcilik.com/usta` *(Tablet veya dükkân bilgisayarı için)*
* **Giriş Ekranı:** `https://aksaraydestecicekcilik.com/giris`

---

## 2. Günlük Mağaza & Ürün Yönetimi

### Ürün Ekleme ve Ana Sayfa Sıralaması
1. Sol menüden **Çiçek & Ürünler** sayfasına girin.
2. Her ürünün solundaki **Sıra** kutucuğuna `1`, `2`, `3` gibi numaralar yazıp sağ üstteki **Sıralamayı Kaydet** butonuna basın.
   * Küçük numara ana sayfada (ilk 8 aktif ürün) ve **Tüm Ürünler (`/tum-urunler`)** kataloğunda daha önce görünür.
3. Müşteriler üst menüdeki **Tüm Ürünler** sayfasından çiçek adı/türüne göre arama yapabilir ve fiyata göre sıralayabilir.

### Özel Gün Toplu Fiyat Güncelleme
* Sevgililer Günü, Anneler Günü gibi dönemlerde **Özel Gün Fiyatları** sekmesinden tüm ürünlere tek tıkla yüzdesel zam/indirim uygulayabilir, sonrasında **Geri Al (Rollback)** butonuyla eski fiyatlara dönebilirsiniz.

### Sipariş Takibi, Fotoğraf ve A4 Fiş Yazdırma
* **Usta KDS (`/usta`):** Yeni gelen siparişleri sesli uyarı ile listeler. Çiçek hazırlandığında telefon/tabletten fotoğrafını yükleyin, ardından **Kuryeye Verildi** ve **Teslim Edildi** adımlarını işaretleyin.
* **PayTR Güvenlik Koruması:** Kredi kartı ekranından ödeme tamamlamadan çıkan kişilerin siparişleri `/usta` atölye sırasına düşmez; yanlışlıkla ücretsiz çiçek hazırlanmaz.
* **A4 Fiş Baskısı:** Sipariş detayından **A4 Fiş Yazdır** ile zarf içi çiçek kartı notunu ve kurye fişini basabilirsiniz.

---

## 3. Ödeme, WhatsApp & SMS Otomasyonu (`/admin/automations`)

Sol menüdeki **PayTR, WhatsApp & SMS** sekmesi 3 bölümden oluşur:

### A) PayTR Sanal POS & Havale Ayarları
* **İlk Halinde Ne Çalışır?** Kapıda Ödeme (Nakit/POS) ve Banka Havalesi/EFT anında aktiftir. **Banka Adı, Hesap Sahibi ve IBAN** alanlarını kendi bilgilerinizle güncellemeyi unutmayın.
* **Kredi Kartı Açma:** İşletmeniz adına **PayTR** başvurusu onaylandıktan sonra PayTR Panel → Bilgi ekranındaki şu 3 alanı panele girip kaydedin:
  1. **Mağaza No (`Merchant ID`)**
  2. **Mağaza Parolası (`Merchant Key`)**
  3. **Gizli Anahtar (`Merchant Salt`)**
* PayTR Panelinizde **Bildirim URL (Callback URL)** kısmına admin panelde yazan `.../odeme/paytr/callback` adresini yapıştırın.
* Kaydettikten sonra sayfanın altındaki **PayTR Bağlantısını Test Et** butonuna basarak bağlantının sorunsuz çalıştığını doğrulayın.
* *Güvenlik Notu:* Müşterinin kart bilgileri hiçbir zaman sizin sunucunuza girilmez veya kaydedilmez; kart formu doğrudan PayTR güvenli penceresi içinde açılır.

### B) WhatsApp Mesaj Sistemi
* **Manuel Mod (Ücretsiz — Varsayılan):** Ek ücret ödemeden KDS ve Sipariş ekranındaki **WhatsApp ile Gönder** butonlarına basarak hazır mesaj + canlı fotoğraf/takip linkini müşteriye gönderebilirsiniz.
* **Tam Otomatik WhatsApp (UltraMsg):** İsterseniz **ultramsg.com** hesabı açıp WhatsApp QR okutarak aldığınız `Instance ID` ve `Token` bilgilerini girebilir, aşağıdaki otomatik olayları açabilirsiniz.

### C) SMS Otomasyonu (Netgsm — QR / Telefon Gerektirmez)
* **Netgsm** kurumsal hesabınızdaki **Kullanıcı Adı**, **API Şifresi** ve onaylı **Gönderici Başlığı** girildiğinde; sipariş onayı, canlı fotoğraf linki, kurye çıkışı ve teslimat bildirimleri müşteriye otomatik SMS olarak gider.
* **Canlı Test SMS Gönder** alanından kendi numaranıza test atıp son 10 gönderim kaydını tablodan takip edebilirsiniz.

---

## 4. Sözleşmeler & Yasal Metinler (`/admin/legal`)

Sol menüdeki **Sözleşmeler & Yasal** sekmesinden şu 4 metni müşteri önizlemesi eşliğinde düzenleyebilirsiniz:
* **KVKK Aydınlatma Metni**
* **Mesafeli Satış Sözleşmesi**
* **Ön Bilgilendirme Formu**
* **Teslimat & İade Şartları**

İsterseniz **Hazır Şablonu Düzenlemek İçin Doldur** butonuyla mevcut metni editöre çekip sadece istediğiniz maddeyi değiştirebilirsiniz. **Şirket Bilgilerini Düzenle** çekmecesinden de VKN, MERSİS, Ticaret Sicil ve adres bilgilerinizi güncelleyebilirsiniz.

---

## 5. Google SEO & Daha Üst Sıralar İçin Öneriler

Site teknik SEO açısından otomatik olarak şunları üretir:
* Dinamik **`/sitemap.xml`** (ana sayfa, tüm ürünler, kategoriler, Aksaray teslimat bölgeleri, blog yazıları)
* **`/robots.txt`** ve Google Merchant **`/feeds/google-merchant.xml`**
* Google Zengin Sonuçları için **Schema.org JSON-LD** (`Florist` yerel işletme, `Product` fiyat/stok, `BreadcrumbList`, `Article`, `Service`) ve **OpenGraph** ürün paylaşım görselleri.

**Google'da ilk sıralara yükselmek için düzenli yapmanız gereken 4 işlem:**
1. **Google Search Console Kaydı:** `search.google.com/search-console` üzerinden alan adınızı doğrulayın ve **Site Haritaları** kısmına `sitemap.xml` gönderin.
2. **Google İşletme Profili (Google Haritalar):** Dükkânınızın Google Haritalar kaydını `https://aksaraydestecicekcilik.com` adresiyle eşleştirin ve gerçek müşteri yorumları toplayın.
3. **Benzersiz Ürün Başlığı & Açıklaması:** Ürünlere `"Aksaray Kırmızı Gül Buketi — 11 Adet"` gibi açıklayıcı isimler ve özetler yazın; mümkün olduğunca özgün fotoğraflar yükleyin.
4. **Bakım Rehberi & Blog (`/admin/blog`) & Site Meta Ayarları (`/admin/settings`):** Düzenli çiçek bakım rehberi yazıları ekleyin ve **Site & İletişim** sayfasındaki **SEO Meta Başlık / Açıklama** alanlarını Aksaray odaklı doldurun.
