# Deste Çiçekçilik — Canlı Hosting Kurulum & Yayın Kılavuzu (cPanel / Plesk / Linux)

Bu belge, Laragon yerel ortamında eksiksiz hazırlanan **Deste Çiçekçilik** e-ticaret platformunu mevcut canlı hostinginize (cPanel, Plesk veya Linux Cloud/VPS) aktarmak için adım adım hazırlanmıştır.

---

## 1. Hosting Gereksinimleri

* **PHP Sürümü:** PHP 8.2 veya 8.3 / 8.4 (cPanel -> `MultiPHP Yöneticisi` veya `Select PHP Version` üzerinden seçiniz)
* **Gerekli PHP Eklentileri:** `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`, `gd` (WebP desteği aktif olmalı)
* **Veritabanı:** MySQL 8.0+ veya MariaDB 10.4+
* **Web Sunucusu:** Apache veya LiteSpeed (`.htaccess` desteği açık)

---

## 2. Kurulum Yöntemi A: cPanel / Plesk (Klasik Dosya Yöneticisi ile 10 Dakikada Kurulum)

### Adım 1: Dosyaları Sunucuya Yükleme
1. cPanel Dosya Yöneticisi'ne (File Manager) girin.
2. Ana dizininizde (`/home/kullaniciadi/`) `deste-core` adında yeni bir klasör oluşturun.
3. Projedeki `public` klasörü **hariç** tüm dosya ve klasörleri (`app`, `bootstrap`, `config`, `database`, `resources`, `routes`, `storage`, `vendor`, `artisan`, `composer.json` vb.) bu `deste-core` klasörünün içine yükleyin (ZIP olarak yükleyip içeride "Extract" edebilirsiniz).
4. Projenin içindeki `public` klasörünün içindeki tüm dosyaları (`index.php`, `.htaccess`, `favicon.ico`, `build`, `images`, `storage` vb.) doğrudan sunucunuzun **`public_html`** klasörüne kopyalayın/çıkarın.

### Adım 2: `public_html/index.php` Dosyasını Bağlama
`public_html/index.php` dosyasını cPanel düzenleyicide açın ve başındaki yolları şu şekilde güncelleyin:

```php
// Otomatik yükleyiciyi deste-core'a bağlayın:
require __DIR__.'/../deste-core/vendor/autoload.php';

// Uygulamayı başlatın:
$app = require_once __DIR__.'/../deste-core/bootstrap/app.php';
```

### Adım 3: Veritabanını Açma ve İçe Aktarma
1. cPanel -> **MySQL Veritabanları** bölümünden yeni bir veritabanı (örn. `deste_db`) ve kullanıcı oluşturup şifre belirleyin. Kullanıcıya tüm yetkileri verin.
2. cPanel -> **phpMyAdmin**'i açın, soldan veritabanınızı seçin.
3. **İçe Aktar (Import)** sekmesine tıklayın ve projenin `database/deste_cicekcilik_canli_dump.sql` dosyasını seçip **Git** butonuna basın. (18 gerçek çiçek, 8 Aksaray bölgesi, saat dilimleri, yorumlar ve blog anında yüklenir).

### Adım 4: `.env` Dosyasını Oluşturma
`deste-core` klasörü içinde bir `.env` dosyası oluşturun (projedeki `.env.production.example` içeriğini yapıştırabilirsiniz) ve şu satırları güncelleyin:

```env
APP_NAME="Deste Çiçekçilik"
APP_ENV=production
APP_KEY=base64:XxxxxXxxxx... (mevcut key'inizi veya php artisan key:generate sonucunu girin)
APP_DEBUG=false
APP_URL=https://destecicekcilik.com (kendi alan adınız)

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=cpanel_kullaniciadi_destedb
DB_USERNAME=cpanel_kullaniciadi_desteuser
DB_PASSWORD=BelirlediğinizSifre

PAYTR_TEST_MODE=false
PAYTR_MERCHANT_ID=CanliID
PAYTR_MERCHANT_KEY=CanliKey
PAYTR_MERCHANT_SALT=CanliSalt
```

### Adım 5: Klasör İzinleri & Görsel Sembolik Bağı (Storage)
1. `deste-core/storage` ve `deste-core/bootstrap/cache` klasörlerinin yazma izinlerinin (`775` veya `755`) olduğundan emin olun.
2. Ürün fotoğraflarının görünmesi için:
   * Hostinginizde Terminal/SSH varsa: `php artisan storage:link` komutunu çalıştırın.
   * Terminal yoksa: `deste-core/storage/app/public/` klasörünün içindeki `products` klasörünü doğrudan `public_html/storage/products` içine kopyalayın.

---

## 3. Kurulum Yöntemi B: SSH / Terminal ile Kurulum (Geliştirici & VPS)

Sunucunuza SSH ile bağlanıp tek komut zinciriyle yayına alabilirsiniz:

```bash
# 1. Proje dizinine girin
cd /var/www/destecicekcilik

# 2. Üretim bağımlılıklarını kurun
composer install --optimize-autoloader --no-dev

# 3. .env dosyasını hazırlayın
cp .env.production.example .env
nano .env

# 4. Anahtar ve veritabanı migrasyonu
php artisan key:generate
php artisan migrate --force
php artisan db:seed --class=RealCatalogSeeder --force

# 5. Görsel bağlantısı
php artisan storage:link

# 6. Hız Zırhını & PageSpeed Önbelleklerini Aktif Edin
php artisan deste:optimize
```

---

## 4. Canlı Yayın Hız & Güvenlik Doğrulama Listesi

Yayına aldıktan sonra şu 6 noktayı kontrol ediniz:

| Kontrol Noktası | Beklenen Sonuç | Nasıl Kontrol Edilir? |
| :--- | :--- | :--- |
| **Ana Sayfa & Vitrin** | 200 OK, hızlı açılış | Tarayıcıda `https://destecicekcilik.com` |
| **Yönetim Paneli Girişi** | Güvenli giriş | `/giris` üzerinden `admin@destecicekcilik.com` |
| **Usta KDS Ekranı** | Tablette sesli & bildirimli çalışma | `/usta` ekranı |
| **A4 Fiş & Kart Notu** | 1 tıkla düzgün kesilebilir baskı | Sipariş detayından "A4 Fiş Yazdır" |
| **Google Merchant XML** | Kusursuz XML çıktısı | `/feeds/google-merchant.xml` |
| **Sitemap XML** | Arama motorları için geçerli indeks | `/sitemap.xml` |

---

## 5. Güncelleme Yapıldığında Önbellek Temizleme

Yeni bir ürün, kod veya ayar değişikliği yaptığınızda önbellekleri temizlemek için:
```bash
php artisan deste:clear-cache
php artisan deste:optimize
```
veya cPanel dosya yöneticisinden `bootstrap/cache/` içindeki cache dosyalarını silmeniz yeterlidir.
