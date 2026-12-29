<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#005008">

    <title>@yield('title', ($siteSettings['site_name'] ?? 'Deste Çiçekçilik') . ' — ' . ($siteSettings['site_tagline'] ?? 'Aksaray Aynı Gün Taze Çiçek'))</title>
    <meta name="description" content="@yield('meta_description', 'Aksaray içi aynı gün taze çiçek siparişi, buket, orkide, saksı ve aranjmanlar. Deste Çiçekçilik.')">
    <meta name="robots" content="@yield('robots', 'index, follow, max-image-preview:large')">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    <meta property="og:locale" content="tr_TR">
    <meta property="og:site_name" content="{{ $siteSettings['site_name'] ?? 'Deste Çiçekçilik' }}">
    <meta property="og:title" content="@yield('title', ($siteSettings['site_name'] ?? 'Deste Çiçekçilik'))">
    <meta property="og:description" content="@yield('meta_description', 'Aksaray içi aynı gün taze çiçek siparişi.')">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:image" content="@yield('og_image', asset('images/logo.png'))">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', ($siteSettings['site_name'] ?? 'Deste Çiçekçilik'))">
    <meta name="twitter:description" content="@yield('meta_description', 'Aksaray içi aynı gün taze çiçek siparişi.')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/logo.png'))">

    @stack('schema')

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v={{ @filemtime(public_path('favicon.ico')) ?: 1 }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v={{ @filemtime(public_path('favicon-32x32.png')) ?: 1 }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}?v={{ @filemtime(public_path('favicon-16x16.png')) ?: 1 }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"></noscript>

    @vite(['resources/css/storefront.css', 'resources/js/storefront.js'])

    <x-cerez-izni anahtar="deste_cookie_consent" />
    @if(!empty($siteSettings['google_analytics_id']) || !empty($siteSettings['meta_pixel_id']))
        <!-- Gecikmeli Analitik & Piksel Yükleyici (İlk Etkileşim veya 3sn sonra — LCP/FCP Kilitlenmez) -->
        <script>
            (function () {
                var loaded = false;
                function loadScript(src) {
                    var s = document.createElement('script');
                    s.async = true;
                    s.src = src;
                    document.head.appendChild(s);
                }
                function bootAnalytics() {
                    if (loaded || !window.cerezIzni()) return;
                    loaded = true;
                    @if(!empty($siteSettings['google_analytics_id']))
                        window.dataLayer = window.dataLayer || [];
                        window.gtag = function(){dataLayer.push(arguments);};
                        gtag('js', new Date());
                        gtag('config', '{{ $siteSettings['google_analytics_id'] }}');
                        loadScript('https://www.googletagmanager.com/gtag/js?id={{ $siteSettings['google_analytics_id'] }}');
                    @endif
                    @if(!empty($siteSettings['meta_pixel_id']))
                        !function(f,b,e,v,n,t,s)
                        {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
                        n.callMethod.apply(n,arguments):n.queue.push(arguments)};
                        if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
                        n.queue=[];t=b.createElement(e);t.async=!0;
                        t.src=v;s=b.getElementsByTagName(e)[0];
                        s.parentNode.insertBefore(t,s)}(window, document,'script',
                        'https://connect.facebook.net/en_US/fbevents.js');
                        fbq('init', '{{ $siteSettings['meta_pixel_id'] }}');
                        fbq('track', 'PageView');
                    @endif
                }
                ['pointerdown', 'keydown', 'scroll', 'touchstart'].forEach(function (ev) {
                    window.addEventListener(ev, bootAnalytics, { once: true, passive: true });
                });
                window.addEventListener('load', function () {
                    setTimeout(bootAnalytics, 3000);
                });
                window.addEventListener('cerez-kabul', bootAnalytics);
            })();
        </script>
    @endif

    {!! \App\Support\CerezIzni::bagla($siteSettings['header_scripts'] ?? '') !!}
</head>
<body class="min-h-screen flex flex-col bg-white text-ink pb-16 md:pb-0">
@satisacik
    {{-- Üst Bilgi / Kampanya Bandı --}}
    @if(!isset($featureFlags['campaign_ribbon']) || $featureFlags['campaign_ribbon'])
        <div class="bg-brand-900 text-white text-xs py-2 px-4 border-b border-brand-800">
            <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 truncate">
                    <span class="inline-flex items-center gap-1.5 font-semibold text-leaf-500">
                        <span class="w-2 h-2 rounded-full bg-leaf-500 animate-pulse"></span>
                        {{ $siteSettings['site_name'] ?? 'Deste Çiçekçilik' }}
                    </span>
                    <span class="hidden md:inline text-white/40">•</span>
                    <span class="hidden md:inline text-white/90 font-medium truncate">{{ $siteSettings['announcement_text'] ?? 'Aksaray İçi Aynı Gün Teslimat • Yola çıkmadan önce çiçeğinizin WhatsApp canlı fotoğrafı' }}</span>
                </div>
                <div class="flex items-center gap-4 shrink-0 font-medium">
                    @if(!empty($siteSettings['instagram_url']))
                        <a
                            href="{{ $siteSettings['instagram_url'] }}"
                            target="_blank"
                            rel="noopener"
                            class="hover:text-leaf-100 transition hidden sm:inline-flex items-center gap-1.5 text-white/80"
                            title="Instagram"
                        >
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            <span>Instagram</span>
                        </a>
                    @endif
                    <a
                        href="https://wa.me/{{ \App\Support\Telefon::wa(preg_replace('/\D/', '', $siteSettings['whatsapp_number'] ?? '905412158412')) }}?text={{ urlencode('Merhaba, Aksaray çiçek siparişi hakkında bilgi almak istiyorum.') }}"
                        target="_blank"
                        rel="noopener"
                        class="hover:text-leaf-100 transition inline-flex items-center gap-1.5"
                    >
                        <svg class="w-3.5 h-3.5 text-leaf-500" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                        <span>Hızlı Destek: {{ $siteSettings['phone'] ?? '+90 541 215 84 12' }}</span>
                    </a>
                </div>
            </div>
        </div>
    @endif
@else
    <x-katalog-serit />
@endsatisacik

    {{-- Ana Header --}}
    <header x-data="{ mobileMenu: false }" class="sticky top-0 z-40 bg-white border-b border-line shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-18 sm:h-20 flex items-center justify-between gap-4 sm:gap-8">
                {{-- Logo --}}
                <a href="{{ route('home') }}" class="shrink-0 flex items-center">
                    <img
                        src="{{ asset('images/logo.png') }}?v={{ @filemtime(public_path('images/logo.png')) ?: 1 }}"
                        alt="{{ $siteSettings['site_name'] ?? 'Deste Çiçekçilik' }}"
                        class="h-10 sm:h-12 md:h-13 w-auto object-contain"
                    >
                </a>

                {{-- Arama Çubuğu (Masaüstü) --}}
                <form action="{{ route('catalog.search') }}" method="GET" class="hidden md:flex flex-1 max-w-xl">
                    <div class="relative w-full flex items-center">
                        <span class="pointer-events-none absolute left-3.5 text-muted">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                        </span>
                        <input
                            type="search"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Gül buketi, vazo, orkide veya aranjman ara..."
                            class="w-full h-11 pl-10 pr-20 rounded-xl border border-line bg-surface text-sm text-ink placeholder:text-muted focus:bg-white focus:border-brand-600 focus:ring-brand-600 transition"
                        >
                        <button type="submit" class="absolute right-1.5 h-8 px-4 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold transition cursor-pointer">
                            Ara
                        </button>
                    </div>
                </form>

                {{-- Sağ Butonlar & Profil --}}
                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
@satisacik
                    {{-- WhatsApp Hızlı Sipariş Butonu --}}
                    <a
                        href="https://wa.me/{{ \App\Support\Telefon::wa(preg_replace('/\D/', '', $siteSettings['whatsapp_number'] ?? '905412158412')) }}?text={{ urlencode('Merhaba, Deste Çiçekçilik Aksaray üzerinden çiçek siparişi vermek istiyorum.') }}"
                        target="_blank"
                        rel="noopener"
                        class="hidden lg:inline-flex h-10 px-3.5 rounded-xl bg-leaf-500/10 hover:bg-leaf-500/20 text-brand-900 border border-leaf-500/30 text-xs font-bold items-center gap-2 transition"
                    >
                        <svg class="w-4 h-4 text-leaf-500" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                        <span>WhatsApp'tan Sipariş</span>
                    </a>

                    {{-- Sepet Butonu --}}
                    <a
                        href="{{ route('cart.index') }}"
                        class="h-10 px-3 sm:px-3.5 rounded-xl border border-line hover:border-brand-600/40 bg-white text-xs font-bold text-ink inline-flex items-center gap-2 transition"
                        title="Sepetim"
                    >
                        <div class="relative flex items-center justify-center">
                            <svg class="w-4.5 h-4.5 text-brand-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25c-.669 0-1.189-.578-1.119-1.243l1.263-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/></svg>
                            @if(($cartCount ?? 0) > 0)
                                <span class="absolute -top-2 -right-2 min-w-4.5 h-4.5 px-1 rounded-full bg-rose-brand-600 text-white text-[10px] font-extrabold flex items-center justify-center shadow-xs">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </div>
                        <span class="hidden sm:inline">Sepetim</span>
                    </a>
@else
                    <a
                        href="https://wa.me/{{ \App\Support\Telefon::wa(preg_replace('/\D/', '', $siteSettings['whatsapp_number'] ?? '905412158412')) }}?text={{ urlencode('Merhaba, ürünleriniz hakkında bilgi almak istiyorum.') }}"
                        target="_blank"
                        rel="noopener"
                        class="hidden lg:inline-flex h-10 px-3.5 rounded-xl bg-leaf-500/10 hover:bg-leaf-500/20 text-brand-900 border border-leaf-500/30 text-xs font-bold items-center gap-2 transition"
                    >
                        <svg class="w-4 h-4 text-leaf-500" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                        <span>WhatsApp Bilgi Hattı</span>
                    </a>
@endsatisacik

                    @auth
                        <div x-data="{ open: false }" class="relative">
                            <button
                                type="button"
                                @click="open = !open"
                                @click.outside="open = false"
                                class="h-10 px-3 rounded-xl border border-line hover:border-brand-600/40 bg-white text-sm font-semibold text-ink inline-flex items-center gap-2 transition cursor-pointer"
                            >
                                <span class="w-6 h-6 rounded-full bg-brand-50 text-brand-600 inline-flex items-center justify-center text-xs font-bold">
                                    {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                                </span>
                                <span class="hidden sm:inline max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                                <svg class="w-3.5 h-3.5 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                            </button>

                            <div
                                x-show="open"
                                x-cloak
                                x-transition
                                class="absolute right-0 mt-2 w-52 rounded-xl bg-white border border-line shadow-lg py-1.5 z-50"
                            >
                                <div class="px-3.5 py-2 border-b border-line">
                                    <p class="text-xs font-semibold text-ink truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-[11px] text-muted">{{ auth()->user()->role->label() }}</p>
                                </div>
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="block px-3.5 py-2 text-sm text-ink hover:bg-surface font-medium">Yönetim Paneli</a>
                                    <a href="{{ route('craftsman.index') }}" class="block px-3.5 py-2 text-sm text-ink hover:bg-surface font-medium">Usta KDS Ekranı</a>
                                @elseif(auth()->user()->isCraftsman())
                                    <a href="{{ route('craftsman.index') }}" class="block px-3.5 py-2 text-sm text-ink hover:bg-surface font-medium">Usta KDS Ekranı</a>
                                @endif
                                @if(auth()->user()->isCustomer() || auth()->user()->isAdmin())
                                    <a href="{{ route('customer.account') }}" class="block px-3.5 py-2 text-sm text-ink hover:bg-surface">Hesabım</a>
                                @endif
                                <form method="POST" action="{{ route('logout') }}" class="border-t border-line mt-1 pt-1">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-3.5 py-2 text-sm font-medium text-rose-brand-600 hover:bg-rose-brand-50 cursor-pointer">
                                        Çıkış Yap
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="h-10 px-3.5 rounded-xl border border-line hover:border-brand-600/40 text-xs font-bold text-ink inline-flex items-center gap-1.5 transition">
                            <svg class="w-4 h-4 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            <span>Giriş Yap</span>
                        </a>
                    @endauth

                    {{-- Mobil Hamburger Butonu --}}
                    <button
                        type="button"
                        @click="mobileMenu = !mobileMenu"
                        aria-label="Menüyü Aç"
                        class="md:hidden h-10 w-10 rounded-xl border border-line inline-flex items-center justify-center text-ink"
                    >
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Kategori & Özel Tasarım Yatay Menü Bandı (Hem Mobil Hem Masaüstü Üstte Sabit) --}}
        @if((isset($navCategories) && $navCategories->count() > 0) || \App\Models\FeatureFlag::enabled('custom_bouquet', true))
            <div class="bg-surface border-t border-line/60">
                <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
                    <nav class="flex items-center justify-start gap-1.5 sm:gap-2 py-2 overflow-x-auto text-xs font-semibold whitespace-nowrap [&::-webkit-scrollbar]:hidden" style="scrollbar-width: none; -webkit-overflow-scrolling: touch;">
@satisacik
                        @if(\App\Models\FeatureFlag::enabled('custom_bouquet', true))
                            <a
                                href="{{ route('custom_bouquet.index') }}"
                                class="px-3 py-1.5 rounded-lg transition shrink-0 flex items-center gap-1.5 shadow-2xs {{ request()->routeIs('custom_bouquet.*') ? 'bg-purple-700 text-white' : 'bg-purple-50 text-purple-900 border border-purple-200/90 hover:bg-purple-100 font-bold' }}"
                            >
                                <svg class="w-3.5 h-3.5 text-purple-700 {{ request()->routeIs('custom_bouquet.*') ? 'text-white' : '' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m7.848 8.25 1.536.887M7.848 8.25a3 3 0 1 1-5.196-3 3 3 0 0 1 5.196 3Zm1.536.887a2.165 2.165 0 0 1 1.083 1.839c.005.351.054.695.14 1.024M9.384 9.137l2.078 1.2m0 0 6.39 3.69m-6.39-3.69-1.2 2.078m0 0a2.165 2.165 0 0 1-1.84 1.083 2.165 2.165 0 0 1-1.024-.14m3.04-1.024 1.2-2.078m0 0 3.69-6.39m0 0a3 3 0 1 1 5.196 3 3 3 0 0 1-5.196-3Z"/></svg>
                                <span>Kendi Buketini Tasarla</span>
                                <span class="text-[9px] px-1 py-0.2 rounded bg-purple-200 text-purple-900 font-extrabold uppercase">Yeni</span>
                            </a>
                        @endif
@endsatisacik
                        <a
                            href="{{ route('catalog.all') }}"
                            class="px-3 py-1.5 rounded-lg transition shrink-0 {{ request()->routeIs('catalog.all', 'catalog.search') ? 'bg-brand-600 text-white' : 'text-ink/80 hover:bg-white hover:text-brand-900' }}"
                        >
                            Tüm Ürünler
                        </a>
                        @if(isset($navCategories))
                            @foreach($navCategories as $cat)
                                <a
                                    href="{{ route('catalog.category', $cat->slug) }}"
                                    class="px-3 py-1.5 rounded-lg transition shrink-0 {{ request()->is('kategori/' . $cat->slug) ? 'bg-brand-600 text-white' : 'text-ink/80 hover:bg-white hover:text-brand-900' }}"
                                >
                                    {{ $cat->name }}
                                </a>
                            @endforeach
                        @endif
                        <a
                            href="{{ route('blog.index') }}"
                            class="px-3 py-1.5 rounded-lg transition shrink-0 {{ request()->routeIs('blog.*') ? 'bg-brand-600 text-white' : 'text-ink/80 hover:bg-white hover:text-brand-900' }}"
                        >
                            Bakım Rehberi &amp; Blog
                        </a>
                        <a
                            href="{{ route('legal.contact') }}"
                            class="px-3 py-1.5 rounded-lg transition shrink-0 {{ request()->routeIs('legal.contact') ? 'bg-brand-600 text-white' : 'text-ink/80 hover:bg-white hover:text-brand-900' }}"
                        >
                            İletişim &amp; Atölye
                        </a>
                    </nav>
                </div>
            </div>
        @endif

        {{-- Mobil Açılır Menü --}}
        <div x-show="mobileMenu" x-cloak class="md:hidden border-t border-line bg-white px-4 py-4 space-y-4">
            <form action="{{ route('catalog.search') }}" method="GET" class="flex gap-2">
                <input
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Çiçek ara..."
                    class="flex-1 h-10 px-3 rounded-xl border border-line bg-surface text-ink text-sm"
                >
                <button type="submit" class="px-4 h-10 rounded-xl bg-brand-600 text-white text-xs font-bold">Ara</button>
            </form>

@satisacik
            @if(\App\Models\FeatureFlag::enabled('custom_bouquet', true))
                <div>
                    <a
                        href="{{ route('custom_bouquet.index') }}"
                        class="flex items-center gap-2 px-3.5 py-2.5 rounded-xl bg-purple-50 hover:bg-purple-100 text-purple-900 text-xs font-bold border border-purple-200 transition"
                    >
                        <svg class="w-4 h-4 text-purple-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m7.848 8.25 1.536.887M7.848 8.25a3 3 0 1 1-5.196-3 3 3 0 0 1 5.196 3Zm1.536.887a2.165 2.165 0 0 1 1.083 1.839c.005.351.054.695.14 1.024M9.384 9.137l2.078 1.2m0 0 6.39 3.69m-6.39-3.69-1.2 2.078m0 0a2.165 2.165 0 0 1-1.84 1.083 2.165 2.165 0 0 1-1.024-.14m3.04-1.024 1.2-2.078m0 0 3.69-6.39m0 0a3 3 0 1 1 5.196 3 3 3 0 0 1-5.196-3Z"/></svg>
                        <span>Kendi Buketini Tasarla</span>
                        <span class="text-[10px] px-1.5 py-0.5 rounded bg-purple-200 text-purple-900 font-extrabold ml-auto">Yeni</span>
                    </a>
                </div>
            @endif
@endsatisacik

            <div class="grid grid-cols-2 gap-2 pt-2 border-t border-line">
                <a href="{{ route('catalog.all') }}" class="col-span-2 px-3 py-2.5 rounded-xl bg-brand-600 text-white text-xs font-bold hover:bg-brand-700 flex items-center justify-center gap-1.5 transition">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                    <span>Tüm Ürünler &amp; Arama</span>
                </a>
                <a href="{{ route('blog.index') }}" class="px-3 py-2 rounded-xl bg-surface border border-line text-xs font-bold text-ink hover:text-brand-700 flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/></svg>
                    <span>Bakım Rehberi</span>
                </a>
                <a href="{{ route('legal.contact') }}" class="px-3 py-2 rounded-xl bg-surface border border-line text-xs font-bold text-ink hover:text-brand-700 flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                    <span>İletişim &amp; Harita</span>
                </a>
            </div>

            @if(isset($navCategories) && $navCategories->count() > 0)
                <div class="space-y-1 pt-1 border-t border-line">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-muted px-2 py-1">Kategoriler</p>
                    @foreach($navCategories as $cat)
                        <a
                            href="{{ route('catalog.category', $cat->slug) }}"
                            class="block px-3 py-2 rounded-lg text-sm font-semibold text-ink hover:bg-surface transition"
                        >
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
            @endif

            <div class="pt-2 border-t border-line">
@satisacik
                <a
                    href="https://wa.me/{{ \App\Support\Telefon::wa(preg_replace('/\D/', '', $siteSettings['whatsapp_number'] ?? '905412158412')) }}?text={{ urlencode('Merhaba, Aksaray çiçek siparişi vermek istiyorum.') }}"
                    class="w-full h-11 rounded-xl bg-leaf-500 text-white text-xs font-bold flex items-center justify-center gap-2"
                >
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                    <span>WhatsApp Hızlı Sipariş</span>
                </a>
@else
                <a
                    href="https://wa.me/{{ \App\Support\Telefon::wa(preg_replace('/\D/', '', $siteSettings['whatsapp_number'] ?? '905412158412')) }}?text={{ urlencode('Merhaba, ürünleriniz hakkında bilgi almak istiyorum.') }}"
                    class="w-full h-11 rounded-xl bg-leaf-500 text-white text-xs font-bold flex items-center justify-center gap-2"
                >
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                    <span>WhatsApp Bilgi Hattı</span>
                </a>
@endsatisacik
            </div>
        </div>
    </header>

    <main class="flex-1">
        @if(session('status'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                <div class="rounded-xl border border-brand-200 bg-brand-50 px-4 py-3 text-sm text-brand-700 font-medium">
                    {{ session('status') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Mobil Alt Sabit Navigasyon Çubuğu (Native App Hissi) --}}
    <nav class="md:hidden fixed bottom-0 inset-x-0 z-50 bg-white border-t border-line shadow-lg flex items-center justify-around h-16 px-2">
        <a href="{{ route('home') }}" class="flex flex-col items-center justify-center gap-1 text-[11px] font-semibold {{ request()->routeIs('home') ? 'text-brand-600' : 'text-muted hover:text-ink' }}">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            <span>Vitrin</span>
        </a>

        @if(isset($navCategories) && $navCategories->count() > 0)
            <a href="{{ route('catalog.category', $navCategories->first()->slug) }}" class="flex flex-col items-center justify-center gap-1 text-[11px] font-semibold {{ request()->routeIs('catalog.category') ? 'text-brand-600' : 'text-muted hover:text-ink' }}">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h10M7 12h10M7 17h6"/></svg>
                <span>Katalog</span>
            </a>
        @endif

@satisacik
        <a
            href="https://wa.me/{{ \App\Support\Telefon::wa(preg_replace('/\D/', '', $siteSettings['whatsapp_number'] ?? '905412158412')) }}?text={{ urlencode('Merhaba, Aksaray çiçek siparişi vermek istiyorum.') }}"
            target="_blank"
            class="flex flex-col items-center justify-center -mt-5"
        >
            <div class="w-12 h-12 rounded-full bg-leaf-500 text-white shadow-md flex items-center justify-center">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
            </div>
            <span class="text-[10px] font-bold text-brand-900 mt-0.5">WhatsApp</span>
        </a>

        <a href="{{ route('cart.index') }}" class="relative flex flex-col items-center justify-center gap-1 text-[11px] font-semibold {{ request()->routeIs('cart.*') ? 'text-brand-600' : 'text-muted hover:text-ink' }}">
            <div class="relative">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25c-.669 0-1.189-.578-1.119-1.243l1.263-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/></svg>
                @if(($cartCount ?? 0) > 0)
                    <span class="absolute -top-1.5 -right-2.5 min-w-4 h-4 px-1 rounded-full bg-rose-brand-600 text-white text-[9px] font-extrabold flex items-center justify-center">
                        {{ $cartCount }}
                    </span>
                @endif
            </div>
            <span>Sepetim</span>
        </a>
@else
        <a
            href="https://wa.me/{{ \App\Support\Telefon::wa(preg_replace('/\D/', '', $siteSettings['whatsapp_number'] ?? '905412158412')) }}?text={{ urlencode('Merhaba, ürünleriniz hakkında bilgi almak istiyorum.') }}"
            target="_blank"
            class="flex flex-col items-center justify-center -mt-5"
        >
            <div class="w-12 h-12 rounded-full bg-leaf-500 text-white shadow-md flex items-center justify-center">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
            </div>
            <span class="text-[10px] font-bold text-brand-900 mt-0.5">WhatsApp</span>
        </a>
@endsatisacik

        <a href="{{ route('login') }}" class="flex flex-col items-center justify-center gap-1 text-[11px] font-semibold {{ request()->routeIs('login', 'register', 'customer.*') ? 'text-brand-600' : 'text-muted hover:text-ink' }}">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            <span>{{ auth()->check() ? 'Hesabım' : 'Giriş' }}</span>
        </a>
    </nav>

    {{-- Masaüstü WhatsApp Yüzen Aksiyon Butonu --}}
    <aside class="hidden md:block fixed bottom-6 right-6 z-40 transition-[margin] duration-300" style="margin-bottom: var(--cerez, 0px)">
@satisacik
        <a
            href="https://wa.me/{{ \App\Support\Telefon::wa(preg_replace('/\D/', '', $siteSettings['whatsapp_number'] ?? '905412158412')) }}?text={{ urlencode('Merhaba, Aksaray çiçek siparişi vermek istiyorum.') }}"
            target="_blank"
            rel="noopener"
            class="group h-12 px-5 rounded-full bg-[#25D366] hover:bg-[#20bd5a] text-white shadow-xl hover:shadow-2xl transition-all duration-200 flex items-center gap-2.5 font-bold text-xs"
        >
            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
            <span>WhatsApp'tan Ulaş</span>
        </a>
@else
        <a
            href="https://wa.me/{{ \App\Support\Telefon::wa(preg_replace('/\D/', '', $siteSettings['whatsapp_number'] ?? '905412158412')) }}?text={{ urlencode('Merhaba, ürünleriniz hakkında bilgi almak istiyorum.') }}"
            target="_blank"
            rel="noopener"
            class="group h-12 px-5 rounded-full bg-[#25D366] hover:bg-[#20bd5a] text-white shadow-xl hover:shadow-2xl transition-all duration-200 flex items-center gap-2.5 font-bold text-xs"
        >
            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
            <span>WhatsApp Bilgi Hattı</span>
        </a>
@endsatisacik
    </aside>

    {{-- Alt Bilgi (Footer) --}}
    <footer class="bg-brand-900 text-white mt-20 border-t-4 border-leaf-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8">
            {{-- 1. Marka & Ustalık --}}
            <div class="space-y-4 lg:col-span-2">
                <img
                    src="{{ asset('images/logo-light.png') }}?v={{ @filemtime(public_path('images/logo-light.png')) ?: 1 }}"
                    alt="{{ $siteSettings['site_name'] ?? 'Deste Çiçekçilik' }}"
                    class="h-12 w-auto object-contain"
                >
@satisacik
                <p class="text-xs text-white/75 leading-relaxed max-w-sm">
                    {{ $siteSettings['site_name'] ?? 'Deste Çiçekçilik' }} güvencesiyle {{ $siteSettings['city'] ?? 'Aksaray' }}'ın tüm mahallelerine ve ilçelerine aynı gün taze çiçek buketi, vazo aranjmanı ve özel tasarım çelenk teslimatı.
                </p>
                <div class="flex items-center gap-2 pt-1 flex-wrap">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white/10 text-[11px] font-semibold text-white">
                        <svg class="w-3.5 h-3.5 text-leaf-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                        Taze Mezat Çiçeği
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white/10 text-[11px] font-semibold text-white">
                        <svg class="w-3.5 h-3.5 text-leaf-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                        Canlı Çiçek Fotoğrafı
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white/10 text-[11px] font-semibold text-white">
                        <svg class="w-3.5 h-3.5 text-leaf-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                        Aksaray Kurye
                    </span>
                </div>
@else
                <p class="text-xs text-white/75 leading-relaxed max-w-sm">
                    {{ $siteSettings['site_name'] ?? 'Deste Çiçekçilik' }} — {{ $siteSettings['city'] ?? 'Aksaray' }} atölyemizde hazırlanan taze çiçek buketleri, vazo aranjmanları ve özel tasarımlar.
                </p>
                <div class="flex items-center gap-2 pt-1 flex-wrap">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white/10 text-[11px] font-semibold text-white">
                        <svg class="w-3.5 h-3.5 text-leaf-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                        Taze Mezat Çiçeği
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white/10 text-[11px] font-semibold text-white">
                        <svg class="w-3.5 h-3.5 text-leaf-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                        Özel Tasarım Aranjman
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white/10 text-[11px] font-semibold text-white">
                        <svg class="w-3.5 h-3.5 text-leaf-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                        Aksaray Atölye
                    </span>
                </div>
@endsatisacik
            </div>

            {{-- 2. Hızlı Menü & Rehber --}}
            <div class="space-y-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-leaf-500">Hızlı Menü</h3>
                <ul class="space-y-2 text-xs text-white/80 font-medium">
                    <li><a href="{{ route('home') }}" class="hover:text-leaf-500 transition">Ana Sayfa</a></li>
                    <li><a href="{{ route('catalog.all') }}" class="hover:text-leaf-500 transition">Tüm Ürünler &amp; Arama</a></li>
@satisacik
                    @if(\App\Models\FeatureFlag::enabled('custom_bouquet', true))
                        <li><a href="{{ route('custom_bouquet.index') }}" class="hover:text-leaf-500 transition">Kendi Buketini Tasarla</a></li>
                    @endif
@endsatisacik
                    <li><a href="{{ route('blog.index') }}" class="hover:text-leaf-500 transition">Bakım Rehberi &amp; Blog</a></li>
@satisacik
                    <li><a href="{{ route('checkout.track') }}" class="hover:text-leaf-500 transition">Canlı Sipariş Takip</a></li>
@else
                    <li><a href="{{ route('checkout.track') }}" class="hover:text-leaf-500 transition">Geçmiş Sipariş Takibi</a></li>
@endsatisacik
                    <li><a href="{{ route('legal.contact') }}" class="hover:text-leaf-500 transition">İletişim &amp; Harita</a></li>
                </ul>
            </div>

            {{-- 3. Hukuki & Güvenlik --}}
            <div class="space-y-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-leaf-500">Hukuki &amp; Güvenlik</h3>
                <ul class="space-y-2 text-xs text-white/80 font-medium">
@satisacik
                    <li><a href="{{ route('legal.distance_sales') }}" class="hover:text-leaf-500 transition">Mesafeli Satış Sözleşmesi</a></li>
                    <li><a href="{{ route('legal.pre_information') }}" class="hover:text-leaf-500 transition">Ön Bilgilendirme Formu</a></li>
@endsatisacik
                    <li><a href="{{ route('legal.kvkk') }}" class="hover:text-leaf-500 transition">KVKK Aydınlatma Metni</a></li>
                    <li><button type="button" onclick="window.dispatchEvent(new Event('cerez-ayar'))" class="hover:text-leaf-500 transition cursor-pointer">Çerez Tercihleri</button></li>
@satisacik
                    <li><a href="{{ route('legal.delivery_returns') }}" class="hover:text-leaf-500 transition">Teslimat &amp; İade Şartları</a></li>
@endsatisacik
                </ul>
            </div>

            {{-- 4. Aksaray Teslimat Bölgeleri --}}
            <div class="space-y-3">
@satisacik
                <h3 class="text-xs font-bold uppercase tracking-wider text-leaf-500">Aksaray Teslimat</h3>
@else
                <h3 class="text-xs font-bold uppercase tracking-wider text-leaf-500">Aksaray Bölgeleri</h3>
@endsatisacik
                <ul class="space-y-2 text-xs text-white/80 font-medium">
                    @if(isset($footerRegions) && $footerRegions->isNotEmpty())
                        @foreach($footerRegions as $fr)
                            <li>
                                <a href="{{ route('seo.region', $fr->slug) }}" class="hover:text-leaf-500 transition">
                                    {{ $fr->name }}
                                </a>
                            </li>
                        @endforeach
                    @else
                        <li><a href="{{ route('seo.region', 'aksaray-merkez') }}" class="hover:text-leaf-500 transition">Aksaray Merkez</a></li>
                        <li><a href="{{ route('seo.region', 'toki-asu-kampus') }}" class="hover:text-leaf-500 transition">ASÜ Kampüs &amp; TOKİ</a></li>
                        <li><a href="{{ route('seo.region', 'organize-sanayi') }}" class="hover:text-leaf-500 transition">Organize Sanayi (OSB)</a></li>
                        <li><a href="{{ route('seo.region', 'sultanhanı') }}" class="hover:text-leaf-500 transition">Sultanhanı</a></li>
                    @endif
                </ul>
            </div>
        </div>

        <div class="border-t border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 pb-16 sm:pb-5 space-y-3">
                <div class="flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-white/60">
                    <span>&copy; {{ date('Y') }} {{ $siteSettings['site_name'] ?? 'Deste Çiçekçilik' }}. Tüm hakları saklıdır.</span>

@satisacik
                    {{-- PayTR & Güvenli Ödeme Kart Rozetleri --}}
                    <div class="flex flex-wrap items-center justify-center gap-2 text-[10px] font-extrabold tracking-wider">
                        <span class="px-2.5 py-1 rounded bg-white text-[#1A1F71] shadow-2xs">VISA</span>
                        <span class="px-2.5 py-1 rounded bg-white text-[#EB001B] shadow-2xs inline-flex items-center gap-1">
                            <span class="w-2 h-2 rounded-full bg-[#EB001B] inline-block"></span>
                            <span class="w-2 h-2 rounded-full bg-[#F79E1B] -ml-2 inline-block opacity-90"></span>
                            <span class="text-[#18201a] ml-0.5">Mastercard</span>
                        </span>
                        <span class="px-2.5 py-1 rounded bg-white text-[#00A8B5] shadow-2xs">TROY</span>
                        <span class="px-2.5 py-1 rounded bg-white/10 border border-white/20 text-white inline-flex items-center gap-1">
                            <svg class="w-3 h-3 text-leaf-500" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M12 1.5a5.25 5.25 0 0 0-5.25 5.25v3a3 3 0 0 0-3 3v6.75a3 3 0 0 0 3 3h10.5a3 3 0 0 0 3-3v-6.75a3 3 0 0 0-3-3v-3c0-2.9-2.35-5.25-5.25-5.25Zm3.75 8.25v-3a3.75 3.75 0 1 0-7.5 0v3h7.5Z" clip-rule="evenodd"/></svg>
                            <span>256-Bit SSL Güvenli Ödeme</span>
                        </span>
                    </div>
@endsatisacik

                    <div class="flex items-center gap-4">
                        @if(!empty($siteSettings['instagram_url']))
                            <a href="{{ $siteSettings['instagram_url'] }}" target="_blank" rel="noopener" class="hover:text-leaf-500 transition" title="Instagram">
                                Instagram
                            </a>
                        @endif
                        @if(!empty($siteSettings['facebook_url']))
                            <a href="{{ $siteSettings['facebook_url'] }}" target="_blank" rel="noopener" class="hover:text-leaf-500 transition" title="Facebook">
                                Facebook
                            </a>
                        @endif
                        @if(!empty($siteSettings['google_maps_url']))
                            <a href="{{ $siteSettings['google_maps_url'] }}" target="_blank" rel="noopener" class="hover:text-leaf-500 transition" title="Google Haritalar">
                                Haritada Gör
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </footer>

    {{-- KVKK Çerez Onay Çubuğu --}}
    <x-cookie-banner />

    {!! \App\Support\CerezIzni::bagla($siteSettings['footer_scripts'] ?? '') !!}
</body>
</html>
