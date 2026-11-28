@extends('layouts.storefront')

@section('title', 'Siparişi Tamamla — ' . ($siteSettings['site_name'] ?? 'Deste Çiçekçilik'))

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
        {{-- Ekmek Kırıntısı --}}
        <nav class="flex items-center gap-2 text-xs text-muted mb-6">
            <a href="{{ route('home') }}" class="hover:text-ink transition">Ana Sayfa</a>
            <span>/</span>
            <a href="{{ route('cart.index') }}" class="hover:text-ink transition">Sepetim</a>
            <span>/</span>
            <span class="text-ink font-semibold">Sipariş &amp; Teslimat Bilgileri</span>
        </nav>

        <h1 class="text-2xl sm:text-3xl font-extrabold text-brand-900 tracking-tight mb-8">
            Siparişi Tamamla
        </h1>

        <form method="POST" action="{{ route('checkout.store') }}" class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
            @csrf

            {{-- Sol Kolon: Form Alanları --}}
            <div class="lg:col-span-7 space-y-6">
                {{-- 1. Sipariş Veren (Gönderici) Bilgileri --}}
                <div class="bg-white rounded-2xl border border-line p-5 sm:p-6 space-y-4 shadow-xs">
                    <div class="flex items-center justify-between border-b border-line pb-3">
                        <div class="flex items-center gap-2.5">
                            <span class="w-6 h-6 rounded-full bg-brand-600 text-white text-xs font-bold flex items-center justify-center">1</span>
                            <h2 class="text-sm font-bold text-brand-900">Sipariş Veren Bilgileri (Gönderici)</h2>
                        </div>
                        @guest
                            <span class="text-[11px] font-semibold px-2 py-0.5 rounded bg-brand-50 text-brand-700">
                                Hızlı Misafir Siparişi
                            </span>
                        @endguest
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="customer_name" class="block text-xs font-semibold text-ink mb-1.5">Adınız Soyadınız *</label>
                            <input
                                type="text"
                                id="customer_name"
                                name="customer_name"
                                value="{{ old('customer_name', auth()->user()?->name) }}"
                                required
                                placeholder="Örn: Ahmet Yılmaz"
                                class="w-full h-11 px-3.5 rounded-xl border border-line text-xs font-medium text-ink focus:border-brand-600 focus:ring-brand-600"
                            >
                        </div>

                        <div>
                            <label for="customer_phone" class="block text-xs font-semibold text-ink mb-1.5">Telefon Numaranız *</label>
                            <input
                                type="tel"
                                id="customer_phone"
                                name="customer_phone"
                                value="{{ old('customer_phone', auth()->user()?->phone) }}"
                                required
                                placeholder="05XX XXX XX XX"
                                class="w-full h-11 px-3.5 rounded-xl border border-line text-xs font-medium text-ink focus:border-brand-600 focus:ring-brand-600"
                            >
                            <p class="text-[10px] text-muted mt-1">Fotoğraf teyidi ve sipariş durumu bu numaraya iletilir.</p>
                        </div>
                    </div>

                    <div>
                        <label for="customer_email" class="block text-xs font-semibold text-ink mb-1.5">E-Posta Adresiniz <span class="font-normal text-muted">(opsiyonel)</span></label>
                        <input
                            type="email"
                            id="customer_email"
                            name="customer_email"
                            value="{{ old('customer_email', auth()->user()?->email) }}"
                            placeholder="ahmet@example.com"
                            class="w-full h-11 px-3.5 rounded-xl border border-line text-xs font-medium text-ink focus:border-brand-600 focus:ring-brand-600"
                        >
                    </div>
                </div>

                {{-- 2. Alıcı Bilgileri --}}
                <div class="bg-white rounded-2xl border border-line p-5 sm:p-6 space-y-4 shadow-xs">
                    <div class="flex items-center gap-2.5 border-b border-line pb-3">
                        <span class="w-6 h-6 rounded-full bg-brand-600 text-white text-xs font-bold flex items-center justify-center">2</span>
                        <div>
                            <h2 class="text-sm font-bold text-brand-900">Alıcı Bilgileri (Çiçeğin Gideceği Kişi)</h2>
                            <p class="text-xs text-muted">Çiçeği adreste teslim alacak kişinin iletişim bilgileri</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="recipient_name" class="block text-xs font-semibold text-ink mb-1.5">Alıcının Adı Soyadı *</label>
                            <input
                                type="text"
                                id="recipient_name"
                                name="recipient_name"
                                value="{{ old('recipient_name') }}"
                                required
                                placeholder="Örn: Ayşe Kaya"
                                class="w-full h-11 px-3.5 rounded-xl border border-line text-xs font-medium text-ink focus:border-brand-600 focus:ring-brand-600"
                            >
                        </div>

                        <div>
                            <label for="recipient_phone" class="block text-xs font-semibold text-ink mb-1.5">Alıcının Telefon Numarası *</label>
                            <input
                                type="tel"
                                id="recipient_phone"
                                name="recipient_phone"
                                value="{{ old('recipient_phone') }}"
                                required
                                placeholder="05XX XXX XX XX"
                                class="w-full h-11 px-3.5 rounded-xl border border-line text-xs font-medium text-ink focus:border-brand-600 focus:ring-brand-600"
                            >
                            <p class="text-[10px] text-muted mt-1">Kuryemiz adreste kişiye ulaşabilmek için arayabilir.</p>
                        </div>
                    </div>
                </div>

                {{-- 3. Aksaray Teslimat Adresi --}}
                <div class="bg-white rounded-2xl border border-line p-5 sm:p-6 space-y-4 shadow-xs">
                    <div class="flex items-center gap-2.5 border-b border-line pb-3">
                        <span class="w-6 h-6 rounded-full bg-brand-600 text-white text-xs font-bold flex items-center justify-center">3</span>
                        <div>
                            <h2 class="text-sm font-bold text-brand-900">Aksaray Teslimat Adresi</h2>
                            <p class="text-xs text-muted">Buketiniz kendi kuryemizle doğrudan bu adrese ulaştırılacaktır.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="delivery_district" class="block text-xs font-semibold text-ink mb-1.5">Bölge / İlçe / Mahalle *</label>
                            <input
                                type="text"
                                id="delivery_district"
                                name="delivery_district"
                                value="{{ old('delivery_district', $selectedRegion?->name ?? 'Aksaray Merkez') }}"
                                required
                                placeholder="Örn: Taşpazar Mah. / Aksaray Merkez"
                                class="w-full h-11 px-3.5 rounded-xl border border-line text-xs font-medium text-ink focus:border-brand-600 focus:ring-brand-600"
                            >
                        </div>

                        <div>
                            <label for="delivery_building_no" class="block text-xs font-semibold text-ink mb-1.5">Bina / Daire / Kat No</label>
                            <input
                                type="text"
                                id="delivery_building_no"
                                name="delivery_building_no"
                                value="{{ old('delivery_building_no') }}"
                                placeholder="Örn: No: 14 Daire: 5 Kat: 2"
                                class="w-full h-11 px-3.5 rounded-xl border border-line text-xs font-medium text-ink focus:border-brand-600 focus:ring-brand-600"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="delivery_address" class="block text-xs font-semibold text-ink mb-1.5">Tam Adres Tarifi *</label>
                        <textarea
                            id="delivery_address"
                            name="delivery_address"
                            rows="2"
                            required
                            placeholder="Cadde, sokak, iş yeri/okul adı veya belirgin tarif..."
                            class="w-full p-3 rounded-xl border border-line text-xs font-medium text-ink focus:border-brand-600 focus:ring-brand-600"
                        >{{ old('delivery_address') }}</textarea>
                    </div>

                    <div>
                        <label for="delivery_notes" class="block text-xs font-semibold text-ink mb-1.5">Kuryeye Not <span class="font-normal text-muted">(opsiyonel)</span></label>
                        <input
                            type="text"
                            id="delivery_notes"
                            name="delivery_notes"
                            value="{{ old('delivery_notes') }}"
                            placeholder="Örn: Zili çalmayınız, danışmaya bırakabilirsiniz..."
                            class="w-full h-11 px-3.5 rounded-xl border border-line text-xs font-medium text-ink focus:border-brand-600 focus:ring-brand-600"
                        >
                    </div>
                </div>

                {{-- QR Dijital Kart Mesajı (Modül 2 - Feature Flag'li) --}}
                @if(\App\Models\FeatureFlag::enabled('qr_digital_card', true))
                    <div class="bg-white rounded-2xl border border-line p-5 sm:p-6 space-y-4 shadow-xs" x-data="{ enableQr: false }">
                        <div class="flex items-center justify-between border-b border-line pb-3">
                            <div class="flex items-center gap-2.5">
                                <span class="w-6 h-6 rounded-full bg-purple-600 text-white text-xs font-bold flex items-center justify-center">📱</span>
                                <div>
                                    <h2 class="text-sm font-bold text-brand-900">QR Dijital Sürpriz Kart Mesajı (Ücretsiz)</h2>
                                    <p class="text-xs text-muted">Çiçeğin kartına QR kod basılır; alıcı kamerasıyla okutunca özel sürpriz sayfanız açılır.</p>
                                </div>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="has_digital_card" value="1" x-model="enableQr" class="sr-only peer">
                                <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-purple-600"></div>
                            </label>
                        </div>

                        <div x-show="enableQr" x-cloak class="space-y-3 pt-1">
                            <div>
                                <label for="digital_card_message" class="block text-xs font-semibold text-ink mb-1.5">Dijital Kart Özel Mesajı</label>
                                <textarea
                                    id="digital_card_message"
                                    name="digital_card_message"
                                    rows="3"
                                    placeholder="Alıcının QR kodu okuttuğunda ekranda göreceği özel mektup..."
                                    class="w-full p-3 rounded-xl border border-line text-xs font-medium text-ink focus:border-purple-600 focus:ring-purple-600"
                                >{{ $cardNote }}</textarea>
                            </div>

                            <div>
                                <label for="digital_card_media_url" class="block text-xs font-semibold text-ink mb-1.5">Şarkı veya Video Bağlantısı (Opsiyonel)</label>
                                <input
                                    type="url"
                                    id="digital_card_media_url"
                                    name="digital_card_media_url"
                                    placeholder="Örn: YouTube şarkı linki veya Spotify parça linki"
                                    class="w-full h-11 px-3.5 rounded-xl border border-line text-xs font-medium text-ink focus:border-purple-600 focus:ring-purple-600"
                                >
                                <p class="text-[10px] text-muted mt-1">Alıcı sayfayı açtığında sizin seçtiğiniz özel şarkı veya video mektup arkasında çalabilir.</p>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- 4. Ödeme Yöntemi Seçimi --}}
                <div class="bg-white rounded-2xl border border-line p-5 sm:p-6 space-y-4 shadow-xs" x-data="{ method: 'cash_on_delivery' }">
                    <div class="flex items-center gap-2.5 border-b border-line pb-3">
                        <span class="w-6 h-6 rounded-full bg-brand-600 text-white text-xs font-bold flex items-center justify-center">4</span>
                        <div>
                            <h2 class="text-sm font-bold text-brand-900">Ödeme Yöntemi</h2>
                            <p class="text-xs text-muted">Aksaray içi kapıda veya güvenli online ödeme</p>
                        </div>
                    </div>

                    <div class="space-y-3">
                        @if($cashOnDeliveryEnabled)
                            <label
                                @click="method = 'cash_on_delivery'"
                                :class="method === 'cash_on_delivery' ? 'border-brand-600 bg-brand-50/40 ring-1 ring-brand-600' : 'border-line hover:border-brand-600/40'"
                                class="p-4 rounded-xl border flex items-start gap-3 cursor-pointer transition"
                            >
                                <input type="radio" name="payment_method" value="cash_on_delivery" x-model="method" class="mt-1 text-brand-600 focus:ring-brand-600">
                                <div>
                                    <p class="text-xs font-bold text-brand-900">Kapıda Ödeme (Nakit veya POS)</p>
                                    <p class="text-xs text-muted mt-0.5">Çiçeğiniz teslim edildiğinde kuryemize nakit veya kredi kartıyla temassız ödeyebilirsiniz.</p>
                                </div>
                            </label>
                        @endif

                        <label
                            @click="method = 'bank_transfer'"
                            :class="method === 'bank_transfer' ? 'border-brand-600 bg-brand-50/40 ring-1 ring-brand-600' : 'border-line hover:border-brand-600/40'"
                            class="p-4 rounded-xl border flex items-start gap-3 cursor-pointer transition"
                        >
                            <input type="radio" name="payment_method" value="bank_transfer" x-model="method" class="mt-1 text-brand-600 focus:ring-brand-600">
                            <div>
                                <p class="text-xs font-bold text-brand-900">Banka Havalesi / EFT</p>
                                <p class="text-xs text-muted mt-0.5">Sipariş onayından sonra verilen IBAN hesabımıza sipariş numaranızla anında transfer yapabilirsiniz.</p>
                            </div>
                        </label>

                        <label
                            @click="method = 'paytr'"
                            :class="method === 'paytr' ? 'border-brand-600 bg-brand-50/40 ring-1 ring-brand-600' : 'border-line hover:border-brand-600/40'"
                            class="p-4 rounded-xl border flex items-start gap-3 cursor-pointer transition"
                        >
                            <input type="radio" name="payment_method" value="paytr" x-model="method" class="mt-1 text-brand-600 focus:ring-brand-600">
                            <div>
                                <div class="flex items-center gap-2">
                                    <p class="text-xs font-bold text-brand-900">Kredi Kartı / Banka Kartı (Online)</p>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-leaf-500/10 text-brand-800">256-Bit SSL</span>
                                </div>
                                <p class="text-xs text-muted mt-0.5">PayTR güvencesiyle tüm banka ve kredi kartlarıyla 3D Secure güvenli ödeme.</p>
                            </div>
                        </label>

                        <label
                            @click="method = 'paypal'"
                            :class="method === 'paypal' ? 'border-brand-600 bg-brand-50/40 ring-1 ring-brand-600' : 'border-line hover:border-brand-600/40'"
                            class="p-4 rounded-xl border flex items-start gap-3 cursor-pointer transition"
                        >
                            <input type="radio" name="payment_method" value="paypal" x-model="method" class="mt-1 text-brand-600 focus:ring-brand-600">
                            <div>
                                <div class="flex items-center gap-2">
                                    <p class="text-xs font-bold text-brand-900">PayPal (Yurt Dışı / Gurbetçi Ödemesi)</p>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-sky-100 text-sky-800">Avrupa &amp; Global</span>
                                </div>
                                <p class="text-xs text-muted mt-0.5">Almanya, Fransa, Avusturya, Hollanda ve tüm dünyadan PayPal veya uluslararası kartlarla güvenle ödeme yapabilirsiniz.</p>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            {{-- Sağ Kolon: Sipariş Özeti & Onay Butonu --}}
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white rounded-2xl border border-line p-5 sm:p-6 space-y-5 shadow-xs">
                    <h3 class="text-sm font-bold text-brand-900 border-b border-line pb-3">Sipariş Özeti</h3>

                    {{-- Çiçekler Küçük Liste --}}
                    <div class="space-y-3 max-h-60 overflow-y-auto divide-y divide-line/60">
                        @foreach($items as $item)
                            <div class="pt-2 first:pt-0 flex items-center justify-between gap-3 text-xs">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <img src="{{ $item['image_url'] }}" alt="{{ $item['name'] }}" class="w-10 h-10 rounded-lg object-cover bg-surface border border-line shrink-0">
                                    <div class="min-w-0">
                                        <p class="font-bold text-ink truncate">{{ $item['name'] }}</p>
                                        <p class="text-[11px] text-muted">{{ $item['quantity'] }} adet @if(!empty($item['variant_name'])) • {{ $item['variant_name'] }} @endif</p>
                                    </div>
                                </div>
                                <span class="font-extrabold text-brand-900 whitespace-nowrap">
                                    {{ number_format($item['price'] * $item['quantity'], 2, ',', '.') }} ₺
                                </span>
                            </div>
                        @endforeach
                    </div>

                    {{-- Teslimat & Not Özeti --}}
                    <div class="p-3.5 rounded-xl bg-surface border border-line space-y-2 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-muted">Teslimat Günü:</span>
                            <span class="font-bold text-ink">{{ \Illuminate\Support\Carbon::parse($deliveryDate)->format('d.m.Y') }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-muted">Saat Aralığı:</span>
                            <span class="font-bold text-ink">{{ $selectedSlot?->title ?? 'Standart' }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-muted">Teslimat Bölgesi:</span>
                            <span class="font-bold text-ink">{{ $selectedRegion?->name ?? 'Aksaray Merkez' }}</span>
                        </div>
                        @if($cardNote)
                            <div class="pt-1 border-t border-line/60">
                                <p class="text-muted">Kart Notu:</p>
                                <p class="font-semibold text-brand-900 italic mt-0.5">"{{ $cardNote }}"</p>
                                <p class="text-[11px] text-muted mt-0.5">Karttaki İsim: <strong>{{ $isAnonymous ? 'İsimsiz Gönderim (Gizli)' : ($senderName ?: 'Belirtilmedi') }}</strong></p>
                            </div>
                        @endif
                    </div>

                    {{-- Tutar Dökümü --}}
                    <div class="space-y-2 text-xs border-t border-line pt-3">
                        <div class="flex items-center justify-between">
                            <span class="text-muted">Çiçek(ler) Tutarı:</span>
                            <span class="font-bold text-ink">{{ number_format($subtotal, 2, ',', '.') }} ₺</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-muted">Teslimat Ücreti:</span>
                            <span class="font-bold text-ink">{{ $deliveryFee == 0 ? 'Ücretsiz' : number_format($deliveryFee, 2, ',', '.') . ' ₺' }}</span>
                        </div>
                        @if($slotFee > 0)
                            <div class="flex items-center justify-between">
                                <span class="text-muted">Saat Dilimi Ek Ücreti:</span>
                                <span class="font-bold text-ink">+{{ number_format($slotFee, 2, ',', '.') }} ₺</span>
                            </div>
                        @endif
                        <div class="pt-3 border-t border-line flex items-baseline justify-between text-base">
                            <span class="font-bold text-brand-900">Toplam Ödenecek:</span>
                            <span class="text-2xl font-extrabold text-brand-900">
                                {{ number_format($total, 2, ',', '.') }} <span class="text-xs font-semibold">₺</span>
                            </span>
                        </div>
                    </div>

                    {{-- Yasal Onaylar (KVKK & 6502 Canlı Çiçek Cayma İstisnası) --}}
                    <div class="space-y-2 pt-2 border-t border-line">
                        <label class="flex items-start gap-2.5 cursor-pointer">
                            <input
                                type="checkbox"
                                name="terms_accepted"
                                value="1"
                                required
                                class="mt-0.5 rounded border-line text-brand-600 focus:ring-brand-600 cursor-pointer"
                            >
                            <span class="text-[11px] text-ink/80 leading-snug">
                                <a href="{{ route('legal.pre_information') }}" target="_blank" class="underline hover:text-brand-700 font-semibold">Ön Bilgilendirme Formu</a>'nu ve
                                <a href="{{ route('legal.distance_sales') }}" target="_blank" class="underline hover:text-brand-700 font-semibold">Mesafeli Satış Sözleşmesi</a>'ni okudum, kabul ediyorum.
                            </span>
                        </label>

                        <label class="flex items-start gap-2.5 cursor-pointer">
                            <input
                                type="checkbox"
                                name="flower_freshness_accepted"
                                value="1"
                                required
                                class="mt-0.5 rounded border-line text-brand-600 focus:ring-brand-600 cursor-pointer"
                            >
                            <span class="text-[11px] text-ink/80 leading-snug">
                                6502 sayılı Kanun m.15/ç uyarınca canlı kesme çiçeklerin <strong>çabuk bozulabilen ürün</strong> kapsamında olduğunu ve keyfi cayma hakkı bulunmadığını onaylıyorum.
                            </span>
                        </label>
                    </div>

                    {{-- Siparişi Onayla Butonu --}}
                    <button
                        type="submit"
                        class="w-full h-14 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white font-extrabold text-sm shadow-md hover:shadow-lg transition flex items-center justify-center gap-2 cursor-pointer uppercase tracking-wider"
                    >
                        <span>Siparişi Onayla &amp; Bitir</span>
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
                    </button>

                    <div class="space-y-1.5 text-[11px] text-muted text-center pt-1">
                        <p>Siparişiniz atölyemize düştüğünde hazırlanmaya başlayacaktır.</p>
                        <p class="font-semibold text-leaf-500">Kuryeye verilmeden önce WhatsApp fotoğraf onayı alınır.</p>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
