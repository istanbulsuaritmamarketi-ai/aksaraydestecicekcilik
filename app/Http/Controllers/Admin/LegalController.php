<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LegalController extends Controller
{
    public function index(): View
    {
        $settings = Setting::allCached();
        $documents = $this->buildDocumentsMeta($settings);

        return view('admin.legal.index', compact('settings', 'documents'));
    }

    public function store(Request $request): RedirectResponse
    {
        $allowed = [
            'legal_kvkk_content',
            'legal_distance_sales_content',
            'legal_pre_information_content',
            'legal_delivery_returns_content',
            'site_name',
            'address',
            'phone',
            'email',
            'working_hours',
            'city',
            'tax_office',
            'tax_number',
            'mersis_number',
            'trade_registry_number',
        ];

        foreach ($allowed as $key) {
            if ($request->has($key)) {
                Setting::setValue($key, (string) $request->input($key));
            }
        }

        Setting::clearCache();

        return back()->with('status', 'Sözleşmeler ve yasal metinler başarıyla kaydedildi.');
    }

    /**
     * Dört yasal belge için meta veri ve varsayılan düzenlenebilir Markdown şablonları.
     *
     * @param array<string, mixed> $settings
     * @return array<int, array<string, mixed>>
     */
    private function buildDocumentsMeta(array $settings): array
    {
        $siteName = $settings['site_name'] ?: 'Deste Çiçekçilik';
        $address = $settings['address'] ?: 'Merkez / Aksaray';
        $phone = $settings['phone'] ?: '+90 541 215 84 12';
        $email = $settings['email'] ?: 'info@destecicekcilik.com';
        $city = $settings['city'] ?: 'Aksaray';
        $workingHours = $settings['working_hours'] ?: '08:30 – 22:00';
        $taxOffice = $settings['tax_office'] ?: '';
        $taxNumber = $settings['tax_number'] ?: '';
        $mersis = $settings['mersis_number'] ?: '';
        $tradeReg = $settings['trade_registry_number'] ?: '';

        $sellerBlock = "- **Satıcı Ünvanı:** {$siteName}\n"
            . "- **Adres:** {$address}\n"
            . "- **Telefon / WhatsApp:** {$phone}\n"
            . "- **E-posta:** {$email}\n"
            . ($taxOffice !== '' ? "- **Vergi Dairesi:** {$taxOffice}" . ($taxNumber !== '' ? " (VKN: {$taxNumber})" : '') . "\n" : '')
            . ($mersis !== '' ? "- **MERSİS No:** {$mersis}\n" : '')
            . ($tradeReg !== '' ? "- **Ticaret Sicil No:** {$tradeReg}\n" : '');

        return [
            [
                'id' => 'kvkk',
                'field' => 'legal_kvkk_content',
                'title' => 'KVKK Aydınlatma Metni',
                'short_title' => 'KVKK Metni',
                'badge' => '6698 Sayılı Kanun',
                'route' => route('legal.kvkk'),
                'usage' => 'Footer Hukuki Menü & Çerez/Gizlilik Bannerı',
                'description' => 'Kişisel verilerin nasıl toplandığını, PayTR ödeme güvenliğini, kurye paylaşımını ve kullanıcı haklarını açıklar.',
                'value' => (string) ($settings['legal_kvkk_content'] ?? ''),
                'default_template' => "## 1. VERİ SORUMLUSU\n\n"
                    . "6698 sayılı Kişisel Verilerin Korunması Kanunu (“KVKK”) uyarınca, **{$siteName}** olarak, veri sorumlusu sıfatıyla kişisel verilerinizi mevzuata uygun şekilde işlemekte ve korumaktayız.\n\n"
                    . "## 2. İŞLENEN KİŞİSEL VERİLER\n\n"
                    . "Sipariş ve üyelik süreçlerinde aşağıdaki verileriniz işlenmektedir:\n\n"
                    . "- **Kimlik Bilgileri:** Gönderen ad-soyadı, Alıcı ad-soyadı.\n"
                    . "- **İletişim Bilgileri:** Telefon numarası, teslimat adresi, e-posta adresi.\n"
                    . "- **Sipariş ve Ödeme Bilgileri:** Sipariş detayları, ödeme yöntemi, kart notu mesajı. *(Kredi kartı bilgileri sistemimizde tutulmaz, doğrudan BDDK lisanslı PayTR güvencesiyle işlenir.)*\n\n"
                    . "## 3. KİŞİSEL VERİLERİN İŞLENME AMACI\n\n"
                    . "Toplanan kişisel verileriniz; siparişin atölyede hazırlanması, teslimat kuryesi tarafından alıcıya ulaştırılması, sipariş bilgilendirme mesajlarının iletilmesi, yasal muhasebe ve faturalandırma yükümlülüklerinin yerine getirilmesi amacıyla işlenmektedir.\n\n"
                    . "## 4. VERİLERİN AKTARIMI VE SAKLANMASI\n\n"
                    . "Kişisel verileriniz hiçbir üçüncü tarafa ticari amaçla satılmaz veya devredilmez. Yalnızca teslimatın ifası için kurye personeline ve yasal zorunluluk halinde yetkili kamu kurumlarına aktarılır.\n\n"
                    . "## 5. HAKLARINIZ\n\n"
                    . "KVKK'nın 11. maddesi uyarınca dilediğiniz zaman verilerinizin işlenip işlenmediğini öğrenme, düzeltilmesini veya silinmesini talep etme hakkına sahipsiniz. Başvurularınızı **{$email}** e-posta adresimize iletebilirsiniz.",
            ],
            [
                'id' => 'distance',
                'field' => 'legal_distance_sales_content',
                'title' => 'Mesafeli Satış Sözleşmesi',
                'short_title' => 'Mesafeli Satış',
                'badge' => '6502 Sayılı Kanun',
                'route' => route('legal.distance_sales'),
                'usage' => 'Footer Hukuki Menü & Ödeme Onay Adımı',
                'description' => 'Satıcı bilgileri, teslimat yükümlülükleri, canlı çiçek cayma hakkı istisnası ve hasar telafi garantisi maddelerini içerir.',
                'value' => (string) ($settings['legal_distance_sales_content'] ?? ''),
                'default_template' => "## MADDE 1 – TARAFLAR\n\n"
                    . $sellerBlock . "\n"
                    . "**ALICI:** İnternet sitesi üzerinden sipariş veren gerçek veya tüzel kişi (Müşteri).\n\n"
                    . "## MADDE 2 – KONU\n\n"
                    . "İşbu sözleşmenin konusu, ALICI'nın SATICI'ya ait internet sitesinden elektronik ortamda siparişini yaptığı taze kesme çiçek, saksı bitkisi, aranjman ve çiçekçilik ürünlerinin satışı ve teslimi ile ilgili olarak 6502 sayılı Tüketicinin Korunması Hakkında Kanun ve Mesafeli Sözleşmeler Yönetmeliği hükümleri gereğince tarafların hak ve yükümlülüklerinin saptanmasıdır.\n\n"
                    . "## MADDE 3 – SÖZLEŞME KONUSU ÜRÜN VE TESLİMAT\n\n"
                    . "Ürünlerin cinsi, türü, miktarı, vergiler dahil satış bedeli sipariş özetinde belirtilmiştir. Teslimat, **{$city}** ili sınırları içerisinde ALICI'nın belirttiği teslimat adresine, seçilen tarih ve saat diliminde SATICI'nın özel kuryesi tarafından elden yapılır.\n\n"
                    . "## MADDE 4 – CAYMA HAKKI VE CANLI ÇİÇEK İSTİSNASI\n\n"
                    . "6502 sayılı Kanun ve Mesafeli Sözleşmeler Yönetmeliği'nin 15/ç maddesi uyarınca; **\"Çabuk bozulabilen veya son kullanma tarihi geçebilecek malların teslimine ilişkin sözleşmelerde tüketici cayma hakkını kullanamaz.\"**\n\n"
                    . "Kesme çiçekler, buketler ve canlı bitkiler doğası gereği çabuk bozulabilen hassas ürünler kapsamında olduğundan, hazırlanıp yola çıkan veya teslim edilen çiçeklerde keyfi cayma hakkı bulunmamaktadır.\n\n"
                    . "## MADDE 5 – TAZELİK & HASAR GARANTİSİ\n\n"
                    . "Alıcıya teslim edilen çiçeğin taşıma esnasında hasar görmüş, vazosunun kırık ya da solmuş olması durumunda teslimattan en geç **2 saat içinde** WhatsApp destek hattımıza (**{$phone}**) fotoğraf gönderilmesi halinde derhal **aynı gün ücretsiz yenisiyle değişim** veya **ücret iadesi** yapılır.\n\n"
                    . "## MADDE 6 – ATÖLYE HAZIRLIK VE CANLI TAKİP\n\n"
                    . "SATICI, hazırladığı siparişin canlı atölye fotoğrafını ve teslimat aşamalarını ALICI'ya iletilen canlı takip ekranı veya WhatsApp/SMS hattı üzerinden paylaşır.\n\n"
                    . "## MADDE 7 – YETKİLİ MAHKEME\n\n"
                    . "Uyuşmazlıklarda Bakanlıkça ilan edilen değere kadar Tüketici Hakem Heyetleri, üzerinde ise **{$city} Tüketici Mahkemeleri ve İcra Daireleri** yetkilidir.",
            ],
            [
                'id' => 'pre',
                'field' => 'legal_pre_information_content',
                'title' => 'Ön Bilgilendirme Formu',
                'short_title' => 'Ön Bilgilendirme',
                'badge' => 'Sipariş Öncesi',
                'route' => route('legal.pre_information'),
                'usage' => 'Footer Hukuki Menü & Ödeme Ekranı',
                'description' => 'Sipariş öncesi satıcı künyesi, ödeme yöntemleri (PayTR, Havale/EFT, Kapıda) ve teslimat koşulları bilgilendirmesi.',
                'value' => (string) ($settings['legal_pre_information_content'] ?? ''),
                'default_template' => "## 1. SATICI BİLGİLERİ\n\n"
                    . $sellerBlock . "\n"
                    . "## 2. ÜRÜN VE TESLİMAT BİLGİLERİ\n\n"
                    . "Sipariş edilen çiçeklerin temel nitelikleri, adedi, KDV dahil satış fiyatı ve teslimat kurye ücreti sepette ve ödeme onay ekranında alıcıya ayrıntılı olarak gösterilmektedir. Teslimatlar, alıcının seçtiği **{$city}** teslimat bölgesine ve randevu saat dilimine uygun olarak özel çiçek taşıma kuryemiz ile gerçekleştirilir.\n\n"
                    . "## 3. ÖDEME YÖNTEMLERİ\n\n"
                    . "Alıcı; **PayTR Güvenli Sanal POS** (Kredi Kartı / Banka Kartı tek çekim ve taksit), **Banka Havalesi / EFT** veya **Kapıda Nakit / Kredi Kartı POS** ile ödeme yapabilir.\n\n"
                    . "## 4. CAYMA HAKKI İSTİSNASI\n\n"
                    . "6502 sayılı Kanun gereği çabuk bozulabilen taze kesme çiçek ürünlerinde mevzuat gereği cayma hakkı bulunmamaktadır. Ancak ürünün hasarlı veya taahhüt edilenden farklı ulaşması durumunda derhal yenisi ile telafi garantimiz mevcuttur.",
            ],
            [
                'id' => 'delivery',
                'field' => 'legal_delivery_returns_content',
                'title' => 'Teslimat & İade Şartları',
                'short_title' => 'Teslimat & İade',
                'badge' => 'Operasyon & Garanti',
                'route' => route('legal.delivery_returns'),
                'usage' => 'Footer Hukuki Menü & Müşteri Bilgilendirme',
                'description' => 'Çalışma saatleri, kurye teslimat kuşakları, alıcının bulunamaması durumu, iptal süresi ve 2 saatlik tazelik garantisi.',
                'value' => (string) ($settings['legal_delivery_returns_content'] ?? ''),
                'default_template' => "## 1. TESLİMAT SAATLERİ VE PLANLAMA\n\n"
                    . "**{$siteName}** olarak haftanın her günü **{$workingHours}** saatleri arasında teslimat yapmaktayız:\n\n"
                    . "- **Sabah Kuşağı:** 09:00 – 12:00\n"
                    . "- **Öğle / İkindi:** 13:00 – 17:00\n"
                    . "- **Akşam Kuşağı:** 18:00 – 21:30\n\n"
                    . "## 2. ALICININ ADRESTE BULUNAMAMASI\n\n"
                    . "Alıcının adreste bulunamaması durumunda, alıcı telefonla aranarak teyit alınır. Alıcının onayıyla çiçek kapı komşusuna, bina güvenliğine veya iş yeri resepsiyonuna teslim edilebilir. Teslimat bilgisi derhal sipariş verene bildirilir.\n\n"
                    . "## 3. İPTAL ŞARTLARI\n\n"
                    . "Siparişinizi, teslimat saatinden **en az 2 saat önce** WhatsApp veya telefon hattımızdan (**{$phone}**) iptal edebilirsiniz. Çiçek hazırlandıktan ve kurye yola çıktıktan sonra iptal kabul edilmemektedir.\n\n"
                    . "## 4. %100 TAZELİK VE HASAR DEĞİŞİM GARANTİSİ\n\n"
                    . "**{$siteName}** güvencesiyle; teslim edilen çiçeğin tazeliğinden memnun kalmazsanız veya kurye taşımasında bir hasar meydana gelmişse, teslimattan sonraki **2 saat içinde** bize ulaştığınız takdirde derhal aynı gün yenisi hazırlanıp ücretsiz teslim edilir.",
            ],
        ];
    }
}
