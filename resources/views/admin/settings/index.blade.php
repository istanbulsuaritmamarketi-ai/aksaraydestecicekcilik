@extends('layouts.admin')

@section('title', 'Site & Mağaza Ayarları — Deste Çiçekçilik')
@section('page_title', 'Site & Mağaza Ayarları')

@section('content')
    <form method="POST" action="{{ route('admin.settings.store') }}" class="max-w-4xl space-y-6">
        @csrf

        {{-- Marka & Genel Bilgiler --}}
        <div class="bg-white rounded-xl border border-[#e5e9e4] p-5 sm:p-6 space-y-4">
            <div class="border-b border-[#e5e9e4] pb-3">
                <h3 class="text-sm font-bold text-[#18201a]">Mağaza &amp; Marka Kimliği</h3>
                <p class="text-xs text-[#59645b]">Sitede ve fiş/not kartlarında görünen işletme bilgileri</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="site_name" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">İşletme Adı</label>
                    <input
                        type="text"
                        id="site_name"
                        name="site_name"
                        value="{{ old('site_name', $settings['site_name'] ?? 'Deste Çiçekçilik') }}"
                        required
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                    >
                </div>

                <div>
                    <label for="site_owner" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Usta / Yetkili Adı</label>
                    <input
                        type="text"
                        id="site_owner"
                        name="site_owner"
                        value="{{ old('site_owner', $settings['site_owner'] ?? 'Yunus Kargın') }}"
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="site_tagline" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Slogan / Başlık</label>
                    <input
                        type="text"
                        id="site_tagline"
                        name="site_tagline"
                        value="{{ old('site_tagline', $settings['site_tagline'] ?? 'Aksaray Taze Çiçek & Butik Tasarım') }}"
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                    >
                </div>

                <div>
                    <label for="city" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Hizmet Şehri</label>
                    <input
                        type="text"
                        id="city"
                        name="city"
                        value="{{ old('city', $settings['city'] ?? 'Aksaray') }}"
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                    >
                </div>
            </div>
        </div>

        {{-- İletişim & WhatsApp Hattı --}}
        <div class="bg-white rounded-xl border border-[#e5e9e4] p-5 sm:p-6 space-y-4">
            <div class="border-b border-[#e5e9e4] pb-3">
                <h3 class="text-sm font-bold text-[#18201a]">İletişim &amp; WhatsApp Hattı</h3>
                <p class="text-xs text-[#59645b]">Müşterilerin hızlı sipariş, özel tasarım ve fotoğraf teyidi için bağlanacağı hatlar</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="phone" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Telefon Numarası</label>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone', $settings['phone'] ?? '+90 541 215 84 12') }}"
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] font-mono text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                    >
                </div>

                <div>
                    <label for="whatsapp_number" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">WhatsApp Sipariş &amp; Destek Hattı</label>
                    <input
                        type="text"
                        id="whatsapp_number"
                        name="whatsapp_number"
                        value="{{ old('whatsapp_number', $settings['whatsapp_number'] ?? '905412158412') }}"
                        placeholder="905412158412 (Başında 0 veya + olmadan)"
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] font-mono text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">E-Posta Adresi</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $settings['email'] ?? 'bilgi@destecicekcilik.com') }}"
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                    >
                </div>

                <div>
                    <label for="working_hours" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Çalışma Saatleri</label>
                    <input
                        type="text"
                        id="working_hours"
                        name="working_hours"
                        value="{{ old('working_hours', $settings['working_hours'] ?? 'Haftanın Her Günü 08:30 - 22:30') }}"
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                    >
                </div>
            </div>

            <div>
                <label for="address" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Atölye / Mağaza Adresi</label>
                <textarea
                    id="address"
                    name="address"
                    rows="2"
                    class="w-full p-3 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                >{{ old('address', $settings['address'] ?? 'Taşpazar Mah. Atatürk Bulvarı No:42/A, Merkez / Aksaray') }}</textarea>
            </div>
        </div>

        {{-- Ödeme & Sepet Kuralları --}}
        <div class="bg-white rounded-xl border border-[#e5e9e4] p-5 sm:p-6 space-y-4">
            <div class="border-b border-[#e5e9e4] pb-3">
                <h3 class="text-sm font-bold text-[#18201a]">Ödeme &amp; Sipariş Kuralları</h3>
                <p class="text-xs text-[#59645b]">Online ödeme ağ geçidi ve sipariş limitleri</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="min_order_amount" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Genel Min. Sepet Tutarı (₺)</label>
                    <input
                        type="number"
                        step="0.01"
                        id="min_order_amount"
                        name="min_order_amount"
                        value="{{ old('min_order_amount', $settings['min_order_amount'] ?? '250.00') }}"
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm font-semibold text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                    >
                </div>

                <div>
                    <label for="paytr_mode" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">PayTR Kredi Kartı Modu</label>
                    <select
                        id="paytr_mode"
                        name="paytr_mode"
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                    >
                        <option value="test" {{ ($settings['paytr_mode'] ?? 'test') === 'test' ? 'selected' : '' }}>Test / Sandbox</option>
                        <option value="live" {{ ($settings['paytr_mode'] ?? '') === 'live' ? 'selected' : '' }}>Canlı (Üretim)</option>
                    </select>
                </div>

                <div>
                    <label for="cash_on_delivery_enabled" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Kapıda Ödeme İzni</label>
                    <select
                        id="cash_on_delivery_enabled"
                        name="cash_on_delivery_enabled"
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                    >
                        <option value="1" {{ ($settings['cash_on_delivery_enabled'] ?? '1') == '1' ? 'selected' : '' }}>Açık (Nakit / POS)</option>
                        <option value="0" {{ ($settings['cash_on_delivery_enabled'] ?? '') == '0' ? 'selected' : '' }}>Kapalı (Sadece Online Ödeme)</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- SEO, Analitik & Takip Kodları (Faz 8) --}}
        <div class="bg-white rounded-xl border border-[#e5e9e4] p-5 sm:p-6 space-y-4">
            <div class="border-b border-[#e5e9e4] pb-3">
                <h3 class="text-sm font-bold text-[#18201a]">SEO, Google Analitik &amp; Takip Kodları</h3>
                <p class="text-xs text-[#59645b]">Google Analytics 4, Meta Pixel ve özel header/footer script entegrasyonu</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="google_analytics_id" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Google Analytics 4 (GA4)</label>
                    <input
                        type="text"
                        id="google_analytics_id"
                        name="google_analytics_id"
                        value="{{ old('google_analytics_id', $settings['google_analytics_id'] ?? '') }}"
                        placeholder="Örn: G-XXXXXXXXXX"
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] font-mono text-sm text-[#18201a]"
                    >
                </div>

                <div>
                    <label for="meta_pixel_id" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Meta / Facebook Pixel ID</label>
                    <input
                        type="text"
                        id="meta_pixel_id"
                        name="meta_pixel_id"
                        value="{{ old('meta_pixel_id', $settings['meta_pixel_id'] ?? '') }}"
                        placeholder="Örn: 123456789012345"
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] font-mono text-sm text-[#18201a]"
                    >
                </div>

                <div>
                    <label for="google_ads_id" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Google Ads ID</label>
                    <input
                        type="text"
                        id="google_ads_id"
                        name="google_ads_id"
                        value="{{ old('google_ads_id', $settings['google_ads_id'] ?? '') }}"
                        placeholder="Örn: AW-XXXXXXXXX"
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] font-mono text-sm text-[#18201a]"
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="header_scripts" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Özel Header Kodları (&lt;head&gt; içine)</label>
                    <textarea
                        id="header_scripts"
                        name="header_scripts"
                        rows="3"
                        placeholder="&lt;!-- Doğrulama meta etiketleri veya takip kodları --&gt;"
                        class="w-full p-3 rounded-lg border border-[#e5e9e4] font-mono text-xs text-[#18201a]"
                    >{{ old('header_scripts', $settings['header_scripts'] ?? '') }}</textarea>
                </div>

                <div>
                    <label for="footer_scripts" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Özel Footer Kodları (&lt;/body&gt; öncesi)</label>
                    <textarea
                        id="footer_scripts"
                        name="footer_scripts"
                        rows="3"
                        placeholder="&lt;!-- Canlı destek veya ek analitik scriptleri --&gt;"
                        class="w-full p-3 rounded-lg border border-[#e5e9e4] font-mono text-xs text-[#18201a]"
                    >{{ old('footer_scripts', $settings['footer_scripts'] ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-3">
            <button
                type="submit"
                class="px-6 py-3 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold uppercase tracking-wider transition cursor-pointer"
            >
                Tüm Ayarları Kaydet
            </button>
        </div>
    </form>
@endsection
