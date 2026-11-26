@extends('layouts.storefront')

@section('title', 'Kendi Buketini Tasarla — Deste Çiçekçilik Aksaray')
@section('description', 'Aksaray atölyemizde hayalinizdeki buketi adım adım kendiniz tasarlayın. İstediğiniz adetlerde taze çiçek, yeşillik, ambalaj kağıdı ve kurdele rengini görsel olarak seçin.')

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
                Standart buketlerin ötesine geçin! 5 kırmızı gül, 3 kokulu lilyum veya papatya... Dilediğiniz çiçeklerden dilediğiniz adetlerde ekleyin; ambalaj ve kurdelesini seçin, Aksaray atölyemizde taptaze hazırlansın.
            </p>
        </div>

        {{-- Alpine.js Çoklu Çiçek ve Malzeme Buket Tasarımcısı --}}
        <form
            method="POST"
            action="{{ route('custom_bouquet.store') }}"
            x-data="customBouquetBuilder()"
            class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start"
        >
            @csrf

            {{-- Geriye Dönük Uyumluluk Gizli Girdileri --}}
            <input type="hidden" name="flower_type" :value="primaryFlowerKey">
            <input type="hidden" name="stem_count" :value="totalStems > 0 ? totalStems : 7">

            {{-- SOL KOLON: ADIM ADIM SEÇİMLER (8 Kolon) --}}
            <div class="lg:col-span-8 space-y-8">

                {{-- ADIM 1: ÇİÇEKLER VE DAL ADETLERİ --}}
                <div class="bg-white rounded-2xl border border-line p-5 sm:p-6 space-y-5 shadow-xs">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-line pb-4">
                        <div class="flex items-center gap-3">
                            <span class="w-7 h-7 rounded-full bg-brand-600 text-white text-xs font-bold flex items-center justify-center shrink-0">1</span>
                            <div>
                                <h2 class="text-sm font-bold text-brand-900">Çiçeklerinizi &amp; Dal Adetlerini Belirleyin</h2>
                                <p class="text-xs text-muted">Buketinizde yer almasını istediğiniz çiçekleri ve dal sayılarını serbestçe seçin</p>
                            </div>
                        </div>

                        {{-- Toplam Dal Sayacı Rozeti --}}
                        <div class="flex items-center gap-2 self-start sm:self-auto px-3.5 py-1.5 rounded-xl border transition"
                             :class="totalStems >= minStems ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-amber-50 border-amber-200 text-amber-800'">
                            <span class="w-2 h-2 rounded-full" :class="totalStems >= minStems ? 'bg-emerald-500' : 'bg-amber-500 animate-pulse'"></span>
                            <span class="text-xs font-extrabold" x-text="'Seçilen: ' + totalStems + ' Dal'"></span>
                            <span class="text-[10px] text-muted font-normal" x-text="'(Min. ' + minStems + ' dal)'"></span>
                        </div>
                    </div>

                    {{-- Çiçek Kartları Listesi --}}
                    <div class="space-y-3.5">
                        @forelse($flowers as $key => $flower)
                            <div
                                class="p-3.5 sm:p-4 rounded-2xl border-2 transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-4"
                                :class="(flowerCounts['{{ $key }}'] || 0) > 0 ? 'border-brand-600 bg-brand-50/20 shadow-xs ring-1 ring-brand-600/20' : 'border-line hover:border-brand-200 bg-white'"
                            >
                                {{-- Çiçek Fotoğrafı ve Bilgisi --}}
                                <div class="flex items-center gap-3.5 min-w-0 flex-1">
                                    <div class="relative w-16 h-16 sm:w-18 sm:h-18 rounded-xl overflow-hidden shrink-0 border border-line bg-surface">
                                        <img
                                            src="{{ $flower['image_url'] }}"
                                            alt="{{ $flower['name'] }}"
                                            class="w-full h-full object-cover"
                                            loading="lazy"
                                        >
                                        {{-- Seçildi Rozeti --}}
                                        <div
                                            x-show="(flowerCounts['{{ $key }}'] || 0) > 0"
                                            x-cloak
                                            class="absolute top-1 right-1 w-5 h-5 rounded-full bg-brand-600 text-white flex items-center justify-center shadow-xs"
                                        >
                                            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                        </div>
                                    </div>

                                    <div class="min-w-0 flex-1 space-y-1">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <h3 class="text-xs sm:text-sm font-bold text-ink">
                                                {{ $flower['name'] }}
                                            </h3>
                                            <span class="text-xs font-extrabold text-brand-800 bg-brand-50 px-2 py-0.5 rounded-md border border-brand-100">
                                                {{ number_format($flower['stem_price'], 0) }} ₺ <span class="text-[10px] text-muted font-normal">/dal</span>
                                            </span>
                                        </div>
                                        <p class="text-[11px] text-muted leading-relaxed line-clamp-1 sm:line-clamp-2">
                                            {{ $flower['description'] }}
                                        </p>
                                        <template x-if="(flowerCounts['{{ $key }}'] || 0) > 0">
                                            <p class="text-[11px] font-bold text-brand-700">
                                                Alt Toplam: <span x-text="formatMoney((flowerCounts['{{ $key }}'] || 0) * {{ $flower['stem_price'] }})"></span>
                                            </p>
                                        </template>
                                    </div>
                                </div>

                                {{-- Dal Adet Butonları & Stepper --}}
                                <div class="flex items-center gap-2 self-end sm:self-center shrink-0">
                                    {{-- Gizli Input (Form Post için) --}}
                                    <input
                                        type="hidden"
                                        name="flower_counts[{{ $key }}]"
                                        :value="flowerCounts['{{ $key }}'] || 0"
                                    >

                                    {{-- Eksi Butonu --}}
                                    <button
                                        type="button"
                                        @click="decrement('{{ $key }}')"
                                        :disabled="(flowerCounts['{{ $key }}'] || 0) <= 0"
                                        class="w-8 h-8 rounded-lg border border-line bg-surface hover:bg-white text-ink font-bold flex items-center justify-center transition disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
                                    >
                                        -
                                    </button>

                                    {{-- Dal Sayısı Girişi --}}
                                    <input
                                        type="number"
                                        min="0"
                                        max="101"
                                        :value="flowerCounts['{{ $key }}'] || 0"
                                        @input="setCount('{{ $key }}', $event.target.value)"
                                        class="w-14 h-8 text-center rounded-lg border border-line text-xs font-bold text-brand-900 focus:border-brand-600 focus:ring-brand-600 bg-white"
                                    >

                                    {{-- Artı Butonu --}}
                                    <button
                                        type="button"
                                        @click="increment('{{ $key }}')"
                                        class="w-8 h-8 rounded-lg border border-line bg-surface hover:bg-white text-ink font-bold flex items-center justify-center transition cursor-pointer"
                                    >
                                        +
                                    </button>

                                    {{-- Hızlı Ekleme Butonları --}}
                                    <div class="hidden sm:flex items-center gap-1 ml-1">
                                        <button
                                            type="button"
                                            @click="increment('{{ $key }}', 5)"
                                            class="px-2 py-1 rounded-md bg-surface hover:bg-brand-50 border border-line text-[10px] font-bold text-muted hover:text-brand-800 transition cursor-pointer"
                                        >
                                            +5
                                        </button>
                                        <button
                                            type="button"
                                            @click="increment('{{ $key }}', 10)"
                                            class="px-2 py-1 rounded-md bg-surface hover:bg-brand-50 border border-line text-[10px] font-bold text-muted hover:text-brand-800 transition cursor-pointer"
                                        >
                                            +10
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-10 px-4 rounded-2xl border border-dashed border-line bg-surface/50 space-y-3">
                                <span class="w-12 h-12 rounded-2xl bg-brand-50 text-brand-700 flex items-center justify-center text-xl mx-auto">✂️</span>
                                <h3 class="text-sm font-bold text-ink">Günlük Mezat Çiçek Stoğu Güncelleniyor</h3>
                                <p class="text-xs text-muted max-w-md mx-auto">
                                    Atölyemizde taze mezat çiçeklerimiz hazırlandıkça dal stokları buraya eklenecektir. Özel bir aranjman veya tasarım için hemen WhatsApp üzerinden Yunus Usta'ya danışabilirsiniz.
                                </p>
                                <a
                                    href="https://wa.me/{{ preg_replace('/\D/', '', $siteSettings['whatsapp_number'] ?? '905412158412') }}?text={{ urlencode('Merhaba Yunus Usta, özel buket tasarımı hakkında bilgi almak istiyorum.') }}"
                                    target="_blank"
                                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-leaf-500 hover:bg-leaf-600 text-brand-950 font-bold text-xs transition shadow-xs"
                                >
                                    <span>WhatsApp'tan Ustaya Danış</span>
                                </a>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- ADIM 2: YEŞİLLİK VE DOLGU --}}
                <div class="bg-white rounded-2xl border border-line p-5 sm:p-6 space-y-4 shadow-xs">
                    <div class="flex items-center gap-3 border-b border-line pb-3">
                        <span class="w-7 h-7 rounded-full bg-brand-600 text-white text-xs font-bold flex items-center justify-center shrink-0">2</span>
                        <div>
                            <h2 class="text-sm font-bold text-brand-900">Yeşillik &amp; Dolgu Seçimi</h2>
                            <p class="text-xs text-muted">Çiçeklerin arasına hacim ve doğal hava katan botanik dokular</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($greeneries as $key => $green)
                            <label
                                class="relative p-3 rounded-2xl border-2 transition-all cursor-pointer flex items-center gap-3 group select-none"
                                :class="greenery === '{{ $key }}' ? 'border-brand-600 bg-brand-50/30 shadow-xs ring-1 ring-brand-600/30' : 'border-line hover:border-brand-300 bg-white'"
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
                                        class="w-full h-full object-cover"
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
                                :class="wrapping === '{{ $key }}' ? 'border-brand-600 bg-brand-50/30 shadow-xs ring-1 ring-brand-600/30' : 'border-line hover:border-brand-300 bg-white'"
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
                                        class="w-full h-full object-cover"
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

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                        @foreach($ribbons as $key => $rib)
                            <label
                                class="relative p-3 rounded-2xl border-2 transition-all cursor-pointer flex items-center gap-3 group select-none"
                                :class="ribbon === '{{ $key }}' ? 'border-brand-600 bg-brand-50/30 shadow-xs ring-1 ring-brand-600/30' : 'border-line hover:border-brand-300 bg-white'"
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
                                        class="w-full h-full object-cover"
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

            {{-- SAĞ KOLON: SEÇİLEN MALZEMELER LİSTESİ VE SİPARİŞ ÖZETİ (Sticky, 4 Kolon) --}}
            <div class="lg:col-span-4 sticky top-24 space-y-5">
                <div class="bg-white rounded-2xl border border-line p-5 sm:p-6 shadow-sm space-y-5">

                    <h3 class="text-sm font-bold text-brand-900 border-b border-line pb-3 flex items-center justify-between">
                        <span>Buketinizin Parçaları</span>
                        <span class="text-xs font-bold text-brand-700" x-text="totalStems + ' Dal Çiçek'"></span>
                    </h3>

                    {{-- Seçilen Çiçeklerin ve Malzemelerin Görselli Listesi --}}
                    <div class="space-y-3 max-h-96 overflow-y-auto pr-1">

                        {{-- Çiçekler --}}
                        <div class="space-y-2">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-muted block">Çiçek Karışımı</span>
                            <template x-for="item in selectedFlowersList" :key="item.key">
                                <div class="flex items-center justify-between gap-2.5 p-2 rounded-xl bg-surface/70 border border-line/60">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <img :src="item.imageUrl" :alt="item.name" class="w-10 h-10 rounded-lg object-cover border border-line shrink-0">
                                        <div class="min-w-0">
                                            <p class="text-xs font-bold text-ink truncate" x-text="item.name"></p>
                                            <p class="text-[11px] text-muted" x-text="item.count + ' Dal × ' + item.stemPrice + ' ₺'"></p>
                                        </div>
                                    </div>
                                    <span class="text-xs font-extrabold text-brand-900 whitespace-nowrap" x-text="formatMoney(item.subtotal)"></span>
                                </div>
                            </template>

                            <template x-if="selectedFlowersList.length === 0">
                                <div class="p-3 text-center rounded-xl bg-amber-50 text-amber-800 text-xs border border-amber-200" x-text="'Henüz çiçek seçmediniz. Lütfen en az ' + minStems + ' dal ekleyiniz.'">
                                </div>
                            </template>
                        </div>

                        {{-- Ambalaj, Yeşillik ve Kurdele --}}
                        <div class="space-y-2 pt-2 border-t border-line/60">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-muted block">Buket Sunumu</span>

                            {{-- Yeşillik --}}
                            <template x-if="selectedGreenery">
                                <div class="flex items-center justify-between gap-2.5 p-2 rounded-xl bg-surface/70 border border-line/60">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <img :src="selectedGreenery.image_url" :alt="selectedGreenery.name" class="w-10 h-10 rounded-lg object-cover border border-line shrink-0">
                                        <div class="min-w-0">
                                            <p class="text-xs font-bold text-ink truncate" x-text="selectedGreenery.name"></p>
                                            <p class="text-[11px] text-muted">Yeşillik &amp; Dolgu</p>
                                        </div>
                                    </div>
                                    <span class="text-xs font-semibold text-muted whitespace-nowrap" x-text="selectedGreenery.price > 0 ? formatMoney(selectedGreenery.price) : 'Dahil'"></span>
                                </div>
                            </template>

                            {{-- Ambalaj Kağıdı --}}
                            <template x-if="selectedWrapping">
                                <div class="flex items-center justify-between gap-2.5 p-2 rounded-xl bg-surface/70 border border-line/60">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <img :src="selectedWrapping.image_url" :alt="selectedWrapping.name" class="w-10 h-10 rounded-lg object-cover border border-line shrink-0">
                                        <div class="min-w-0">
                                            <p class="text-xs font-bold text-ink truncate" x-text="selectedWrapping.name"></p>
                                            <p class="text-[11px] text-muted">Ambalaj Kağıdı</p>
                                        </div>
                                    </div>
                                    <span class="text-xs font-semibold text-muted whitespace-nowrap" x-text="selectedWrapping.price > 0 ? formatMoney(selectedWrapping.price) : 'Dahil'"></span>
                                </div>
                            </template>

                            {{-- Kurdele --}}
                            <template x-if="selectedRibbon">
                                <div class="flex items-center justify-between gap-2.5 p-2 rounded-xl bg-surface/70 border border-line/60">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <img :src="selectedRibbon.image_url" :alt="selectedRibbon.name" class="w-10 h-10 rounded-lg object-cover border border-line shrink-0">
                                        <div class="min-w-0">
                                            <p class="text-xs font-bold text-ink truncate" x-text="selectedRibbon.name"></p>
                                            <p class="text-[11px] text-muted">Kurdele</p>
                                        </div>
                                    </div>
                                    <span class="text-xs font-semibold text-muted whitespace-nowrap" x-text="selectedRibbon.price > 0 ? formatMoney(selectedRibbon.price) : 'Dahil'"></span>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- Fiyat Hesap Özeti --}}
                    <div class="pt-3 border-t border-line space-y-2 text-xs">
                        <div class="flex justify-between items-center text-muted">
                            <span>Çiçekler Tutarı:</span>
                            <span class="font-semibold text-ink" x-text="formatMoney(flowersTotalPrice)"></span>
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

                    {{-- Sepete Ekle Butonu --}}
                    <button
                        type="submit"
                        :disabled="totalStems < minStems"
                        class="w-full h-13 rounded-2xl font-extrabold text-sm shadow-md transition flex items-center justify-center gap-2 cursor-pointer"
                        :class="totalStems >= minStems ? 'bg-brand-600 hover:bg-brand-700 text-white hover:shadow-lg' : 'bg-gray-200 text-gray-500 cursor-not-allowed'"
                    >
                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                        <span x-text="totalStems >= minStems ? 'Özel Buketi Sepete Ekle' : 'En Az ' + minStems + ' Dal Çiçek Seçiniz'"></span>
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

    {{-- Alpine.js Çoklu Çiçek ve Malzeme Hesaplayıcı --}}
    <script>
        function customBouquetBuilder() {
            const flowersData = @json($flowers);
            const greeneriesData = @json($greeneries);
            const wrappingsData = @json($wrappings);
            const ribbonsData = @json($ribbons);
            const minStems = {{ $minStems ?? 5 }};

            // Varsayılan olarak ilk çiçeğe minStems kadar dal ata
            const initialCounts = {};
            const flowerKeys = Object.keys(flowersData);
            flowerKeys.forEach((key, index) => {
                initialCounts[key] = (index === 0) ? minStems : 0;
            });

            return {
                minStems: minStems,
                flowerCounts: initialCounts,
                greenery: Object.keys(greeneriesData)[0] || 'okaliptus',
                wrapping: Object.keys(wrappingsData)[0] || 'mat_siyah',
                ribbon: ('beyaz_saten' in ribbonsData) ? 'beyaz_saten' : (Object.keys(ribbonsData)[0] || 'bordo_saten'),

                increment(key, delta = 1) {
                    const current = this.flowerCounts[key] || 0;
                    this.flowerCounts[key] = Math.max(0, Math.min(101, current + delta));
                },

                decrement(key, delta = 1) {
                    const current = this.flowerCounts[key] || 0;
                    this.flowerCounts[key] = Math.max(0, current - delta);
                },

                setCount(key, value) {
                    const num = parseInt(value, 10);
                    this.flowerCounts[key] = isNaN(num) ? 0 : Math.max(0, Math.min(101, num));
                },

                get totalStems() {
                    let sum = 0;
                    for (const key in this.flowerCounts) {
                        sum += (this.flowerCounts[key] || 0);
                    }
                    return sum;
                },

                get primaryFlowerKey() {
                    for (const key in this.flowerCounts) {
                        if ((this.flowerCounts[key] || 0) > 0) {
                            return key;
                        }
                    }
                    return flowerKeys[0] || 'kirmizi_gul';
                },

                get selectedFlowersList() {
                    const list = [];
                    for (const key in this.flowerCounts) {
                        const count = this.flowerCounts[key] || 0;
                        if (count > 0 && flowersData[key]) {
                            list.push({
                                key: key,
                                name: flowersData[key].name,
                                count: count,
                                stemPrice: flowersData[key].stem_price,
                                subtotal: count * flowersData[key].stem_price,
                                imageUrl: flowersData[key].image_url
                            });
                        }
                    }
                    return list;
                },

                get selectedGreenery() {
                    return greeneriesData[this.greenery] || null;
                },

                get selectedWrapping() {
                    return wrappingsData[this.wrapping] || null;
                },

                get selectedRibbon() {
                    return ribbonsData[this.ribbon] || null;
                },

                get flowersTotalPrice() {
                    let sum = 0;
                    for (const item of this.selectedFlowersList) {
                        sum += item.subtotal;
                    }
                    return sum;
                },

                get greeneryPrice() {
                    return this.selectedGreenery?.price || 0;
                },

                get wrappingPrice() {
                    return this.selectedWrapping?.price || 0;
                },

                get ribbonPrice() {
                    return this.selectedRibbon?.price || 0;
                },

                calculateTotal() {
                    return this.flowersTotalPrice + this.greeneryPrice + this.wrappingPrice + this.ribbonPrice;
                },

                formatMoney(amount) {
                    return new Intl.NumberFormat('tr-TR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(amount) + ' ₺';
                }
            };
        }
    </script>
@endsection
