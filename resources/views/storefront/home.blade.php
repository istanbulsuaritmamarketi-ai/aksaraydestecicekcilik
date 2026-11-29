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
        if (isset($reviews) && $reviews->count() > 0) {
            $floristSchema['aggregateRating'] = [
                '@type' => 'AggregateRating',
                'ratingValue' => number_format((float) $reviews->avg('rating'), 1, '.', ''),
                'reviewCount' => (int) $reviews->count(),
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
    @endphp
    <x-schema-json :data="$floristSchema" />
    <x-schema-json :data="$websiteSchema" />
@endpush

@section('content')
    {{-- Hero Bölümü (Kampanya & Ustalık Vurgusu) --}}
    <section class="relative bg-gradient-to-b from-[#f0f4f0] via-white to-white border-b border-line overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                {{-- Sol Yazı & Aksiyon Alanı --}}
                <div class="lg:col-span-7 space-y-5 text-center lg:text-left">
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-brand-900 tracking-tight leading-[1.15]">
                        @if(!empty($siteSettings['hero_title']))
                            {!! nl2br(e($siteSettings['hero_title'])) !!}
                        @else
                            En Taze Çiçekler, <br class="hidden sm:inline">
                            <span class="text-rose-brand-600">Usta Eliyle</span> Hazırlanır.
                        @endif
                    </h1>

                    <p class="text-base sm:text-lg text-ink/75 leading-relaxed max-w-xl mx-auto lg:mx-0">
                        @php
                            $heroSub = $siteSettings['hero_subtitle'] ?? '';
                            if (empty($heroSub) || str_contains(mb_strtolower($heroSub), 'onay') || str_contains($heroSub, 'Kurye yola çıkmadan')) {
                                $heroSub = 'Aksaray içi aynı gün sevdiklerinize özel gün buketleri, taze vazo çiçekleri ve orkide aranjmanları.';
                            }
                        @endphp
                        {{ $heroSub }}
                    </p>

                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3 pt-2">
                        <a
                            href="{{ $siteSettings['hero_button_url'] ?? '#cicekler' }}"
                            class="w-full sm:w-auto h-12 px-6 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-sm font-bold shadow-md hover:shadow-lg transition flex items-center justify-center gap-2"
                        >
                            <span>{{ $siteSettings['hero_button_text'] ?? 'Çiçekleri İncele' }}</span>
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
                        </a>

                        <a
                            href="https://wa.me/{{ preg_replace('/\D/', '', $siteSettings['whatsapp_number'] ?? '905412158412') }}?text={{ urlencode('Merhaba, özel bir çiçek buketi yaptırmak istiyorum.') }}"
                            target="_blank"
                            rel="noopener"
                            class="w-full sm:w-auto h-12 px-6 rounded-xl bg-white hover:bg-surface border border-line text-ink text-sm font-bold shadow-xs transition flex items-center justify-center gap-2.5"
                        >
                            <svg class="w-4 h-4 text-leaf-500" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                            <span>WhatsApp Hızlı Danışma</span>
                        </a>
                    </div>

                    {{-- 3 Temel Güven Rozeti --}}
                    <div class="grid grid-cols-3 gap-3 pt-6 border-t border-line/70">
                        <div class="text-center lg:text-left">
                            <p class="text-xs sm:text-sm font-bold text-brand-900">Aynı Gün Teslim</p>
                            <p class="text-[11px] text-muted">Aksaray Merkez &amp; İlçeler</p>
                        </div>
                        <div class="text-center lg:text-left">
                            <p class="text-xs sm:text-sm font-bold text-brand-900">Hızlı Kurye</p>
                            <p class="text-[11px] text-muted">Özel Araçlı Teslimat</p>
                        </div>
                        <div class="text-center lg:text-left">
                            <p class="text-xs sm:text-sm font-bold text-brand-900">Taze Çiçek Sözü</p>
                            <p class="text-[11px] text-muted">Günlük İthal &amp; Yerel</p>
                        </div>
                    </div>
                </div>

                {{-- Sağ Görsel / Vitrin Kartı (Tıklanabilir) --}}
                <div class="lg:col-span-5 relative">
                    @php
                        $heroProduct = $featuredProducts->first();
                        $heroUrl = $heroProduct
                            ? route('catalog.product', $heroProduct->slug)
                            : ($siteSettings['hero_button_url'] ?? '#one-cikanlar');
                    @endphp
                    <a
                        href="{{ $heroUrl }}"
                        class="group relative mx-auto max-w-md rounded-3xl bg-white p-3 shadow-xl border border-line hover:border-brand-600/50 hover:shadow-2xl transition-all duration-300 block cursor-pointer"
                        title="{{ $heroProduct->name ?? 'Günün Özel Tasarımı' }} — İncelemek için tıklayın"
                    >
                        <div class="relative aspect-4/3 rounded-2xl overflow-hidden bg-white flex items-center justify-center p-2">
                            @if(!empty($siteSettings['hero_image']))
                                <img
                                    src="{{ asset('storage/' . $siteSettings['hero_image']) }}"
                                    alt="{{ $siteSettings['site_name'] ?? 'Deste Çiçekçilik' }}"
                                    fetchpriority="high"
                                    decoding="async"
                                    width="640"
                                    height="480"
                                    class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500"
                                >
                            @elseif($featuredProducts->count() > 0 && $featuredProducts->first()->images->count() > 0)
                                <img
                                    src="{{ $featuredProducts->first()->image_url }}"
                                    alt="{{ $featuredProducts->first()->name }}"
                                    fetchpriority="high"
                                    decoding="async"
                                    width="640"
                                    height="480"
                                    class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500"
                                >
                            @else
                                <div class="text-center p-6 space-y-2">
                                    <img src="{{ asset('images/logo.png') }}" alt="Deste Çiçekçilik" class="h-16 mx-auto object-contain group-hover:scale-105 transition-transform duration-300">
                                    <p class="text-xs font-semibold text-brand-900">Aksaray Butik Tasarım Çiçekler</p>
                                </div>
                            @endif

                            <div class="absolute bottom-3 left-3 right-3 p-3 rounded-xl bg-white/95 backdrop-blur-xs border border-line shadow-xs flex items-center justify-between group-hover:bg-white group-hover:border-brand-600/40 transition">
                                <div>
                                    <p class="text-[11px] font-semibold text-muted uppercase tracking-wider flex items-center gap-1">
                                        <span>Günün Özel Tasarımı</span>
                                        <span class="text-brand-600 font-bold">↗</span>
                                    </p>
                                    <p class="text-xs sm:text-sm font-bold text-ink group-hover:text-brand-700 transition truncate max-w-[200px]">
                                        {{ $featuredProducts->first()->name ?? 'Özel Tasarım Aranjman' }}
                                    </p>
                                </div>
                                <span class="px-2.5 py-1 rounded-lg text-xs font-extrabold bg-brand-600 group-hover:bg-brand-700 text-white transition flex items-center gap-1 shadow-xs">
                                    <span>{{ $featuredProducts->first() ? number_format($featuredProducts->first()->effective_price, 0, ',', '.') . ' ₺' : 'Hemen İncele' }}</span>
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Hızlı Kategori Keşif Bandı --}}
    @if($categories->count() > 0)
        <section class="py-10 bg-white border-b border-line">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-lg sm:text-xl font-extrabold text-brand-900">Kategorilere Göre Keşfedin</h2>
                        <p class="text-xs sm:text-sm text-muted">Aksaray'da en çok tercih edilen taze çiçek aranjmanları</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">
                    @foreach($categories as $cat)
                        <a
                            href="{{ route('catalog.category', $cat->slug) }}"
                            class="group p-3.5 sm:p-4 rounded-2xl border border-line hover:border-brand-600/40 bg-white hover:shadow-md transition text-center flex flex-col items-center justify-center gap-2.5"
                        >
                            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-surface border border-line overflow-hidden group-hover:scale-105 transition duration-300 shadow-2xs">
                                <img
                                    src="{{ $cat->image_url }}"
                                    alt="{{ $cat->name }}"
                                    class="w-full h-full object-cover"
                                    loading="lazy"
                                >
                            </div>
                            <div>
                                <p class="text-xs sm:text-sm font-bold text-ink group-hover:text-brand-700 transition leading-snug">{{ $cat->name }}</p>
                                <p class="text-[11px] text-muted">{{ $cat->products_count }} Ürün</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Kampanyalı Çiçekler (Varsa) --}}
    @if($campaignProducts->count() > 0)
        <section class="py-12 sm:py-16 bg-[#fafbfa] border-b border-line">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-end justify-between mb-8">
                    <div>
                        <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-rose-brand-50 text-rose-brand-600 border border-rose-brand-100 mb-2">
                            Fırsat Ürünleri
                        </div>
                        <h2 class="text-xl sm:text-2xl font-extrabold text-brand-900">Günün Kampanyalı Çiçekleri</h2>
                        <p class="text-xs sm:text-sm text-muted">Aksaray içi aynı gün teslimata hazır indirimli çiçekler</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                    @foreach($campaignProducts as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Tüm Vitrin Çiçekleri --}}
    <section id="cicekler" class="py-12 sm:py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-brand-900">Öne Çıkan Çiçek &amp; Aranjmanlar</h2>
                    <p class="text-xs sm:text-sm text-muted">Özenle hazırlanan taze çiçek koleksiyonumuz</p>
                </div>
                <a href="{{ route('catalog.all') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-brand-700 hover:text-brand-900 transition shrink-0">
                    <span>Tüm Ürünleri Gör &amp; Ara</span>
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>

            @if($featuredProducts->count() > 0)
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                    @foreach($featuredProducts as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>

                <div class="mt-10 text-center">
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
                    <div class="w-12 h-12 mx-auto rounded-full bg-brand-50 text-brand-600 flex items-center justify-center">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    </div>
                    <p class="font-bold text-ink">Henüz vitrinde çiçek bulunmuyor</p>
                    <p class="text-xs text-muted">Yakında yeni taze çiçeklerimiz burada sergilenecektir.</p>
                </div>
            @endif
        </div>
    </section>

    {{-- Aksaray Teslimat & Usta Güvencesi Bandı --}}
    <section class="py-12 bg-surface border-y border-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="p-6 rounded-2xl bg-white border border-line space-y-2">
                    <div class="w-10 h-10 rounded-xl bg-brand-50 text-brand-700 flex items-center justify-center">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.686-6-10a6 6 0 1 1 12 0c0 4.314-6 10-6 10Z"/><circle cx="12" cy="11" r="2"/></svg>
                    </div>
                    <h3 class="font-bold text-sm text-brand-900">Aksaray İçi Aynı Gün Teslimat</h3>
                    <p class="text-xs text-muted leading-relaxed">
                        Merkez, TOKİ, ASÜ Kampüsü, OSB ve Sultanhanı dahil tüm bölgelere kendi kuryelerimizle zamanında teslimat sağlıyoruz.
                    </p>
                </div>

                <div class="p-6 rounded-2xl bg-white border border-line space-y-2">
                    <div class="w-10 h-10 rounded-xl bg-brand-50 text-brand-700 flex items-center justify-center">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z"/><circle cx="12" cy="13" r="3"/></svg>
                    </div>
                    <h3 class="font-bold text-sm text-brand-900">Yola Çıkmadan WhatsApp Canlı Fotoğrafı</h3>
                    <p class="text-xs text-muted leading-relaxed">
                        Çiçeğiniz atölyemizde hazırlandığında fotoğrafını çekip size WhatsApp'tan iletiyoruz; kuryemizle en taze haliyle teslimat adresine ulaştırıyoruz.
                    </p>
                </div>

                <div class="p-6 rounded-2xl bg-white border border-line space-y-2">
                    <div class="w-10 h-10 rounded-xl bg-brand-50 text-brand-700 flex items-center justify-center">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                    </div>
                    <h3 class="font-bold text-sm text-brand-900">Usta Çiçekçi Garantisi</h3>
                    <p class="text-xs text-muted leading-relaxed">
                        Deneyimli çiçek ustalarımız, aracı firma komisyonu olmadan doğrudan yerel atölye kalitesi sunar.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Ustadan Mesaj / Hikaye --}}
    <section class="py-14 sm:py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
            <span class="text-xs font-bold uppercase tracking-wider text-leaf-500">{{ $siteSettings['site_name'] ?? 'Deste Çiçekçilik' }} Hikayesi</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-900">"Çiçek, Duygularınızın En Zarif Elçisidir."</h2>
            <p class="text-sm sm:text-base text-ink/75 leading-relaxed">
                Açtığımız ilk günden bu yana amacımız sadece çiçek satmak değil, sevdiklerinizin kapısı çalındığında yüzlerinde beliren o eşsiz tebessümün bir parçası olmak. İthal ekvator güllerinden yerel orkidelere kadar her bir dalı özenle seçiyor, kendi ellerimizle hazırlıyoruz.
            </p>
            <p class="text-xs font-bold text-brand-900 pt-2">— {{ $siteSettings['site_name'] ?? 'Deste Çiçekçilik' }} Atölyesi</p>
        </div>
    </section>

    {{-- Aksaray Google Müşteri Yorumları (Faz 8) --}}
    @if(isset($reviews) && $reviews->isNotEmpty())
        <section class="py-14 sm:py-20 bg-surface border-t border-line">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
                    <div>
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-50 text-amber-800 text-xs font-bold mb-2 border border-amber-200">
                            <span class="text-amber-500">★★★★★</span>
                            <span>Google Puanımız: 4.9 / 5</span>
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight font-display">
                            Aksaray'ın Güvenini Kazanan Çiçekçi
                        </h2>
                        <p class="text-xs sm:text-sm text-muted mt-1">184+ Doğrulanmış müşteri deneyimi</p>
                    </div>
                    <div class="flex items-center gap-3">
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
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($reviews as $rev)
                        <div class="bg-white rounded-2xl p-6 border border-line shadow-xs flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <div class="flex items-center gap-1 text-amber-500 text-xs">
                                        @for($i = 0; $i < $rev->rating; $i++)
                                            ★
                                        @endfor
                                    </div>
                                    <span class="inline-flex items-center gap-1 text-[10px] text-muted font-medium">
                                        <svg class="w-3 h-3 text-emerald-600" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                                        Doğrulanmış
                                    </span>
                                </div>
                                <p class="text-xs sm:text-sm text-ink/85 leading-relaxed italic">
                                    "{{ $rev->comment }}"
                                </p>
                            </div>
                            <div class="mt-6 pt-4 border-t border-line/60 flex items-center justify-between text-xs">
                                <span class="font-bold text-ink">{{ $rev->customer_name }}</span>
                                <span class="text-muted">{{ $rev->district ?: 'Aksaray' }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Çiçek Bakım Rehberi & Blog (Faz 8) --}}
    @if(isset($latestBlogPosts) && $latestBlogPosts->isNotEmpty())
        <section class="py-14 sm:py-20 bg-white border-t border-line">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between mb-10">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-leaf-500">Çiçek Bakım Rehberi</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight font-display mt-1">
                            Ustasından Çiçek Tavsiyeleri
                        </h2>
                    </div>
                    <a href="{{ route('blog.index') }}" class="text-xs sm:text-sm font-bold text-brand-700 hover:text-brand-900 transition">
                        Tüm Yazılar &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
                    @foreach($latestBlogPosts as $post)
                        <article class="group bg-surface rounded-2xl border border-line overflow-hidden hover:shadow-md transition flex flex-col">
                            <a href="{{ route('blog.show', $post->slug) }}" class="block aspect-video bg-white overflow-hidden relative">
                                @if($post->image_url)
                                    <img
                                        src="{{ asset($post->image_url) }}"
                                        alt="{{ $post->title }}"
                                        loading="lazy"
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                                    >
                                @endif
                                <span class="absolute top-3 left-3 px-2 py-0.5 rounded-md bg-brand-900/80 text-white text-[10px] font-bold">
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
                                <div class="mt-auto pt-4 flex items-center justify-between border-t border-line/60">
                                    <span class="text-xs font-bold text-brand-600 group-hover:underline">Devamını Oku &rarr;</span>
                                    <span class="text-[11px] text-muted">{{ $post->published_at ? $post->published_at->format('d.m.Y') : '' }}</span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
