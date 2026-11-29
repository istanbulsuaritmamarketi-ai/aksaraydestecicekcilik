@extends('layouts.admin')

@section('title', 'Site & Mağaza Ayarları — Deste Çiçekçilik')
@section('page_title', 'Site & Mağaza Ayarları')

@section('content')
    <form method="POST" action="{{ route('admin.settings.store') }}" enctype="multipart/form-data" class="max-w-4xl space-y-6">
        @csrf

        {{-- Ana Sayfa Vitrin & Hero Banner Yönetimi --}}
        <div class="bg-white rounded-xl border border-[#e5e9e4] p-5 sm:p-6 space-y-4">
            <div class="border-b border-[#e5e9e4] pb-3 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-[#18201a]">Ana Sayfa Vitrin &amp; Hero Banner Yönetimi</h3>
                    <p class="text-xs text-[#59645b]">Müşterilerin ana sayfaya girdiğinde karşılaştığı ana başlık, slogan ve vitrin görseli</p>
                </div>
                <span class="text-[11px] font-bold px-2.5 py-1 rounded-md bg-brand-50 text-brand-700 border border-brand-200">
                    Özel Günler &amp; Kampanyalar
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="hero_badge_text" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Üst Rozet Metni</label>
                    <input
                        type="text"
                        id="hero_badge_text"
                        name="hero_badge_text"
                        value="{{ old('hero_badge_text', $settings['hero_badge_text'] ?? 'Aksaray\'ın Yerel Butik Çiçekçisi') }}"
                        placeholder="Örn: Aksaray'ın Yerel Butik Çiçekçisi veya 14 Şubat Sevgililer Günü"
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                    >
                </div>

                <div>
                    <label for="hero_button_text" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Ana Buton Yazısı</label>
                    <input
                        type="text"
                        id="hero_button_text"
                        name="hero_button_text"
                        value="{{ old('hero_button_text', $settings['hero_button_text'] ?? 'Çiçekleri İncele') }}"
                        placeholder="Örn: Çiçekleri İncele"
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                    >
                </div>
            </div>

            <div>
                <label for="hero_title" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Büyük Ana Başlık</label>
                <input
                    type="text"
                    id="hero_title"
                    name="hero_title"
                    value="{{ old('hero_title', $settings['hero_title'] ?? 'En Taze Çiçekler, Usta Eliyle Hazırlanır.') }}"
                    placeholder="Örn: En Taze Çiçekler, Usta Eliyle Hazırlanır."
                    class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm font-bold text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                >
            </div>

            <div>
                <label for="hero_subtitle" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Açıklama &amp; Alt Tanıtım Cümlesi</label>
                <textarea
                    id="hero_subtitle"
                    name="hero_subtitle"
                    rows="2"
                    placeholder="Aksaray içi aynı gün sevdiklerinize özel gün buketleri..."
                    class="w-full p-3 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                >{{ old('hero_subtitle', $settings['hero_subtitle'] ?? 'Aksaray içi aynı gün sevdiklerinize özel gün buketleri, taze vazo çiçekleri ve orkide aranjmanları.') }}</textarea>
            </div>

            <div class="border-t border-[#e5e9e4] pt-4">
                <label class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Özel Banner Görseli (Sağ Alan)</label>
                <p class="text-xs text-[#59645b] mb-3">Dükkanınızın veya özel gün buketinizin fotoğrafını yükleyebilirsiniz. Boş bırakırsanız sistem vitrindeki en popüler çiçeği otomatik gösterir.</p>

                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                    @if(!empty($settings['hero_image']))
                        <div class="relative w-24 h-24 rounded-xl overflow-hidden border border-[#e5e9e4] shrink-0 bg-surface">
                            <img src="{{ asset('storage/' . $settings['hero_image']) }}" alt="Hero Banner" class="w-full h-full object-cover">
                        </div>
                    @endif

                    <div class="space-y-2 flex-1">
                        <input
                            type="file"
                            name="hero_image"
                            accept="image/*"
                            class="block w-full text-xs text-[#59645b] file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100 cursor-pointer"
                        >

                        @if(!empty($settings['hero_image']))
                            <label class="inline-flex items-center gap-2 text-xs text-rose-600 font-semibold cursor-pointer">
                                <input type="checkbox" name="remove_hero_image" value="1" class="rounded text-rose-600 focus:ring-rose-500">
                                <span>Mevcut özel banner görselini kaldır (Vitrindeki çiçeği göster)</span>
                            </label>
                        @endif
                    </div>
                </div>
            </div>
        </div>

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
                        value="{{ old('site_owner', $settings['site_owner'] ?? '') }}"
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

        {{-- WhatsApp Servis Entegrasyonu & Otomatik Müşteri Bildirim Motoru --}}
        <div class="bg-white rounded-xl border border-[#e5e9e4] p-5 sm:p-6 space-y-4">
            <div class="border-b border-[#e5e9e4] pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h3 class="text-sm font-bold text-[#18201a] flex items-center gap-2">
                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-[#25D366]/20 text-[#25D366]">
                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.299.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.087-.179.182-.077.357.101.174.449.741.964 1.2.662.59 1.221.773 1.394.86.173.087.275.072.376-.043.101-.116.433-.506.549-.68.116-.173.231-.144.39-.087s1.011.477 1.184.564.289.13.332.202c.043.073.043.419-.101.824z"/></svg>
                        </span>
                        <span>WhatsApp Servis Entegrasyonu &amp; Otomatik Bildirim Motoru</span>
                    </h3>
                    <p class="text-xs text-[#59645b] mt-0.5">
                        Müşteriye atölye çiçek fotoğrafı, kurye takibi ve teslimat mesajlarının otomatik servis üzerinden iletilmesini sağlar.
                    </p>
                </div>
                <div>
                    @php $currentDriver = $settings['whatsapp_gateway_driver'] ?? 'manual'; @endphp
                    @if($currentDriver !== 'manual')
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            Otomatik Servis Aktif ({{ strtoupper($currentDriver) }})
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700 border border-gray-200">
                            Manuel (wa.me Butonları)
                        </span>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="whatsapp_gateway_driver" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">WhatsApp Sağlayıcı</label>
                    <select
                        id="whatsapp_gateway_driver"
                        name="whatsapp_gateway_driver"
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600 font-semibold"
                    >
                        <option value="manual" {{ ($settings['whatsapp_gateway_driver'] ?? 'manual') === 'manual' ? 'selected' : '' }}>Manuel (Sadece wa.me Butonları — API Kapalı)</option>
                        <option value="ultramsg" {{ ($settings['whatsapp_gateway_driver'] ?? '') === 'ultramsg' ? 'selected' : '' }}>UltraMsg (WhatsApp Cloud API)</option>
                        <option value="waha" {{ ($settings['whatsapp_gateway_driver'] ?? '') === 'waha' ? 'selected' : '' }}>Waha (Self-Hosted Docker WhatsApp)</option>
                        <option value="netgsm" {{ ($settings['whatsapp_gateway_driver'] ?? '') === 'netgsm' ? 'selected' : '' }}>Netgsm (Kurumsal WhatsApp &amp; SMS)</option>
                        <option value="generic_webhook" {{ ($settings['whatsapp_gateway_driver'] ?? '') === 'generic_webhook' ? 'selected' : '' }}>Özel Webhook (n8n / Zapier / Python Bot)</option>
                    </select>
                </div>

                <div>
                    <label for="whatsapp_gateway_instance" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Instance ID / Kanal Kimliği</label>
                    <input
                        type="text"
                        id="whatsapp_gateway_instance"
                        name="whatsapp_gateway_instance"
                        value="{{ old('whatsapp_gateway_instance', $settings['whatsapp_gateway_instance'] ?? '') }}"
                        placeholder="Örn: instance12345 (UltraMsg vb.)"
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] font-mono text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                    >
                </div>

                <div>
                    <label for="whatsapp_gateway_token" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">API Token / Gizli Anahtar</label>
                    <input
                        type="password"
                        id="whatsapp_gateway_token"
                        name="whatsapp_gateway_token"
                        value="{{ old('whatsapp_gateway_token', $settings['whatsapp_gateway_token'] ?? '') }}"
                        placeholder="Token / API Key"
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] font-mono text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                    >
                </div>
            </div>

            <div>
                <label for="whatsapp_gateway_url" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">API Endpoint / Webhook URL (Waha, Netgsm veya Webhook için)</label>
                <input
                    type="url"
                    id="whatsapp_gateway_url"
                    name="whatsapp_gateway_url"
                    value="{{ old('whatsapp_gateway_url', $settings['whatsapp_gateway_url'] ?? '') }}"
                    placeholder="https://api.example.com/v1 veya http://localhost:3000"
                    class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] font-mono text-sm text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                >
            </div>

            {{-- Otomatik Gönderim Tetikleyicileri --}}
            <div class="border-t border-[#e5e9e4] pt-4">
                <h4 class="text-xs font-bold text-[#18201a] uppercase tracking-wider mb-2">Otomatik Gönderim Olayları (Tetikleyiciler)</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    <label class="flex items-start gap-2.5 p-3 rounded-lg border border-[#e5e9e4] hover:bg-surface transition cursor-pointer">
                        <input
                            type="checkbox"
                            name="whatsapp_auto_send_order"
                            value="1"
                            {{ ($settings['whatsapp_auto_send_order'] ?? '0') === '1' ? 'checked' : '' }}
                            class="mt-0.5 rounded border-[#c2cbbe] text-brand-600 focus:ring-brand-500"
                        >
                        <div>
                            <span class="block text-xs font-bold text-[#18201a]">🧾 Sipariş &amp; PayTR Onayı (Müşteriye)</span>
                            <span class="block text-[11px] text-[#59645b] mt-0.5">Sipariş alındığında veya PayTR ödemesi onaylandığında müşteriye teyit linki atar.</span>
                        </div>
                    </label>

                    <label class="flex items-start gap-2.5 p-3 rounded-lg border border-[#e5e9e4] hover:bg-surface transition cursor-pointer">
                        <input
                            type="checkbox"
                            name="whatsapp_auto_send_admin"
                            value="1"
                            {{ ($settings['whatsapp_auto_send_admin'] ?? '0') === '1' ? 'checked' : '' }}
                            class="mt-0.5 rounded border-[#c2cbbe] text-brand-600 focus:ring-brand-500"
                        >
                        <div>
                            <span class="block text-xs font-bold text-[#18201a]">🔔 Yeni Sipariş Uyarısı (Dükkâna)</span>
                            <span class="block text-[11px] text-[#59645b] mt-0.5">Yeni sipariş/ödeme düştüğünde yukarıdaki dükkân WhatsApp hattına bildirim atar.</span>
                        </div>
                    </label>

                    <label class="flex items-start gap-2.5 p-3 rounded-lg border border-[#e5e9e4] hover:bg-surface transition cursor-pointer">
                        <input
                            type="checkbox"
                            name="whatsapp_auto_send_photo"
                            value="1"
                            {{ ($settings['whatsapp_auto_send_photo'] ?? '0') === '1' ? 'checked' : '' }}
                            class="mt-0.5 rounded border-[#c2cbbe] text-brand-600 focus:ring-brand-500"
                        >
                        <div>
                            <span class="block text-xs font-bold text-[#18201a]">🌸 Fotoğraf Yüklenince Gönder</span>
                            <span class="block text-[11px] text-[#59645b] mt-0.5">Usta atölyede çiçeği hazırlayıp fotoğrafını yüklediğinde anında müşteriye iletir.</span>
                        </div>
                    </label>

                    <label class="flex items-start gap-2.5 p-3 rounded-lg border border-[#e5e9e4] hover:bg-surface transition cursor-pointer">
                        <input
                            type="checkbox"
                            name="whatsapp_auto_send_delivery"
                            value="1"
                            {{ ($settings['whatsapp_auto_send_delivery'] ?? '0') === '1' ? 'checked' : '' }}
                            class="mt-0.5 rounded border-[#c2cbbe] text-brand-600 focus:ring-brand-500"
                        >
                        <div>
                            <span class="block text-xs font-bold text-[#18201a]">🛵 Kuryeye Çıkınca Gönder</span>
                            <span class="block text-[11px] text-[#59645b] mt-0.5">Sipariş kuryeye devredilip yola çıktığında canlı takip linkini gönderir.</span>
                        </div>
                    </label>

                    <label class="flex items-start gap-2.5 p-3 rounded-lg border border-[#e5e9e4] hover:bg-surface transition cursor-pointer">
                        <input
                            type="checkbox"
                            name="whatsapp_auto_send_delivered"
                            value="1"
                            {{ ($settings['whatsapp_auto_send_delivered'] ?? '0') === '1' ? 'checked' : '' }}
                            class="mt-0.5 rounded border-[#c2cbbe] text-brand-600 focus:ring-brand-500"
                        >
                        <div>
                            <span class="block text-xs font-bold text-[#18201a]">✅ Teslim Edilince Gönder</span>
                            <span class="block text-[11px] text-[#59645b] mt-0.5">Çiçek alıcıya teslim edildiğinde teşekkür ve teyit mesajını otomatik iletir.</span>
                        </div>
                    </label>
                </div>
                <p class="text-[11px] text-[#59645b] mt-2">
                    💡 <strong>Not:</strong> Otomatik servis kapalı veya pasif olsa bile, hem Usta KDS ekranında hem de Sipariş Yönetiminde <strong>Tek Tıkla WhatsApp</strong> butonu çalışmaya devam eder.
                </p>
            </div>
        </div>

        {{-- Ödeme & Sepet Kuralları --}}
        <div class="bg-white rounded-xl border border-[#e5e9e4] p-5 sm:p-6 space-y-4">
            <div class="border-b border-[#e5e9e4] pb-3">
                <h3 class="text-sm font-bold text-[#18201a]">Ödeme &amp; Sipariş Kuralları</h3>
                <p class="text-xs text-[#59645b]">Online ödeme ağ geçidi ve sipariş limitleri</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div>
                    <label for="min_order_amount" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Genel Min. Sepet (₺)</label>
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
                    <label for="custom_bouquet_min_stems" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Buket Min. Dal Adedi</label>
                    <input
                        type="number"
                        id="custom_bouquet_min_stems"
                        name="custom_bouquet_min_stems"
                        min="1"
                        max="101"
                        value="{{ old('custom_bouquet_min_stems', $settings['custom_bouquet_min_stems'] ?? '5') }}"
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

            <div class="border-t border-[#e5e9e4] pt-4">
                <h4 class="text-xs font-bold text-[#18201a] uppercase tracking-wider mb-3">Havale / EFT Banka Hesap Bilgileri</h4>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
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
                        <label for="bank_account_holder" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Hesap Sahibi (Alıcı)</label>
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
                            placeholder="TRXX XXXX XXXX XXXX XXXX XXXX XX"
                            class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] font-mono text-sm text-[#18201a]"
                        >
                    </div>
                </div>
            </div>

            <div class="border-t border-[#e5e9e4] pt-4">
                <div class="flex items-center gap-2 mb-3">
                    <h4 class="text-xs font-bold text-[#18201a] uppercase tracking-wider">PayTR Sanal POS API Bilgileri (Online Kredi Kartı)</h4>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">256-Bit SSL & 3D Secure</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="paytr_merchant_id" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">PayTR Mağaza No (Merchant ID)</label>
                        <input
                            type="text"
                            id="paytr_merchant_id"
                            name="paytr_merchant_id"
                            value="{{ old('paytr_merchant_id', $settings['paytr_merchant_id'] ?? '') }}"
                            placeholder="Örn: 123456"
                            class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] font-mono text-sm text-[#18201a]"
                        >
                        <p class="text-[11px] text-[#59645b] mt-1">PayTR Mağaza Panelinizdeki Mağaza No.</p>
                    </div>

                    <div>
                        <label for="paytr_merchant_key" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Mağaza Parolası (Merchant Key)</label>
                        <input
                            type="password"
                            id="paytr_merchant_key"
                            name="paytr_merchant_key"
                            value="{{ old('paytr_merchant_key', $settings['paytr_merchant_key'] ?? '') }}"
                            placeholder="PayTR Mağaza Parolası"
                            class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] font-mono text-sm text-[#18201a]"
                        >
                        <p class="text-[11px] text-[#59645b] mt-1">PayTR Panel -> Bilgi menüsünden alınır.</p>
                    </div>

                    <div>
                        <label for="paytr_merchant_salt" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Gizli Anahtar (Merchant Salt)</label>
                        <input
                            type="password"
                            id="paytr_merchant_salt"
                            name="paytr_merchant_salt"
                            value="{{ old('paytr_merchant_salt', $settings['paytr_merchant_salt'] ?? '') }}"
                            placeholder="PayTR Gizli Anahtar"
                            class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] font-mono text-sm text-[#18201a]"
                        >
                        <p class="text-[11px] text-[#59645b] mt-1">PayTR Panel -> Bilgi menüsünden alınır.</p>
                    </div>
                </div>

                {{-- PayTR Bildirim & Dönüş URL Rehberi --}}
                <div class="mt-4 p-4 rounded-xl bg-surface border border-line space-y-2">
                    <p class="text-xs font-bold text-ink">💡 PayTR Mağaza Panelinize Girmeniz Gereken URL Bilgileri:</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                        <div class="p-2.5 rounded-lg bg-white border border-line">
                            <span class="text-muted block text-[10px] uppercase font-bold">Bildirim URL (Callback URL):</span>
                            <code class="text-brand-800 font-mono text-[11px] select-all font-bold">{{ route('checkout.paytr.callback') }}</code>
                        </div>
                        <div class="p-2.5 rounded-lg bg-white border border-line">
                            <span class="text-muted block text-[10px] uppercase font-bold">Entegrasyon Tipi:</span>
                            <span class="text-ink font-bold">Iframe API (Standart / 3D Secure)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Yasal & Resmi Şirket Bilgileri (Maliye & ETBİS) --}}
        <div class="bg-white rounded-xl border border-[#e5e9e4] p-5 sm:p-6 space-y-4">
            <div class="border-b border-[#e5e9e4] pb-3">
                <h3 class="text-sm font-bold text-[#18201a]">Yasal &amp; Resmi Şirket Bilgileri</h3>
                <p class="text-xs text-[#59645b]">Mesafeli Satış Sözleşmesi, Ön Bilgilendirme ve ETBİS yasal uyumluluk alanları</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="tax_office" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Bağlı Olduğu Vergi Dairesi</label>
                    <input
                        type="text"
                        id="tax_office"
                        name="tax_office"
                        value="{{ old('tax_office', $settings['tax_office'] ?? 'Aksaray Vergi Dairesi') }}"
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a]"
                    >
                </div>

                <div>
                    <label for="tax_number" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Vergi Kimlik No / TCKN</label>
                    <input
                        type="text"
                        id="tax_number"
                        name="tax_number"
                        value="{{ old('tax_number', $settings['tax_number'] ?? '1234567890') }}"
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] font-mono text-sm text-[#18201a]"
                    >
                </div>

                <div>
                    <label for="mersis_number" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">MERSİS Numarası</label>
                    <input
                        type="text"
                        id="mersis_number"
                        name="mersis_number"
                        value="{{ old('mersis_number', $settings['mersis_number'] ?? '0123456789000001') }}"
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] font-mono text-sm text-[#18201a]"
                    >
                </div>

                <div>
                    <label for="trade_registry_number" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Ticaret Sicil No</label>
                    <input
                        type="text"
                        id="trade_registry_number"
                        name="trade_registry_number"
                        value="{{ old('trade_registry_number', $settings['trade_registry_number'] ?? 'Aksaray TSO - 12345') }}"
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] font-mono text-sm text-[#18201a]"
                    >
                </div>
            </div>
        </div>

        {{-- Sözleşmeler & Yasal Sayfa Metinleri --}}
        <div class="bg-white rounded-xl border border-[#e5e9e4] p-5 sm:p-6 space-y-4" x-data="{ legalTab: 'kvkk' }">
            <div class="border-b border-[#e5e9e4] pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h3 class="text-sm font-bold text-[#18201a]">Sözleşmeler &amp; Yasal Sayfa Metinleri</h3>
                    <p class="text-xs text-[#59645b]">Boş bırakılan alanlarda yukarıdaki şirket bilgilerinizle otomatik oluşturulan hazır metin gösterilir. Kendi metninizi yazarsanız sitede doğrudan o metin yayınlanır.</p>
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                <button type="button" @click="legalTab = 'kvkk'" :class="legalTab === 'kvkk' ? 'bg-brand-600 text-white' : 'bg-surface text-ink hover:bg-brand-50 border border-line'" class="px-3 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer">
                    KVKK Aydınlatma Metni
                </button>
                <button type="button" @click="legalTab = 'distance'" :class="legalTab === 'distance' ? 'bg-brand-600 text-white' : 'bg-surface text-ink hover:bg-brand-50 border border-line'" class="px-3 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer">
                    Mesafeli Satış Sözleşmesi
                </button>
                <button type="button" @click="legalTab = 'pre'" :class="legalTab === 'pre' ? 'bg-brand-600 text-white' : 'bg-surface text-ink hover:bg-brand-50 border border-line'" class="px-3 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer">
                    Ön Bilgilendirme Formu
                </button>
                <button type="button" @click="legalTab = 'delivery'" :class="legalTab === 'delivery' ? 'bg-brand-600 text-white' : 'bg-surface text-ink hover:bg-brand-50 border border-line'" class="px-3 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer">
                    Teslimat &amp; İade Şartları
                </button>
            </div>

            <div x-show="legalTab === 'kvkk'" class="space-y-1.5">
                <label for="legal_kvkk_content" class="block text-xs font-semibold text-[#18201a]">KVKK Aydınlatma Metni (Özel Metin — Opsiyonel)</label>
                <textarea
                    id="legal_kvkk_content"
                    name="legal_kvkk_content"
                    rows="8"
                    placeholder="Boş bırakırsanız sitedeki varsayılan KVKK Aydınlatma Metni gösterilir. İsterseniz buraya kendi metninizi yazabilirsiniz (# Başlık, **kalın** desteklenir)..."
                    class="w-full p-3.5 rounded-lg border border-[#e5e9e4] text-xs font-mono leading-relaxed text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                >{{ old('legal_kvkk_content', $settings['legal_kvkk_content'] ?? '') }}</textarea>
            </div>

            <div x-show="legalTab === 'distance'" x-cloak class="space-y-1.5">
                <label for="legal_distance_sales_content" class="block text-xs font-semibold text-[#18201a]">Mesafeli Satış Sözleşmesi (Özel Metin — Opsiyonel)</label>
                <textarea
                    id="legal_distance_sales_content"
                    name="legal_distance_sales_content"
                    rows="8"
                    placeholder="Boş bırakırsanız yukarıdaki şirket bilgilerinizle otomatik hazırlanan Mesafeli Satış Sözleşmesi gösterilir..."
                    class="w-full p-3.5 rounded-lg border border-[#e5e9e4] text-xs font-mono leading-relaxed text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                >{{ old('legal_distance_sales_content', $settings['legal_distance_sales_content'] ?? '') }}</textarea>
            </div>

            <div x-show="legalTab === 'pre'" x-cloak class="space-y-1.5">
                <label for="legal_pre_information_content" class="block text-xs font-semibold text-[#18201a]">Ön Bilgilendirme Formu (Özel Metin — Opsiyonel)</label>
                <textarea
                    id="legal_pre_information_content"
                    name="legal_pre_information_content"
                    rows="8"
                    placeholder="Boş bırakırsanız sitedeki varsayılan Ön Bilgilendirme Formu gösterilir..."
                    class="w-full p-3.5 rounded-lg border border-[#e5e9e4] text-xs font-mono leading-relaxed text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                >{{ old('legal_pre_information_content', $settings['legal_pre_information_content'] ?? '') }}</textarea>
            </div>

            <div x-show="legalTab === 'delivery'" x-cloak class="space-y-1.5">
                <label for="legal_delivery_returns_content" class="block text-xs font-semibold text-[#18201a]">Teslimat &amp; İade Şartları (Özel Metin — Opsiyonel)</label>
                <textarea
                    id="legal_delivery_returns_content"
                    name="legal_delivery_returns_content"
                    rows="8"
                    placeholder="Boş bırakırsanız sitedeki varsayılan Teslimat ve İade Şartları gösterilir..."
                    class="w-full p-3.5 rounded-lg border border-[#e5e9e4] text-xs font-mono leading-relaxed text-[#18201a] focus:border-brand-600 focus:ring-brand-600"
                >{{ old('legal_delivery_returns_content', $settings['legal_delivery_returns_content'] ?? '') }}</textarea>
            </div>
        </div>

        {{-- Duyuru Bandı, Harita & Sosyal Medya --}}
        <div class="bg-white rounded-xl border border-[#e5e9e4] p-5 sm:p-6 space-y-4">
            <div class="border-b border-[#e5e9e4] pb-3">
                <h3 class="text-sm font-bold text-[#18201a]">Duyuru Bandı, Harita &amp; Sosyal Medya</h3>
                <p class="text-xs text-[#59645b]">Sitenin en üst duyuru bandı metni, Google Maps ve sosyal hesap linkleri</p>
            </div>

            <div>
                <label for="announcement_text" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Üst Duyuru / Kampanya Bandı Metni</label>
                <input
                    type="text"
                    id="announcement_text"
                    name="announcement_text"
                    value="{{ old('announcement_text', $settings['announcement_text'] ?? 'Aksaray İçi Aynı Gün Teslimat • Yola çıkmadan önce çiçeğinizin WhatsApp canlı fotoğrafı') }}"
                    class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a]"
                >
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="instagram_url" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Instagram Profil Linki</label>
                    <input
                        type="url"
                        id="instagram_url"
                        name="instagram_url"
                        value="{{ old('instagram_url', $settings['instagram_url'] ?? 'https://instagram.com/destecicekcilik') }}"
                        placeholder="https://instagram.com/kullaniciadi"
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a]"
                    >
                </div>

                <div>
                    <label for="facebook_url" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Facebook Sayfa Linki</label>
                    <input
                        type="url"
                        id="facebook_url"
                        name="facebook_url"
                        value="{{ old('facebook_url', $settings['facebook_url'] ?? 'https://facebook.com/destecicekcilik') }}"
                        placeholder="https://facebook.com/sayfaadi"
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a]"
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="google_maps_url" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Google Haritalar Yol Tarifi / İşletme Linki</label>
                    <input
                        type="url"
                        id="google_maps_url"
                        name="google_maps_url"
                        value="{{ old('google_maps_url', $settings['google_maps_url'] ?? 'https://maps.google.com/?q=Deste+Cicekcilik+Aksaray') }}"
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] text-sm text-[#18201a]"
                    >
                </div>

                <div>
                    <label for="google_maps_embed" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Google Harita Yerleştirme (Embed) URL</label>
                    <input
                        type="text"
                        id="google_maps_embed"
                        name="google_maps_embed"
                        value="{{ old('google_maps_embed', $settings['google_maps_embed'] ?? '') }}"
                        placeholder="https://www.google.com/maps/embed?pb=..."
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] font-mono text-xs text-[#18201a]"
                    >
                </div>
            </div>
        </div>

        {{-- Google İşletme Profil & Yorum API --}}
        <div class="bg-white rounded-xl border border-[#e5e9e4] p-5 sm:p-6 space-y-4">
            <div class="border-b border-[#e5e9e4] pb-3">
                <h3 class="text-sm font-bold text-[#18201a]">Google İşletme Profili &amp; Canlı Yorum Entegrasyonu</h3>
                <p class="text-xs text-[#59645b]">Google Haritalar işletme yorumlarınızı sitede senkronize etmek için kullanılır</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="google_place_id" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Google Place ID</label>
                    <input
                        type="text"
                        id="google_place_id"
                        name="google_place_id"
                        value="{{ old('google_place_id', $settings['google_place_id'] ?? '') }}"
                        placeholder="Örn: ChIJN1t_tDeuEmsRUsoyG83frY4"
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] font-mono text-xs text-[#18201a]"
                    >
                    <p class="text-[11px] text-[#59645b] mt-1">Google Haritalar işletmenizin benzersiz kimlik kodu.</p>
                </div>

                <div>
                    <label for="google_places_api_key" class="block text-xs font-semibold text-[#18201a] uppercase tracking-wider mb-1.5">Google Places API Anahtarı (API Key)</label>
                    <input
                        type="password"
                        id="google_places_api_key"
                        name="google_places_api_key"
                        value="{{ old('google_places_api_key', $settings['google_places_api_key'] ?? '') }}"
                        placeholder="AIzaSy..."
                        class="w-full h-11 px-3.5 rounded-lg border border-[#e5e9e4] font-mono text-xs text-[#18201a]"
                    >
                    <p class="text-[11px] text-[#59645b] mt-1">Google Cloud Console'dan alınan Places API anahtarı.</p>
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
