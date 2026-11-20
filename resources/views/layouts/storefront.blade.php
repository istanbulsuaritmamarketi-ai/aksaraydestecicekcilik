<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#005008">

    <title>@yield('title', ($siteSettings['site_name'] ?? 'Deste Çiçekçilik') . ' — ' . ($siteSettings['site_tagline'] ?? 'Aksaray Aynı Gün Taze Çiçek'))</title>
    <meta name="description" content="@yield('meta_description', 'Aksaray içi aynı gün taze çiçek siparişi, buket, orkide, saksı ve aranjmanlar. Deste Çiçekçilik.')">

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v={{ @filemtime(public_path('favicon.ico')) ?: 1 }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v={{ @filemtime(public_path('favicon-32x32.png')) ?: 1 }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}?v={{ @filemtime(public_path('favicon-16x16.png')) ?: 1 }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/storefront.css', 'resources/js/storefront.js'])
</head>
<body class="min-h-screen flex flex-col bg-white text-ink pb-16 md:pb-0">
    {{-- Üst Bilgi / Kampanya Bandı --}}
    @if(!isset($featureFlags['campaign_ribbon']) || $featureFlags['campaign_ribbon'])
        <div class="bg-brand-900 text-white text-xs py-2 px-4 border-b border-brand-800">
            <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 truncate">
                    <span class="inline-flex items-center gap-1.5 font-semibold text-leaf-500">
                        <span class="w-2 h-2 rounded-full bg-leaf-500 animate-pulse"></span>
                        Aksaray İçi Aynı Gün Teslimat
                    </span>
                    <span class="hidden md:inline text-white/40">•</span>
                    <span class="hidden md:inline text-white/80">Yola çıkmadan önce çiçeğinizin WhatsApp fotoğraf onayı</span>
                </div>
                <div class="flex items-center gap-4 shrink-0 font-medium">
                    <a
                        href="https://wa.me/{{ preg_replace('/\D/', '', $siteSettings['whatsapp_number'] ?? '905412158412') }}?text={{ urlencode('Merhaba, Aksaray çiçek siparişi hakkında bilgi almak istiyorum.') }}"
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
                    {{-- WhatsApp Hızlı Sipariş Butonu --}}
                    <a
                        href="https://wa.me/{{ preg_replace('/\D/', '', $siteSettings['whatsapp_number'] ?? '905412158412') }}?text={{ urlencode('Merhaba, Deste Çiçekçilik Aksaray üzerinden çiçek siparişi vermek istiyorum.') }}"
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

        {{-- Masaüstü Kategori Yatay Menü Bandı --}}
        @if(isset($navCategories) && $navCategories->count() > 0)
            <div class="hidden md:block bg-surface border-t border-line/60">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <nav class="flex items-center justify-start gap-1 sm:gap-2 py-2 overflow-x-auto text-xs font-semibold">
                        <a
                            href="{{ route('home') }}"
                            class="px-3 py-1.5 rounded-lg transition shrink-0 {{ request()->routeIs('home') ? 'bg-brand-600 text-white' : 'text-ink/80 hover:bg-white hover:text-brand-900' }}"
                        >
                            Tüm Çiçekler
                        </a>
                        @if(\App\Models\FeatureFlag::enabled('custom_bouquet', true))
                            <a
                                href="{{ route('custom_bouquet.index') }}"
                                class="px-3 py-1.5 rounded-lg transition shrink-0 flex items-center gap-1.5 {{ request()->routeIs('custom_bouquet.*') ? 'bg-purple-700 text-white' : 'text-purple-700 hover:bg-purple-50 hover:text-purple-900 font-bold' }}"
                            >
                                <span>✂️ Kendi Buketini Tasarla</span>
                            </a>
                        @endif
                        @foreach($navCategories as $cat)
                            <a
                                href="{{ route('catalog.category', $cat->slug) }}"
                                class="px-3 py-1.5 rounded-lg transition shrink-0 {{ request()->is('kategori/' . $cat->slug) ? 'bg-brand-600 text-white' : 'text-ink/80 hover:bg-white hover:text-brand-900' }}"
                            >
                                {{ $cat->name }}
                            </a>
                        @endforeach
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

            @if(\App\Models\FeatureFlag::enabled('custom_bouquet', true))
                <div>
                    <a
                        href="{{ route('custom_bouquet.index') }}"
                        class="flex items-center gap-2 px-3.5 py-2.5 rounded-xl bg-purple-50 hover:bg-purple-100 text-purple-900 text-xs font-bold border border-purple-200 transition"
                    >
                        <span>✂️ Kendi Buketini Tasarla</span>
                        <span class="text-[10px] px-1.5 py-0.5 rounded bg-purple-200 text-purple-900 font-extrabold ml-auto">Yeni</span>
                    </a>
                </div>
            @endif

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
                <a
                    href="https://wa.me/{{ preg_replace('/\D/', '', $siteSettings['whatsapp_number'] ?? '905412158412') }}?text={{ urlencode('Merhaba, Aksaray çiçek siparişi vermek istiyorum.') }}"
                    class="w-full h-11 rounded-xl bg-leaf-500 text-white text-xs font-bold flex items-center justify-center gap-2"
                >
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                    <span>WhatsApp Hızlı Sipariş</span>
                </a>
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

        <a
            href="https://wa.me/{{ preg_replace('/\D/', '', $siteSettings['whatsapp_number'] ?? '905412158412') }}?text={{ urlencode('Merhaba, Aksaray çiçek siparişi vermek istiyorum.') }}"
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

        <a href="{{ route('login') }}" class="flex flex-col items-center justify-center gap-1 text-[11px] font-semibold {{ request()->routeIs('login', 'register', 'customer.*') ? 'text-brand-600' : 'text-muted hover:text-ink' }}">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            <span>{{ auth()->check() ? 'Hesabım' : 'Giriş' }}</span>
        </a>
    </nav>

    {{-- Masaüstü WhatsApp Yüzen Aksiyon Butonu --}}
    <aside class="hidden md:block fixed bottom-6 right-6 z-40">
        <a
            href="https://wa.me/{{ preg_replace('/\D/', '', $siteSettings['whatsapp_number'] ?? '905412158412') }}?text={{ urlencode('Merhaba Yunus Usta, Aksaray çiçek siparişi vermek istiyorum.') }}"
            target="_blank"
            rel="noopener"
            class="group h-12 pl-4 pr-5 rounded-full bg-brand-900 text-white shadow-xl hover:bg-brand-800 transition flex items-center gap-3 border border-white/10"
        >
            <div class="w-7 h-7 rounded-full bg-leaf-500 text-white flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
            </div>
            <div class="text-left">
                <p class="text-[10px] font-semibold text-leaf-500 uppercase tracking-wider">Aksaray Butik Çiçek</p>
                <p class="text-xs font-bold leading-none">Ustaya Danış &amp; Sipariş</p>
            </div>
        </a>
    </aside>

    {{-- Alt Bilgi (Footer) --}}
    <footer class="bg-brand-900 text-white mt-20 border-t-4 border-leaf-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="space-y-4 md:col-span-2">
                <img
                    src="{{ asset('images/logo-light.png') }}?v={{ @filemtime(public_path('images/logo-light.png')) ?: 1 }}"
                    alt="{{ $siteSettings['site_name'] ?? 'Deste Çiçekçilik' }}"
                    class="h-12 w-auto object-contain"
                >
                <p class="text-sm text-white/75 leading-relaxed max-w-md">
                    {{ $siteSettings['site_owner'] ?? 'Yunus Kargın' }} güvencesiyle Aksaray'ın tüm mahallelerine ve ilçelerine aynı gün taze çiçek buketi, vazo aranjmanı ve özel tasarım çelenk teslimatı.
                </p>
                <div class="flex items-center gap-3 pt-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/10 text-xs font-semibold text-white">
                        <svg class="w-3.5 h-3.5 text-leaf-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                        Taze Çiçek Garantisi
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/10 text-xs font-semibold text-white">
                        <svg class="w-3.5 h-3.5 text-leaf-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                        Fotoğraf Onayı
                    </span>
                </div>
            </div>

            <div class="space-y-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-leaf-500">İletişim &amp; Atölye</h3>
                <p class="text-xs text-white/80 leading-relaxed">{{ $siteSettings['address'] ?? 'Taşpazar Mah. Atatürk Bulvarı No:42/A, Merkez / Aksaray' }}</p>
                <p class="text-xs text-white/80 font-mono">Telefon: {{ $siteSettings['phone'] ?? '+90 541 215 84 12' }}</p>
                <p class="text-xs text-white/80">{{ $siteSettings['working_hours'] ?? 'Haftanın Her Günü 08:30 - 22:30' }}</p>
            </div>

            <div class="space-y-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-leaf-500">Popüler Kategoriler</h3>
                <ul class="space-y-2 text-xs text-white/80 font-medium">
                    @if(isset($navCategories))
                        @foreach($navCategories->take(5) as $cat)
                            <li><a href="{{ route('catalog.category', $cat->slug) }}" class="hover:text-leaf-500 transition">{{ $cat->name }}</a></li>
                        @endforeach
                    @endif
                </ul>
            </div>
        </div>

        <div class="border-t border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-white/60">
                <span>&copy; {{ date('Y') }} {{ $siteSettings['site_name'] ?? 'Deste Çiçekçilik' }} — Yunus Kargın. Tüm hakları saklıdır.</span>
                <span>Aksaray Yerel Butik Çiçekçilik</span>
            </div>
        </div>
    </footer>
</body>
</html>
