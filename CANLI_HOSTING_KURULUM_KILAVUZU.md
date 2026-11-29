# Deste Çiçekçilik — Canlı Hosting Kurulum & Yayın Kılavuzu (Cenuta / cPanel / Git)

Bu belge, **Deste Çiçekçilik** e-ticaret platformunun yerel geliştirme ortamından canlı sunucuya (`https://aksaraydestecicekcilik.com`) kurulumunu, Git güncelleme akışını ve yayın sonrası doğrulama adımlarını içerir.

---

## 1. Sunucu & Hosting Gereksinimleri

* **PHP Sürümü:** PHP 8.2 / 8.3 / 8.4
* **Gerekli PHP Eklentileri:** `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`, `gd` (WebP desteği aktif)
* **Veritabanı:** MySQL 8.0+ veya MariaDB 10.4+
* **Web Sunucusu:** Apache veya LiteSpeed (`.htaccess` aktif) + Geçerli HTTPS (SSL) sertifikası

---

## 2. Kurulum Adımları (cPanel / Cenuta Git & SSH)

### Adım 1: `.env` Yapılandırması
Canlı sunucuda `.env` dosyasında şu temel ayarların doğruluğunu kontrol edin:

```env
APP_NAME="Deste Çiçekçilik"
APP_ENV=production
APP_KEY=base64:...
APP_DEBUG=false
APP_URL=https://aksaraydestecicekcilik.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=veritabani_adi
DB_USERNAME=veritabani_kullanici
DB_PASSWORD=guclu_sifre
```

### Adım 2: Veritabanı, Bağımlılıklar ve Storage Bağlantısı
```bash
composer install --optimize-autoloader --no-dev
php artisan migrate --force
php artisan storage:link
php artisan deste:clear-cache
```

### Adım 3: Canlı Güncelleme Akışı (Git Push / Pull)
Bilgisayarınızda yapılan her yeni özellik/düzeltme sonrası:

1. **Yerel Bilgisayarda:**
   ```bash
   git push origin master
   ```
2. **Cenuta SSH / Terminalde:**
   ```bash
   git pull origin master
   php artisan migrate --force
   php artisan deste:clear-cache
   ```

*(Not: Tailwind CSS/JS build dosyaları `public/build` klasörü içinde Git ile takip edilir; canlı sunucuda ayrıca `npm run build` çalıştırmaya gerek yoktur.)*

---

## 3. Ödeme, Mesajlaşma ve Yasal Ayarların Canlıya Alınması

1. **PayTR Sanal POS (`/admin/automations` → PayTR & Ödeme Kuralları):**
   * PayTR başvurusu onaylanana kadar ödeme sayfasında sadece **Kapıda Ödeme** ve **Havale/EFT** görünür (`Kurulum Bekliyor` durumu aktiftir, kartla ücretsiz sipariş açılamaz).
   * PayTR `Mağaza No`, `Merchant Key` ve `Merchant Salt` bilgileri kaydedildiği anda online kartla ödeme aktifleşir.
   * PayTR Mağaza Paneli → **Bildirim URL (Callback URL)** alanına `https://aksaraydestecicekcilik.com/odeme/paytr/callback` adresi girilmelidir.
   * Ödemesi tamamlanmamış / yarıda bırakılmış PayTR sepetleri otomatik olarak **Usta KDS (`/usta`)** ekranından gizlenir.

2. **WhatsApp & SMS Otomasyonu (`/admin/automations`):**
   * **Manuel Mod (`wa.me`):** Ücretsizdir, harici abonelik gerekmez. Admin & KDS'den tek tıkla hazır mesaj gönderilir.
   * **Netgsm SMS:** Netgsm kurumsal kullanıcı adı, API şifresi ve onaylı başlık girilince tüm sipariş/fotoğraf/kurye/teslimat bildirimleri QR veya telefon bağlantısı gerekmeden otomatik SMS olarak atılır (fotoğraf linki dahil).
   * **UltraMsg (WhatsApp API):** ultramsg.com üzerinden QR okutularak alınan `Instance ID` ve `Token` girilince tam otomatik WhatsApp mesajı ve canlı fotoğraf atar.

3. **Sözleşmeler & Yasal Metinler (`/admin/legal`):**
   * KVKK Aydınlatma Metni, Mesafeli Satış Sözleşmesi, Ön Bilgilendirme Formu ve Teslimat & İade Şartları ayrı sekmeden canlı önizleme ile düzenlenebilir.

---

## 4. Yayın Sonrası Teknik & SEO Kontrol Listesi

| Kontrol Noktası | Beklenen Sonuç | Adres / Komut |
| :--- | :--- | :--- |
| **Ana Sayfa & Schema.org** | `200 OK`, Florist & SearchAction JSON-LD | `https://aksaraydestecicekcilik.com` |
| **Tüm Ürünler & Arama** | Arama, kategori filtresi ve sıralama aktif | `/tum-urunler` |
| **Robots.txt** | Canlı domain sitemap bağlantısı | `/robots.txt` |
| **Sitemap XML** | Tüm ürünler, kategoriler, bölgeler ve blog | `/sitemap.xml` |
| **Google Merchant XML** | Geçerli ürün beslemesi (`TRY`) | `/feeds/google-merchant.xml` |
| **Yönetim & Ödeme Testi** | Admin giriş, PayTR & SMS test butonları | `/admin/automations` |
| **Usta KDS Ekranı** | Onaylı siparişler, canlı fotoğraf, A4 fiş | `/usta` |
