@extends('layouts.storefront')

@section('title', 'Kendi Buketini Tasarla — Deste Çiçekçilik Aksaray')
@section('description', 'Aksaray atölyemizde hayalinizdeki buketi adım adım kendiniz tasarlayın. Taze çiçek dalı, ambalaj kağıdı ve kurdele rengini görsel olarak seçin.')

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
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m7.841 15.659 5.88-5.88a2.5 2.5 0 0 0-3.536-3.536l-5.88 5.88a2.5 2.5 0 0 0 3.536 3.536Zm2.828-6.364 3.536 3.536m3.535-6.364a2.5 2.5 0 1 1 3.536 3.536l-1.5 1.5-3.536-3.536 1.5-1.5Z"/></svg>
                <span>Atölye Mezat Çiçekçiliği</span>
            </span>
            <h1 class="text-2xl sm:text-4xl font-extrabold text-brand-900 tracking-tight">
                Kendi Buketini Tasarla
            </h1>
            <p class="text-xs sm:text-sm text-muted max-w-2xl leading-relaxed">
                Standart buketlerin ötesine geçin! Çiçek cinsinden dal sayısına, ambalaj kağıdından kurdele rengine kadar her detayı görsel kartlarla zevkinize göre seçin, Aksaray atölyemizde taptaze hazırlansın.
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
                <div class="bg-white rounded-2xl border border-line p-5 sm:p-6 space-y-5 shadow-xs">
                    <div class="flex items-center gap-3 border-b border-line pb-3">
                        <span class="w-7 h-7 rounded-full bg-brand-600 text-white text-xs font-bold flex items-center justify-center shrink-0">1</span>
                        <div>
                            <h2 class="text-sm font-bold text-brand-900">Ana Çiçek Türünü Seçin</h2>
                            <p class="text-xs text-muted">Buketinizin ana gövdesini oluşturacak taze mezat çiçeği</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        @foreach($flowers as $key => $flower)
                            <label
                                class="relative p-3.5 sm:p-4 rounded-2xl border-2 transition-all cursor-pointer flex items-center gap-3.5 group select-none"
                                :class="flowerType === '{{ $key }}' ? 'border-brand-600 bg-brand-50/40 shadow-sm ring-1 ring-brand-600/30' : 'border-line hover:border-brand-300 bg-white'"
                            >
                                <input
                                    type="radio"
                                    name="flower_type"
                                    value="{{ $key }}"
                                    x-model="flowerType"
                                    class="sr-only"
                                >
                                {{-- Çiçek Fotoğrafı --}}
                                <div class="relative w-16 h-16 sm:w-20 sm:h-20 rounded-xl overflow-hidden shrink-0 border border-line bg-surface">
                                    <img
                                        src="{{ $flower['image_url'] }}"
                                        alt="{{ $flower['name'] }}"
                                        class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                                        loading="lazy"
                                    >
                                    {{-- Seçili İşareti --}}
                                    <div
                                        x-show="flowerType === '{{ $key }}'"
                                        x-cloak
                                        class="absolute top-1 right-1 w-5 h-5 rounded-full bg-brand-600 text-white flex items-center justify-center shadow-xs"
                                    >
                                        <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                    </div>
                                </div>

                                {{-- Çiçek Bilgileri --}}
                                <div class="min-w-0 flex-1 space-y-1">
                                    <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-0.5">
                                        <h3 class="text-xs sm:text-sm font-bold text-ink group-hover:text-brand-900 transition">
                                            {{ $flower['name'] }}
                                        </h3>
                                        <span class="text-xs sm:text-sm font-extrabold text-brand-800 whitespace-nowrap">
                                            {{ number_format($flower['stem_price'], 0) }} ₺ <span class="text-[10px] text-muted font-normal">/dal</span>
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-muted leading-relaxed line-clamp-2">
                                        {{ $flower['description'] }}
                                    </p>
                                </div>
                            </label>
                        @endforeach
                    </div>

                    {{-- Dal Sayısı Seçici --}}
                    <div class="pt-4 border-t border-line space-y-3.5">
                        <div class="flex items-center justify-between">
                            <label for="stem_count" class="text-xs font-bold text-ink flex items-center gap-2">
                                <span>Dal / Adet Sayısı:</span>
                                <span class="text-[11px] font-normal text-muted">(Minimum 7 dal)</span>
                            </label>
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
                                    class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition border cursor-pointer"
                                    :class="stemCount === count ? 'bg-brand-600 text-white border-brand-600 shadow-xs' : 'bg-surface hover:bg-brand-50 text-ink border-line'"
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
                        <span class="w-7 h-7 rounded-full bg-brand-600 text-white text-xs font-bold flex items-center justify-center shrink-0">2</span>
                        <div>
                            <h2 class="text-sm font-bold text-brand-900">Yeşillik &amp; Dolgu Seçimi</h2>
                            <p class="text-xs text-muted">Çiçeklerin arasına hacim ve doğal zarafet katan botanik dokular</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($greeneries as $key => $green)
                            <label
                                class="relative p-3 rounded-2xl border-2 transition-all cursor-pointer flex items-center gap-3 group select-none"
                                :class="greenery === '{{ $key }}' ? 'border-brand-600 bg-brand-50/40 shadow-sm ring-1 ring-brand-600/30' : 'border-line hover:border-brand-300 bg-white'"
                            >
                                <input
                                    type="radio"
                                    name="greenery"
                                    value="{{ $key }}"
                                    x-model="greenery"
                                    class="sr-only"
                                >
                                {{-- Yeşillik Thumbnail --}}
                                <div class="relative w-12 h-12 rounded-xl overflow-hidden shrink-0 border border-line bg-surface">
                                    <img
                                        src="{{ $green['image_url'] }}"
                                        alt="{{ $green['name'] }}"
                                        class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                                        loading="lazy"
                                    >
                                    <div
                                        x-show="greenery === '{{ $key }}'"
                                        x-cloak
                                        class="absolute top-0.5 right-0.5 w-4 h-4 rounded-full bg-brand-600 text-white flex items-center justify-center shadow-xs"
                                    >
                                        <svg class="w-2.5 h-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                    </div>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-1">
                                        <span class="text-xs font-bold text-ink truncate">{{ $green['name'] }}</span>
                                        <span class="text-xs font-semibold {{ $green['price'] > 0 ? 'text-brand-800' : 'text-emerald-700' }} whitespace-nowrap">
                                            {{ $green['price'] > 0 ? '+' . number_format($green['price'], 0) . ' ₺' : 'Dahil' }}
                                        </span>
                                    </div>
                                    @if(!empty($green['description']))
                                        <p class="text-[11px] text-muted truncate mt-0.5">{{ $green['description'] }}</p>
                                    @endif
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- ADIM 3: AMBALAJ KAĞIDI --}}
                <div class="bg-white rounded-2xl border border-line p-5 sm:p-6 space-y-4 shadow-xs">
                    <div class="flex items-center gap-3 border-b border-line pb-3">
                        <span class="w-7 h-7 rounded-full bg-brand-600 text-white text-xs font-bold flex items-center justify-center shrink-0">3</span>
                        <div>
                            <h2 class="text-sm font-bold text-brand-900">Buket Ambalaj Kağıdı</h2>
                            <p class="text-xs text-muted">Buketinizin tarzını ve sunumunu belirleyen özel tasarım ambalaj</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                        @foreach($wrappings as $key => $wrap)
                            <label
                                class="relative p-3 rounded-2xl border-2 transition-all cursor-pointer flex items-center gap-3 group select-none"
                                :class="wrapping === '{{ $key }}' ? 'border-brand-600 bg-brand-50/40 shadow-sm ring-1 ring-brand-600/30' : 'border-line hover:border-brand-300 bg-white'"
                            >
                                <input
                                    type="radio"
                                    name="wrapping"
                                    value="{{ $key }}"
                                    x-model="wrapping"
                                    class="sr-only"
                                >
                                {{-- Ambalaj Doku Thumbnail --}}
                                <div class="relative w-12 h-12 rounded-xl overflow-hidden shrink-0 border border-line bg-surface">
                                    <img
                                        src="{{ $wrap['image_url'] }}"
                                        alt="{{ $wrap['name'] }}"
                                        class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                                        loading="lazy"
                                    >
                                    <div
                                        x-show="wrapping === '{{ $key }}'"
                                        x-cloak
                                        class="absolute top-0.5 right-0.5 w-4 h-4 rounded-full bg-brand-600 text-white flex items-center justify-center shadow-xs"
                                    >
                                        <svg class="w-2.5 h-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                    </div>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-1.5">
                                        @if(!empty($wrap['color']))
                                            <span class="w-3 h-3 rounded-full border border-line shrink-0" style="background-color: {{ $wrap['color'] }}"></span>
                                        @endif
                                        <span class="text-xs font-bold text-ink truncate">{{ $wrap['name'] }}</span>
                                    </div>
                                    <div class="text-[11px] font-semibold {{ $wrap['price'] > 0 ? 'text-brand-800' : 'text-muted' }} mt-0.5">
                                        {{ $wrap['price'] > 0 ? '+' . number_format($wrap['price'], 0) . ' ₺' : 'Ücretsiz' }}
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- ADIM 4: KURDELE RENGİ --}}
                <div class="bg-white rounded-2xl border border-line p-5 sm:p-6 space-y-4 shadow-xs">
                    <div class="flex items-center gap-3 border-b border-line pb-3">
                        <span class="w-7 h-7 rounded-full bg-brand-600 text-white text-xs font-bold flex items-center justify-center shrink-0">4</span>
                        <div>
                            <h2 class="text-sm font-bold text-brand-900">Kurdele Rengi</h2>
                            <p class="text-xs text-muted">Buket sapına zarif fiyonkla bağlanan saten veya ipek kurdele</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($ribbons as $key => $rib)
                            <label
                                class="relative p-3 rounded-2xl border-2 transition-all cursor-pointer flex items-center gap-3 group select-none"
                                :class="ribbon === '{{ $key }}' ? 'border-brand-600 bg-brand-50/40 shadow-sm ring-1 ring-brand-600/30' : 'border-line hover:border-brand-300 bg-white'"
                            >
                                <input
                                    type="radio"
                                    name="ribbon"
                                    value="{{ $key }}"
                                    x-model="ribbon"
                                    class="sr-only"
                                >
                                {{-- Kurdele Doku Thumbnail --}}
                                <div class="relative w-12 h-12 rounded-xl overflow-hidden shrink-0 border border-line bg-surface">
                                    <img
                                        src="{{ $rib['image_url'] }}"
                                        alt="{{ $rib['name'] }}"
                                        class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                                        loading="lazy"
                                    >
                                    <div
                                        x-show="ribbon === '{{ $key }}'"
                                        x-cloak
                                        class="absolute top-0.5 right-0.5 w-4 h-4 rounded-full bg-brand-600 text-white flex items-center justify-center shadow-xs"
                                    >
                                        <svg class="w-2.5 h-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                    </div>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-1">
                                        <span class="text-xs font-bold text-ink truncate">{{ $rib['name'] }}</span>
                                        <span class="text-xs font-semibold {{ $rib['price'] > 0 ? 'text-brand-800' : 'text-emerald-700' }} whitespace-nowrap">
                                            {{ $rib['price'] > 0 ? '+' . number_format($rib['price'], 0) . ' ₺' : 'Dahil' }}
                                        </span>
                                    </div>
                                    @if(!empty($rib['description']))
                                        <p class="text-[11px] text-muted truncate mt-0.5">{{ $rib['description'] }}</p>
                                    @endif
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

            </div>

            {{-- SAĞ KOLON: CANLI GÖRSEL ÖNİZLEME & FİYAT VE SEPETE EKLEME KARTI (Sticky, 4 Kolon) --}}
            <div class="lg:col-span-4 sticky top-24 space-y-5">
                <div class="bg-white rounded-2xl border border-line p-5 sm:p-6 shadow-sm space-y-5">

                    {{-- Canlı Buket Önizleme Görseli --}}
                    <div class="relative aspect-4/3 rounded-xl overflow-hidden border border-line bg-surface group">
                        <img
                            :src="flowerImage"
                            :alt="flowerName"
                            class="w-full h-full object-cover transition duration-300"
                        >
                        {{-- Dal Sayısı Rozeti --}}
                        <div class="absolute top-2.5 left-2.5 px-3 py-1 rounded-full text-xs font-extrabold bg-white/95 text-brand-900 shadow-sm border border-line backdrop-blur-xs flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span x-text="stemCount + ' Dal'"></span>
                        </div>

                        {{-- Seçili Kombinasyon Etiketi --}}
                        <div class="absolute bottom-2.5 inset-x-2.5 p-2 rounded-lg bg-black/60 text-white backdrop-blur-xs text-[11px] space-y-0.5">
                            <div class="font-bold truncate" x-text="flowerName"></div>
                            <div class="text-[10px] text-gray-200 truncate" x-text="wrappingName + ' • ' + ribbonName"></div>
                        </div>
                    </div>

                    <h3 class="text-sm font-bold text-brand-900 border-b border-line pb-3 flex items-center justify-between">
                        <span>Tasarım Özeti</span>
                        <span class="text-xs font-semibold text-brand-700">Canlı Hesap</span>
                    </h3>

                    <div class="space-y-2.5 text-xs">
                        <div class="flex justify-between items-center text-muted">
                            <span>Çiçek:</span>
                            <span class="font-bold text-ink truncate max-w-[180px]" x-text="flowerName"></span>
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
                            <span class="font-semibold text-ink" x-text="greeneryPrice > 0 ? formatMoney(greeneryPrice) : 'Dahil'"></span>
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

    {{-- Alpine.js Reaktif Fiyat ve Görsel Hesaplayıcı --}}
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
                get flowerImage() {
                    return flowersData[this.flowerType]?.image_url || '{{ asset('images/logo.png') }}';
                },
                get stemPrice() {
                    return flowersData[this.flowerType]?.stem_price || 0;
                },
                get greeneryName() {
                    return greeneriesData[this.greenery]?.name || '';
                },
                get greeneryPrice() {
                    return greeneriesData[this.greenery]?.price || 0;
                },
                get wrappingName() {
                    return wrappingsData[this.wrapping]?.name || '';
                },
                get wrappingPrice() {
                    return wrappingsData[this.wrapping]?.price || 0;
                },
                get ribbonName() {
                    return ribbonsData[this.ribbon]?.name || '';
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
