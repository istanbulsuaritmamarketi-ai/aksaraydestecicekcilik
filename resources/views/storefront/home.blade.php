@extends('layouts.storefront')

@section('title', !empty($siteSettings['meta_title']) ? $siteSettings['meta_title'] : (($siteSettings['site_name'] ?? 'Deste Çiçekçilik') . ' — Aksaray Aynı Gün Taze Çiçek Siparişi'))
@section('meta_description', !empty($siteSettings['meta_description']) ? $siteSettings['meta_description'] : (($siteSettings['city'] ?? 'Aksaray') . ' içi aynı gün teslimatlı gül buketleri, vazo çiçekleri, orkide ve butik aranjmanlar. ' . ($siteSettings['site_name'] ?? 'Deste Çiçekçilik') . ' güvencesiyle.'))

@push('schema')
    @php
        $storeName = $siteSettings['site_name'] ?? 'Deste Çiçekçilik';
        $floristSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Florist',
            'name' => $storeName,
            'url' => route('home'),
            'image' => asset('images/logo.png'),
            'telephone' => $siteSettings['phone'] ?? '+90 541 215 84 12',
            'email' => $siteSettings['email'] ?? 'info@destecicekcilik.com',
            'priceRange' => '₺₺',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $siteSettings['address'] ?? 'Merkez / Aksaray',
                'addressLocality' => $siteSettings['city'] ?? 'Aksaray',
                'addressCountry' => 'TR',
            ],
            'areaServed' => $siteSettings['city'] ?? 'Aksaray',
        ];
        if (!empty($siteSettings['shop_lat']) && !empty($siteSettings['shop_lng'])) {
            $floristSchema['geo'] = [
                '@type' => 'GeoCoordinates',
                'latitude' => (float) $siteSettings['shop_lat'],
                'longitude' => (float) $siteSettings['shop_lng'],
            ];
        }
        $sameAs = array_values(array_filter([
            $siteSettings['instagram_url'] ?? null,
            $siteSettings['facebook_url'] ?? null,
        ]));
        if (!empty($sameAs)) {
            $floristSchema['sameAs'] = $sameAs;
        }
        $googleReviews = collect($reviews ?? [])->filter->googledanAlindi();
        if ($googleReviews->isNotEmpty()) {
            $floristSchema['aggregateRating'] = [
                '@type' => 'AggregateRating',
                'ratingValue' => number_format((float) $googleReviews->avg('rating'), 1, '.', ''),
                'reviewCount' => $googleReviews->count(),
            ];
        }
        $websiteSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => $storeName,
            'url' => route('home'),
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => route('catalog.all') . '?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];
        $faqEntities = collect($homepage['faqs'] ?? [])->map(fn ($f) => [
            '@type' => 'Question',
            'name' => $f['q'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
        ])->values()->all();
    @endphp
    <x-schema-json :data="$floristSchema" />
    <x-schema-json :data="$websiteSchema" />
    @if(!empty($faqEntities))
        <x-schema-json :data="['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $faqEntities]" />
    @endif
@endpush

@section('content')
    @php
        $bento = $homepage['bento'];
        $mainBanner = $bento['main'];
        $sideTop = $bento['side_top'];
        $sideBottom = $bento['side_bottom'];
        $stripCards = $homepage['strip_cards'];
        $sections = $homepage['sections'];
        $faqs = $homepage['faqs'];
    @endphp

@satisacik
    {{-- 1. ASİMETRİK 3'LÜ BENTO HERO BANNER (istanbulcicekleri.com düzeni) --}}
    <section class="bg-white pt-4 sm:pt-6 pb-3">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-3.5 sm:gap-4">
                {{-- Sol Büyük Ana Banner (~%63) --}}
                <a
                    href="{{ $mainBanner['button_url'] ?: route('catalog.all') }}"
                    class="lg:col-span-8 group relative rounded-2xl overflow-hidden bg-brand-900 h-[270px] sm:h-[360px] lg:h-[436px] shadow-sm block"
                >
                    <img
                        src="{{ $mainBanner['image_url'] }}"
                        alt="{{ $mainBanner['title'] }}"
                        fetchpriority="high"
                        decoding="async"
                        class="w-full h-full object-cover object-center group-hover:scale-[1.03] transition-transform duration-500"
                    >
                    @if($mainBanner['show_overlay'])
                        <div class="absolute inset-0 bg-gradient-to-r {{ $mainBanner['theme_classes']['gradient'] }}"></div>
                        <div class="absolute inset-0 p-6 sm:p-10 flex flex-col justify-between max-w-xl">
                            <div class="space-y-3 my-auto">
                                @if(!empty($mainBanner['badge']))
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-extrabold tracking-wide shadow-xs {{ $mainBanner['theme_classes']['pill'] }}">
                                        {{ $mainBanner['badge'] }}
                                    </span>
                                @endif

                                <h1 class="text-2xl sm:text-4xl lg:text-[42px] font-extrabold text-white tracking-tight leading-[1.12] drop-shadow-xs">
                                    {!! nl2br(e($mainBanner['title'])) !!}
                                </h1>

                                @if(!empty($mainBanner['subtitle']))
                                    <p class="text-xs sm:text-sm text-white/90 leading-relaxed max-w-md line-clamp-2 sm:line-clamp-none">
                                        {{ $mainBanner['subtitle'] }}
                                    </p>
                                @endif

                                <div class="pt-1">
                                    <span class="inline-flex items-center gap-2 h-10 sm:h-11 px-5 rounded-xl text-xs sm:text-sm font-extrabold shadow-md transition {{ $mainBanner['theme_classes']['btn'] }}">
                                        <span>{{ $mainBanner['button_text'] ?: 'Çiçekleri İncele' }}</span>
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endif
                </a>

                {{-- Sağ Üst Üste 2 Promosyon Kartı (~%37) --}}
                <div class="lg:col-span-4 grid grid-cols-2 lg:grid-cols-1 gap-3.5 sm:gap-4">
                    @foreach([$sideTop, $sideBottom] as $sideCard)
                        <a
                            href="{{ $sideCard['url'] ?: route('catalog.all') }}"
                            class="group relative rounded-2xl overflow-hidden bg-brand-900 h-[155px] sm:h-[190px] lg:h-[210px] shadow-sm block"
                        >
                            <img
                                src="{{ $sideCard['image_url'] }}"
                                alt="{{ $sideCard['title'] }}"
                                decoding="async"
                                class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500"
                            >
                            @if($sideCard['show_overlay'])
                                <div class="absolute inset-0 bg-gradient-to-r {{ $sideCard['theme_classes']['side_gradient'] }}"></div>
                                <div class="absolute inset-0 p-4 sm:p-6 flex flex-col justify-center gap-1.5">
                                    @if(!empty($sideCard['badge']))
                                        <span class="self-start px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider {{ $sideCard['theme_classes']['pill'] }}">
                                            {{ $sideCard['badge'] }}
                                        </span>
                                    @endif
                                    <p class="text-base sm:text-xl font-extrabold text-white leading-tight drop-shadow-xs">
                                        {{ $sideCard['title'] }}
                                    </p>
                                    @if(!empty($sideCard['subtitle']))
                                        <p class="text-[11px] sm:text-xs text-white/90 line-clamp-2 max-w-[230px]">
                                            {{ $sideCard['subtitle'] }}
                                        </p>
                                    @endif
                                </div>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- 2. BENTO ALTI 3'LÜ YATAY KATEGORİ / FIRSAT ŞERİDİ --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 sm:gap-4 mt-3.5 sm:mt-4">
                @foreach($stripCards as $strip)
                    <a
                        href="{{ $strip['url'] }}"
                        class="group relative h-28 sm:h-36 rounded-2xl overflow-hidden bg-brand-900 shadow-2xs block"
                    >
                        <img
                            src="{{ $strip['image_url'] }}"
                            alt="{{ $strip['title'] }}"
                            loading="lazy"
                            decoding="async"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                        >
                        <div class="absolute inset-0 bg-gradient-to-r {{ $strip['theme_classes']['strip_gradient'] }}"></div>
                        <div class="absolute inset-0 p-4 sm:p-5 flex flex-col justify-center">
                            @if(!empty($strip['badge']))
                                <span class="text-[10px] font-bold uppercase tracking-wider text-white/80">{{ $strip['badge'] }}</span>
                            @endif
                            <p class="text-lg sm:text-xl font-extrabold text-white tracking-tight flex items-center gap-1.5">
                                <span>{{ $strip['title'] }}</span>
                                <svg class="w-4 h-4 opacity-80 group-hover:translate-x-1 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>
                            </p>
                            @if(!empty($strip['subtitle']))
                                <p class="text-[11px] text-white/85 line-clamp-1">{{ $strip['subtitle'] }}</p>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@else
    @php
        $katalogMainUrl = $mainBanner['button_url'] ?: route('catalog.all');
        if (preg_match('/kendi-buketini-tasarla|indirimli|sepet|siparis/i', (string) $katalogMainUrl)) {
            $katalogMainUrl = route('catalog.all');
        }
        $katalogMainBadge = \App\Support\Katalog::notr($mainBanner['badge'] ?? null);
        $katalogMainTitle = \App\Support\Katalog::notr($mainBanner['title'] ?? null, ($siteSettings['site_name'] ?? 'Deste Çiçekçilik') . ' Ürün Kataloğu');
        $katalogMainSubtitle = \App\Support\Katalog::notr($mainBanner['subtitle'] ?? null, 'Atölyemizde özenle hazırlanan taze çiçek buketleri, orkideler ve aranjmanlar.');
        $katalogMainBtn = \App\Support\Katalog::notr($mainBanner['button_text'] ?? null, 'Çiçekleri İncele');
        $katalogSideCats = $categories->take(2);
    @endphp
    <section class="bg-white pt-4 sm:pt-6 pb-3">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-3.5 sm:gap-4">
                <a
                    href="{{ $katalogMainUrl }}"
                    class="{{ $katalogSideCats->count() >= 2 ? 'lg:col-span-8' : 'lg:col-span-12' }} group relative rounded-2xl overflow-hidden bg-brand-900 h-[270px] sm:h-[360px] lg:h-[436px] shadow-sm block"
                >
                    <img
                        src="{{ $mainBanner['image_url'] }}"
                        alt="{{ $katalogMainTitle }}"
                        fetchpriority="high"
                        decoding="async"
                        class="w-full h-full object-cover object-center group-hover:scale-[1.03] transition-transform duration-500"
                    >
                    @if($mainBanner['show_overlay'])
                        <div class="absolute inset-0 bg-gradient-to-r {{ $mainBanner['theme_classes']['gradient'] }}"></div>
                        <div class="absolute inset-0 p-6 sm:p-10 flex flex-col justify-between max-w-xl">
                            <div class="space-y-3 my-auto">
                                @if(!empty($katalogMainBadge))
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-extrabold tracking-wide shadow-xs {{ $mainBanner['theme_classes']['pill'] }}">
                                        {{ $katalogMainBadge }}
                                    </span>
                                @endif

                                <h1 class="text-2xl sm:text-4xl lg:text-[42px] font-extrabold text-white tracking-tight leading-[1.12] drop-shadow-xs">
                                    {!! nl2br(e($katalogMainTitle)) !!}
                                </h1>

                                @if(!empty($katalogMainSubtitle))
                                    <p class="text-xs sm:text-sm text-white/90 leading-relaxed max-w-md line-clamp-2 sm:line-clamp-none">
                                        {{ $katalogMainSubtitle }}
                                    </p>
                                @endif

                                <div class="pt-1">
                                    <span class="inline-flex items-center gap-2 h-10 sm:h-11 px-5 rounded-xl text-xs sm:text-sm font-extrabold shadow-md transition {{ $mainBanner['theme_classes']['btn'] }}">
                                        <span>{{ $katalogMainBtn }}</span>
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endif
                </a>

                @if($katalogSideCats->count() >= 2)
                    <div class="lg:col-span-4 grid grid-cols-2 lg:grid-cols-1 gap-3.5 sm:gap-4">
                        @foreach($katalogSideCats as $sideCat)
                            <a
                                href="{{ route('catalog.category', $sideCat->slug) }}"
                                class="group relative rounded-2xl overflow-hidden bg-brand-900 h-[155px] sm:h-[190px] lg:h-[210px] shadow-sm block"
                            >
                                <img
                                    src="{{ $sideCat->vitrin_gorseli }}"
                                    alt="{{ $sideCat->name }}"
                                    decoding="async"
                                    class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500"
                                >
                                <div class="absolute inset-0 bg-gradient-to-r from-brand-900/85 via-brand-900/55 to-transparent"></div>
                                <div class="absolute inset-0 p-4 sm:p-6 flex flex-col justify-center gap-1.5">
                                    <p class="text-base sm:text-xl font-extrabold text-white leading-tight drop-shadow-xs">
                                        {{ $sideCat->name }}
                                    </p>
                                    <p class="text-[11px] sm:text-xs text-white/90 line-clamp-2 max-w-[230px]">
                                        {{ \App\Support\Katalog::notr($sideCat->description, 'Koleksiyonu inceleyin') }}
                                    </p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsatisacik

    {{-- 3. YUVARLAK HIZLI KATEGORİ İKON KARUSELİ --}}
    @if($sections['show_circle_categories'] && $categories->count() > 0)
        @php
            $pastelBgs = ['bg-emerald-50', 'bg-rose-50', 'bg-amber-50', 'bg-purple-50', 'bg-sky-50', 'bg-teal-50'];
        @endphp
        <section class="py-5 sm:py-7 bg-white border-b border-line" x-data="{
            kayar: false,
            olc() {
                const el = this.$refs.catTrack;
                this.kayar = el.scrollWidth > el.clientWidth + 4;
            },
            scrollCat(dir) {
                const el = this.$refs.catTrack;
                if (el) el.scrollBy({ left: dir * 320, behavior: 'smooth' });
            }
        }" x-init="$nextTick(() => olc())" @resize.window.debounce.200ms="olc()">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
                <div class="flex items-center gap-2">
                    <div
                        x-ref="catTrack"
                        class="flex-1 flex items-start justify-start lg:justify-between gap-4 sm:gap-5 overflow-x-auto scroll-smooth py-1 [&::-webkit-scrollbar]:hidden"
                        style="scrollbar-width: none;"
                    >
                        @foreach($categories as $cIdx => $cat)
                            @php $bgTint = $pastelBgs[$cIdx % count($pastelBgs)]; @endphp
                            <a
                                href="{{ route('catalog.category', $cat->slug) }}"
                                class="group shrink-0 w-20 sm:w-24 flex flex-col items-center text-center gap-2"
                            >
                                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full {{ $bgTint }} border border-line/80 group-hover:border-brand-600/50 p-1.5 overflow-hidden shadow-2xs transition group-hover:scale-105">
                                    <img
                                        src="{{ $cat->vitrin_gorseli }}"
                                        alt="{{ $cat->name }}"
                                        loading="lazy"
                                        decoding="async"
                                        class="w-full h-full rounded-full object-cover"
                                    >
                                </div>
                                <span class="text-[11px] sm:text-xs font-bold text-ink group-hover:text-brand-700 leading-tight line-clamp-2 transition">
                                    {{ $cat->name }}
                                </span>
                            </a>
                        @endforeach

                        <a
                            href="{{ route('catalog.all') }}"
                            class="group shrink-0 w-20 sm:w-24 flex flex-col items-center text-center gap-2"
                        >
                            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-brand-50 border border-brand-200 group-hover:bg-brand-600 text-brand-700 group-hover:text-white flex items-center justify-center shadow-2xs transition">
                                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                            </div>
                            <span class="text-[11px] sm:text-xs font-bold text-brand-700 leading-tight">Tüm Ürünler</span>
                        </a>
                    </div>

                    <button
                        type="button"
                        x-show="kayar"
                        x-cloak
                        @click="scrollCat(1)"
                        aria-label="Diğer kategoriler"
                        class="hidden md:inline-flex shrink-0 w-9 h-9 rounded-full border border-line bg-white hover:border-brand-600/50 text-ink items-center justify-center shadow-xs transition cursor-pointer"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>
                    </button>
                </div>
            </div>
        </section>
    @endif

    {{-- 4. ÖNE ÇIKAN ÇİÇEKLER (5 KOLONLU VİTRİN GRİDİ — ADMIN SIRA NUMARASINA GÖRE) --}}
    <section id="cicekler" class="py-10 sm:py-14 bg-white border-b border-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-7">
@satisacik
                <div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-brand-900 tracking-tight">
                        {{ $sections['featured_title'] ?: 'Öne Çıkan Çiçek & Aranjmanlar' }}
                    </h2>
                    @if(!empty($sections['featured_subtitle']))
                        <p class="text-xs sm:text-sm text-muted mt-0.5">{{ $sections['featured_subtitle'] }}</p>
                    @endif
                </div>
@else
                <div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-brand-900 tracking-tight">
                        {{ \App\Support\Katalog::notr($sections['featured_title'] ?: null, 'Öne Çıkan Çiçek & Aranjmanlar') }}
                    </h2>
                    @if(\App\Support\Katalog::notr($sections['featured_subtitle'] ?? null))
                        <p class="text-xs sm:text-sm text-muted mt-0.5">{{ $sections['featured_subtitle'] }}</p>
                    @endif
                </div>
@endsatisacik
                <a href="{{ route('catalog.all') }}" class="text-xs sm:text-sm font-bold text-brand-700 hover:text-brand-900 underline underline-offset-4 transition shrink-0">
                    Tümünü Gör
                </a>
            </div>

            @if($featuredProducts->count() > 0)
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3.5 sm:gap-5">
                    @foreach($featuredProducts as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>

                <div class="mt-9 text-center">
                    <a
                        href="{{ route('catalog.all') }}"
                        class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-sm font-bold shadow-xs transition"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                        <span>Tüm Ürünleri İncele &amp; Çiçek Ara</span>
                    </a>
                </div>
            @else
                <div class="p-12 text-center rounded-2xl border border-line bg-surface max-w-lg mx-auto space-y-3">
                    <p class="font-bold text-ink">Henüz vitrinde çiçek bulunmuyor</p>
                    <p class="text-xs text-muted">Yakında yeni taze çiçeklerimiz burada sergilenecektir.</p>
                </div>
            @endif
        </div>
    </section>

@satisacik
    {{-- 5. KAMPANYALI ÇİÇEKLER YATAY KARUSELİ --}}
    @if($sections['show_campaign_carousel'] && $campaignProducts->isNotEmpty())
        <x-product-carousel
            badge="Fırsat Ürünleri"
            title="Günün Kampanyalı Çiçekleri"
            subtitle="Aksaray içi aynı gün teslimata hazır indirimli tasarımlar"
            :view-all-url="route('catalog.all', ['sirala' => 'indirimli'])"
            :products="$campaignProducts"
            bg-class="bg-[#fafbfa]"
        />
    @endif
@endsatisacik

    {{-- 6. KATEGORİ BAZLI YATAY VİTRİN KARUSELLERİ --}}
    @foreach($categoryCarousels as $carIdx => $carousel)
        <x-product-carousel
            :title="$carousel['category']->name"
            :subtitle="$carousel['category']->description ?: ($carousel['category']->name . ' koleksiyonundan özenle seçilen taze tasarımlar')"
            :view-all-url="route('catalog.category', $carousel['category']->slug)"
            :products="$carousel['products']"
            :bg-class="$carIdx % 2 === 0 ? 'bg-white' : 'bg-[#fafbfa]'"
        />
    @endforeach

@satisacik
    {{-- 7. SEO & GÜVEN ÖZETİ KUTUSU --}}
    @if($sections['show_seo_band'])
        <section class="py-10 sm:py-14 bg-white border-b border-line">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="rounded-3xl bg-gradient-to-br from-[#f2f7f2] via-white to-[#fafbfa] border border-brand-100 p-6 sm:p-10 space-y-6">
                    <div class="max-w-3xl space-y-3">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-brand-900 tracking-tight">
                            {{ $sections['seo_band_title'] ?: (($siteSettings['site_name'] ?? 'Deste Çiçekçilik') . ' — Aksaray Online Çiçek Siparişi') }}
                        </h2>
                        <p class="text-xs sm:text-sm text-ink/80 leading-relaxed">
                            {{ $sections['seo_band_text'] }}
                        </p>
                        <div class="flex flex-wrap gap-2 pt-1">
                            @foreach(['Aksaray Çiçekçi', 'Aynı Gün Teslimat', 'Canlı Atölye Fotoğrafı', 'Özel Tasarım Buket', 'Taze İthal & Yerel Çiçek'] as $kw)
                                <span class="px-3 py-1 rounded-full bg-white border border-brand-200/80 text-[11px] font-bold text-brand-900">
                                    {{ $kw }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 pt-4 border-t border-brand-100">
                        <div class="p-3.5 rounded-2xl bg-white border border-line">
                            <p class="text-sm sm:text-base font-extrabold text-brand-900">Aynı Gün Kurye</p>
                            <p class="text-[11px] text-muted mt-0.5">Aksaray Merkez, TOKİ, ASÜ &amp; OSB</p>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-white border border-line">
                            <p class="text-sm sm:text-base font-extrabold text-brand-900">Canlı Fotoğraf</p>
                            <p class="text-[11px] text-muted mt-0.5">Yola çıkmadan önce atölye görseli</p>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-white border border-line">
                            <p class="text-sm sm:text-base font-extrabold text-brand-900">Aracısız Atölye</p>
                            <p class="text-[11px] text-muted mt-0.5">Doğrudan yerel usta çiçekçi kalitesi</p>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-white border border-line">
                            <p class="text-sm sm:text-base font-extrabold text-brand-900">Haftanın 7 Günü</p>
                            <p class="text-[11px] text-muted mt-0.5">{{ $siteSettings['working_hours'] ?? '08:30 – 22:00' }} teslimat</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- 8. 3 ADIMLI AYNI GÜN TESLİMAT SÜRECİ --}}
    @if($sections['show_delivery_process'])
        <section class="py-12 sm:py-16 bg-surface border-b border-line">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <div class="max-w-2xl">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-brand-700">Aynı Gün Teslimat</span>
                    <h2 class="text-xl sm:text-3xl font-extrabold text-brand-900 tracking-tight mt-1">
                        Gün İçinde Sipariş Verin, Aynı Gün Teslim Edelim
                    </h2>
                    <p class="text-xs sm:text-sm text-muted mt-2 leading-relaxed">
                        Siparişiniz başka bir aracı firmaya devredilmeden doğrudan kendi atölyemizde hazırlanır ve özel çiçek taşıma aracımızla adrese ulaştırılır.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    @foreach([
                        ['step' => '1', 'title' => 'Siparişiniz Atölyede Hazırlanır', 'desc' => 'Siparişiniz düştüğü anda çiçek ustalarımız taze kesme çiçek ve yeşilliklerle buketinizi özenle hazırlar.'],
                        ['step' => '2', 'title' => 'Hazırlanan Çiçek Fotoğraflanır', 'desc' => 'Çiçeğiniz kuryeye verilmeden önce atölyede fotoğrafı çekilip WhatsApp/SMS ve canlı takip ekranınızdan paylaşılır.'],
                        ['step' => '3', 'title' => 'Kuryemiz Adrese Teslim Eder', 'desc' => 'Seçtiğiniz tarih ve saat diliminde kendi kuryemiz çiçeğinizi kart notuyla birlikte alıcıya teslim eder.'],
                    ] as $proc)
                        <div class="p-6 rounded-2xl bg-white border border-line space-y-3 shadow-2xs">
                            <span class="w-9 h-9 rounded-full bg-brand-600 text-white font-extrabold text-sm inline-flex items-center justify-center shadow-xs">
                                {{ $proc['step'] }}
                            </span>
                            <h3 class="font-bold text-sm sm:text-base text-brand-900">{{ $proc['title'] }}</h3>
                            <p class="text-xs text-muted leading-relaxed">{{ $proc['desc'] }}</p>
                        </div>
                    @endforeach
                </div>

                @if(isset($regions) && $regions->isNotEmpty())
                    <div class="flex flex-wrap items-center gap-2 pt-2">
                        <span class="text-xs font-bold text-ink mr-1">Teslimat Bölgeleri:</span>
                        @foreach($regions as $reg)
                            <a href="{{ $reg->slug ? route('seo.region', $reg->slug) : route('catalog.all') }}" class="px-3 py-1 rounded-full bg-white border border-line hover:border-brand-600/40 text-xs font-semibold text-ink/80 hover:text-brand-700 transition">
                                {{ $reg->name }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @endif
@else
    @if($sections['show_seo_band'])
        <section class="py-10 sm:py-14 bg-white border-b border-line">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="rounded-3xl bg-gradient-to-br from-[#f2f7f2] via-white to-[#fafbfa] border border-brand-100 p-6 sm:p-10 space-y-6">
                    <div class="max-w-3xl space-y-3">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-brand-900 tracking-tight">
                            {{ ($siteSettings['site_name'] ?? 'Deste Çiçekçilik') . ' — Aksaray Çiçek Atölyesi' }}
                        </h2>
                        <p class="text-xs sm:text-sm text-ink/80 leading-relaxed">
                            {{ $siteSettings['site_name'] ?? 'Deste Çiçekçilik' }} atölyemizde hazırlanan taze kesme çiçek buketlerini, vazo aranjmanlarını, orkideleri ve saksı bitkilerini ürün kataloğumuzda inceleyebilirsiniz.
                        </p>
                        <div class="flex flex-wrap gap-2 pt-1">
                            @foreach(['Aksaray Çiçekçi', 'Taze Kesme Çiçek', 'Vazo Aranjmanı', 'Özel Tasarım Buket', 'Saksı & Orkide'] as $kw)
                                <span class="px-3 py-1 rounded-full bg-white border border-brand-200/80 text-[11px] font-bold text-brand-900">
                                    {{ $kw }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 pt-4 border-t border-brand-100">
                        <div class="p-3.5 rounded-2xl bg-white border border-line">
                            <p class="text-sm sm:text-base font-extrabold text-brand-900">Taze Kesme Çiçek</p>
                            <p class="text-[11px] text-muted mt-0.5">Her gün özenle seçilen mezat çiçekleri</p>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-white border border-line">
                            <p class="text-sm sm:text-base font-extrabold text-brand-900">Özgün Tasarımlar</p>
                            <p class="text-[11px] text-muted mt-0.5">Atölyemizde el emeğiyle hazırlanan buketler</p>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-white border border-line">
                            <p class="text-sm sm:text-base font-extrabold text-brand-900">Aracısız Atölye</p>
                            <p class="text-[11px] text-muted mt-0.5">Doğrudan yerel usta çiçekçi kalitesi</p>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-white border border-line">
                            <p class="text-sm sm:text-base font-extrabold text-brand-900">Haftanın 7 Günü</p>
                            <p class="text-[11px] text-muted mt-0.5">{{ $siteSettings['working_hours'] ?? '08:30 – 22:00' }} atölye ziyareti</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif
@endsatisacik

    {{-- 9. MÜŞTERİ DENEYİMİ & PUAN ÖZETİ --}}
    @if(isset($reviews) && $reviews->isNotEmpty())
        @php
            $avgRating = number_format((float) $reviews->avg('rating'), 2, ',', '.');
        @endphp
        <section class="py-12 sm:py-16 bg-white border-b border-line">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                    <div>
                        <span class="text-xs font-extrabold uppercase tracking-wider text-brand-700">Müşteri Deneyimi</span>
                        <h2 class="text-xl sm:text-3xl font-extrabold text-brand-900 tracking-tight mt-1">
                            Müşteri Yorumları
                        </h2>
                    </div>
                    <a
                        href="{{ $siteSettings['google_maps_url'] ?? 'https://maps.google.com/?q=Deste+Cicekcilik+Aksaray' }}"
                        target="_blank"
                        rel="noopener"
                        class="text-xs sm:text-sm font-bold text-brand-700 hover:text-brand-900 transition inline-flex items-center gap-1.5"
                    >
                        <span>Google Haritalarda İncele</span>
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
                    </a>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
                    {{-- Sol Puan Özeti Kutusu --}}
                    <div class="lg:col-span-4 rounded-2xl bg-[#f4f8f4] border border-brand-100 p-6 flex flex-col justify-between gap-4">
                        <div>
                            <div class="flex items-baseline gap-2">
                                <span class="text-4xl font-black text-brand-900">{{ $avgRating }}</span>
                                <span class="text-amber-500 text-lg">★★★★★</span>
                            </div>
                            <p class="text-xs text-muted mt-1">{{ $reviews->count() }} değerlendirme</p>
                        </div>

@satisacik
                        <ul class="space-y-2 text-xs text-ink/85 pt-3 border-t border-brand-200/70">
                            <li class="flex items-center gap-2"><span class="text-emerald-600 font-bold">✓</span> Zamanında ve taze teslimat</li>
                            <li class="flex items-center gap-2"><span class="text-emerald-600 font-bold">✓</span> Fotoğraftakiyle birebir tasarım</li>
                            <li class="flex items-center gap-2"><span class="text-emerald-600 font-bold">✓</span> Özenli paketleme ve kart notu</li>
                        </ul>
@else
                        <ul class="space-y-2 text-xs text-ink/85 pt-3 border-t border-brand-200/70">
                            <li class="flex items-center gap-2"><span class="text-emerald-600 font-bold">✓</span> Özenle seçilen taze çiçekler</li>
                            <li class="flex items-center gap-2"><span class="text-emerald-600 font-bold">✓</span> Fotoğraftakiyle birebir tasarım</li>
                            <li class="flex items-center gap-2"><span class="text-emerald-600 font-bold">✓</span> Özenli sunum ve paketleme</li>
                        </ul>
@endsatisacik
                    </div>

                    {{-- Sağ Yorum Kartları --}}
                    <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($reviews->take(4) as $rev)
                            <div class="bg-white rounded-2xl p-5 border border-line shadow-2xs flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between gap-2 mb-2.5">
                                        <div class="flex items-center gap-1 text-amber-500 text-xs">
                                            @for($i = 0; $i < $rev->rating; $i++) ★ @endfor
                                        </div>
                                        @if($rev->googledanAlindi())
                                            <span class="text-[10px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
                                                ✓ Google yorumu
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs sm:text-sm text-ink/85 leading-relaxed italic">
                                        “{{ $rev->comment }}”
                                    </p>
                                </div>
                                <div class="mt-4 pt-3 border-t border-line/60 flex items-center justify-between text-xs">
                                    <span class="font-bold text-ink">{{ $rev->customer_name }}</span>
                                    <span class="text-muted">{{ $rev->district ?: 'Aksaray' }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- 10. ÇİÇEK BAKIM REHBERİ & BLOG --}}
    @if(isset($latestBlogPosts) && $latestBlogPosts->isNotEmpty())
        <section class="py-12 sm:py-16 bg-surface border-b border-line">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-brand-700">Çiçek Bakım Rehberi</span>
                        <h2 class="text-xl sm:text-2xl font-extrabold text-brand-900 tracking-tight mt-1">
                            Ustasından Çiçek Tavsiyeleri
                        </h2>
                    </div>
                    <a href="{{ route('blog.index') }}" class="text-xs sm:text-sm font-bold text-brand-700 hover:text-brand-900 underline underline-offset-4 transition">
                        Tüm Yazılar
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($latestBlogPosts as $post)
                        <article class="group bg-white rounded-2xl border border-line overflow-hidden hover:shadow-md transition flex flex-col">
                            <a href="{{ route('blog.show', $post->slug) }}" class="block aspect-video bg-surface overflow-hidden relative">
                                @if($post->image_url)
                                    <img
                                        src="{{ asset($post->image_url) }}"
                                        alt="{{ $post->title }}"
                                        loading="lazy"
                                        decoding="async"
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                                    >
                                @endif
                                <span class="absolute top-3 left-3 px-2 py-0.5 rounded-md bg-brand-900/85 text-white text-[10px] font-bold">
                                    {{ $post->category }}
                                </span>
                            </a>
                            <div class="p-5 flex flex-col flex-1">
                                <span class="text-[11px] text-muted mb-1 block">{{ $post->read_time }} okuma</span>
                                <h3 class="text-sm sm:text-base font-bold text-ink leading-snug group-hover:text-brand-700 transition">
                                    <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                                </h3>
                                <p class="text-xs text-muted mt-2 line-clamp-2 leading-relaxed">
                                    {{ $post->summary }}
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

@satisacik
    {{-- 11. SIKÇA SORULAN SORULAR (SSS AKORDİYONU) --}}
    @if($sections['show_faqs'] && !empty($faqs))
        <section class="py-12 sm:py-16 bg-white" x-data="{ openFaq: 0 }">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
                <div class="text-center space-y-1.5">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-brand-700">Sıkça Sorulanlar</span>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-brand-900 tracking-tight">
                        Çiçek Siparişi Hakkında Merak Edilenler
                    </h2>
                </div>

                <div class="space-y-2.5">
                    @foreach($faqs as $fIdx => $faq)
                        <div class="rounded-xl border border-line bg-white overflow-hidden">
                            <button
                                type="button"
                                @click="openFaq = openFaq === {{ $fIdx }} ? null : {{ $fIdx }}"
                                class="w-full px-5 py-4 text-left flex items-center justify-between gap-4 hover:bg-surface/60 transition cursor-pointer"
                            >
                                <span class="text-xs sm:text-sm font-bold text-ink">{{ $faq['q'] }}</span>
                                <svg
                                    :class="openFaq === {{ $fIdx }} ? 'rotate-180 text-brand-700' : 'text-muted'"
                                    class="w-4 h-4 shrink-0 transition-transform duration-200"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2.2"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                                </svg>
                            </button>
                            <div
                                x-show="openFaq === {{ $fIdx }}"
                                x-cloak
                                class="px-5 pb-4 pt-1 text-xs sm:text-sm text-ink/80 leading-relaxed border-t border-line/60 bg-surface/40"
                            >
                                {{ $faq['a'] }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@else
    @php
        $katalogFaqs = array_values(array_filter(
            $faqs ?? [],
            fn ($faq) => ! \App\Support\Katalog::satisSozuVar(($faq['q'] ?? '') . ' ' . ($faq['a'] ?? ''))
        ));
    @endphp
    @if($sections['show_faqs'] && !empty($katalogFaqs))
        <section class="py-12 sm:py-16 bg-white" x-data="{ openFaq: 0 }">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
                <div class="text-center space-y-1.5">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-brand-700">Sıkça Sorulanlar</span>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-brand-900 tracking-tight">
                        Atölyemiz ve Ürünler Hakkında Merak Edilenler
                    </h2>
                </div>

                <div class="space-y-2.5">
                    @foreach($katalogFaqs as $fIdx => $faq)
                        <div class="rounded-xl border border-line bg-white overflow-hidden">
                            <button
                                type="button"
                                @click="openFaq = openFaq === {{ $fIdx }} ? null : {{ $fIdx }}"
                                class="w-full px-5 py-4 text-left flex items-center justify-between gap-4 hover:bg-surface/60 transition cursor-pointer"
                            >
                                <span class="text-xs sm:text-sm font-bold text-ink">{{ $faq['q'] }}</span>
                                <svg
                                    :class="openFaq === {{ $fIdx }} ? 'rotate-180 text-brand-700' : 'text-muted'"
                                    class="w-4 h-4 shrink-0 transition-transform duration-200"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2.2"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                                </svg>
                            </button>
                            <div
                                x-show="openFaq === {{ $fIdx }}"
                                x-cloak
                                class="px-5 pb-4 pt-1 text-xs sm:text-sm text-ink/80 leading-relaxed border-t border-line/60 bg-surface/40"
                            >
                                {{ $faq['a'] }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsatisacik
@endsection
