@extends('layouts.storefront')

@section('title', 'Kendi Buketini Tasarla — Deste Çiçekçilik Aksaray')
@section('description', 'Aksaray atölyemizde hayalinizdeki buketi adım adım kendiniz tasarlayın. Çiçek dalı, ambalaj kağıdı ve kurdele rengini dilediğiniz gibi seçin.')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
        {{-- Ekmek Kırıntısı --}}
        <nav class="flex items-center gap-2 text-xs text-muted mb-6">
            <a href="{{ route('home') }}" class="hover:text-ink transition">Ana Sayfa</a>
            <span>/</span>
            <span class="text-ink font-semibold">Kendi Buketini Tasarla</span>
        </nav>

        {{-- Başlık --}}
        <div class="mb-8 space-y-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-brand-50 text-brand-800 border border-brand-200">
                <span>✂️</span>
                <span>Atölye Mezat Çiçekçiliği</span>
            </span>
            <h1 class="text-2xl sm:text-4xl font-extrabold text-brand-900 tracking-tight">
                Kendi Buketini Tasarla
            </h1>
            <p class="text-xs sm:text-sm text-muted max-w-2xl leading-relaxed">
                Standart buketlerin ötesine geçin! Çiçek cinsinden dal sayısına, ambalaj kağıdından kurdele rengine kadar her detayı zevkinize göre seçin, usta eller sizin için taptaze hazırlasın.
            </p>
        </div>

        {{-- Alpine.js Canlı Buket Tasarımcısı --}}
        <form
            method="POST"
            action="{{ route('custom_bouquet.store') }}"
            x-data="customBouquetBuilder()"
            class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start"
        >
            @csrf

            {{-- SOL KOLON: ADIM ADIM SEÇİMLER (8 Kolon) --}}
            <div class="lg:col-span-8 space-y-8">

                {{-- ADIM 1: ANA ÇİÇEK SEÇİMİ --}}
                <div class="bg-white rounded-2xl border border-line p-5 sm:p-6 space-y-4 shadow-xs">
                    <div class="flex items-center gap-3 border-b border-line pb-3">
                        <span class="w-7 h-7 rounded-full bg-brand-600 text-white text-xs font-bold flex items-center justify-center">1</span>
                        <div>
                            <h2 class="text-sm font-bold text-brand-900">Ana Çiçek Türünü Seçin</h2>
                            <p class="text-xs text-muted">Buketinizin ana gövdesini oluşturacak taze çiçek cinsi</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($flowers as $key => $flower)
                            <label
                                class="p-4 rounded-xl border-2 transition cursor-pointer flex items-start gap-3"
                                :class="flowerType === '{{ $key }}' ? 'border-brand-600 bg-brand-50/50 shadow-sm' : 'border-line hover:border-brand-300 bg-white'"
                            >
                                <input
                                    type="radio"
                                    name="flower_type"
                                    value="{{ $key }}"
                                    x-model="flowerType"
                                    class="mt-1 text-brand-600 focus:ring-brand-600"
                                >
                                <div class="min-w-0 flex-1 space-y-1">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-bold text-ink flex items-center gap-1.5">
                                            <span>{{ $flower['icon'] }}</span>
                                            <span>{{ $flower['name'] }}</span>
                                        </span>
                                        <span class="text-xs font-bold text-brand-800">
                                            {{ number_format($flower['stem_price'], 0) }} ₺ <span class="text-[10px] text-muted font-normal">/dal</span>
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-muted leading-relaxed">
                                        {{ $flower['description'] }}
                                    </p>
                                </div>
                            </label>
                        @endforeach
                    </div>

                    {{-- Dal Sayısı Seçici --}}
                    <div class="pt-4 border-t border-line space-y-3">
                        <div class="flex items-center justify-between">
                            <label for="stem_count" class="text-xs font-bold text-ink">Dal / Adet Sayısı:</label>
                            <span class="text-sm font-extrabold text-brand-800">
                                <span x-text="stemCount"></span> Dal
                            </span>
                        </div>

                        {{-- Hızlı Dal Butonları --}}
                        <div class="flex flex-wrap gap-2">
                            <template x-for="count in [11, 21, 33, 51, 101]" :key="count">
                                <button
                                    type="button"
                                    @click="stemCount = count"
                                    class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition border"
                                    :class="stemCount === count ? 'bg-brand-600 text-white border-brand-600' : 'bg-surface hover:bg-brand-50 text-ink border-line'"
                                >
                                    <span x-text="count + ' Dal'"></span>
                                </button>
                            </template>
                        </div>

                        <div class="flex items-center gap-4">
                            <input
                                type="range"
                                min="7"
                                max="101"
                                step="2"
                                x-model.number="stemCount"
                                class="flex-1 accent-brand-600 cursor-pointer"
                            >
                            <input
                                type="number"
                                id="stem_count"
                                name="stem_count"
                                min="7"
                                max="101"
                                x-model.number="stemCount"
                                class="w-18 h-9 px-2 text-center rounded-lg border border-line text-xs font-bold text-brand-900 focus:border-brand-600 focus:ring-brand-600"
                            >
                        </div>
                    </div>
                </div>

                {{-- ADIM 2: YEŞİLLİK VE DOLGU --}}
                <div class="bg-white rounded-2xl border border-line p-5 sm:p-6 space-y-4 shadow-xs">
                    <div class="flex items-center gap-3 border-b border-line pb-3">
                        <span class="w-7 h-7 rounded-full bg-brand-600 text-white text-xs font-bold flex items-center justify-center">2</span>
                        <div>
                            <h2 class="text-sm font-bold text-brand-900">Yeşillik &amp; Dolgu Seçimi</h2>
                            <p class="text-xs text-muted">Çiçeklerin arasına hacim ve doğal zarafet katan dokular</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($greeneries as $key => $green)
                            <label
                                class="p-3.5 rounded-xl border-2 transition cursor-pointer flex items-center justify-between"
                                :class="greenery === '{{ $key }}' ? 'border-brand-600 bg-brand-50/50 shadow-sm' : 'border-line hover:border-brand-300 bg-white'"
                            >
                                <div class="flex items-center gap-2.5">
                                    <input
                                        type="radio"
                                        name="greenery"
                                        value="{{ $key }}"
                                        x-model="greenery"
                                        class="text-brand-600 focus:ring-brand-600"
                                    >
                                    <span class="text-xs font-bold text-ink flex items-center gap-1.5">
                                        <span>{{ $green['icon'] }}</span>
                                        <span>{{ $green['name'] }}</span>
                                    </span>
                                </div>
                                <span class="text-xs font-semibold text-muted">
                                    {{ $green['price'] > 0 ? '+' . number_format($green['price'], 0) . ' ₺' : 'Ücretsiz' }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- ADIM 3: AMBALAJ KAĞIDI RENGİ --}}
                <div class="bg-white rounded-2xl border border-line p-5 sm:p-6 space-y-4 shadow-xs">
                    <div class="flex items-center gap-3 border-b border-line pb-3">
                        <span class="w-7 h-7 rounded-full bg-brand-600 text-white text-xs font-bold flex items-center justify-center">3</span>
                        <div>
                            <h2 class="text-sm font-bold text-brand-900">Buket Ambalaj Kağıdı</h2>
                            <p class="text-xs text-muted">Buketinizin tarzını ve sunumunu belirleyen özel ambalaj</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        @foreach($wrappings as $key => $wrap)
                            <label
                                class="p-3.5 rounded-xl border-2 transition cursor-pointer flex items-center gap-2.5"
                                :class="wrapping === '{{ $key }}' ? 'border-brand-600 bg-brand-50/50 shadow-sm' : 'border-line hover:border-brand-300 bg-white'"
                            >
                                <input
                                    type="radio"
                                    name="wrapping"
                                    value="{{ $key }}"
                                    x-model="wrapping"
                                    class="text-brand-600 focus:ring-brand-600"
                                >
                                <span class="w-4 h-4 rounded-full border border-line/50 shrink-0" style="background-color: {{ $wrap['color'] }}"></span>
                                <div class="min-w-0 flex-1">
                                    <span class="text-xs font-semibold text-ink block truncate">{{ $wrap['name'] }}</span>
                                    @if($wrap['price'] > 0)
                                        <span class="text-[10px] text-brand-800 font-bold">+{{ number_format($wrap['price'], 0) }} ₺</span>
                                    @endif
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- ADIM 4: KURDELE RENGİ --}}
                <div class="bg-white rounded-2xl border border-line p-5 sm:p-6 space-y-4 shadow-xs">
                    <div class="flex items-center gap-3 border-b border-line pb-3">
                        <span class="w-7 h-7 rounded-full bg-brand-600 text-white text-xs font-bold flex items-center justify-center">4</span>
                        <div>
                            <h2 class="text-sm font-bold text-brand-900">Kurdele Rengi</h2>
                            <p class="text-xs text-muted">Buket sapına zarif fiyonkla bağlanan saten kurdele</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($ribbons as $key => $rib)
                            <label
                                class="p-3 rounded-xl border-2 transition cursor-pointer flex items-center justify-between"
                                :class="ribbon === '{{ $key }}' ? 'border-brand-600 bg-brand-50/50 shadow-sm' : 'border-line hover:border-brand-300 bg-white'"
                            >
                                <div class="flex items-center gap-2.5">
                                    <input
                                        type="radio"
                                        name="ribbon"
                                        value="{{ $key }}"
                                        x-model="ribbon"
                                        class="text-brand-600 focus:ring-brand-600"
                                    >
                                    <span class="text-xs font-semibold text-ink">{{ $rib['name'] }}</span>
                                </div>
                                <span class="text-xs text-muted font-medium">
                                    {{ $rib['price'] > 0 ? '+' . number_format($rib['price'], 0) . ' ₺' : 'Ücretsiz' }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

            </div>

            {{-- SAĞ KOLON: CANLI FİYAT VE SEPETE EKLEME KARTI (Sticky, 4 Kolon) --}}
            <div class="lg:col-span-4 sticky top-24 space-y-5">
                <div class="bg-white rounded-2xl border border-line p-5 sm:p-6 shadow-sm space-y-5">
                    <h3 class="text-sm font-bold text-brand-900 border-b border-line pb-3 flex items-center justify-between">
                        <span>Tasarım Özeti</span>
                        <span class="text-xs font-semibold text-brand-700">Canlı Hesap</span>
                    </h3>

                    <div class="space-y-2.5 text-xs">
                        <div class="flex justify-between items-center text-muted">
                            <span>Çiçek:</span>
                            <span class="font-bold text-ink" x-text="flowerName"></span>
                        </div>
                        <div class="flex justify-between items-center text-muted">
                            <span>Dal Adedi:</span>
                            <span class="font-bold text-ink" x-text="stemCount + ' Dal'"></span>
                        </div>
                        <div class="flex justify-between items-center text-muted">
                            <span>Çiçek Tutarı:</span>
                            <span class="font-semibold text-ink" x-text="formatMoney(stemCount * stemPrice)"></span>
                        </div>
                        <div class="flex justify-between items-center text-muted">
                            <span>Yeşillik &amp; Dolgu:</span>
                            <span class="font-semibold text-ink" x-text="greeneryPrice > 0 ? formatMoney(greeneryPrice) : 'Ücretsiz'"></span>
                        </div>
                        <div class="flex justify-between items-center text-muted">
                            <span>Ambalaj:</span>
                            <span class="font-semibold text-ink" x-text="wrappingPrice > 0 ? formatMoney(wrappingPrice) : 'Dahil'"></span>
                        </div>
                        <div class="flex justify-between items-center text-muted">
                            <span>Kurdele:</span>
                            <span class="font-semibold text-ink" x-text="ribbonPrice > 0 ? formatMoney(ribbonPrice) : 'Dahil'"></span>
                        </div>

                        <div class="pt-3 border-t border-line flex justify-between items-baseline">
                            <span class="text-xs font-bold text-ink">Toplam Tutar:</span>
                            <span class="text-xl font-extrabold text-brand-800" x-text="formatMoney(calculateTotal())"></span>
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="w-full h-13 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white font-extrabold text-sm shadow-md hover:shadow-lg transition flex items-center justify-center gap-2 cursor-pointer"
                    >
                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                        <span>Özel Buketi Sepete Ekle</span>
                    </button>

                    <div class="pt-3 border-t border-line space-y-2 text-[11px] text-muted">
                        <div class="flex items-center gap-2">
                            <span class="text-emerald-600 font-bold">✓</span>
                            <span>Aksaray içi aynı gün taze teslimat</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-emerald-600 font-bold">✓</span>
                            <span>Hazırlanınca WhatsApp fotoğraf onayı</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-emerald-600 font-bold">✓</span>
                            <span>Ücretsiz duygusal buket kart notu</span>
                        </div>
                    </div>
                </div>
            </div>

        </form>
    </div>

    {{-- Alpine.js Reaktif Fiyat Hesaplayıcı --}}
    <script>
        function customBouquetBuilder() {
            const flowersData = @json($flowers);
            const greeneriesData = @json($greeneries);
            const wrappingsData = @json($wrappings);
            const ribbonsData = @json($ribbons);

            return {
                flowerType: 'kirmizi_gul',
                stemCount: 25,
                greenery: 'okaliptus',
                wrapping: 'mat_siyah',
                ribbon: 'bordo_saten',

                get flowerName() {
                    return flowersData[this.flowerType]?.name || '';
                },
                get stemPrice() {
                    return flowersData[this.flowerType]?.stem_price || 0;
                },
                get greeneryPrice() {
                    return greeneriesData[this.greenery]?.price || 0;
                },
                get wrappingPrice() {
                    return wrappingsData[this.wrapping]?.price || 0;
                },
                get ribbonPrice() {
                    return ribbonsData[this.ribbon]?.price || 0;
                },

                calculateTotal() {
                    const flowerTotal = this.stemCount * this.stemPrice;
                    return flowerTotal + this.greeneryPrice + this.wrappingPrice + this.ribbonPrice;
                },

                formatMoney(amount) {
                    return new Intl.NumberFormat('tr-TR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(amount) + ' ₺';
                }
            };
        }
    </script>
@endsection
