@extends('layouts.admin')

@section('title', 'Ödeme, WhatsApp & SMS — Yönetim Paneli')
@section('page_title', 'Ödeme, WhatsApp & SMS Otomasyon Merkezi')

@section('header_actions')
    <button
        type="submit"
        form="automations-form"
        class="h-9 px-4 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-semibold inline-flex items-center gap-1.5 transition cursor-pointer"
    >
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
        <span>Ayarları Kaydet</span>
    </button>
@endsection

@section('content')
    @php
        $initialTab = request()->query('tab', 'paytr');
        if (! in_array($initialTab, ['paytr', 'whatsapp', 'sms'], true)) {
            $initialTab = 'paytr';
        }
        $currentDriver = $settings['whatsapp_gateway_driver'] ?? 'manual';
        if (! in_array($currentDriver, ['manual', 'ultramsg'], true)) {
            $currentDriver = 'manual';
        }
        $currentSmsDriver = $settings['sms_driver'] ?? 'disabled';
        if (! in_array($currentSmsDriver, ['disabled', 'netgsm'], true)) {
            $currentSmsDriver = 'disabled';
        }

        $eventMeta = [
            [
                'suffix' => 'order',
                'title' => 'Sipariş & PayTR Onayı (Müşteriye)',
                'desc' => 'Sipariş oluşturulduğunda veya PayTR kart ödemesi onaylandığında müşteriye canlı takip linki gider.',
            ],
            [
                'suffix' => 'admin',
                'title' => 'Yeni Sipariş Uyarısı (Dükkâna)',
                'desc' => 'Yeni sipariş düştüğünde tanımlı dükkân bildirim hattına sipariş özeti ve tutar bilgisi gönderilir.',
            ],
            [
                'suffix' => 'photo',
                'title' => 'Canlı Atölye Fotoğrafı / Hazır Bildirimi',
                'desc' => 'Atölyeden çiçeğin fotoğrafı yüklendiğinde müşteriye canlı fotoğraf ve takip bağlantısı iletilir.',
            ],
            [
                'suffix' => 'delivery',
                'title' => 'Kuryeye Verildi Bildirimi',
                'desc' => 'Sipariş durumu "Kuryede / Yola Çıktı" yapıldığında müşteriye anlık yola çıkış bilgisi gönderilir.',
            ],
            [
                'suffix' => 'delivered',
                'title' => 'Teslim Edildi Teşekkür Mesajı',
                'desc' => 'Sipariş "Teslim Edildi" olarak işaretlendiğinde müşteriye teşekkür ve teslim teyidi iletilir.',
            ],
        ];
    @endphp

    <div
        x-data="{
            activeTab: @js($initialTab),
            driver: @js(old('whatsapp_gateway_driver', $currentDriver)),
            smsDriver: @js(old('sms_driver', $currentSmsDriver))
        }"
        class="space-y-6 max-w-6xl"
    >
        {{-- Üst Durum & Sekme Seçici Kartlar --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <button
                type="button"
                @click="activeTab = 'paytr'"
                :class="activeTab === 'paytr' ? 'border-brand-600 ring-2 ring-brand-600/15 bg-white shadow-xs' : 'border-[#e5e9e4] bg-white hover:border-brand-600/40'"
                class="text-left rounded-xl border p-4 transition cursor-pointer flex items-start justify-between gap-3"
            >
                <div class="space-y-1">
                    <span class="block text-sm font-extrabold text-[#18201a]">PayTR &amp; Ödeme Kuralları</span>
                    <p class="text-xs text-[#59645b]">Kredi kartı API bilgileri, kapıda ödeme ve havale IBAN ayarları.</p>
                </div>
                <div class="shrink-0">
                    @if($paytrSimulated)
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">Kurulum Bekliyor</span>
                    @elseif($paytrTestMode)
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-sky-50 text-sky-800 border border-sky-200">PayTR Test</span>
                    @else
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Canlı Aktif</span>
                    @endif
                </div>
            </button>

            <button
                type="button"
                @click="activeTab = 'whatsapp'"
                :class="activeTab === 'whatsapp' ? 'border-brand-600 ring-2 ring-brand-600/15 bg-white shadow-xs' : 'border-[#e5e9e4] bg-white hover:border-brand-600/40'"
                class="text-left rounded-xl border p-4 transition cursor-pointer flex items-start justify-between gap-3"
            >
                <div class="space-y-1">
                    <span class="block text-sm font-extrabold text-[#18201a]">WhatsApp Otomasyonu</span>
                    <p class="text-xs text-[#59645b]">Ücretsiz manuel wa.me butonları veya UltraMsg otomatik mesaj.</p>
                </div>
                <div class="shrink-0">
                    @if($currentDriver !== 'manual')
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            ULTRAMSG
                        </span>
                    @else
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-gray-100 text-gray-700 border border-gray-200">Manuel (wa.me)</span>
                    @endif
                </div>
            </button>

            <button
                type="button"
                @click="activeTab = 'sms'"
                :class="activeTab === 'sms' ? 'border-brand-600 ring-2 ring-brand-600/15 bg-white shadow-xs' : 'border-[#e5e9e4] bg-white hover:border-brand-600/40'"
                class="text-left rounded-xl border p-4 transition cursor-pointer flex items-start justify-between gap-3"
            >
                <div class="space-y-1">
                    <span class="block text-sm font-extrabold text-[#18201a]">SMS Otomasyonu (Netgsm)</span>
                    <p class="text-xs text-[#59645b]">Operatör üzerinden QR gerektirmeyen tam otomatik SMS bilgilendirmesi.</p>
                </div>
                <div class="shrink-0">
                    @if($smsEnabled)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            NETGSM AKTİF
                        </span>
                    @else
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-gray-100 text-gray-700 border border-gray-200">Pasif</span>
                    @endif
                </div>
            </button>
        </div>

        {{-- Ana Ayar Formu (İç içe form olmaması için Test formları dışarıda ayrı tutulur) --}}
        <form id="automations-form" method="POST" action="{{ route('admin.automations.store') }}" class="space-y-6">
            @csrf
            <input type="hidden" name="active_tab" :value="activeTab">
            <input type="hidden" name="whatsapp_section_submitted" value="1">
            <input type="hidden" name="sms_section_submitted" value="1">

            {{-- ===================== SEKME 1: PAYTR & ÖDEME ===================== --}}
            <div x-show="activeTab === 'paytr'" class="space-y-6">
                {{-- PayTR API Bilgileri --}}
                <div class="bg-white rounded-xl border border-[#e5e9e4] p-5 sm:p-6 space-y-5">
                    <div class="border-b border-[#e5e9e4] pb-3 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="text-sm font-bold text-[#18201a]">PayTR Sanal POS API Ayarları</h2>
                            <p class="text-xs text-[#59645b]">PayTR Mağaza Paneli &rarr; Bilgi menüsündeki anahtarları buraya girin. Kaydettikten sonra aşağıdaki test aracıyla bağlantıyı doğrulayabilirsiniz.</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-md text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">256-Bit SSL &amp; 3D Secure</span>
                    </div>

                    @if($paytrSimulated)
                        <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900">
                            <strong>Bilgi:</strong> PayTR Mağaza No, Key ve Salt henüz girilmediği için <strong>Kredi Kartı ile Ödeme</strong> seçeneği ödeme sayfasında müşterilere gizlidir (sadece Kapıda Ödeme ve Havale/EFT görünür). PayTR bilgilerini girip kaydettiğinizde kartla ödeme otomatik aktif olur.
                        </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div>
                            <label for="paytr_mode" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Çalışma Modu</label>
                            <select
                                id="paytr_mode"
                                name="paytr_mode"
                                class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm font-semibold text-[#18201a] focus:border-brand-600 focus:outline-none"
                            >
                                <option value="test" @selected(($settings['paytr_mode'] ?? 'test') === 'test')>Test / Sandbox</option>
                                <option value="live" @selected(($settings['paytr_mode'] ?? '') === 'live')>Canlı (Üretim)</option>
                            </select>
                        </div>

                        <div>
                            <label for="paytr_merchant_id" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Mağaza No (Merchant ID)</label>
                            <input
                                type="text"
                                id="paytr_merchant_id"
                                name="paytr_merchant_id"
                                value="{{ old('paytr_merchant_id', $settings['paytr_merchant_id'] ?? '') }}"
                                placeholder="Örn: 123456"
                                class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] font-mono text-sm text-[#18201a] focus:border-brand-600 focus:outline-none"
                            >
                        </div>

                        <div>
                            <label for="paytr_merchant_key" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Mağaza Parolası (Key)</label>
                            <input
                                type="password"
                                id="paytr_merchant_key"
                                name="paytr_merchant_key"
                                value="{{ old('paytr_merchant_key', $settings['paytr_merchant_key'] ?? '') }}"
                                placeholder="Merchant Key"
                                class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] font-mono text-sm text-[#18201a] focus:border-brand-600 focus:outline-none"
                            >
                        </div>

                        <div>
                            <label for="paytr_merchant_salt" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Gizli Anahtar (Salt)</label>
                            <input
                                type="password"
                                id="paytr_merchant_salt"
                                name="paytr_merchant_salt"
                                value="{{ old('paytr_merchant_salt', $settings['paytr_merchant_salt'] ?? '') }}"
                                placeholder="Merchant Salt"
                                class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] font-mono text-sm text-[#18201a] focus:border-brand-600 focus:outline-none"
                            >
                        </div>
                    </div>

                    {{-- PayTR Panel URL Rehberi --}}
                    <div class="p-4 rounded-xl bg-[#f7f9f6] border border-[#e5e9e4] space-y-2.5">
                        <p class="text-xs font-bold text-[#18201a]">PayTR Mağaza Panelinde Ayarlanması Gereken Bilgiler</p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
                            <div class="p-3 rounded-lg bg-white border border-[#e5e9e4]">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-[#59645b] block mb-0.5">Bildirim URL (Callback URL)</span>
                                <code class="text-brand-700 font-mono text-[11px] select-all font-bold break-all">{{ route('checkout.paytr.callback') }}</code>
                            </div>
                            <div class="p-3 rounded-lg bg-white border border-[#e5e9e4]">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-[#59645b] block mb-0.5">Entegrasyon Tipi &amp; Güvenlik</span>
                                <span class="text-[#18201a] font-semibold">iFrame API (3D Secure) — CSRF muafiyeti tanımlıdır</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Genel Ödeme Kuralları & Banka Havalesi --}}
                <div class="bg-white rounded-xl border border-[#e5e9e4] p-5 sm:p-6 space-y-5">
                    <div class="border-b border-[#e5e9e4] pb-3">
                        <h3 class="text-sm font-bold text-[#18201a]">Ödeme Seçenekleri, Sipariş Limitleri &amp; Havale Bilgileri</h3>
                        <p class="text-xs text-[#59645b]">Kapıda ödeme izni, minimum sepet tutarı ve Havale/EFT banka hesap bilgileri</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label for="cash_on_delivery_enabled" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Kapıda Ödeme İzni</label>
                            <select
                                id="cash_on_delivery_enabled"
                                name="cash_on_delivery_enabled"
                                class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a]"
                            >
                                <option value="1" @selected(($settings['cash_on_delivery_enabled'] ?? '1') == '1')>Açık (Nakit / POS)</option>
                                <option value="0" @selected(($settings['cash_on_delivery_enabled'] ?? '') == '0')>Kapalı (Sadece Online / Havale)</option>
                            </select>
                        </div>

                        <div>
                            <label for="min_order_amount" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Genel Min. Sepet (₺)</label>
                            <input
                                type="number"
                                step="0.01"
                                id="min_order_amount"
                                name="min_order_amount"
                                value="{{ old('min_order_amount', $settings['min_order_amount'] ?? '250.00') }}"
                                class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm font-semibold text-[#18201a]"
                            >
                        </div>

                        <div>
                            <label for="custom_bouquet_min_stems" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Özel Buket Min. Dal Adedi</label>
                            <input
                                type="number"
                                id="custom_bouquet_min_stems"
                                name="custom_bouquet_min_stems"
                                min="1"
                                max="101"
                                value="{{ old('custom_bouquet_min_stems', $settings['custom_bouquet_min_stems'] ?? '5') }}"
                                class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm font-semibold text-[#18201a]"
                            >
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2 border-t border-[#eef1ed]">
                        <div>
                            <label for="bank_name" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Banka &amp; Şube Adı</label>
                            <input
                                type="text"
                                id="bank_name"
                                name="bank_name"
                                value="{{ old('bank_name', $settings['bank_name'] ?? 'Ziraat Bankası — Aksaray Şubesi') }}"
                                class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a]"
                            >
                        </div>

                        <div>
                            <label for="bank_account_holder" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Hesap Sahibi</label>
                            <input
                                type="text"
                                id="bank_account_holder"
                                name="bank_account_holder"
                                value="{{ old('bank_account_holder', $settings['bank_account_holder'] ?? 'Deste Çiçekçilik') }}"
                                class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a]"
                            >
                        </div>

                        <div>
                            <label for="bank_iban" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">IBAN Numarası</label>
                            <input
                                type="text"
                                id="bank_iban"
                                name="bank_iban"
                                value="{{ old('bank_iban', $settings['bank_iban'] ?? 'TR12 0001 0002 0003 0004 0005 06') }}"
                                class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] font-mono text-sm text-[#18201a]"
                            >
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===================== SEKME 2: WHATSAPP OTOMASYON ===================== --}}
            <div x-show="activeTab === 'whatsapp'" x-cloak class="space-y-6">
                {{-- Sağlayıcı & Bağlantı Ayarları --}}
                <div class="bg-white rounded-xl border border-[#e5e9e4] p-5 sm:p-6 space-y-5">
                    <div class="border-b border-[#e5e9e4] pb-3">
                        <h2 class="text-sm font-bold text-[#18201a]">WhatsApp Sağlayıcı &amp; API Bağlantısı</h2>
                        <p class="text-xs text-[#59645b]">Otomatik mesaj göndermek için bir WhatsApp servis sağlayıcısı seçin veya ücretsiz tek tıkla <strong>Manuel (wa.me)</strong> modunu kullanın.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="whatsapp_gateway_driver" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">WhatsApp Gönderim Modu</label>
                            <select
                                id="whatsapp_gateway_driver"
                                name="whatsapp_gateway_driver"
                                x-model="driver"
                                class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm font-semibold text-[#18201a] focus:border-brand-600 focus:outline-none"
                            >
                                <option value="manual">Manuel (Tek Tıkla wa.me Butonları — Ücretsiz)</option>
                                <option value="ultramsg">UltraMsg (Tam Otomatik WhatsApp API — QR Bağlantılı)</option>
                            </select>
                        </div>

                        <div>
                            <label for="whatsapp_number" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Dükkân WhatsApp Hattı</label>
                            <input
                                type="text"
                                id="whatsapp_number"
                                name="whatsapp_number"
                                value="{{ old('whatsapp_number', $settings['whatsapp_number'] ?? '905412158412') }}"
                                placeholder="905412158412"
                                class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] font-mono text-sm text-[#18201a]"
                            >
                            <p class="text-[11px] text-[#59645b] mt-1">Dükkân iletişim hattı ve otomatik yeni sipariş uyarısı numarası.</p>
                        </div>
                    </div>

                    <div x-show="driver === 'ultramsg'" x-cloak class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="whatsapp_gateway_instance" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">UltraMsg Instance ID</label>
                            <input
                                type="text"
                                id="whatsapp_gateway_instance"
                                name="whatsapp_gateway_instance"
                                value="{{ old('whatsapp_gateway_instance', $settings['whatsapp_gateway_instance'] ?? '') }}"
                                placeholder="Örn: instance12345"
                                class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] font-mono text-sm text-[#18201a]"
                            >
                        </div>

                        <div>
                            <label for="whatsapp_gateway_token" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">UltraMsg API Token</label>
                            <input
                                type="password"
                                id="whatsapp_gateway_token"
                                name="whatsapp_gateway_token"
                                value="{{ old('whatsapp_gateway_token', $settings['whatsapp_gateway_token'] ?? '') }}"
                                placeholder="UltraMsg Token"
                                class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] font-mono text-sm text-[#18201a]"
                            >
                        </div>
                    </div>

                    {{-- Sağlayıcı Kurulum Notu --}}
                    <div class="p-3.5 rounded-xl bg-[#f7f9f6] border border-[#e5e9e4] text-xs text-[#3b463d]">
                        <template x-if="driver === 'manual'">
                            <p><strong>Manuel Mod (Ücretsiz):</strong> Ek ücret veya harici hesap gerekmez. Usta KDS ve Sipariş Yönetimi ekranındaki <strong>WhatsApp ile Gönder</strong> butonlarına basıldığında hazır mesaj ve sipariş takip linki doğrudan WhatsApp Web/Uygulamanızda açılır.</p>
                        </template>
                        <template x-if="driver === 'ultramsg'">
                            <p><strong>UltraMsg Kurulumu:</strong> ultramsg.com hesabınızdan dükkân telefonunuzla QR kodu okutun; paneldeki <code>Instance ID</code> ve <code>Token</code> değerlerini yukarı girip kaydedin. Aşağıdaki işaretli olaylarda yazı ve atölye fotoğrafı müşteriye otomatik iletilir.</p>
                        </template>
                    </div>

                    {{-- Otomatik Gönderim Tetikleyicileri --}}
                    <div x-show="driver === 'ultramsg'" x-cloak class="pt-3 border-t border-[#e5e9e4]">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-[#18201a] mb-3">Otomatik WhatsApp Mesaj Tetikleyicileri</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                            @foreach($eventMeta as $event)
                                @php $waField = 'whatsapp_auto_send_' . $event['suffix']; @endphp
                                <label class="flex items-start gap-2.5 p-3 rounded-lg border border-[#e5e9e4] hover:bg-[#fafbfa] transition cursor-pointer">
                                    <input
                                        type="checkbox"
                                        name="{{ $waField }}"
                                        value="1"
                                        @checked(($settings[$waField] ?? '0') === '1')
                                        class="mt-0.5 rounded border-[#c2cbbe] text-brand-600 focus:ring-brand-500"
                                    >
                                    <div>
                                        <span class="block text-xs font-bold text-[#18201a]">{{ $event['title'] }}</span>
                                        <span class="block text-[11px] text-[#59645b] mt-0.5 leading-snug">{{ $event['desc'] }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===================== SEKME 3: SMS OTOMASYONU (NETGSM) ===================== --}}
            <div x-show="activeTab === 'sms'" x-cloak class="space-y-6">
                <div class="bg-white rounded-xl border border-[#e5e9e4] p-5 sm:p-6 space-y-5">
                    <div class="border-b border-[#e5e9e4] pb-3 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="text-sm font-bold text-[#18201a]">Netgsm Kurumsal SMS API Ayarları</h2>
                            <p class="text-xs text-[#59645b]">Netgsm kurumsal hesabınızdaki API alt kullanıcı bilgilerini ve onaylı gönderici başlığınızı girin.</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-md text-[11px] font-bold bg-[#f3f6f2] text-[#18201a] border border-[#e5e9e4]">QR Gerektirmez • REST v2 API</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div>
                            <label for="sms_driver" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">SMS Servis Durumu</label>
                            <select
                                id="sms_driver"
                                name="sms_driver"
                                x-model="smsDriver"
                                class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm font-semibold text-[#18201a] focus:border-brand-600 focus:outline-none"
                            >
                                <option value="disabled">Kapalı (SMS Gönderilmez)</option>
                                <option value="netgsm">Netgsm SMS Aktif</option>
                            </select>
                        </div>

                        <div>
                            <label for="sms_netgsm_usercode" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Netgsm Kullanıcı Adı (Usercode)</label>
                            <input
                                type="text"
                                id="sms_netgsm_usercode"
                                name="sms_netgsm_usercode"
                                value="{{ old('sms_netgsm_usercode', $settings['sms_netgsm_usercode'] ?? '') }}"
                                placeholder="Örn: 850XXXXXXX"
                                class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] font-mono text-sm text-[#18201a]"
                            >
                        </div>

                        <div>
                            <label for="sms_netgsm_password" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">API Şifresi</label>
                            <input
                                type="password"
                                id="sms_netgsm_password"
                                name="sms_netgsm_password"
                                value="{{ old('sms_netgsm_password', $settings['sms_netgsm_password'] ?? '') }}"
                                placeholder="Netgsm Alt Kullanıcı Şifresi"
                                class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] font-mono text-sm text-[#18201a]"
                            >
                        </div>

                        <div>
                            <label for="sms_netgsm_header" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Gönderici Başlığı (Header)</label>
                            <input
                                type="text"
                                id="sms_netgsm_header"
                                name="sms_netgsm_header"
                                value="{{ old('sms_netgsm_header', $settings['sms_netgsm_header'] ?? '') }}"
                                placeholder="Örn: DESTECICEK"
                                class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] font-mono text-sm text-[#18201a]"
                            >
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="sms_admin_phone" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Dükkân Uyarı SMS Numarası (Opsiyonel)</label>
                            <input
                                type="text"
                                id="sms_admin_phone"
                                name="sms_admin_phone"
                                value="{{ old('sms_admin_phone', $settings['sms_admin_phone'] ?? '') }}"
                                placeholder="Boş bırakırsanız Dükkân WhatsApp Hattı numarasına gider"
                                class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] font-mono text-sm text-[#18201a]"
                            >
                        </div>
                        <div class="p-3.5 rounded-xl bg-[#f7f9f6] border border-[#e5e9e4] text-xs text-[#3b463d] flex items-center">
                            <p><strong>İpucu:</strong> Netgsm panelinizde <em>Abone Bilgileri &rarr; API İşlemleri</em> altından API erişimini açmayı ve Cenuta sunucu IP adresinize yetki vermeyi unutmayın.</p>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-[#e5e9e4]">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-[#18201a] mb-3">Otomatik SMS Tetikleyicileri</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                            @foreach($eventMeta as $event)
                                @php $smsField = 'sms_auto_send_' . $event['suffix']; @endphp
                                <label class="flex items-start gap-2.5 p-3 rounded-lg border border-[#e5e9e4] hover:bg-[#fafbfa] transition cursor-pointer">
                                    <input
                                        type="checkbox"
                                        name="{{ $smsField }}"
                                        value="1"
                                        @checked(($settings[$smsField] ?? '0') === '1')
                                        class="mt-0.5 rounded border-[#c2cbbe] text-brand-600 focus:ring-brand-500"
                                    >
                                    <div>
                                        <span class="block text-xs font-bold text-[#18201a]">{{ $event['title'] }}</span>
                                        <span class="block text-[11px] text-[#59645b] mt-0.5 leading-snug">{{ $event['desc'] }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <button
                    type="submit"
                    class="h-10 px-6 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold inline-flex items-center gap-2 transition cursor-pointer"
                >
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                    <span>Ayarları Kaydet</span>
                </button>
            </div>
        </form>

        {{-- ===================== PAYTR CANLI BAĞLANTI TEST ARACI ===================== --}}
        <div x-show="activeTab === 'paytr'" class="bg-white rounded-xl border border-[#e5e9e4] p-5 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1">
                    <h3 class="text-sm font-bold text-[#18201a]">PayTR API Bağlantı Doğrulama Testi</h3>
                    <p class="text-xs text-[#59645b]">Yukarıdaki bilgileri kaydedip <strong>Bağlantıyı Test Et</strong> butonuna bastığınızda PayTR sunucularına 1,00 TL'lik zararsız bir test token isteği atılır ve anahtarlarınızın doğru olup olmadığı hemen gösterilir.</p>
                </div>
                <form method="POST" action="{{ route('admin.automations.test_paytr') }}" class="shrink-0">
                    @csrf
                    <button
                        type="submit"
                        class="h-10 px-5 rounded-lg bg-[#18201a] hover:bg-brand-700 text-white text-xs font-bold inline-flex items-center gap-2 transition cursor-pointer"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                        <span>PayTR Bağlantısını Test Et</span>
                    </button>
                </form>
            </div>
        </div>

        {{-- ===================== WHATSAPP CANLI TEST & LOGLAR ===================== --}}
        <div x-show="activeTab === 'whatsapp'" x-cloak class="space-y-6">
            <div class="bg-white rounded-xl border border-[#e5e9e4] p-5 sm:p-6 space-y-4">
                <div class="border-b border-[#e5e9e4] pb-3">
                    <h3 class="text-sm font-bold text-[#18201a]">Canlı WhatsApp Test Mesajı Gönder</h3>
                    <p class="text-xs text-[#59645b]">Ayarlarınızı kaydettikten sonra kendi telefon numaranıza örnek mesaj gönderip sağlayıcı bağlantısını anında deneyebilirsiniz.</p>
                </div>

                @if(session('test_wa_url'))
                    <div class="p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 flex flex-wrap items-center justify-between gap-3">
                        <span class="text-xs font-medium text-emerald-800">Manuel modda örnek mesaj bağlantısı hazırlandı:</span>
                        <a href="{{ session('test_wa_url') }}" target="_blank" class="px-3.5 py-1.5 rounded-lg bg-[#25D366] hover:bg-[#1ebe5a] text-white text-xs font-bold transition">
                            WhatsApp Web / Uygulamada Aç &rarr;
                        </a>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.automations.test_whatsapp') }}" class="grid grid-cols-1 md:grid-cols-3 gap-3 items-end">
                    @csrf
                    <div>
                        <label for="test_phone" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1">Test Telefon Numarası</label>
                        <input
                            type="text"
                            id="test_phone"
                            name="test_phone"
                            value="{{ old('test_phone', $settings['whatsapp_number'] ?? '') }}"
                            placeholder="05XX XXX XX XX"
                            required
                            class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] font-mono text-sm text-[#18201a]"
                        >
                    </div>
                    <div>
                        <label for="test_message" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1">Test Mesajı (Opsiyonel)</label>
                        <input
                            type="text"
                            id="test_message"
                            name="test_message"
                            placeholder="Boş bırakırsanız otomatik test metni gider"
                            class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a]"
                        >
                    </div>
                    <div>
                        <button
                            type="submit"
                            class="w-full h-10 px-4 rounded-lg bg-[#18201a] hover:bg-brand-700 text-white text-xs font-bold inline-flex items-center justify-center gap-2 transition cursor-pointer"
                        >
                            <span>Test Mesajı Gönder</span>
                        </button>
                    </div>
                </form>
            </div>

            {{-- Son Otomatik Gönderim Logları --}}
            <div class="bg-white rounded-xl border border-[#e5e9e4] overflow-hidden">
                <div class="px-5 py-3.5 border-b border-[#e5e9e4] flex items-center justify-between">
                    <h3 class="text-sm font-bold text-[#18201a]">Son Otomatik WhatsApp Gönderim Kayıtları</h3>
                    <span class="text-xs text-[#59645b]">Son 10 API denemesi</span>
                </div>

                @if(count($recentLogs) > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-[#f7f9f6] text-[#59645b] border-b border-[#e5e9e4]">
                                <tr>
                                    <th class="py-2.5 px-4">Tarih</th>
                                    <th class="py-2.5 px-4">Sağlayıcı</th>
                                    <th class="py-2.5 px-4">Numara</th>
                                    <th class="py-2.5 px-4">Durum</th>
                                    <th class="py-2.5 px-4">Servis Yanıtı</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#eef1ed]">
                                @foreach($recentLogs as $log)
                                    <tr>
                                        <td class="py-2.5 px-4 whitespace-nowrap text-[#59645b]">{{ $log['time'] ?? '' }}</td>
                                        <td class="py-2.5 px-4 font-mono uppercase">{{ $log['driver'] ?? '' }}</td>
                                        <td class="py-2.5 px-4 font-mono">{{ $log['phone'] ?? '' }}</td>
                                        <td class="py-2.5 px-4">
                                            @if(!empty($log['success']))
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Başarılı</span>
                                            @else
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-brand-50 text-rose-brand-700 border border-rose-brand-200">Başarısız</span>
                                            @endif
                                        </td>
                                        <td class="py-2.5 px-4 text-[#18201a]">{{ $log['message'] ?? '' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-6 text-center text-xs text-[#59645b]">
                        Henüz otomatik API gönderim kaydı oluşmadı (Manuel modda kayıt tutulmaz).
                    </div>
                @endif
            </div>
        </div>

        {{-- ===================== SMS CANLI TEST & LOGLAR ===================== --}}
        <div x-show="activeTab === 'sms'" x-cloak class="space-y-6">
            <div class="bg-white rounded-xl border border-[#e5e9e4] p-5 sm:p-6 space-y-4">
                <div class="border-b border-[#e5e9e4] pb-3">
                    <h3 class="text-sm font-bold text-[#18201a]">Canlı Test SMS Gönder</h3>
                    <p class="text-xs text-[#59645b]">Netgsm bilgilerinizi kaydedip kendi numaranıza test SMS göndererek kurulumun çalıştığını hemen doğrulayın.</p>
                </div>

                <form method="POST" action="{{ route('admin.automations.test_sms') }}" class="grid grid-cols-1 md:grid-cols-3 gap-3 items-end">
                    @csrf
                    <div>
                        <label for="sms_test_phone" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1">Test Cep Numarası</label>
                        <input
                            type="text"
                            id="sms_test_phone"
                            name="sms_test_phone"
                            value="{{ old('sms_test_phone', ($settings['sms_admin_phone'] ?? '') ?: ($settings['whatsapp_number'] ?? '')) }}"
                            placeholder="05XX XXX XX XX"
                            required
                            class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] font-mono text-sm text-[#18201a]"
                        >
                    </div>
                    <div>
                        <label for="sms_test_message" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1">Test Mesajı (Opsiyonel)</label>
                        <input
                            type="text"
                            id="sms_test_message"
                            name="sms_test_message"
                            placeholder="Boş bırakırsanız otomatik test SMS gider"
                            class="w-full h-10 px-3 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a]"
                        >
                    </div>
                    <div>
                        <button
                            type="submit"
                            class="w-full h-10 px-4 rounded-lg bg-[#18201a] hover:bg-brand-700 text-white text-xs font-bold inline-flex items-center justify-center gap-2 transition cursor-pointer"
                        >
                            <span>Test SMS Gönder</span>
                        </button>
                    </div>
                </form>
            </div>

            {{-- Son SMS Gönderim Logları --}}
            <div class="bg-white rounded-xl border border-[#e5e9e4] overflow-hidden">
                <div class="px-5 py-3.5 border-b border-[#e5e9e4] flex items-center justify-between">
                    <h3 class="text-sm font-bold text-[#18201a]">Son Netgsm SMS Gönderim Kayıtları</h3>
                    <span class="text-xs text-[#59645b]">Son 10 SMS denemesi</span>
                </div>

                @if(count($smsRecentLogs) > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-[#f7f9f6] text-[#59645b] border-b border-[#e5e9e4]">
                                <tr>
                                    <th class="py-2.5 px-4">Tarih</th>
                                    <th class="py-2.5 px-4">Numara</th>
                                    <th class="py-2.5 px-4">Durum</th>
                                    <th class="py-2.5 px-4">Servis Yanıtı</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#eef1ed]">
                                @foreach($smsRecentLogs as $log)
                                    <tr>
                                        <td class="py-2.5 px-4 whitespace-nowrap text-[#59645b]">{{ $log['time'] ?? '' }}</td>
                                        <td class="py-2.5 px-4 font-mono">{{ $log['phone'] ?? '' }}</td>
                                        <td class="py-2.5 px-4">
                                            @if(!empty($log['success']))
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Başarılı</span>
                                            @else
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-brand-50 text-rose-brand-700 border border-rose-brand-200">Başarısız</span>
                                            @endif
                                        </td>
                                        <td class="py-2.5 px-4 text-[#18201a]">{{ $log['message'] ?? '' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-6 text-center text-xs text-[#59645b]">
                        Henüz SMS gönderim kaydı oluşmadı.
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
